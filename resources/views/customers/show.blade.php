@extends('layouts.app')
@section('title', $customer->name)
@section('subtitle', "Customer profile — {$customer->reference}")

@section('actions')
    <a href="{{ route('customers.edit', $customer) }}" class="btn-secondary btn-sm">
        <i class="bi bi-pencil"></i> Edit
    </a>
    <form action="{{ route('customers.destroy', $customer) }}" method="POST"
          onsubmit="return confirm('Delete this customer?')">
        @csrf @method('DELETE')
        <button class="btn-danger btn-sm"><i class="bi bi-trash"></i></button>
    </form>
@endsection

@section('content')
<div class="grid grid-cols-1 gap-4 lg:grid-cols-3">

    {{-- Profile --}}
    <div class="lg:col-span-1 space-y-4">
        <div class="card">
            <div class="card-header">Profile</div>
            <div class="card-body space-y-2 text-sm">
                <div class="flex justify-between"><span class="text-slate-500">Reference</span>
                    <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs">{{ $customer->reference }}</code></div>
                <div class="flex justify-between"><span class="text-slate-500">Type</span>
                    <span class="capitalize">{{ $customer->type }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Email</span>
                    <span>{{ $customer->email ?? '—' }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Phone</span>
                    <span>{{ $customer->phone_primary ?? '—' }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Alt. Phone</span>
                    <span>{{ $customer->phone_alternative ?? '—' }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Address</span>
                    <span class="text-right">{{ $customer->address ?? '—' }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">City / Region</span>
                    <span>{{ $customer->city ?? '—' }} / {{ $customer->region ?? '—' }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Country</span>
                    <span>{{ $customer->country }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">TIN</span>
                    <span>{{ $customer->tin ?? '—' }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Status</span>
                    <span class="{{ $customer->status === 'active' ? 'badge-success' : 'badge-muted' }}">
                        {{ ucfirst($customer->status) }}
                    </span></div>
                @if($customer->notes)
                    <hr class="my-2"><p class="text-slate-600">{{ $customer->notes }}</p>
                @endif
            </div>
        </div>

        {{-- Contacts --}}
        <div class="card">
            <div class="card-header">Contacts ({{ $customer->contacts->count() }})</div>
            <div class="card-body">
                @forelse($customer->contacts as $ct)
                    <div class="mb-3 flex items-start justify-between border-b border-slate-100 pb-3">
                        <div class="min-w-0">
                            <p class="font-semibold text-slate-800">{{ $ct->name }}</p>
                            <p class="text-xs text-slate-500">{{ $ct->designation }}</p>
                            <p class="text-xs">{{ $ct->email }}</p>
                            <p class="text-xs">{{ $ct->phone }}</p>
                        </div>
                        <form action="{{ route('customers.contacts.destroy', [$customer, $ct]) }}" method="POST"
                              onsubmit="return confirm('Remove contact?')">
                            @csrf @method('DELETE')
                            <button class="btn-danger btn-sm"><i class="bi bi-x-lg"></i></button>
                        </form>
                    </div>
                @empty
                    <p class="mb-3 text-xs text-slate-400">No contacts yet.</p>
                @endforelse

                <form method="POST" action="{{ route('customers.contacts.store', $customer) }}" class="mt-2 space-y-2">
                    @csrf
                    <input type="text" name="name" class="form-input" placeholder="Name" required>
                    <input type="text" name="designation" class="form-input" placeholder="Designation">
                    <input type="email" name="email" class="form-input" placeholder="Email">
                    <input type="text" name="phone" class="form-input" placeholder="Phone">
                    <button class="btn-primary btn-sm w-full"><i class="bi bi-plus-lg"></i> Add Contact</button>
                </form>
            </div>
        </div>
    </div>

    {{-- Right side: services --}}
    <div class="lg:col-span-2 space-y-4">

        <div class="card">
            <div class="card-header">Hosting Subscriptions ({{ $customer->subscriptions->count() }})</div>
            <div class="card-body p-0">
                <table class="table-base w-full">
                    <thead class="bg-slate-50">
                        <tr><th>Reference</th><th>Package</th><th>Domain</th><th>Expiry</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                    @forelse($customer->subscriptions as $s)
                        <tr>
                            <td>
                                <a href="{{ route('subscriptions.show', $s) }}" class="font-medium text-brand-600 hover:underline">
                                    {{ $s->reference }}
                                </a>
                            </td>
                            <td>{{ $s->package?->name ?? '—' }}</td>
                            <td>{{ $s->domain?->full_name ?? '—' }}</td>
                            <td>{{ $s->expiry_date?->format('d/m/Y') ?? '—' }}</td>
                            <td><span class="badge-muted">{{ ucfirst($s->status) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-6 text-center text-slate-400">No subscriptions.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Domains ({{ $customer->domains->count() }})</div>
            <div class="card-body p-0">
                <table class="table-base w-full">
                    <thead class="bg-slate-50">
                        <tr><th>Domain</th><th>Registrar</th><th>Expiry</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                    @forelse($customer->domains as $d)
                        <tr>
                            <td>
                                <a href="{{ route('domains.show', $d) }}" class="font-medium text-brand-600 hover:underline">
                                    {{ $d->full_name }}
                                </a>
                            </td>
                            <td class="text-slate-600">{{ $d->registrar ?? '—' }}</td>
                            <td>{{ $d->expiry_date?->format('d/m/Y') ?? '—' }}</td>
                            <td><span class="badge-muted">{{ ucfirst(str_replace('_',' ', $d->status)) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-6 text-center text-slate-400">No domains.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Recent Invoices</div>
            <div class="card-body p-0">
                <table class="table-base w-full">
                    <thead class="bg-slate-50">
                        <tr><th>Number</th><th>Date</th><th class="text-right">Total</th><th class="text-right">Balance</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                    @forelse($customer->invoices as $i)
                        <tr>
                            <td><code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs">{{ $i->invoice_number }}</code></td>
                            <td>{{ $i->invoice_date?->format('d/m/Y') }}</td>
                            <td class="text-right">TZS {{ number_format($i->total, 0) }}</td>
                            <td class="text-right">TZS {{ number_format($i->outstanding_balance, 0) }}</td>
                            <td><span class="badge-muted">{{ str_replace('_', ' ', $i->status) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-6 text-center text-slate-400">No invoices.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection