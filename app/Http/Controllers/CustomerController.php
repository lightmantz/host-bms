<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerContact;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::query();

        if ($q = $request->string('q')->toString()) {
            $query->where(fn($qr) => $qr
                ->where('name', 'like', "%{$q}%")
                ->orWhere('reference', 'like', "%{$q}%")
                ->orWhere('email', 'like', "%{$q}%")
                ->orWhere('phone_primary', 'like', "%{$q}%"));
        }

        if ($status = $request->string('status')->toString()) {
            $query->where('status', $status);
        }

        if ($type = $request->string('type')->toString()) {
            $query->where('type', $type);
        }

        $customers = $query->orderBy('name')->paginate(15)->withQueryString();

        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create', ['customer' => new Customer(['type' => 'individual', 'status' => 'active', 'country' => 'Tanzania'])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $customer = Customer::create($data);

        return redirect()->route('customers.show', $customer)
            ->with('success', "Customer {$customer->reference} created.");
    }

    public function show(Customer $customer)
    {
        $customer->load([
            'contacts',
            'domains' => fn($q) => $q->latest(),
            'subscriptions' => fn($q) => $q->with('package', 'domain')->latest(),
            'invoices' => fn($q) => $q->latest()->limit(20),
            'payments' => fn($q) => $q->latest()->limit(20),
        ]);

        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $data = $this->validated($request, $customer->id);
        $customer->update($data);

        return redirect()->route('customers.show', $customer)
            ->with('success', 'Customer updated.');
    }

    public function destroy(Customer $customer)
    {
        if ($customer->invoices()->exists() || $customer->payments()->exists()) {
            $customer->update(['status' => 'inactive']);
            $customer->delete(); // soft delete
            return redirect()->route('customers.index')
                ->with('success', 'Customer archived (has financial records).');
        }

        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Customer deleted.');
    }

    // Contacts
    public function storeContact(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'designation' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
        ]);
        $customer->contacts()->create($validated);

        return back()->with('success', 'Contact added.');
    }

    public function destroyContact(Customer $customer, CustomerContact $contact)
    {
        abort_unless($contact->customer_id === $customer->id, 404);
        $contact->delete();
        return back()->with('success', 'Contact removed.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'type'               => ['required', Rule::in(['individual', 'company'])],
            'name'               => ['required', 'string', 'max:255'],
            'contact_person'     => ['nullable', 'string', 'max:255'],
            'email'              => ['nullable', 'email', 'max:255'],
            'phone_primary'      => ['nullable', 'string', 'max:50'],
            'phone_alternative'  => ['nullable', 'string', 'max:50'],
            'address'            => ['nullable', 'string', 'max:255'],
            'city'               => ['nullable', 'string', 'max:100'],
            'region'             => ['nullable', 'string', 'max:100'],
            'country'            => ['nullable', 'string', 'max:100'],
            'tin'                => ['nullable', 'string', 'max:50'],
            'notes'              => ['nullable', 'string'],
            'status'             => ['required', Rule::in(['active', 'inactive'])],
        ]);
    }
}