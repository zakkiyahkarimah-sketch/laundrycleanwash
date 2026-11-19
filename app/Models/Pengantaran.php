<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengantaran extends Model
{
    use HasFactory;

    protected $table = 'pengantaran';

    protected $fillable = [
        'tanggal',
        'keterangan',
        'petugas_id',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
    ];

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ItemPengantaran::class, 'pengantaran_id');
    }
}
