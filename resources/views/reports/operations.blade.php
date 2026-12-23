@extends('layouts.app')
@section('title', 'Operations Report')
@section('subtitle', "Repair jobs, projects & workload · {$from} to {$to}")

@section('content')
    @include('reports._filter')

    <div class="mb-5 grid grid-cols-2 gap-4 md:grid-cols-4">
        <div class="card p-4"><p class="text-xs text-slate-500">Repair Jobs</p>
            <p class="text-2xl font-bold text-slate-800">{{ $jobsTotal }}</p></div>
        <div class="card p-4"><p class="text-xs text-slate-500">Repair Value</p>
            <p class="text-2xl font-bold text-slate-800">TZS {{ number_format($jobsValue, 0) }}</p></div>
        <div class="card p-4"><p class="text-xs text-slate-500">Active Projects</p>
            <p class="text-2xl font-bold text-brand-600">{{ $projectsActive }}</p></div>
        <div class="card p-4"><p class="text-xs text-slate-500">Technician Workload</p>
            <p class="text-2xl font-bold text-slate-800">{{ $techWorkload->count() }}</p></div>
    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
        <div class="card">
            <div class="card-header">Jobs by Status</div>
            <div class="card-body p-0">
                <table class="table-base w-full">
                    <thead class="bg-slate-50"><tr><th>Status</th><th class="text-right">Count</th></tr></thead>
                    <tbody>
                    @forelse($jobsByStatus as $s)
                        <tr><td class="capitalize">{{ str_replace('_',' ', $s->status) }}</td>
                            <td class="text-right">{{ $s->cnt }}</td></tr>
                    @empty
                        <tr><td colspan="2" class="py-6 text-center text-slate-400">No data.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Projects by Status</div>
            <div class="card-body p-0">
                <table class="table-base w-full">
                    <thead class="bg-slate-50"><tr><th>Status</th><th class="text-right">Count</th></tr></thead>
                    <tbody>
                    @forelse($projectsByStatus as $s)
                        <tr><td class="capitalize">{{ str_replace('_',' ', $s->status) }}</td>
                            <td class="text-right">{{ $s->cnt }}</td></tr>
                    @empty
                        <tr><td colspan="2" class="py-6 text-center text-slate-400">No data.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card lg:col-span-2">
            <div class="card-header">Technician Workload</div>
            <div class="card-body p-0">
                <table class="table-base w-full">
                    <thead class="bg-slate-50"><tr><th>Technician</th><th class="text-right">Jobs</th><th class="text-right">Revenue</th></tr></thead>
                    <tbody>
                    @forelse($techWorkload as $w)
                        <tr>
                            <td>{{ $w->technician?->name ?? 'Unassigned' }}</td>
                            <td class="text-right">{{ $w->cnt }}</td>
                            <td class="text-right">TZS {{ number_format($w->revenue, 0) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-6 text-center text-slate-400">No data.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection