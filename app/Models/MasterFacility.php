<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\TenantScope;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterFacility extends Model
{
    use HasFactory, SoftDeletes;
    
    // Pastikan kolom 'price' ada di sini

    // --- TAMBAH BARIS INI ---
    protected $table = 'facilities'; 
    // ------------------------

    protected $fillable = [
        'name',
        'price', // <-- HARUS ADA INI
        'user_id',
    ];
    
    /**
     * Fasilitas master dapat dimiliki oleh banyak kamar.
     */
    public function rooms()
    {
        // Relasi Many-to-Many melalui tabel pivot 'room_facility'
        // 'extra_price' adalah kolom tambahan di tabel pivot
        return $this->belongsToMany(Room::class, 'room_facility', 'master_facility_id', 'room_id')
                    ->withPivot('extra_price')
                    ->withTimestamps();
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