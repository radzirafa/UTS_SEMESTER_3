<?php

namespace App\Http\Controllers;

use App\Models\Biodata;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('biodata.index');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Email atau NIM wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $login = $credentials['login'];
        $remember = $request->boolean('remember');

        if (filter_var($login, FILTER_VALIDATE_EMAIL)) {
            $attempt = [
                'email' => $login,
                'password' => $credentials['password'],
            ];
        } else {
            $biodata = Biodata::with('user')->where('nim', $login)->first();

            if (! $biodata || ! $biodata->user) {
                throw ValidationException::withMessages([
                    'login' => 'Email/NIM atau password yang Anda masukkan salah.',
                ]);
            }

            $attempt = [
                'email' => $biodata->user->email,
                'password' => $credentials['password'],
            ];
        }

        if (! Auth::attempt($attempt, $remember)) {
            throw ValidationException::withMessages([
                'login' => 'Email/NIM atau password yang Anda masukkan salah.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('biodata.index'))
            ->with('success', 'Selamat datang, '.Auth::user()->name.'!');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
    }
}
