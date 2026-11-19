<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Pelanggan;
use App\Models\JenisLayanan;
use App\Models\TarifLayanan;
use App\Models\Transaksi;
use App\Models\Pembayaran;
use App\Models\LaporanKerusakan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

class AdminRingkasanAndUserTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;
    protected User $kasirUser;
    protected User $pelangganUser;
    protected Pelanggan $pelanggan;
    protected JenisLayanan $layanan;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::create([
            'nama' => 'Pemilik Laundry',
            'username' => 'admin_bos',
            'password' => 'secret123',
            'role' => 'Admin',
        ]);

        $this->kasirUser = User::create([
            'nama' => 'Kasir Demo',
            'username' => 'kasir_demo',
            'password' => 'secret123',
            'role' => 'Kasir',
        ]);

        $this->pelanggan = Pelanggan::create([
            'nama' => 'Pelanggan Setia',
            'no_telepon' => '081233344455',
            'alamat' => 'Jl. Gubeng Kertajaya No. 10',
            'berhak_bayar_setelah_ambil' => false,
        ]);

        $this->pelangganUser = User::create([
            'nama' => 'User Pelanggan',
            'username' => 'cust_user',
            'password' => 'secret123',
            'role' => 'Pelanggan',
            'pelanggan_id' => $this->pelanggan->id,
        ]);

        $this->layanan = JenisLayanan::create([
            'nama' => 'Cuci Kilat',
            'metode_hitung' => 'BERAT',
            'satuan' => 'kg',
        ]);

        TarifLayanan::create([
            'jenis_layanan_id' => $this->layanan->id,
            'tingkat_kecepatan' => 'REGULER',
            'harga' => 10000,
            'berlaku_mulai' => now()->subDay(),
        ]);
    }

    public function test_admin_can_access_dashboard_with_financial_summaries(): void
    {
        // 1. Transaksi A: Rp 50.000, Lunas (bayar Rp 50.000)
        $tr1 = Transaksi::create([
            'no_nota' => 'CW-TEST-001',
            'tanggal_terima' => now(),
            'pelanggan_id' => $this->pelanggan->id,
            'jenis_layanan_id' => $this->layanan->id,
            'tingkat_kecepatan' => 'REGULER',
            'berat_aktual' => 5.0,
            'jumlah_pakaian' => 10,
            'harga_satuan_tersimpan' => 10000,
            'total_biaya' => 50000,
            'status_pembayaran' => 'Lunas',
            'status_transaksi' => 'Selesai',
            'dibuat_oleh' => $this->adminUser->id,
        ]);

        Pembayaran::create([
            'transaksi_id' => $tr1->id,
            'jumlah' => 50000,
            'tanggal_bayar' => now(),
            'jenis' => 'PELUNASAN',
            'metode_pembayaran' => 'TUNAI',
            'petugas_id' => $this->adminUser->id,
        ]);

        // 2. Transaksi B: Rp 30.000, DP Rp 10.000 (Piutang Rp 20.000)
        $tr2 = Transaksi::create([
            'no_nota' => 'CW-TEST-002',
            'tanggal_terima' => now(),
            'pelanggan_id' => $this->pelanggan->id,
            'jenis_layanan_id' => $this->layanan->id,
            'tingkat_kecepatan' => 'REGULER',
            'berat_aktual' => 3.0,
            'jumlah_pakaian' => 5,
            'harga_satuan_tersimpan' => 10000,
            'total_biaya' => 30000,
            'status_pembayaran' => 'Belum Lunas',
            'status_transaksi' => 'Dicuci',
            'dibuat_oleh' => $this->adminUser->id,
        ]);

        Pembayaran::create([
            'transaksi_id' => $tr2->id,
            'jumlah' => 10000,
            'tanggal_bayar' => now(),
            'jenis' => 'DP',
            'metode_pembayaran' => 'TUNAI',
            'petugas_id' => $this->adminUser->id,
        ]);

        // 3. Laporan Kerusakan pada Transaksi B: Kompensasi Rp 5.000
        LaporanKerusakan::create([
            'transaksi_id' => $tr2->id,
            'jenis_kejadian' => 'RUSAK',
            'deskripsi' => 'Kain robek',
            'nilai_kompensasi' => 5000,
            'tanggal' => now(),
            'petugas_id' => $this->adminUser->id,
        ]);

        $response = $this->actingAs($this->adminUser)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Ringkasan Finansial dan Operasional Usaha');

        // Uang Masuk: 50.000 + 10.000 = 60.000
        $response->assertSee('60.000');

        // Piutang: Total 30.000 - Dibayar 10.000 - Kompensasi 5.000 = 15.000
        $response->assertSee('15.000');

        // Kompensasi: 5.000
        $response->assertSee('5.000');
    }

    public function test_non_admin_cannot_access_admin_dashboard(): void
    {
        $responseKasir = $this->actingAs($this->kasirUser)->get(route('admin.dashboard'));
        $responseKasir->assertStatus(403);

        $responsePelanggan = $this->actingAs($this->pelangganUser)->get(route('admin.dashboard'));
        $responsePelanggan->assertStatus(403);
    }

    public function test_admin_can_manage_users_crud(): void
    {
        // 1. List Users
        $resList = $this->actingAs($this->adminUser)->get(route('admin.users.index'));
        $resList->assertStatus(200);
        $resList->assertSee('admin_bos');

        // 2. Create New User
        $resStore = $this->actingAs($this->adminUser)->post(route('admin.users.store'), [
            'nama' => 'Staf Baru Produksi',
            'username' => 'staf_prod_baru',
            'password' => 'password123',
            'role' => 'Produksi',
        ]);

        $resStore->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', [
            'username' => 'staf_prod_baru',
            'role' => 'Produksi',
        ]);

        $newUser = User::where('username', 'staf_prod_baru')->first();
        $this->assertTrue(Hash::check('password123', $newUser->password));

        // 3. Update User
        $resUpdate = $this->actingAs($this->adminUser)->put(route('admin.users.update', $newUser), [
            'nama' => 'Staf Produksi Senior',
            'username' => 'staf_prod_senior',
            'role' => 'Produksi',
        ]);

        $resUpdate->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', [
            'id' => $newUser->id,
            'nama' => 'Staf Produksi Senior',
            'username' => 'staf_prod_senior',
        ]);

        // 4. Admin cannot delete self
        $resDeleteSelf = $this->actingAs($this->adminUser)->delete(route('admin.users.destroy', $this->adminUser));
        $resDeleteSelf->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $this->adminUser->id]);

        // 5. Delete other user
        $resDelete = $this->actingAs($this->adminUser)->delete(route('admin.users.destroy', $newUser));
        $resDelete->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $newUser->id]);
    }
}
