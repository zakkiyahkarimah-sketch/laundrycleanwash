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
        Schema::create('laporan_kerusakan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_id')->constrained('transaksi')->cascadeOnDelete();
            $table->foreignId('detail_pakaian_id')->nullable()->constrained('detail_pakaian')->nullOnDelete();
            $table->enum('jenis_kejadian', ['RUSAK', 'HILANG'])->default('RUSAK');
            $table->text('deskripsi');
            $table->unsignedBigInteger('nilai_kompensasi')->default(0);
            $table->dateTime('tanggal');
            $table->foreignId('petugas_id')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_kerusakan');
    }
};
