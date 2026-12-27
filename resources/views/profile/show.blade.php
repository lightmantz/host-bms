@extends('layouts.app')
@section('title', 'My Profile')
@section('subtitle', 'Your account details')

@section('content')
<div class="mx-auto max-w-3xl space-y-4">

    <div class="card">
        <div class="card-header flex items-center justify-between">
            <span>Account</span>
            <span class="{{ auth()->user()->is_active ? 'badge-success' : 'badge-muted' }}">
                {{ auth()->user()->is_active ? 'Active' : 'Inactive' }}
            </span>
        </div>
        <div class="card-body space-y-3 text-sm">
            <div class="flex justify-between">
                <span class="text-slate-500">Name</span>
                <span class="font-semibold text-slate-800">{{ $user->name }}</span>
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
                <span class="text-slate-500">Last login</span>
                <span>{{ $user->last_login_at?->format('d/m/Y H:i') ?? '—' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Member since</span>
                <span>{{ $user->created_at->format('d/m/Y') }}</span>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Change Password</div>
        <div class="card-body">
            <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="form-label">Current Password</label>
                    <input type="password" name="current_password" class="form-input" required>
                </div>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="form-label">New Password</label>
                        <input type="password" name="password" class="form-input" required minlength="8">
                    </div>
                    <div>
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="password_confirmation" class="form-input" required minlength="8">
                    </div>
                </div>
                <button class="btn-primary"><i class="bi bi-check-lg"></i> Update Password</button>
            </form>
        </div>
    </div>

</div>
@endsection