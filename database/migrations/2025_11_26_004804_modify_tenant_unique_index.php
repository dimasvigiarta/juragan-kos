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
    //    Schema::table('tenants', function (Blueprint $table) {
    //     // Hapus index lama
    //     $table->dropUnique('tenant_user_name_unique');

    //     // Tambahkan index unik baru hanya untuk tenant aktif
    //     $table->unique(['user_id', 'name'], 'tenant_user_name_unique')->whereNull('deleted_at');
    // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
        $table->dropUnique('tenant_user_name_unique');

        // Kembalikan index lama
        $table->unique(['user_id', 'name'], 'tenant_user_name_unique');
    });
    }
};
