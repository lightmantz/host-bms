@csrf
@php
    $defaultItem = ['description' => '', 'quantity' => 1, 'unit_price' => 0, 'discount' => 0];

    if (isset($prefill['items']) && count($prefill['items']) > 0) {
        $existingItems = old('items', $prefill['items']);
    } elseif (old('items')) {
        $existingItems = old('items');
    } elseif (isset($invoice) && $invoice->exists) {
        $existingItems = $invoice->items->map(fn($i) => [
            'description' => $i->description,
            'quantity'    => $i->quantity,
            'unit_price'  => $i->unit_price,
            'discount'    => $i->discount,
        ])->toArray();
    } else {
        $existingItems = [$defaultItem];
    }
@endphp

<div class="grid grid-cols-1 gap-4 md:grid-cols-12">

    <div class="md:col-span-6">
        <label class="form-label">Customer <span class="text-red-500">*</span></label>
        <select name="customer_id" class="form-select" required>
            <option value="">— Select —</option>
            @foreach($customers as $c)
                <option value="{{ $c->id }}"
                    @selected(old('customer_id', $invoice->customer_id ?? ($prefill['customer_id'] ?? ''))==$c->id)>
                    {{ $c->name }} ({{ $c->reference }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="md:col-span-3">
        <label class="form-label">Invoice Type <span class="text-red-500">*</span></label>
        <select name="invoice_type" class="form-select" required>
            @foreach(['hosting_subscription','domain_registration','domain_renewal','hosting_renewal','computer_repair','product_sale','website_development','general_service'] as $t)
                <option value="{{ $t }}"
                    @selected(old('invoice_type', $invoice->invoice_type ?? ($prefill['invoice_type'] ?? 'general_service'))===$t)>
                    {{ ucfirst(str_replace('_', ' ', $t)) }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="md:col-span-3">
        <label class="form-label">Status <span class="text-red-500">*</span></label>
        <select name="status" class="form-select" required>
            <option value="draft"  @selected(old('status', $invoice->status ?? 'draft')==='draft')>Draft</option>
            <option value="unpaid" @selected(old('status', $invoice->status ?? '')==='unpaid')>Unpaid (issue now)</option>
        </select>
    </div>

    <div class="md:col-span-3">
        <label class="form-label">Invoice Date <span class="text-red-500">*</span></label>
        <input type="date" name="invoice_date" class="form-input" required
               value="{{ old('invoice_date', $invoice->invoice_date?->toDateString() ?? now()->toDateString()) }}">
    </div>

    <div class="md:col-span-3">
        <label class="form-label">Due Date <span class="text-red-500">*</span></label>
        <input type="date" name="due_date" class="form-input" required
               value="{{ old('due_date', $invoice->due_date?->toDateString() ?? now()->addDays(7)->toDateString()) }}">
    </div>

    <div class="md:col-span-3">
        <label class="form-label">Discount (TZS)</label>
        <input type="number" step="0.01" name="discount" id="inv_discount" class="form-input"
               value="{{ old('discount', $invoice->discount ?? 0) }}">
    </div>

    <div class="md:col-span-3">
        <label class="form-label">Tax (TZS)</label>
        <input type="number" step="0.01" name="tax" id="inv_tax" class="form-input"
               value="{{ old('tax', $invoice->tax ?? 0) }}">
    </div>

    <div class="md:col-span-12">
        <label class="form-label">Line Items <span class="text-red-500">*</span></label>
        <div id="items-wrap" class="space-y-2">
            @foreach($existingItems as $idx => $row)
                <div class="item-row grid grid-cols-12 gap-2">
                    <input type="text" name="items[{{ $idx }}][description]" class="form-input col-span-6"
                           placeholder="Description" value="{{ $row['description'] ?? '' }}" required>
                    <input type="number" step="0.01" name="items[{{ $idx }}][quantity]" class="form-input col-span-2"
                           placeholder="Qty" value="{{ $row['quantity'] ?? 1 }}" required>
                    <input type="number" step="0.01" name="items[{{ $idx }}][unit_price]" class="form-input col-span-2"
                           placeholder="Unit Price" value="{{ $row['unit_price'] ?? 0 }}" required>
                    <input type="number" step="0.01" name="items[{{ $idx }}][discount]" class="form-input col-span-1"
                           placeholder="Disc" value="{{ $row['discount'] ?? 0 }}">
                    <button type="button" class="btn-danger btn-sm col-span-1" onclick="this.closest('.item-row').remove()">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            @endforeach
        </div>
        <button type="button" class="btn-secondary btn-sm mt-2" onclick="addItem()">
            <i class="bi bi-plus-lg"></i> Add Line
        </button>
    </div>

    <div class="md:col-span-12">
        <label class="form-label">Notes</label>
        <textarea name="notes" rows="2" class="form-input">{{ old('notes', $prefill['notes'] ?? ($invoice->notes ?? '')) }}</textarea>
    </div>
</div>

<div class="mt-6 flex gap-2">
    <button class="btn-primary"><i class="bi bi-check-lg"></i> Save Invoice</button>
    <a href="{{ route('invoices.index') }}" class="btn-secondary">Cancel</a>
</div>

@push('scripts')
<script>
    let idx = {{ count($existingItems) }};
    function addItem() {
        const wrap = document.getElementById('items-wrap');
        const row = document.createElement('div');
        row.className = 'item-row grid grid-cols-12 gap-2';
        row.innerHTML = `
            <input type="text" name="items[${idx}][description]" class="form-input col-span-6" placeholder="Description" required>
            <input type="number" step="0.01" name="items[${idx}][quantity]" class="form-input col-span-2" value="1" required>
            <input type="number" step="0.01" name="items[${idx}][unit_price]" class="form-input col-span-2" value="0" required>
            <input type="number" step="0.01" name="items[${idx}][discount]" class="form-input col-span-1" value="0">
            <button type="button" class="btn-danger btn-sm col-span-1" onclick="this.closest('.item-row').remove()"><i class="bi bi-x-lg"></i></button>`;
        wrap.appendChild(row);
        idx++;
    }
</script>
@endpush