<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Cache\RateLimiter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $limiter = app(RateLimiter::class);
        $ip = (string) $request->ip();
        $key = 'web-login:' . mb_strtolower($credentials['email']) . '|' . $ip;
        $ipKey = 'web-login-ip:' . $ip;

        if ($limiter->tooManyAttempts($key, 5) || $limiter->tooManyAttempts($ipKey, 20)) {
            $seconds = max($limiter->availableIn($key), $limiter->availableIn($ipKey));
            throw ValidationException::withMessages([
                'email' => ["Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik."],
            ]);
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $limiter->clear($key);
            $request->session()->regenerate();

            return redirect()->intended('/admin');
        }

        $limiter->hit($key, 60);
        $limiter->hit($ipKey, 60);

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
