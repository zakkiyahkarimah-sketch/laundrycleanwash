<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Pelanggan;
use App\Models\JenisLayanan;
use App\Models\Voucher;
use App\Models\Transaksi;
use App\Models\DetailPakaian;
use App\Models\RiwayatStatusProduksi;
use App\Models\Pembayaran;
use App\Models\LaporanKerusakan;
use App\Models\Pengantaran;
use App\Models\ItemPengantaran;

class TransaksiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('role', 'Admin')->first();
        $kasir = User::where('role', 'Kasir')->first();
        $produksi = User::where('role', 'Produksi')->first();
        $pengantar = User::where('role', 'Pengantar')->first();

        $siti = Pelanggan::where('nama', 'Siti Rahma')->first();
        $budi = Pelanggan::where('nama', 'Budi Santoso')->first();
        $citra = Pelanggan::where('nama', 'Citra Lestari')->first();

        $cuciKomplit = JenisLayanan::where('nama', 'Cuci Komplit')->first();
        $cuciKering = JenisLayanan::where('nama', 'Cuci Kering')->first();
        $setrikaSaja = JenisLayanan::where('nama', 'Setrika Saja')->first();
        $bedCover = JenisLayanan::where('nama', 'Bed Cover')->first();
        $jasFormal = JenisLayanan::where('nama', 'Jas / Blazer Formal')->first();

        $voucherUsed = Voucher::where('nomor_voucher', 'CLEAN10K')->first();

        // 1. Transaksi 1: Siti Rahma - Cuci Komplit (Status: Dicuci, DP 10.000, Pakai Voucher)
        if ($siti && $cuciKomplit) {
            $t1 = Transaksi::firstOrCreate(
                ['no_nota' => 'CW-20261119-001'],
                [
                    'tanggal_terima' => now()->subHours(6),
                    'pelanggan_id' => $siti->id,
                    'jenis_layanan_id' => $cuciKomplit->id,
                    'tingkat_kecepatan' => 'REGULER',
                    'berat_aktual' => 3.50,
                    'jumlah_pakaian' => 7,
                    'harga_satuan_tersimpan' => 7000,
                    'total_biaya' => 14500, // (3.5 * 7000 = 24.500) - voucher 10.000 = 14.500
                    'status_pembayaran' => 'Belum Lunas',
                    'status_transaksi' => 'Dicuci',
                    'catatan_khusus' => 'Baju putih dipisah dengan pakaian berwarna',
                    'voucher_id' => $voucherUsed?->id,
                    'dibuat_oleh' => $kasir->id,
                ]
            );

            DetailPakaian::firstOrCreate(
                ['transaksi_id' => $t1->id, 'nama_pakaian' => 'Kemeja Putih Kerja'],
                ['jumlah' => 3, 'berat' => 1.5, 'kondisi_awal' => 'Kerah sedikit bernoda minyak']
            );
            DetailPakaian::firstOrCreate(
                ['transaksi_id' => $t1->id, 'nama_pakaian' => 'Celana Katun'],
                ['jumlah' => 4, 'berat' => 2.0, 'kondisi_awal' => 'Baik / normal']
            );

            RiwayatStatusProduksi::firstOrCreate(
                ['transaksi_id' => $t1->id, 'nama_tahap' => 'Diterima'],
                ['waktu_ubah' => now()->subHours(6), 'catatan' => 'Diterima di kasir', 'petugas_id' => $kasir->id]
            );

            $tahapCuci = $cuciKomplit->tahapLayanan()->where('nama_tahap', 'Dicuci')->first();
            RiwayatStatusProduksi::firstOrCreate(
                ['transaksi_id' => $t1->id, 'nama_tahap' => 'Dicuci'],
                ['waktu_ubah' => now()->subHours(4), 'tahap_layanan_id' => $tahapCuci?->id, 'catatan' => 'Proses pencucian dengan deterjen wangi lavender', 'petugas_id' => $produksi->id]
            );

            Pembayaran::firstOrCreate(
                ['transaksi_id' => $t1->id, 'jumlah' => 10000],
                ['tanggal_bayar' => now()->subHours(6), 'jenis' => 'DP', 'metode_pembayaran' => 'TUNAI', 'petugas_id' => $kasir->id]
            );
        }

        // 2. Transaksi 2: Siti Rahma - Bed Cover EXPRESS (Status: Selesai, Bayar Tertunda, Dijadwalkan Antar)
        if ($siti && $bedCover) {
            $t2 = Transaksi::firstOrCreate(
                ['no_nota' => 'CW-20261119-002'],
                [
                    'tanggal_terima' => now()->subHours(10),
                    'pelanggan_id' => $siti->id,
                    'jenis_layanan_id' => $bedCover->id,
                    'tingkat_kecepatan' => 'EXPRESS',
                    'berat_aktual' => 4.00,
                    'jumlah_pakaian' => 2,
                    'harga_satuan_tersimpan' => 35000,
                    'total_biaya' => 70000,
                    'status_pembayaran' => 'Tertunda',
                    'status_transaksi' => 'Selesai',
                    'catatan_khusus' => 'Minta diantar sore ke rumah',
                    'dibuat_oleh' => $kasir->id,
                ]
            );

            DetailPakaian::firstOrCreate(
                ['transaksi_id' => $t2->id, 'nama_pakaian' => 'Bed Cover King Size Motif Bunga'],
                ['jumlah' => 1, 'berat' => 2.5, 'kondisi_awal' => 'Bersih standar']
            );
            DetailPakaian::firstOrCreate(
                ['transaksi_id' => $t2->id, 'nama_pakaian' => 'Bed Cover Single Biru'],
                ['jumlah' => 1, 'berat' => 1.5, 'kondisi_awal' => 'Normal']
            );

            RiwayatStatusProduksi::firstOrCreate(
                ['transaksi_id' => $t2->id, 'nama_tahap' => 'Diterima'],
                ['waktu_ubah' => now()->subHours(10), 'catatan' => 'Diterima di kasir', 'petugas_id' => $kasir->id]
            );
            RiwayatStatusProduksi::firstOrCreate(
                ['transaksi_id' => $t2->id, 'nama_tahap' => 'Selesai'],
                ['waktu_ubah' => now()->subHours(2), 'catatan' => 'Selesai disetrika dan dipacking rapat', 'petugas_id' => $produksi->id]
            );

            // Buat Pengantaran untuk Transaksi 2
            $pengantaran = Pengantaran::firstOrCreate(
                ['keterangan' => 'Rute Kloter Sore: Wilayah Surabaya Timur & Sukolilo'],
                [
                    'tanggal' => now()->subHour(),
                    'petugas_id' => $pengantar->id,
                ]
            );

            ItemPengantaran::firstOrCreate(
                ['pengantaran_id' => $pengantaran->id, 'transaksi_id' => $t2->id],
                [
                    'status' => 'Dalam Perjalanan',
                    'jumlah_gagal' => 0,
                ]
            );
        }

        // 3. Transaksi 3: Siti Rahma - Transaksi Selesai & Sudah Diambil
        if ($siti && $cuciKomplit) {
            $t3 = Transaksi::firstOrCreate(
                ['no_nota' => 'CW-20261118-001'],
                [
                    'tanggal_terima' => now()->subDays(2),
                    'pelanggan_id' => $siti->id,
                    'jenis_layanan_id' => $cuciKomplit->id,
                    'tingkat_kecepatan' => 'REGULER',
                    'berat_aktual' => 4.00,
                    'jumlah_pakaian' => 8,
                    'harga_satuan_tersimpan' => 7000,
                    'total_biaya' => 28000,
                    'status_pembayaran' => 'Lunas',
                    'status_transaksi' => 'Sudah Diambil',
                    'tanggal_serah' => now()->subDay(),
                    'dibuat_oleh' => $kasir->id,
                ]
            );

            DetailPakaian::firstOrCreate(
                ['transaksi_id' => $t3->id, 'nama_pakaian' => 'Pakaian Harian Mix'],
                ['jumlah' => 8, 'berat' => 4.0, 'kondisi_awal' => 'Normal']
            );

            Pembayaran::firstOrCreate(
                ['transaksi_id' => $t3->id, 'jumlah' => 28000],
                ['tanggal_bayar' => now()->subDay(), 'jenis' => 'PELUNASAN', 'metode_pembayaran' => 'QRIS', 'petugas_id' => $kasir->id]
            );
        }

        // 4. Transaksi 4: Budi Santoso - Jas Formal dengan Laporan Kerusakan & Kompensasi
        if ($budi && $jasFormal) {
            $t4 = Transaksi::firstOrCreate(
                ['no_nota' => 'CW-20261119-003'],
                [
                    'tanggal_terima' => now()->subHours(8),
                    'pelanggan_id' => $budi->id,
                    'jenis_layanan_id' => $jasFormal->id,
                    'tingkat_kecepatan' => 'REGULER',
                    'berat_aktual' => 1.00,
                    'jumlah_pakaian' => 1,
                    'harga_satuan_tersimpan' => 30000,
                    'total_biaya' => 30000,
                    'status_pembayaran' => 'Belum Lunas',
                    'status_transaksi' => 'Disetrika',
                    'dibuat_oleh' => $kasir->id,
                ]
            );

            $pakaianJas = DetailPakaian::firstOrCreate(
                ['transaksi_id' => $t4->id, 'nama_pakaian' => 'Jas Hitam Wool Formal'],
                ['jumlah' => 1, 'berat' => 1.0, 'kondisi_awal' => 'Kancing jas depan sedikit longgar']
            );

            // Catat laporan kerusakan kancing lepas, kompensasi 10.000 memotong tagihan
            LaporanKerusakan::firstOrCreate(
                ['transaksi_id' => $t4->id],
                [
                    'detail_pakaian_id' => $pakaianJas->id,
                    'jenis_kejadian' => 'RUSAK',
                    'deskripsi' => 'Kancing jas depan copot saat proses steam press. Dijahitkan kembali dan diberikan kompensasi diskon.',
                    'nilai_kompensasi' => 10000,
                    'tanggal' => now()->subHours(3),
                    'petugas_id' => $produksi->id,
                ]
            );
        }

        // 5. Transaksi 5: Citra Lestari - Dibatalkan
        if ($citra && $cuciKering) {
            $t5 = Transaksi::firstOrCreate(
                ['no_nota' => 'CW-20261119-004'],
                [
                    'tanggal_terima' => now()->subHours(5),
                    'pelanggan_id' => $citra->id,
                    'jenis_layanan_id' => $cuciKering->id,
                    'tingkat_kecepatan' => 'REGULER',
                    'berat_aktual' => 2.00,
                    'jumlah_pakaian' => 4,
                    'harga_satuan_tersimpan' => 5000,
                    'total_biaya' => 10000,
                    'status_pembayaran' => 'Belum Lunas',
                    'status_transaksi' => 'Dibatalkan',
                    'alasan_batal' => 'Pelanggan membatalkan pesanan karena mendadak dinas ke luar kota sebelum cucian sempat diproses.',
                    'dibuat_oleh' => $kasir->id,
                ]
            );

            DetailPakaian::firstOrCreate(
                ['transaksi_id' => $t5->id, 'nama_pakaian' => 'Pakaian Casual'],
                ['jumlah' => 4, 'berat' => 2.0, 'kondisi_awal' => 'Normal']
            );
        }
    }
}
