<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\TenantScope;
use Illuminate\Support\Facades\Auth; 

class Payment extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Relasi: Pembayaran dilakukan oleh Penghuni
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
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