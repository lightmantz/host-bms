@extends('layouts.app')
@section('title', 'Users')
@section('subtitle', 'System users & role assignments')

@section('actions')
    <a href="{{ route('exports.users') }}" class="btn-secondary btn-sm">
        <i class="bi bi-download"></i> Export CSV
    </a>
    <a href="{{ route('users.create') }}" class="btn-primary btn-sm">
        <i class="bi bi-plus-lg"></i> New User
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">

            {{-- Filters --}}
            <form method="GET" class="mb-4 grid grid-cols-1 gap-2 md:grid-cols-6">
                <input type="text" name="q" value="{{ request('q') }}" class="form-input md:col-span-2"
                       placeholder="Search name or email…">
                <select name="role" class="form-select">
                    <option value="">All Roles</option>
                    @foreach($roles as $r)
                        <option value="{{ $r }}" @selected(request('role')===$r)>{{ $r }}</option>
                    @endforeach
                </select>
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="active"   @selected(request('status')==='active')>Active</option>
                    <option value="inactive" @selected(request('status')==='inactive')>Inactive</option>
                </select>
                <div class="md:col-span-2 flex gap-2">
                    <button class="btn-primary btn-sm"><i class="bi bi-search"></i> Filter</button>
                    <a href="{{ route('users.index') }}" class="btn-secondary btn-sm">Reset</a>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="table-base w-full">
                    <thead class="bg-slate-50">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Roles</th>
                            <th>Status</th>
                            <th>Last Login</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($users as $u)
                        <tr>
                            <td class="text-slate-500">{{ $u->id }}</td>
                            <td>
                                <a href="{{ route('users.show', $u) }}" class="font-semibold text-slate-800 hover:text-brand-600">
                                    {{ $u->name }}
                                </a>
                            </td>
                            <td class="text-slate-600">{{ $u->email }}</td>
                            <td>
                                @forelse($u->getRoleNames() as $r)
                                    <span class="badge-info">{{ $r }}</span>
                                @empty
                                    <span class="text-xs text-slate-400">—</span>
                                @endforelse
                            </td>
                            <td>
                                <span class="{{ $u->is_active ? 'badge-success' : 'badge-muted' }}">
                                    {{ $u->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="text-slate-600">{{ $u->last_login_at?->format('d/m/Y H:i') ?? '—' }}</td>
                            <td class="text-right whitespace-nowrap">
                                <a href="{{ route('users.show', $u) }}" class="btn-secondary btn-sm" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('users.edit', $u) }}" class="btn-secondary btn-sm" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('users.destroy', $u) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Delete this user?')">
                                    @csrf @method('DELETE')
                                    <button class="btn-danger btn-sm" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-10 text-center text-slate-400">No users found.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $users->links() }}</div>
        </div>
    </div>
@endsection