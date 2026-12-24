@extends('portal.layout')
@section('title', 'Welcome, ' . $c->name)

@section('content')

    {{-- Greeting --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Hello, {{ $c->name }} 👋</h1>
        <p class="mt-1 text-sm text-slate-500">Here's a summary of your hosting services, domains and invoices.</p>
    </div>

    {{-- KPI cards --}}
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

        <div class="card p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-medium text-slate-500">Hosting Subscriptions</p>
                    <p class="mt-2 text-3xl font-bold text-slate-800">{{ $subs->count() }}</p>
                    <a href="{{ route('portal.subscriptions') }}" class="mt-2 inline-block text-xs text-brand-600 hover:underline">
                        View all →
                    </a>
                </div>
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-sky-50 text-sky-600">
                    <i class="bi bi-cloud text-lg"></i>
                </span>
            </div>
        </div>

        <div class="card p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-medium text-slate-500">Domains</p>
                    <p class="mt-2 text-3xl font-bold text-slate-800">{{ $domains->count() }}</p>
                    <a href="{{ route('portal.domains') }}" class="mt-2 inline-block text-xs text-brand-600 hover:underline">
                        View all →
                    </a>
                </div>
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-emerald-50 text-emerald-600">
                    <i class="bi bi-globe text-lg"></i>
                </span>
            </div>
        </div>

        <div class="card p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-medium text-slate-500">Outstanding Balance</p>
                    <p class="mt-2 text-2xl font-bold {{ $outstanding > 0 ? 'text-red-600' : 'text-emerald-600' }}">
                        TZS {{ number_format($outstanding, 0) }}
                    </p>
                    <a href="{{ route('portal.invoices') }}" class="mt-2 inline-block text-xs text-brand-600 hover:underline">
                        View invoices →
                    </a>
                </div>
                <span class="grid h-11 w-11 place-items-center rounded-xl {{ $outstanding > 0 ? 'bg-red-50 text-red-600' : 'bg-emerald-50 text-emerald-600' }}">
                    <i class="bi bi-wallet2 text-lg"></i>
                </span>
            </div>
        </div>

    </div>

    {{-- Hosting subscriptions --}}
    <div class="card mb-6">
        <div class="card-header flex items-center justify-between">
            <span>Hosting Subscriptions</span>
            <a href="{{ route('portal.subscriptions') }}" class="text-xs font-normal text-brand-600 hover:underline">View all →</a>
        </div>
        <div class="card-body p-0">
            <table class="table-base w-full">
                <thead class="bg-slate-50">
                    <tr>
                        <th>Reference</th><th>Package</th><th>Domain</th>
                        <th>Expiry</th><th>Status</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($subs as $s)
                    <tr>
                        <td><code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs">{{ $s->reference }}</code></td>
                        <td>{{ $s->package?->name ?? '—' }}</td>
                        <td>{{ $s->domain?->full_name ?? '—' }}</td>
                        <td>{{ $s->expiry_date?->format('d/m/Y') }}</td>
                        <td>
                            <span class="{{ match($s->status) {
                                'active' => 'badge-success',
                                'expiring_soon' => 'badge-warn',
                                'expired','suspended' => 'badge-danger',
                                default => 'badge-muted',
                            } }}">{{ ucfirst(str_replace('_',' ', $s->status)) }}</span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-8 text-center text-slate-400">No active subscriptions.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Recent invoices --}}
    <div class="card">
        <div class="card-header flex items-center justify-between">
            <span>Recent Invoices</span>
            <a href="{{ route('portal.invoices') }}" class="text-xs font-normal text-brand-600 hover:underline">View all →</a>
        </div>
        <div class="card-body p-0">
            <table class="table-base w-full">
                <thead class="bg-slate-50">
                    <tr>
                        <th>Invoice</th><th>Date</th>
                        <th class="text-right">Total</th>
                        <th class="text-right">Balance</th>
                        <th>Status</th><th></th>
                    </tr>
                </thead>
                <tbody>
                @forelse($invoices as $i)
                    <tr>
                        <td><code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs">{{ $i->invoice_number }}</code></td>
                        <td>{{ $i->invoice_date->format('d/m/Y') }}</td>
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
                            <a href="{{ route('portal.invoices.pdf', $i) }}" class="btn-secondary btn-sm" title="Download PDF">
                                <i class="bi bi-download"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-8 text-center text-slate-400">No invoices yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection