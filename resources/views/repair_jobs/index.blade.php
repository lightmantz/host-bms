@extends('layouts.app')
@section('title', 'Repair Jobs')
@section('subtitle', 'Computer & device repair tracking')

@section('actions')
    <a href="{{ route('repair-jobs.create') }}" class="btn-primary btn-sm">
        <i class="bi bi-plus-lg"></i> New Job
    </a>
@endsection

@section('content')

    <div class="mb-5 grid grid-cols-1 gap-4 md:grid-cols-4">
        <div class="card p-4">
            <p class="text-xs text-slate-500">Open Jobs</p>
            <p class="mt-1 text-2xl font-bold text-slate-800">{{ $summary['open'] }}</p>
        </div>
        <div class="card p-4">
            <p class="text-xs text-slate-500">In Progress</p>
            <p class="mt-1 text-2xl font-bold text-amber-600">{{ $summary['in_progress'] }}</p>
        </div>
        <div class="card p-4">
            <p class="text-xs text-slate-500">Delivered</p>
            <p class="mt-1 text-2xl font-bold text-emerald-600">{{ $summary['delivered'] }}</p>
        </div>
        <div class="card p-4">
            <p class="text-xs text-slate-500">Total Jobs</p>
            <p class="mt-1 text-2xl font-bold text-slate-800">{{ $summary['total'] }}</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body">

            <form method="GET" class="mb-4 grid grid-cols-1 gap-2 md:grid-cols-6">
                <input type="text" name="q" value="{{ request('q') }}" class="form-input md:col-span-2"
                       placeholder="Job #, serial or customer…">
                <select name="status" class="form-select md:col-span-2">
                    <option value="">All Status</option>
                    @foreach(['received','under_diagnosis','awaiting_customer_approval','awaiting_parts','in_progress','completed','ready_for_collection','delivered','cancelled'] as $s)
                        <option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst(str_replace('_',' ', $s)) }}</option>
                    @endforeach
                </select>
                <select name="technician_id" class="form-select">
                    <option value="">All Technicians</option>
                    @foreach($technicians as $t)
                        <option value="{{ $t->id }}" @selected(request('technician_id')==$t->id)>{{ $t->name }}</option>
                    @endforeach
                </select>
                <div class="flex gap-2">
                    <button class="btn-primary btn-sm"><i class="bi bi-search"></i> Filter</button>
                    <a href="{{ route('repair-jobs.index') }}" class="btn-secondary btn-sm">Reset</a>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="table-base w-full">
                    <thead class="bg-slate-50">
                        <tr>
                            <th>Job #</th><th>Customer</th><th>Device</th>
                            <th>Technician</th><th>Received</th><th class="text-right">Cost</th>
                            <th>Status</th><th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($jobs as $j)
                        <tr>
                            <td><a href="{{ route('repair-jobs.show', $j) }}" class="font-medium text-brand-600 hover:underline">{{ $j->job_number }}</a></td>
                            <td class="text-slate-600">{{ $j->customer?->name ?? '—' }}</td>
                            <td>
                                <div class="font-medium">{{ $j->device_type }}</div>
                                <div class="text-xs text-slate-500">{{ $j->brand }} {{ $j->model }}</div>
                            </td>
                            <td class="text-slate-600">{{ $j->technician?->name ?? '—' }}</td>
                            <td>{{ $j->date_received->format('d/m/Y') }}</td>
                            <td class="text-right font-semibold">TZS {{ number_format($j->repair_cost, 0) }}</td>
                            <td>
                                @php
                                    $badge = match($j->status) {
                                        'received' => 'badge-info',
                                        'under_diagnosis','awaiting_customer_approval','awaiting_parts' => 'badge-warn',
                                        'in_progress' => 'badge-info',
                                        'completed','ready_for_collection' => 'badge-success',
                                        'delivered' => 'badge-success',
                                        'cancelled' => 'badge-muted',
                                        default => 'badge-muted',
                                    };
                                @endphp
                                <span class="{{ $badge }}">{{ ucfirst(str_replace('_',' ', $j->status)) }}</span>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <a href="{{ route('repair-jobs.show', $j) }}" class="btn-secondary btn-sm"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('repair-jobs.card', $j) }}" class="btn-secondary btn-sm" title="Job Card PDF"><i class="bi bi-printer"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="py-10 text-center text-slate-400">No repair jobs yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $jobs->links() }}</div>
        </div>
    </div>
@endsection