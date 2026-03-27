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
        // Daftar tabel data yang dimiliki oleh pemilik kos
        $tables = ['rooms', 'tenants', 'payments', 'facilities', 'room_facility'];

        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $table) {
                // Menambahkan foreign key ke tabel users.
                // nullable() diaktifkan sementara karena tabel sudah berisi data lama.
                $table->foreignId('user_id')
                      ->nullable() 
                      ->constrained('users') // Merujuk ke ID di tabel users
                      ->after('id') 
                      ->onDelete('cascade'); // Jika user dihapus, datanya ikut terhapus
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = ['rooms', 'tenants', 'payments', 'facilities', 'room_facility'];

        foreach ($tables as $table) {
            // Pastikan kolom user_id ada sebelum mencoba menghapusnya
            if (Schema::hasColumn($table, 'user_id')) {
                Schema::table($table, function (Blueprint $table) {
                    // Hapus foreign key terlebih dahulu
                    $table->dropForeign(['user_id']); 
                    // Kemudian hapus kolom
                    $table->dropColumn('user_id'); 
                });
            }
        }
    }
};