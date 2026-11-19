<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Pelanggan;
use App\Models\JenisLayanan;
use App\Models\TarifLayanan;
use App\Models\Voucher;
use App\Models\Transaksi;
use App\Models\DetailPakaian;
use App\Models\Pembayaran;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TransaksiCalculationTest extends TestCase
{
    use RefreshDatabase;

    protected User $kasir;
    protected Pelanggan $pelanggan;
    protected JenisLayanan $layananKiloan;
    protected JenisLayanan $layananSatuan;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed', ['--class' => 'UserSeeder']);
        $this->artisan('db:seed', ['--class' => 'LayananSeeder']);
        $this->artisan('db:seed', ['--class' => 'VoucherSeeder']);

        $this->kasir = User::where('username', 'kasir')->first();
        $this->pelanggan = Pelanggan::where('no_telepon', '081234567890')->first();
        $this->layananKiloan = JenisLayanan::where('nama', 'Cuci Komplit')->first();
        $this->layananSatuan = JenisLayanan::where('nama', 'Bed Cover')->first();
    }

    public function test_biaya_calculation_formula_and_price_isolation(): void
    {
        // 1. Buat transaksi 3 kg Reguler (Tarif: 7.000 / kg)
        $response = $this->actingAs($this->kasir)->post(route('kasir.transaksi.store'), [
            'pelanggan_id' => $this->pelanggan->id,
            'jenis_layanan_id' => $this->layananKiloan->id,
            'tingkat_kecepatan' => 'REGULER',
            'berat_aktual' => 3.0,
            'items' => [
                ['nama_pakaian' => 'Kemeja', 'jumlah' => 4, 'kondisi_awal' => 'Bersih'],
                ['nama_pakaian' => 'Celana', 'jumlah' => 2, 'kondisi_awal' => 'Noda ringan'],
            ],
        ]);

        $transaksi = Transaksi::latest('id')->first();
        $this->assertNotNull($transaksi);
        $this->assertEquals(7000, $transaksi->harga_satuan_tersimpan);
        $this->assertEquals(21000, $transaksi->total_biaya); // 3 x 7000

        // 2. Naikkan tarif layanan di masa depan
        $tarif = $this->layananKiloan->getTarif('REGULER');
        $tarif->update(['harga' => 10000]);

        // 3. Pastikan harga satuan dan total nota lama TIDAK berubah (Aturan Bisnis 1)
        $transaksiLama = Transaksi::find($transaksi->id);
        $this->assertEquals(7000, $transaksiLama->harga_satuan_tersimpan);
        $this->assertEquals(21000, $transaksiLama->total_biaya);
    }

    public function test_quantity_must_be_greater_than_zero(): void
    {
        // Berat 0 harus ditolak
        $response = $this->actingAs($this->kasir)->post(route('kasir.transaksi.store'), [
            'pelanggan_id' => $this->pelanggan->id,
            'jenis_layanan_id' => $this->layananKiloan->id,
            'tingkat_kecepatan' => 'REGULER',
            'berat_aktual' => 0,
            'items' => [
                ['nama_pakaian' => 'Kaos', 'jumlah' => 1],
            ],
        ]);

        $response->assertSessionHasErrors('berat_aktual');
    }

    public function test_transaction_requires_at_least_one_detail_pakaian(): void
    {
        $response = $this->actingAs($this->kasir)->post(route('kasir.transaksi.store'), [
            'pelanggan_id' => $this->pelanggan->id,
            'jenis_layanan_id' => $this->layananKiloan->id,
            'tingkat_kecepatan' => 'REGULER',
            'berat_aktual' => 2.5,
            'items' => [], // Tanpa item
        ]);

        $response->assertSessionHasErrors('items');
    }

    public function test_unique_no_nota_generation(): void
    {
        $nota1 = Transaksi::generateNoNota();
        $today = now()->format('Ymd');
        $this->assertStringStartsWith("CW-{$today}-", $nota1);

        // Buat satu transaksi
        Transaksi::create([
            'no_nota' => $nota1,
            'tanggal_terima' => now(),
            'pelanggan_id' => $this->pelanggan->id,
            'jenis_layanan_id' => $this->layananKiloan->id,
            'tingkat_kecepatan' => 'REGULER',
            'berat_aktual' => 1.0,
            'jumlah_pakaian' => 1,
            'harga_satuan_tersimpan' => 7000,
            'total_biaya' => 7000,
            'status_pembayaran' => 'Belum Lunas',
            'status_transaksi' => 'Diterima',
            'dibuat_oleh' => $this->kasir->id,
        ]);

        $nota2 = Transaksi::generateNoNota();
        $this->assertNotEquals($nota1, $nota2);
        $this->assertStringEndsWith('002', $nota2);
    }

    public function test_valid_voucher_application_and_atomic_status_update(): void
    {
        $voucher = Voucher::where('nomor_voucher', 'CLEAN2026')->first();
        $this->assertEquals('AKTIF', $voucher->status_penggunaan);

        // Biaya: 2 kg x 7.000 = 14.000, Potongan: 10.000 -> Total: 4.000
        $response = $this->actingAs($this->kasir)->post(route('kasir.transaksi.store'), [
            'pelanggan_id' => $this->pelanggan->id,
            'jenis_layanan_id' => $this->layananKiloan->id,
            'tingkat_kecepatan' => 'REGULER',
            'berat_aktual' => 2.0,
            'kode_voucher' => 'clean2026',
            'items' => [
                ['nama_pakaian' => 'Sprei', 'jumlah' => 1],
            ],
        ]);

        $transaksi = Transaksi::latest('id')->first();
        $this->assertEquals(4000, $transaksi->total_biaya);
        $this->assertEquals($voucher->id, $transaksi->voucher_id);

        // Status voucher harus menjadi SUDAH_DIGUNAKAN (Aturan Bisnis 3)
        $this->assertEquals('SUDAH_DIGUNAKAN', $voucher->fresh()->status_penggunaan);
    }

    public function test_voucher_exceeding_total_cost_results_in_zero_not_negative(): void
    {
        // Biaya: 1 kg x 7.000 = 7.000, Voucher: 10.000 -> Total harus 0 (tidak boleh negatif)
        $response = $this->actingAs($this->kasir)->post(route('kasir.transaksi.store'), [
            'pelanggan_id' => $this->pelanggan->id,
            'jenis_layanan_id' => $this->layananKiloan->id,
            'tingkat_kecepatan' => 'REGULER',
            'berat_aktual' => 1.0,
            'kode_voucher' => 'CLEAN2026',
            'items' => [
                ['nama_pakaian' => 'Kaos', 'jumlah' => 1],
            ],
        ]);

        $transaksi = Transaksi::latest('id')->first();
        $this->assertEquals(0, $transaksi->total_biaya);
    }

    public function test_expired_voucher_is_rejected(): void
    {
        $response = $this->actingAs($this->kasir)->post(route('kasir.transaksi.store'), [
            'pelanggan_id' => $this->pelanggan->id,
            'jenis_layanan_id' => $this->layananKiloan->id,
            'tingkat_kecepatan' => 'REGULER',
            'berat_aktual' => 2.0,
            'kode_voucher' => 'EXPIRED50',
            'items' => [
                ['nama_pakaian' => 'Handuk', 'jumlah' => 1],
            ],
        ]);

        $response->assertSessionHasErrors('kode_voucher');
    }

    public function test_cancellation_allowed_only_at_status_diterima_and_restores_voucher(): void
    {
        $voucher = Voucher::where('nomor_voucher', 'CLEAN2026')->first();

        // 1. Buat transaksi dengan voucher
        $this->actingAs($this->kasir)->post(route('kasir.transaksi.store'), [
            'pelanggan_id' => $this->pelanggan->id,
            'jenis_layanan_id' => $this->layananKiloan->id,
            'tingkat_kecepatan' => 'REGULER',
            'berat_aktual' => 3.0,
            'kode_voucher' => 'CLEAN2026',
            'items' => [['nama_pakaian' => 'Jaket', 'jumlah' => 1]],
        ]);

        $transaksi = Transaksi::latest('id')->first();
        $this->assertEquals('Diterima', $transaksi->status_transaksi);
        $this->assertEquals('SUDAH_DIGUNAKAN', $voucher->fresh()->status_penggunaan);

        // 2. Batalkan transaksi
        $response = $this->actingAs($this->kasir)->post(route('kasir.transaksi.batal', $transaksi), [
            'alasan_batal' => 'Pelanggan membatalkan pesanan karena mendadak dinas',
        ]);

        $response->assertRedirect(route('kasir.transaksi.show', $transaksi));
        $this->assertEquals('Dibatalkan', $transaksi->fresh()->status_transaksi);
        $this->assertEquals('Pelanggan membatalkan pesanan karena mendadak dinas', $transaksi->fresh()->alasan_batal);

        // Voucher harus kembali AKTIF karena masih berlaku (Aturan Bisnis 5)
        $this->assertEquals('AKTIF', $voucher->fresh()->status_penggunaan);

        // 3. Coba batalkan transaksi yang statusnya sudah 'Dicuci' (harus ditolak)
        $transaksi2 = Transaksi::create([
            'no_nota' => 'CW-TEST-002',
            'tanggal_terima' => now(),
            'pelanggan_id' => $this->pelanggan->id,
            'jenis_layanan_id' => $this->layananKiloan->id,
            'tingkat_kecepatan' => 'REGULER',
            'berat_aktual' => 2.0,
            'jumlah_pakaian' => 2,
            'harga_satuan_tersimpan' => 7000,
            'total_biaya' => 14000,
            'status_pembayaran' => 'Belum Lunas',
            'status_transaksi' => 'Dicuci', // Sedang produksi
            'dibuat_oleh' => $this->kasir->id,
        ]);

        $batalGagal = $this->actingAs($this->kasir)->post(route('kasir.transaksi.batal', $transaksi2), [
            'alasan_batal' => 'Mau batal',
        ]);

        $batalGagal->assertSessionHas('error');
        $this->assertEquals('Dicuci', $transaksi2->fresh()->status_transaksi);
    }

    public function test_revisi_berat_recalculates_cost_and_records_perubahan(): void
    {
        // 1. Transaksi awal: 2 kg x 7.000 = 14.000, DP = 10.000
        $this->actingAs($this->kasir)->post(route('kasir.transaksi.store'), [
            'pelanggan_id' => $this->pelanggan->id,
            'jenis_layanan_id' => $this->layananKiloan->id,
            'tingkat_kecepatan' => 'REGULER',
            'berat_aktual' => 2.0,
            'uang_muka' => 10000,
            'items' => [['nama_pakaian' => 'Pakaian Campur', 'jumlah' => 5]],
        ]);

        $transaksi = Transaksi::latest('id')->first();
        $this->assertEquals(14000, $transaksi->total_biaya);
        $this->assertEquals(10000, $transaksi->totalDibayar());
        $this->assertEquals(4000, $transaksi->hitungSisaTagihan());

        // 2. Revisi berat naik menjadi 3.5 kg -> Total baru = 3.5 x 7000 = 24.500
        $this->actingAs($this->kasir)->post(route('kasir.transaksi.revisi.simpan', $transaksi), [
            'jenis_perubahan' => 'BERAT',
            'berat_baru' => 3.5,
        ]);

        $transaksiFresh = $transaksi->fresh();
        $this->assertEquals(24500, $transaksiFresh->total_biaya);
        $this->assertEquals(14500, $transaksiFresh->hitungSisaTagihan()); // 24.500 - 10.000
        $this->assertEquals('Belum Lunas', $transaksiFresh->status_pembayaran);

        // 3. Revisi berat turun menjadi 1.0 kg -> Total baru = 1 x 7000 = 7.000
        // DP sudah 10.000, maka kelebihan bayar = 3.000
        $this->actingAs($this->kasir)->post(route('kasir.transaksi.revisi.simpan', $transaksi), [
            'jenis_perubahan' => 'BERAT',
            'berat_baru' => 1.0,
        ]);

        $transaksiTurun = $transaksi->fresh();
        $this->assertEquals(7000, $transaksiTurun->total_biaya);
        $this->assertEquals(0, $transaksiTurun->hitungSisaTagihan());
        $this->assertEquals(3000, $transaksiTurun->kelebihanBayar()); // Aturan Bisnis 6
        $this->assertEquals('Lunas', $transaksiTurun->status_pembayaran);
    }
}
