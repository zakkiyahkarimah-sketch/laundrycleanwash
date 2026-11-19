<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemPengantaran extends Model
{
    use HasFactory;

    protected $table = 'item_pengantaran';

    protected $fillable = [
        'pengantaran_id',
        'transaksi_id',
        'status',
        'alasan_gagal',
        'jadwal_ulang',
        'jumlah_gagal',
        'waktu_diterima',
    ];

    protected $casts = [
        'jadwal_ulang' => 'datetime',
        'waktu_diterima' => 'datetime',
        'jumlah_gagal' => 'integer',
    ];

    public function pengantaran(): BelongsTo
    {
        return $this->belongsTo(Pengantaran::class, 'pengantaran_id');
    }

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id');
    }

    public function isMaxFailed(): bool
    {
        return $this->jumlah_gagal >= 3;
    }

    public static function allowedNextStatuses(string $current): array
    {
        return match ($current) {
            'Menunggu' => ['Diambil'],
            'Diambil' => ['Dalam Perjalanan'],
            'Dalam Perjalanan' => ['Diterima', 'Gagal'],
            'Gagal' => ['Menunggu', 'Diambil'], // saat dijadwalkan ulang
            'Diterima' => [],
            default => [],
        };
    }
}
