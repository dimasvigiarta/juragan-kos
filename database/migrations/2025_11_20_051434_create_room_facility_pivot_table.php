<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('room_facility', function (Blueprint $table) {
            $table->id();
            
            // --- Kolom Wajib yang Hilang ---
            // 1. Kunci Asing ke tabel 'rooms'
            $table->foreignId('room_id')->constrained('rooms')->onDelete('cascade');
            
            // 2. Kunci Asing ke tabel 'master_facilities'
            $table->foreignId('master_facility_id')->constrained('facilities')->onDelete('cascade');
            
            // 3. Kolom Pivot Tambahan (untuk harga ekstra)
            $table->decimal('extra_price', 10, 2)->default(0); 

            $table->timestamps();
            
            // Opsional, tapi disarankan: Mencegah duplikasi entri
            $table->unique(['room_id', 'master_facility_id']); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_facility');
    }
};