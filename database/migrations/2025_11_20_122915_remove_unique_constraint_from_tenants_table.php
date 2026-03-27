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
        Schema::table('tenants', function (Blueprint $table) {
        // Hapus aturan unique pada kolom name & phone di level database
        // Kita akan mengandalkan validasi Laravel saja
        $table->dropUnique(['name']); 
        $table->dropUnique(['phone']);
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
        // Kembalikan jika di-rollback (Opsional)
        $table->unique('name');
        $table->unique('phone');
    });
    }
};
