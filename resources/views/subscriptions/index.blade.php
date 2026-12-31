@extends('layouts.app')
@section('title', 'Hosting Subscriptions')
@section('subtitle', 'Manage hosting accounts and renewals')

@section('actions')
    <a href="{{ route('exports.subscriptions') }}" class="btn-secondary btn-sm">
        <i class="bi bi-download"></i> Export CSV
    </a>
    <a href="{{ route('subscriptions.create') }}" class="btn-primary btn-sm">
        <i class="bi bi-plus-lg"></i> New Subscription
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="GET" class="mb-4 grid grid-cols-1 gap-2 md:grid-cols-6">
                <input type="text" name="q" value="{{ request('q') }}" class="form-input md:col-span-2"
                       placeholder="Reference, customer or domain…">
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    @foreach(['pending','active','expiring_soon','expired','suspended','cancelled'] as $s)
                        <option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst(str_replace('_',' ', $s)) }}</option>
                    @endforeach
                </select>
                <select name="package_id" class="form-select">
                    <option value="">All Packages</option>
                    @foreach($packages as $p)
                        <option value="{{ $p->id }}" @selected(request('package_id')==$p->id)>{{ $p->name }}</option>
                    @endforeach
                </select>
                <select name="customer_id" class="form-select md:col-span-2">
                    <option value="">All Customers</option>
                    @foreach($customers as $c)
                        <option value="{{ $c->id }}" @selected(request('customer_id')==$c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
                <div class="md:col-span-6 flex gap-2">
                    <button class="btn-primary btn-sm"><i class="bi bi-search"></i> Search</button>
                    <a href="{{ route('subscriptions.index') }}" class="btn-secondary btn-sm">Reset</a>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="table-base w-full">
                    <thead class="bg-slate-50">
                        <tr>
                            <th>Reference</th><th>Customer</th><th>Package</th><th>Domain</th>
                            <th>Expiry</th><th>Days</th><th>Price</th><th>Status</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($subscriptions as $s)
                        @php $days = $s->daysUntilExpiry(); @endphp
                        <tr>
                            <td><a href="{{ route('subscriptions.show', $s) }}" class="font-medium text-brand-600 hover:underline">{{ $s->reference }}</a></td>
                            <td class="text-slate-600">{{ $s->customer?->name ?? '—' }}</td>
                            <td>{{ $s->package?->name ?? '—' }}</td>
                            <td class="text-slate-600">{{ $s->domain?->full_name ?? '—' }}</td>
                            <td>{{ $s->expiry_date?->format('d/m/Y') ?? '—' }}</td>
                            <td>
                                @if($days === null) —
                                @elseif($days < 0) <span class="badge-danger">{{ abs($days) }}d ago</span>
                                @elseif($days <= 30) <span class="badge-warn">{{ $days }}d</span>
                                @else {{ $days }}d @endif
                            </td>
                            <td>TZS {{ number_format($s->agreed_price, 0) }}</td>
                            <td>
                                @php
                                    $badge = match($s->status) {
                                        'active' => 'badge-success',
                                        'expiring_soon' => 'badge-warn',
                                        'expired', 'suspended' => 'badge-danger',
                                        'cancelled' => 'badge-muted',
                                        default => 'badge-info',
                                    };
                                @endphp
                                <span class="{{ $badge }}">{{ ucfirst(str_replace('_',' ', $s->status)) }}</span>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <a href="{{ route('subscriptions.show', $s) }}" class="btn-secondary btn-sm" title="View"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('subscriptions.edit', $s) }}" class="btn-secondary btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                <a href="{{ route('subscriptions.renew.form', $s) }}" class="btn-primary btn-sm" title="Renew"><i class="bi bi-arrow-repeat"></i></a>
                                <form action="{{ route('subscriptions.invoice', $s) }}" method="POST" class="inline">
                                    @csrf
                                    <button class="btn-secondary btn-sm" title="Generate Invoice"><i class="bi bi-receipt"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="py-8 text-center text-slate-400">No subscriptions found.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $subscriptions->links() }}</div>
        </div>
    </div>
@endsection