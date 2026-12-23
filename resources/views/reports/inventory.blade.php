@extends('layouts.app')
@section('title', 'Inventory Report')
@section('subtitle', 'Stock value, movements & low-stock alerts')

@section('content')
    <div class="mb-5 grid grid-cols-2 gap-4 md:grid-cols-4">
        <div class="card p-4"><p class="text-xs text-slate-500">Products</p>
            <p class="text-2xl font-bold text-slate-800">{{ $summary['count'] }}</p></div>
        <div class="card p-4"><p class="text-xs text-slate-500">Total Units</p>
            <p class="text-2xl font-bold text-slate-800">{{ number_format($summary['total_stock']) }}</p></div>
        <div class="card p-4"><p class="text-xs text-slate-500">Stock Value (Cost)</p>
            <p class="text-2xl font-bold text-slate-800">TZS {{ number_format($summary['stock_value'], 0) }}</p></div>
        <div class="card p-4"><p class="text-xs text-slate-500">Retail Value</p>
            <p class="text-2xl font-bold text-emerald-600">TZS {{ number_format($summary['retail_value'], 0) }}</p></div>
    </div>

    @if($lowStock->count())
        <div class="card mb-4">
            <div class="card-header text-red-600">Low Stock Alerts ({{ $lowStock->count() }})</div>
            <div class="card-body p-0">
                <table class="table-base w-full">
                    <thead class="bg-slate-50"><tr><th>SKU</th><th>Name</th><th>Category</th><th class="text-right">Stock</th><th class="text-right">Reorder</th></tr></thead>
                    <tbody>
                    @foreach($lowStock as $p)
                        <tr>
                            <td><code>{{ $p->sku }}</code></td>
                            <td>{{ $p->name }}</td>
                            <td>{{ $p->category?->name ?? '—' }}</td>
                            <td class="text-right"><span class="badge-danger">{{ $p->quantity_in_stock }}</span></td>
                            <td class="text-right">{{ $p->reorder_level }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <div class="card">
        <div class="card-header">All Products</div>
        <div class="card-body p-0">
            <table class="table-base w-full">
                <thead class="bg-slate-50">
                    <tr><th>SKU</th><th>Name</th><th>Category</th>
                        <th class="text-right">Stock</th><th class="text-right">Cost</th>
                        <th class="text-right">Selling</th><th class="text-right">Value</th></tr>
                </thead>
                <tbody>
                @forelse($products as $p)
                    <tr>
                        <td><code>{{ $p->sku }}</code></td>
                        <td>{{ $p->name }}</td>
                        <td>{{ $p->category?->name ?? '—' }}</td>
                        <td class="text-right">{{ $p->quantity_in_stock }}</td>
                        <td class="text-right">TZS {{ number_format($p->purchase_price, 0) }}</td>
                        <td class="text-right">TZS {{ number_format($p->selling_price, 0) }}</td>
                        <td class="text-right font-semibold">TZS {{ number_format($p->quantity_in_stock * $p->selling_price, 0) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-6 text-center text-slate-400">No products.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection