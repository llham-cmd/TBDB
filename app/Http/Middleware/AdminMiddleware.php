<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check() || Auth::user()->Role !== 'admin') {
            return redirect('/login')->with('error', 'Akses ditolak. Halaman ini khusus Admin.');
        }

        return $next($request);
    }
}