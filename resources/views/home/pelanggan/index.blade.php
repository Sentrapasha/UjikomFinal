@extends('layouts.master')

@section('page-title', 'Kelola Data Pelanggan')
@section('breadcrumb-home', 'Kelola Data')
@section('breadcrumb-active','Kelola Data Pelanggan')

@section('content')

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h1>Data Pelanggan
                        <a class="btn btn-primary" href="{{route('pelanggan.create')}}">Tambah  <i class="fa-solid fa-plus"></i> </a>
                    </h1>
                    <div class="table-responsive">
                        <table id="file_export" class="table table-bordered display align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th>Id</th>
                                    <th>Nama Pelanggan</th>
                                    <th>Email</th>
                                    <th>Telepon</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pelanggan as $p)
                                <tr>
                                    <td>{{ $p->idpelanggan }}</td>
                                    <td>{{ $p->namapelanggan }}</td>
                                    <td>{{ $p->email }}</td>
                                    <td>{{ $p->telepon }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('pelanggan.edit',$p->idpelanggan) }}" class="btn btn-sm btn-warning ">Edit <i class="fa-solid fa-pen-to-square"></i></a>
                                        <form action="{{ route('pelanggan.destroy', $p->idpelanggan) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger btn-delete" data-nama="{{ $p->namapelanggan }}">Hapus <i class="fa-solid fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
@endsection
