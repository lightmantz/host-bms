@extends('layouts.app')
@section('title', 'Sales Report')
@section('subtitle', "Invoiced sales · {$from} to {$to}")

@section('content')
    @include('reports._filter')

    <div class="mb-5 grid grid-cols-1 gap-4 md:grid-cols-3">
        <div class="card p-4">
            <p class="text-xs text-slate-500">Invoiced Sales</p>
            <p class="mt-1 text-2xl font-bold text-slate-800">TZS {{ number_format($summary['invoiced'], 0) }}</p>
        </div>
        <div class="card p-4">
            <p class="text-xs text-slate-500">Cash Collected</p>
            <p class="mt-1 text-2xl font-bold text-emerald-600">TZS {{ number_format($summary['collected'], 0) }}</p>
        </div>
        <div class="card p-4">
            <p class="text-xs text-slate-500">Invoice Count</p>
            <p class="mt-1 text-2xl font-bold text-slate-800">{{ $summary['count'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
        <div class="card">
            <div class="card-header">Sales by Type</div>
            <div class="card-body p-0">
                <table class="table-base w-full">
                    <thead class="bg-slate-50"><tr><th>Type</th><th class="text-right">Count</th><th class="text-right">Total</th></tr></thead>
                    <tbody>
                    @forelse($byType as $t)
                        <tr>
                            <td class="capitalize">{{ str_replace('_', ' ', $t->invoice_type) }}</td>
                            <td class="text-right">{{ $t->cnt }}</td>
                            <td class="text-right font-semibold">TZS {{ number_format($t->total, 0) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-6 text-center text-slate-400">No data.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Top Customers</div>
            <div class="card-body p-0">
                <table class="table-base w-full">
                    <thead class="bg-slate-50"><tr><th>Customer</th><th class="text-right">Invoices</th><th class="text-right">Total</th></tr></thead>
                    <tbody>
                    @forelse($byCustomer->take(10) as $c)
                        <tr>
                            <td>{{ $c->customer?->name ?? '—' }}</td>
                            <td class="text-right">{{ $c->cnt }}</td>
                            <td class="text-right font-semibold">TZS {{ number_format($c->total, 0) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-6 text-center text-slate-400">No data.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">Daily Sales</div>
        <div class="card-body">
            <canvas id="chartDaily" height="80"></canvas>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    new Chart(document.getElementById('chartDaily'), {
        type: 'bar',
        data: {
            labels: @json($daily->pluck('day')),
            datasets: [{ label: 'Sales (TZS)', data: @json($daily->pluck('total')),
                backgroundColor: '#2563eb' }]
        },
        options: { plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } } }
    });
</script>
@endpush