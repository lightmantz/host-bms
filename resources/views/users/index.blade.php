@extends('layouts.app')
@section('title', 'Users')
@section('subtitle', 'System users & roles')

@section('actions')
    <a href="{{ route('exports.users') }}" class="btn-secondary btn-sm">
        <i class="bi bi-download"></i> Export CSV
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body p-0">
            <table class="table-base w-full">
                <thead class="bg-slate-50">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Roles</th>
                        <th>Status</th>
                        <th>Last Login</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($users as $u)
                    <tr>
                        <td class="font-medium">{{ $u->name }}</td>
                        <td class="text-slate-600">{{ $u->email }}</td>
                        <td>
                            @foreach($u->getRoleNames() as $r)
                                <span class="badge-info">{{ $r }}</span>
                            @endforeach
                        </td>
                        <td>
                            <span class="{{ $u->is_active ? 'badge-success' : 'badge-muted' }}">
                                {{ $u->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>{{ $u->last_login_at?->format('d/m/Y H:i') ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-10 text-center text-slate-400">No users.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $users->links() }}</div>
@endsection