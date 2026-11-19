<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatStatusProduksi extends Model
{
    use HasFactory;

    protected $table = 'riwayat_status_produksi';

    protected $fillable = [
        'transaksi_id',
        'tahap_layanan_id',
        'nama_tahap',
        'waktu_ubah',
        'catatan',
        'petugas_id',
    ];

    protected $casts = [
        'waktu_ubah' => 'datetime',
    ];

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id');
    }

    public function tahapLayanan(): BelongsTo
    {
        return $this->belongsTo(TahapLayanan::class, 'tahap_layanan_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}
