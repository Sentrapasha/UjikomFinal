@extends('layouts.master')

@section('page-title', 'Kelola Data Pelanggan')
@section('breadcrumb-home', 'Kelola Data')
@section('breadcrumb-active','Kelola Data Pelanggan')
@section('breadcrumb-active 2','Tambah Data Pelanggan')

@section('content')
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h3 class="card-title">Tambah Data Pelanggan</h3>
                        <form action="{{ route('pelanggan.store') }}" method="POST" enctype="multipart/form-data" class="form-horizontal m-t-30">
                            @csrf

                            <div class="mb-3">
                                <label for="" class="form-label">Nama Pelanggan</label>
                                <input type="text" class="form-control" name="namapelanggan" placeholder="Masukan Nama Pelanggan..."
                                    value="{{ old('namapelanggan') }}">
                                @error('namapelanggan')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" placeholder="Masukan Email..."
                                    value="{{ old('email') }}">
                                @error('email')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">No. Telepon</label>
                                <input type="number" class="form-control" name="telepon" placeholder="Masukan Nomor Telepon..."
                                    value="{{ old('telepon') }}">
                                @error('telepon')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <a href="{{ route('pelanggan.index') }}" class="btn btn-warning">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan</button>

                        </form>
                    </div>
                </div>
            </div>
        </div>
@endsection
