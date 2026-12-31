@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Business performance at a glance')

@section('actions')
    @can('customers.create')
        <a href="{{ route('customers.create') }}" class="btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> New Customer
        </a>
    @endcan
@endsection

@section('content')

    @php
        $tones = [
            'brand'   => ['bg' => 'bg-brand-50',   'text' => 'text-brand-600'],
            'sky'     => ['bg' => 'bg-sky-50',     'text' => 'text-sky-600'],
            'emerald' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600'],
            'amber'   => ['bg' => 'bg-amber-50',   'text' => 'text-amber-600'],
            'red'     => ['bg' => 'bg-red-50',     'text' => 'text-red-600'],
            'slate'   => ['bg' => 'bg-slate-100',  'text' => 'text-slate-600'],
        ];
    @endphp

    {{-- ===== KPI row 1 ===== --}}
    <div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        @php
            $kpis = [
                [
                    'label' => 'Customers',
                    'value' => $totalCustomers,
                    'icon'  => 'bi-people',
                    'tone'  => 'brand',
                    'url'   => route('customers.index'),
                ],
                [
                    'label' => 'Active Subscriptions',
                    'value' => $activeSubscriptions,
                    'icon'  => 'bi-cloud',
                    'tone'  => 'sky',
                    'url'   => route('subscriptions.index', ['status' => 'active']),
                ],
                [
                    'label' => 'Registered Domains',
                    'value' => $registeredDomains,
                    'icon'  => 'bi-globe',
                    'tone'  => 'emerald',
                    'url'   => route('domains.index', ['status' => 'active']),
                ],
                [
                    'label' => 'Expiring (30 days)',
                    'value' => $expiringSubscriptions,
                    'icon'  => 'bi-hourglass-split',
                    'tone'  => 'amber',
                    'url'   => route('subscriptions.index', ['status' => 'expiring_soon']),
                ],
            ];
        @endphp

        @foreach($kpis as $k)
            <a href="{{ $k['url'] }}" class="card block transition hover:shadow-md hover:ring-brand-300">
                <div class="flex items-center justify-between p-5">
                    <div>
                        <p class="text-xs font-medium text-slate-500">{{ $k['label'] }}</p>
                        <p class="mt-1 text-2xl font-bold text-slate-800">{{ number_format($k['value']) }}</p>
                    </div>
                    <span class="grid h-11 w-11 place-items-center rounded-xl {{ $tones[$k['tone']]['bg'] }}">
                        <i class="bi {{ $k['icon'] }} text-lg {{ $tones[$k['tone']]['text'] }}"></i>
                    </span>
                </div>
            </a>
        @endforeach
    </div>

    {{-- ===== KPI row 2 ===== --}}
    <div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        @php
            $alerts = [
                [
                    'label' => 'Expired Subscriptions',
                    'value' => $expiredSubscriptions,
                    'icon'  => 'bi-x-octagon',
                    'tone'  => 'red',
                    'url'   => route('subscriptions.index', ['status' => 'expired']),
                ],
                [
                    'label' => 'Expiring Domains',
                    'value' => $expiringDomains,
                    'icon'  => 'bi-hourglass',
                    'tone'  => 'amber',
                    'url'   => route('domains.index', ['status' => 'expiring_soon']),
                ],
                [
                    'label' => 'Unpaid Invoices',
                    'value' => $unpaidInvoices,
                    'icon'  => 'bi-receipt',
                    'tone'  => 'slate',
                    'url'   => route('invoices.index', ['status' => 'unpaid']),
                ],
                [
                    'label' => 'Overdue Invoices',
                    'value' => $overdueInvoices,
                    'icon'  => 'bi-exclamation-octagon',
                    'tone'  => 'red',
                    'url'   => route('invoices.index', ['status' => 'overdue']),
                ],
            ];
        @endphp
        @foreach($alerts as $k)
            <a href="{{ $k['url'] }}" class="card block transition hover:shadow-md hover:ring-brand-300">
                <div class="flex items-center justify-between p-5">
                    <div>
                        <p class="text-xs font-medium text-slate-500">{{ $k['label'] }}</p>
                        <p class="mt-1 text-2xl font-bold text-slate-800">{{ number_format($k['value']) }}</p>
                    </div>
                    <span class="grid h-11 w-11 place-items-center rounded-xl {{ $tones[$k['tone']]['bg'] }}">
                        <i class="bi {{ $k['icon'] }} text-lg {{ $tones[$k['tone']]['text'] }}"></i>
                    </span>
                </div>
            </a>
        @endforeach
    </div>

    {{-- ===== Financial row ===== --}}
    <div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        @php
            $money = [
                [
                    'label' => 'Total Income',
                    'value' => $totalIncome,
                    'icon'  => 'bi-arrow-down-circle',
                    'tone'  => 'emerald',
                    'url'   => route('payments.index'),
                ],
                [
                    'label' => 'Total Expenses',
                    'value' => $totalExpenses,
                    'icon'  => 'bi-arrow-up-circle',
                    'tone'  => 'red',
                    'url'   => route('expenses.index'),
                ],
                [
                    'label' => 'Total Sales',
                    'value' => $totalSales,
                    'icon'  => 'bi-graph-up-arrow',
                    'tone'  => 'brand',
                    'url'   => route('reports.sales'),
                ],
                [
                    'label' => 'Outstanding',
                    'value' => $outstandingBalance,
                    'icon'  => 'bi-exclamation-circle',
                    'tone'  => 'amber',
                    'url'   => route('invoices.index', ['status' => 'unpaid']),
                ],
            ];
        @endphp
        @foreach($money as $m)
            <a href="{{ $m['url'] }}" class="card block transition hover:shadow-md hover:ring-brand-300">
                <div class="flex items-start justify-between p-5">
                    <div class="min-w-0">
                        <p class="text-xs font-medium text-slate-500">{{ $m['label'] }}</p>
                        <p class="mt-1 truncate text-xl font-bold text-slate-800">
                            <span class="text-xs font-medium text-slate-400">TZS</span>
                            {{ number_format($m['value'], 0) }}
                        </p>
                    </div>
                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl {{ $tones[$m['tone']]['bg'] }}">
                        <i class="bi {{ $m['icon'] }} text-lg {{ $tones[$m['tone']]['text'] }}"></i>
                    </span>
                </div>
            </a>
        @endforeach
    </div>

    {{-- ===== Charts ===== --}}
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
        <div class="card lg:col-span-2">
            <div class="card-header flex items-center justify-between">
                <span>Income vs Expenses (Last 6 Months)</span>
                <a href="{{ route('reports.financial') }}" class="text-[11px] font-normal text-brand-600 hover:underline">View report →</a>
            </div>
            <div class="card-body">
                <canvas id="chartMonthly" height="120"></canvas>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Hosting Package Distribution</div>
            <div class="card-body">
                @if(count($packageCounts))
                    <canvas id="chartPackages" height="220"></canvas>
                @else
                    <p class="py-8 text-center text-sm text-slate-400">No active subscriptions yet.</p>
                @endif
            </div>
        </div>
    </div>

    {{-- ===== Operational strip ===== --}}
    <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">
        <a href="{{ route('repair-jobs.index') }}" class="card flex items-center gap-4 p-5 transition hover:shadow-md hover:ring-brand-300">
            <span class="grid h-11 w-11 place-items-center rounded-xl bg-amber-50 text-amber-600">
                <i class="bi bi-wrench-adjustable text-lg"></i>
            </span>
            <div>
                <p class="text-xs text-slate-500">Pending Repair Jobs</p>
                <p class="text-xl font-bold text-slate-800">{{ $pendingRepairs }}</p>
            </div>
        </a>
        <a href="{{ route('projects.index') }}" class="card flex items-center gap-4 p-5 transition hover:shadow-md hover:ring-brand-300">
            <span class="grid h-11 w-11 place-items-center rounded-xl bg-brand-50 text-brand-600">
                <i class="bi bi-kanban text-lg"></i>
            </span>
            <div>
                <p class="text-xs text-slate-500">Active Projects</p>
                <p class="text-xl font-bold text-slate-800">{{ $activeProjects }}</p>
            </div>
        </a>
        <a href="{{ route('products.index', ['low_stock' => 1]) }}" class="card flex items-center gap-4 p-5 transition hover:shadow-md hover:ring-brand-300">
            <span class="grid h-11 w-11 place-items-center rounded-xl bg-red-50 text-red-600">
                <i class="bi bi-box text-lg"></i>
            </span>
            <div>
                <p class="text-xs text-slate-500">Low Stock Products</p>
                <p class="text-xl font-bold text-slate-800">{{ $lowStockProducts }}</p>
            </div>
        </a>
    </div>

@endsection

@push('scripts')
<script>
    const green  = '#10b981';
    const red    = '#ef4444';
    const blue   = '#2563eb';

    const ctx1 = document.getElementById('chartMonthly');
    if (ctx1) {
        new Chart(ctx1, {
            type: 'line',
            data: {
                labels: @json($chartLabels),
                datasets: [
                    { label: 'Income',   data: @json($chartIncome),   borderColor: green, backgroundColor: 'rgba(16,185,129,.12)', tension: .35, fill: true, pointRadius: 3 },
                    { label: 'Expenses', data: @json($chartExpenses), borderColor: red,   backgroundColor: 'rgba(239,68,68,.10)',  tension: .35, fill: true, pointRadius: 3 },
                    { label: 'Profit',   data: @json($chartProfit),   borderColor: blue,  backgroundColor: 'rgba(37,99,235,.08)',  tension: .35, pointRadius: 3 },
                ],
            },
            options: {
                plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 16, font: { size: 11 } } } },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { font: { size: 11 }, color: '#94a3b8' } },
                    x: { grid: { display: false }, ticks: { font: { size: 11 }, color: '#94a3b8' } },
                },
            },
        });
    }

    const ctx2 = document.getElementById('chartPackages');
    if (ctx2) {
        new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: @json($packageLabels),
                datasets: [{
                    data: @json($packageCounts),
                    backgroundColor: ['#2563eb', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#14b8a6'],
                    borderWidth: 0,
                }],
            },
            options: {
                cutout: '65%',
                plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 12, font: { size: 11 } } } },
            },
        });
    }
</script>
@endpush