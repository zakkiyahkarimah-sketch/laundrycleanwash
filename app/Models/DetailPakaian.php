<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DetailPakaian extends Model
{
    use HasFactory;

    protected $table = 'detail_pakaian';

    protected $fillable = [
        'transaksi_id',
        'nama_pakaian',
        'jumlah',
        'berat',
        'kondisi_awal',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'berat' => 'decimal:2',
    ];

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id');
    }

    public function laporanKerusakan(): HasMany
    {
        return $this->hasMany(LaporanKerusakan::class, 'detail_pakaian_id');
    }
}
