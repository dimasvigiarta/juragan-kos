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
        Schema::table('rooms', function (Blueprint $table) {
        // Hapus unique lama
        $table->dropUnique('rooms_number_unique');

        // Tambah unique baru: kombinasi user_id + number
        $table->unique(['user_id', 'number']);
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
        // Kembalikan ke unique lama jika rollback
        $table->dropUnique(['user_id', 'number']);
        $table->unique('number');
    });
    }
};
