@extends('layouts.app')
@section('title', 'Expiry Reminders')
@section('subtitle', 'Automated reminder history')

@section('actions')
    <form method="POST" action="{{ route('reminders.run') }}" class="inline">
        @csrf
        <button class="btn-primary btn-sm"><i class="bi bi-play-fill"></i> Run Now</button>
    </form>
@endsection

@section('content')
    <div class="mb-5 grid grid-cols-1 gap-4 md:grid-cols-3">
        <div class="card p-4"><p class="text-xs text-slate-500">Total Sent</p>
            <p class="text-2xl font-bold text-emerald-600">{{ $summary['sent'] }}</p></div>
        <div class="card p-4"><p class="text-xs text-slate-500">Failed</p>
            <p class="text-2xl font-bold text-red-600">{{ $summary['failed'] }}</p></div>
        <div class="card p-4"><p class="text-xs text-slate-500">Today</p>
            <p class="text-2xl font-bold text-slate-800">{{ $summary['today'] }}</p></div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="GET" class="mb-4 grid grid-cols-1 gap-2 md:grid-cols-4">
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="sent"    @selected(request('status')==='sent')>Sent</option>
                    <option value="failed"  @selected(request('status')==='failed')>Failed</option>
                    <option value="pending" @selected(request('status')==='pending')>Pending</option>
                </select>
                <select name="reminder_type" class="form-select">
                    <option value="">All Types</option>
                    <option value="sub_"    @selected(request('reminder_type')==='sub_')>Subscription</option>
                    <option value="domain_" @selected(request('reminder_type')==='domain_')>Domain</option>
                </select>
                <div class="md:col-span-2 flex gap-2">
                    <button class="btn-primary btn-sm"><i class="bi bi-search"></i> Filter</button>
                    <a href="{{ route('reminders.index') }}" class="btn-secondary btn-sm">Reset</a>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="table-base w-full">
                    <thead class="bg-slate-50">
                        <tr><th>Date</th><th>Type</th><th>Record</th><th>Recipient</th><th>Status</th><th>Response</th></tr>
                    </thead>
                    <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                            <td><code class="text-xs">{{ $log->reminder_type }}</code></td>
                            <td class="text-slate-600">{{ class_basename($log->remindable_type) }} #{{ $log->remindable_id }}</td>
                            <td class="text-slate-600">{{ $log->recipient_email }}</td>
                            <td>
                                <span class="{{ match($log->status) {
                                    'sent' => 'badge-success', 'failed' => 'badge-danger', default => 'badge-warn',
                                } }}">{{ ucfirst($log->status) }}</span>
                            </td>
                            <td class="max-w-xs truncate text-xs text-slate-500" title="{{ $log->response }}">{{ $log->response ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-10 text-center text-slate-400">No reminders sent yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $logs->links() }}</div>
        </div>
    </div>
@endsection