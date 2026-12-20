<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $ok = Auth::attempt([...$credentials, 'is_active' => true], $request->boolean('remember'));

        if (! $ok) {
            throw ValidationException::withMessages(['username' => 'Invalid username or password.']);
        }

        if (! Auth::user()->location?->is_active) {
            Auth::logout();
            throw ValidationException::withMessages(['username' => 'Your location has been deactivated. Contact your administrator.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(Auth::user()->isAdministration() ? route('admin.products.index') : route('inventory.index'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
