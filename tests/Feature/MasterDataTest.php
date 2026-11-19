<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Pelanggan;
use App\Models\JenisLayanan;
use App\Models\TarifLayanan;
use App\Models\TahapLayanan;
use App\Models\Voucher;
use Illuminate\Foundation\Testing\RefreshDatabase;

class MasterDataTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $kasir;
    protected User $pelangganUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed', ['--class' => 'UserSeeder']);
        $this->artisan('db:seed', ['--class' => 'LayananSeeder']);
        $this->artisan('db:seed', ['--class' => 'VoucherSeeder']);

        $this->admin = User::where('username', 'admin')->first();
        $this->kasir = User::where('username', 'kasir')->first();
        $this->pelangganUser = User::where('username', 'siti')->first();
    }

    public function test_admin_can_view_pelanggan_list(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.pelanggan.index'));
        $response->assertStatus(200);
        $response->assertSee('Siti Rahma');
        $response->assertSee('081234567890');
    }

    public function test_admin_can_create_pelanggan_with_valid_data(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.pelanggan.store'), [
            'nama' => 'Dewi Sartika',
            'no_telepon' => '082112345678',
            'alamat' => 'Jl. Dhoho No. 99, Kediri',
            'berhak_bayar_setelah_ambil' => '1',
        ]);

        $response->assertRedirect(route('admin.pelanggan.index'));
        $this->assertDatabaseHas('pelanggan', [
            'nama' => 'Dewi Sartika',
            'no_telepon' => '082112345678',
            'berhak_bayar_setelah_ambil' => true,
        ]);
    }

    public function test_duplicate_phone_number_is_rejected(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.pelanggan.store'), [
            'nama' => 'Pelanggan Duplikat',
            'no_telepon' => '081234567890', // Sudah dipakai Siti Rahma
            'alamat' => 'Alamat Sembarang',
        ]);

        $response->assertSessionHasErrors('no_telepon');
        $this->assertDatabaseMissing('pelanggan', [
            'nama' => 'Pelanggan Duplikat',
        ]);
    }

    public function test_admin_can_toggle_berhak_bayar_setelah_ambil(): void
    {
        $budi = Pelanggan::where('no_telepon', '081987654321')->first();
        $this->assertFalse($budi->berhak_bayar_setelah_ambil);

        $response = $this->actingAs($this->admin)->put(route('admin.pelanggan.update', $budi), [
            'nama' => $budi->nama,
            'no_telepon' => $budi->no_telepon,
            'alamat' => $budi->alamat,
            'berhak_bayar_setelah_ambil' => '1',
        ]);

        $response->assertRedirect(route('admin.pelanggan.index'));
        $this->assertTrue($budi->fresh()->berhak_bayar_setelah_ambil);
    }

    public function test_admin_can_create_jenis_layanan_with_default_tarif_and_tahap(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.layanan.store'), [
            'nama' => 'Cuci Karpet Spesial',
            'metode_hitung' => 'BERAT',
            'satuan' => 'kg',
            'deskripsi' => 'Pencucian karpet dengan mesin spinner bertekanan tinggi.',
            'harga_reguler' => 15000,
            'harga_express' => 25000,
        ]);

        $response->assertRedirect(route('admin.layanan.index'));
        $layanan = JenisLayanan::where('nama', 'Cuci Karpet Spesial')->first();
        $this->assertNotNull($layanan);
        $this->assertCount(2, $layanan->tarifLayanan);
        $this->assertCount(3, $layanan->tahapLayanan);
    }

    public function test_admin_can_add_custom_tarif_to_layanan(): void
    {
        $layanan = JenisLayanan::first();

        $response = $this->actingAs($this->admin)->post(route('admin.layanan.tarif.store', $layanan), [
            'tingkat_kecepatan' => 'EXPRESS',
            'harga' => 18000,
            'berlaku_mulai' => now()->toDateString(),
        ]);

        $response->assertRedirect(route('admin.layanan.index'));
        $this->assertDatabaseHas('tarif_layanan', [
            'jenis_layanan_id' => $layanan->id,
            'tingkat_kecepatan' => 'EXPRESS',
            'harga' => 18000,
        ]);
    }

    public function test_admin_can_add_custom_tahap_to_layanan(): void
    {
        $layanan = JenisLayanan::first();

        $response = $this->actingAs($this->admin)->post(route('admin.layanan.tahap.store', $layanan), [
            'nama_tahap' => 'Quality Control',
            'urutan' => 10,
        ]);

        $response->assertRedirect(route('admin.layanan.index'));
        $this->assertDatabaseHas('tahap_layanan', [
            'jenis_layanan_id' => $layanan->id,
            'nama_tahap' => 'Quality Control',
            'urutan' => 10,
        ]);
    }

    public function test_admin_can_create_voucher(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.vouchers.store'), [
            'nomor_voucher' => 'diskonbaru',
            'nilai_potongan' => 20000,
            'masa_berlaku' => now()->addMonth()->toDateString(),
        ]);

        $response->assertRedirect(route('admin.vouchers.index'));
        $this->assertDatabaseHas('voucher', [
            'nomor_voucher' => 'DISKONBARU',
            'nilai_potongan' => 20000,
            'status_penggunaan' => 'AKTIF',
        ]);
    }

    public function test_duplicate_voucher_number_is_rejected(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.vouchers.store'), [
            'nomor_voucher' => 'CLEAN2026', // Sudah ada
            'nilai_potongan' => 5000,
            'masa_berlaku' => now()->addMonth()->toDateString(),
        ]);

        $response->assertSessionHasErrors('nomor_voucher');
    }

    public function test_voucher_validation_rules(): void
    {
        $aktifValid = Voucher::where('nomor_voucher', 'CLEAN2026')->first();
        $this->assertTrue($aktifValid->isValid());

        $expired = Voucher::where('nomor_voucher', 'EXPIRED50')->first();
        $this->assertFalse($expired->isValid());

        $used = Voucher::where('nomor_voucher', 'USED10')->first();
        $this->assertFalse($used->isValid());
    }

    public function test_kasir_can_access_pelanggan_and_search_json(): void
    {
        $response = $this->actingAs($this->kasir)->get(route('kasir.pelanggan.index'));
        $response->assertStatus(200);

        $jsonResponse = $this->actingAs($this->kasir)->get(route('kasir.pelanggan.search.json', ['q' => 'Siti']));
        $jsonResponse->assertStatus(200);
        $jsonResponse->assertJsonFragment(['nama' => 'Siti Rahma']);
    }

    public function test_pelanggan_cannot_access_master_data(): void
    {
        $this->actingAs($this->pelangganUser)->get(route('admin.pelanggan.index'))->assertStatus(403);
        $this->actingAs($this->pelangganUser)->get(route('admin.layanan.index'))->assertStatus(403);
        $this->actingAs($this->pelangganUser)->get(route('admin.vouchers.index'))->assertStatus(403);
        $this->actingAs($this->pelangganUser)->get(route('kasir.pelanggan.index'))->assertStatus(403);
    }
}
