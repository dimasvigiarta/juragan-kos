<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request; // Tambahkan ini
use Illuminate\Auth\Events\Registered; // Tambahkan ini

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Diarahkan kemana setelah registrasi (akan kita override di register method).
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            
            // PENGATURAN STATUS UNTUK VERIFIKASI ADMIN:
            'is_active' => false,      // User baru otomatis NON-AKTIF
            'is_super_admin' => false, // User baru bukan Super Admin
        ]);
    }
    
    /**
     * Override method register bawaan Laravel.
     * Tujuannya: Mencegah auto-login setelah registrasi.
     */
    public function register(Request $request)
    {
        $this->validator($request->all())->validate();

        event(new Registered($user = $this->create($request->all())));

        // --- HAPUS FUNGSI LOGIN OTOMATIS BAWAAN LARAVEL ---
        // $this->guard()->login($user); 
        // ---------------------------------------------------

        // Arahkan user kembali ke halaman LOGIN dengan pesan sukses
        return redirect()->route('login')
            ->with('success', 'Registrasi BERHASIL! Akun Anda sedang menunggu verifikasi Admin (Pembayaran). Silakan hubungi Admin untuk konfirmasi.');
    }
}