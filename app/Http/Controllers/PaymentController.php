<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PaymentController extends Controller
{
    /**
     * TAHAP 1: LOGIKA FILTER BULAN & TAHUN
     * Fungsi ini dimodifikasi untuk menerima input bulan & tahun dari user.
     */
    public function index(Request $request)
    {
        // 1. Ambil Filter dari User
        // Jika user tidak memilih (baru buka), default ke Bulan & Tahun SEKARANG
        $bulan = $request->input('bulan', date('m')); 
        $tahun = $request->input('tahun', date('Y'));

        // 2. Query Database dengan Filter
        $payments = \App\Models\Payment::with([
            'tenant' => function ($query) {
                // Ambil data penghuni (termasuk yang sudah dihapus) + data kamarnya
                $query->withTrashed()->with('room'); 
            }
        ])
        // Filter: Hanya ambil data yang BULAN-nya sesuai pilihan
        ->whereMonth('paid_at', $bulan) 
        // Filter: Hanya ambil data yang TAHUN-nya sesuai pilihan
        ->whereYear('paid_at', $tahun)
        ->latest()
        ->get();

        // 3. Kirim data payments + pilihan bulan & tahun ke View
        return view('payments.index', compact('payments', 'bulan', 'tahun'));
    }

    public function create()
    {
        // 1. Tentukan Bulan Ini
        $bulanIni = date('F Y'); 

        // 2. Filter Penghuni:
        // - Syarat 1: Masih aktif (punya kamar)
        // - Syarat 2: BELUM punya data di tabel 'payments' untuk bulan ini
        $tenants = Tenant::whereNotNull('room_id')
            ->whereDoesntHave('payments', function($query) use ($bulanIni) {
                $query->where('month', $bulanIni);
            })
            ->get();

        // 3. Kirim data ke View
        return view('payments.create', compact('tenants'));
    }

    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'tenant_id'   => 'required|exists:tenants,id',
            'month'       => 'required|string',
            'paid_at'     => 'required|date',
            'amount'      => 'required|integer',
            'proof_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', 
        ]);

        // 2. Ambil Data Penghuni + Cek Tagihan
        $tenant = \App\Models\Tenant::with('room.masterFacilities')->findOrFail($request->tenant_id);
        $tagihanSeharusnya = $tenant->room->total_price;

        // 3. Validasi Nominal (Harus PAS)
        if ($request->amount != $tagihanSeharusnya) {
            return back()
                ->withInput()
                ->withErrors([
                    'amount' => 'Nominal harus PAS! Total tagihan adalah Rp ' . number_format($tagihanSeharusnya, 0, ',', '.')
                ]);
        }

        // 4. Siapkan Data Dasar
        $data = [
            'tenant_id' => $request->tenant_id,
            'amount'    => $request->amount,
            'month'     => $request->month,
            'paid_at'   => $request->paid_at,
        ];

        // 5. LOGIKA UPLOAD GAMBAR
        if ($request->hasFile('proof_image')) {
            $file = $request->file('proof_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/payment_proofs'), $filename);
            $data['proof_image'] = $filename;
        }

        // 6. Simpan ke Database
        Payment::create($data);

        return redirect()->route('payments.index')
            ->with('success', 'Pembayaran berhasil disimpan!');
    }

    // CETAK KWITANSI PEMBAYARAN
    public function print($id)
    {
        $payment = Payment::with(['tenant' => function($q) {
            $q->withTrashed()->with('room');
        }])->findOrFail($id);

        $pdf = Pdf::loadView('payments.print', compact('payment'));

        return $pdf->stream('Kwitansi_KostKu_' . $payment->id . '.pdf');
    }
}