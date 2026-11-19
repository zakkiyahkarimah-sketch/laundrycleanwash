<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TahapLayanan extends Model
{
    use HasFactory;

    protected $table = 'tahap_layanan';

    protected $fillable = [
        'jenis_layanan_id',
        'nama_tahap',
        'urutan',
    ];

    protected $casts = [
        'urutan' => 'integer',
    ];

    public function jenisLayanan(): BelongsTo
    {
        return $this->belongsTo(JenisLayanan::class, 'jenis_layanan_id');
    }
}
