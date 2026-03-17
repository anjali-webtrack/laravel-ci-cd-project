<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckAdminAccess
{
    public function handle(Request $request, Closure $next)
    {
        // Not logged in
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Not admin
        if (auth()->user()->role !== 'admin') {
            return redirect()->back()
                ->with('error', 'Access denied. Admins only.');
        }

        return $next($request);
    }
}