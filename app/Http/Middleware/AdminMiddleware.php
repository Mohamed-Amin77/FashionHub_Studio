<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    /**
     * Ensure the authenticated user is an admin.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        // Not logged in → send to login
        if (!$user) {
            return redirect()->route('login');
        }

        // Prefer a central method if your model has it
        if (method_exists($user, 'isAdmin') && $user->isAdmin()) {
            return $next($request);
        }

        // Fallback checks (support multiple legacy columns)
        $isAdmin =
            (bool)($user->is_admin ?? false) ||
            (($user->user_type ?? null) === 'admin') ||
            (($user->role ?? null) === 'admin');

        if ($isAdmin) {
            return $next($request);
        }

        abort(403, 'Je hebt geen toegang tot dit gedeelte.');
    }
}
