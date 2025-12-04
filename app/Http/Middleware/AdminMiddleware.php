<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // kalau belum login
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Silakan login dulu.');
        }

        // kalau bukan admin
        if (Auth::user()->role !== 'admin') {
            return redirect('/')
                ->with('error', 'Kamu tidak punya akses ke halaman admin.');
        }

        return $next($request);
    }
}
