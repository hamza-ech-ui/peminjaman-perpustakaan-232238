<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CekRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // 2. Cek apakah role user ada di dalam daftar role yang diperbolehkan
        if (!in_array(session('role'), $roles)) {
            return redirect('/login')->with('error', 'Anda tidak memiliki akses ke halaman tersebut!');
        }

        return $next($request);
    }
}