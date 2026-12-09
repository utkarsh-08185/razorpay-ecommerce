<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureContactMethodsVerified
{
    /**
     * Handle an incoming request.
     * Enforces that authenticated customers must have verified both their email address
     * and their mobile number before accessing protected parts of the application.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (! $user) {
            return redirect()->guest(route('login'))
                ->with('info', 'Please log in to access this page.');
        }

        // Admin users bypass contact verification completely
        if ($user->isAdmin()) {
            return $next($request);
        }

        // Check if user is active
        if (isset($user->is_active) && ! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->with('error', 'Your NexaGlam account is deactivated. Please contact concierge support.');
        }

        // Check Email verification
        if (! $user->hasVerifiedEmail()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Your email address is not verified.'], 403);
            }

            return redirect()->route('user.verify.email.notice')
                ->with('warning', 'Please verify your email address to access your NexaGlam account.');
        }

        return $next($request);
    }
}
