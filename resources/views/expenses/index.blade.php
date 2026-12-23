@extends('layouts.app')
@section('title', 'Expenses')
@section('subtitle', 'Business expenses & receipts')

@section('actions')
    <a href="{{ route('expenses.create') }}" class="btn-primary btn-sm">
        <i class="bi bi-plus-lg"></i> New Expense
    </a>
@endsection

@section('content')

    <div class="mb-5 grid grid-cols-1 gap-4 md:grid-cols-4">
        <div class="card p-4">
            <p class="text-xs text-slate-500">Total Expenses</p>
            <p class="mt-1 text-2xl font-bold text-red-600">TZS {{ number_format($summary['total'], 0) }}</p>
        </div>
        <div class="card p-4">
            <p class="text-xs text-slate-500">This Month</p>
            <p class="mt-1 text-2xl font-bold text-slate-800">TZS {{ number_format($summary['this_month'], 0) }}</p>
        </div>
        <div class="card p-4">
            <p class="text-xs text-slate-500">Pending Approval</p>
            <p class="mt-1 text-2xl font-bold text-amber-600">{{ $summary['pending'] }}</p>
        </div>
        <div class="card p-4">
            <p class="text-xs text-slate-500">Records</p>
            <p class="mt-1 text-2xl font-bold text-slate-800">{{ $summary['count'] }}</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="GET" class="mb-4 grid grid-cols-1 gap-2 md:grid-cols-6">
                <input type="text" name="q" value="{{ request('q') }}" class="form-input md:col-span-2"
                       placeholder="Ref, description or payee…">
                <select name="category_id" class="form-select">
                    <option value="">All Categories</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" @selected(request('category_id')==$c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
                <input type="date" name="from" value="{{ request('from') }}" class="form-input">
                <input type="date" name="to" value="{{ request('to') }}" class="form-input">
                <div class="flex gap-2">
                    <button class="btn-primary btn-sm"><i class="bi bi-search"></i> Filter</button>
                    <a href="{{ route('expenses.index') }}" class="btn-secondary btn-sm">Reset</a>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="table-base w-full">
                    <thead class="bg-slate-50">
                        <tr>
                            <th>Reference</th><th>Category</th><th>Description</th>
                            <th class="text-right">Amount</th><th>Date</th><th>Method</th>
                            <th>Status</th><th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($expenses as $e)
                        <tr>
                            <td><a href="{{ route('expenses.show', $e) }}" class="font-medium text-brand-600 hover:underline">{{ $e->reference }}</a></td>
                            <td class="text-slate-600">{{ $e->category?->name ?? '—' }}</td>
                            <td class="text-slate-600 max-w-xs truncate">{{ $e->description }}</td>
                            <td class="text-right font-semibold">TZS {{ number_format($e->amount, 0) }}</td>
                            <td>{{ $e->expense_date->format('d/m/Y') }}</td>
                            <td class="capitalize text-slate-600">{{ str_replace('_',' ', $e->payment_method) }}</td>
                            <td>
                                <span class="{{ match($e->approval_status) {
                                    'approved' => 'badge-success',
                                    'rejected' => 'badge-danger',
                                    default    => 'badge-warn',
                                } }}">{{ ucfirst($e->approval_status) }}</span>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <a href="{{ route('expenses.show', $e) }}" class="btn-secondary btn-sm"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('expenses.edit', $e) }}" class="btn-secondary btn-sm"><i class="bi bi-pencil"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="py-10 text-center text-slate-400">No expenses recorded.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $expenses->links() }}</div>
        </div>
    </div>
@endsection