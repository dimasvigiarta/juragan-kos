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
        Schema::table('facilities', function (Blueprint $table) {
            // Tambahkan kolom 'price' setelah kolom 'name'
            // Gunakan unsignedBigInteger untuk menyimpan nilai mata uang (harganya selalu >= 0)
            $table->unsignedBigInteger('price')->default(0)->after('name'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('facilities', function (Blueprint $table) {
            // Hapus kolom 'price' jika rollback migrasi dijalankan
            $table->dropColumn('price');
        });
    }
};