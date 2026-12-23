@csrf
<div class="grid grid-cols-1 gap-4 md:grid-cols-12">

    <div class="md:col-span-4">
        <label class="form-label">Category <span class="text-red-500">*</span></label>
        <select name="expense_category_id" class="form-select" required>
            <option value="">— Select —</option>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" @selected(old('expense_category_id', $expense->expense_category_id ?? '')==$c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-4">
        <label class="form-label">Date <span class="text-red-500">*</span></label>
        <input type="date" name="expense_date" class="form-input" required
               value="{{ old('expense_date', $expense->expense_date?->toDateString() ?? now()->toDateString()) }}">
    </div>
    <div class="md:col-span-4">
        <label class="form-label">Amount (TZS) <span class="text-red-500">*</span></label>
        <input type="number" step="0.01" name="amount" class="form-input" required
               value="{{ old('amount', $expense->amount ?? '') }}">
    </div>

    <div class="md:col-span-12">
        <label class="form-label">Description <span class="text-red-500">*</span></label>
        <input type="text" name="description" class="form-input" required
               value="{{ old('description', $expense->description ?? '') }}">
    </div>

    <div class="md:col-span-4">
        <label class="form-label">Payment Method <span class="text-red-500">*</span></label>
        <select name="payment_method" class="form-select" required>
            @foreach(['cash','mpesa','airtel_money','tigo_pesa','halopesa','bank_transfer','other'] as $m)
                <option value="{{ $m }}" @selected(old('payment_method', $expense->payment_method ?? 'cash')===$m)>
                    {{ ucwords(str_replace('_',' ', $m)) }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-4">
        <label class="form-label">Supplier / Payee</label>
        <input type="text" name="supplier_payee" class="form-input"
               value="{{ old('supplier_payee', $expense->supplier_payee ?? '') }}">
    </div>
    <div class="md:col-span-4">
        <label class="form-label">Reference Number</label>
        <input type="text" name="reference_number" class="form-input"
               value="{{ old('reference_number', $expense->reference_number ?? '') }}">
    </div>

    <div class="md:col-span-6">
        <label class="form-label">Receipt (JPG/PNG/PDF, max 4MB)</label>
        <input type="file" name="receipt" class="form-input" accept=".jpg,.jpeg,.png,.pdf">
        @if(!empty($expense->receipt_path))
            <p class="mt-1 text-xs text-slate-500">Current: <a href="{{ Storage::url($expense->receipt_path) }}" target="_blank" class="text-brand-600">view</a></p>
        @endif
    </div>

    @if(auth()->user()->hasAnyRole(['Super Admin', 'Admin']))
        <div class="md:col-span-6">
            <label class="form-label">Approval Status</label>
            <select name="approval_status" class="form-select">
                <option value="approved" @selected(old('approval_status', $expense->approval_status ?? 'approved')==='approved')>Approved</option>
                <option value="pending"  @selected(old('approval_status', $expense->approval_status ?? '')==='pending')>Pending</option>
                <option value="rejected" @selected(old('approval_status', $expense->approval_status ?? '')==='rejected')>Rejected</option>
            </select>
        </div>
    @endif
</div>

<div class="mt-6 flex gap-2">
    <button class="btn-primary"><i class="bi bi-check-lg"></i> Save Expense</button>
    <a href="{{ route('expenses.index') }}" class="btn-secondary">Cancel</a>
</div>