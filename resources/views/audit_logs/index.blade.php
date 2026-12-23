@extends('layouts.app')
@section('title', 'Audit Logs')
@section('subtitle', 'User activity & change history')

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="GET" class="mb-4 grid grid-cols-1 gap-2 md:grid-cols-6">
                <input type="text" name="q" value="{{ request('q') }}" class="form-input md:col-span-2"
                       placeholder="Action or user…">
                <input type="date" name="from" value="{{ request('from') }}" class="form-input">
                <input type="date" name="to" value="{{ request('to') }}" class="form-input">
                <div class="md:col-span-2 flex gap-2">
                    <button class="btn-primary btn-sm"><i class="bi bi-search"></i> Filter</button>
                    <a href="{{ route('audit-logs.index') }}" class="btn-secondary btn-sm">Reset</a>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="table-base w-full">
                    <thead class="bg-slate-50">
                        <tr><th>Date</th><th>User</th><th>Action</th><th>Record</th><th>IP</th><th></th></tr>
                    </thead>
                    <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td>{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                            <td class="text-slate-600">{{ $log->user?->name ?? 'System' }}</td>
                            <td><span class="badge-info">{{ $log->action }}</span></td>
                            <td class="text-slate-600">
                                {{ $log->auditable_type ? class_basename($log->auditable_type) . ' #' . $log->auditable_id : '—' }}
                            </td>
                            <td class="text-xs text-slate-500">{{ $log->ip_address ?? '—' }}</td>
                            <td class="text-right">
                                <a href="{{ route('audit-logs.show', $log) }}" class="btn-secondary btn-sm"><i class="bi bi-eye"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-10 text-center text-slate-400">No audit logs yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $logs->links() }}</div>
        </div>
    </div>
@endsection