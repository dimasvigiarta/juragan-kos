<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request; // Wajib ada

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/dashboard';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    // --- TAMBAHAN LOGIKA KUNCI PINTU ---
    protected function credentials(Request $request)
    {
        $credentials = $request->only($this->username(), 'password');
        $credentials['is_active'] = 1; // WAJIB aktif
        return $credentials;
    }

    protected function sendFailedLoginResponse(Request $request)
    {
        throw \Illuminate\Validation\ValidationException::withMessages([
            $this->username() => [trans('auth.failed') . ' Atau akun belum diverifikasi Admin.'],
        ]);
    }

    // ---- TAMBAHAN PENTING: REDIRECT BERDASARKAN ROLE ----
    protected function authenticated(Request $request, $user)
    {
        // Jika Super Admin → masuk ke halaman verifikasi
        if ($user->is_super_admin) {
            return redirect()->route('admin.verification.index');
        }

        // Jika user biasa → dashboard
        return redirect()->route('dashboard');
    }
}
