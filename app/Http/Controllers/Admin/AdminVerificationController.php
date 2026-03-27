<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminVerificationController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'superadmin']);
    }

    public function index()
    {
        $users = User::where('status', 'pending')->get();
        return view('admin.verification.index', compact('users'));
    }

    public function approve(User $user)
    {
        $user->status = 'verified';
        $user->is_active = 1;
        $user->save();
        return redirect()->route('admin.verification.index')->with('success', 'User berhasil diverifikasi.');
    }

    public function reject(User $user)
    {
        $user->delete();
        return redirect()->route('admin.verification.index')->with('success', 'User berhasil ditolak.');
    }
}
