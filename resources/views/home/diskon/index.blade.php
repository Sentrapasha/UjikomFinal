@extends('layouts.master')

@section('page-title', 'Kelola Data Voucher')
@section('breadcrumb-home', 'Kelola Data')
@section('breadcrumb-active','Kelola Data Voucher')

@section('content')

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h1>Data Voucher
                        <a class="btn btn-primary" href="{{ route('diskon.create') }}">Tambah <i class="fa-solid fa-plus"></i></a>
                    </h1>
                    <div class="table-responsive">
                        <table id="file_export" class="table table-bordered display align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th>Id</th>
                                    <th>Kode Voucher</th>
                                    <th>Nilai Voucher (%)</th>
                                    <th>Tanggal Mulai Berlaku</th>
                                    <th>Tanggal Akhir Berlaku</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($diskon as $d)

                                @php
                                    $today = date('Y-m-d');
                                    if ($d->valid_from && $today < $d->valid_from) {
                                        $status = '<span class="btn btn-sm btn-info"> Belum Berlaku </span>';
                                    } elseif ($d->valid_until && $today > $d->valid_until) {
                                        $status = '<span class="btn btn-sm btn-danger"> Sudah Kadaluarsa </span>';
                                    } else {
                                        $status = '<span class="btn btn-sm btn-success"> Masih Berlaku </span>';
                                    }
                                @endphp

                                <tr>
                                    <td>{{ $d->iddiskon }}</td>
                                    <td>{{ $d->kode }}</td>
                                    <td>{{ $d->nilai }}%</td>

                                    <td>{{ $d->valid_from ?? '-' }}</td>
                                    <td>{{ $d->valid_until ?? '-' }}</td>

                                    <td class="text-center">{!! $status !!}</td>

                                    <td class="text-center">
                                        <a href="{{ route('diskon.edit', $d->iddiskon) }}" class="btn btn-sm btn-warning">
                                            Edit <i class="fa-solid fa-pen-to-square"></i>
                                        </a>

                                        <form action="{{ route('diskon.destroy', $d->iddiskon) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger btn-delete" data-nama="{{ $d->kode }}">
                                                Hapus <i class="fa-solid fa-trash"></i>
                                            </button>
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
