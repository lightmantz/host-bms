<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Domain;
use App\Models\HostingPackage;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Setting;
use App\Models\Subscription;
use App\Models\SubscriptionRenewal;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SubscriptionController extends Controller
{
    public function index(Request $request)
    {
        $query = Subscription::with(['customer', 'package', 'domain']);

        if ($q = $request->string('q')->toString()) {
            $query->where(fn($qr) => $qr
                ->where('reference', 'like', "%{$q}%")
                ->orWhereHas('customer', fn($c) => $c->where('name', 'like', "%{$q}%"))
                ->orWhereHas('domain', fn($d) => $d->where('name', 'like', "%{$q}%")));
        }
        if ($status = $request->string('status')->toString()) {
            $query->where('status', $status);
        }
        if ($pkg = $request->integer('package_id')) {
            $query->where('hosting_package_id', $pkg);
        }
        if ($cid = $request->integer('customer_id')) {
            $query->where('customer_id', $cid);
        }

        $subscriptions = $query->orderBy('expiry_date')->paginate(15)->withQueryString();
        $packages      = HostingPackage::orderBy('name')->get(['id', 'name']);
        $customers     = Customer::orderBy('name')->get(['id', 'name', 'reference']);

        return view('subscriptions.index', compact('subscriptions', 'packages', 'customers'));
    }

    public function create(Request $request)
    {
        return view('subscriptions.create', [
            'subscription' => new Subscription([
                'start_date'    => now(),
                'billing_cycle' => 'annually',
                'status'        => 'pending',
                'customer_id'   => $request->integer('customer_id') ?: null,
            ]),
            'customers' => Customer::where('status', 'active')->orderBy('name')->get(['id', 'name', 'reference']),
            'packages'  => HostingPackage::where('status', 'active')->orderBy('name')->get(),
            'domains'   => Domain::orderBy('name')->get(['id', 'name', 'extension']),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if (empty($data['expiry_date'])) {
            $start = Carbon::parse($data['start_date']);
            $data['expiry_date'] = match ($data['billing_cycle']) {
                'monthly'   => $start->copy()->addMonth(),
                'quarterly' => $start->copy()->addMonths(3),
                default     => $start->copy()->addYear(),
            };
        }

        if (empty($data['agreed_price'])) {
            $package = HostingPackage::find($data['hosting_package_id']);
            $data['agreed_price'] = $package?->price ?? 0;
        }

        $subscription = Subscription::create($data);
        $subscription->refreshStatus();

        return redirect()->route('subscriptions.show', $subscription)
            ->with('success', "Subscription {$subscription->reference} created. Expiry: " . $subscription->expiry_date->format('d/m/Y'));
    }

    public function show(Subscription $subscription)
    {
        $subscription->load(['customer', 'package', 'domain', 'renewals' => fn($q) => $q->latest()]);
        return view('subscriptions.show', compact('subscription'));
    }

    public function edit(Subscription $subscription)
    {
        return view('subscriptions.edit', [
            'subscription' => $subscription,
            'customers'    => Customer::orderBy('name')->get(['id', 'name', 'reference']),
            'packages'     => HostingPackage::orderBy('name')->get(),
            'domains'      => Domain::orderBy('name')->get(['id', 'name', 'extension']),
        ]);
    }

    public function update(Request $request, Subscription $subscription)
    {
        $data = $this->validated($request, $subscription->id);
        $subscription->update($data);
        $subscription->refreshStatus();

        return redirect()->route('subscriptions.show', $subscription)->with('success', 'Subscription updated.');
    }

    public function destroy(Subscription $subscription)
    {
        $subscription->delete();
        return redirect()->route('subscriptions.index')->with('success', 'Subscription deleted.');
    }

    // ----- Status actions -----

    public function suspend(Subscription $subscription)
    {
        $subscription->update(['status' => 'suspended']);
        return back()->with('success', 'Subscription suspended.');
    }

    public function reactivate(Subscription $subscription)
    {
        $subscription->update(['status' => 'active']);
        $subscription->refreshStatus();
        return back()->with('success', 'Subscription reactivated.');
    }

    public function cancel(Subscription $subscription)
    {
        $subscription->update(['status' => 'cancelled']);
        return back()->with('success', 'Subscription cancelled.');
    }

    // ----- Invoice generation -----

    public function generateInvoice(Subscription $subscription)
    {
        $existing = Invoice::where('reference_type', Subscription::class)
            ->where('reference_id', $subscription->id)
            ->whereIn('status', ['unpaid', 'partially_paid', 'overdue'])
            ->first();

        if ($existing) {
            return redirect()->route('invoices.show', $existing)
                ->with('success', "Invoice {$existing->invoice_number} already exists for this subscription.");
        }

        $amount = (float) $subscription->agreed_price;
        if ($amount <= 0) {
            return back()->with('error', 'Subscription has no agreed price set.');
        }

        $invoice = $this->createRenewalInvoice($subscription, $amount);

        return redirect()->route('invoices.show', $invoice)
            ->with('success', "Invoice {$invoice->invoice_number} generated for {$subscription->reference}.");
    }

    // ----- Renewal workflow -----

    public function showRenewForm(Subscription $subscription)
    {
        $proposedExpiry = $subscription->expiry_date && $subscription->expiry_date->isFuture()
            ? $subscription->expiry_date->copy()->addYear()
            : now()->addYear();

        return view('subscriptions.renew', [
            'subscription'   => $subscription,
            'proposedExpiry' => $proposedExpiry,
            'defaultPrice'   => $subscription->agreed_price,
        ]);
    }

    public function renew(Request $request, Subscription $subscription)
    {
        $data = $request->validate([
            'new_expiry_date' => ['required', 'date', 'after:' . ($subscription->expiry_date?->toDateString() ?? now()->toDateString())],
            'amount'          => ['required', 'numeric', 'min:0'],
            'create_invoice'  => ['nullable', 'boolean'],
            'notes'           => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($data, $subscription, $request) {
            $invoiceId = null;

            if ($request->boolean('create_invoice')) {
                $invoice   = $this->createRenewalInvoice($subscription, (float) $data['amount']);
                $invoiceId = $invoice->id;
            }

            SubscriptionRenewal::create([
                'subscription_id' => $subscription->id,
                'renewal_date'    => now(),
                'new_expiry_date' => $data['new_expiry_date'],
                'amount'          => $data['amount'],
                'invoice_id'      => $invoiceId,
                'notes'           => $data['notes'] ?? null,
            ]);

            $subscription->update([
                'expiry_date' => $data['new_expiry_date'],
                'status'      => 'active',
            ]);
        });

        return redirect()->route('subscriptions.show', $subscription)
            ->with('success', 'Subscription renewed. New expiry: ' . $subscription->fresh()->expiry_date->format('d/m/Y'));
    }

    /**
     * Used by both generateInvoice() and the reminder service.
     */
    public function renewalInvoiceFor(Subscription $subscription): Invoice
    {
        return $this->createRenewalInvoice($subscription, (float) $subscription->agreed_price);
    }

    private function createRenewalInvoice(Subscription $subscription, float $amount): Invoice
    {
        return DB::transaction(function () use ($subscription, $amount) {
            $invoice = Invoice::create([
                'invoice_number'      => Invoice::generateNumber(),
                'customer_id'         => $subscription->customer_id,
                'invoice_type'        => 'hosting_renewal',
                'invoice_date'        => now(),
                'due_date'            => now()->addDays((int) Setting::get('payment_terms_days', 7)),
                'subtotal'            => $amount,
                'discount'            => 0,
                'tax'                 => 0,
                'total'               => $amount,
                'amount_paid'         => 0,
                'outstanding_balance' => $amount,
                'status'              => 'unpaid',
                'reference_type'      => Subscription::class,
                'reference_id'        => $subscription->id,
                'notes'               => "Renewal for subscription {$subscription->reference}",
            ]);

            InvoiceItem::create([
                'invoice_id'  => $invoice->id,
                'description' => "Hosting — {$subscription->package?->name} ({$subscription->reference})",
                'quantity'    => 1,
                'unit_price'  => $amount,
                'discount'    => 0,
                'total'       => $amount,
            ]);

            return $invoice;
        });
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'customer_id'        => ['required', 'exists:customers,id'],
            'hosting_package_id' => ['required', 'exists:hosting_packages,id'],
            'domain_id'          => ['nullable', 'exists:domains,id'],
            'hosting_provider'   => ['nullable', 'string', 'max:255'],
            'hosting_username'   => ['nullable', 'string', 'max:255'],
            'start_date'         => ['required', 'date'],
            'expiry_date'        => ['nullable', 'date', 'after:start_date'],
            'billing_cycle'      => ['required', Rule::in(['monthly', 'quarterly', 'annually'])],
            'agreed_price'       => ['nullable', 'numeric', 'min:0'],
            'discount'           => ['nullable', 'numeric', 'min:0'],
            'tax'                => ['nullable', 'numeric', 'min:0'],
            'status'             => ['required', Rule::in([
                'pending', 'active', 'expiring_soon', 'expired', 'suspended', 'cancelled',
            ])],
            'technical_notes'    => ['nullable', 'string'],
        ]);
    }
}