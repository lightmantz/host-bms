@csrf
<div class="grid grid-cols-1 gap-4 md:grid-cols-12">

    <div class="md:col-span-6">
        <label class="form-label">Name <span class="text-red-500">*</span></label>
        <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}"
               class="form-input @error('name') ring-2 ring-red-300 @enderror" required>
        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-6">
        <label class="form-label">Email <span class="text-red-500">*</span></label>
        <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}"
               class="form-input @error('email') ring-2 ring-red-300 @enderror" required>
        @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-6">
        <label class="form-label">Role <span class="text-red-500">*</span></label>
        <select name="role" class="form-select" required>
            <option value="">— Select —</option>
            @foreach($roles as $r)
                <option value="{{ $r }}" @selected(old('role', $user->getRoleNames()->first() ?? '')===$r)>{{ $r }}</option>
            @endforeach
        </select>
    </div>

    <div class="md:col-span-6">
        <label class="form-label">Status</label>
        <div class="flex items-center gap-2 pt-2">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" id="is_active"
                   @checked(old('is_active', $user->is_active ?? true))
                   class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
            <label for="is_active" class="text-sm text-slate-700">Active (can log in)</label>
        </div>
    </div>

    <div class="md:col-span-6">
        <label class="form-label">
            Password @if(! isset($user) || ! $user->exists) <span class="text-red-500">*</span> @else <span class="text-slate-400">(leave blank to keep)</span> @endif
        </label>
        <input type="password" name="password" class="form-input" @if(! isset($user) || ! $user->exists) required @endif>
        @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-6">
        <label class="form-label">Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-input"
               @if(! isset($user) || ! $user->exists) required @endif>
    </div>

</div>

<div class="mt-6 flex gap-2">
    <button class="btn-primary"><i class="bi bi-check-lg"></i> Save User</button>
    <a href="{{ route('users.index') }}" class="btn-secondary">Cancel</a>
</div>