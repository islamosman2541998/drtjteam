<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** Dashboard gate: signed-in, active account, and the admin role where a route asks for it. */
class AdminAccess
{
    public function handle(Request $request, Closure $next, ?string $role = null): Response
    {
        $user = $request->user();
        if (! $user) {
            return redirect()->guest(route('admin.login'));
        }
        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')->with('error', __('admin.auth.inactive'));
        }
        if ($role === 'admin' && ! $user->isAdmin()) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => __('admin.no_permission')], 403);
            }

            return redirect()->route('admin.dashboard')->with('error', __('admin.no_permission'));
        }

        return $next($request);
    }
}
