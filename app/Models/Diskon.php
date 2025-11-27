<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diskon extends Model
{
    protected $primaryKey = 'iddiskon';
    protected $fillable = [
        'kode',
        'nilai',
        'valid_from',
        'valid_until',
    ];

    public function scopeActive($query)
    {
        return $query->where(function($q){
            $q->whereNull('valid_from')->orWhere('valid_from', '<=', now()->toDateString());
        })->where(function($q){
            $q->whereNull('valid_until')->orWhere('valid_until', '>=', now()->toDateString());
        });
    }

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class,'iddiskon','iddiskon');
    }
}
