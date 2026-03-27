<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\TenantScope;
use Illuminate\Support\Facades\Auth; 

class Room extends Model
{
    use HasFactory;

    // Agar semua kolom bisa diisi (mass assignment)
    protected $guarded = [];

    // --- RELASI 1: KE PENGHUNI (Biarkan jika sudah ada) ---
    public function activeTenant()
    {
        return $this->hasOne(Tenant::class, 'room_id', 'id');
    }

    // --- RELASI 2: KE FASILITAS (PENTING!) ---
    // Menghubungkan Room ke MasterFacility lewat tabel 'room_facility'
    public function masterFacilities()
    {
        return $this->belongsToMany(MasterFacility::class, 'room_facility', 'room_id', 'master_facility_id')
                    ->withPivot('extra_price'); // Wajib ambil kolom harga dari tabel pivot
    }

    // --- LOGIKA HITUNG HARGA OTOMATIS (TIDAK DIUBAH) ---
    // Cara panggil: $room->total_price
    public function getTotalPriceAttribute()
    {
        // 1. Ambil Harga Dasar Kamar
        $hargaDasar = $this->price; 

        // 2. (LOGIKA ANDA) Ambil Total Harga Fasilitas
        // Kita gunakan sum('price'), BUKAN sum('pivot.extra_price')
        $hargaFasilitas = $this->masterFacilities->sum('price');

        // 3. Jumlahkan
        return $hargaDasar + $hargaFasilitas;
    }
    
    // 🚀 NEW ACCESSOR: STATUS HUNIAN (PENTING UNTUK RENOVASI)
    /**
     * Accessor untuk mengecek apakah kamar sedang ditempati (Terisi/Occupied).
     * Dapat diakses di Controller sebagai $room->is_occupied
     */
    public function getIsOccupiedAttribute(): bool
    {
        // Kamar dianggap terisi jika relasi activeTenant memiliki data (tidak null).
        return $this->activeTenant !== null; 
    }

    // UNTUK USER ID
    protected static function booted()
        {
            static::addGlobalScope(new TenantScope);

            static::creating(function ($model) {
                if (Auth::check()) {
                    $model->user_id = Auth::id();
                }
            });
        }
}