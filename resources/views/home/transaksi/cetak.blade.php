<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>.</title>
    <style>
        body {
            font-family: monospace;
            background-color: white;
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .struk {
            width: 300px;
            text-align: center;
            padding: 20px;
        }
        .struk table { width: 100%; text-align: left; }
        .struk td.right { text-align: right; }
        .small-muted { font-size: 11px; color: #666; }
        @media print {
            body { display: block; text-align: center; }
            .struk { display: inline-block; margin: 0 auto; border: none; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="struk">
        <h2>LapLoop</h2>
        <p>Jl. Babakan Tarogong No.81, Bandung</p>

        <p>No. Bon: <strong>{{ $transaksi->no_bon }}</strong></p>

        <p>Tanggal: {{ \Carbon\Carbon::parse($transaksi->tgl ?? $transaksi->tanggal)->format('d/m/Y H:i') }}</p>
        <p>Pelanggan: {{ $transaksi->pelanggan->namapelanggan ?? '-' }}</p>

        {{-- ngitung total sebelum diskon sama persentase diskon --}}
        @php
            $totalBefore = 0;
            foreach ($transaksi->detailTransaksi as $d) {
                $totalBefore += (float) $d->subtotal;
            }

            // Ambil persen voucher (nilai/jumlah) defensif
            $diskonVoucherPercent = optional($transaksi->diskon)->nilai ?? optional($transaksi->diskon)->jumlah ?? 0;
            $diskonManualPercent = $transaksi->diskon_manual ?? 0;

            $diskonPercent = $diskonVoucherPercent + $diskonManualPercent;
            if ($diskonPercent > 100) $diskonPercent = 100;

            $diskonAmount = $totalBefore * $diskonPercent / 100;
            $totalAfter = $totalBefore - $diskonAmount;
        @endphp

        <hr>

        <table>
            @foreach ($transaksi->detailTransaksi as $detail)
            <tr>
                <td colspan="2">{{ $detail->barang->namabarang }}</td>
            </tr>
            <tr>
                <td class="small-muted">{{ $detail->qty }} x {{ number_format($detail->harga, 0, ',', '.') }}</td>
                <td class="right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </table>

        <hr>

        <table>
            <tr>
                <td>Total sebelum diskon</td>
                <td class="right">Rp {{ number_format($totalBefore, 0, ',', '.') }}</td>
            </tr>

            {{-- Breakdown voucher & manual (tampilkan jika ada) --}}
            @if($diskonVoucherPercent > 0)
            <tr>
                <td>Diskon Voucher ({{ $diskonVoucherPercent }}%)</td>
                <td class="right">- Rp {{ number_format($totalBefore * $diskonVoucherPercent / 100, 0, ',', '.') }}</td>
            </tr>
            @endif

            @if($diskonManualPercent > 0)
            <tr>
                <td>Diskon ({{ $diskonManualPercent }}%)</td>
                <td class="right">- Rp {{ number_format($totalBefore * $diskonManualPercent / 100, 0, ',', '.') }}</td>
            </tr>
            @endif

            {{-- Total diskon gabungan --}}
            <tr>
                <td><strong>Total Diskon ({{ $diskonPercent }}%)</strong></td>
                <td class="right"><strong>- Rp {{ number_format($diskonAmount, 0, ',', '.') }}</strong></td>
            </tr>

            {{-- Total setelah diskon (tetap tampil) --}}
            <tr>
                <td class="total">Total setelah diskon</td>
                <td class="right"><strong>Rp {{ number_format($totalAfter, 0, ',', '.') }}</strong></td>
            </tr>

            <tr>
                <td>Bayar</td>
                <td class="right">Rp {{ number_format($transaksi->bayar, 0, ',', '.') }}</td>
            </tr>

            <tr>
                <td>Kembalian</td>
                <td class="right">Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</td>
            </tr>
        </table>

        <hr>
        <p class="small-muted">Terima kasih sudah berbelanja!</p>
        <p class="small-muted">Barang yang sudah dibeli tidak dapat dikembalikan</p>

        <div class="no-print" style="margin-top:10px;">
            <button onclick="window.print()">🖨 Cetak Struk</button>
        </div>
    </div>
</body>
</html>
