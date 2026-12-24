@extends('portal.layout')
@section('title', 'My Payments')
@section('subtitle', $payments->total() . ' payment(s)')

@section('content')
    <div class="card">
        <div class="card-body p-0">
            <table class="table-base w-full">
                <thead class="bg-slate-50">
                    <tr>
                        <th>Reference</th><th>Date</th><th>Method</th>
                        <th class="text-right">Amount</th><th>Status</th>
                        <th>Receipt</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($payments as $p)
                    <tr>
                        <td><code class="text-xs">{{ $p->payment_reference }}</code></td>
                        <td>{{ $p->payment_date->format('d/m/Y') }}</td>
                        <td class="capitalize">{{ str_replace('_',' ', $p->method) }}</td>
                        <td class="text-right font-semibold">TZS {{ number_format($p->amount, 0) }}</td>
                        <td>
                            @if($p->reversed)
                                <span class="badge-danger">Reversed</span>
                            @else
                                <span class="badge-success">Posted</span>
                            @endif
                        </td>
                        <td>
                            @if($p->receipt)
                                <code class="text-xs">{{ $p->receipt->receipt_number }}</code>
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-10 text-center text-slate-400">No payments yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $payments->links() }}</div>
@endsection