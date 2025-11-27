@extends('layouts.master')

@section('page-title', 'Kelola Data Voucher')
@section('breadcrumb-home', 'Kelola Data')
@section('breadcrumb-active','Kelola Data Voucher')
@section('breadcrumb-active 2','Tambah Data Voucher')

@section('content')

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h3 class="card-title">Tambah Voucher</h3>
                        <form action="{{ route('diskon.store') }}" method="POST" enctype="multipart/form-data" class="form-horizontal m-t-30">
                            @csrf

                            <div class="mb-3">
                                <label for="" class="form-label">Kode Voucher</label>
                                <input type="text" class="form-control" name="kode" placeholder="Masukan Kode Voucher..."
                                    value="{{ old('kode') }}">
                                @error('kode')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">Nilai Voucher (%)</label>
                                <input type="number" class="form-control" name="nilai" placeholder="Masukan Nilai Voucher..."
                                    value="{{ old('nilai') }}">
                                @error('nilai')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label>Tanggal Mulai Berlaku</label>
                                <input type="date" name="valid_from" class="form-control" placeholder="Masukan Tanggal Mulai Berlaku...">
                                @error('valid_from')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label>Tanggal Berakhir</label>
                                <input type="date" name="valid_until" class="form-control" placeholder="Masukan Tanggal Berakhir...">
                                @error('valid_until')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <a href="{{ route('diskon.index') }}" class="btn btn-warning">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

@endsection
