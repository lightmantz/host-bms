@csrf
<div class="grid grid-cols-1 gap-4 md:grid-cols-12">

    <div class="md:col-span-5">
        <label class="form-label">Domain Name <span class="text-red-500">*</span></label>
        <input type="text" name="name" value="{{ old('name', $domain->name ?? '') }}" class="form-input" required
               placeholder="e.g. example (without extension)">
    </div>
    <div class="md:col-span-2">
        <label class="form-label">Extension <span class="text-red-500">*</span></label>
        <input type="text" name="extension" value="{{ old('extension', $domain->extension ?? '.co.tz') }}" class="form-input" required
               placeholder=".co.tz">
    </div>
    <div class="md:col-span-5">
        <label class="form-label">Customer <span class="text-red-500">*</span></label>
        <select name="customer_id" class="form-select" required>
            <option value="">— Select customer —</option>
            @foreach($customers as $c)
                <option value="{{ $c->id }}" @selected(old('customer_id', $domain->customer_id ?? '')==$c->id)>
                    {{ $c->name }} ({{ $c->reference }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="md:col-span-4">
        <label class="form-label">Registrar / Provider</label>
        <input type="text" name="registrar" value="{{ old('registrar', $domain->registrar ?? '') }}" class="form-input">
    </div>
    <div class="md:col-span-4">
        <label class="form-label">Nameservers</label>
        <input type="text" name="nameservers" value="{{ old('nameservers', $domain->nameservers ?? '') }}" class="form-input"
               placeholder="ns1.example.com, ns2.example.com">
    </div>
    <div class="md:col-span-4">
        <label class="form-label">Status <span class="text-red-500">*</span></label>
        <select name="status" class="form-select" required>
            @foreach(['active','expiring_soon','expired','pending_registration','pending_renewal','suspended','cancelled'] as $s)
                <option value="{{ $s }}" @selected(old('status', $domain->status ?? 'active')===$s)>
                    {{ ucfirst(str_replace('_',' ', $s)) }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="md:col-span-3">
        <label class="form-label">Registration Date</label>
        <input type="date" name="registration_date"
               value="{{ old('registration_date', $domain->registration_date?->toDateString()) }}" class="form-input">
    </div>
    <div class="md:col-span-3">
        <label class="form-label">Expiry Date</label>
        <input type="date" name="expiry_date"
               value="{{ old('expiry_date', $domain->expiry_date?->toDateString()) }}" class="form-input">
    </div>
    <div class="md:col-span-3">
        <label class="form-label">Renewal Date</label>
        <input type="date" name="renewal_date"
               value="{{ old('renewal_date', $domain->renewal_date?->toDateString()) }}" class="form-input">
    </div>
    <div class="md:col-span-3 flex items-end">
        <label class="flex items-center gap-2 text-sm text-slate-600">
            <input type="hidden" name="auto_renewal" value="0">
            <input type="checkbox" name="auto_renewal" value="1"
                   @checked(old('auto_renewal', $domain->auto_renewal ?? false))
                   class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
            Auto-renewal
        </label>
    </div>

    <div class="md:col-span-6">
        <label class="form-label">Registration Cost (TZS)</label>
        <input type="number" step="0.01" name="registration_cost"
               value="{{ old('registration_cost', $domain->registration_cost ?? 0) }}" class="form-input">
    </div>
    <div class="md:col-span-6">
        <label class="form-label">Selling Price (TZS)</label>
        <input type="number" step="0.01" name="selling_price"
               value="{{ old('selling_price', $domain->selling_price ?? 0) }}" class="form-input">
    </div>

    <div class="md:col-span-12">
        <label class="form-label">Notes</label>
        <textarea name="notes" rows="3" class="form-input">{{ old('notes', $domain->notes ?? '') }}</textarea>
    </div>
</div>

<div class="mt-5 flex gap-2">
    <button class="btn-primary"><i class="bi bi-check-lg"></i> Save Domain</button>
    <a href="{{ route('domains.index') }}" class="btn-secondary">Cancel</a>
</div>