@extends('layouts.app')
@section('title', $invoice->invoice_number)
@section('subtitle', "Invoice for {$invoice->customer->name}")

@section('actions')
    @if($invoice->status === 'draft')
        <form action="{{ route('invoices.issue', $invoice) }}" method="POST" class="inline">
            @csrf <button class="btn-primary btn-sm"><i class="bi bi-send"></i> Issue Invoice</button>
        </form>
        <a href="{{ route('invoices.edit', $invoice) }}" class="btn-secondary btn-sm"><i class="bi bi-pencil"></i> Edit</a>
    @endif
    <a href="{{ route('invoices.pdf', $invoice) }}" class="btn-secondary btn-sm"><i class="bi bi-download"></i> PDF</a>
    <form action="{{ route('invoices.email', $invoice) }}" method="POST" class="inline">
        @csrf <button class="btn-primary btn-sm"><i class="bi bi-envelope"></i> Email</button>
    </form>
    @if($invoice->outstanding_balance > 0 && ! in_array($invoice->status, ['draft', 'cancelled']))
        <a href="{{ route('payments.create', ['invoice_id' => $invoice->id, 'customer_id' => $invoice->customer_id]) }}"
           class="btn-primary btn-sm"><i class="bi bi-cash-coin"></i> Record Payment</a>
    @endif
    @if(! in_array($invoice->status, ['paid', 'cancelled']))
        <form action="{{ route('invoices.cancel', $invoice) }}" method="POST" class="inline" onsubmit="return confirm('Cancel?')">
            @csrf <button class="btn-danger btn-sm"><i class="bi bi-x-lg"></i> Cancel</button>
        </form>
    @endif
@endsection

@section('content')
<div class="grid grid-cols-1 gap-4 lg:grid-cols-3">

    {{-- Invoice details --}}
    <div class="card lg:col-span-2">
        <div class="card-header flex items-center justify-between">
            <span>{{ $invoice->invoice_number }}</span>
            <span class="{{ match($invoice->status) {
                'paid' => 'badge-success',
                'unpaid' => 'badge-warn',
                'partially_paid' => 'badge-info',
                'overdue' => 'badge-danger',
                'cancelled' => 'badge-muted',
                default => 'badge-muted',
            } }}">{{ ucfirst(str_replace('_', ' ', $invoice->status)) }}</span>
        </div>
        <div class="card-body">
            <div class="mb-4 grid grid-cols-2 gap-3 text-sm">
                <div><span class="text-slate-500">Customer:</span>
                    <a href="{{ route('customers.show', $invoice->customer) }}" class="font-medium text-brand-600">{{ $invoice->customer->name }}</a>
                </div>
                <div><span class="text-slate-500">Type:</span> <span class="capitalize">{{ str_replace('_',' ', $invoice->invoice_type) }}</span></div>
                <div><span class="text-slate-500">Invoice Date:</span> {{ $invoice->invoice_date->format('d/m/Y') }}</div>
                <div><span class="text-slate-500">Due Date:</span> {{ $invoice->due_date->format('d/m/Y') }}</div>
            </div>

            <div class="overflow-x-auto">
                <table class="table-base w-full">
                    <thead class="bg-slate-50">
                        <tr><th>Description</th><th class="text-right">Qty</th><th class="text-right">Unit Price</th><th class="text-right">Discount</th><th class="text-right">Total</th></tr>
                    </thead>
                    <tbody>
                    @foreach($invoice->items as $i)
                        <tr>
                            <td>{{ $i->description }}</td>
                            <td class="text-right">{{ rtrim(rtrim(number_format($i->quantity, 2), '0'), '.') }}</td>
                            <td class="text-right">TZS {{ number_format($i->unit_price, 0) }}</td>
                            <td class="text-right">{{ $i->discount > 0 ? 'TZS '.number_format($i->discount, 0) : '—' }}</td>
                            <td class="text-right font-medium">TZS {{ number_format($i->total, 0) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 flex justify-end">
                <table class="w-72 text-sm">
                    <tr><td class="text-slate-500">Subtotal</td><td class="text-right">TZS {{ number_format($invoice->subtotal, 0) }}</td></tr>
                    @if($invoice->discount > 0)
                        <tr><td class="text-slate-500">Discount</td><td class="text-right text-red-600">- TZS {{ number_format($invoice->discount, 0) }}</td></tr>
                    @endif
                    @if($invoice->tax > 0)
                        <tr><td class="text-slate-500">Tax</td><td class="text-right">TZS {{ number_format($invoice->tax, 0) }}</td></tr>
                    @endif
                    <tr class="border-t border-slate-200"><td class="pt-2 font-semibold">Total</td><td class="pt-2 text-right font-bold">TZS {{ number_format($invoice->total, 0) }}</td></tr>
                    <tr><td class="text-slate-500">Paid</td><td class="text-right text-emerald-600">TZS {{ number_format($invoice->amount_paid, 0) }}</td></tr>
                    <tr><td class="font-semibold">Balance</td><td class="text-right font-bold {{ $invoice->outstanding_balance > 0 ? 'text-red-600' : 'text-emerald-600' }}">TZS {{ number_format($invoice->outstanding_balance, 0) }}</td></tr>
                </table>
            </div>

            @if($invoice->notes)
                <div class="mt-4 rounded-lg bg-slate-50 p-3 text-sm">
                    <p class="text-xs text-slate-500">Notes</p>
                    <p>{{ $invoice->notes }}</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Right column --}}
    <div class="lg:col-span-1 space-y-4">
        <div class="card">
            <div class="card-header">Payments Applied ({{ $invoice->allocations->count() }})</div>
            <div class="card-body">
                @forelse($invoice->allocations as $a)
                    <div class="mb-3 border-b border-slate-100 pb-3 last:border-0 last:pb-0">
                        <div class="flex justify-between">
                            <a href="{{ route('payments.show', $a->payment) }}" class="font-medium text-brand-600">{{ $a->payment->payment_reference }}</a>
                            <span class="font-semibold">TZS {{ number_format($a->allocated_amount, 0) }}</span>
                        </div>
                        <div class="text-xs text-slate-500">
                            {{ $a->payment->payment_date->format('d/m/Y') }} · {{ ucwords(str_replace('_',' ', $a->payment->method)) }}
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400">No payments yet.</p>
                @endforelse
            </div>
        </div>

        @if($invoice->reference_type)
            <div class="card">
                <div class="card-header">Linked Record</div>
                <div class="card-body text-sm">
                    <p class="text-slate-500">{{ class_basename($invoice->reference_type) }} #{{ $invoice->reference_id }}</p>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection