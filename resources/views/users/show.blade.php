@extends('layouts.app')
@section('title', $user->name)
@section('subtitle', "User #{$user->id} · {$user->email}")

@section('actions')
    <a href="{{ route('users.edit', $user) }}" class="btn-secondary btn-sm">
        <i class="bi bi-pencil"></i> Edit
    </a>
    @if($user->id !== auth()->id())
        <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline"
              onsubmit="return confirm('Delete this user?')">
            @csrf @method('DELETE')
            <button class="btn-danger btn-sm"><i class="bi bi-trash"></i> Delete</button>
        </form>
    @endif
@endsection

@section('content')
<div class="mx-auto max-w-3xl">
    <div class="card">
        <div class="card-header flex items-center justify-between">
            <span>Profile</span>
            <span class="{{ $user->is_active ? 'badge-success' : 'badge-muted' }}">
                {{ $user->is_active ? 'Active' : 'Inactive' }}
            </span>
        </div>
        <div class="card-body space-y-3 text-sm">

            <div class="flex justify-between">
                <span class="text-slate-500">Name</span>
                <span class="font-semibold">{{ $user->name }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Email</span>
                <span>{{ $user->email }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Roles</span>
                <span>
                    @forelse($user->getRoleNames() as $r)
                        <span class="badge-info">{{ $r }}</span>
                    @empty
                        <span class="text-xs text-slate-400">—</span>
                    @endforelse
                </span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Status</span>
                <span class="{{ $user->is_active ? 'text-emerald-600 font-medium' : 'text-slate-500' }}">
                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Last login</span>
                <span>{{ $user->last_login_at?->format('d/m/Y H:i') ?? '—' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Created</span>
                <span>{{ $user->created_at->format('d/m/Y H:i') }}</span>
            </div>

            <hr class="my-3">

            <p class="text-xs text-slate-500">Permissions come from the assigned role. To change permissions, either change the user's role or update role permissions via the Roles management.</p>
        </div>
    </div>
</div>
@endsection