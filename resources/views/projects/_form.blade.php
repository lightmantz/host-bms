@csrf
<div class="grid grid-cols-1 gap-4 md:grid-cols-12">

    <div class="md:col-span-6">
        <label class="form-label">Project Name <span class="text-red-500">*</span></label>
        <input type="text" name="project_name" value="{{ old('project_name', $project->project_name ?? '') }}" class="form-input" required>
    </div>
    <div class="md:col-span-6">
        <label class="form-label">Customer <span class="text-red-500">*</span></label>
        <select name="customer_id" class="form-select" required>
            <option value="">— Select —</option>
            @foreach($customers as $c)
                <option value="{{ $c->id }}" @selected(old('customer_id', $project->customer_id ?? '')==$c->id)>{{ $c->name }} ({{ $c->reference }})</option>
            @endforeach
        </select>
    </div>

    <div class="md:col-span-4">
        <label class="form-label">Developer</label>
        <select name="assigned_developer_id" class="form-select">
            <option value="">— Unassigned —</option>
            @foreach($developers as $d)
                <option value="{{ $d->id }}" @selected(old('assigned_developer_id', $project->assigned_developer_id ?? '')==$d->id)>{{ $d->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-4">
        <label class="form-label">Status <span class="text-red-500">*</span></label>
        <select name="status" class="form-select" required>
            @foreach(['pending','planning','in_progress','awaiting_customer_feedback','testing','completed','delivered','cancelled'] as $s)
                <option value="{{ $s }}" @selected(old('status', $project->status ?? 'pending')===$s)>{{ ucfirst(str_replace('_',' ', $s)) }}</option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-4">
        <label class="form-label">Contract Amount (TZS) <span class="text-red-500">*</span></label>
        <input type="number" step="0.01" name="contract_amount" class="form-input" required
               value="{{ old('contract_amount', $project->contract_amount ?? 0) }}">
    </div>

    <div class="md:col-span-3">
        <label class="form-label">Start Date</label>
        <input type="date" name="start_date" class="form-input"
               value="{{ old('start_date', $project->start_date?->toDateString() ?? now()->toDateString()) }}">
    </div>
    <div class="md:col-span-3">
        <label class="form-label">Expected Completion</label>
        <input type="date" name="expected_completion_date" class="form-input"
               value="{{ old('expected_completion_date', $project->expected_completion_date?->toDateString()) }}">
    </div>
    <div class="md:col-span-3">
        <label class="form-label">Amount Paid (TZS)</label>
        <input type="number" step="0.01" name="amount_paid" class="form-input"
               value="{{ old('amount_paid', $project->amount_paid ?? 0) }}">
    </div>

    <div class="md:col-span-12">
        <label class="form-label">Description</label>
        <textarea name="description" rows="3" class="form-input">{{ old('description', $project->description ?? '') }}</textarea>
    </div>
</div>

<div class="mt-6 flex gap-2">
    <button class="btn-primary"><i class="bi bi-check-lg"></i> Save Project</button>
    <a href="{{ route('projects.index') }}" class="btn-secondary">Cancel</a>
</div>