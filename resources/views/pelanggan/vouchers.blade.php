@extends('layouts.pelanggan')

@section('title', 'Voucher Promo & Diskon')
@section('page_title', 'Voucher Promo Saya')

@section('content')
<div class="space-y-6">
    <div class="bg-gradient-to-r from-purple-800 to-pink-700 rounded-2xl p-6 text-white shadow-md">
        <h3 class="text-lg font-bold">Voucher Diskon Spesial CleanWash</h3>
        <p class="text-xs text-purple-100 mt-1 max-w-xl">
            Gunakan kode voucher aktif di bawah ini saat menyerahkan pakaian cucian Anda ke kasir CleanWash Laundry untuk mendapatkan potongan harga langsung!
        </p>
    </div>

    @if($vouchers->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center text-slate-400">
            <svg class="w-16 h-16 mx-auto mb-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
            <p class="font-bold text-slate-700">Belum ada voucher aktif saat ini</p>
            <p class="text-xs text-slate-400 mt-1">Nantikan promo dan diskon menarik berikutnya dari CleanWash Laundry!</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
            @foreach($vouchers as $v)
                <div class="bg-white rounded-2xl border border-purple-200 shadow-sm overflow-hidden flex flex-col justify-between hover:border-purple-400 hover:shadow-md transition">
                    <div class="p-5">
                        <div class="flex items-center justify-between">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-purple-100 text-purple-800 uppercase">
                                Voucher Diskon
                            </span>
                            <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">
                                AKTIF
                            </span>
                        </div>

                        <div class="mt-4">
                            <span class="text-xs text-slate-400 font-medium">Potongan Langsung</span>
                            <p class="text-2xl font-black text-purple-700 mt-0.5">
                                Rp {{ number_format($v->nilai_potongan, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="mt-4 pt-3 border-t border-dashed border-slate-200 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] text-slate-400 block font-semibold">Kode Voucher</span>
                                <span class="font-mono font-black text-sm text-slate-900 tracking-wider">{{ $v->nomor_voucher }}</span>
                            </div>
                            <button type="button" onclick="navigator.clipboard.writeText('{{ $v->nomor_voucher }}'); alert('Kode voucher {{ $v->nomor_voucher }} berhasil disalin!')"
                                    class="px-2.5 py-1 text-xs font-bold text-purple-700 bg-purple-50 hover:bg-purple-100 rounded-lg transition border border-purple-200">
                                Salin
                            </button>
                        </div>
                    </div>

                    <div class="px-5 py-2.5 bg-slate-50 border-t border-slate-100 text-[11px] text-slate-500 flex items-center justify-between">
                        <span>Berlaku hingga:</span>
                        <strong class="text-slate-700">{{ $v->masa_berlaku->format('d F Y') }}</strong>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
