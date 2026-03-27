<?php

namespace App\Http\Middleware;
use Illuminate\Support\Facades\Auth;


use Closure;
use Illuminate\Http\Request;

class SuperAdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check() || Auth::user()->is_super_admin != 1) {
    abort(403, 'Anda tidak memiliki akses ke halaman ini.');
}


        return $next($request);
    }
}
