@extends('layouts.app')
@section('title', 'Financial Report')
@section('subtitle', "Income vs Expenses · {$from} to {$to}")

@section('content')
    @include('reports._filter')

    <div class="mb-5 grid grid-cols-2 gap-4 md:grid-cols-4">
        <div class="card p-4"><p class="text-xs text-slate-500">Invoiced</p>
            <p class="text-2xl font-bold text-slate-800">TZS {{ number_format($invoiced, 0) }}</p></div>
        <div class="card p-4"><p class="text-xs text-slate-500">Cash Collected</p>
            <p class="text-2xl font-bold text-emerald-600">TZS {{ number_format($income, 0) }}</p></div>
        <div class="card p-4"><p class="text-xs text-slate-500">Expenses</p>
            <p class="text-2xl font-bold text-red-600">TZS {{ number_format($expenses, 0) }}</p></div>
        <div class="card p-4"><p class="text-xs text-slate-500">Profit (Cash)</p>
            <p class="text-2xl font-bold {{ $profit >= 0 ? 'text-emerald-600' : 'text-red-600' }}">TZS {{ number_format($profit, 0) }}</p></div>
    </div>

    <div class="mb-5 grid grid-cols-2 gap-4 md:grid-cols-2">
        <div class="card p-4"><p class="text-xs text-slate-500">Outstanding (All Time)</p>
            <p class="text-2xl font-bold text-amber-600">TZS {{ number_format($outstanding, 0) }}</p></div>
        <div class="card p-4"><p class="text-xs text-slate-500">Overdue</p>
            <p class="text-2xl font-bold text-red-600">TZS {{ number_format($overdue, 0) }}</p></div>
    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
        <div class="card">
            <div class="card-header">Income by Method</div>
            <div class="card-body p-0">
                <table class="table-base w-full">
                    <thead class="bg-slate-50"><tr><th>Method</th><th class="text-right">Total</th></tr></thead>
                    <tbody>
                    @forelse($incomeByMethod as $m)
                        <tr>
                            <td class="capitalize">{{ str_replace('_',' ', $m->method) }}</td>
                            <td class="text-right font-semibold">TZS {{ number_format($m->total, 0) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="py-6 text-center text-slate-400">No data.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Expenses by Category</div>
            <div class="card-body p-0">
                <table class="table-base w-full">
                    <thead class="bg-slate-50"><tr><th>Category</th><th class="text-right">Total</th></tr></thead>
                    <tbody>
                    @forelse($expenseByCat as $e)
                        <tr>
                            <td>{{ $e->category?->name ?? '—' }}</td>
                            <td class="text-right font-semibold">TZS {{ number_format($e->total, 0) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="py-6 text-center text-slate-400">No data.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection