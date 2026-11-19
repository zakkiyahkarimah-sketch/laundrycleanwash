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
        Schema::create('voucher', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_voucher', 50)->unique()->index();
            $table->unsignedBigInteger('nilai_potongan'); // Integer rupiah
            $table->date('masa_berlaku')->index();
            $table->enum('status_penggunaan', ['AKTIF', 'SUDAH_DIGUNAKAN'])->default('AKTIF')->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('voucher');
    }
};
