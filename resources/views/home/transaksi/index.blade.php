@extends('layouts.master')

@section('page-title', 'Kelola Data Transaksi')
@section('breadcrumb-home', 'Kelola Data')
@section('breadcrumb-active','Kelola Data Transaksi')

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h1>Data Transaksi
                    <a class="btn btn-primary" href="{{route('transaksi.create')}}">Tambah <i class="fa-solid fa-plus"></i> </a>
                </h1>
                <div class="table-responsive">
                    <table id="file_export" class="table table-bordered display align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th>No Bon</th>
                                <th>Kasir</th>
                                <th>Pelanggan</th>
                                <th>Tanggal</th>
                                <th>Bayar</th>
                                <th>Voucher</th>
                                <th>Diskon</th>
                                <th>Total</th>
                                <th>Kembalian</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transaksi as $t)
                            <tr>
                                <td><strong>{{ $t->no_bon }}</strong></td>
                                <td>{{ $t->user->username }}</td>
                                <td>{{ $t->pelanggan->namapelanggan }}</td>
                                <td>{{ $t->tgl }}</td>
                                <td>Rp {{ number_format($t->bayar, 0, ',', '.') }}</td>

                                <td class="text-center">
                                    @if ($t->diskon)
                                        {{ $t->diskon->kode }} — {{ $t->diskon->nilai }}%
                                    @else
                                        Tidak Pakai Voucher
                                    @endif
                                </td>

                                <td class="text-center">{{ $t->diskon_manual }}%</td>

                                <td>Rp {{ number_format($t->total, 0, ',', '.') }}</td>

                                <td>Rp {{ number_format($t->kembalian, 0, ',', '.') }}</td>

                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('transaksi.show', $t->no_bon) }}" class="btn btn-secondary btn-sm mr-2">
                                            <i class="fa-solid fa-eye"></i> Detail
                                        </a>

                                        <a href="{{ route('transaksi.cetak', $t->no_bon) }}" target="_blank" class="btn btn-info btn-sm mr-2">
                                            <i class="fa-solid fa-print"></i> Cetak
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

