@csrf
<div class="grid grid-cols-1 gap-4 md:grid-cols-12">

    <div class="md:col-span-6">
        <label class="form-label">Name <span class="text-red-500">*</span></label>
        <input type="text" name="name" value="{{ old('name', $package->name ?? '') }}"
               class="form-input @error('name') ring-2 ring-red-300 @enderror" required>
        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-3">
        <label class="form-label">Code <span class="text-red-500">*</span></label>
        <input type="text" name="code" value="{{ old('code', $package->code ?? '') }}"
               class="form-input @error('code') ring-2 ring-red-300 @enderror" required>
        @error('code') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-3">
        <label class="form-label">Status <span class="text-red-500">*</span></label>
        <select name="status" class="form-select" required>
            <option value="active"   @selected(old('status', $package->status ?? 'active')==='active')>Active</option>
            <option value="inactive" @selected(old('status', $package->status ?? '')==='inactive')>Inactive</option>
        </select>
    </div>

    <div class="md:col-span-3">
        <label class="form-label">Price (TZS) <span class="text-red-500">*</span></label>
        <input type="number" step="0.01" name="price"
               value="{{ old('price', $package->price ?? 0) }}" class="form-input" required>
    </div>

    <div class="md:col-span-3">
        <label class="form-label">Billing Cycle <span class="text-red-500">*</span></label>
        <select name="billing_cycle" class="form-select" required>
            <option value="monthly"   @selected(old('billing_cycle', $package->billing_cycle ?? 'annually')==='monthly')>Monthly</option>
            <option value="quarterly" @selected(old('billing_cycle', $package->billing_cycle ?? '')==='quarterly')>Quarterly</option>
            <option value="annually"  @selected(old('billing_cycle', $package->billing_cycle ?? '')==='annually')>Annually</option>
        </select>
    </div>

    <div class="md:col-span-3">
        <label class="form-label">Disk Space</label>
        <input type="text" name="disk_space" value="{{ old('disk_space', $package->disk_space ?? '') }}"
               class="form-input" placeholder="e.g. 5 GB">
    </div>

    <div class="md:col-span-3">
        <label class="form-label">Bandwidth</label>
        <input type="text" name="bandwidth" value="{{ old('bandwidth', $package->bandwidth ?? '') }}"
               class="form-input" placeholder="e.g. 50 GB">
    </div>

    <div class="md:col-span-2">
        <label class="form-label">Websites</label>
        <input type="number" name="websites" value="{{ old('websites', $package->websites ?? 1) }}"
               class="form-input" min="0">
    </div>

    <div class="md:col-span-2">
        <label class="form-label">Email Accounts</label>
        <input type="number" name="email_accounts" value="{{ old('email_accounts', $package->email_accounts ?? 0) }}"
               class="form-input" min="0">
    </div>

    <div class="md:col-span-2">
        <label class="form-label">Databases</label>
        <input type="number" name="databases" value="{{ old('databases', $package->databases ?? 0) }}"
               class="form-input" min="0">
    </div>

    <div class="md:col-span-2 flex items-end">
        <label class="flex items-center gap-2 text-sm text-slate-700">
            <input type="hidden" name="ssl_available" value="0">
            <input type="checkbox" name="ssl_available" value="1"
                   @checked(old('ssl_available', $package->ssl_available ?? false))
                   class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
            SSL
        </label>
    </div>

    <div class="md:col-span-2 flex items-end">
        <label class="flex items-center gap-2 text-sm text-slate-700">
            <input type="hidden" name="backup_available" value="0">
            <input type="checkbox" name="backup_available" value="1"
                   @checked(old('backup_available', $package->backup_available ?? false))
                   class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
            Backup
        </label>
    </div>

    <div class="md:col-span-2 flex items-end">
        <label class="flex items-center gap-2 text-sm text-slate-700">
            <input type="hidden" name="control_panel_available" value="0">
            <input type="checkbox" name="control_panel_available" value="1"
                   @checked(old('control_panel_available', $package->control_panel_available ?? false))
                   class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
            Control Panel
        </label>
    </div>

    <div class="md:col-span-12">
        <label class="form-label">Description</label>
        <textarea name="description" rows="2" class="form-input">{{ old('description', $package->description ?? '') }}</textarea>
    </div>

    <div class="md:col-span-12">
        <label class="form-label">Additional Features</label>
        <textarea name="additional_features" rows="2" class="form-input">{{ old('additional_features', $package->additional_features ?? '') }}</textarea>
    </div>

</div>

<div class="mt-6 flex gap-2">
    <button class="btn-primary"><i class="bi bi-check-lg"></i> Save Package</button>
    <a href="{{ route('hosting-packages.index') }}" class="btn-secondary">Cancel</a>
</div>