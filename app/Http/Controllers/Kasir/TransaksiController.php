<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Pelanggan;
use App\Models\JenisLayanan;
use App\Models\TarifLayanan;
use App\Models\Voucher;
use App\Models\DetailPakaian;
use App\Models\RiwayatStatusProduksi;
use App\Models\PerubahanTransaksi;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TransaksiController extends Controller
{
    public function index(Request $request): View
    {
        $query = Transaksi::with(['pelanggan', 'jenisLayanan', 'pembayaran'])
            ->latest('tanggal_terima');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('no_nota', 'like', "%{$search}%")
                  ->orWhereHas('pelanggan', function ($pq) use ($search) {
                      $pq->where('nama', 'like', "%{$search}%")
                         ->orWhere('no_telepon', 'like', "%{$search}%");
                  });
            });
        }

        if ($status = $request->input('status_transaksi')) {
            $query->where('status_transaksi', $status);
        }

        if ($bayar = $request->input('status_pembayaran')) {
            $query->where('status_pembayaran', $bayar);
        }

        $transaksi = $query->paginate(15)->withQueryString();

        return view('kasir.transaksi.index', compact('transaksi'));
    }

    public function create(): View
    {
        $pelanggan = Pelanggan::orderBy('nama')->get();
        $layanan = JenisLayanan::with('tarifLayanan')->get();

        return view('kasir.transaksi.create', compact('pelanggan', 'layanan'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'pelanggan_id' => ['required', 'exists:pelanggan,id'],
            'jenis_layanan_id' => ['required', 'exists:jenis_layanan,id'],
            'tingkat_kecepatan' => ['required', 'in:REGULER,EXPRESS'],
            'berat_aktual' => ['nullable', 'numeric', 'min:0'],
            'jumlah_pakaian' => ['nullable', 'integer', 'min:0'],
            'catatan_khusus' => ['nullable', 'string'],
            'kode_voucher' => ['nullable', 'string'],
            'uang_muka' => ['nullable', 'integer', 'min:0'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.nama_pakaian' => ['required', 'string', 'max:100'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
            'items.*.kondisi_awal' => ['nullable', 'string'],
        ], [
            'pelanggan_id.required' => 'Pilih data pelanggan.',
            'jenis_layanan_id.required' => 'Pilih jenis layanan.',
            'items.required' => 'Minimal satu rincian pakaian wajib dicatat.',
            'items.min' => 'Minimal satu rincian pakaian wajib dicatat.',
            'items.*.nama_pakaian.required' => 'Nama pakaian wajib diisi.',
            'items.*.jumlah.required' => 'Jumlah pakaian wajib diisi.',
        ]);

        $layanan = JenisLayanan::findOrFail($validated['jenis_layanan_id']);

        // Aturan Bisnis 2: Berat/jumlah harus > 0
        $berat = (float) ($validated['berat_aktual'] ?? 0);
        $jumlah = (int) ($validated['jumlah_pakaian'] ?? 0);

        if ($layanan->metode_hitung === 'BERAT' && $berat <= 0) {
            return back()->withErrors(['berat_aktual' => 'Berat cucian harus lebih besar dari 0 kg.'])->withInput();
        }

        if ($layanan->metode_hitung === 'JUMLAH' && $jumlah <= 0) {
            return back()->withErrors(['jumlah_pakaian' => 'Jumlah pakaian harus lebih besar dari 0 pcs.'])->withInput();
        }

        // Ambil tarif berlaku
        $tarif = $layanan->getTarif($validated['tingkat_kecepatan']);
        if (!$tarif) {
            return back()->withErrors(['tingkat_kecepatan' => 'Tarif untuk kecepatan ini belum ditentukan.'])->withInput();
        }

        $hargaSatuan = $tarif->harga;

        // Hitung Subtotal Kotor
        $subtotal = $layanan->metode_hitung === 'BERAT'
            ? (int) round($hargaSatuan * $berat)
            : (int) ($hargaSatuan * $jumlah);

        // Validasi Voucher (Aturan Bisnis 3)
        $voucher = null;
        $potonganVoucher = 0;
        if (!empty($validated['kode_voucher'])) {
            $voucher = Voucher::where('nomor_voucher', strtoupper(trim($validated['kode_voucher'])))->first();

            if (!$voucher) {
                return back()->withErrors(['kode_voucher' => 'Kode voucher tidak ditemukan.'])->withInput();
            }

            if (!$voucher->isValid()) {
                return back()->withErrors(['kode_voucher' => 'Voucher tidak valid atau sudah kedaluwarsa.'])->withInput();
            }

            $potonganVoucher = $voucher->nilai_potongan;
        }

        // Aturan Bisnis 1: Biaya = harga satuan x kuantitas - potongan; tidak boleh negatif
        $totalBiaya = max(0, $subtotal - $potonganVoucher);
        $uangMuka = (int) ($validated['uang_muka'] ?? 0);

        // Eksekusi Atomic DB Transaction
        $transaksi = DB::transaction(function () use (
            $validated,
            $layanan,
            $berat,
            $jumlah,
            $hargaSatuan,
            $totalBiaya,
            $voucher,
            $uangMuka
        ) {
            // Jika pakai voucher, ubah status menjadi SUDAH_DIGUNAKAN
            if ($voucher) {
                $voucher->update(['status_penggunaan' => 'SUDAH_DIGUNAKAN']);
            }

            // Tentukan status pembayaran awal berdasarkan DP
            $statusPembayaran = ($uangMuka >= $totalBiaya && $totalBiaya > 0) ? 'Lunas' : 'Belum Lunas';

            $transaksi = Transaksi::create([
                'no_nota' => Transaksi::generateNoNota(),
                'tanggal_terima' => now(),
                'pelanggan_id' => $validated['pelanggan_id'],
                'jenis_layanan_id' => $layanan->id,
                'tingkat_kecepatan' => $validated['tingkat_kecepatan'],
                'berat_aktual' => $berat,
                'jumlah_pakaian' => $jumlah > 0 ? $jumlah : collect($validated['items'])->sum('jumlah'),
                'harga_satuan_tersimpan' => $hargaSatuan,
                'total_biaya' => $totalBiaya,
                'status_pembayaran' => $statusPembayaran,
                'status_transaksi' => 'Diterima',
                'catatan_khusus' => $validated['catatan_khusus'] ?? null,
                'voucher_id' => $voucher?->id,
                'dibuat_oleh' => Auth::id() ?? 1,
            ]);

            // Simpan Detail Pakaian
            foreach ($validated['items'] as $item) {
                $transaksi->detailPakaian()->create([
                    'nama_pakaian' => $item['nama_pakaian'],
                    'jumlah' => $item['jumlah'],
                    'kondisi_awal' => $item['kondisi_awal'] ?? null,
                ]);
            }

            // Catat Riwayat Status Produksi Awal
            $transaksi->riwayatStatusProduksi()->create([
                'nama_tahap' => 'Diterima',
                'waktu_ubah' => now(),
                'catatan' => 'Pakaian diterima di kasir',
                'petugas_id' => Auth::id() ?? 1,
            ]);

            // Catat Pembayaran DP jika ada
            if ($uangMuka > 0) {
                Pembayaran::create([
                    'transaksi_id' => $transaksi->id,
                    'jumlah' => $uangMuka,
                    'tanggal_bayar' => now(),
                    'jenis' => 'DP',
                    'metode_pembayaran' => 'TUNAI',
                    'catatan' => 'Uang muka saat pendaftaran nota',
                    'petugas_id' => Auth::id() ?? 1,
                ]);
            }

            return $transaksi;
        });

        return redirect()->route('kasir.transaksi.show', $transaksi)
            ->with('success', 'Transaksi berhasil disimpan. Nomor Nota: ' . $transaksi->no_nota);
    }

    public function show(Transaksi $transaksi): View
    {
        $transaksi->load([
            'pelanggan',
            'jenisLayanan.tahapLayanan',
            'voucher',
            'pembuat',
            'detailPakaian',
            'riwayatStatusProduksi.petugas',
            'riwayatStatusProduksi.tahapLayanan',
            'perubahanTransaksi.petugas',
            'pembayaran.petugas',
            'laporanKerusakan.petugas',
            'itemPengantaran',
        ]);

        return view('kasir.transaksi.show', compact('transaksi'));
    }

    public function printNota(Transaksi $transaksi): View
    {
        $transaksi->load(['pelanggan', 'jenisLayanan', 'voucher', 'detailPakaian', 'pembayaran', 'pembuat']);

        return view('kasir.transaksi.print-nota', compact('transaksi'));
    }

    public function batalkan(Request $request, Transaksi $transaksi): RedirectResponse
    {
        $request->validate([
            'alasan_batal' => ['required', 'string', 'min:5'],
        ], [
            'alasan_batal.required' => 'Alasan pembatalan wajib diisi.',
            'alasan_batal.min' => 'Alasan pembatalan minimal 5 karakter.',
        ]);

        // Aturan Bisnis 5: Pembatalan hanya boleh saat status Diterima (belum diproses produksi).
        if ($transaksi->status_transaksi !== 'Diterima') {
            return back()->with('error', 'Transaksi tidak dapat dibatalkan karena sudah masuk ke tahap produksi (' . $transaksi->status_transaksi . ').');
        }

        DB::transaction(function () use ($transaksi, $request) {
            $transaksi->update([
                'status_transaksi' => 'Dibatalkan',
                'alasan_batal' => $request->alasan_batal,
            ]);

            // Jika ada voucher yang dipakai dan masih berlaku, kembalikan ke AKTIF
            if ($transaksi->voucher && Carbon::parse($transaksi->voucher->masa_berlaku)->endOfDay()->isFuture()) {
                $transaksi->voucher->update(['status_penggunaan' => 'AKTIF']);
            }

            // Catat riwayat
            $transaksi->riwayatStatusProduksi()->create([
                'nama_tahap' => 'Dibatalkan',
                'waktu_ubah' => now(),
                'catatan' => 'Dibatalkan oleh kasir: ' . $request->alasan_batal,
                'petugas_id' => Auth::id() ?? 1,
            ]);
        });

        return redirect()->route('kasir.transaksi.show', $transaksi)
            ->with('success', 'Transaksi nota ' . $transaksi->no_nota . ' berhasil dibatalkan.');
    }

    public function formRevisi(Transaksi $transaksi): View
    {
        // Revisi diizinkan sebelum pakaian selesai atau diambil
        if (in_array($transaksi->status_transaksi, ['Sudah Diambil', 'Dibatalkan'])) {
            abort(403, 'Transaksi yang sudah diambil atau dibatalkan tidak dapat direvisi.');
        }

        $layanan = JenisLayanan::with('tarifLayanan')->get();

        return view('kasir.transaksi.revisi', compact('transaksi', 'layanan'));
    }

    public function simpanRevisi(Request $request, Transaksi $transaksi): RedirectResponse
    {
        $request->validate([
            'jenis_perubahan' => ['required', 'in:BERAT,LAYANAN'],
            'berat_baru' => ['nullable', 'numeric', 'min:0.1'],
            'jenis_layanan_id_baru' => ['nullable', 'exists:jenis_layanan,id'],
            'tingkat_kecepatan_baru' => ['nullable', 'in:REGULER,EXPRESS'],
        ]);

        if (in_array($transaksi->status_transaksi, ['Sudah Diambil', 'Dibatalkan'])) {
            return back()->with('error', 'Transaksi tidak dapat direvisi.');
        }

        DB::transaction(function () use ($request, $transaksi) {
            $totalLama = $transaksi->total_biaya;
            $jenisPerubahan = $request->jenis_perubahan;

            if ($jenisPerubahan === 'BERAT') {
                $beratBaru = (float) $request->berat_baru;
                $beratLama = (float) $transaksi->berat_aktual;

                $hargaSatuan = $transaksi->harga_satuan_tersimpan;
                $subtotalBaru = (int) round($hargaSatuan * $beratBaru);

                $potongan = $transaksi->voucher ? $transaksi->voucher->nilai_potongan : 0;
                $totalBaru = max(0, $subtotalBaru - $potongan);
                $selisih = $totalBaru - $totalLama;

                $transaksi->update([
                    'berat_aktual' => $beratBaru,
                    'total_biaya' => $totalBaru,
                ]);

                PerubahanTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'jenis_perubahan' => 'BERAT',
                    'nilai_lama' => "{$beratLama} kg",
                    'nilai_baru' => "{$beratBaru} kg",
                    'selisih_biaya' => $selisih,
                    'waktu' => now(),
                    'petugas_id' => Auth::id() ?? 1,
                ]);
            } else {
                // Perubahan Layanan
                $layananBaru = JenisLayanan::findOrFail($request->jenis_layanan_id_baru);
                $kecepatanBaru = $request->tingkat_kecepatan_baru ?: $transaksi->tingkat_kecepatan;
                $tarifBaru = $layananBaru->getTarif($kecepatanBaru);

                if (!$tarifBaru) {
                    throw new \Exception('Tarif layanan baru tidak ditemukan.');
                }

                $hargaSatuanBaru = $tarifBaru->harga;
                $kuantitas = $layananBaru->metode_hitung === 'BERAT' ? $transaksi->berat_aktual : $transaksi->jumlah_pakaian;
                $subtotalBaru = (int) round($hargaSatuanBaru * $kuantitas);

                $potongan = $transaksi->voucher ? $transaksi->voucher->nilai_potongan : 0;
                $totalBaru = max(0, $subtotalBaru - $potongan);
                $selisih = $totalBaru - $totalLama;

                $nilaiLama = "{$transaksi->jenisLayanan->nama} ({$transaksi->tingkat_kecepatan})";
                $nilaiBaru = "{$layananBaru->nama} ({$kecepatanBaru})";

                $transaksi->update([
                    'jenis_layanan_id' => $layananBaru->id,
                    'tingkat_kecepatan' => $kecepatanBaru,
                    'harga_satuan_tersimpan' => $hargaSatuanBaru,
                    'total_biaya' => $totalBaru,
                ]);

                PerubahanTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'jenis_perubahan' => 'LAYANAN',
                    'nilai_lama' => $nilaiLama,
                    'nilai_baru' => $nilaiBaru,
                    'selisih_biaya' => $selisih,
                    'waktu' => now(),
                    'petugas_id' => Auth::id() ?? 1,
                ]);
            }

            // Evaluasi ulang status pembayaran setelah revisi
            $totalBayar = $transaksi->totalDibayar();
            $totalKompensasi = $transaksi->totalKompensasi();
            if ($totalBayar + $totalKompensasi >= $transaksi->total_biaya) {
                $transaksi->update(['status_pembayaran' => 'Lunas']);
            } else {
                $transaksi->update(['status_pembayaran' => 'Belum Lunas']);
            }
        });

        return redirect()->route('kasir.transaksi.show', $transaksi)
            ->with('success', 'Revisi transaksi berhasil diterapkan dan biaya telah dihitung ulang.');
    }

    public function serahPakaian(Request $request, Transaksi $transaksi): RedirectResponse
    {
        // Aturan Bisnis 9: Serah pakaian hanya untuk status Selesai.
        if ($transaksi->status_transaksi !== 'Selesai') {
            return back()->with('error', 'Pakaian belum dapat diserahkan karena status cucian belum "Selesai" (saat ini: ' . $transaksi->status_transaksi . ').');
        }

        $sisaTagihan = $transaksi->hitungSisaTagihan();

        if ($sisaTagihan > 0) {
            // Cek apakah pelanggan berhak bayar setelah ambil
            if ($transaksi->pelanggan->berhak_bayar_setelah_ambil) {
                $transaksi->update([
                    'status_pembayaran' => 'Tertunda',
                    'status_transaksi' => 'Sudah Diambil',
                    'tanggal_serah' => now(),
                ]);

                $transaksi->riwayatStatusProduksi()->create([
                    'nama_tahap' => 'Sudah Diambil',
                    'waktu_ubah' => now(),
                    'catatan' => 'Pakaian diserahkan kepada pelanggan (Pembayaran Tertunda sesuai hak pelanggan)',
                    'petugas_id' => Auth::id() ?? 1,
                ]);

                return redirect()->route('kasir.transaksi.show', $transaksi)
                    ->with('success', 'Pakaian telah diserahkan. Status pembayaran tercatat sebagai TERTUNDA sesuai hak pelanggan.');
            } else {
                return back()->with('error', 'Penyerahan ditolak! Tagihan belum lunas (sisa Rp ' . number_format($sisaTagihan, 0, ',', '.') . ') dan pelanggan tidak memiliki hak bayar setelah ambil.');
            }
        }

        // Jika sudah lunas
        $transaksi->update([
            'status_transaksi' => 'Sudah Diambil',
            'tanggal_serah' => now(),
        ]);

        $transaksi->riwayatStatusProduksi()->create([
            'nama_tahap' => 'Sudah Diambil',
            'waktu_ubah' => now(),
            'catatan' => 'Pakaian diserahkan kepada pelanggan (Lunas)',
            'petugas_id' => Auth::id() ?? 1,
        ]);

        return redirect()->route('kasir.transaksi.show', $transaksi)
            ->with('success', 'Pakaian telah berhasil diserahkan kepada pelanggan.');
    }
}
