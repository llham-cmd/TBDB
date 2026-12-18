<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!session('user_id') || strtolower((string) session('user_role')) !== 'admin') {
            return redirect('/login')->with('error', 'Akses ditolak. Halaman ini khusus Admin.');
        }

        return $next($request);
    }
}