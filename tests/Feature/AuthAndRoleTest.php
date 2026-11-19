<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Pelanggan;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed', ['--class' => 'UserSeeder']);
    }

    public function test_login_page_can_be_rendered(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('CleanWash');
        $response->assertSee('Masuk ke Akun Anda');
    }

    public function test_admin_can_login_and_is_redirected_to_admin_dashboard(): void
    {
        $response = $this->post('/login', [
            'username' => 'admin',
            'password' => 'admin123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
        /** @var User $user */
        $user = auth()->user();
        $this->assertEquals('Admin', $user->role);
    }

    public function test_kasir_can_login_and_is_redirected_to_kasir_transaksi(): void
    {
        $response = $this->post('/login', [
            'username' => 'kasir',
            'password' => 'kasir123',
        ]);

        $response->assertRedirect(route('kasir.transaksi.index'));
        $this->assertAuthenticated();
        /** @var User $user */
        $user = auth()->user();
        $this->assertEquals('Kasir', $user->role);
    }

    public function test_produksi_can_login_and_is_redirected_to_produksi_antrean(): void
    {
        $response = $this->post('/login', [
            'username' => 'produksi',
            'password' => 'produksi123',
        ]);

        $response->assertRedirect(route('produksi.antrean'));
        $this->assertAuthenticated();
        /** @var User $user */
        $user = auth()->user();
        $this->assertEquals('Produksi', $user->role);
    }

    public function test_pengantar_can_login_and_is_redirected_to_pengantar_tugas(): void
    {
        $response = $this->post('/login', [
            'username' => 'pengantar',
            'password' => 'pengantar123',
        ]);

        $response->assertRedirect(route('pengantar.tugas.index'));
        $this->assertAuthenticated();
        /** @var User $user */
        $user = auth()->user();
        $this->assertEquals('Pengantar', $user->role);
    }

    public function test_pelanggan_can_login_and_is_redirected_to_pelanggan_dashboard(): void
    {
        $response = $this->post('/login', [
            'username' => 'siti',
            'password' => 'siti123',
        ]);

        $response->assertRedirect(route('pelanggan.dashboard'));
        $this->assertAuthenticated();
        /** @var User $user */
        $user = auth()->user();
        $this->assertEquals('Pelanggan', $user->role);
        $this->assertNotNull($user->pelanggan_id);
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        $response = $this->from('/login')->post('/login', [
            'username' => 'admin',
            'password' => 'wrongpassword',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_user_can_logout(): void
    {
        $admin = User::where('username', 'admin')->first();

        $response = $this->actingAs($admin)->post('/logout');

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_kasir_cannot_access_admin_dashboard(): void
    {
        $kasir = User::where('username', 'kasir')->first();

        $response = $this->actingAs($kasir)->get('/admin/dashboard');

        $response->assertStatus(403);
    }

    public function test_pelanggan_cannot_access_admin_or_kasir_routes(): void
    {
        $pelanggan = User::where('username', 'siti')->first();

        $this->actingAs($pelanggan)->get('/admin/dashboard')->assertStatus(403);
        $this->actingAs($pelanggan)->get('/kasir/transaksi')->assertStatus(403);
        $this->actingAs($pelanggan)->get('/produksi/antrean')->assertStatus(403);
        $this->actingAs($pelanggan)->get('/pengantar/tugas')->assertStatus(403);
    }

    public function test_unauthenticated_user_redirected_to_login(): void
    {
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
        $this->get('/kasir/transaksi')->assertRedirect(route('login'));
        $this->get('/produksi/antrean')->assertRedirect(route('login'));
        $this->get('/pengantar/tugas')->assertRedirect(route('login'));
        $this->get('/pelanggan/dashboard')->assertRedirect(route('login'));
    }
}
