<?php

namespace App\Http\Controllers;

use App\Models\MasterFacility;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MasterFacilityController extends Controller
{
    /**
     * Menampilkan daftar semua fasilitas master.
     */
    public function index()
    {
        $facilities = MasterFacility::orderBy('name')->get();
        return view('master_facilities.index', compact('facilities'));
    }

    /**
     * Menampilkan form untuk menambah fasilitas baru.
     */
    public function create()
    {
        return view('master_facilities.create');
    }

    /**
     * Menyimpan fasilitas baru.
     */
    public function store(Request $request)
{
    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'price' => 'required|integer|min:0',
    ], [
        'name.required'  => 'Nama fasilitas wajib diisi.',
        'price.required' => 'Harga fasilitas wajib diisi.',
        'price.integer'  => 'Harga harus berupa angka bulat yang valid.',
        'price.min'      => 'Harga tidak boleh bernilai negatif.',
    ]);

    // Cek fasilitas termasuk yang soft-deleted
    $facility = MasterFacility::withTrashed()->firstWhere('name', $validatedData['name']);

    if ($facility) {
        if ($facility->trashed()) {
            $facility->restore();
            $facility->update(['price' => $validatedData['price']]); // update harga
            return redirect()->route('master-facilities.index')
                             ->with('success', 'Fasilitas yang dihapus berhasil dikembalikan.');
        }

        // Fasilitas aktif, return error
        return redirect()->back()
                         ->withErrors(['name' => 'Nama fasilitas ini sudah terdaftar. Gunakan nama lain.'])
                         ->withInput();
    }

    MasterFacility::create($validatedData);

    return redirect()->route('master-facilities.index')
                     ->with('success', 'Fasilitas Master berhasil ditambahkan.');
}


    /**
     * Menampilkan form untuk mengedit fasilitas.
     */
    public function edit(MasterFacility $masterFacility)
    {
        return view('master_facilities.edit', compact('masterFacility'));
    }

    /**
     * Memperbarui data fasilitas.
     */
   public function update(Request $request, MasterFacility $masterFacility)
{
    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'price' => 'required|integer|min:0',
    ]);

    // Cek apakah ada fasilitas soft-deleted dengan nama yang sama
    $trashedFacility = MasterFacility::onlyTrashed()->firstWhere('name', $validatedData['name']);

    if ($trashedFacility) {
        // Restore dan update harga
        $trashedFacility->restore();
        $trashedFacility->update(['price' => $validatedData['price']]);

        return redirect()->route('master-facilities.index')
                         ->with('success', 'Fasilitas yang dihapus berhasil dikembalikan dan diperbarui.');
    }

    // Update fasilitas yang sedang diedit
    $masterFacility->update($validatedData);

    return redirect()->route('master-facilities.index')
                     ->with('success', 'Fasilitas Master berhasil diperbarui.');
}

    /**
     * Menghapus fasilitas.
     */
    public function destroy(MasterFacility $masterFacility)
        {
            // Hapus relasi pivot sebelum soft delete
            $masterFacility->rooms()->sync([]);
            $masterFacility->delete();

            return redirect()->route('master-facilities.index')
                            ->with('success', 'Fasilitas Master berhasil dihapus.');
        }

}
