<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Dataset extends Model
{
    use HasFactory;

    protected $table = 'dataset';

    protected $fillable = [
        'penjualan_id',
        'kategori',
        'harga',
        'jumlah_terjual',
        'wilayah',
        'periode',
        'bulan',
        'tahun',
        'waktu',
    ];

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class);
    }

    /**
     * =========================
     * IMPORT DATASET
     * =========================
     */
    public static function importFromPenjualan(Penjualan $penjualan, $waktu)
    {
        $tanggal = Carbon::parse($penjualan->tanggal_penjualan);

        return self::updateOrCreate(
            [
                'penjualan_id' => $penjualan->id,
            ],
            [
                'kategori'        => $penjualan->kategori,
                'harga'           => $penjualan->produk->harga,
                'jumlah_terjual'  => $penjualan->jumlah_terjual,
                'wilayah'         => $penjualan->wilayah,
                'periode'         => $tanggal->format('Y-m'),
                'bulan'           => $tanggal->month,
                'tahun'           => $tanggal->year,
                'waktu'           => $waktu,
            ]
        );
    }

    /**
     * =========================
     * CANCEL IMPORT
     * =========================
     */
    public static function cancelImportByPenjualan($penjualanId)
    {
        return self::where('penjualan_id', $penjualanId)->delete();
    }
}
