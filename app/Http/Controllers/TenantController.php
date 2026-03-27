<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TenantController extends Controller
{
    public function index()
    {
        $tenants = Tenant::with('room')->latest()->get();
        return view('tenants.index', compact('tenants'));
    }

    public function create()
    {
        $rooms = Room::where('status', 'available')->get();
        return view('tenants.create', compact('rooms'));
    }

    // ==========================
    //  CHECK IN
    // ==========================
    public function store(Request $request)
    {
        // 1. VALIDASI
        $request->validate([
            'name' => [
                'required',
                'regex:/^[a-zA-Z\s.\'-]+$/',
                'max:255',
                Rule::unique('tenants')->where(function ($query) {
                    return $query->where('user_id', Auth::id())
                                ->whereNull('deleted_at');
                }),
            ],
            'phone' => [
                'required',
                'regex:/^(?:\+62|62|0)[0-9]{9,13}$/',
                'max:20',
                Rule::unique('tenants')->whereNull('deleted_at'),
            ],
            'entry_date' => 'required|date',
            'room_id' => 'required|exists:rooms,id',
            'ktp' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ], [
            'name.unique' => 'Nama penghuni telah digunakan.',
            'name.regex' => 'Nama hanya boleh berisi huruf, spasi, titik, dan tanda petik.',
            'phone.unique' => 'Nomor WhatsApp ini sudah terdaftar.',
            'phone.regex' => 'Format nomor tidak valid (Gunakan 08xx atau 628xx).',
        ]);

        // 2. SIMPAN DATA
        $tenant = new Tenant();
        $tenant->name       = $request->name;
        $tenant->phone      = $request->phone;
        $tenant->entry_date = $request->entry_date;
        $tenant->room_id    = $request->room_id;
        $tenant->user_id    = Auth::id();

        // Upload KTP dengan pengecekan folder
        if ($request->hasFile('ktp')) {
            // Memastikan folder public/ktp tersedia di storage
            if (!Storage::disk('public')->exists('ktp')) {
                Storage::disk('public')->makeDirectory('ktp');
            }
            $tenant->ktp = $request->file('ktp')->store('ktp', 'public');
        }

        $tenant->save();

        // 3. UPDATE STATUS KAMAR
        $room = Room::find($request->room_id);
        if ($room) {
            $room->status = 'occupied';
            $room->save();
        }

        return redirect()->route('tenants.index')
            ->with('success', 'Penghuni baru BERHASIL disimpan!');
    }

    // ==========================
    //  DETAIL
    // ==========================
    public function show($id)
    {
        $tenant = Tenant::with('room')->findOrFail($id);
        return view('tenants.show', compact('tenant'));
    }

    // ==========================
    //  CHECK OUT
    // ==========================
    public function checkout($id)
    {
        $tenant = Tenant::findOrFail($id);
        $roomId = $tenant->room_id;

        $tenant->room_id = null;
        $tenant->deleted_at = now();
        $tenant->save();

        if ($roomId) {
            Room::where('id', $roomId)->update(['status' => 'available']);
        }

        return redirect()->back()->with('success', 'Penghuni berhasil Check-Out!');
    }

    // ==========================
    //  DELETE (SOFT DELETE)
    // ==========================
    public function destroy($id)
    {
        $tenant = Tenant::findOrFail($id);

        if ($tenant->room_id) {
            $room = Room::find($tenant->room_id);
            if ($room) {
                $room->update(['status' => 'available']);
            }
            $tenant->update(['room_id' => null]);
        }

        $tenant->delete();

        return redirect()->route('tenants.index')
            ->with('success', 'Penghuni berhasil dihapus / Check Out.');
    }

    // ==========================
    //  FITUR: UBAH NO WA
    // ==========================
    public function editNumber($id)
    {
        $tenant = Tenant::with('room')->findOrFail($id);
        return view('tenants.edit_number', compact('tenant'));
    }

    public function updateNumber(Request $request, $id)
    {
        $tenant = Tenant::findOrFail($id);

        $request->validate([
            'phone' => [
                'required',
                Rule::unique('tenants', 'phone')->ignore($tenant->id)->whereNull('deleted_at'),
                'regex:/^(?:\+62|62|0)[0-9]{9,13}$/', 
                'max:20'
            ],
        ], [
            'phone.unique' => 'Nomor ini sudah dipakai penghuni lain yang masih aktif.',
            'phone.regex' => 'Format nomor WA salah! Gunakan awalan 08... atau 628... dan pastikan panjangnya 9-13 digit.',
        ]);

        $tenant->phone = $request->phone;
        $tenant->save();

        return redirect()->route('tenants.index')
            ->with('success', 'Nomor WhatsApp ' . $tenant->name . ' berhasil diperbarui!');
    }
}