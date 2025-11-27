@extends('layouts.master')

@section('page-title', 'Kelola Data Pelanggan')
@section('breadcrumb-home', 'Kelola Data')
@section('breadcrumb-active','Kelola Data Pelanggan')
@section('breadcrumb-active 2','Edit Data Pelanggan')

@section('content')
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h3 class="card-title">Edit Data Pelanggan</h3>
                        <form action="{{ route('pelanggan.update',$pelanggan->idpelanggan) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="" class="form-label">Nama Pelanggan</label>
                                <input type="text" class="form-control" name="namapelanggan"
                                    value="{{ $pelanggan->namapelanggan }}">
                                @error('namapelanggan')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">Email</label>
                                <input type="email" class="form-control" name="email"
                                    value="{{ $pelanggan->email }}">
                                @error('email')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">Telepon</label>
                                <input type="text" class="form-control" name="telepon"
                                    value="{{ $pelanggan->telepon }}">
                                @error('telepon')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <a href="{{ route('pelanggan.index') }}" class="btn btn-warning">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>

                        </form>
                    </div>
                </div>
            </div>
        </div>
@endsection
