@extends('layouts.master')

@section('page-title', 'Kelola Data Transaksi')
@section('breadcrumb-home', 'Kelola Data')
@section('breadcrumb-active','Kelola Data Transaksi')
@section('breadcrumb-active 2','Tambah Data Transaksi')
@section('content')

<div class="row">
    <div class="col-sm-12">
        <div class="card card-body">
            <h1 class="card-title">Tambah Transaksi</h1>

            <form action="{{ route('transaksi.store') }}" method="post" class="form-horizontal m-t-30" id="transaksiForm">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Kasir</label>
                    <select name="idkamin" class="form-control">
                        <option value="">-- Pilih Kasir --</option>
                        @foreach($user as $u)
                            <option value="{{ $u->idkamin }}">{{ $u->username }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pelanggan</label>
                    <select name="idpelanggan" class="form-control">
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach($pelanggan as $p)
                            <option value="{{ $p->idpelanggan }}">{{ $p->namapelanggan }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Transaksi</label>
                    <input type="datetime-local" class="form-control" name="tgl" value="{{ now()->format('Y-m-d\TH:i') }}" readonly>
                </div>

                <hr>
                <h4>Daftar Barang</h4>
                <table class="table table-bordered" id="barangTable">
                    <thead>
                        <tr>
                            <th>Barang</th>
                            <th>Harga</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <select class="form-control barang-select" name="idbarang[]">
                                    <option value="">-- Pilih Barang --</option>
                                    @foreach($barang as $b)
                                        <option value="{{ $b->idbarang }}" data-harga="{{ $b->harga }}">{{ $b->namabarang }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td><input type="number" class="form-control harga" Rp {{ number_format($b->harga, 0, ',', '.') }} readonly></td>
                            <td><input type="number" class="form-control qty" name="qty[]" value="1" min="1"></td>
                            <td><input type="number" class="form-control subtotal" Rp {{ number_format($b->subtotal, 0, ',', '.') }}  readonly></td>
                            <td><button type="button" class="btn btn-danger btn-sm remove-row">Hapus</button></td>
                        </tr>
                    </tbody>
                </table>

                <button type="button" class="btn btn-primary btn-sm" id="addRow">Tambah Barang</button>

                <div id="diskon-warning" class="text-danger mt-2" style="display:none;"></div>

                <div class="mb-3 mt-3">
                    <label class="form-label">Voucher</label>
                    <select name="iddiskon" id="diskon" class="form-control">
                        <option value="">-- Pilih Voucher --</option>
                        @foreach($diskon as $d)
                            <option value="{{ $d->iddiskon }}" data-nilai="{{ $d->nilai }}">
                                {{ $d->kode }} - {{ $d->nilai }}%
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3 mt-3">
                    <label class="form-label">Diskon Manual</label>
                    <input type="number" class="form-control" name="diskon_manual" id="diskon_manual" min="0" max="99">
                </div>

                <div class="mb-3">
                    <label class="form-label">Total</label>
                    <input type="number" class="form-control" name="total" id="total" Rp {{ number_format($b->harga, 0, ',', '.') }}  readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Bayar</label>
                    <input type="number" class="form-control" name="bayar" id="bayar">
                    <small id="bayar-warning" class="text-danger" style="display:none;">Uang bayar kurang dari total!</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kembalian</label>
                    <input type="number" class="form-control" name="kembalian" id="kembalian" readonly>
                </div>

                <a class="btn btn-warning" href="{{ route('transaksi.index') }}">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(function() {

    const clamp = (v, min, max) => Math.max(min, Math.min(max, v));

    const updateSubtotal = row => {
        const harga = +row.find('.harga').val() || 0;
        const qty = +row.find('.qty').val() || 0;
        row.find('.subtotal').val(harga * qty);
    };

    const handleDiskonManualChange = () => {
        let manual = parseFloat($('#diskon_manual').val()) || 0;
        manual = clamp(manual, 0, 99);

        let voucherVal = +($('#diskon option:selected').data('nilai') || 0);
        voucherVal = clamp(voucherVal, 0, 99);

        const maxManualAllowed = Math.max(0, 99 - voucherVal);

        if (manual > maxManualAllowed) {
            manual = maxManualAllowed;
            $('#diskon-warning').text('Gabungan diskon maksimal 99%').show();
        } else {
            $('#diskon-warning').hide();
        }

        $('#diskon_manual').val(manual);

        if (manual >= 99) {
            $('#diskon').val('').prop('disabled', true);
        } else {
            $('#diskon').prop('disabled', false);
        }
    };

    const handleVoucherChange = () => {
        let voucherVal = +($('#diskon option:selected').data('nilai') || 0);
        voucherVal = clamp(voucherVal, 0, 99);

        let manual = parseFloat($('#diskon_manual').val()) || 0;
        const maxManualAllowed = Math.max(0, 99 - voucherVal);

        if (manual > maxManualAllowed) {
            $('#diskon_manual').val(maxManualAllowed);
            $('#diskon-warning').text('Gabungan diskon maksimal 99%').show();
        } else {
            $('#diskon-warning').hide();
        }

        if (voucherVal >= 99) {
            $('#diskon_manual').val(0).prop('disabled', true);
        } else {
            $('#diskon_manual').prop('disabled', false);
        }
    };

    const updateTotal = () => {
        let total = 0;
        $('.subtotal').each(function() {
            total += +$(this).val() || 0;
        });

        handleVoucherChange();
        handleDiskonManualChange();

        let manualVal = +$('#diskon_manual').val() || 0;
        let voucherVal = +($('#diskon option:selected').data('nilai') || 0);

        const diskonTotalPercent = clamp(manualVal + voucherVal, 0, 99);
        const totalAkhir = total - (total * diskonTotalPercent / 100);

        const bayar = +$('#bayar').val() || 0;
        const kembalian = bayar - totalAkhir;

        $('#total').val(totalAkhir);
        $('#kembalian').val(kembalian);

        $('#bayar-warning').toggle(bayar > 0 && bayar < totalAkhir);
    };

    $('#barangTable').on('change', '.barang-select', function() {
        const row = $(this).closest('tr');
        row.find('.harga').val($(this).find(':selected').data('harga') || 0);
        updateSubtotal(row);
        updateTotal();
    }).on('input', '.qty', function() {
        updateSubtotal($(this).closest('tr'));
        updateTotal();
    }).on('click', '.remove-row', function() {
        $(this).closest('tr').remove();
        updateTotal();
    });

    $('#addRow').click(function() {
        $('#barangTable tbody').append(`
            <tr>
                <td>
                    <select class="form-control barang-select" name="idbarang[]">
                        <option value="">-- Pilih Barang --</option>
                        @foreach($barang as $b)
                            <option value="{{ $b->idbarang }}" data-harga="{{ $b->harga }}">{{ $b->namabarang }}</option>
                        @endforeach
                    </select>
                </td>
                <td><input type="number" class="form-control harga" readonly></td>
                <td><input type="number" class="form-control qty" name="qty[]" value="1" min="1"></td>
                <td><input type="number" class="form-control subtotal" readonly></td>
                <td><button type="button" class="btn btn-danger btn-sm remove-row">Hapus</button></td>
            </tr>
        `);
    });

    $('#diskon').on('change', function () {
        handleVoucherChange();
        updateTotal();
    });

    $('#diskon_manual').on('input change', function () {
        handleDiskonManualChange();
        updateTotal();
    });

    $('#bayar').on('input', updateTotal);

    handleVoucherChange();
    handleDiskonManualChange();
    updateTotal();

    $('#transaksiForm').submit(function(e) {
        const bayar = +$('#bayar').val() || 0;
        const total = +$('#total').val() || 0;

        if (bayar < total) {
            e.preventDefault();
            alert('Transaksi tidak bisa disimpan karena uang bayar kurang!');
        }
    });

});
</script>
@endpush

@endsection
