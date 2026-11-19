<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Transaksi;
use Illuminate\Auth\Access\HandlesAuthorization;

class TransaksiPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Transaksi $transaksi): bool
    {
        // Admin, Kasir, Produksi, Pengantar can view
        if ($user->isAdmin() || $user->isKasir() || $user->isProduksi() || $user->role === 'Pengantar') {
            return true;
        }

        // Pelanggan can only view if transaksi->pelanggan_id matches user->pelanggan_id
        if ($user->role === 'Pelanggan') {
            return $user->pelanggan_id !== null && (int)$transaksi->pelanggan_id === (int)$user->pelanggan_id;
        }

        return false;
    }
}
