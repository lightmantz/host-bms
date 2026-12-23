@csrf
<div class="grid grid-cols-1 gap-4 md:grid-cols-12">

    <div class="md:col-span-3">
        <label class="form-label">SKU</label>
        <input type="text" name="sku" value="{{ old('sku', $product->sku ?? '') }}" class="form-input" placeholder="Auto if blank">
    </div>
    <div class="md:col-span-6">
        <label class="form-label">Name <span class="text-red-500">*</span></label>
        <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" class="form-input" required>
    </div>
    <div class="md:col-span-3">
        <label class="form-label">Status <span class="text-red-500">*</span></label>
        <select name="status" class="form-select" required>
            <option value="active"   @selected(old('status', $product->status ?? 'active')==='active')>Active</option>
            <option value="inactive" @selected(old('status', $product->status ?? '')==='inactive')>Inactive</option>
        </select>
    </div>

    <div class="md:col-span-4">
        <label class="form-label">Category</label>
        <select name="product_category_id" class="form-select">
            <option value="">— None —</option>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" @selected(old('product_category_id', $product->product_category_id ?? '')==$c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-4">
        <label class="form-label">Supplier</label>
        <select name="supplier_id" class="form-select">
            <option value="">— None —</option>
            @foreach($suppliers as $s)
                <option value="{{ $s->id }}" @selected(old('supplier_id', $product->supplier_id ?? '')==$s->id)>{{ $s->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-4">
        <label class="form-label">Reorder Level</label>
        <input type="number" name="reorder_level" value="{{ old('reorder_level', $product->reorder_level ?? 5) }}" class="form-input" min="0">
    </div>

    <div class="md:col-span-4">
        <label class="form-label">Purchase Price (TZS) <span class="text-red-500">*</span></label>
        <input type="number" step="0.01" name="purchase_price" value="{{ old('purchase_price', $product->purchase_price ?? 0) }}" class="form-input" required>
    </div>
    <div class="md:col-span-4">
        <label class="form-label">Selling Price (TZS) <span class="text-red-500">*</span></label>
        <input type="number" step="0.01" name="selling_price" value="{{ old('selling_price', $product->selling_price ?? 0) }}" class="form-input" required>
    </div>
    @if(!isset($product) || !$product->exists)
        <div class="md:col-span-4">
            <label class="form-label">Initial Stock</label>
            <input type="number" name="quantity_in_stock" value="{{ old('quantity_in_stock', 0) }}" class="form-input" min="0">
            <p class="mt-1 text-xs text-slate-400">After creation, use stock adjustments to change quantity.</p>
        </div>
    @else
        <div class="md:col-span-4">
            <label class="form-label">Current Stock</label>
            <input type="text" value="{{ $product->quantity_in_stock }}" class="form-input bg-slate-100" disabled>
            <p class="mt-1 text-xs text-slate-400">Use the Adjust Stock button on the product page.</p>
        </div>
    @endif

    <div class="md:col-span-12">
        <label class="form-label">Description</label>
        <textarea name="description" rows="2" class="form-input">{{ old('description', $product->description ?? '') }}</textarea>
    </div>
</div>

<div class="mt-6 flex gap-2">
    <button class="btn-primary"><i class="bi bi-check-lg"></i> Save Product</button>
    <a href="{{ route('products.index') }}" class="btn-secondary">Cancel</a>
</div>