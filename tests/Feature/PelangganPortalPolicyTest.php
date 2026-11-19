<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Pelanggan;
use App\Models\JenisLayanan;
use App\Models\TarifLayanan;
use App\Models\Transaksi;
use App\Models\DetailPakaian;
use App\Models\Voucher;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PelangganPortalPolicyTest extends TestCase
{
    use RefreshDatabase;

    protected User $userPelangganA;
    protected User $userPelangganB;
    protected Pelanggan $pelangganA;
    protected Pelanggan $pelangganB;
    protected User $kasirUser;
    protected JenisLayanan $layanan;
    protected Transaksi $transaksiA;
    protected Transaksi $transaksiB;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Pelanggan A & User A
        $this->pelangganA = Pelanggan::create([
            'nama' => 'Siti Rahma',
            'no_telepon' => '081234567890',
            'alamat' => 'Jl. Mawar No. 12, Surabaya',
            'berhak_bayar_setelah_ambil' => true,
        ]);

        $this->userPelangganA = User::create([
            'nama' => 'Siti Rahma',
            'username' => 'siti',
            'password' => 'siti123',
            'role' => 'Pelanggan',
            'pelanggan_id' => $this->pelangganA->id,
        ]);

        // 2. Pelanggan B & User B
        $this->pelangganB = Pelanggan::create([
            'nama' => 'Budi Santoso',
            'no_telepon' => '081298765432',
            'alamat' => 'Jl. Melati No. 5, Surabaya',
            'berhak_bayar_setelah_ambil' => false,
        ]);

        $this->userPelangganB = User::create([
            'nama' => 'Budi Santoso',
            'username' => 'budi',
            'password' => 'budi123',
            'role' => 'Pelanggan',
            'pelanggan_id' => $this->pelangganB->id,
        ]);

        // 3. Kasir & Layanan
        $this->kasirUser = User::create([
            'nama' => 'Kasir Demo',
            'username' => 'kasir',
            'password' => 'kasir123',
            'role' => 'Kasir',
        ]);

        $this->layanan = JenisLayanan::create([
            'nama' => 'Cuci Komplit',
            'metode_hitung' => 'BERAT',
            'satuan' => 'kg',
        ]);

        TarifLayanan::create([
            'jenis_layanan_id' => $this->layanan->id,
            'tingkat_kecepatan' => 'REGULER',
            'harga' => 7000,
            'berlaku_mulai' => now()->subDay(),
        ]);

        // 4. Transaksi Milik A
        $this->transaksiA = Transaksi::create([
            'no_nota' => 'CW-20261119-001',
            'tanggal_terima' => now()->subHours(5),
            'pelanggan_id' => $this->pelangganA->id,
            'jenis_layanan_id' => $this->layanan->id,
            'tingkat_kecepatan' => 'REGULER',
            'berat_aktual' => 3.0,
            'jumlah_pakaian' => 6,
            'harga_satuan_tersimpan' => 7000,
            'total_biaya' => 21000,
            'status_pembayaran' => 'Belum Lunas',
            'status_transaksi' => 'Dicuci',
            'dibuat_oleh' => $this->kasirUser->id,
        ]);

        DetailPakaian::create([
            'transaksi_id' => $this->transaksiA->id,
            'nama_pakaian' => 'Gamis Sutra',
            'jumlah' => 2,
            'berat' => 1.0,
            'kondisi_awal' => 'Normal',
        ]);

        // 5. Transaksi Milik B
        $this->transaksiB = Transaksi::create([
            'no_nota' => 'CW-20261119-002',
            'tanggal_terima' => now()->subHours(2),
            'pelanggan_id' => $this->pelangganB->id,
            'jenis_layanan_id' => $this->layanan->id,
            'tingkat_kecepatan' => 'REGULER',
            'berat_aktual' => 2.0,
            'jumlah_pakaian' => 4,
            'harga_satuan_tersimpan' => 7000,
            'total_biaya' => 14000,
            'status_pembayaran' => 'Lunas',
            'status_transaksi' => 'Selesai',
            'dibuat_oleh' => $this->kasirUser->id,
        ]);

        DetailPakaian::create([
            'transaksi_id' => $this->transaksiB->id,
            'nama_pakaian' => 'Kemeja Katun',
            'jumlah' => 4,
            'berat' => 2.0,
            'kondisi_awal' => 'Bersih',
        ]);
    }

    public function test_pelanggan_can_access_dashboard_and_orders(): void
    {
        $response = $this->actingAs($this->userPelangganA)->get(route('pelanggan.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Siti Rahma');
        $response->assertSee('CW-20261119-001');

        $responsePesanan = $this->actingAs($this->userPelangganA)->get(route('pelanggan.pesanan'));
        $responsePesanan->assertStatus(200);
        $responsePesanan->assertSee('CW-20261119-001');
        // Transaksi B tidak boleh muncul di daftar milik A
        $responsePesanan->assertDontSee('CW-20261119-002');
    }

    public function test_pelanggan_can_view_own_order_detail(): void
    {
        $response = $this->actingAs($this->userPelangganA)
            ->get(route('pelanggan.pesanan.show', $this->transaksiA));

        $response->assertStatus(200);
        $response->assertSee('CW-20261119-001');
        $response->assertSee('Gamis Sutra');
        $response->assertSee('Dicuci');
    }

    public function test_pelanggan_accessing_other_customer_order_returns_403_forbidden(): void
    {
        // Pelanggan A mencoba mengakses URL detail pesanan milik Pelanggan B
        $response = $this->actingAs($this->userPelangganA)
            ->get(route('pelanggan.pesanan.show', $this->transaksiB));

        // WAJIB menghasilkan HTTP 403 Forbidden
        $response->assertStatus(403);
    }

    public function test_pelanggan_b_accessing_order_of_pelanggan_a_returns_403_forbidden(): void
    {
        // Sebaliknya, Pelanggan B mencoba membuka pesanan milik Pelanggan A
        $response = $this->actingAs($this->userPelangganB)
            ->get(route('pelanggan.pesanan.show', $this->transaksiA));

        // WAJIB menghasilkan HTTP 403 Forbidden
        $response->assertStatus(403);
    }

    public function test_pelanggan_can_view_active_vouchers(): void
    {
        Voucher::create([
            'nomor_voucher' => 'DISKON15K',
            'nilai_potongan' => 15000,
            'masa_berlaku' => now()->addDays(10)->toDateString(),
            'status_penggunaan' => 'AKTIF',
        ]);

        $response = $this->actingAs($this->userPelangganA)->get(route('pelanggan.vouchers'));
        $response->assertStatus(200);
        $response->assertSee('DISKON15K');
        $response->assertSee('15.000');
    }

    public function test_unauthenticated_user_redirected_to_login(): void
    {
        $response = $this->get(route('pelanggan.dashboard'));
        $response->assertRedirect(route('login'));
    }
}
