<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TarifLayanan extends Model
{
    use HasFactory;

    protected $table = 'tarif_layanan';

    protected $fillable = [
        'jenis_layanan_id',
        'tingkat_kecepatan',
        'harga',
        'berlaku_mulai',
        'berlaku_sampai',
    ];

    protected $casts = [
        'harga' => 'integer',
        'berlaku_mulai' => 'date',
        'berlaku_sampai' => 'date',
    ];

    public function jenisLayanan(): BelongsTo
    {
        return $this->belongsTo(JenisLayanan::class, 'jenis_layanan_id');
    }
}
