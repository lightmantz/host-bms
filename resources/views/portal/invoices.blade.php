@extends('portal.layout')
@section('title', 'My Invoices')
@section('subtitle', $invoices->total() . ' invoice(s)')

@section('content')
    <div class="card">
        <div class="card-body p-0">
            <table class="table-base w-full">
                <thead class="bg-slate-50">
                    <tr>
                        <th>Invoice</th><th>Type</th><th>Date</th><th>Due</th>
                        <th class="text-right">Total</th><th class="text-right">Balance</th>
                        <th>Status</th><th></th>
                    </tr>
                </thead>
                <tbody>
                @forelse($invoices as $i)
                    <tr>
                        <td><code class="text-xs">{{ $i->invoice_number }}</code></td>
                        <td class="capitalize text-xs">{{ str_replace('_',' ', $i->invoice_type) }}</td>
                        <td>{{ $i->invoice_date->format('d/m/Y') }}</td>
                        <td>{{ $i->due_date->format('d/m/Y') }}</td>
                        <td class="text-right">TZS {{ number_format($i->total, 0) }}</td>
                        <td class="text-right {{ $i->outstanding_balance > 0 ? 'text-red-600 font-semibold' : 'text-emerald-600' }}">
                            TZS {{ number_format($i->outstanding_balance, 0) }}
                        </td>
                        <td>
                            <span class="{{ match($i->status) {
                                'paid' => 'badge-success',
                                'unpaid' => 'badge-warn',
                                'partially_paid' => 'badge-info',
                                'overdue' => 'badge-danger',
                                default => 'badge-muted',
                            } }}">{{ ucfirst(str_replace('_',' ', $i->status)) }}</span>
                        </td>
                        <td class="text-right">
                            <a href="{{ route('portal.invoices.pdf', $i) }}" class="btn-secondary btn-sm">
                                <i class="bi bi-download"></i> PDF
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="py-10 text-center text-slate-400">No invoices yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $invoices->links() }}</div>
@endsection