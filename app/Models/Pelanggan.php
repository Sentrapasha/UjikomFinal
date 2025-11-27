<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $primaryKey = 'idpelanggan';
    protected $fillable = [
        'namapelanggan',
        'email',
        'telepon'
    ];

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class,'idpelanggan','idpelanggan');
    }
}
