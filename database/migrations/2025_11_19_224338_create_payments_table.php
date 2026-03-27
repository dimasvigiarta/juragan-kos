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
        Schema::create('payments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('tenant_id')->constrained('tenants'); // Relasi ke Penghuni
        $table->integer('amount'); // Jumlah Bayar
        $table->string('month'); // Bayar untuk bulan apa (Contoh: "September 2025")
        $table->date('paid_at'); // Tanggal bayar
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
