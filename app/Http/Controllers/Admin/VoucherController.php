<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class VoucherController extends Controller
{
    public function index(Request $request): View
    {
        $query = Voucher::query();

        if ($status = $request->input('status')) {
            $query->where('status_penggunaan', $status);
        }

        if ($search = $request->input('search')) {
            $query->where('nomor_voucher', 'like', "%{$search}%");
        }

        $vouchers = $query->latest()->paginate(15)->withQueryString();

        return view('admin.vouchers.index', compact('vouchers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nomor_voucher' => ['required', 'string', 'max:50', 'unique:voucher,nomor_voucher'],
            'nilai_potongan' => ['required', 'integer', 'min:1000'],
            'masa_berlaku' => ['required', 'date'],
        ], [
            'nomor_voucher.required' => 'Nomor/kode voucher wajib diisi.',
            'nomor_voucher.unique' => 'Kode voucher ini sudah digunakan pada voucher lain.',
            'nilai_potongan.required' => 'Nilai potongan wajib diisi.',
            'nilai_potongan.min' => 'Nilai potongan minimal Rp 1.000.',
            'masa_berlaku.required' => 'Masa berlaku voucher wajib ditentukan.',
        ]);

        $validated['nomor_voucher'] = strtoupper(trim($validated['nomor_voucher']));
        $validated['status_penggunaan'] = 'AKTIF';

        Voucher::create($validated);

        return redirect()->route('admin.vouchers.index')
            ->with('success', 'Voucher diskon ' . $validated['nomor_voucher'] . ' berhasil ditambahkan.');
    }

    public function update(Request $request, Voucher $voucher): RedirectResponse
    {
        $validated = $request->validate([
            'nomor_voucher' => ['required', 'string', 'max:50', 'unique:voucher,nomor_voucher,' . $voucher->id],
            'nilai_potongan' => ['required', 'integer', 'min:1000'],
            'masa_berlaku' => ['required', 'date'],
            'status_penggunaan' => ['required', 'in:AKTIF,SUDAH_DIGUNAKAN'],
        ]);

        $validated['nomor_voucher'] = strtoupper(trim($validated['nomor_voucher']));

        $voucher->update($validated);

        return redirect()->route('admin.vouchers.index')
            ->with('success', 'Data voucher berhasil diperbarui.');
    }

    public function destroy(Voucher $voucher): RedirectResponse
    {
        if ($voucher->transaksi()->exists()) {
            return back()->with('error', 'Voucher tidak dapat dihapus karena sudah tercatat dalam riwayat transaksi.');
        }

        $voucher->delete();

        return redirect()->route('admin.vouchers.index')
            ->with('success', 'Voucher berhasil dihapus.');
    }
}
