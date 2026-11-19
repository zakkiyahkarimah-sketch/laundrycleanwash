<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pelanggan Demo: Siti Rahma
        $pelangganSiti = Pelanggan::firstOrCreate(
            ['no_telepon' => '081234567890'],
            [
                'nama' => 'Siti Rahma',
                'alamat' => 'Jl. Merpati No. 12, Kediri',
                'berhak_bayar_setelah_ambil' => true,
            ]
        );

        // Pelanggan Demo Lainnya
        Pelanggan::firstOrCreate(
            ['no_telepon' => '081987654321'],
            [
                'nama' => 'Budi Santoso',
                'alamat' => 'Jl. Semeru No. 45, Kediri',
                'berhak_bayar_setelah_ambil' => false,
            ]
        );

        // Demo Users
        $users = [
            [
                'nama' => 'Administrator Pemilik',
                'username' => 'admin',
                'password' => Hash::make('admin123'),
                'role' => 'Admin',
                'pelanggan_id' => null,
            ],
            [
                'nama' => 'Ahmad Kasir',
                'username' => 'kasir',
                'password' => Hash::make('kasir123'),
                'role' => 'Kasir',
                'pelanggan_id' => null,
            ],
            [
                'nama' => 'Bambang Produksi',
                'username' => 'produksi',
                'password' => Hash::make('produksi123'),
                'role' => 'Produksi',
                'pelanggan_id' => null,
            ],
            [
                'nama' => 'Doni Pengantar',
                'username' => 'pengantar',
                'password' => Hash::make('pengantar123'),
                'role' => 'Pengantar',
                'pelanggan_id' => null,
            ],
            [
                'nama' => 'Siti Rahma',
                'username' => 'siti',
                'password' => Hash::make('siti123'),
                'role' => 'Pelanggan',
                'pelanggan_id' => $pelangganSiti->id,
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['username' => $userData['username']],
                $userData
            );
        }
    }
}
