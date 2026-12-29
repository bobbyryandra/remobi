<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->status === 'nonaktif') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withErrors([
                    'email' => 'Akun Anda dinonaktifkan. Hubungi administrator.',
                ])->onlyInput('email');
            }

            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }


    /**
     * Autologin demo — hanya aktif jika config('demo.autologin') true.
     * Matikan (DEMO_AUTOLOGIN=false) saat go-live produksi.
     */
    public function demoLogin(Request $request)
    {
        if (!config('demo.autologin')) {
            return redirect()->route('login');
        }

        $user = \App\Models\User::where('email', 'admin@remobi.id')->first();

        if (!$user || $user->status === 'nonaktif') {
            return redirect()->route('login')->withErrors([
                'email' => 'Akun demo tidak tersedia.',
            ]);
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->intended('/');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}