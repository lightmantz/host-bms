<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Domain;
use App\Models\DomainRenewal;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DomainController extends Controller
{
    public function index(Request $request)
    {
        $query = Domain::with('customer');

        if ($q = $request->string('q')->toString()) {
            $query->where(fn($qr) => $qr
                ->where('name', 'like', "%{$q}%")
                ->orWhere('registrar', 'like', "%{$q}%"));
        }
        if ($status = $request->string('status')->toString()) {
            $query->where('status', $status);
        }
        if ($ext = $request->string('extension')->toString()) {
            $query->where('extension', $ext);
        }
        if ($customerId = $request->integer('customer_id')) {
            $query->where('customer_id', $customerId);
        }

        $domains    = $query->orderBy('expiry_date')->paginate(15)->withQueryString();
        $extensions = Domain::select('extension')->distinct()->orderBy('extension')->pluck('extension');
        $customers  = Customer::orderBy('name')->get(['id', 'name', 'reference']);

        return view('domains.index', compact('domains', 'extensions', 'customers'));
    }

    public function create(Request $request)
    {
        return view('domains.create', [
            'domain' => new Domain([
                'registration_date' => now(),
                'status'            => 'active',
                'customer_id'       => $request->integer('customer_id') ?: null,
            ]),
            'customers' => Customer::where('status', 'active')->orderBy('name')->get(['id', 'name', 'reference']),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->splitName($this->validated($request));

        $domain = Domain::create($data);
        $domain->refreshStatus();

        return redirect()->route('domains.show', $domain)
            ->with('success', "Domain '{$domain->full_name}' registered.");
    }

    public function show(Domain $domain)
    {
        $domain->load(['customer', 'renewals' => fn($q) => $q->latest(), 'subscriptions.package']);
        return view('domains.show', compact('domain'));
    }

    public function edit(Domain $domain)
    {
        return view('domains.edit', [
            'domain'    => $domain,
            'customers' => Customer::orderBy('name')->get(['id', 'name', 'reference']),
        ]);
    }

    public function update(Request $request, Domain $domain)
    {
        $data = $this->splitName($this->validated($request, $domain->id));

        $domain->update($data);
        $domain->refreshStatus();

        return redirect()->route('domains.show', $domain)->with('success', 'Domain updated.');
    }

    public function destroy(Domain $domain)
    {
        $domain->delete();
        return redirect()->route('domains.index')->with('success', 'Domain deleted.');
    }

    // ----- Renewal -----

    public function showRenewForm(Domain $domain)
    {
        return view('domains.renew', compact('domain'));
    }

    public function renew(Request $request, Domain $domain)
    {
        $data = $request->validate([
            'new_expiry_date' => ['required', 'date', 'after:' . ($domain->expiry_date?->toDateString() ?? now()->toDateString())],
            'cost'            => ['required', 'numeric', 'min:0'],
            'selling_price'   => ['required', 'numeric', 'min:0'],
            'notes'           => ['nullable', 'string'],
        ]);

        DomainRenewal::create([
            'domain_id'       => $domain->id,
            'renewal_date'    => now(),
            'new_expiry_date' => $data['new_expiry_date'],
            'cost'            => $data['cost'],
            'selling_price'   => $data['selling_price'],
            'notes'           => $data['notes'] ?? null,
        ]);

        $domain->update([
            'renewal_date' => now(),
            'expiry_date'  => $data['new_expiry_date'],
            'status'       => 'active',
        ]);

        return redirect()->route('domains.show', $domain)
            ->with('success', 'Domain renewal recorded. New expiry: ' . $domain->fresh()->expiry_date->format('d/m/Y'));
    }

    // ----- Invoice generation -----

    public function generateInvoice(Domain $domain)
    {
        $existing = Invoice::where('reference_type', Domain::class)
            ->where('reference_id', $domain->id)
            ->whereIn('status', ['unpaid', 'partially_paid', 'overdue'])
            ->first();

        if ($existing) {
            return redirect()->route('invoices.show', $existing)
                ->with('success', "Invoice {$existing->invoice_number} already exists for this domain.");
        }

        $amount = (float) $domain->selling_price;
        if ($amount <= 0) {
            return back()->with('error', 'Domain has no selling price set.');
        }

        $invoice = DB::transaction(function () use ($domain, $amount) {
            $invoice = Invoice::create([
                'invoice_number'      => Invoice::generateNumber(),
                'customer_id'         => $domain->customer_id,
                'invoice_type'        => 'domain_renewal',
                'invoice_date'        => now(),
                'due_date'            => now()->addDays((int) Setting::get('payment_terms_days', 7)),
                'subtotal'            => $amount,
                'discount'            => 0,
                'tax'                 => 0,
                'total'               => $amount,
                'amount_paid'         => 0,
                'outstanding_balance' => $amount,
                'status'              => 'unpaid',
                'reference_type'      => Domain::class,
                'reference_id'        => $domain->id,
                'notes'               => "Domain renewal — {$domain->full_name}",
            ]);

            InvoiceItem::create([
                'invoice_id'  => $invoice->id,
                'description' => "Domain renewal — {$domain->full_name}",
                'quantity'    => 1,
                'unit_price'  => $amount,
                'discount'    => 0,
                'total'       => $amount,
            ]);

            return $invoice;
        });

        return redirect()->route('invoices.show', $invoice)
            ->with('success', "Invoice {$invoice->invoice_number} generated for {$domain->full_name}.");
    }

    // ----- Helpers -----

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name'              => ['required', 'string', 'max:255', Rule::unique('domains', 'name')->ignore($ignoreId)],
            'extension'         => ['required', 'string', 'max:50'],
            'customer_id'       => ['required', 'exists:customers,id'],
            'registrar'         => ['nullable', 'string', 'max:255'],
            'registration_date' => ['nullable', 'date'],
            'expiry_date'       => ['nullable', 'date'],
            'renewal_date'      => ['nullable', 'date'],
            'registration_cost' => ['nullable', 'numeric', 'min:0'],
            'selling_price'     => ['nullable', 'numeric', 'min:0'],
            'nameservers'       => ['nullable', 'string', 'max:500'],
            'auto_renewal'      => ['nullable', 'boolean'],
            'status'            => ['required', Rule::in([
                'active', 'expiring_soon', 'expired',
                'pending_registration', 'pending_renewal',
                'suspended', 'cancelled',
            ])],
            'notes'             => ['nullable', 'string'],
        ]);
    }

    private function splitName(array $data): array
    {
        if (! empty($data['extension']) && str_ends_with($data['name'], $data['extension'])) {
            $data['name'] = substr($data['name'], 0, -strlen($data['extension']));
        }
        if (! empty($data['extension']) && ! str_starts_with($data['extension'], '.')) {
            $data['extension'] = '.' . $data['extension'];
        }
        return $data;
    }
}