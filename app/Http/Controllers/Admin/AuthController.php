<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Captcha;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/** Dashboard sign-in. Look, attempts and lockout are set in Settings → Login page. */
class AuthController extends Controller
{
    public function showLogin()
    {
        $captcha = setting('login_captcha', false) ? Captcha::make() : null;

        return view('admin.auth.login', compact('captcha'));
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string|max:191',
            'password' => 'required|string|max:191',
        ], [], ['login' => __('admin.auth.login_field'), 'password' => __('admin.auth.password')]);

        $key = 'admin-login:'.Str::lower($request->input('login')).'|'.$request->ip();
        $max = max(1, (int) setting('login_max_attempts', 5));
        $lockMinutes = max(1, (int) setting('login_lockout_minutes', 15));

        if (RateLimiter::tooManyAttempts($key, $max)) {
            $minutes = (int) ceil(RateLimiter::availableIn($key) / 60);
            throw ValidationException::withMessages(['login' => __('admin.auth.locked', ['minutes' => $minutes])]);
        }

        if (setting('login_captcha', false) && ! Captcha::check($request->input('captcha'), $request->input('captcha_token'))) {
            RateLimiter::hit($key, $lockMinutes * 60);
            throw ValidationException::withMessages(['captcha' => __('site.captcha_wrong')]);
        }

        $field = filter_var($request->input('login'), FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $remember = setting('login_remember', true) && $request->boolean('remember');

        if (! Auth::attempt([$field => $request->input('login'), 'password' => $request->input('password')], $remember)) {
            RateLimiter::hit($key, $lockMinutes * 60);
            $left = $max - RateLimiter::attempts($key);
            throw ValidationException::withMessages([
                'login' => __('admin.auth.failed').($left > 0 && $left <= 3 ? ' '.__('admin.auth.attempts_left', ['count' => $left]) : ''),
            ]);
        }

        /** @var User $user */
        $user = Auth::user();
        if (! $user->is_active) {
            Auth::logout();
            throw ValidationException::withMessages(['login' => __('admin.auth.inactive')]);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();
        $user->forceFill(['last_login_at' => now()])->saveQuietly();

        return redirect()->intended(route('admin.dashboard'))->with('success', __('admin.auth.welcome', ['name' => $user->name]));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', __('admin.auth.logged_out'));
    }
}
