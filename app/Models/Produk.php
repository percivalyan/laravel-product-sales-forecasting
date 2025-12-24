<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';

    protected $fillable = [
        'nama_produk',
        'kategori_produk',
        'harga',
        'stok',
    ];

    public function penjualan()
    {
        return $this->hasMany(Penjualan::class);
    }
}
