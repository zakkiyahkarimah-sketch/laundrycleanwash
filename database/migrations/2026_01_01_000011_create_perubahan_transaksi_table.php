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
        Schema::create('perubahan_transaksi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_id')->constrained('transaksi')->cascadeOnDelete();
            $table->enum('jenis_perubahan', ['BERAT', 'LAYANAN']);
            $table->string('nilai_lama', 100);
            $table->string('nilai_baru', 100);
            $table->bigInteger('selisih_biaya'); // Positif = kurang bayar, Negatif = kelebihan bayar
            $table->dateTime('waktu');
            $table->foreignId('petugas_id')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perubahan_transaksi');
    }
};
