<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Room;
use App\Models\MasterFacility;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;


class RoomController extends Controller
{
    /**
     * Generate nomor kamar berikutnya (001, 002, 003...)
     */
    protected function generateNextRoomNumber()
    {
        $latestRoom = Room::orderBy('number', 'desc')->first();
        $nextNumber = $latestRoom ? ((int)$latestRoom->number + 1) : 1;
        return str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Menampilkan daftar semua kamar.
     */
    public function index()
    {
        // Gunakan with('masterFacilities') agar total_price accessor berfungsi jika diperlukan
        $rooms = Room::with('activeTenant', 'masterFacilities')->get(); 
        
        // Data fasilitas tidak diperlukan di index, tapi kita biarkan saja jika ada kebutuhan lain
        $masterFacilities = MasterFacility::all()->pluck('name', 'id')->toArray();

        return view('rooms.index', compact('rooms', 'masterFacilities'));
    }

    /**
     * Form tambah kamar.
     */
    public function create()
    {
        $nextRoomNumber = $this->generateNextRoomNumber();
        $masterFacilities = MasterFacility::all();

        return view('rooms.create', compact('masterFacilities', 'nextRoomNumber'));
    }

    /**
     * Simpan kamar baru.
     */
    public function store(Request $request)
    {
        $roomNumber = $this->generateNextRoomNumber();

        $request->validate([
            'price' => 'required|integer|min:800000',
            'master_facility_id' => 'nullable|array', // Hanya butuh ID fasilitas
        ]);

        // 1. Buat Kamar
        $room = Room::create([
            'number' => $roomNumber,
            'price' => $request->price,
            'status' => 'available', // Default saat buat baru selalu available
        ]);

        // 2. Simpan Fasilitas (Ambil Harga dari Master Database)
        if ($request->has('master_facility_id')) {
            // Ambil data fasilitas asli dari database berdasarkan ID yang dipilih
            $selectedFacilities = MasterFacility::whereIn('id', $request->master_facility_id)->get();
            
            $syncData = [];
            foreach ($selectedFacilities as $facility) {
                // Kita pakai harga ASLI dari master, bukan dari input user
                $syncData[$facility->id] = ['extra_price' => $facility->price];
            }
            
            $room->masterFacilities()->sync($syncData);
        }

        return redirect()->route('rooms.index')
            ->with('success', 'Kamar berhasil dibuat!');
    }

    /**
     * Edit kamar.
     */
    public function edit(Room $room)
    {
        $masterFacilities = MasterFacility::all();
        
        // Kita ambil data fasilitas yang SUDAH tertempel di kamar ini
        $existingFacilityIds = $room->masterFacilities->pluck('id')->toArray();

        // Kita ambil harga yang SUDAH tersimpan di pivot
        $existingPrices = [];
        foreach($room->masterFacilities as $f) {
            $existingPrices[$f->id] = $f->pivot->extra_price;
        }
        
        return view('rooms.edit', compact('room', 'masterFacilities', 'existingFacilityIds', 'existingPrices'));
    }

    /**
     * Update kamar.
     * DISINI LOGIKA RENOVASI DITERAPKAN
     */
   public function update(Request $request, Room $room)
    {
        $request->validate([
            'number' => [
                'required',
                'string',
                'size:3',
                Rule::unique('rooms')->ignore($room->id)->where(function ($query) use ($room) {
                    return $query->where('user_id', $room->user_id);
                }),
            ],
            'price' => 'required|integer|min:800000',
            'status' => 'required|in:available,occupied,renov',
            'master_facility_id' => 'nullable|array',
        ]);

        // --- 2. LOGIKA PROTEKSI RENOVASI ---
        // Cek apakah user ingin mengubah status menjadi 'renov'
        if ($request->status === 'renov') {
            // Cek apakah kamar sedang terisi (menggunakan accessor is_occupied dari Model Room)
            if ($room->is_occupied) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['status' => 'GAGAL: Kamar sedang terisi penghuni, tidak bisa diubah menjadi Renovasi!']);
            }
        }
        
        // --- LOGIKA TAMBAHAN (OPSIONAL) ---
        // Mencegah admin mengubah status 'available' secara paksa jika kamar masih ada penghuninya
        if ($request->status === 'available' && $room->is_occupied) {
             return redirect()->back()
                    ->withInput()
                    ->withErrors(['status' => 'GAGAL: Kamar masih ada penghuninya. Harap proses Check-out penghuni terlebih dahulu.']);
        }

        // 3. Update Data Kamar (Termasuk Status)
        $room->update([
            'number' => $request->number,
            'price' => $request->price,
            'status' => $request->status, // Status ikut diupdate
        ]);

        // 4. Update Fasilitas (Ambil Harga dari Master Database - TIDAK DIUBAH)
        $syncData = [];
        
        if ($request->has('master_facility_id')) {
            // Ambil data fasilitas asli dari database
            $selectedFacilities = MasterFacility::whereIn('id', $request->master_facility_id)->get();

            foreach ($selectedFacilities as $facility) {
                // KUNCI UTAMA: 'extra_price' diisi otomatis dari $facility->price (Master)
                $syncData[$facility->id] = ['extra_price' => $facility->price];
            }
        }

        // Sync otomatis menghapus yang lama dan memasang yang baru
        $room->masterFacilities()->sync($syncData);

        return redirect()->route('rooms.index')
            ->with('success', 'Data kamar berhasil diperbarui!');
    }

    /**
     * Hapus kamar.
     */
    public function destroy(Room $room)
    {
        if ($room->status === 'occupied') {
            return redirect()->route('rooms.index')
                ->with('error', 'Kamar No. ' . $room->number . ' sedang terisi. Tidak bisa dihapus.');
        }
        
        // Catatan: Jika kamar dihapus, relasi di tabel pivot 'room_facility' akan ikut terhapus otomatis 
        // karena kita menggunakan onDelete('cascade') di migration.
        $room->delete();

        return redirect()->route('rooms.index')
            ->with('success', 'Kamar No. ' . $room->number . ' berhasil dihapus!');
    }
}