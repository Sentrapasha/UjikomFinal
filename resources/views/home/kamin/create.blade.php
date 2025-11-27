@extends('layouts.master')

@section('page-title', 'Kelola Data Kasir')
@section('breadcrumb-home', 'Kelola Data')
@section('breadcrumb-active','Kelola Data Kasir')
@section('breadcrumb-active 2','Tambah Data Kasir')

@section('content')

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h3 class="card-title">Tambah Kasir</h3>
                        <form action="{{ route('kamin.store') }}" method="POST" enctype="multipart/form-data" class="form-horizontal m-t-30">
                            @csrf

                            <div class="mb-3">
                                <label for="" class="form-label">Nama Kasir</label>
                                <input type="text" class="form-control" name="username" placeholder="Masukan Nama Kasir..."
                                    value="{{ old('username') }}">
                                @error('username')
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
                                <label for="" class="form-label">Password</label>
                                <input type="text" class="form-control" name="password" placeholder="Masukan Password..."
                                    value="{{ old('password') }}">
                                @error('password')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <a href="{{ route('kamin.index') }}" class="btn btn-warning">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan</button>

                        </form>
                    </div>
                </div>
            </div>
        </div>

@endsection
