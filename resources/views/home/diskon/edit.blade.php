@extends('layouts.master')

@section('page-title', 'Kelola Data Voucher')
@section('breadcrumb-home', 'Kelola Data')
@section('breadcrumb-active','Kelola Data Voucher')
@section('breadcrumb-active 2','Edit Data Voucher')

@section('content')

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h3 class="card-title">Data Diskon</h3>
                        <form action="{{ route('diskon.update', $diskon->iddiskon) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="" class="form-label">Kode Voucher</label>
                                <input type="text" class="form-control" name="kode" value="{{ $diskon->kode }}" required>
                                @error('kode')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">Nilai Voucher (%)</label>
                                <input type="number" class="form-control" name="nilai" value="{{ $diskon->nilai }}" required>
                                @error('nilai')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">Tanggal Mulai Berlaku</label>
                                <input type="date" class="form-control" name="valid_from" value="{{ $diskon->valid_from }}" required>
                                @error('valid_from')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">Tanggal Berakhir</label>
                                <input type="date" class="form-control" name="valid_until" value="{{ $diskon->valid_until }}">
                                @error('valid_until')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <a href="{{ route('diskon.index') }}" class="btn btn-warning">Kembali</a>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

@endsection
