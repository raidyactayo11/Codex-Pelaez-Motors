<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function login(): View
    {
        return view('auth.login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required'],
        ]);

        $field = filter_var($data['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $credentials = [$field => $data['login'], 'password' => $data['password'], 'activo' => true];

        if (Auth::attempt([...$credentials, 'activo' => true], $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended($this->dashboardFor(Auth::user()->role));
        }

        return back()->withErrors(['login' => 'Las credenciales no son validas o el usuario esta inactivo.'])->onlyInput('login');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function dashboardFor(string $role): string
    {
        return match ($role) {
            'tecnico' => route('tecnico.dashboard'),
            'cliente' => route('cliente.dashboard'),
            default => route('dashboard'),
        };
    }
}
