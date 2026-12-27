<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased">
<div class="flex min-h-screen">

    {{-- ===== Sidebar ===== --}}
    <aside class="hidden w-64 shrink-0 flex-col bg-slate-900 md:flex">
        <div class="flex items-center gap-2 px-5 py-4 text-white">
            <span class="grid h-8 w-8 place-items-center rounded-lg bg-brand-600 font-bold">H</span>
            <span class="text-sm font-semibold">{{ config('app.name') }}</span>
        </div>

        @php
            $u = auth()->user();
            $canBusiness   = $u->can('customers.view')
                          || $u->can('hosting_packages.view')
                          || $u->can('domains.view')
                          || $u->can('subscriptions.view')
                          || $u->can('services.view')
                          || $u->can('products.view');
            $canFinance    = $u->can('invoices.view')
                          || $u->can('payments.view')
                          || $u->can('expenses.view');
            $canOperations = $u->can('repair_jobs.view')
                          || $u->can('projects.view')
                          || $u->can('communications.view');
            $canSystem     = $u->can('users.view')
                          || $u->can('reports.view')
                          || $u->can('settings.view')
                          || $u->can('audit_logs.view');
        @endphp

        <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-2">
            <p class="px-3 pb-1 pt-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Overview</p>
            @can('dashboard.view')
                <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            @endcan

            @if($canBusiness)
                <p class="px-3 pb-1 pt-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Business</p>
                @can('customers.view')
                    <a href="{{ route('customers.index') }}" class="sidebar-link {{ request()->routeIs('customers.*') ? 'active' : '' }}"><i class="bi bi-people"></i> Customers</a>
                @endcan
                @can('hosting_packages.view')
                    <a href="{{ route('hosting-packages.index') }}" class="sidebar-link {{ request()->routeIs('hosting-packages.*') ? 'active' : '' }}"><i class="bi bi-box-seam"></i> Hosting Packages</a>
                @endcan
                @can('domains.view')
                    <a href="{{ route('domains.index') }}" class="sidebar-link {{ request()->routeIs('domains.*') ? 'active' : '' }}"><i class="bi bi-globe"></i> Domains</a>
                @endcan
                @can('subscriptions.view')
                    <a href="{{ route('subscriptions.index') }}" class="sidebar-link {{ request()->routeIs('subscriptions.*') ? 'active' : '' }}"><i class="bi bi-cloud"></i> Subscriptions</a>
                @endcan
                @can('services.view')
                    <a href="{{ route('services.index') }}" class="sidebar-link {{ request()->routeIs('services.*') ? 'active' : '' }}"><i class="bi bi-tools"></i> Services</a>
                @endcan
                @can('products.view')
                    <a href="{{ route('products.index') }}" class="sidebar-link {{ request()->routeIs('products.*') ? 'active' : '' }}"><i class="bi bi-box"></i> Inventory</a>
                @endcan
            @endif

            @if($canFinance)
                <p class="px-3 pb-1 pt-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Finance</p>
                @can('invoices.view')
                    <a href="{{ route('invoices.index') }}" class="sidebar-link {{ request()->routeIs('invoices.*') ? 'active' : '' }}"><i class="bi bi-receipt"></i> Invoices</a>
                @endcan
                @can('payments.view')
                    <a href="{{ route('payments.index') }}" class="sidebar-link {{ request()->routeIs('payments.*') ? 'active' : '' }}"><i class="bi bi-cash-coin"></i> Payments</a>
                @endcan
                @can('expenses.view')
                    <a href="{{ route('expenses.index') }}" class="sidebar-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}"><i class="bi bi-wallet2"></i> Expenses</a>
                @endcan
            @endif

            @if($canOperations)
                <p class="px-3 pb-1 pt-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Operations</p>
                @can('repair_jobs.view')
                    <a href="{{ route('repair-jobs.index') }}" class="sidebar-link {{ request()->routeIs('repair-jobs.*') ? 'active' : '' }}"><i class="bi bi-wrench-adjustable"></i> Repair Jobs</a>
                @endcan
                @can('projects.view')
                    <a href="{{ route('projects.index') }}" class="sidebar-link {{ request()->routeIs('projects.*') ? 'active' : '' }}"><i class="bi bi-kanban"></i> Projects</a>
                @endcan
                @can('communications.view')
                    <a href="{{ route('communications.index') }}" class="sidebar-link {{ request()->routeIs('communications.*') ? 'active' : '' }}"><i class="bi bi-envelope"></i> Communications</a>
                @endcan
            @endif

            @if($canSystem)
                <p class="px-3 pb-1 pt-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500">System</p>
                @can('users.view')
                    <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}"><i class="bi bi-person-badge"></i> Users</a>
                @endcan
                @can('reports.view')
                    <a href="{{ route('reports.index') }}" class="sidebar-link {{ request()->routeIs('reports.*') ? 'active' : '' }}"><i class="bi bi-bar-chart"></i> Reports</a>
                @endcan
                @can('settings.view')
                    <a href="{{ route('settings.index') }}" class="sidebar-link {{ request()->routeIs('settings.*') ? 'active' : '' }}"><i class="bi bi-gear"></i> Settings</a>
                @endcan
                @can('audit_logs.view')
                    <a href="{{ route('audit-logs.index') }}" class="sidebar-link {{ request()->routeIs('audit-logs.*') ? 'active' : '' }}"><i class="bi bi-shield-check"></i> Audit Logs</a>
                @endcan
            @endif
        </nav>

        <div class="border-t border-slate-800 px-3 py-3">
            <div class="mb-2 flex items-center gap-2 rounded-lg bg-slate-800/60 px-3 py-2">
                <span class="grid h-8 w-8 place-items-center rounded-full bg-brand-600 text-xs font-bold text-white">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </span>
                <div class="min-w-0">
                    <p class="truncate text-xs font-medium text-white">{{ auth()->user()->name }}</p>
                    <p class="truncate text-[11px] text-slate-400">{{ auth()->user()->getRoleNames()->first() ?? 'User' }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="flex w-full items-center justify-center gap-2 rounded-lg px-3 py-2 text-xs font-medium text-slate-300 hover:bg-slate-800 hover:text-white">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- ===== Main ===== --}}
    <div class="flex min-w-0 flex-1 flex-col">
        <header class="sticky top-0 z-30 flex items-center justify-between border-b border-slate-200 bg-white/85 px-6 py-3 backdrop-blur">
            <div>
                <h1 class="text-base font-semibold text-slate-800">@yield('title', 'Dashboard')</h1>
                @hasSection('subtitle')
                    <p class="text-xs text-slate-500">@yield('subtitle')</p>
                @endif
            </div>

            <div class="flex items-center gap-2">
                @yield('actions')

                {{-- ===== User dropdown ===== --}}
                <div class="relative ml-2" id="user-menu-wrap">
                    <button type="button" id="user-menu-btn"
                            class="flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-2 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                        <span class="grid h-7 w-7 place-items-center rounded-full bg-brand-600 text-xs font-bold text-white">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <span class="hidden text-left leading-tight sm:block">
                            <span class="block max-w-[140px] truncate text-xs font-semibold text-slate-800">{{ auth()->user()->name }}</span>
                            <span class="block text-[10px] text-slate-500">{{ auth()->user()->getRoleNames()->first() ?? 'User' }}</span>
                        </span>
                        <i class="bi bi-chevron-down text-xs text-slate-400"></i>
                    </button>

                    <div id="user-menu" class="absolute right-0 z-50 mt-2 hidden w-60 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-lg">
                        {{-- Profile header --}}
                        <div class="border-b border-slate-100 px-4 py-3">
                            <p class="text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-slate-500">{{ auth()->user()->email }}</p>
                            <p class="mt-1 text-[11px] text-slate-400">
                                {{ auth()->user()->getRoleNames()->first() ?? 'User' }}
                            </p>
                        </div>

                        <div class="p-1.5">
                            {{-- Profile --}}
                            <a href="{{ route('profile.view') }}"
                               class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-slate-100">
                                <i class="bi bi-person text-slate-500"></i> Profile
                            </a>

                            {{-- Settings (only if allowed) --}}
                            @can('settings.view')
                                <a href="{{ route('settings.index') }}"
                                   class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-slate-100">
                                    <i class="bi bi-gear text-slate-500"></i> Settings
                                </a>
                            @endcan

                            <div class="my-1 border-t border-slate-100"></div>

                            {{-- Logout --}}
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-sm text-red-600 hover:bg-red-50">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 px-6 py-6">
            @if(session('success'))
                <div class="mb-4 flex items-start gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-sm text-emerald-800">
                    <i class="bi bi-check-circle mt-0.5"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 flex items-start gap-2 rounded-lg border border-red-200 bg-red-50 px-4 py-2.5 text-sm text-red-800">
                    <i class="bi bi-exclamation-triangle mt-0.5"></i> {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<script>
    // User dropdown toggle
    (function () {
        const btn  = document.getElementById('user-menu-btn');
        const menu = document.getElementById('user-menu');
        const wrap = document.getElementById('user-menu-wrap');
        if (! btn || ! menu) return;

        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            menu.classList.toggle('hidden');
        });

        document.addEventListener('click', (e) => {
            if (! wrap.contains(e.target)) {
                menu.classList.add('hidden');
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') menu.classList.add('hidden');
        });
    })();
</script>

@stack('scripts')
</body>
</html>