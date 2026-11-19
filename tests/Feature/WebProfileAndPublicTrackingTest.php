<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Pelanggan;
use App\Models\JenisLayanan;
use App\Models\TarifLayanan;
use App\Models\Transaksi;
use App\Models\DetailPakaian;
use Illuminate\Foundation\Testing\RefreshDatabase;

class WebProfileAndPublicTrackingTest extends TestCase
{
    use RefreshDatabase;

    protected Transaksi $transaksi;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed', ['--class' => 'UserSeeder']);
        $this->artisan('db:seed', ['--class' => 'LayananSeeder']);
        $this->artisan('db:seed', ['--class' => 'VoucherSeeder']);

        $pelanggan = Pelanggan::create([
            'nama' => 'Rina Wijaya',
            'no_telepon' => '081234567899',
            'alamat' => 'Jl. Pemuda No. 45, Surabaya',
            'berhak_bayar_setelah_ambil' => false,
        ]);

        $layanan = JenisLayanan::first();
        $tarif = TarifLayanan::where('jenis_layanan_id', $layanan->id)
            ->where('tingkat_kecepatan', 'REGULER')
            ->first();

        $admin = User::where('role', 'Admin')->first();

        $this->transaksi = Transaksi::create([
            'no_nota' => 'CW-20261119-001',
            'tanggal_terima' => now(),
            'pelanggan_id' => $pelanggan->id,
            'jenis_layanan_id' => $layanan->id,
            'tingkat_kecepatan' => 'REGULER',
            'berat_aktual' => 4.0,
            'jumlah_pakaian' => 10,
            'harga_satuan_tersimpan' => $tarif->harga,
            'total_biaya' => $tarif->harga * 4,
            'status_pembayaran' => 'Lunas',
            'status_transaksi' => 'Dicuci',
            'dibuat_oleh' => $admin->id,
        ]);

        DetailPakaian::create([
            'transaksi_id' => $this->transaksi->id,
            'nama_pakaian' => 'Kemeja Katun',
            'jumlah' => 10,
            'berat' => 4.0,
            'kondisi_awal' => 'Normal',
        ]);
    }

    public function test_landing_page_can_be_rendered_with_ui_elements(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('EXPRESS');
        $response->assertSee('FAST AND CLEAN');
        $response->assertSee('Timeless care for');
        $response->assertSee('every thread!');
        $response->assertSee('Advanced Fresh');
        $response->assertSee('Professional Touch');
        $response->assertSee('Customized Options');
        $response->assertSee('Superior Clean');
        $response->assertSee('Exceptional Quality');
        $response->assertSee('Process Made Simple');
        $response->assertSee('Collect Garments');
        $response->assertSee('Expert Cleaning');
        $response->assertSee('Deliver Freshness');
        $response->assertSee('Lacak Cucian Mandiri');
    }

    public function test_public_tracking_with_valid_order_shows_status_and_timeline(): void
    {
        $response = $this->post(route('lacak'), [
            'nota' => 'CW-20261119-001',
        ]);

        $response->assertRedirect(route('home', ['nota' => 'CW-20261119-001']) . '#lacak');

        $followResponse = $this->get(route('home', ['nota' => 'CW-20261119-001']));
        $followResponse->assertStatus(200);
        $followResponse->assertSee('CW-20261119-001');
        $followResponse->assertSee('Rina Wijaya');
        $followResponse->assertSee('Dicuci');
    }

    public function test_public_tracking_with_invalid_nota_shows_error(): void
    {
        $response = $this->post(route('lacak'), [
            'nota' => 'CW-INVALID-999',
        ]);

        $response->assertRedirect(route('home', ['nota' => 'CW-INVALID-999']) . '#lacak');
        $response->assertSessionHas('error');
    }

    public function test_system_has_strictly_four_staff_roles_and_no_customer_portal(): void
    {
        // 1. Check all users in database are strictly staff roles
        $users = User::all();
        $validRoles = ['Admin', 'Kasir', 'Produksi', 'Pengantar'];

        foreach ($users as $user) {
            $this->assertContains($user->role, $validRoles, "User {$user->username} has invalid role: {$user->role}");
        }

        // 2. Customer portal routes should not exist (404)
        $this->get('/pelanggan/dashboard')->assertStatus(404);
        $this->get('/pelanggan/pesanan')->assertStatus(404);
    }
}
