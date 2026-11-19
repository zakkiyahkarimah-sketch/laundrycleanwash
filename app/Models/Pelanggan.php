<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelanggan extends Model
{
    use HasFactory;

    protected $table = 'pelanggan';

    protected $fillable = [
        'nama',
        'no_telepon',
        'alamat',
        'berhak_bayar_setelah_ambil',
    ];

    protected $casts = [
        'berhak_bayar_setelah_ambil' => 'boolean',
    ];

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'pelanggan_id');
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'pelanggan_id');
    }
}
