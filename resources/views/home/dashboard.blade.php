@extends('layouts.master')

@section('page-title', 'Dashboard')
@section('breadcrumb-home', 'Dashboard')

@section('content')

<div class="card-group">
    <div class="card" onclick="window.location='{{ route('barang.index') }}'" style="cursor:pointer;">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="d-flex no-block align-items-center">
                        <div>
                            <i class="fa-solid fa-laptop-code font-20  text-muted"></i>
                            <p class="font-12 m-b-5">Data Barang</p>
                        </div>
                        <div class="ml-auto">
                            <h2 class="font-light text-right">{{ $total_barang }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="progress">
                        <div class="progress-bar bg-info" role="progressbar" style="width: {{ $persentase_barang }}%; height: 6px;" aria-valuenow="{{ $persentase_barang }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Column -->
    <!-- Column -->
    <div class="card" onclick="window.location='{{ route('transaksi.index') }}'" style="cursor:pointer;">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="d-flex no-block align-items-center">
                        <div>
                            <i class="fa-solid fa-cart-plus font-20 text-muted"></i>
                            <p class="font-12 m-b-5">Total Transaksi</p>
                        </div>
                        <div class="ml-auto">
                            <h2 class="font-light text-right">{{ $total_transaksi }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="progress">
                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $persentase_transaksi }}%; height: 6px;" aria-valuenow="{{ $persentase_transaksi }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Column -->
    <!-- Column -->
    <div class="card" onclick="window.location='{{ route('pelanggan.index') }}'" style="cursor:pointer;">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="d-flex no-block align-items-center">
                        <div>
                            <i class="fa-solid fa-users font-20  text-muted"></i>
                            <p class="font-12 m-b-5">Total Pelanggan</p>
                        </div>
                        <div class="ml-auto">
                            <h2 class="font-light text-right">{{ $total_pelanggan }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="progress">
                        <div class="progress-bar bg-purple" role="progressbar" style="width: {{ $persentase_pelanggan }}%; height: 6px;" aria-valuenow="{{ $persentase_pelanggan }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Column -->
    <!-- Column -->
    <div class="card" onclick="window.location='{{ route('transaksi.index') }}'" style="cursor:pointer;">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="d-flex no-block align-items-center">
                        <div>
                            <i class="fa-solid fa-chart-simple font-20 text-muted"></i>
                            <p class="font-12 m-b-5">Total Pendapatan</p>
                        </div>
                        <div class="ml-auto">
                            <h3 class="font-light text-right">Rp{{ number_format($total_pendapatan, 0, ',', '.') }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="progress">
                        <div class="progress-bar bg-danger" role="progressbar" style="width: {{ $persentase_pendapatan }}%; height: 6px;" aria-valuenow="{{ $persentase_pendapatan }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Transaksi Terakhir</h3>
                <h5 class="card-subtitle mb-3">5 transaksi paling baru</h5>


                    <table class="table table-bordered align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-0">#</th>
                                <th class="border-0">No Bon</th>
                                <th class="border-0">Kasir</th>
                                <th class="border-0">Pelanggan</th>
                                <th class="border-0">Tanggal</th>
                                <th class="border-0">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($transaksiTerakhir as $t)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><strong>{{ $t->no_bon }}</strong></td>
                                    <td>{{ $t->user->username ?? '-' }}</td>
                                    <td>{{ $t->pelanggan->namapelanggan ?? '-' }}</td>
                                    <td>{{ $t->tgl }}</td>
                                    <td>Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        Belum ada transaksi
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>


                <div class="text-end">
                    <a href="{{ route('transaksi.index') }}" class="btn btn-sm btn-primary">
                        Lihat Semua Transaksi <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
