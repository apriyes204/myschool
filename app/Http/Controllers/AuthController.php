<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'identity' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // login dengan email atau NIS/NIP
        $field = filter_var($data['identity'], FILTER_VALIDATE_EMAIL) ? 'email' : 'number_identity';

        $ok = Auth::attempt([
            $field => $data['identity'],
            'password' => $data['password'],
            'is_active' => true,
        ], $request->boolean('remember'));

        if (! $ok) {
            return back()
                ->withErrors(['identity' => 'NIS/NIP, email, atau password salah, atau akun tidak aktif.'])
                ->onlyInput('identity');
        }

        $request->session()->regenerate();

        return redirect()->intended(
            Auth::user()->hasAnyRole(['student', 'teacher']) ? route('app.home') : '/admin'
        );
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
