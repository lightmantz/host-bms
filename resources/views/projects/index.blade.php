@extends('layouts.app')
@section('title', 'Projects')
@section('subtitle', 'Website development & custom project tracking')

@section('actions')
    <a href="{{ route('projects.create') }}" class="btn-primary btn-sm">
        <i class="bi bi-plus-lg"></i> New Project
    </a>
@endsection

@section('content')

    <div class="mb-5 grid grid-cols-1 gap-4 md:grid-cols-4">
        <div class="card p-4">
            <p class="text-xs text-slate-500">Total Projects</p>
            <p class="mt-1 text-2xl font-bold text-slate-800">{{ $summary['total'] }}</p>
        </div>
        <div class="card p-4">
            <p class="text-xs text-slate-500">In Progress</p>
            <p class="mt-1 text-2xl font-bold text-amber-600">{{ $summary['in_progress'] }}</p>
        </div>
        <div class="card p-4">
            <p class="text-xs text-slate-500">Completed / Delivered</p>
            <p class="mt-1 text-2xl font-bold text-emerald-600">{{ $summary['completed'] }}</p>
        </div>
        <div class="card p-4">
            <p class="text-xs text-slate-500">Total Contract Value</p>
            <p class="mt-1 text-2xl font-bold text-brand-600">TZS {{ number_format($summary['contract'], 0) }}</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="GET" class="mb-4 grid grid-cols-1 gap-2 md:grid-cols-6">
                <input type="text" name="q" value="{{ request('q') }}" class="form-input md:col-span-2"
                       placeholder="Reference, name or customer…">
                <select name="status" class="form-select md:col-span-2">
                    <option value="">All Status</option>
                    @foreach(['pending','planning','in_progress','awaiting_customer_feedback','testing','completed','delivered','cancelled'] as $s)
                        <option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst(str_replace('_',' ', $s)) }}</option>
                    @endforeach
                </select>
                <select name="developer_id" class="form-select">
                    <option value="">All Developers</option>
                    @foreach($developers as $d)
                        <option value="{{ $d->id }}" @selected(request('developer_id')==$d->id)>{{ $d->name }}</option>
                    @endforeach
                </select>
                <div class="flex gap-2">
                    <button class="btn-primary btn-sm"><i class="bi bi-search"></i> Filter</button>
                    <a href="{{ route('projects.index') }}" class="btn-secondary btn-sm">Reset</a>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="table-base w-full">
                    <thead class="bg-slate-50">
                        <tr>
                            <th>Reference</th><th>Project</th><th>Customer</th>
                            <th>Developer</th><th class="text-right">Contract</th>
                            <th class="text-right">Paid</th><th>Status</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($projects as $p)
                        <tr>
                            <td><a href="{{ route('projects.show', $p) }}" class="font-medium text-brand-600 hover:underline">{{ $p->project_reference }}</a></td>
                            <td class="font-medium">{{ $p->project_name }}</td>
                            <td class="text-slate-600">{{ $p->customer?->name ?? '—' }}</td>
                            <td class="text-slate-600">{{ $p->developer?->name ?? '—' }}</td>
                            <td class="text-right">TZS {{ number_format($p->contract_amount, 0) }}</td>
                            <td class="text-right text-emerald-600">TZS {{ number_format($p->amount_paid, 0) }}</td>
                            <td>
                                <span class="{{ match($p->status) {
                                    'pending' => 'badge-muted',
                                    'planning','in_progress' => 'badge-info',
                                    'awaiting_customer_feedback' => 'badge-warn',
                                    'testing' => 'badge-info',
                                    'completed','delivered' => 'badge-success',
                                    'cancelled' => 'badge-danger',
                                    default => 'badge-muted',
                                } }}">{{ ucfirst(str_replace('_',' ', $p->status)) }}</span>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <a href="{{ route('projects.show', $p) }}" class="btn-secondary btn-sm"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('projects.edit', $p) }}" class="btn-secondary btn-sm"><i class="bi bi-pencil"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="py-10 text-center text-slate-400">No projects yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $projects->links() }}</div>
        </div>
    </div>
@endsection