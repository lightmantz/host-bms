@csrf
<div class="grid grid-cols-1 gap-4 md:grid-cols-12">

    <div class="md:col-span-6">
        <label class="form-label">Customer <span class="text-red-500">*</span></label>
        <select name="customer_id" class="form-select" required>
            <option value="">— Select —</option>
            @foreach($customers as $c)
                <option value="{{ $c->id }}" @selected(old('customer_id', $job->customer_id ?? '')==$c->id)>{{ $c->name }} ({{ $c->reference }})</option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-3">
        <label class="form-label">Date Received <span class="text-red-500">*</span></label>
        <input type="date" name="date_received" class="form-input" required
               value="{{ old('date_received', $job->date_received?->toDateString() ?? now()->toDateString()) }}">
    </div>
    <div class="md:col-span-3">
        <label class="form-label">Status <span class="text-red-500">*</span></label>
        <select name="status" class="form-select" required>
            @foreach(['received','under_diagnosis','awaiting_customer_approval','awaiting_parts','in_progress','completed','ready_for_collection','delivered','cancelled'] as $s)
                <option value="{{ $s }}" @selected(old('status', $job->status ?? 'received')===$s)>{{ ucfirst(str_replace('_',' ', $s)) }}</option>
            @endforeach
        </select>
    </div>

    <div class="md:col-span-4">
        <label class="form-label">Device Type <span class="text-red-500">*</span></label>
        <input type="text" name="device_type" class="form-input" required placeholder="Laptop / Desktop / Printer"
               value="{{ old('device_type', $job->device_type ?? '') }}">
    </div>
    <div class="md:col-span-4">
        <label class="form-label">Brand</label>
        <input type="text" name="brand" class="form-input" value="{{ old('brand', $job->brand ?? '') }}">
    </div>
    <div class="md:col-span-4">
        <label class="form-label">Model</label>
        <input type="text" name="model" class="form-input" value="{{ old('model', $job->model ?? '') }}">
    </div>

    <div class="md:col-span-4">
        <label class="form-label">Serial Number</label>
        <input type="text" name="serial_number" class="form-input" value="{{ old('serial_number', $job->serial_number ?? '') }}">
    </div>
    <div class="md:col-span-4">
        <label class="form-label">Technician</label>
        <select name="assigned_technician_id" class="form-select">
            <option value="">— Unassigned —</option>
            @foreach($technicians as $t)
                <option value="{{ $t->id }}" @selected(old('assigned_technician_id', $job->assigned_technician_id ?? '')==$t->id)>{{ $t->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-4">
        <label class="form-label">Estimated Completion</label>
        <input type="date" name="estimated_completion_date" class="form-input"
               value="{{ old('estimated_completion_date', $job->estimated_completion_date?->toDateString()) }}">
    </div>

    <div class="md:col-span-12">
        <label class="form-label">Reported Problem <span class="text-red-500">*</span></label>
        <textarea name="reported_problem" rows="3" class="form-input" required>{{ old('reported_problem', $job->reported_problem ?? '') }}</textarea>
    </div>

    <div class="md:col-span-6">
        <label class="form-label">Accessories Received</label>
        <textarea name="accessories_received" rows="2" class="form-input">{{ old('accessories_received', $job->accessories_received ?? '') }}</textarea>
    </div>
    <div class="md:col-span-6">
        <label class="form-label">Physical Condition</label>
        <textarea name="physical_condition" rows="2" class="form-input">{{ old('physical_condition', $job->physical_condition ?? '') }}</textarea>
    </div>

    <div class="md:col-span-4">
        <label class="form-label">Labour Cost (TZS)</label>
        <input type="number" step="0.01" name="labor_cost" class="form-input"
               value="{{ old('labor_cost', $job->labor_cost ?? 0) }}">
    </div>
    <div class="md:col-span-4">
        <label class="form-label">Repair Cost (TZS) <span class="text-slate-400">(auto)</span></label>
        <input type="number" step="0.01" name="repair_cost" class="form-input"
               value="{{ old('repair_cost', $job->repair_cost ?? 0) }}">
    </div>
</div>

<div class="mt-6 flex gap-2">
    <button class="btn-primary"><i class="bi bi-check-lg"></i> Save Job</button>
    <a href="{{ route('repair-jobs.index') }}" class="btn-secondary">Cancel</a>
</div>