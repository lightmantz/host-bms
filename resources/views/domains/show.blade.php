@extends('layouts.app')
@section('title', $domain->full_name)
@section('subtitle', 'Domain details & renewal history')

@section('actions')
    <form action="{{ route('domains.invoice', $domain) }}" method="POST" class="inline">
        @csrf
        <button class="btn-secondary btn-sm"><i class="bi bi-receipt"></i> Generate Invoice</button>
    </form>
    <a href="{{ route('domains.renew.form', $domain) }}" class="btn-primary btn-sm">
        <i class="bi bi-arrow-repeat"></i> Renew
    </a>
    <a href="{{ route('domains.edit', $domain) }}" class="btn-secondary btn-sm">
        <i class="bi bi-pencil"></i> Edit
    </a>
    <form action="{{ route('domains.destroy', $domain) }}" method="POST"
          onsubmit="return confirm('Delete this domain?')">
        @csrf @method('DELETE')
        <button class="btn-danger btn-sm"><i class="bi bi-trash"></i></button>
    </form>
@endsection

@section('content')
<div class="grid grid-cols-1 gap-4 lg:grid-cols-3">

    <div class="card lg:col-span-1">
        <div class="card-header">Details</div>
        <div class="card-body space-y-2 text-sm">
            <div class="flex justify-between"><span class="text-slate-500">Domain</span><span class="font-semibold">{{ $domain->full_name }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Customer</span>
                <a href="{{ route('customers.show', $domain->customer) }}" class="font-medium text-brand-600 hover:underline">{{ $domain->customer->name }}</a>
            </div>
            <div class="flex justify-between"><span class="text-slate-500">Registrar</span><span>{{ $domain->registrar ?? '—' }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Registered</span><span>{{ $domain->registration_date?->format('d/m/Y') ?? '—' }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Expiry</span><span>{{ $domain->expiry_date?->format('d/m/Y') ?? '—' }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Days left</span>
                @php $days = $domain->daysUntilExpiry(); @endphp
                @if($days === null) — @elseif($days < 0) <span class="badge-danger">{{ abs($days) }} days ago</span>
                @elseif($days <= 30) <span class="badge-warn">{{ $days }} days</span>
                @else {{ $days }} days @endif
            </div>
            <div class="flex justify-between"><span class="text-slate-500">Cost</span><span>TZS {{ number_format($domain->registration_cost, 0) }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Selling Price</span><span>TZS {{ number_format($domain->selling_price, 0) }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Auto-renewal</span><span>{{ $domain->auto_renewal ? 'Yes' : 'No' }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Nameservers</span><span class="max-w-[60%] truncate text-right" title="{{ $domain->nameservers }}">{{ $domain->nameservers ?? '—' }}</span></div>
            @if($domain->notes)
                <hr class="my-2"><p class="text-slate-600">{{ $domain->notes }}</p>
            @endif
        </div>
    </div>

    <div class="card lg:col-span-2">
        <div class="card-header">Renewal History ({{ $domain->renewals->count() }})</div>
        <div class="card-body p-0">
            <table class="table-base w-full">
                <thead class="bg-slate-50">
                    <tr><th>Renewal Date</th><th>New Expiry</th><th>Cost</th><th>Price</th><th>Notes</th></tr>
                </thead>
                <tbody>
                @forelse($domain->renewals as $r)
                    <tr>
                        <td>{{ $r->renewal_date?->format('d/m/Y') }}</td>
                        <td>{{ $r->new_expiry_date?->format('d/m/Y') }}</td>
                        <td>TZS {{ number_format($r->cost, 0) }}</td>
                        <td>TZS {{ number_format($r->selling_price, 0) }}</td>
                        <td class="text-slate-500">{{ $r->notes ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-6 text-center text-slate-400">No renewals yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($domain->subscriptions->count())
    <div class="card lg:col-span-3">
        <div class="card-header">Linked Hosting Subscriptions</div>
        <div class="card-body p-0">
            <table class="table-base w-full">
                <thead class="bg-slate-50"><tr><th>Reference</th><th>Package</th><th>Expiry</th><th>Status</th></tr></thead>
                <tbody>
                @foreach($domain->subscriptions as $s)
                    <tr>
                        <td><a href="{{ route('subscriptions.show', $s) }}" class="font-medium text-brand-600 hover:underline">{{ $s->reference }}</a></td>
                        <td>{{ $s->package?->name }}</td>
                        <td>{{ $s->expiry_date?->format('d/m/Y') }}</td>
                        <td><span class="badge-muted">{{ ucfirst($s->status) }}</span></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection