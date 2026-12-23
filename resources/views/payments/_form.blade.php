@csrf
@php
    $existingAllocs = old('allocations', isset($payment) && $payment->exists
        ? $payment->allocations->map(fn($a) => [
            'invoice_id' => $a->invoice_id,
            'amount'     => $a->allocated_amount,
        ])->toArray()
        : []
    );
@endphp

<div class="grid grid-cols-1 gap-4 md:grid-cols-12">

    <div class="md:col-span-6">
        <label class="form-label">Customer <span class="text-red-500">*</span></label>
        <select name="customer_id" id="customer_id" class="form-select" required>
            <option value="">— Select —</option>
            @foreach($customers as $c)
                <option value="{{ $c->id }}" @selected(old('customer_id', $payment->customer_id ?? '')==$c->id)>
                    {{ $c->name }} ({{ $c->reference }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="md:col-span-3">
        <label class="form-label">Payment Date <span class="text-red-500">*</span></label>
        <input type="date" name="payment_date" class="form-input" required
               value="{{ old('payment_date', $payment->payment_date?->toDateString() ?? now()->toDateString()) }}">
    </div>

    <div class="md:col-span-3">
        <label class="form-label">Amount (TZS) <span class="text-red-500">*</span></label>
        <input type="number" step="0.01" name="amount" id="amount" class="form-input" required
               value="{{ old('amount', $payment->amount ?? '') }}">
    </div>

    <div class="md:col-span-4">
        <label class="form-label">Method <span class="text-red-500">*</span></label>
        <select name="method" class="form-select" required>
            @foreach(['mpesa','airtel_money','tigo_pesa','halopesa','bank_transfer','cash','other'] as $m)
                <option value="{{ $m }}" @selected(old('method', $payment->method ?? 'mpesa')===$m)>
                    {{ ucwords(str_replace('_', ' ', $m)) }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="md:col-span-4">
        <label class="form-label">Transaction Reference</label>
        <input type="text" name="transaction_reference" class="form-input"
               value="{{ old('transaction_reference', $payment->transaction_reference ?? '') }}">
    </div>

    <div class="md:col-span-4">
        <label class="form-label">Receiving Account</label>
        <input type="text" name="receiving_account" class="form-input"
               value="{{ old('receiving_account', $payment->receiving_account ?? '') }}">
    </div>

    <div class="md:col-span-12">
        <label class="form-label">Allocations to Invoices</label>
        <p class="mb-2 text-xs text-slate-500">
            Allocate this payment to one or more open invoices. Leave invoice blank to record an unallocated payment.
        </p>
        <div id="allocations-wrap" class="space-y-2">
            @foreach($openInvoices as $inv)
                @php
                    $preset = collect($existingAllocs)->firstWhere('invoice_id', $inv->id);
                    $preselected = $preset || (isset($preselectInvoice) && $preselectInvoice == $inv->id);
                @endphp
                <div class="flex items-center gap-2 rounded-lg border border-slate-200 p-2 {{ $preselected ? 'bg-brand-50/40' : '' }}">
                    <input type="checkbox" name="allocations[{{ $inv->id }}][invoice_id]" value="{{ $inv->id }}"
                           @checked($preselected) class="alloc-toggle rounded border-slate-300 text-brand-600"
                           id="alloc-{{ $inv->id }}" data-target="alloc-amount-{{ $inv->id }}">
                    <label for="alloc-{{ $inv->id }}" class="flex-1 cursor-pointer text-sm">
                        <span class="font-semibold">{{ $inv->invoice_number }}</span>
                        <span class="text-slate-500"> · {{ $inv->invoice_type }}</span>
                        <span class="text-slate-500"> · due {{ $inv->due_date?->format('d/m/Y') }}</span>
                        <span class="ml-2 text-xs text-red-600">Balance: TZS {{ number_format($inv->outstanding_balance, 0) }}</span>
                    </label>
                    <input type="number" step="0.01" name="allocations[{{ $inv->id }}][amount]"
                           id="alloc-amount-{{ $inv->id }}"
                           class="form-input w-32" placeholder="Amount"
                           value="{{ $preset['amount'] ?? '' }}" @disabled(!$preselected)>
                </div>
            @endforeach
            @if($openInvoices->isEmpty())
                <p class="text-xs text-slate-400">No open invoices for this customer.</p>
            @endif
        </div>
    </div>

    <div class="md:col-span-12">
        <label class="form-label">Notes</label>
        <textarea name="notes" rows="2" class="form-input">{{ old('notes', $payment->notes ?? '') }}</textarea>
    </div>
</div>

<div class="mt-6 flex gap-2">
    <button class="btn-primary"><i class="bi bi-check-lg"></i> Save Payment</button>
    <a href="{{ route('payments.index') }}" class="btn-secondary">Cancel</a>
</div>

@push('scripts')
<script>
    document.querySelectorAll('.alloc-toggle').forEach(cb => {
        cb.addEventListener('change', () => {
            const target = document.getElementById(cb.dataset.target);
            if (target) {
                target.disabled = !cb.checked;
                if (cb.checked && !target.value) {
                    const amountField = document.getElementById('amount');
                    if (amountField.value) target.value = amountField.value;
                }
            }
        });
    });
</script>
@endpush