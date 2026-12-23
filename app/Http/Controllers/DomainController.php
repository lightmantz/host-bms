<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Domain;
use App\Models\DomainRenewal;
use Illuminate\Http\Request;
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

        $domains = $query->orderBy('expiry_date')->paginate(15)->withQueryString();

        $extensions = Domain::select('extension')->distinct()->orderBy('extension')->pluck('extension');
        $customers = Customer::orderBy('name')->get(['id', 'name', 'reference']);

        return view('domains.index', compact('domains', 'extensions', 'customers'));
    }

    public function create(Request $request)
    {
        return view('domains.create', [
            'domain' => new Domain([
                'registration_date' => now(),
                'status' => 'active',
                'customer_id' => $request->integer('customer_id') ?: null,
            ]),
            'customers' => Customer::where('status', 'active')->orderBy('name')->get(['id', 'name', 'reference']),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data = $this->splitName($data);

        $domain = Domain::create($data);
        $domain->refreshStatus();

        return redirect()->route('domains.show', $domain)
            ->with('success', "Domain '{$domain->name}' registered.");
    }

    public function show(Domain $domain)
    {
        $domain->load(['customer', 'renewals' => fn($q) => $q->latest(), 'subscriptions.package']);
        return view('domains.show', compact('domain'));
    }

    public function edit(Domain $domain)
    {
        return view('domains.edit', [
            'domain' => $domain,
            'customers' => Customer::orderBy('name')->get(['id', 'name', 'reference']),
        ]);
    }

    public function update(Request $request, Domain $domain)
    {
        $data = $this->validated($request, $domain->id);
        $data = $this->splitName($data);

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
        // If user typed "example.co.tz" and extension is ".co.tz", normalize to base name.
        if (! empty($data['extension']) && str_ends_with($data['name'], $data['extension'])) {
            $data['name'] = substr($data['name'], 0, -strlen($data['extension']));
        }
        // Store extension with leading dot
        if (! empty($data['extension']) && ! str_starts_with($data['extension'], '.')) {
            $data['extension'] = '.' . $data['extension'];
        }
        return $data;
    }
}