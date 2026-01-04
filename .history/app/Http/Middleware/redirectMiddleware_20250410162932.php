<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectMiddleware
{
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        if (Auth::check()) {
            // Ambil role user
            $role = Auth::user()->role;

            if ($role === 'admin') {
                return redirect('/admin');
            } elseif ($role === 'user') {
                return redirect('/user');
            }

            // Default jika role tidak dikenali
            return redirect('/');
        }

        return $next($request);
    }
}
