<form method="GET" class="mb-4 flex flex-wrap items-end gap-3 rounded-lg border border-slate-200 bg-white p-3">
    <div>
        <label class="form-label">From</label>
        <input type="date" name="from" value="{{ $from }}" class="form-input">
    </div>
    <div>
        <label class="form-label">To</label>
        <input type="date" name="to" value="{{ $to }}" class="form-input">
    </div>
    <button class="btn-primary btn-sm"><i class="bi bi-search"></i> Apply</button>

    <div class="ml-auto flex gap-2">
        <a href="{{ request()->url() }}?from={{ $from }}&to={{ $to }}&export=csv"
           class="btn-secondary btn-sm"><i class="bi bi-filetype-csv"></i> CSV</a>
    </div>
</form>