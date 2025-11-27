@extends('layouts.master')
@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h1>Data Jenis Satuan
                    <a href="{{ route('satuan.create') }}" class="btn btn-primary">Tambah <i class="fa-solid fa-plus"></i></a>
                    <div class="table-responsive">
                        <table id="file_export" class="table table-bordered display align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th>Id</th>
                                    <th>Nama Satuan</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($stuan as $s)
                                <tr>
                                    <td>{{ $s->idsatuan }}</td>
                                    <td>{{ $s->namasatuan }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('satuan.edit',$s->idsatuan) }}" class="btn btn-warning">
                                            Edit <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <form action="{{ route('satuan.destroy', $s->idsatuan) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger btn-delete" data-nama="{{ $s->namasatuan }}">
                                                Hapus <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </h1>
            </div>
        </div>
    </div>
</div>
@endsection
