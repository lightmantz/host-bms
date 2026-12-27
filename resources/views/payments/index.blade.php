@extends('layouts.app')
@section('title', 'Payments')
@section('subtitle', 'All customer payments & receipts')

@section('actions')
    <a href="{{ route('exports.payments') }}" class="btn-secondary btn-sm">
        <i class="bi bi-download"></i> Export CSV
    </a>
    <a href="{{ route('payments.create') }}" class="btn-primary btn-sm">
        <i class="bi bi-plus-lg"></i> Record Payment
    </a>
@endsection

@section('content')

    <div class="mb-5 grid grid-cols-1 gap-4 md:grid-cols-4">
        <div class="card p-4">
            <p class="text-xs text-slate-500">Total Received</p>
            <p class="mt-1 text-2xl font-bold text-emerald-600">TZS {{ number_format($summary['total'], 0) }}</p>
        </div>
        <div class="card p-4">
            <p class="text-xs text-slate-500">Payments</p>
            <p class="mt-1 text-2xl font-bold text-slate-800">{{ number_format($summary['count']) }}</p>
        </div>
        <div class="card p-4">
            <p class="text-xs text-slate-500">Allocated</p>
            <p class="mt-1 text-2xl font-bold text-slate-800">TZS {{ number_format($summary['allocated'], 0) }}</p>
        </div>
        <div class="card p-4">
            <p class="text-xs text-slate-500">Reversed</p>
            <p class="mt-1 text-2xl font-bold text-red-600">{{ $summary['reversed'] }}</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="GET" class="mb-4 grid grid-cols-1 gap-2 md:grid-cols-6">
                <input type="text" name="q" value="{{ request('q') }}" class="form-input md:col-span-3"
                       placeholder="Reference, transaction or customer…">
                <select name="method" class="form-select md:col-span-2">
                    <option value="">All Methods</option>
                    @foreach(['mpesa','airtel_money','tigo_pesa','halopesa','bank_transfer','cash','other'] as $m)
                        <option value="{{ $m }}" @selected(request('method')===$m)>{{ ucwords(str_replace('_',' ', $m)) }}</option>
                    @endforeach
                </select>
                <div class="flex gap-2">
                    <button class="btn-primary btn-sm"><i class="bi bi-search"></i> Filter</button>
                    <a href="{{ route('payments.index') }}" class="btn-secondary btn-sm">Reset</a>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="table-base w-full">
                    <thead class="bg-slate-50">
                        <tr>
                            <th>Reference</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Method</th>
                            <th class="text-right">Amount</th>
                            <th>Status</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($payments as $p)
                        <tr>
                            <td>
                                <a href="{{ route('payments.show', $p) }}" class="font-medium text-brand-600 hover:underline">
                                    {{ $p->payment_reference }}
                                </a>
                            </td>
                            <td class="text-slate-600">{{ $p->customer?->name ?? '—' }}</td>
                            <td>{{ $p->payment_date->format('d/m/Y') }}</td>
                            <td class="capitalize text-slate-600">{{ str_replace('_', ' ', $p->method) }}</td>
                            <td class="text-right font-semibold">TZS {{ number_format($p->amount, 0) }}</td>
                            <td>
                                @if($p->reversed)
                                    <span class="badge-danger">Reversed</span>
                                @else
                                    <span class="badge-success">Posted</span>
                                @endif
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <a href="{{ route('payments.show', $p) }}" class="btn-secondary btn-sm"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('payments.receipt.pdf', $p) }}" class="btn-secondary btn-sm"><i class="bi bi-download"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-10 text-center text-slate-400">No payments recorded yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $payments->links() }}</div>
        </div>
    </div>
@endsection