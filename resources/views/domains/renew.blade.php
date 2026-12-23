@extends('layouts.app')
@section('title', 'Renew Domain')
@section('subtitle', "Renewal for {$domain->full_name}")

@section('content')
<div class="mx-auto max-w-xl">
    <div class="card">
        <div class="card-body">
            <div class="mb-4 rounded-lg bg-slate-50 p-3 text-sm">
                <div class="flex justify-between"><span class="text-slate-500">Current expiry</span>
                    <span class="font-semibold">{{ $domain->expiry_date?->format('d/m/Y') ?? '—' }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Days remaining</span>
                    <span class="font-semibold">{{ $domain->daysUntilExpiry() ?? '—' }}</span></div>
            </div>

            <form method="POST" action="{{ route('domains.renew', $domain) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="form-label">New Expiry Date <span class="text-red-500">*</span></label>
                    <input type="date" name="new_expiry_date" class="form-input" required
                           value="{{ old('new_expiry_date', optional($domain->expiry_date)->addYear()->toDateString() ?? now()->addYear()->toDateString()) }}">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Cost (TZS) <span class="text-red-500">*</span></label>
                        <input type="number" step="0.01" name="cost" class="form-input" required
                               value="{{ old('cost', $domain->registration_cost) }}">
                    </div>
                    <div>
                        <label class="form-label">Selling Price (TZS) <span class="text-red-500">*</span></label>
                        <input type="number" step="0.01" name="selling_price" class="form-input" required
                               value="{{ old('selling_price', $domain->selling_price) }}">
                    </div>
                </div>
                <div>
                    <label class="form-label">Notes</label>
                    <textarea name="notes" rows="2" class="form-input">{{ old('notes') }}</textarea>
                </div>
                <div class="flex gap-2">
                    <button class="btn-primary"><i class="bi bi-check-lg"></i> Record Renewal</button>
                    <a href="{{ route('domains.show', $domain) }}" class="btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection