<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Tenant;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Statistik Sederhana
        $totalKamar = Room::count();
        $kamarTerisi = Room::where('status', 'occupied')->count();
        $sisaKamar = Room::where('status', 'available')->count();

        // 2. LOGIC MENGECEK PENUNGGAK (Siapa yg belum bayar bulan ini?)
        // Anggap kita cek untuk bulan & tahun saat ini (Contoh format: "November 2025")
        $bulanIni = now()->format('F Y'); // F = Bulan (November), Y = Tahun (2025)

        // Cari penghuni aktif yang TIDAK punya data pembayaran di bulan ini
        $penunggak = Tenant::with('room.masterFacilities') 
            ->whereNotNull('room_id')
            ->whereDoesntHave('payments', function ($query) use ($bulanIni) {
                $query->where('month', $bulanIni);
            })
            ->get();

        return view('dashboard', compact('totalKamar', 'kamarTerisi', 'sisaKamar', 'penunggak', 'bulanIni'));
    }
}