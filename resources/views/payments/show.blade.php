@extends('layouts.app')
@section('title', $payment->payment_reference)
@section('subtitle', "Payment from {$payment->customer->name}")

@section('actions')
    <a href="{{ route('payments.receipt.pdf', $payment) }}" class="btn-secondary btn-sm">
        <i class="bi bi-download"></i> Receipt PDF
    </a>
    @if(! $payment->reversed)
        <a href="{{ route('payments.edit', $payment) }}" class="btn-secondary btn-sm">
            <i class="bi bi-pencil"></i> Edit
        </a>
    @endif
@endsection

@section('content')
<div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
    <div class="card lg:col-span-1">
        <div class="card-header flex items-center justify-between">
            <span>Details</span>
            @if($payment->reversed)
                <span class="badge-danger">Reversed</span>
            @else
                <span class="badge-success">Posted</span>
            @endif
        </div>
        <div class="card-body space-y-2 text-sm">
            <div class="flex justify-between"><span class="text-slate-500">Reference</span><span class="font-mono">{{ $payment->payment_reference }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Customer</span>
                <a href="{{ route('customers.show', $payment->customer) }}" class="text-brand-600 hover:underline">{{ $payment->customer->name }}</a>
            </div>
            <div class="flex justify-between"><span class="text-slate-500">Date</span><span>{{ $payment->payment_date->format('d/m/Y') }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Amount</span><span class="font-semibold">TZS {{ number_format($payment->amount, 0) }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Method</span><span class="capitalize">{{ str_replace('_',' ', $payment->method) }}</span></div>
            @if($payment->transaction_reference)
                <div class="flex justify-between"><span class="text-slate-500">Txn Ref</span><span class="font-mono text-xs">{{ $payment->transaction_reference }}</span></div>
            @endif
            @if($payment->receiving_account)
                <div class="flex justify-between"><span class="text-slate-500">Receiving</span><span>{{ $payment->receiving_account }}</span></div>
            @endif
            <div class="flex justify-between"><span class="text-slate-500">Recorded by</span><span>{{ $payment->recorder?->name ?? '—' }}</span></div>
            @if($payment->reversed)
                <hr class="my-2">
                <p class="text-xs text-red-600">Reversed {{ $payment->reversed_at?->format('d/m/Y H:i') }}</p>
                <p class="text-xs text-slate-600">{{ $payment->reversal_reason }}</p>
            @endif
            @if($payment->notes)
                <hr class="my-2"><p class="text-slate-600">{{ $payment->notes }}</p>
            @endif
        </div>
    </div>

    <div class="lg:col-span-2 space-y-4">
        <div class="card">
            <div class="card-header">Allocations ({{ $payment->allocations->count() }})</div>
            <div class="card-body p-0">
                <table class="table-base w-full">
                    <thead class="bg-slate-50">
                        <tr><th>Invoice</th><th>Date</th><th class="text-right">Amount</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                    @forelse($payment->allocations as $a)
                        <tr>
                            <td>
                                <a href="{{ route('invoices.show', $a->invoice) }}" class="font-medium text-brand-600 hover:underline">
                                    {{ $a->invoice->invoice_number }}
                                </a>
                            </td>
                            <td>{{ $a->invoice->invoice_date->format('d/m/Y') }}</td>
                            <td class="text-right">TZS {{ number_format($a->allocated_amount, 0) }}</td>
                            <td><span class="badge-muted">{{ ucfirst(str_replace('_',' ', $a->invoice->status)) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-6 text-center text-slate-400">Unallocated payment.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if(! $payment->reversed)
            <div class="card">
                <div class="card-header text-red-600">Danger Zone</div>
                <div class="card-body">
                    <p class="mb-3 text-sm text-slate-600">
                        Reversing a payment marks it as <strong>reversed</strong> and removes all its invoice allocations.
                        This action cannot be undone.
                    </p>
                    <form method="POST" action="{{ route('payments.reverse', $payment) }}" class="space-y-2">
                        @csrf
                        <input type="text" name="reason" class="form-input" placeholder="Reason for reversal" required>
                        <button class="btn-danger btn-sm" onclick="return confirm('Reverse this payment?')">
                            <i class="bi bi-arrow-counterclockwise"></i> Reverse Payment
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection