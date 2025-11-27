<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksis';
    protected $primaryKey = 'no_bon';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'no_bon',
        'idkamin',
        'idpelanggan',
        'iddiskon',
        'diskon_manual',
        'tgl',
        'total',
        'bayar',
        'kembalian',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'idkamin', 'idkamin');
    }

    public function diskon()
    {
        return $this->belongsTo(Diskon::class, 'iddiskon', 'iddiskon');
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'idpelanggan', 'idpelanggan');
    }

    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class, 'no_bon', 'no_bon');
    }


}
