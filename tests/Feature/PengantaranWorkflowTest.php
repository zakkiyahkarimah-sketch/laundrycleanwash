<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Pelanggan;
use App\Models\JenisLayanan;
use App\Models\TarifLayanan;
use App\Models\Transaksi;
use App\Models\Pengantaran;
use App\Models\ItemPengantaran;
use App\Models\DetailPakaian;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PengantaranWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected User $pengantarUser;
    protected User $kasirUser;
    protected User $pelangganUser;
    protected Pelanggan $pelangganLengkap;
    protected Pelanggan $pelangganTanpaAlamat;
    protected Pelanggan $pelangganVIP;
    protected JenisLayanan $layanan;

    protected function setUp(): void
    {
        parent::setUp();

        $this->pengantarUser = User::create([
            'nama' => 'Kurir Doni',
            'username' => 'doni_antar',
            'password' => 'secret123',
            'role' => 'Pengantar',
        ]);

        $this->kasirUser = User::create([
            'nama' => 'Kasir Rina',
            'username' => 'rina_kasir',
            'password' => 'secret123',
            'role' => 'Kasir',
        ]);

        $this->pelangganLengkap = Pelanggan::create([
            'nama' => 'Ahmad Dani',
            'no_telepon' => '081233445566',
            'alamat' => 'Jl. Kertajaya Indah No. 45, Surabaya',
            'berhak_bayar_setelah_ambil' => false,
        ]);

        $this->pelangganTanpaAlamat = Pelanggan::create([
            'nama' => 'Anonim Tanpa Alamat',
            'no_telepon' => '081299990000',
            'alamat' => '',
            'berhak_bayar_setelah_ambil' => false,
        ]);

        $this->pelangganVIP = Pelanggan::create([
            'nama' => 'Ibu Ratna VIP',
            'no_telepon' => '081277889900',
            'alamat' => 'Jl. Darmo Permai II No. 12, Surabaya',
            'berhak_bayar_setelah_ambil' => true,
        ]);

        $this->pelangganUser = User::create([
            'nama' => 'Ahmad User',
            'username' => 'ahmad_user',
            'password' => 'secret123',
            'role' => 'Pelanggan',
            'pelanggan_id' => $this->pelangganLengkap->id,
        ]);

        $this->layanan = JenisLayanan::create([
            'nama' => 'Cuci Reguler',
            'metode_hitung' => 'BERAT',
            'satuan' => 'kg',
        ]);

        TarifLayanan::create([
            'jenis_layanan_id' => $this->layanan->id,
            'tingkat_kecepatan' => 'REGULER',
            'harga' => 8000,
            'berlaku_mulai' => now()->subDay(),
        ]);
    }

    private function createSampleTransaksi(Pelanggan $pelanggan, string $statusTransaksi = 'Selesai', string $statusPembayaran = 'Lunas'): Transaksi
    {
        $trx = Transaksi::create([
            'no_nota' => Transaksi::generateNoNota(),
            'tanggal_terima' => now()->subDay(),
            'pelanggan_id' => $pelanggan->id,
            'jenis_layanan_id' => $this->layanan->id,
            'tingkat_kecepatan' => 'REGULER',
            'berat_aktual' => 2.5,
            'jumlah_pakaian' => 4,
            'harga_satuan_tersimpan' => 8000,
            'total_biaya' => 20000,
            'status_pembayaran' => $statusPembayaran,
            'status_transaksi' => $statusTransaksi,
            'dibuat_oleh' => $this->kasirUser->id,
        ]);

        DetailPakaian::create([
            'transaksi_id' => $trx->id,
            'nama_pakaian' => 'Kemeja Katun',
            'jumlah' => 4,
            'berat' => 2.5,
            'kondisi_awal' => 'Bersih wangi',
        ]);

        if ($statusPembayaran === 'Lunas') {
            \App\Models\Pembayaran::create([
                'transaksi_id' => $trx->id,
                'jumlah' => 20000,
                'tanggal_bayar' => now()->subDay(),
                'jenis' => 'PELUNASAN',
                'metode_pembayaran' => 'TUNAI',
                'petugas_id' => $this->kasirUser->id,
            ]);
        }

        return $trx;
    }

    public function test_pengantar_can_access_delivery_pages(): void
    {
        $response = $this->actingAs($this->pengantarUser)->get(route('pengantar.tugas.index'));
        $response->assertStatus(200);
        $response->assertSee('Tugas &amp; Jadwal Pengantaran', false);
    }

    public function test_unauthorized_role_cannot_access_pengantar_pages(): void
    {
        $response = $this->actingAs($this->pelangganUser)->get(route('pengantar.tugas.index'));
        $response->assertStatus(403);
    }

    public function test_can_only_create_delivery_for_selesai_with_complete_address_rule_10(): void
    {
        // 1. Transaksi masih diproses (belum Selesai)
        $trxBelumSelesai = $this->createSampleTransaksi($this->pelangganLengkap, 'Dicuci');

        $res1 = $this->actingAs($this->pengantarUser)->post(route('pengantar.tugas.store'), [
            'transaksi_ids' => [$trxBelumSelesai->id],
        ]);
        $res1->assertSessionHas('error');

        // 2. Transaksi Selesai tapi alamat kosong
        $trxTanpaAlamat = $this->createSampleTransaksi($this->pelangganTanpaAlamat, 'Selesai');

        $res2 = $this->actingAs($this->pengantarUser)->post(route('pengantar.tugas.store'), [
            'transaksi_ids' => [$trxTanpaAlamat->id],
        ]);
        $res2->assertSessionHas('error');

        // 3. Transaksi valid (Selesai dan alamat lengkap)
        $trxValid = $this->createSampleTransaksi($this->pelangganLengkap, 'Selesai');

        $res3 = $this->actingAs($this->pengantarUser)->post(route('pengantar.tugas.store'), [
            'transaksi_ids' => [$trxValid->id],
        ]);
        $res3->assertRedirect();
        $this->assertDatabaseHas('item_pengantaran', [
            'transaksi_id' => $trxValid->id,
            'status' => 'Menunggu',
        ]);
    }

    public function test_create_delivery_batch_with_multiple_customers(): void
    {
        $trx1 = $this->createSampleTransaksi($this->pelangganLengkap, 'Selesai');
        $trx2 = $this->createSampleTransaksi($this->pelangganVIP, 'Selesai');

        $response = $this->actingAs($this->pengantarUser)
            ->post(route('pengantar.tugas.store'), [
                'tanggal' => now()->format('Y-m-d H:i:s'),
                'keterangan' => 'Rute Gabungan Surabaya Timur & Barat',
                'transaksi_ids' => [$trx1->id, $trx2->id],
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('pengantaran', [
            'keterangan' => 'Rute Gabungan Surabaya Timur & Barat',
            'petugas_id' => $this->pengantarUser->id,
        ]);

        $this->assertDatabaseHas('item_pengantaran', [
            'transaksi_id' => $trx1->id,
            'status' => 'Menunggu',
            'jumlah_gagal' => 0,
        ]);

        $this->assertDatabaseHas('item_pengantaran', [
            'transaksi_id' => $trx2->id,
            'status' => 'Menunggu',
            'jumlah_gagal' => 0,
        ]);
    }

    public function test_item_status_flow_progression_rule_10(): void
    {
        $trx = $this->createSampleTransaksi($this->pelangganLengkap, 'Selesai', 'Lunas');

        $pengantaran = Pengantaran::create([
            'tanggal' => now(),
            'keterangan' => 'Rute Test',
            'petugas_id' => $this->pengantarUser->id,
        ]);

        $item = ItemPengantaran::create([
            'pengantaran_id' => $pengantaran->id,
            'transaksi_id' => $trx->id,
            'status' => 'Menunggu',
            'jumlah_gagal' => 0,
        ]);

        // 1. Coba loncat dari Menunggu langsung ke Dalam Perjalanan (harus ditolak)
        $resJump = $this->actingAs($this->pengantarUser)
            ->post(route('pengantar.tugas.item.status', $item), [
                'status' => 'Dalam Perjalanan',
            ]);
        $resJump->assertSessionHas('error');
        $this->assertEquals('Menunggu', $item->fresh()->status);

        // 2. Transisi sah: Menunggu -> Diambil
        $res1 = $this->actingAs($this->pengantarUser)
            ->post(route('pengantar.tugas.item.status', $item), [
                'status' => 'Diambil',
            ]);
        $res1->assertSessionHas('success');
        $this->assertEquals('Diambil', $item->fresh()->status);

        // 3. Transisi sah: Diambil -> Dalam Perjalanan
        $res2 = $this->actingAs($this->pengantarUser)
            ->post(route('pengantar.tugas.item.status', $item), [
                'status' => 'Dalam Perjalanan',
            ]);
        $res2->assertSessionHas('success');
        $this->assertEquals('Dalam Perjalanan', $item->fresh()->status);

        // 4. Transisi sah: Dalam Perjalanan -> Diterima
        $res3 = $this->actingAs($this->pengantarUser)
            ->post(route('pengantar.tugas.item.status', $item), [
                'status' => 'Diterima',
            ]);
        $res3->assertSessionHas('success');
        $this->assertEquals('Diterima', $item->fresh()->status);
        $this->assertNotNull($item->fresh()->waktu_diterima);

        // Transaksi status menjadi 'Sudah Diambil' & tanggal_serah tercatat
        $trx->refresh();
        $this->assertEquals('Sudah Diambil', $trx->status_transaksi);
        $this->assertNotNull($trx->tanggal_serah);
    }

    public function test_delivery_failure_tracks_reasons_and_3_strikes_alert_rule_10(): void
    {
        $trx = $this->createSampleTransaksi($this->pelangganLengkap, 'Selesai', 'Lunas');

        $pengantaran = Pengantaran::create([
            'tanggal' => now(),
            'petugas_id' => $this->pengantarUser->id,
        ]);

        $item = ItemPengantaran::create([
            'pengantaran_id' => $pengantaran->id,
            'transaksi_id' => $trx->id,
            'status' => 'Dalam Perjalanan',
            'jumlah_gagal' => 2, // sudah 2x gagal sebelumnya
        ]);

        // Coba gagal tanpa alasan
        $resNoReason = $this->actingAs($this->pengantarUser)
            ->post(route('pengantar.tugas.item.status', $item), [
                'status' => 'Gagal',
                'alasan_gagal' => '',
            ]);
        $resNoReason->assertSessionHas('error');
        $this->assertEquals(2, $item->fresh()->jumlah_gagal);

        // Gagal dengan alasan -> mencapai percobaan ke-3 (alert sarankan ambil sendiri)
        $res3rdFail = $this->actingAs($this->pengantarUser)
            ->post(route('pengantar.tugas.item.status', $item), [
                'status' => 'Gagal',
                'alasan_gagal' => 'Penerima tidak ada di tempat dan nomor tidak aktif',
            ]);

        $res3rdFail->assertSessionHas('error'); // session has warning/error alert
        $item->refresh();
        $this->assertEquals('Gagal', $item->status);
        $this->assertEquals(3, $item->jumlah_gagal);
        $this->assertTrue($item->isMaxFailed());

        // Jadwalkan ulang
        $resJadwal = $this->actingAs($this->pengantarUser)
            ->post(route('pengantar.tugas.item.jadwal-ulang', $item), [
                'jadwal_ulang' => now()->addDays(2)->format('Y-m-d H:i:s'),
            ]);
        $resJadwal->assertSessionHas('success');
        $this->assertEquals('Menunggu', $item->fresh()->status);
        $this->assertNotNull($item->fresh()->jadwal_ulang);
    }

    public function test_delivery_handover_unpaid_order_with_berhak_bayar_setelah_ambil_rule_9(): void
    {
        // Pelanggan VIP berhak bayar setelah ambil, belum lunas
        $trxVIP = $this->createSampleTransaksi($this->pelangganVIP, 'Selesai', 'Belum Lunas');

        $pengantaran = Pengantaran::create([
            'tanggal' => now(),
            'petugas_id' => $this->pengantarUser->id,
        ]);

        $item = ItemPengantaran::create([
            'pengantaran_id' => $pengantaran->id,
            'transaksi_id' => $trxVIP->id,
            'status' => 'Dalam Perjalanan',
            'jumlah_gagal' => 0,
        ]);

        // Kurir serahkan pakaian tanpa pembayaran tunai langsung
        $res = $this->actingAs($this->pengantarUser)
            ->post(route('pengantar.tugas.item.status', $item), [
                'status' => 'Diterima',
            ]);

        $res->assertSessionHas('success');
        $trxVIP->refresh();

        // Status transaksi menjadi 'Sudah Diambil', dan status pembayaran menjadi 'Tertunda' (Rule 9)
        $this->assertEquals('Sudah Diambil', $trxVIP->status_transaksi);
        $this->assertEquals('Tertunda', $trxVIP->status_pembayaran);
    }

    public function test_delivery_handover_unpaid_order_without_privilege_rejected_unless_paid(): void
    {
        // Pelanggan reguler belum lunas, tidak punya hak bayar setelah ambil
        $trxReguler = $this->createSampleTransaksi($this->pelangganLengkap, 'Selesai', 'Belum Lunas');

        $pengantaran = Pengantaran::create([
            'tanggal' => now(),
            'petugas_id' => $this->pengantarUser->id,
        ]);

        $item = ItemPengantaran::create([
            'pengantaran_id' => $pengantaran->id,
            'transaksi_id' => $trxReguler->id,
            'status' => 'Dalam Perjalanan',
            'jumlah_gagal' => 0,
        ]);

        // Coba serah pakaian tanpa pembayaran
        $resReject = $this->actingAs($this->pengantarUser)
            ->post(route('pengantar.tugas.item.status', $item), [
                'status' => 'Diterima',
            ]);

        $resReject->assertSessionHas('error');
        $this->assertEquals('Selesai', $trxReguler->fresh()->status_transaksi);

        // Serah pakaian dengan pelunasan di tempat (COD)
        $resPaid = $this->actingAs($this->pengantarUser)
            ->post(route('pengantar.tugas.item.status', $item), [
                'status' => 'Diterima',
                'bayar_di_tempat' => 20000,
                'metode_pembayaran' => 'TUNAI',
            ]);

        $resPaid->assertSessionHas('success');
        $trxReguler->refresh();
        $this->assertEquals('Sudah Diambil', $trxReguler->status_transaksi);
        $this->assertEquals('Lunas', $trxReguler->status_pembayaran);
    }
}
