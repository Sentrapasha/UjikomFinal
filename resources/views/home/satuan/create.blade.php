@extends('layouts.master')
@section('content')

<div class="row">
    <div class="col-12">
        <div class="card card-body">
            <h3 class="card-title">Tambah Jenis Satuan</h3>
            <form action="{{ route('satuan.store') }}" method="post" enctype="multipart/form-data" class="form-horizontal m-t-30">
                @csrf

                <div class="mb3">
                    <label for="" class="form-label">Nama Jenis Satuan</label>
                    <input type="text" class="form-control" name="namasatuan" placeholder="Masukan Nama Jenis Satuan"
                        value="{{ old('namasatuan') }}">
                    @error('namasatuan')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                <a href="{{ route('satuan.index') }}" class="btn btn-warning">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>

            </form>
        </div>
    </div>
</div>
@endsection
