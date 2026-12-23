@extends('layouts.app')
@section('title', 'Domains Report')
@section('subtitle', "Extensions, expiries & renewals · {$from} to {$to}")

@section('content')
    @include('reports._filter')

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
        <div class="card">
            <div class="card-header">By Extension</div>
            <div class="card-body p-0">
                <table class="table-base w-full">
                    <thead class="bg-slate-50"><tr><th>Extension</th><th class="text-right">Count</th><th class="text-right">Revenue</th></tr></thead>
                    <tbody>
                    @forelse($byExtension as $e)
                        <tr>
                            <td><code>{{ $e->extension }}</code></td>
                            <td class="text-right">{{ $e->cnt }}</td>
                            <td class="text-right">TZS {{ number_format($e->revenue, 0) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-6 text-center text-slate-400">No data.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">By Status</div>
            <div class="card-body p-0">
                <table class="table-base w-full">
                    <thead class="bg-slate-50"><tr><th>Status</th><th class="text-right">Count</th></tr></thead>
                    <tbody>
                    @foreach($byStatus as $s)
                        <tr>
                            <td class="capitalize">{{ str_replace('_', ' ', $s->status) }}</td>
                            <td class="text-right">{{ $s->cnt }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header text-amber-600">Expiring Soon ({{ $expiring->count() }})</div>
            <div class="card-body p-0">
                <table class="table-base w-full">
                    <thead class="bg-slate-50"><tr><th>Domain</th><th>Customer</th><th>Expiry</th></tr></thead>
                    <tbody>
                    @forelse($expiring as $d)
                        <tr><td>{{ $d->full_name }}</td><td>{{ $d->customer->name }}</td>
                            <td>{{ $d->expiry_date->format('d/m/Y') }}</td></tr>
                    @empty
                        <tr><td colspan="3" class="py-6 text-center text-slate-400">None.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header text-red-600">Expired ({{ $expired->count() }})</div>
            <div class="card-body p-0">
                <table class="table-base w-full">
                    <thead class="bg-slate-50"><tr><th>Domain</th><th>Customer</th><th>Expiry</th></tr></thead>
                    <tbody>
                    @forelse($expired as $d)
                        <tr><td>{{ $d->full_name }}</td><td>{{ $d->customer->name }}</td>
                            <td>{{ $d->expiry_date->format('d/m/Y') }}</td></tr>
                    @empty
                        <tr><td colspan="3" class="py-6 text-center text-slate-400">None.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection