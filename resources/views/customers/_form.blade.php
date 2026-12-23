@csrf
<div class="grid grid-cols-1 gap-4 md:grid-cols-12">

    <div class="md:col-span-3">
        <label class="form-label">Customer Type <span class="text-red-500">*</span></label>
        <select name="type" class="form-select" required>
            <option value="individual" @selected(old('type', $customer->type ?? 'individual')==='individual')>Individual</option>
            <option value="company"    @selected(old('type', $customer->type ?? '')==='company')>Company</option>
        </select>
    </div>

    <div class="md:col-span-9">
        <label class="form-label">Name <span class="text-red-500">*</span></label>
        <input type="text" name="name" value="{{ old('name', $customer->name ?? '') }}"
               class="form-input @error('name') ring-2 ring-red-300 @enderror" required>
        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-4">
        <label class="form-label">Contact Person</label>
        <input type="text" name="contact_person" value="{{ old('contact_person', $customer->contact_person ?? '') }}" class="form-input">
    </div>

    <div class="md:col-span-4">
        <label class="form-label">Email</label>
        <input type="email" name="email" value="{{ old('email', $customer->email ?? '') }}"
               class="form-input @error('email') ring-2 ring-red-300 @enderror">
        @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-4">
        <label class="form-label">Phone (Primary)</label>
        <input type="text" name="phone_primary" value="{{ old('phone_primary', $customer->phone_primary ?? '') }}" class="form-input">
    </div>

    <div class="md:col-span-4">
        <label class="form-label">Phone (Alternative)</label>
        <input type="text" name="phone_alternative" value="{{ old('phone_alternative', $customer->phone_alternative ?? '') }}" class="form-input">
    </div>

    <div class="md:col-span-8">
        <label class="form-label">Address</label>
        <input type="text" name="address" value="{{ old('address', $customer->address ?? '') }}" class="form-input">
    </div>

    <div class="md:col-span-4">
        <label class="form-label">City</label>
        <input type="text" name="city" value="{{ old('city', $customer->city ?? '') }}" class="form-input">
    </div>

    <div class="md:col-span-4">
        <label class="form-label">Region</label>
        <input type="text" name="region" value="{{ old('region', $customer->region ?? '') }}" class="form-input">
    </div>

    <div class="md:col-span-4">
        <label class="form-label">Country</label>
        <input type="text" name="country" value="{{ old('country', $customer->country ?? 'Tanzania') }}" class="form-input">
    </div>

    <div class="md:col-span-4">
        <label class="form-label">TIN (Optional)</label>
        <input type="text" name="tin" value="{{ old('tin', $customer->tin ?? '') }}" class="form-input">
    </div>

    <div class="md:col-span-4">
        <label class="form-label">Status <span class="text-red-500">*</span></label>
        <select name="status" class="form-select" required>
            <option value="active"   @selected(old('status', $customer->status ?? 'active')==='active')>Active</option>
            <option value="inactive" @selected(old('status', $customer->status ?? '')==='inactive')>Inactive</option>
        </select>
    </div>

    <div class="md:col-span-4">
        <label class="form-label">Notes</label>
        <input type="text" name="notes" value="{{ old('notes', $customer->notes ?? '') }}" class="form-input">
    </div>

</div>

<div class="mt-6 flex gap-2">
    <button class="btn-primary"><i class="bi bi-check-lg"></i> Save Customer</button>
    <a href="{{ route('customers.index') }}" class="btn-secondary">Cancel</a>
</div>