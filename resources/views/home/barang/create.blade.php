@extends('layouts.master')

@section('page-title', 'Kelola Data Barang')
@section('breadcrumb-home', 'Kelola Data')
@section('breadcrumb-active','Kelola Data Barang')
@section('breadcrumb-active 2','Tambah Data Barang')

@section('content')

<div class="row">
    <div class="col-sm-12">
        <div class="card card-body">
            <h1 class="card-title">Tambah Barang</h1>
            <h5 class="card-subtitle"></h5>
            <form action="{{route('barang.store')}}" method="post" enctype="multipart/form-data" class="form-horizontal m-t-30">
                @csrf

                <div class="mb-3">
                    <label for="" class="form-label">Gambar Barang</label>
                    <input type="file" class="form-control" name="photo" placeholder="Masukan Gambar Barang...">
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Barang</label>
                    <input type="text" class="form-control" name="namabarang" placeholder="Masukan Nama barang..."
                        value="{{old('namabarang')}}">
                    @error('namabarang')
                            <div class="alert alert-danger mt-2">{{$message}}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" class="form-control" name="harga" placeholder="Masukan Harga..."
                        value="{{old('harga')}}">
                    @error('harga')
                        <div class="alert alert-danger mt-2">{{$message}}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Satuan</label>
                    <input type="text" class="form-control" name="satuan" placeholder="Masukan Jenis Satuan..."
                         value="{{old('satuan')}}">
                    @error('satuan')
                        <div class="alert alert-danger mt-2">{{$message}}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" class="form-control" name="stok" placeholder="Masukan Stok..."
                        value="{{old('stok')}}">
                    @error('stok')
                        <div class="alert alert-danger mt-2">{{$message}}</div>
                    @enderror
                </div>

                <a class="btn btn-warning" href="{{route('barang.index')}}">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>
</div>
@endsection
