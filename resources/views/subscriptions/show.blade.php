@extends('layouts.app')
@section('title', $subscription->reference)
@section('subtitle', 'Subscription details & renewal history')

@section('actions')
    <form action="{{ route('subscriptions.invoice', $subscription) }}" method="POST" class="inline">
        @csrf
        <button class="btn-secondary btn-sm"><i class="bi bi-receipt"></i> Generate Invoice</button>
    </form>
    <a href="{{ route('subscriptions.renew.form', $subscription) }}" class="btn-primary btn-sm">
        <i class="bi bi-arrow-repeat"></i> Renew
    </a>
    <a href="{{ route('subscriptions.edit', $subscription) }}" class="btn-secondary btn-sm">
        <i class="bi bi-pencil"></i> Edit
    </a>
    @if($subscription->status === 'active')
        <form action="{{ route('subscriptions.suspend', $subscription) }}" method="POST" class="inline">
            @csrf <button class="btn-secondary btn-sm" onclick="return confirm('Suspend?')">
                <i class="bi bi-pause"></i> Suspend
            </button>
        </form>
    @elseif($subscription->status === 'suspended')
        <form action="{{ route('subscriptions.reactivate', $subscription) }}" method="POST" class="inline">
            @csrf <button class="btn-primary btn-sm"><i class="bi bi-play"></i> Reactivate</button>
        </form>
    @endif
    @if(!in_array($subscription->status, ['cancelled']))
        <form action="{{ route('subscriptions.cancel', $subscription) }}" method="POST" class="inline"
              onsubmit="return confirm('Cancel subscription?')">
            @csrf <button class="btn-danger btn-sm"><i class="bi bi-x-lg"></i> Cancel</button>
        </form>
    @endif
@endsection

@section('content')
<div class="grid grid-cols-1 gap-4 lg:grid-cols-3">

    <div class="card lg:col-span-1">
        <div class="card-header">Details</div>
        <div class="card-body space-y-2 text-sm">
            <div class="flex justify-between"><span class="text-slate-500">Reference</span><span class="font-semibold">{{ $subscription->reference }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Customer</span>
                <a href="{{ route('customers.show', $subscription->customer) }}" class="font-medium text-brand-600 hover:underline">{{ $subscription->customer->name }}</a>
            </div>
            <div class="flex justify-between"><span class="text-slate-500">Package</span><span>{{ $subscription->package?->name ?? '—' }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Domain</span>
                @if($subscription->domain)
                    <a href="{{ route('domains.show', $subscription->domain) }}" class="text-brand-600 hover:underline">{{ $subscription->domain->full_name }}</a>
                @else — @endif
            </div>
            <div class="flex justify-between"><span class="text-slate-500">Cycle</span><span class="capitalize">{{ $subscription->billing_cycle }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Start</span><span>{{ $subscription->start_date?->format('d/m/Y') }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Expiry</span><span>{{ $subscription->expiry_date?->format('d/m/Y') }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Days left</span>
                @php $days = $subscription->daysUntilExpiry(); @endphp
                @if($days === null) — @elseif($days < 0) <span class="badge-danger">{{ abs($days) }} days ago</span>
                @elseif($days <= 30) <span class="badge-warn">{{ $days }} days</span>
                @else {{ $days }} days @endif
            </div>
            <div class="flex justify-between"><span class="text-slate-500">Price</span><span>TZS {{ number_format($subscription->agreed_price, 0) }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Discount</span><span>TZS {{ number_format($subscription->discount, 0) }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Tax</span><span>TZS {{ number_format($subscription->tax, 0) }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Status</span>
                <span class="{{ match($subscription->status) {
                    'active' => 'badge-success',
                    'expiring_soon' => 'badge-warn',
                    'expired','suspended' => 'badge-danger',
                    'cancelled' => 'badge-muted',
                    default => 'badge-info',
                } }}">{{ ucfirst(str_replace('_',' ', $subscription->status)) }}</span>
            </div>
            <hr class="my-2">
            <div class="flex justify-between"><span class="text-slate-500">Provider</span><span>{{ $subscription->hosting_provider ?? '—' }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Username</span><span>{{ $subscription->hosting_username ?? '—' }}</span></div>
            @if($subscription->technical_notes)
                <hr class="my-2"><p class="text-slate-600">{{ $subscription->technical_notes }}</p>
            @endif
        </div>
    </div>

    <div class="card lg:col-span-2">
        <div class="card-header">Renewal History ({{ $subscription->renewals->count() }})</div>
        <div class="card-body p-0">
            <table class="table-base w-full">
                <thead class="bg-slate-50">
                    <tr><th>Renewal Date</th><th>New Expiry</th><th>Amount</th><th>Invoice</th><th>Notes</th></tr>
                </thead>
                <tbody>
                @forelse($subscription->renewals as $r)
                    <tr>
                        <td>{{ $r->renewal_date?->format('d/m/Y') }}</td>
                        <td>{{ $r->new_expiry_date?->format('d/m/Y') }}</td>
                        <td>TZS {{ number_format($r->amount, 0) }}</td>
                        <td>
                            @if($r->invoice_id)
                                <span class="badge-info">#{{ $r->invoice_id }}</span>
                            @else — @endif
                        </td>
                        <td class="text-slate-500">{{ $r->notes ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-6 text-center text-slate-400">No renewals yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection