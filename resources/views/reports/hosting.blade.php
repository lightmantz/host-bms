@extends('layouts.app')
@section('title', 'Hosting Report')
@section('subtitle', "Subscriptions & renewals · {$from} to {$to}")

@section('content')
    @include('reports._filter')

    <div class="mb-5 grid grid-cols-2 gap-4 md:grid-cols-4">
        <div class="card p-4"><p class="text-xs text-slate-500">Active</p><p class="text-2xl font-bold text-emerald-600">{{ $active }}</p></div>
        <div class="card p-4"><p class="text-xs text-slate-500">Expiring Soon</p><p class="text-2xl font-bold text-amber-600">{{ $expiring }}</p></div>
        <div class="card p-4"><p class="text-xs text-slate-500">Expired</p><p class="text-2xl font-bold text-red-600">{{ $expired }}</p></div>
        <div class="card p-4"><p class="text-xs text-slate-500">Suspended</p><p class="text-2xl font-bold text-slate-800">{{ $suspended }}</p></div>
    </div>

    <div class="card">
        <div class="card-header">Subscribers by Package</div>
        <div class="card-body p-0">
            <table class="table-base w-full">
                <thead class="bg-slate-50"><tr><th>Package</th><th class="text-right">Subscribers</th><th class="text-right">Revenue</th></tr></thead>
                <tbody>
                @forelse($byPackage as $p)
                    <tr>
                        <td>{{ $p->package?->name ?? 'Unknown' }}</td>
                        <td class="text-right">{{ $p->cnt }}</td>
                        <td class="text-right font-semibold">TZS {{ number_format($p->revenue, 0) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="py-6 text-center text-slate-400">No data.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">Renewals in Range ({{ $renewals->count() }})</div>
        <div class="card-body p-0">
            <table class="table-base w-full">
                <thead class="bg-slate-50"><tr><th>Date</th><th>Subscription</th><th>Customer</th><th>New Expiry</th><th class="text-right">Amount</th></tr></thead>
                <tbody>
                @forelse($renewals as $r)
                    <tr>
                        <td>{{ $r->renewal_date->format('d/m/Y') }}</td>
                        <td>{{ $r->subscription->reference }}</td>
                        <td>{{ $r->subscription->customer->name }}</td>
                        <td>{{ $r->new_expiry_date->format('d/m/Y') }}</td>
                        <td class="text-right">TZS {{ number_format($r->amount, 0) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-6 text-center text-slate-400">No renewals.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection