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
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('no_nota', 50)->unique()->index();
            $table->dateTime('tanggal_terima')->index();
            $table->foreignId('pelanggan_id')->constrained('pelanggan')->restrictOnDelete();
            $table->foreignId('jenis_layanan_id')->constrained('jenis_layanan')->restrictOnDelete();
            $table->enum('tingkat_kecepatan', ['REGULER', 'EXPRESS'])->default('REGULER');
            $table->decimal('berat_aktual', 8, 2)->default(0.00);
            $table->unsignedInteger('jumlah_pakaian')->default(0);
            $table->unsignedBigInteger('harga_satuan_tersimpan'); // Tarif snapshot per kg/pcs
            $table->unsignedBigInteger('total_biaya'); // Biaya akhir setelah potongan voucher (min 0)
            $table->enum('status_pembayaran', ['Belum Lunas', 'Lunas', 'Tertunda'])->default('Belum Lunas')->index();
            $table->enum('status_transaksi', [
                'Diterima',
                'Dicuci',
                'Dikeringkan',
                'Disetrika',
                'Selesai',
                'Sudah Diambil',
                'Dibatalkan'
            ])->default('Diterima')->index();
            $table->text('catatan_khusus')->nullable();
            $table->foreignId('voucher_id')->nullable()->constrained('voucher')->nullOnDelete();
            $table->text('alasan_batal')->nullable();
            $table->dateTime('tanggal_serah')->nullable();
            $table->foreignId('dibuat_oleh')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
