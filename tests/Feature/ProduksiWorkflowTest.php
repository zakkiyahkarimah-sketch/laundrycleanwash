<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Pelanggan;
use App\Models\JenisLayanan;
use App\Models\TarifLayanan;
use App\Models\TahapLayanan;
use App\Models\Transaksi;
use App\Models\DetailPakaian;
use App\Models\RiwayatStatusProduksi;
use App\Models\PerubahanTransaksi;
use App\Models\LaporanKerusakan;
use App\Models\Pembayaran;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProduksiWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected User $produksiUser;
    protected User $kasirUser;
    protected User $pelangganUser;
    protected Pelanggan $pelanggan;
    protected JenisLayanan $layananKomplit;
    protected TahapLayanan $tahap1;
    protected TahapLayanan $tahap2;
    protected TahapLayanan $tahap3;

    protected function setUp(): void
    {
        parent::setUp();

        // Buat Akun & Master Data
        $this->produksiUser = User::create([
            'nama' => 'Staff Produksi',
            'username' => 'staff_prod',
            'password' => 'secret123',
            'role' => 'Produksi',
        ]);

        $this->kasirUser = User::create([
            'nama' => 'Kasir Demo',
            'username' => 'staff_kasir',
            'password' => 'secret123',
            'role' => 'Kasir',
        ]);

        $this->pelanggan = Pelanggan::create([
            'nama' => 'Budi Santoso',
            'no_telepon' => '081299998888',
            'alamat' => 'Jl. Mawar No. 10',
            'berhak_bayar_setelah_ambil' => false,
        ]);

        $this->pelangganUser = User::create([
            'nama' => 'Budi User',
            'username' => 'budi_user',
            'password' => 'secret123',
            'role' => 'Pelanggan',
            'pelanggan_id' => $this->pelanggan->id,
        ]);

        // Layanan Cuci Komplit dengan 3 Tahap
        $this->layananKomplit = JenisLayanan::create([
            'nama' => 'Cuci Komplit',
            'metode_hitung' => 'BERAT',
            'satuan' => 'kg',
            'deskripsi' => 'Cuci + Kering + Setrika',
        ]);

        TarifLayanan::create([
            'jenis_layanan_id' => $this->layananKomplit->id,
            'tingkat_kecepatan' => 'REGULER',
            'harga' => 10000,
            'berlaku_mulai' => now()->subDay(),
        ]);

        $this->tahap1 = TahapLayanan::create([
            'jenis_layanan_id' => $this->layananKomplit->id,
            'nama_tahap' => 'Dicuci',
            'urutan' => 1,
        ]);

        $this->tahap2 = TahapLayanan::create([
            'jenis_layanan_id' => $this->layananKomplit->id,
            'nama_tahap' => 'Dikeringkan',
            'urutan' => 2,
        ]);

        $this->tahap3 = TahapLayanan::create([
            'jenis_layanan_id' => $this->layananKomplit->id,
            'nama_tahap' => 'Disetrika',
            'urutan' => 3,
        ]);
    }

    private function createSampleTransaksi(float $berat = 3.0, int $totalBiaya = 30000): Transaksi
    {
        $trx = Transaksi::create([
            'no_nota' => Transaksi::generateNoNota(),
            'tanggal_terima' => now(),
            'pelanggan_id' => $this->pelanggan->id,
            'jenis_layanan_id' => $this->layananKomplit->id,
            'tingkat_kecepatan' => 'REGULER',
            'berat_aktual' => $berat,
            'jumlah_pakaian' => 5,
            'harga_satuan_tersimpan' => 10000,
            'total_biaya' => $totalBiaya,
            'status_pembayaran' => 'Belum Lunas',
            'status_transaksi' => 'Diterima',
            'dibuat_oleh' => $this->kasirUser->id,
        ]);

        DetailPakaian::create([
            'transaksi_id' => $trx->id,
            'nama_pakaian' => 'Kemeja Formal',
            'jumlah' => 3,
            'berat' => 1.8,
            'kondisi_awal' => 'Normal',
        ]);

        DetailPakaian::create([
            'transaksi_id' => $trx->id,
            'nama_pakaian' => 'Celana Chino',
            'jumlah' => 2,
            'berat' => 1.2,
            'kondisi_awal' => 'Kancing saku lepas',
        ]);

        RiwayatStatusProduksi::create([
            'transaksi_id' => $trx->id,
            'tahap_layanan_id' => null,
            'nama_tahap' => 'Diterima',
            'waktu_ubah' => now(),
            'catatan' => 'Pakaian diterima di kasir',
            'petugas_id' => $this->kasirUser->id,
        ]);

        return $trx;
    }

    public function test_produksi_user_can_access_antrean(): void
    {
        $response = $this->actingAs($this->produksiUser)->get(route('produksi.antrean'));
        $response->assertStatus(200);
        $response->assertSee('Antrean &amp; Tahapan Produksi', false);
    }

    public function test_pelanggan_cannot_access_antrean_produksi(): void
    {
        $response = $this->actingAs($this->pelangganUser)->get(route('produksi.antrean'));
        $response->assertStatus(403);
    }

    public function test_tahap_produksi_advances_strictly_sequentially(): void
    {
        $trx = $this->createSampleTransaksi();

        // 1. Coba lewati urutan: langsung kirim tahap 2 (Dikeringkan) saat masih di tahap awal
        $responseJump = $this->actingAs($this->produksiUser)
            ->post(route('produksi.maju-tahap', $trx), [
                'tahap_layanan_id' => $this->tahap2->id,
            ]);

        $responseJump->assertSessionHas('error');
        $this->assertEquals('Diterima', $trx->fresh()->status_transaksi);

        // 2. Maju ke tahap 1 (Dicuci) secara sah
        $response1 = $this->actingAs($this->produksiUser)
            ->post(route('produksi.maju-tahap', $trx), [
                'tahap_layanan_id' => $this->tahap1->id,
                'catatan' => 'Mulai proses pencucian',
            ]);

        $response1->assertSessionHas('success');
        $trx->refresh();
        $this->assertEquals('Dicuci', $trx->status_transaksi);
        $this->assertDatabaseHas('riwayat_status_produksi', [
            'transaksi_id' => $trx->id,
            'nama_tahap' => 'Dicuci',
            'tahap_layanan_id' => $this->tahap1->id,
            'petugas_id' => $this->produksiUser->id,
        ]);

        // 3. Maju ke tahap 2 (Dikeringkan)
        $response2 = $this->actingAs($this->produksiUser)
            ->post(route('produksi.maju-tahap', $trx), [
                'tahap_layanan_id' => $this->tahap2->id,
            ]);
        $response2->assertSessionHas('success');
        $trx->refresh();
        $this->assertEquals('Dikeringkan', $trx->status_transaksi);

        // 4. Maju ke tahap 3 (Disetrika)
        $response3 = $this->actingAs($this->produksiUser)
            ->post(route('produksi.maju-tahap', $trx), [
                'tahap_layanan_id' => $this->tahap3->id,
            ]);
        $response3->assertSessionHas('success');
        $trx->refresh();
        $this->assertEquals('Disetrika', $trx->status_transaksi);

        // 5. Maju tahap terakhir -> Status menjadi Selesai!
        $responseFinal = $this->actingAs($this->produksiUser)
            ->post(route('produksi.maju-tahap', $trx));

        $responseFinal->assertSessionHas('success');
        $trx->refresh();
        $this->assertEquals('Selesai', $trx->status_transaksi);
        $this->assertDatabaseHas('riwayat_status_produksi', [
            'transaksi_id' => $trx->id,
            'nama_tahap' => 'Selesai',
        ]);
    }

    public function test_cannot_advance_stage_when_already_selesai_or_dibatalkan(): void
    {
        $trx = $this->createSampleTransaksi();
        $trx->update(['status_transaksi' => 'Selesai']);

        $response = $this->actingAs($this->produksiUser)
            ->post(route('produksi.maju-tahap', $trx));

        $response->assertSessionHas('error');
        $this->assertEquals('Selesai', $trx->fresh()->status_transaksi);
    }

    public function test_catat_berat_aktual_recalculates_cost_and_records_perubahan(): void
    {
        $trx = $this->createSampleTransaksi(3.0, 30000); // 3 kg x 10.000 = 30.000

        // Petugas produksi menimbang ulang berat aktual jadi 4.5 kg
        $response = $this->actingAs($this->produksiUser)
            ->post(route('produksi.berat-aktual', $trx), [
                'berat_aktual' => 4.5,
            ]);

        $response->assertSessionHas('success');
        $trx->refresh();

        // Biaya baru = 4.5 x 10.000 = 45.000 (selisih +15.000)
        $this->assertEquals(4.50, (float)$trx->berat_aktual);
        $this->assertEquals(45000, $trx->total_biaya);
        $this->assertEquals(45000, $trx->hitungSisaTagihan());

        $this->assertDatabaseHas('perubahan_transaksi', [
            'transaksi_id' => $trx->id,
            'jenis_perubahan' => 'BERAT',
            'selisih_biaya' => 15000,
        ]);
    }

    public function test_laporan_kerusakan_reduces_remaining_balance_rule_8(): void
    {
        $trx = $this->createSampleTransaksi(3.0, 30000);
        $pakaian = $trx->detailPakaian->first();

        // Pelanggan sudah bayar DP Rp 10.000 -> Sisa tagihan Rp 20.000
        Pembayaran::create([
            'transaksi_id' => $trx->id,
            'jumlah' => 10000,
            'tanggal_bayar' => now(),
            'jenis' => 'DP',
            'metode_pembayaran' => 'TUNAI',
            'petugas_id' => $this->kasirUser->id,
        ]);

        $this->assertEquals(20000, $trx->hitungSisaTagihan());

        // Terjadi insiden: Kemeja rusak di mesin cuci, kompensasi disepakati Rp 15.000
        $response = $this->actingAs($this->produksiUser)
            ->post(route('produksi.laporan-kerusakan', $trx), [
                'detail_pakaian_id' => $pakaian->id,
                'jenis_kejadian' => 'RUSAK',
                'deskripsi' => 'Kain robek tersangkut resleting di mesin pengering',
                'nilai_kompensasi' => 15000,
            ]);

        $response->assertSessionHas('success');
        $trx->refresh();

        $this->assertDatabaseHas('laporan_kerusakan', [
            'transaksi_id' => $trx->id,
            'detail_pakaian_id' => $pakaian->id,
            'jenis_kejadian' => 'RUSAK',
            'nilai_kompensasi' => 15000,
        ]);

        // Sisa tagihan harus berkurang dari 20.000 menjadi 5.000
        $this->assertEquals(5000, $trx->hitungSisaTagihan());
    }

    public function test_laporan_kerusakan_fully_covering_bill_updates_status_to_lunas(): void
    {
        $trx = $this->createSampleTransaksi(2.0, 20000);
        $this->assertEquals(20000, $trx->hitungSisaTagihan());
        $this->assertEquals('Belum Lunas', $trx->status_pembayaran);

        // Kompensasi Rp 20.000 menutup seluruh sisa tagihan
        $response = $this->actingAs($this->produksiUser)
            ->post(route('produksi.laporan-kerusakan', $trx), [
                'jenis_kejadian' => 'HILANG',
                'deskripsi' => 'Pakaian hilang saat proses pengeringan',
                'nilai_kompensasi' => 20000,
            ]);

        $response->assertSessionHas('success');
        $trx->refresh();

        $this->assertEquals(0, $trx->hitungSisaTagihan());
        $this->assertEquals('Lunas', $trx->status_pembayaran);
    }
}
