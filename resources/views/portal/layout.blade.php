<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'My Account') — {{ \App\Models\Setting::get('business_name', config('app.name')) }} Portal</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased">

<header class="border-b border-slate-200 bg-white shadow-sm">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">

        <a href="{{ route('portal.dashboard') }}" class="flex items-center gap-2">
            <span class="grid h-9 w-9 place-items-center rounded-lg bg-brand-600 font-bold text-white">P</span>
            <div class="leading-tight">
                <div class="text-sm font-semibold text-slate-800">
                    {{ \App\Models\Setting::get('business_name', config('app.name')) }}
                </div>
                <div class="text-[11px] text-slate-400">Customer Portal</div>
            </div>
        </a>

        {{-- Desktop nav --}}
        <nav class="hidden items-center md:flex">
            @php
                $links = [
                    ['route' => 'portal.dashboard',     'label' => 'Overview',      'icon' => 'bi-grid-1x2'],
                    ['route' => 'portal.subscriptions', 'label' => 'Subscriptions', 'icon' => 'bi-cloud'],
                    ['route' => 'portal.domains',       'label' => 'Domains',       'icon' => 'bi-globe'],
                    ['route' => 'portal.invoices',      'label' => 'Invoices',      'icon' => 'bi-receipt'],
                    ['route' => 'portal.payments',      'label' => 'Payments',      'icon' => 'bi-cash-coin'],
                    ['route' => 'portal.profile',       'label' => 'Profile',       'icon' => 'bi-person'],
                ];
            @endphp
            <ul class="flex items-center gap-1">
                @foreach($links as $l)
                    <li>
                        <a href="{{ route($l['route']) }}"
                           class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm transition
                                  {{ request()->routeIs($l['route']) || ($l['route'] === 'portal.invoices' && request()->routeIs('portal.invoices.*'))
                                        ? 'bg-brand-50 text-brand-700 font-semibold'
                                        : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            <i class="bi {{ $l['icon'] }} text-[13px]"></i>
                            {{ $l['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        {{-- User + logout --}}
        <div class="flex items-center gap-3">
            <div class="hidden text-right md:block">
                <div class="text-xs font-medium text-slate-700">{{ auth('portal')->user()->name }}</div>
                <div class="text-[11px] text-slate-400">{{ auth('portal')->user()->reference }}</div>
            </div>
            <form method="POST" action="{{ route('portal.logout') }}">
                @csrf
                <button class="btn-secondary btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>
    </div>

    {{-- Mobile nav row --}}
    <div class="border-t border-slate-100 md:hidden">
        <div class="flex overflow-x-auto px-3 py-2 text-xs">
            @foreach($links as $l)
                <a href="{{ route($l['route']) }}"
                   class="whitespace-nowrap rounded-md px-3 py-1.5
                          {{ request()->routeIs($l['route']) ? 'bg-brand-50 text-brand-700 font-semibold' : 'text-slate-600' }}">
                    {{ $l['label'] }}
                </a>
            @endforeach
        </div>
    </div>
</header>

<main class="mx-auto max-w-6xl px-6 py-8">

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

<footer class="mt-10 border-t border-slate-200 bg-white py-6 text-center text-xs text-slate-400">
    {{ \App\Models\Setting::get('business_name', config('app.name')) }}
    @php $phone = \App\Models\Setting::get('business_phone'); @endphp
    @if($phone) · {{ $phone }} @endif
    @php $email = \App\Models\Setting::get('business_email'); @endphp
    @if($email) · <a href="mailto:{{ $email }}" class="text-brand-600 hover:underline">{{ $email }}</a> @endif
</footer>

</body>
</html>