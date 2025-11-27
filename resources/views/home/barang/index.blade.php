@extends('layouts.master')

@section('page-title', 'Kelola Data Barang')
@section('breadcrumb-home', 'Kelola Data')
@section('breadcrumb-active','Kelola Data Barang')

@section('content')

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h1>Data Barang
                        <a class="btn btn-primary" href="{{route('barang.create')}}">Tambah  <i class="fa-solid fa-plus"></i> </a>
                    </h1>
                    <div class="table-responsive">
                        <table id="file_export" class="table table-bordered display align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th>Id</th>
                                    <th>Photo</th>
                                    <th>Nama Barang</th>
                                    <th>Harga</th>
                                    <th>Stok</th>
                                    <th>Satuan</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($barang as $b)
                                <tr>
                                    <td>{{$b->idbarang}}</td>
                                    <td class="text-center align-middle">
                                        @empty($b->photo)
                                            <img src="{{url('image/nophoto.jpg')}}" alt="" class="rounded"
                                                style="width: 60px; height: 60px; object-fit: cover;">
                                        @else
                                            <img src="{{url('image')}}/{{$b->photo}}" alt="" class="rounded"
                                                style="width: 60px; height: 60px; object-fit: cover;">
                                        @endempty
                                    </td>
                                    <td>{{$b->namabarang}}</td>
                                    <td>Rp {{ number_format($b->harga, 0, ',', '.') }}</td>
                                    <td>{{$b->stok}}</td>
                                    <td>{{$b->satuan}}</td>
                                    <td class="text-center">
                                        <a href="{{ route('barang.edit',$b->idbarang) }}" class="btn btn-sm btn-warning ">Edit <i class="fa-solid fa-pen-to-square"></i></a>

                                        <form action="{{ route('barang.destroy', $b->idbarang) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger btn-delete" data-nama="{{ $b->namabarang }}">Hapus <i class="fa-solid fa-trash"></i></button>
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
