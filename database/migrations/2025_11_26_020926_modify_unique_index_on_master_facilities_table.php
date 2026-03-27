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
        $table->dropUnique('facilities_name_unique'); // hapus index lama
        $table->unique(['user_id', 'name']); // buat unique baru
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('facilities', function (Blueprint $table) {
        $table->dropUnique(['user_id', 'name']);
        $table->unique('name');
    });
    }
};
