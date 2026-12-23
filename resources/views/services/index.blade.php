@extends('layouts.app')
@section('title', 'Services')
@section('subtitle', 'Service catalog & pricing')

@section('actions')
    <a href="{{ route('services.create') }}" class="btn-primary btn-sm">
        <i class="bi bi-plus-lg"></i> New Service
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">

            <form method="GET" class="mb-4 grid grid-cols-1 gap-2 md:grid-cols-6">
                <input type="text" name="q" value="{{ request('q') }}" class="form-input md:col-span-2"
                       placeholder="Search name, code or category…">
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    @foreach($categories as $c)
                        <option value="{{ $c }}" @selected(request('category')===$c)>{{ $c }}</option>
                    @endforeach
                </select>
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="active"   @selected(request('status')==='active')>Active</option>
                    <option value="inactive" @selected(request('status')==='inactive')>Inactive</option>
                </select>
                <div class="md:col-span-2 flex gap-2">
                    <button class="btn-primary btn-sm"><i class="bi bi-search"></i> Search</button>
                    <a href="{{ route('services.index') }}" class="btn-secondary btn-sm">Reset</a>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="table-base w-full">
                    <thead class="bg-slate-50">
                        <tr>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th class="text-right">Standard Price</th>
                            <th class="text-right">Estimated Cost</th>
                            <th>Status</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($services as $s)
                        <tr>
                            <td><code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs">{{ $s->service_code }}</code></td>
                            <td>
                                <a href="{{ route('services.show', $s) }}" class="font-semibold text-slate-800 hover:text-brand-600">
                                    {{ $s->name }}
                                </a>
                            </td>
                            <td class="text-slate-600">{{ $s->category ?? '—' }}</td>
                            <td class="text-right">TZS {{ number_format($s->standard_price, 0) }}</td>
                            <td class="text-right text-slate-600">TZS {{ number_format($s->estimated_cost, 0) }}</td>
                            <td>
                                <span class="{{ $s->status === 'active' ? 'badge-success' : 'badge-muted' }}">
                                    {{ ucfirst($s->status) }}
                                </span>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <a href="{{ route('services.show', $s) }}" class="btn-secondary btn-sm"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('services.edit', $s) }}" class="btn-secondary btn-sm"><i class="bi bi-pencil"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-10 text-center text-slate-400">No services yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $services->links() }}</div>
        </div>
    </div>
@endsection