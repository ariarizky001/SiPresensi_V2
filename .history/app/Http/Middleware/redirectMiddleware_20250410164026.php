<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            // Sudah login, langsung ke dashboard
            return redirect('/admin');
        }

        return $next($request); // Belum login, boleh lanjut
    }
}
