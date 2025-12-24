<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Prediksi extends Model
{
    use HasFactory;

    protected $table = 'prediksi';

    protected $fillable = [
        'user_id',
        'produk_id',
        'periode',
        'hasil_prediksi',
        'akurasi_model',
        'model',
        'detail_tree',
        'actual',
    ];

     protected $casts = [
        'detail_tree' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}
