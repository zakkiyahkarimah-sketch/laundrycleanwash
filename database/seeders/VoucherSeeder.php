<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Voucher;

class VoucherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vouchers = [
            [
                'nomor_voucher' => 'CLEAN2026',
                'nilai_potongan' => 10000,
                'masa_berlaku' => now()->addYear()->toDateString(),
                'status_penggunaan' => 'AKTIF',
            ],
            [
                'nomor_voucher' => 'EXPIRED50',
                'nilai_potongan' => 50000,
                'masa_berlaku' => now()->subMonth()->toDateString(),
                'status_penggunaan' => 'AKTIF', // Kedaluwarsa
            ],
            [
                'nomor_voucher' => 'PROMOHEMAT',
                'nilai_potongan' => 15000,
                'masa_berlaku' => now()->addMonths(6)->toDateString(),
                'status_penggunaan' => 'AKTIF',
            ],
            [
                'nomor_voucher' => 'USED10',
                'nilai_potongan' => 10000,
                'masa_berlaku' => now()->addMonths(3)->toDateString(),
                'status_penggunaan' => 'SUDAH_DIGUNAKAN',
            ],
        ];

        foreach ($vouchers as $v) {
            Voucher::updateOrCreate(
                ['nomor_voucher' => $v['nomor_voucher']],
                $v
            );
        }
    }
}
