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
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_id')->constrained('transaksi')->cascadeOnDelete();
            $table->unsignedBigInteger('jumlah'); // Integer rupiah
            $table->dateTime('tanggal_bayar')->index();
            $table->enum('jenis', ['DP', 'PELUNASAN'])->default('PELUNASAN');
            $table->string('metode_pembayaran', 50)->default('TUNAI');
            $table->string('catatan', 255)->nullable();
            $table->foreignId('petugas_id')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
