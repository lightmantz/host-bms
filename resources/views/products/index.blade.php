@extends('layouts.app')
@section('title', 'Inventory')
@section('subtitle', 'Products, accessories & stock levels')

@section('actions')
    <a href="{{ route('exports.inventory') }}" class="btn-secondary btn-sm">
        <i class="bi bi-download"></i> Export CSV
    </a>
    <a href="{{ route('products.create') }}" class="btn-primary btn-sm">
        <i class="bi bi-plus-lg"></i> New Product
    </a>
@endsection

@section('content')

    {{-- Summary --}}
    <div class="mb-5 grid grid-cols-1 gap-4 md:grid-cols-4">
        <div class="card p-4">
            <p class="text-xs text-slate-500">Active Products</p>
            <p class="mt-1 text-2xl font-bold text-slate-800">{{ $summary['total_products'] }}</p>
        </div>
        <div class="card p-4">
            <p class="text-xs text-slate-500">Low Stock</p>
            <p class="mt-1 text-2xl font-bold text-red-600">{{ $summary['low_stock'] }}</p>
        </div>
        <div class="card p-4">
            <p class="text-xs text-slate-500">Total Units</p>
            <p class="mt-1 text-2xl font-bold text-slate-800">{{ number_format($summary['total_stock']) }}</p>
        </div>
        <div class="card p-4">
            <p class="text-xs text-slate-500">Stock Value (cost)</p>
            <p class="mt-1 text-2xl font-bold text-emerald-600">TZS {{ number_format($summary['stock_value'], 0) }}</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body">

            <form method="GET" class="mb-4 grid grid-cols-1 gap-2 md:grid-cols-6">
                <input type="text" name="q" value="{{ request('q') }}" class="form-input md:col-span-2"
                       placeholder="Search name or SKU…">
                <select name="category_id" class="form-select">
                    <option value="">All Categories</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" @selected(request('category_id')==$c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="active"   @selected(request('status')==='active')>Active</option>
                    <option value="inactive" @selected(request('status')==='inactive')>Inactive</option>
                </select>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="low_stock" value="1" @checked(request('low_stock'))
                           class="rounded border-slate-300 text-brand-600">
                    Low stock only
                </label>
                <div class="flex gap-2">
                    <button class="btn-primary btn-sm"><i class="bi bi-search"></i> Filter</button>
                    <a href="{{ route('products.index') }}" class="btn-secondary btn-sm">Reset</a>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="table-base w-full">
                    <thead class="bg-slate-50">
                        <tr>
                            <th>SKU</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th class="text-right">Purchase</th>
                            <th class="text-right">Selling</th>
                            <th class="text-center">Stock</th>
                            <th class="text-center">Reorder</th>
                            <th>Status</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($products as $p)
                        <tr>
                            <td><code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs">{{ $p->sku }}</code></td>
                            <td>
                                <a href="{{ route('products.show', $p) }}" class="font-semibold text-slate-800 hover:text-brand-600">
                                    {{ $p->name }}
                                </a>
                            </td>
                            <td class="text-slate-600">{{ $p->category?->name ?? '—' }}</td>
                            <td class="text-right">TZS {{ number_format($p->purchase_price, 0) }}</td>
                            <td class="text-right">TZS {{ number_format($p->selling_price, 0) }}</td>
                            <td class="text-center">
                                <span class="{{ $p->isLowStock() ? 'badge-danger' : 'badge-success' }}">
                                    {{ $p->quantity_in_stock }}
                                </span>
                            </td>
                            <td class="text-center text-slate-600">{{ $p->reorder_level }}</td>
                            <td>
                                <span class="{{ $p->status === 'active' ? 'badge-success' : 'badge-muted' }}">
                                    {{ ucfirst($p->status) }}
                                </span>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <a href="{{ route('products.show', $p) }}" class="btn-secondary btn-sm"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('products.edit', $p) }}" class="btn-secondary btn-sm"><i class="bi bi-pencil"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="py-10 text-center text-slate-400">No products yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $products->links() }}</div>
        </div>
    </div>
@endsection