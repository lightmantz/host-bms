@csrf
<div class="grid grid-cols-1 gap-4 md:grid-cols-12">

    <div class="md:col-span-6">
        <label class="form-label">Customer <span class="text-red-500">*</span></label>
        <select name="customer_id" class="form-select" required>
            <option value="">— Select —</option>
            @foreach($customers as $c)
                <option value="{{ $c->id }}" @selected(old('customer_id', $subscription->customer_id ?? '')==$c->id)>
                    {{ $c->name }} ({{ $c->reference }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="md:col-span-6">
        <label class="form-label">Hosting Package <span class="text-red-500">*</span></label>
        <select name="hosting_package_id" class="form-select" required>
            <option value="">— Select —</option>
            @foreach($packages as $p)
                <option value="{{ $p->id }}" data-price="{{ $p->price }}"
                        @selected(old('hosting_package_id', $subscription->hosting_package_id ?? '')==$p->id)>
                    {{ $p->name }} — TZS {{ number_format($p->price, 0) }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="md:col-span-6">
        <label class="form-label">Domain (optional)</label>
        <select name="domain_id" class="form-select">
            <option value="">— None —</option>
            @foreach($domains as $d)
                <option value="{{ $d->id }}" @selected(old('domain_id', $subscription->domain_id ?? '')==$d->id)>
                    {{ $d->name }}{{ $d->extension }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="md:col-span-3">
        <label class="form-label">Billing Cycle <span class="text-red-500">*</span></label>
        <select name="billing_cycle" class="form-select" required>
            @foreach(['monthly','quarterly','annually'] as $b)
                <option value="{{ $b }}" @selected(old('billing_cycle', $subscription->billing_cycle ?? 'annually')===$b)>
                    {{ ucfirst($b) }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-3">
        <label class="form-label">Status <span class="text-red-500">*</span></label>
        <select name="status" class="form-select" required>
            @foreach(['pending','active','expiring_soon','expired','suspended','cancelled'] as $s)
                <option value="{{ $s }}" @selected(old('status', $subscription->status ?? 'pending')===$s)>
                    {{ ucfirst(str_replace('_',' ', $s)) }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="md:col-span-3">
        <label class="form-label">Start Date <span class="text-red-500">*</span></label>
        <input type="date" name="start_date" value="{{ old('start_date', $subscription->start_date?->toDateString() ?? now()->toDateString()) }}" class="form-input" required>
    </div>
    <div class="md:col-span-3">
        <label class="form-label">Expiry Date <span class="text-slate-400">(auto)</span></label>
        <input type="date" name="expiry_date" value="{{ old('expiry_date', $subscription->expiry_date?->toDateString()) }}" class="form-input">
    </div>

    <div class="md:col-span-4">
        <label class="form-label">Agreed Price (TZS)</label>
        <input type="number" step="0.01" name="agreed_price" id="agreed_price"
               value="{{ old('agreed_price', $subscription->agreed_price ?? '') }}" class="form-input">
        <p class="mt-1 text-xs text-slate-400">Leave blank to use package price.</p>
    </div>
    <div class="md:col-span-2">
        <label class="form-label">Discount</label>
        <input type="number" step="0.01" name="discount" value="{{ old('discount', $subscription->discount ?? 0) }}" class="form-input">
    </div>
    <div class="md:col-span-2">
        <label class="form-label">Tax</label>
        <input type="number" step="0.01" name="tax" value="{{ old('tax', $subscription->tax ?? 0) }}" class="form-input">
    </div>

    <div class="md:col-span-4">
        <label class="form-label">Hosting Provider</label>
        <input type="text" name="hosting_provider" value="{{ old('hosting_provider', $subscription->hosting_provider ?? '') }}" class="form-input">
    </div>
    <div class="md:col-span-4">
        <label class="form-label">Hosting Username</label>
        <input type="text" name="hosting_username" value="{{ old('hosting_username', $subscription->hosting_username ?? '') }}" class="form-input">
    </div>

    <div class="md:col-span-12">
        <label class="form-label">Technical Notes</label>
        <textarea name="technical_notes" rows="3" class="form-input">{{ old('technical_notes', $subscription->technical_notes ?? '') }}</textarea>
    </div>
</div>

<div class="mt-5 flex gap-2">
    <button class="btn-primary"><i class="bi bi-check-lg"></i> Save Subscription</button>
    <a href="{{ route('subscriptions.index') }}" class="btn-secondary">Cancel</a>
</div>

@push('scripts')
<script>
    // Auto-fill agreed_price when a package is selected
    const pkgSelect = document.querySelector('select[name="hosting_package_id"]');
    const priceInput = document.getElementById('agreed_price');
    if (pkgSelect && priceInput) {
        pkgSelect.addEventListener('change', () => {
            const opt = pkgSelect.options[pkgSelect.selectedIndex];
            const price = opt?.dataset.price;
            if (price && !priceInput.value) {
                priceInput.value = price;
            }
        });
    }
</script>
@endpush