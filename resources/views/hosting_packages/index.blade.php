@extends('layouts.app')
@section('title', 'Hosting Packages')
@section('subtitle', 'Manage hosting plans & pricing')

@section('actions')
    <a href="{{ route('hosting-packages.create') }}" class="btn-primary btn-sm">
        <i class="bi bi-plus-lg"></i> New Package
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">

            {{-- Filters --}}
            <form method="GET" class="mb-4 grid grid-cols-1 gap-2 md:grid-cols-6">
                <input type="text" name="q" value="{{ request('q') }}" class="form-input md:col-span-3"
                       placeholder="Search name or code…">
                <select name="status" class="form-select md:col-span-2">
                    <option value="">All Status</option>
                    <option value="active"   @selected(request('status')==='active')>Active</option>
                    <option value="inactive" @selected(request('status')==='inactive')>Inactive</option>
                </select>
                <div class="flex gap-2">
                    <button class="btn-primary btn-sm"><i class="bi bi-search"></i> Search</button>
                    <a href="{{ route('hosting-packages.index') }}" class="btn-secondary btn-sm">Reset</a>
                </div>
            </form>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="table-base w-full">
                    <thead class="bg-slate-50">
                        <tr>
                            <th>Code</th>
                            <th>Name</th>
                            <th class="text-right">Price</th>
                            <th>Cycle</th>
                            <th>Disk / BW</th>
                            <th class="text-center">Websites</th>
                            <th class="text-center">Subscribers</th>
                            <th>Status</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($packages as $p)
                        <tr>
                            <td><code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs">{{ $p->code }}</code></td>
                            <td>
                                <a href="{{ route('hosting-packages.show', $p) }}"
                                   class="font-semibold text-slate-800 hover:text-brand-600">
                                    {{ $p->name }}
                                </a>
                            </td>
                            <td class="text-right whitespace-nowrap">TZS {{ number_format($p->price, 0) }}</td>
                            <td class="capitalize text-slate-600">{{ $p->billing_cycle }}</td>
                            <td class="text-slate-600">{{ $p->disk_space ?? '—' }} / {{ $p->bandwidth ?? '—' }}</td>
                            <td class="text-center">{{ $p->websites }}</td>
                            <td class="text-center">
                                <span class="badge-info">{{ $p->subscriptions_count }}</span>
                            </td>
                            <td>
                                <span class="{{ $p->status === 'active' ? 'badge-success' : 'badge-muted' }}">
                                    {{ ucfirst($p->status) }}
                                </span>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <a href="{{ route('hosting-packages.show', $p) }}" class="btn-secondary btn-sm" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('hosting-packages.edit', $p) }}" class="btn-secondary btn-sm" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-10 text-center text-slate-400">
                                No hosting packages yet.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $packages->links() }}</div>
        </div>
    </div>
@endsection