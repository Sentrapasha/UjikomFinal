<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $primaryKey = 'idbarang';
    protected $fillable = [
        'photo',
        'namabarang',
        'harga',
        'stok',
        'satuan',
    ];

    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class, 'idbarang', 'idbarang');
    }
}
