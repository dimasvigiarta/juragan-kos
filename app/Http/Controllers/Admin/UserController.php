<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // METHOD BARU UNTUK MENAMPILKAN USER TERVERIFIKASI
    public function indexVerifiedUsers()
    {
        // Ambil semua user yang memenuhi 2 syarat:
        // 1. is_active = 1 (Sudah diverifikasi/aktif)
        // 2. is_super_admin = 0 (Bukan Super Admin)
        $verifiedUsers = User::where('is_active', 1)
                             ->where('is_super_admin', 0)
                             ->latest() // Urutkan dari yang terbaru
                             ->get();

        // Kirim data user ke View
        return view('admin.users.verified.index', compact('verifiedUsers'));
    }
}