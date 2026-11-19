<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerubahanTransaksi extends Model
{
    use HasFactory;

    protected $table = 'perubahan_transaksi';

    protected $fillable = [
        'transaksi_id',
        'jenis_perubahan',
        'nilai_lama',
        'nilai_baru',
        'selisih_biaya',
        'waktu',
        'petugas_id',
    ];

    protected $casts = [
        'selisih_biaya' => 'integer',
        'waktu' => 'datetime',
    ];

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}
