@extends('layouts.master')
@section('content')

<div class="row">
    <div class="col-12">
        <div class="card card-body">
            <h3 class="card-title">Edit Data Jenis Satuan</h3>
            <form action="{{ route('satuan.update',$satuan->idsatuan) }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="" class="form-label">Nama Jenis Satuan</label>
                    <input type="text" class="form-control" name="namasatuan"
                        value="{{ $satuan->namasatuan }}">
                    @error('namasatuan')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                <a href="{{ route('satuan.index') }}" class="btn btn-warning">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                
            </form>
        </div>
    </div>
</div>
@endsection
