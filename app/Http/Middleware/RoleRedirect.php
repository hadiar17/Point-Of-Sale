<?php
// app/Http/Middleware/RoleRedirect.php

namespace App\Http\Middleware;

use Illuminate\Support\Facades\Auth;
use Closure;
use Illuminate\Http\Request;

class RoleRedirect
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();

            // Dapur hanya bisa akses halaman kitchen
            if ($user->hasRole('dapur') && !$request->routeIs('kitchen.*')) {
                return redirect()->route('kitchen.index');
            }
        }

        return $next($request);
    }
}