<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaporanKerusakan extends Model
{
    use HasFactory;

    protected $table = 'laporan_kerusakan';

    protected $fillable = [
        'transaksi_id',
        'detail_pakaian_id',
        'jenis_kejadian',
        'deskripsi',
        'nilai_kompensasi',
        'tanggal',
        'petugas_id',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
        'nilai_kompensasi' => 'integer',
    ];

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id');
    }

    public function detailPakaian(): BelongsTo
    {
        return $this->belongsTo(DetailPakaian::class, 'detail_pakaian_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}
