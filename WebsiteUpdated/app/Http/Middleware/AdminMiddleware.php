<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login')->with('warning', 'Please sign in to access the administrator panel.');
        }

        $user = Auth::user();
        if ($user->role !== 'admin' && (method_exists($user, 'isAdmin') && !$user->isAdmin())) {
            Auth::logout();
            return redirect()->route('admin.login')->with('error', 'Unauthorized access. Administrator privileges required.');
        }

        return $next($request);
    }
}

