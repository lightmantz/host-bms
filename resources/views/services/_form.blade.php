@csrf
<div class="grid grid-cols-1 gap-4 md:grid-cols-12">

    <div class="md:col-span-3">
        <label class="form-label">Service Code</label>
        <input type="text" name="service_code" value="{{ old('service_code', $service->service_code ?? '') }}"
               class="form-input" placeholder="Auto if blank">
    </div>
    <div class="md:col-span-6">
        <label class="form-label">Name <span class="text-red-500">*</span></label>
        <input type="text" name="name" value="{{ old('name', $service->name ?? '') }}" class="form-input" required>
    </div>
    <div class="md:col-span-3">
        <label class="form-label">Status <span class="text-red-500">*</span></label>
        <select name="status" class="form-select" required>
            <option value="active"   @selected(old('status', $service->status ?? 'active')==='active')>Active</option>
            <option value="inactive" @selected(old('status', $service->status ?? '')==='inactive')>Inactive</option>
        </select>
    </div>

    <div class="md:col-span-4">
        <label class="form-label">Category</label>
        <input type="text" name="category" value="{{ old('category', $service->category ?? '') }}"
               class="form-input" placeholder="e.g. Repair, Software, Web, Design">
    </div>
    <div class="md:col-span-4">
        <label class="form-label">Standard Price (TZS) <span class="text-red-500">*</span></label>
        <input type="number" step="0.01" name="standard_price"
               value="{{ old('standard_price', $service->standard_price ?? 0) }}" class="form-input" required>
    </div>
    <div class="md:col-span-4">
        <label class="form-label">Estimated Cost (TZS)</label>
        <input type="number" step="0.01" name="estimated_cost"
               value="{{ old('estimated_cost', $service->estimated_cost ?? 0) }}" class="form-input">
    </div>

    <div class="md:col-span-12">
        <label class="form-label">Description</label>
        <textarea name="description" rows="2" class="form-input">{{ old('description', $service->description ?? '') }}</textarea>
    </div>
    <div class="md:col-span-12">
        <label class="form-label">Notes</label>
        <textarea name="notes" rows="2" class="form-input">{{ old('notes', $service->notes ?? '') }}</textarea>
    </div>
</div>

<div class="mt-6 flex gap-2">
    <button class="btn-primary"><i class="bi bi-check-lg"></i> Save Service</button>
    <a href="{{ route('services.index') }}" class="btn-secondary">Cancel</a>
</div>