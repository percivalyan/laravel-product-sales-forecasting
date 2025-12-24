<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $table = 'penjualan';

    protected $fillable = [
        'user_id',
        'produk_id',
        'wilayah',
        'tanggal_penjualan',
        'jumlah_terjual',
        'kategori', // ENUM: product_result | sales_result
    ];

    protected $casts = [
        'tanggal_penjualan' => 'date',
    ];

    // ================= RELATION =================

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    public function dataset()
    {
        return $this->hasOne(Dataset::class);
    }

    // ================= ACCESSOR =================

    public function getDatasetExistsAttribute()
    {
        return $this->dataset()->exists();
    }
}
