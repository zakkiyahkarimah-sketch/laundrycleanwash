<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Tampilkan daftar seluruh pengguna.
     */
    public function index(Request $request)
    {
        $query = User::with('pelanggan')->orderBy('nama');

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($w) use ($q) {
                $w->where('nama', 'like', "%{$q}%")
                  ->orWhere('username', 'like', "%{$q}%");
            });
        }

        $users = $query->paginate(15)->withQueryString();
        $pelangganList = Pelanggan::orderBy('nama')->get();

        return view('admin.users.index', compact('users', 'pelangganList'));
    }

    /**
     * Simpan pengguna baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username',
            'password' => 'required|string|min:6',
            'role' => 'required|in:Admin,Kasir,Produksi,Pengantar,Pelanggan',
            'pelanggan_id' => 'nullable|exists:pelanggan,id',
        ]);

        User::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'pelanggan_id' => $request->role === 'Pelanggan' ? $request->pelanggan_id : null,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "Akun pengguna '{$request->username}' ({$request->role}) berhasil dibuat.");
    }

    /**
     * Update akun pengguna.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username,' . $user->id,
            'password' => 'nullable|string|min:6',
            'role' => 'required|in:Admin,Kasir,Produksi,Pengantar,Pelanggan',
            'pelanggan_id' => 'nullable|exists:pelanggan,id',
        ]);

        $data = [
            'nama' => $request->nama,
            'username' => $request->username,
            'role' => $request->role,
            'pelanggan_id' => $request->role === 'Pelanggan' ? $request->pelanggan_id : null,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', "Akun '{$user->username}' berhasil diperbarui.");
    }

    /**
     * Hapus akun pengguna.
     */
    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', "Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif digunakan.");
        }

        $nama = $user->nama;
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', "Akun pengguna '{$nama}' berhasil dihapus.");
    }
}
