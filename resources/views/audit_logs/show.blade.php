@extends('layouts.app')
@section('title', 'Audit Log #' . $auditLog->id)

@section('content')
<div class="mx-auto max-w-3xl space-y-4">
    <div class="card">
        <div class="card-body space-y-2 text-sm">
            <div class="flex justify-between"><span class="text-slate-500">Action</span><span class="badge-info">{{ $auditLog->action }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">User</span><span>{{ $auditLog->user?->name ?? 'System' }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Date</span><span>{{ $auditLog->created_at->format('d/m/Y H:i:s') }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Record</span>
                <span>{{ $auditLog->auditable_type ? class_basename($auditLog->auditable_type) . ' #' . $auditLog->auditable_id : '—' }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">IP</span><span>{{ $auditLog->ip_address ?? '—' }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">User Agent</span><span class="text-xs text-slate-500">{{ $auditLog->user_agent ?? '—' }}</span></div>
        </div>
    </div>

    @if($auditLog->previous_values || $auditLog->new_values)
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div class="card">
                <div class="card-header">Previous Values</div>
                <div class="card-body">
                    @if($auditLog->previous_values)
                        <pre class="overflow-x-auto rounded bg-slate-50 p-2 text-xs">{{ json_encode($auditLog->previous_values, JSON_PRETTY_PRINT) }}</pre>
                    @else <p class="text-xs text-slate-400">None</p> @endif
                </div>
            </div>
            <div class="card">
                <div class="card-header">New Values</div>
                <div class="card-body">
                    @if($auditLog->new_values)
                        <pre class="overflow-x-auto rounded bg-slate-50 p-2 text-xs">{{ json_encode($auditLog->new_values, JSON_PRETTY_PRINT) }}</pre>
                    @else <p class="text-xs text-slate-400">None</p> @endif
                </div>
            </div>
        </div>
    @endif
</div>
@endsection