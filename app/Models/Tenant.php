<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Scopes\TenantScope;
use Illuminate\Support\Facades\Auth; 

class Tenant extends Model
{
   use HasFactory, SoftDeletes;

    // Agar semua kolom bisa diisi secara massal
    protected $guarded = [];

    // 🔥🔥 BAGIAN PENTING YANG DITAMBAHKAN 🔥🔥
    // Ini mengubah string database '2025-11-20' menjadi Objek Tanggal
    // Supaya di Dashboard kita bisa panggil $p->entry_date->day (Ambil angka 20-nya saja)
    protected $casts = [
        'entry_date' => 'date', 
    ];

    // Relasi: Penghuni "milik" satu Kamar
    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    // Relasi: Penghuni bisa punya banyak history Pembayaran
    public function payments()
    {
        return $this->hasMany(Payment::class);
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