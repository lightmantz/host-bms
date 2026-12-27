<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('roles');

        if ($q = $request->string('q')->toString()) {
            $query->where(fn($qr) => $qr
                ->where('name', 'like', "%{$q}%")
                ->orWhere('email', 'like', "%{$q}%"));
        }
        if ($role = $request->string('role')->toString()) {
            $query->role($role);
        }
        if ($status = $request->string('status')->toString()) {
            $query->where('is_active', $status === 'active');
        }

        $users = $query->orderBy('name')->paginate(20)->withQueryString();
        $roles = Role::orderBy('name')->pluck('name');

        return view('users.index', compact('users', 'roles'));
    }

    public function create()
    {
        return view('users.create', [
            'user'  => new User(['is_active' => true]),
            'roles' => Role::orderBy('name')->pluck('name'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role'     => ['required', 'exists:roles,name'],
            'is_active'=> ['nullable', 'boolean'],
        ]);

        $user = User::create([
            'name'      => $data['name'],
            'email'     => $data['email'],
            'password'  => Hash::make($data['password']),
            'is_active' => $request->boolean('is_active', true),
        ]);

        $user->syncRoles([$data['role']]);

        return redirect()->route('users.index')
            ->with('success', "User '{$user->name}' created with role {$data['role']}.");
    }

    /**
     * Show a single user's details.
     */
    public function show(User $user)
    {
        $user->load('roles');

        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $user->load('roles');

        return view('users.edit', [
            'user'  => $user,
            'roles' => Role::orderBy('name')->pluck('name'),
        ]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role'      => ['required', 'exists:roles,name'],
            'is_active' => ['nullable', 'boolean'],
            'password'  => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        // Block removing the last Super Admin
        if ($user->hasRole('Super Admin') && $data['role'] !== 'Super Admin') {
            $otherSuperAdmins = User::role('Super Admin')->where('id', '!=', $user->id)->count();
            if ($otherSuperAdmins === 0) {
                return back()->withInput()->with('error', 'Cannot demote the last Super Admin.');
            }
        }

        // Block self-deactivation
        if ($user->id === auth()->id() && ! $request->boolean('is_active')) {
            return back()->withInput()->with('error', 'You cannot deactivate your own account.');
        }

        $user->update([
            'name'      => $data['name'],
            'email'     => $data['email'],
            'is_active' => $request->boolean('is_active'),
        ]);

        if (! empty($data['password'])) {
            $user->update(['password' => Hash::make($data['password'])]);
        }

        $user->syncRoles([$data['role']]);

        return redirect()->route('users.index')->with('success', 'User updated.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }
        if ($user->hasRole('Super Admin') && User::role('Super Admin')->count() <= 1) {
            return back()->with('error', 'Cannot delete the last Super Admin.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted.');
    }
}