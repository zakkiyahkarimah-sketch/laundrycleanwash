<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JenisLayanan;
use App\Models\TarifLayanan;
use App\Models\TahapLayanan;

class LayananSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $layananList = [
            [
                'nama' => 'Cuci Komplit',
                'metode_hitung' => 'BERAT',
                'satuan' => 'kg',
                'deskripsi' => 'Layanan lengkap cuci, pengeringan, dan setrika rapi wangi.',
                'tarif' => [
                    ['tingkat_kecepatan' => 'REGULER', 'harga' => 7000],
                    ['tingkat_kecepatan' => 'EXPRESS', 'harga' => 12000],
                ],
                'tahap' => ['Dicuci', 'Dikeringkan', 'Disetrika'],
            ],
            [
                'nama' => 'Cuci Kering',
                'metode_hitung' => 'BERAT',
                'satuan' => 'kg',
                'deskripsi' => 'Cuci dan pengeringan higienis tanpa setrika, cocok untuk pakaian harian dan sprei.',
                'tarif' => [
                    ['tingkat_kecepatan' => 'REGULER', 'harga' => 5000],
                    ['tingkat_kecepatan' => 'EXPRESS', 'harga' => 8000],
                ],
                'tahap' => ['Dicuci', 'Dikeringkan'],
            ],
            [
                'nama' => 'Setrika Saja',
                'metode_hitung' => 'BERAT',
                'satuan' => 'kg',
                'deskripsi' => 'Penyetrikaan uap presisi dan pelipatan rapi berserat halus.',
                'tarif' => [
                    ['tingkat_kecepatan' => 'REGULER', 'harga' => 4000],
                    ['tingkat_kecepatan' => 'EXPRESS', 'harga' => 7000],
                ],
                'tahap' => ['Disetrika'],
            ],
            [
                'nama' => 'Bed Cover',
                'metode_hitung' => 'JUMLAH',
                'satuan' => 'pcs',
                'deskripsi' => 'Pencucian khusus selimut tebal dan bed cover menggunakan deterjen anti-bakteri.',
                'tarif' => [
                    ['tingkat_kecepatan' => 'REGULER', 'harga' => 25000],
                    ['tingkat_kecepatan' => 'EXPRESS', 'harga' => 35000],
                ],
                'tahap' => ['Dicuci', 'Dikeringkan', 'Disetrika'],
            ],
            [
                'nama' => 'Jas / Blazer Formal',
                'metode_hitung' => 'JUMLAH',
                'satuan' => 'pcs',
                'deskripsi' => 'Perawatan dry clean dan steam press profesional menjaga bentuk kain jas.',
                'tarif' => [
                    ['tingkat_kecepatan' => 'REGULER', 'harga' => 30000],
                    ['tingkat_kecepatan' => 'EXPRESS', 'harga' => 45000],
                ],
                'tahap' => ['Dry Cleaning', 'Finishing & Steam Press'],
            ],
        ];

        foreach ($layananList as $data) {
            $layanan = JenisLayanan::firstOrCreate(
                ['nama' => $data['nama']],
                [
                    'metode_hitung' => $data['metode_hitung'],
                    'satuan' => $data['satuan'],
                    'deskripsi' => $data['deskripsi'],
                ]
            );

            // Seed Tarif
            foreach ($data['tarif'] as $t) {
                TarifLayanan::firstOrCreate(
                    [
                        'jenis_layanan_id' => $layanan->id,
                        'tingkat_kecepatan' => $t['tingkat_kecepatan'],
                    ],
                    [
                        'harga' => $t['harga'],
                        'berlaku_mulai' => now()->toDateString(),
                    ]
                );
            }

            // Seed Tahap
            foreach ($data['tahap'] as $idx => $namaTahap) {
                TahapLayanan::firstOrCreate(
                    [
                        'jenis_layanan_id' => $layanan->id,
                        'urutan' => $idx + 1,
                    ],
                    [
                        'nama_tahap' => $namaTahap,
                    ]
                );
            }
        }
    }
}
