<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        // Check if user is authenticated and is admin
        if ($user && $user->is_admin) {
            return $next($request);
        }

        // Redirect regular users to their personal task list (API: return JSON response)
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Access denied. Admins only.',
                'redirect' => route('tasks.index')
            ], 403);
        }

        // For web, redirect to tasks list
        return redirect()->route('tasks.index');
    }
}