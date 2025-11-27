@extends('layouts.master')

@section('page-title', 'Kelola Data Transaksi')
@section('breadcrumb-home', 'Kelola Data')
@section('breadcrumb-active','Kelola Data Transaksi')
@section('breadcrumb-active 2','Detail Transaksi')

@section('content')

<div class="card">
    <div class="card-body">
        <br>
        <h1><b>Detail Transaksi: {{ $transaksi->no_bon }}</b></h1>

        <p></p> <br>
        <h5>Kasir: {{ $transaksi->user->username }}</h5>
        <h5>Pelanggan: {{ $transaksi->pelanggan->namapelanggan }}</h5>
        <h5>Tanggal: {{ $transaksi->tgl }}</h5>

        @php
            $diskonPercent = min(100, ($transaksi->diskon->nilai ?? 0) + ($transaksi->diskon_manual ?? 0));
            $sumBefore = 0;
            $sumDiskon = 0;
        @endphp

        <table class="table table-bordered mt-3">
            <thead class="bg-light">
                <tr>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Harga</th>
                    <th>Total Sebelum Diskon</th>
                    <th>Total Diskon</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($detail as $d)
                    @php
                        $subtotalBefore = (float) $d->subtotal;
                        $diskonAmount = $subtotalBefore * $diskonPercent / 100;
                        $subtotalAfter = $subtotalBefore - $diskonAmount;

                        $sumBefore += $subtotalBefore;
                        $sumDiskon += $diskonAmount;
                    @endphp
                    <tr>
                        <td>{{ $d->barang->namabarang }}</td>
                        <td>{{ $d->qty }}</td>
                        <td>Rp {{ number_format($d->harga, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($subtotalBefore, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($diskonAmount, 0, ',', '.') }}
                            <br><small class="text-muted">({{ $diskonPercent }}%)</small>
                        </td>
                        <td>Rp {{ number_format($subtotalAfter, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>


        @php $sumAfter = $sumBefore - $sumDiskon; @endphp

        <div class="text-end mt-3">
            <strong><h5>Total Sebelum Diskon: Rp {{ number_format($sumBefore, 0, ',', '.') }}</h5></strong>
            <strong><h5>Total Diskon: Rp {{ number_format($sumDiskon, 0, ',', '.') }}</h5></strong>
            <strong><h5>Total Setelah Diskon: Rp {{ number_format($sumAfter, 0, ',', '.') }}</h5></strong>

            <h5>Bayar: Rp {{ number_format($transaksi->bayar, 0, ',', '.') }}</h5>
            <h5>Kembalian: Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</h5>
        </div>
<br>
        <div class="d-flex">
            <a href="{{ route('transaksi.index') }}" class="btn btn-secondary mr-2">Kembali</a>
            <a href="{{ route('transaksi.cetak', $transaksi->no_bon) }}" target="_blank" class="btn btn-info">
                <i class="fa-solid fa-print"></i> Cetak Struk
            </a>
        </div>
    </div>
</div>

@endsection
