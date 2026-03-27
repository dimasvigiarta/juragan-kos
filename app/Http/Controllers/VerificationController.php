<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    // Pastikan hanya Admin yang bisa akses
    public function __construct()
    {
        $this->middleware('auth');
    }

    // 1. Tampilkan Daftar User Pending
    public function index()
    {
        // Ambil user yang is_active = 0
        $pendingUsers = User::where('is_active', false)->get();
        return view('admin.verification.index', compact('pendingUsers'));
    }

    // 2. Aksi Terima (Verifikasi)
    public function verify($id)
    {
        $user = User::findOrFail($id);
        $user->update(['is_active' => true]); // Aktifkan!

        return redirect()->back()->with('success', 'Akun ' . $user->name . ' BERHASIL diverifikasi. User sekarang bisa login.');
    }

    // 3. Aksi Tolak (Hapus)
    public function reject($id)
    {
        $user = User::findOrFail($id);
        $user->delete(); // Hapus data sampah

        return redirect()->back()->with('success', 'Permintaan registrasi ' . $user->name . ' DITOLAK dan dihapus.');
    }
}