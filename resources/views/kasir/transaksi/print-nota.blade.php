<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota - {{ $transaksi->no_nota }} - CleanWash Laundry</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 13px;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 20px;
        }
        .ticket {
            max-width: 380px;
            margin: 0 auto;
            border: 1px dashed #666;
            padding: 16px;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .divider { border-top: 1px dashed #444; margin: 10px 0; }
        .double-divider { border-top: 2px dashed #000; margin: 12px 0; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 4px 0; font-size: 12px; }
        @media print {
            .no-print { display: none !important; }
            .ticket { border: none; padding: 0; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: center; margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 8px 16px; background: #059669; color: white; border: none; border-radius: 4px; font-weight: bold; cursor: pointer;">
            🖨️ Cetak Nota (Print)
        </button>
        <button onclick="window.close()" style="padding: 8px 16px; background: #64748b; color: white; border: none; border-radius: 4px; cursor: pointer; margin-left: 8px;">
            Tutup
        </button>
    </div>

    <div class="ticket">
        <div class="text-center">
            <h2 style="margin: 0; font-size: 18px; letter-spacing: 1px;">CLEANWASH LAUNDRY</h2>
            <p style="margin: 2px 0; font-size: 11px;">Jl. Raya Kediri No. 123, Jawa Timur</p>
            <p style="margin: 2px 0; font-size: 11px;">Telp / WA: 0812-3456-7890</p>
            <div class="double-divider"></div>
        </div>

        <table>
            <tr>
                <td>No. Nota</td>
                <td class="text-right font-bold">{{ $transaksi->no_nota }}</td>
            </tr>
            <tr>
                <td>Tanggal Terima</td>
                <td class="text-right">{{ $transaksi->tanggal_terima->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <td>Kasir</td>
                <td class="text-right">{{ $transaksi->pembuat->nama }}</td>
            </tr>
            <tr>
                <td>Pelanggan</td>
                <td class="text-right font-bold">{{ $transaksi->pelanggan->nama }}</td>
            </tr>
            <tr>
                <td>No. Telp</td>
                <td class="text-right">{{ $transaksi->pelanggan->no_telepon }}</td>
            </tr>
        </table>

        <div class="divider"></div>

        <table style="margin-bottom: 4px;">
            <tr>
                <td colspan="2" class="font-bold">{{ $transaksi->jenisLayanan->nama }} ({{ $transaksi->tingkat_kecepatan }})</td>
            </tr>
            <tr>
                <td>
                    @if($transaksi->jenisLayanan->metode_hitung === 'BERAT')
                        {{ $transaksi->berat_aktual }} kg x Rp {{ number_format($transaksi->harga_satuan_tersimpan, 0, ',', '.') }}
                    @else
                        {{ $transaksi->jumlah_pakaian }} pcs x Rp {{ number_format($transaksi->harga_satuan_tersimpan, 0, ',', '.') }}
                    @endif
                </td>
                <td class="text-right font-bold">
                    Rp {{ number_format($transaksi->total_biaya + ($transaksi->voucher ? $transaksi->voucher->nilai_potongan : 0), 0, ',', '.') }}
                </td>
            </tr>
            @if($transaksi->voucher)
                <tr>
                    <td style="color: #059669;">Diskon Voucher ({{ $transaksi->voucher->nomor_voucher }})</td>
                    <td class="text-right" style="color: #059669;">- Rp {{ number_format($transaksi->voucher->nilai_potongan, 0, ',', '.') }}</td>
                </tr>
            @endif
        </table>

        <div class="divider"></div>

        <table>
            <tr>
                <td class="font-bold">TOTAL BIAYA</td>
                <td class="text-right font-bold" style="font-size: 14px;">Rp {{ number_format($transaksi->total_biaya, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Sudah Dibayar (DP/Lunas)</td>
                <td class="text-right">Rp {{ number_format($transaksi->totalDibayar(), 0, ',', '.') }}</td>
            </tr>
            @if($transaksi->totalKompensasi() > 0)
                <tr>
                    <td>Kompensasi Kerusakan</td>
                    <td class="text-right">- Rp {{ number_format($transaksi->totalKompensasi(), 0, ',', '.') }}</td>
                </tr>
            @endif
            <tr>
                <td class="font-bold">SISA TAGIHAN</td>
                <td class="text-right font-bold" style="font-size: 14px; color: {{ $transaksi->hitungSisaTagihan() > 0 ? '#b91c1c' : '#059669' }};">
                    Rp {{ number_format($transaksi->hitungSisaTagihan(), 0, ',', '.') }}
                </td>
            </tr>
            <tr>
                <td>Status Bayar</td>
                <td class="text-right font-bold">[{{ strtoupper($transaksi->status_pembayaran) }}]</td>
            </tr>
        </table>

        <div class="divider"></div>

        <p class="font-bold" style="margin: 4px 0 2px 0;">Daftar Pakaian:</p>
        <table>
            @foreach($transaksi->detailPakaian as $p)
                <tr>
                    <td>• {{ $p->nama_pakaian }} ({{ $p->jumlah }}x)</td>
                    <td class="text-right" style="font-size: 10px; color: #555;">{{ $p->kondisi_awal ?: 'Baik' }}</td>
                </tr>
            @endforeach
        </table>

        <div class="double-divider"></div>

        <div class="text-center" style="font-size: 10px; line-height: 1.4;">
            <p style="margin: 2px 0;">Harap simpan nota ini saat pengambilan pakaian.</p>
            <p style="margin: 2px 0;">Klaim kerusakan maksimal 1x24 jam setelah serah pakaian.</p>
            <p style="margin: 6px 0 0 0; font-weight: bold;">-- Terima Kasih atas Kepercayaan Anda --</p>
        </div>
    </div>
</body>
</html>
