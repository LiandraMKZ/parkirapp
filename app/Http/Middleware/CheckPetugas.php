<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckPetugas
{
    public function handle(Request $request, Closure $next)
    {
        if (!session('login') || session('role') !== 'petugas') {
            return redirect('/login')->with('error', 'Akses ditolak. Silakan login sebagai petugas.');
        }

        return $next($request);
    }
}
