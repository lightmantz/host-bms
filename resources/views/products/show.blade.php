@extends('layouts.app')
@section('title', $product->name)
@section('subtitle', "SKU: {$product->sku}")

@section('actions')
    <a href="{{ route('products.edit', $product) }}" class="btn-secondary btn-sm"><i class="bi bi-pencil"></i> Edit</a>
    <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Delete?')">
        @csrf @method('DELETE')
        <button class="btn-danger btn-sm"><i class="bi bi-trash"></i></button>
    </form>
@endsection

@section('content')
<div class="grid grid-cols-1 gap-4 lg:grid-cols-3">

    {{-- Details --}}
    <div class="card lg:col-span-1">
        <div class="card-header">Details</div>
        <div class="card-body space-y-2 text-sm">
            <div class="flex justify-between"><span class="text-slate-500">SKU</span>
                <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs">{{ $product->sku }}</code></div>
            <div class="flex justify-between"><span class="text-slate-500">Category</span><span>{{ $product->category?->name ?? '—' }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Supplier</span><span>{{ $product->supplier?->name ?? '—' }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Purchase Price</span><span>TZS {{ number_format($product->purchase_price, 0) }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Selling Price</span><span>TZS {{ number_format($product->selling_price, 0) }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">In Stock</span>
                <span class="{{ $product->isLowStock() ? 'badge-danger' : 'badge-success' }}">{{ $product->quantity_in_stock }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Reorder Level</span><span>{{ $product->reorder_level }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Status</span>
                <span class="{{ $product->status === 'active' ? 'badge-success' : 'badge-muted' }}">{{ ucfirst($product->status) }}</span></div>
            @if($product->description)
                <hr><p class="text-slate-600">{{ $product->description }}</p>
            @endif
        </div>
    </div>

    {{-- Stock adjust + movements --}}
    <div class="lg:col-span-2 space-y-4">

        <div class="card">
            <div class="card-header">Adjust Stock</div>
            <div class="card-body">
                <form method="POST" action="{{ route('products.stock', $product) }}" class="space-y-3">
                    @csrf
                    <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
                        <div>
                            <label class="form-label">Type <span class="text-red-500">*</span></label>
                            <select name="type" class="form-select" required>
                                <option value="purchase">Purchase (In)</option>
                                <option value="sale">Sale (Out)</option>
                                <option value="return">Return (In)</option>
                                <option value="damage">Damage (Out)</option>
                                <option value="adjustment">Adjustment</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Quantity <span class="text-red-500">*</span></label>
                            <input type="number" name="quantity" class="form-input" min="1" required value="1">
                        </div>
                        <div>
                            <label class="form-label">Reference</label>
                            <input type="text" name="reference" class="form-input" placeholder="Invoice # / receipt">
                        </div>
                    </div>
                    <div>
                        <label class="form-label">Reason</label>
                        <input type="text" name="reason" class="form-input" placeholder="Optional note">
                    </div>
                    <button class="btn-primary btn-sm"><i class="bi bi-check-lg"></i> Record Movement</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Stock History ({{ $product->stockMovements->count() }})</div>
            <div class="card-body p-0">
                <table class="table-base w-full">
                    <thead class="bg-slate-50">
                        <tr><th>Date</th><th>Type</th><th class="text-right">Qty</th><th class="text-right">Before</th><th class="text-right">After</th><th>By</th><th>Reason</th></tr>
                    </thead>
                    <tbody>
                    @forelse($product->stockMovements as $m)
                        <tr>
                            <td>{{ $m->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                @php $tone = in_array($m->type, ['purchase','return']) ? 'badge-success' : 'badge-danger'; @endphp
                                <span class="{{ $tone }}">{{ ucfirst($m->type) }}</span>
                            </td>
                            <td class="text-right">{{ $m->quantity }}</td>
                            <td class="text-right text-slate-600">{{ $m->balance_before }}</td>
                            <td class="text-right font-semibold">{{ $m->balance_after }}</td>
                            <td class="text-slate-600">{{ $m->user?->name ?? '—' }}</td>
                            <td class="text-slate-500">{{ $m->reason ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-6 text-center text-slate-400">No stock movements yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection