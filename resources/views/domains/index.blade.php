@extends('layouts.app')
@section('title', 'Domains')
@section('subtitle', 'Manage registered domains and renewals')

@section('actions')
    <a href="{{ route('exports.domains') }}" class="btn-secondary btn-sm">
        <i class="bi bi-download"></i> Export CSV
    </a>
    <a href="{{ route('domains.create') }}" class="btn-primary btn-sm">
        <i class="bi bi-plus-lg"></i> Register Domain
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="GET" class="mb-4 grid grid-cols-1 gap-2 md:grid-cols-6">
                <input type="text" name="q" value="{{ request('q') }}" class="form-input md:col-span-2"
                       placeholder="Search domain or registrar…">
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    @foreach(['active','expiring_soon','expired','pending_registration','pending_renewal','suspended','cancelled'] as $s)
                        <option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst(str_replace('_',' ', $s)) }}</option>
                    @endforeach
                </select>
                <select name="extension" class="form-select">
                    <option value="">All Extensions</option>
                    @foreach($extensions as $e)
                        <option value="{{ $e }}" @selected(request('extension')===$e)>{{ $e }}</option>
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
                    <a href="{{ route('domains.index') }}" class="btn-secondary btn-sm">Reset</a>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="table-base w-full">
                    <thead class="bg-slate-50">
                        <tr>
                            <th>Domain</th><th>Customer</th><th>Registrar</th>
                            <th>Expiry</th><th>Days Left</th><th>Status</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($domains as $d)
                        @php $days = $d->daysUntilExpiry(); @endphp
                        <tr>
                            <td>
                                <a href="{{ route('domains.show', $d) }}" class="font-semibold text-slate-800 hover:text-brand-600">
                                    {{ $d->full_name }}
                                </a>
                            </td>
                            <td class="text-slate-600">{{ $d->customer?->name ?? '—' }}</td>
                            <td class="text-slate-600">{{ $d->registrar ?? '—' }}</td>
                            <td>{{ $d->expiry_date?->format('d/m/Y') ?? '—' }}</td>
                            <td>
                                @if($days === null) —
                                @elseif($days < 0) <span class="badge-danger">{{ abs($days) }}d ago</span>
                                @elseif($days <= 30) <span class="badge-warn">{{ $days }}d</span>
                                @else <span class="text-slate-600">{{ $days }}d</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $badge = match($d->status) {
                                        'active'        => 'badge-success',
                                        'expiring_soon' => 'badge-warn',
                                        'expired','suspended' => 'badge-danger',
                                        'cancelled'     => 'badge-muted',
                                        default         => 'badge-info',
                                    };
                                @endphp
                                <span class="{{ $badge }}">{{ ucfirst(str_replace('_',' ', $d->status)) }}</span>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <a href="{{ route('domains.show', $d) }}" class="btn-secondary btn-sm" title="View"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('domains.edit', $d) }}" class="btn-secondary btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                <a href="{{ route('domains.renew.form', $d) }}" class="btn-primary btn-sm" title="Renew"><i class="bi bi-arrow-repeat"></i></a>
                                <form action="{{ route('domains.invoice', $d) }}" method="POST" class="inline">
                                    @csrf
                                    <button class="btn-secondary btn-sm" title="Generate Invoice"><i class="bi bi-receipt"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-8 text-center text-slate-400">No domains found.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $domains->links() }}</div>
        </div>
    </div>
@endsection