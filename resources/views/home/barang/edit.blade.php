@extends('layouts.master')

@section('page-title', 'Kelola Data Barang')
@section('breadcrumb-home', 'Kelola Data')
@section('breadcrumb-active','Kelola Data Barang')
@section('breadcrumb-active 2','Edit Data Barang')

@section('content')

<div class="row">
    <div class="col-sm-12">
        <div class="card card-body">
            <h1 class="card-title">Edit Data Barang</h1>
            <h5 class="card-subtitle"></h5>
            <form action="{{ route('barang.update', $barang->idbarang ) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    @if (isset($barang->photo)&& !empty($barang->photo))
                        <img src="{{url('image/' . $barang->photo)}}" alt="" class="rounded"
                        style="width: 100%; max-width: 100px; height:auto">
                    @else
                        <img src="{{url('image/nophoto.jpg')}}" alt="" class="rounded"
                        style="width: 100%; max-width: 100px; height:auto">
                    @endif
                        <label for="" class="form-label">Gambar</label>
                        <input type="file" class="form-control" name="photo" id="photo">
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Barang</label>
                    <input type="text" class="form-control" name="namabarang"
                        value="{{$barang->namabarang}}">
                    @error('namabarang')
                        <div class="alert alert-danger mt-2">{{$message}}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga </label>
                    <input type="number" class="form-control" name="harga"
                        value="{{$barang->harga}}">
                    @error('harga')
                        <div class="alert alert-danger mt-2">{{$message}}</div>
                     @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Satuan</label>
                    <input type="text" class="form-control" name="satuan"
                        value="{{$barang->satuan}}">
                    @error('satuan')
                        <div class="alert alert-danger mt-2">{{$message}}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" class="form-control" name="stok"
                        value="{{$barang->stok}}">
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
