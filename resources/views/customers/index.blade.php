@extends('layouts.app')
@section('title', 'Customers')
@section('subtitle', 'Manage your customers and contacts')

@section('actions')
    <a href="{{ route('exports.customers') }}" class="btn-secondary btn-sm">
        <i class="bi bi-download"></i> Export CSV
    </a>
    <a href="{{ route('customers.create') }}" class="btn-primary btn-sm">
        <i class="bi bi-plus-lg"></i> New Customer
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">

            <form method="GET" class="mb-4 grid grid-cols-1 gap-2 md:grid-cols-6">
                <input type="text" name="q" value="{{ request('q') }}" class="form-input md:col-span-3"
                       placeholder="Search name, reference, email, phone…">
                <select name="status" class="form-select md:col-span-2">
                    <option value="">All Status</option>
                    <option value="active"   @selected(request('status')==='active')>Active</option>
                    <option value="inactive" @selected(request('status')==='inactive')>Inactive</option>
                </select>
                <div class="flex gap-2">
                    <button class="btn-primary btn-sm"><i class="bi bi-search"></i> Search</button>
                    <a href="{{ route('customers.index') }}" class="btn-secondary btn-sm">Reset</a>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="table-base w-full">
                    <thead class="bg-slate-50">
                        <tr>
                            <th>Ref</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($customers as $c)
                        <tr>
                            <td><code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs">{{ $c->reference }}</code></td>
                            <td>
                                <a href="{{ route('customers.show', $c) }}" class="font-semibold text-slate-800 hover:text-brand-600">
                                    {{ $c->name }}
                                </a>
                                @if($c->contact_person)
                                    <div class="text-xs text-slate-400">{{ $c->contact_person }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="badge-muted capitalize">{{ $c->type }}</span>
                            </td>
                            <td class="text-slate-600">{{ $c->email ?? '—' }}</td>
                            <td class="text-slate-600">{{ $c->phone_primary ?? '—' }}</td>
                            <td>
                                <span class="{{ $c->status === 'active' ? 'badge-success' : 'badge-muted' }}">
                                    {{ ucfirst($c->status) }}
                                </span>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <a href="{{ route('customers.show', $c) }}" class="btn-secondary btn-sm" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('customers.edit', $c) }}" class="btn-secondary btn-sm" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-slate-400">No customers found.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $customers->links() }}</div>
        </div>
    </div>
@endsection