<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';

    protected $fillable = [
        'no_nota',
        'tanggal_terima',
        'pelanggan_id',
        'jenis_layanan_id',
        'tingkat_kecepatan',
        'berat_aktual',
        'jumlah_pakaian',
        'harga_satuan_tersimpan',
        'total_biaya',
        'status_pembayaran',
        'status_transaksi',
        'catatan_khusus',
        'voucher_id',
        'alasan_batal',
        'tanggal_serah',
        'dibuat_oleh',
    ];

    protected $casts = [
        'tanggal_terima' => 'datetime',
        'tanggal_serah' => 'datetime',
        'berat_aktual' => 'decimal:2',
        'jumlah_pakaian' => 'integer',
        'harga_satuan_tersimpan' => 'integer',
        'total_biaya' => 'integer',
    ];

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    public function jenisLayanan(): BelongsTo
    {
        return $this->belongsTo(JenisLayanan::class, 'jenis_layanan_id');
    }

    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class, 'voucher_id');
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function detailPakaian(): HasMany
    {
        return $this->hasMany(DetailPakaian::class, 'transaksi_id');
    }

    public function riwayatStatusProduksi(): HasMany
    {
        return $this->hasMany(RiwayatStatusProduksi::class, 'transaksi_id')->latest('waktu_ubah');
    }

    public function perubahanTransaksi(): HasMany
    {
        return $this->hasMany(PerubahanTransaksi::class, 'transaksi_id')->latest('waktu');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'transaksi_id')->latest('tanggal_bayar');
    }

    public function laporanKerusakan(): HasMany
    {
        return $this->hasMany(LaporanKerusakan::class, 'transaksi_id');
    }

    public function itemPengantaran(): HasOne
    {
        return $this->hasOne(ItemPengantaran::class, 'transaksi_id')->latestOfMany();
    }

    public static function generateNoNota(): string
    {
        $today = now()->format('Ymd');
        $prefix = "CW-{$today}-";

        $last = self::where('no_nota', 'like', "{$prefix}%")
            ->orderBy('id', 'desc')
            ->first();

        if ($last) {
            $lastNumber = (int) substr($last->no_nota, -3);
            $newNumber = str_pad((string)($lastNumber + 1), 3, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '001';
        }

        return "{$prefix}{$newNumber}";
    }

    public function totalDibayar(): int
    {
        if (!Schema::hasTable('pembayaran')) {
            return 0;
        }

        return (int) $this->pembayaran()->sum('jumlah');
    }

    public function totalKompensasi(): int
    {
        if (!Schema::hasTable('laporan_kerusakan')) {
            return 0;
        }

        return (int) $this->laporanKerusakan()->sum('nilai_kompensasi');
    }

    public function hitungSisaTagihan(): int
    {
        $dibayar = $this->totalDibayar();
        $kompensasi = $this->totalKompensasi();
        $sisa = $this->total_biaya - $dibayar - $kompensasi;

        return max(0, $sisa);
    }

    public function kelebihanBayar(): int
    {
        $dibayar = $this->totalDibayar();
        $kompensasi = $this->totalKompensasi();
        $kewajiban = max(0, $this->total_biaya - $kompensasi);

        return $dibayar > $kewajiban ? ($dibayar - $kewajiban) : 0;
    }

    public function canCancel(): bool
    {
        return $this->status_transaksi === 'Diterima';
    }

    public function canHandover(): bool
    {
        return $this->status_transaksi === 'Selesai';
    }

    public function currentTahap(): ?TahapLayanan
    {
        $lastRiwayat = $this->riwayatStatusProduksi()
            ->whereNotNull('tahap_layanan_id')
            ->orderByDesc('id')
            ->first();

        return $lastRiwayat ? $lastRiwayat->tahapLayanan : null;
    }

    public function nextTahap(): ?TahapLayanan
    {
        if (in_array($this->status_transaksi, ['Selesai', 'Sudah Diambil', 'Dibatalkan'])) {
            return null;
        }

        $allTahap = $this->jenisLayanan->tahapLayanan()->orderBy('urutan')->get();
        if ($allTahap->isEmpty()) {
            return null;
        }

        $current = $this->currentTahap();
        if (!$current) {
            return $allTahap->first();
        }

        $currentIndex = $allTahap->search(fn($t) => $t->id === $current->id);
        if ($currentIndex === false) {
            return $allTahap->first();
        }

        if ($currentIndex + 1 < $allTahap->count()) {
            return $allTahap[$currentIndex + 1];
        }

        return null;
    }

    public function isAllTahapCompleted(): bool
    {
        return $this->status_transaksi === 'Selesai' || $this->status_transaksi === 'Sudah Diambil';
    }
}
