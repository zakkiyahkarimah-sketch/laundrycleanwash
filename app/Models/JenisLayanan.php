<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class JenisLayanan extends Model
{
    use HasFactory;

    protected $table = 'jenis_layanan';

    protected $fillable = [
        'nama',
        'metode_hitung',
        'satuan',
        'deskripsi',
    ];

    public function tarifLayanan(): HasMany
    {
        return $this->hasMany(TarifLayanan::class, 'jenis_layanan_id');
    }

    public function tahapLayanan(): HasMany
    {
        return $this->hasMany(TahapLayanan::class, 'jenis_layanan_id')->orderBy('urutan');
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'jenis_layanan_id');
    }

    public function getTarif(string $kecepatan = 'REGULER'): ?TarifLayanan
    {
        return $this->tarifLayanan()
            ->where('tingkat_kecepatan', $kecepatan)
            ->whereDate('berlaku_mulai', '<=', now())
            ->where(function ($q) {
                $q->whereNull('berlaku_sampai')
                  ->orWhereDate('berlaku_sampai', '>=', now());
            })
            ->latest('berlaku_mulai')
            ->first();
    }
}
