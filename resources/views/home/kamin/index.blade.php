@extends('layouts.master')

@section('page-title', 'Kelola Data Kasir')
@section('breadcrumb-home', 'Kelola Data')
@section('breadcrumb-active','Kelola Data Kasir')

@section('content')

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h1>Data Kasir
                        <a class="btn btn-primary" href="{{route('kamin.create')}}">Tambah  <i class="fa-solid fa-plus"></i> </a>
                    </h1>
                    <div class="table-responsive">
                        <table id="file_export" class="table table-bordered display align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th>Id</th>
                                    <th>Nama Kasir</th>
                                    <th>Email</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($user as $k)
                                <tr>
                                    <td>{{ $k->idkamin }}</td>
                                    <td>{{ $k->username }}</td>
                                    <td>{{ $k->email }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('kamin.edit',$k->idkamin) }}" class="btn btn-sm btn-warning ">Edit <i class="fa-solid fa-pen-to-square"></i></a>

                                        <form action="{{ route('kamin.destroy', $k->idkamin) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger btn-delete" data-nama="{{ $k->name }}">Hapus <i class="fa-solid fa-trash"></i></button>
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
