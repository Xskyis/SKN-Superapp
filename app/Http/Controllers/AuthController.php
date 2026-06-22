<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password tidak sesuai.',
            ]);
        }

        if (! Auth::user()->is_active) {
            Auth::logout();

            throw ValidationException::withMessages([
                'email' => 'Akun tidak aktif.',
            ]);
        }

        $request->session()->regenerate();

        if ($request->expectsJson()) {
            return response()->json(['user' => $this->userPayload($request->user())]);
        }

        return redirect()->intended($this->redirectPath($request->user()));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $request->expectsJson()
            ? response()->json(['message' => 'Logout berhasil.'])
            : redirect()->route('login');
    }

    public function me(Request $request)
    {
        return response()->json(['user' => $this->userPayload($request->user()->load('employee'))]);
    }

    private function redirectPath($user): string
    {
        return match (true) {
            $user->hasRole('hrd') => '/hrd/dashboard',
            $user->hasRole('keuangan') => '/finance/dashboard',
            default => '/pegawai/attendance',
        };
    }

    private function userPayload($user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'roles' => $user->getRoleNames()->values(),
            'employee' => $user->employee,
        ];
    }
}
