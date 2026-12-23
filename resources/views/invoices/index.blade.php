@extends('layouts.app')
@section('title', 'Invoices')
@section('subtitle', 'Track all customer invoices and balances')

@section('actions')
    <a href="{{ route('invoices.create') }}" class="btn-primary btn-sm">
        <i class="bi bi-plus-lg"></i> New Invoice
    </a>
@endsection

@section('content')

    {{-- Summary strip --}}
    <div class="mb-5 grid grid-cols-1 gap-4 md:grid-cols-3">
        <div class="card p-4">
            <p class="text-xs text-slate-500">Unpaid Invoices</p>
            <p class="mt-1 text-2xl font-bold text-slate-800">{{ $summary['unpaid'] }}</p>
        </div>
        <div class="card p-4">
            <p class="text-xs text-slate-500">Overdue</p>
            <p class="mt-1 text-2xl font-bold text-red-600">{{ $summary['overdue'] }}</p>
        </div>
        <div class="card p-4">
            <p class="text-xs text-slate-500">Total Outstanding</p>
            <p class="mt-1 text-2xl font-bold text-amber-600">TZS {{ number_format($summary['outstanding'], 0) }}</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body">

            {{-- Filters --}}
            <form method="GET" class="mb-4 grid grid-cols-1 gap-2 md:grid-cols-6">
                <input type="text" name="q" value="{{ request('q') }}" class="form-input md:col-span-2"
                       placeholder="Invoice # or customer…">
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    @foreach(['draft','unpaid','partially_paid','paid','overdue','cancelled'] as $s)
                        <option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst(str_replace('_',' ', $s)) }}</option>
                    @endforeach
                </select>
                <select name="invoice_type" class="form-select">
                    <option value="">All Types</option>
                    @foreach(['hosting_subscription','domain_registration','domain_renewal','hosting_renewal','computer_repair','product_sale','website_development','general_service'] as $t)
                        <option value="{{ $t }}" @selected(request('invoice_type')===$t)>{{ ucfirst(str_replace('_',' ', $t)) }}</option>
                    @endforeach
                </select>
                <select name="customer_id" class="form-select">
                    <option value="">All Customers</option>
                    @foreach($customers as $c)
                        <option value="{{ $c->id }}" @selected(request('customer_id')==$c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
                <div class="flex gap-2">
                    <button class="btn-primary btn-sm"><i class="bi bi-search"></i> Filter</button>
                    <a href="{{ route('invoices.index') }}" class="btn-secondary btn-sm">Reset</a>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="table-base w-full">
                    <thead class="bg-slate-50">
                        <tr>
                            <th>Invoice #</th>
                            <th>Customer</th>
                            <th>Type</th>
                            <th>Date</th>
                            <th>Due</th>
                            <th class="text-right">Total</th>
                            <th class="text-right">Balance</th>
                            <th>Status</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($invoices as $inv)
                        <tr>
                            <td>
                                <a href="{{ route('invoices.show', $inv) }}" class="font-medium text-brand-600 hover:underline">
                                    {{ $inv->invoice_number }}
                                </a>
                            </td>
                            <td class="text-slate-600">{{ $inv->customer?->name ?? '—' }}</td>
                            <td class="text-slate-600 capitalize text-xs">{{ str_replace('_', ' ', $inv->invoice_type) }}</td>
                            <td>{{ $inv->invoice_date?->format('d/m/Y') }}</td>
                            <td>{{ $inv->due_date?->format('d/m/Y') }}</td>
                            <td class="text-right">TZS {{ number_format($inv->total, 0) }}</td>
                            <td class="text-right font-semibold {{ $inv->outstanding_balance > 0 ? 'text-red-600' : 'text-emerald-600' }}">
                                TZS {{ number_format($inv->outstanding_balance, 0) }}
                            </td>
                            <td>
                                @php
                                    $badge = match($inv->status) {
                                        'paid' => 'badge-success',
                                        'unpaid' => 'badge-warn',
                                        'partially_paid' => 'badge-info',
                                        'overdue' => 'badge-danger',
                                        'cancelled' => 'badge-muted',
                                        default => 'badge-muted',
                                    };
                                @endphp
                                <span class="{{ $badge }}">{{ ucfirst(str_replace('_', ' ', $inv->status)) }}</span>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <a href="{{ route('invoices.show', $inv) }}" class="btn-secondary btn-sm" title="View"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('invoices.pdf', $inv) }}" class="btn-secondary btn-sm" title="PDF"><i class="bi bi-download"></i></a>
                                @if($inv->outstanding_balance > 0 && $inv->status !== 'draft' && $inv->status !== 'cancelled')
                                    <a href="{{ route('payments.create', ['invoice_id' => $inv->id, 'customer_id' => $inv->customer_id]) }}"
                                       class="btn-primary btn-sm" title="Record Payment"><i class="bi bi-cash-coin"></i></a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="py-10 text-center text-slate-400">No invoices yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $invoices->links() }}</div>
        </div>
    </div>
@endsection