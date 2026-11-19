<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Pelanggan;
use App\Models\JenisLayanan;
use App\Models\Transaksi;
use App\Models\Pembayaran;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PembayaranAndSerahTest extends TestCase
{
    use RefreshDatabase;

    protected User $kasir;
    protected Pelanggan $pelangganBiasa;
    protected Pelanggan $pelangganVip; // berhak_bayar_setelah_ambil = true
    protected JenisLayanan $layanan;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed', ['--class' => 'UserSeeder']);
        $this->artisan('db:seed', ['--class' => 'LayananSeeder']);

        $this->kasir = User::where('username', 'kasir')->first();
        $this->pelangganVip = Pelanggan::where('no_telepon', '081234567890')->first(); // Siti Rahma (berhak: true)
        $this->pelangganBiasa = Pelanggan::where('no_telepon', '081987654321')->first(); // Budi Santoso (berhak: false)
        $this->layanan = JenisLayanan::where('nama', 'Cuci Komplit')->first();
    }

    public function test_partial_payment_leaves_status_belum_lunas(): void
    {
        $transaksi = Transaksi::create([
            'no_nota' => 'CW-TEST-PAY-01',
            'tanggal_terima' => now(),
            'pelanggan_id' => $this->pelangganBiasa->id,
            'jenis_layanan_id' => $this->layanan->id,
            'tingkat_kecepatan' => 'REGULER',
            'berat_aktual' => 4.0,
            'jumlah_pakaian' => 4,
            'harga_satuan_tersimpan' => 7000,
            'total_biaya' => 28000, // 4 x 7000
            'status_pembayaran' => 'Belum Lunas',
            'status_transaksi' => 'Diterima',
            'dibuat_oleh' => $this->kasir->id,
        ]);

        // Bayar cicilan 10.000
        $response = $this->actingAs($this->kasir)->post(route('kasir.transaksi.bayar', $transaksi), [
            'jumlah' => 10000,
            'metode_pembayaran' => 'TUNAI',
            'catatan' => 'Cicilan 1',
        ]);

        $response->assertRedirect(route('kasir.transaksi.show', $transaksi));
        $this->assertEquals(18000, $transaksi->fresh()->hitungSisaTagihan()); // Aturan Bisnis 4
        $this->assertEquals('Belum Lunas', $transaksi->fresh()->status_pembayaran);
    }

    public function test_full_payment_changes_status_to_lunas_and_computes_change(): void
    {
        $transaksi = Transaksi::create([
            'no_nota' => 'CW-TEST-PAY-02',
            'tanggal_terima' => now(),
            'pelanggan_id' => $this->pelangganBiasa->id,
            'jenis_layanan_id' => $this->layanan->id,
            'tingkat_kecepatan' => 'REGULER',
            'berat_aktual' => 2.0,
            'jumlah_pakaian' => 2,
            'harga_satuan_tersimpan' => 7000,
            'total_biaya' => 14000,
            'status_pembayaran' => 'Belum Lunas',
            'status_transaksi' => 'Diterima',
            'dibuat_oleh' => $this->kasir->id,
        ]);

        // Bayar dengan uang 20.000 (lebih 6.000 kembalian)
        $response = $this->actingAs($this->kasir)->post(route('kasir.transaksi.bayar', $transaksi), [
            'jumlah' => 20000,
            'metode_pembayaran' => 'TUNAI',
            'catatan' => 'Pelunasan uang pas/lebih',
        ]);

        $response->assertSessionHas('success');
        $this->assertStringContainsString('6.000', session('success'));
        $this->assertEquals(0, $transaksi->fresh()->hitungSisaTagihan());
        $this->assertEquals('Lunas', $transaksi->fresh()->status_pembayaran);
    }

    public function test_serah_pakaian_rejected_if_status_not_selesai(): void
    {
        // Transaksi masih Dicuci (belum Selesai)
        $transaksi = Transaksi::create([
            'no_nota' => 'CW-TEST-SERAH-01',
            'tanggal_terima' => now(),
            'pelanggan_id' => $this->pelangganBiasa->id,
            'jenis_layanan_id' => $this->layanan->id,
            'tingkat_kecepatan' => 'REGULER',
            'berat_aktual' => 2.0,
            'jumlah_pakaian' => 2,
            'harga_satuan_tersimpan' => 7000,
            'total_biaya' => 14000,
            'status_pembayaran' => 'Lunas',
            'status_transaksi' => 'Dicuci',
            'dibuat_oleh' => $this->kasir->id,
        ]);

        $response = $this->actingAs($this->kasir)->post(route('kasir.transaksi.serah', $transaksi));

        $response->assertSessionHas('error');
        $this->assertEquals('Dicuci', $transaksi->fresh()->status_transaksi);
        $this->assertNull($transaksi->fresh()->tanggal_serah);
    }

    public function test_serah_pakaian_rejected_if_unpaid_and_no_privilege(): void
    {
        // Transaksi Selesai, tapi Belum Lunas dan pelanggan biasa (bukan VIP)
        $transaksi = Transaksi::create([
            'no_nota' => 'CW-TEST-SERAH-02',
            'tanggal_terima' => now(),
            'pelanggan_id' => $this->pelangganBiasa->id,
            'jenis_layanan_id' => $this->layanan->id,
            'tingkat_kecepatan' => 'REGULER',
            'berat_aktual' => 2.0,
            'jumlah_pakaian' => 2,
            'harga_satuan_tersimpan' => 7000,
            'total_biaya' => 14000,
            'status_pembayaran' => 'Belum Lunas',
            'status_transaksi' => 'Selesai',
            'dibuat_oleh' => $this->kasir->id,
        ]);

        $response = $this->actingAs($this->kasir)->post(route('kasir.transaksi.serah', $transaksi));

        $response->assertSessionHas('error');
        $this->assertEquals('Selesai', $transaksi->fresh()->status_transaksi);
        $this->assertNull($transaksi->fresh()->tanggal_serah);
    }

    public function test_serah_pakaian_allowed_for_privileged_customer_sets_status_tertunda(): void
    {
        // Transaksi Selesai, Belum Lunas, tapi pelanggan Siti Rahma (berhak_bayar_setelah_ambil = true)
        $this->assertTrue($this->pelangganVip->berhak_bayar_setelah_ambil);

        $transaksi = Transaksi::create([
            'no_nota' => 'CW-TEST-SERAH-03',
            'tanggal_terima' => now(),
            'pelanggan_id' => $this->pelangganVip->id,
            'jenis_layanan_id' => $this->layanan->id,
            'tingkat_kecepatan' => 'REGULER',
            'berat_aktual' => 3.0,
            'jumlah_pakaian' => 3,
            'harga_satuan_tersimpan' => 7000,
            'total_biaya' => 21000,
            'status_pembayaran' => 'Belum Lunas',
            'status_transaksi' => 'Selesai',
            'dibuat_oleh' => $this->kasir->id,
        ]);

        $response = $this->actingAs($this->kasir)->post(route('kasir.transaksi.serah', $transaksi));

        $response->assertRedirect(route('kasir.transaksi.show', $transaksi));
        $fresh = $transaksi->fresh();
        // Aturan Bisnis 9
        $this->assertEquals('Sudah Diambil', $fresh->status_transaksi);
        $this->assertEquals('Tertunda', $fresh->status_pembayaran);
        $this->assertNotNull($fresh->tanggal_serah);
    }

    public function test_serah_pakaian_succeeds_when_fully_paid(): void
    {
        // Transaksi Selesai dan Lunas
        $transaksi = Transaksi::create([
            'no_nota' => 'CW-TEST-SERAH-04',
            'tanggal_terima' => now(),
            'pelanggan_id' => $this->pelangganBiasa->id,
            'jenis_layanan_id' => $this->layanan->id,
            'tingkat_kecepatan' => 'REGULER',
            'berat_aktual' => 2.0,
            'jumlah_pakaian' => 2,
            'harga_satuan_tersimpan' => 7000,
            'total_biaya' => 14000,
            'status_pembayaran' => 'Lunas',
            'status_transaksi' => 'Selesai',
            'dibuat_oleh' => $this->kasir->id,
        ]);

        // Buat record pembayaran pelunasan
        Pembayaran::create([
            'transaksi_id' => $transaksi->id,
            'jumlah' => 14000,
            'tanggal_bayar' => now(),
            'jenis' => 'PELUNASAN',
            'metode_pembayaran' => 'QRIS',
            'petugas_id' => $this->kasir->id,
        ]);

        $response = $this->actingAs($this->kasir)->post(route('kasir.transaksi.serah', $transaksi));

        $response->assertRedirect(route('kasir.transaksi.show', $transaksi));
        $fresh = $transaksi->fresh();
        $this->assertEquals('Sudah Diambil', $fresh->status_transaksi);
        $this->assertEquals('Lunas', $fresh->status_pembayaran);
        $this->assertNotNull($fresh->tanggal_serah);
    }
}
