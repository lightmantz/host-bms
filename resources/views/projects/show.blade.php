@extends('layouts.app')
@section('title', $project->project_name)
@section('subtitle', "{$project->project_reference} · {$project->customer->name}")

@section('actions')
    <a href="{{ route('projects.edit', $project) }}" class="btn-secondary btn-sm"><i class="bi bi-pencil"></i> Edit</a>
    <form action="{{ route('projects.invoice', $project) }}" method="POST" class="inline">
        @csrf <button class="btn-primary btn-sm"><i class="bi bi-receipt"></i> Generate Invoice</button>
    </form>
    <form action="{{ route('projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Delete?')">
        @csrf @method('DELETE')
        <button class="btn-danger btn-sm"><i class="bi bi-trash"></i></button>
    </form>
@endsection

@section('content')
<div class="grid grid-cols-1 gap-4 lg:grid-cols-3">

    {{-- Details --}}
    <div class="card lg:col-span-1">
        <div class="card-header">Details</div>
        <div class="card-body space-y-2 text-sm">
            <div class="flex justify-between"><span class="text-slate-500">Reference</span>
                <span class="font-mono">{{ $project->project_reference }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Customer</span>
                <a href="{{ route('customers.show', $project->customer) }}" class="text-brand-600">{{ $project->customer->name }}</a></div>
            <div class="flex justify-between"><span class="text-slate-500">Developer</span><span>{{ $project->developer?->name ?? '—' }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Status</span>
                <span class="badge-info">{{ str_replace('_',' ', $project->status) }}</span></div>
            <hr class="my-2">
            <div class="flex justify-between"><span class="text-slate-500">Contract</span><span>TZS {{ number_format($project->contract_amount, 0) }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Paid</span><span class="text-emerald-600">TZS {{ number_format($project->amount_paid, 0) }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Balance</span>
                <span class="font-semibold text-red-600">TZS {{ number_format($project->outstanding_balance, 0) }}</span></div>
            <hr class="my-2">
            <p class="text-xs text-slate-500">Progress</p>
            <div class="h-2 w-full rounded-full bg-slate-200">
                <div class="h-2 rounded-full bg-brand-600" style="width: {{ $progress }}%"></div>
            </div>
            <p class="text-xs text-slate-500">{{ $progress }}% complete</p>
            @if($project->description)
                <hr class="my-2">
                <p class="text-slate-600">{{ $project->description }}</p>
            @endif
        </div>
    </div>

    {{-- Milestones + Tasks --}}
    <div class="lg:col-span-2 space-y-4">

        <div class="card">
            <div class="card-header">Milestones ({{ $project->milestones->count() }})</div>
            <div class="card-body">
                @foreach($project->milestones as $m)
                    <div class="mb-3 rounded-lg border border-slate-200 p-3">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="font-semibold text-slate-800">{{ $m->title }}</p>
                                <p class="text-xs text-slate-500">Due: {{ $m->due_date?->format('d/m/Y') ?? '—' }}</p>
                                <span class="{{ $m->status === 'completed' ? 'badge-success' : 'badge-warn' }} mt-1">
                                    {{ ucfirst($m->status) }}
                                </span>
                            </div>
                            <div class="flex gap-1">
                                @if($m->status !== 'completed')
                                    <form action="{{ route('projects.milestones.complete', [$project, $m]) }}" method="POST">
                                        @csrf <button class="btn-primary btn-sm"><i class="bi bi-check-lg"></i></button>
                                    </form>
                                @endif
                                <form action="{{ route('projects.milestones.destroy', [$project, $m]) }}" method="POST" onsubmit="return confirm('Remove?')">
                                    @csrf @method('DELETE')
                                    <button class="btn-danger btn-sm"><i class="bi bi-x-lg"></i></button>
                                </form>
                            </div>
                        </div>
                        @if($m->tasks->count())
                            <div class="mt-2 space-y-1">
                                @foreach($m->tasks as $t)
                                    <div class="flex items-center gap-2 text-sm">
                                        <form action="{{ route('projects.tasks.toggle', [$project, $t]) }}" method="POST" class="inline">
                                            @csrf
                                            <button class="{{ $t->status === 'completed' ? 'text-emerald-600' : 'text-slate-400' }}">
                                                <i class="bi {{ $t->status === 'completed' ? 'bi-check-circle-fill' : 'bi-circle' }}"></i>
                                            </button>
                                        </form>
                                        <span class="{{ $t->status === 'completed' ? 'text-slate-400 line-through' : 'text-slate-700' }}">{{ $t->title }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach

                <p class="mb-2 text-sm font-semibold text-slate-700">Add Milestone</p>
                <form method="POST" action="{{ route('projects.milestones.store', $project) }}" class="grid grid-cols-12 gap-2">
                    @csrf
                    <input type="text" name="title" class="form-input col-span-5" placeholder="Milestone title" required>
                    <input type="date" name="due_date" class="form-input col-span-3">
                    <input type="text" name="description" class="form-input col-span-2" placeholder="Description">
                    <button class="btn-primary btn-sm col-span-2"><i class="bi bi-plus-lg"></i> Add</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Tasks ({{ $project->tasks->count() }})</div>
            <div class="card-body">
                @foreach($project->tasks as $t)
                    <div class="mb-2 flex items-center gap-2 rounded border border-slate-200 p-2">
                        <form action="{{ route('projects.tasks.toggle', [$project, $t]) }}" method="POST" class="inline">
                            @csrf
                            <button class="{{ $t->status === 'completed' ? 'text-emerald-600' : 'text-slate-400' }}">
                                <i class="bi {{ $t->status === 'completed' ? 'bi-check-circle-fill' : 'bi-circle' }}"></i>
                            </button>
                        </form>
                        <span class="flex-1 {{ $t->status === 'completed' ? 'text-slate-400 line-through' : 'text-slate-700' }}">{{ $t->title }}</span>
                        <span class="text-xs text-slate-500">{{ $t->assignee?->name ?? '—' }}</span>
                        <form action="{{ route('projects.tasks.destroy', [$project, $t]) }}" method="POST">
                            @csrf @method('DELETE')
                            <button class="btn-danger btn-sm"><i class="bi bi-x-lg"></i></button>
                        </form>
                    </div>
                @endforeach

                <p class="mb-2 text-sm font-semibold text-slate-700">Add Task</p>
                <form method="POST" action="{{ route('projects.tasks.store', $project) }}" class="grid grid-cols-12 gap-2">
                    @csrf
                    <input type="text" name="title" class="form-input col-span-5" placeholder="Task title" required>
                    <select name="assigned_to" class="form-select col-span-3">
                        <option value="">Unassigned</option>
                        @foreach($developers as $d)
                            <option value="{{ $d->id }}">{{ $d->name }}</option>
                        @endforeach
                    </select>
                    <input type="date" name="due_date" class="form-input col-span-2">
                    <button class="btn-primary btn-sm col-span-2"><i class="bi bi-plus-lg"></i> Add</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection