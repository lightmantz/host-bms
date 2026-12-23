@extends('layouts.app')
@section('title', $expense->reference)
@section('subtitle', $expense->description)

@section('actions')
    <a href="{{ route('expenses.edit', $expense) }}" class="btn-secondary btn-sm"><i class="bi bi-pencil"></i> Edit</a>
    <form action="{{ route('expenses.destroy', $expense) }}" method="POST" onsubmit="return confirm('Delete?')">
        @csrf @method('DELETE')
        <button class="btn-danger btn-sm"><i class="bi bi-trash"></i></button>
    </form>
@endsection

@section('content')
<div class="mx-auto max-w-3xl">
    <div class="card">
        <div class="card-header flex items-center justify-between">
            <span>Details</span>
            <span class="{{ match($expense->approval_status) {
                'approved' => 'badge-success', 'rejected' => 'badge-danger', default => 'badge-warn',
            } }}">{{ ucfirst($expense->approval_status) }}</span>
        </div>
        <div class="card-body space-y-2 text-sm">
            <div class="flex justify-between"><span class="text-slate-500">Reference</span><span class="font-mono">{{ $expense->reference }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Category</span><span>{{ $expense->category?->name }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Amount</span><span class="font-semibold">TZS {{ number_format($expense->amount, 0) }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Date</span><span>{{ $expense->expense_date->format('d/m/Y') }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Method</span><span class="capitalize">{{ str_replace('_',' ', $expense->payment_method) }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Payee</span><span>{{ $expense->supplier_payee ?? '—' }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Ref #</span><span>{{ $expense->reference_number ?? '—' }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Recorded by</span><span>{{ $expense->recorder?->name ?? '—' }}</span></div>
            @if($expense->receipt_path)
                <hr>
                <a href="{{ Storage::url($expense->receipt_path) }}" target="_blank"
                   class="btn-secondary btn-sm"><i class="bi bi-paperclip"></i> View Receipt</a>
            @endif
        </div>
    </div>

    @if($expense->approval_status === 'pending' && auth()->user()->hasAnyRole(['Super Admin', 'Admin']))
        <div class="mt-4 flex gap-2">
            <form action="{{ route('expenses.approve', $expense) }}" method="POST">
                @csrf <button class="btn-primary btn-sm"><i class="bi bi-check-lg"></i> Approve</button>
            </form>
            <form action="{{ route('expenses.reject', $expense) }}" method="POST">
                @csrf <button class="btn-danger btn-sm"><i class="bi bi-x-lg"></i> Reject</button>
            </form>
        </div>
    @endif
</div>
@endsection