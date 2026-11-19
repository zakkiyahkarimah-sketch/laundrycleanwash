<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Voucher extends Model
{
    use HasFactory;

    protected $table = 'voucher';

    protected $fillable = [
        'nomor_voucher',
        'nilai_potongan',
        'masa_berlaku',
        'status_penggunaan',
    ];

    protected $casts = [
        'nilai_potongan' => 'integer',
        'masa_berlaku' => 'date',
    ];

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'voucher_id');
    }

    public function isValid(): bool
    {
        return $this->status_penggunaan === 'AKTIF'
            && Carbon::parse($this->masa_berlaku)->endOfDay()->isFuture();
    }

    public function scopeAktif($query)
    {
        return $query->where('status_penggunaan', 'AKTIF')
                     ->whereDate('masa_berlaku', '>=', now()->toDateString());
    }
}
