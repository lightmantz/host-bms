<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class PortalAuthController extends Controller
{
    public function showLogin()
    {
        return view('portal.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $customer = Customer::where('email', $data['email'])
            ->where('status', 'active')
            ->first();

        if (! $customer) {
            throw ValidationException::withMessages([
                'email' => 'No active account found for that email.',
            ]);
        }

        if (! $customer->portal_enabled || ! $customer->portal_password) {
            throw ValidationException::withMessages([
                'email' => 'Portal access is not enabled for this account. Contact support.',
            ]);
        }

        if (! Hash::check($data['password'], $customer->portal_password)) {
            throw ValidationException::withMessages([
                'email' => 'The password you entered is incorrect.',
            ]);
        }

        Auth::guard('portal')->login($customer, $request->boolean('remember'));
        $request->session()->regenerate();

        $customer->forceFill(['portal_last_login_at' => now()])->save();

        return redirect()->intended(route('portal.dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::guard('portal')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('portal.login');
    }
}