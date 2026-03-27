<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth; // <-- Wajib ditambahkan untuk mengecek login

class CheckUserRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Pastikan dia sudah login
        if (!Auth::check()) {
            return redirect('login');
        }

        // 2. Jika dia BUKAN Super Admin (is_super_admin == 0), izinkan lewat ke Dashboard Kost
        if (Auth::user()->is_super_admin == 0) {
            return $next($request);
        }

        // 3. JIKA DIA SUPER ADMIN yang nyasar ke sini, tendang balik ke halaman Verifikasi!
        return redirect()->route('admin.verification.index');
    }
}