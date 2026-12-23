@extends('layouts.app')
@section('title', 'Reports')
@section('subtitle', 'Business analytics & exports')

@section('content')
<div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
    @php
        $groups = [
            ['route' => 'reports.sales',      'title' => 'Sales',       'desc' => 'Daily, weekly, monthly revenue by customer/type', 'icon' => 'bi-graph-up',       'color' => 'brand'],
            ['route' => 'reports.hosting',    'title' => 'Hosting',     'desc' => 'Subscriptions, packages, expiries & renewals',  'icon' => 'bi-cloud',          'color' => 'sky'],
            ['route' => 'reports.domains',    'title' => 'Domains',     'desc' => 'Extensions, expiries, renewal revenue & cost',  'icon' => 'bi-globe',          'color' => 'emerald'],
            ['route' => 'reports.financial',  'title' => 'Financial',   'desc' => 'Income, expenses, profit & outstanding',        'icon' => 'bi-cash-stack',     'color' => 'amber'],
            ['route' => 'reports.inventory',  'title' => 'Inventory',   'desc' => 'Stock balance, low stock, movements, value',    'icon' => 'bi-box',            'color' => 'slate'],
            ['route' => 'reports.operations', 'title' => 'Operations',  'desc' => 'Repair jobs, projects, technician workload',    'icon' => 'bi-wrench-adjustable','color' => 'red'],
        ];
        $tones = [
            'brand'   => ['bg' => 'bg-brand-50',   'text' => 'text-brand-600'],
            'sky'     => ['bg' => 'bg-sky-50',     'text' => 'text-sky-600'],
            'emerald' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600'],
            'amber'   => ['bg' => 'bg-amber-50',   'text' => 'text-amber-600'],
            'slate'   => ['bg' => 'bg-slate-100',  'text' => 'text-slate-600'],
            'red'     => ['bg' => 'bg-red-50',     'text' => 'text-red-600'],
        ];
    @endphp

    @foreach($groups as $g)
        <a href="{{ route($g['route']) }}" class="card group p-5 transition hover:shadow-md">
            <div class="flex items-start gap-3">
                <span class="grid h-11 w-11 place-items-center rounded-xl {{ $tones[$g['color']]['bg'] }}">
                    <i class="bi {{ $g['icon'] }} text-lg {{ $tones[$g['color']]['text'] }}"></i>
                </span>
                <div class="flex-1">
                    <h5 class="font-semibold text-slate-800 group-hover:text-brand-600">{{ $g['title'] }}</h5>
                    <p class="mt-1 text-xs text-slate-500">{{ $g['desc'] }}</p>
                </div>
            </div>
        </a>
    @endforeach
</div>
@endsection