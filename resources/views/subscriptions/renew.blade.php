@extends('layouts.app')
@section('title', 'Renew Subscription')
@section('subtitle', "Renewal for {$subscription->reference}")

@section('content')
<div class="mx-auto max-w-xl">
    <div class="card">
        <div class="card-body">
            <div class="mb-4 rounded-lg bg-slate-50 p-3 text-sm space-y-1">
                <div class="flex justify-between"><span class="text-slate-500">Customer</span><span class="font-semibold">{{ $subscription->customer->name }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Package</span><span>{{ $subscription->package?->name }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Current expiry</span><span class="font-semibold">{{ $subscription->expiry_date?->format('d/m/Y') }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Days remaining</span><span>{{ $subscription->daysUntilExpiry() ?? '—' }}</span></div>
            </div>

            <form method="POST" action="{{ route('subscriptions.renew', $subscription) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="form-label">New Expiry Date <span class="text-red-500">*</span></label>
                    <input type="date" name="new_expiry_date" class="form-input" required
                           value="{{ old('new_expiry_date', $proposedExpiry->toDateString()) }}">
                </div>
                <div>
                    <label class="form-label">Renewal Amount (TZS) <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" name="amount" class="form-input" required
                           value="{{ old('amount', $defaultPrice) }}">
                </div>
                <label class="flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="create_invoice" value="1" @checked(old('create_invoice', true))
                           class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                    Generate renewal invoice
                </label>
                <div>
                    <label class="form-label">Notes</label>
                    <textarea name="notes" rows="2" class="form-input">{{ old('notes') }}</textarea>
                </div>
                <div class="flex gap-2">
                    <button class="btn-primary"><i class="bi bi-check-lg"></i> Confirm Renewal</button>
                    <a href="{{ route('subscriptions.show', $subscription) }}" class="btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection