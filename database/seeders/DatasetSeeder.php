<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DatasetSeeder extends Seeder
{
    public function run(): void
    {
        $penjualan = DB::table('penjualan')->get();

        foreach ($penjualan as $item) {

            // Ambil harga dari produk
            $produk = DB::table('produk')
                ->where('id', $item->produk_id)
                ->first();

            $tanggal = Carbon::parse($item->tanggal_penjualan);

            DB::table('dataset')->insert([
                'penjualan_id'   => $item->id,
                'kategori'       => $item->kategori,           // ENUM
                'harga'          => $produk->harga,            // dari produk
                'jumlah_terjual' => $item->jumlah_terjual,
                'wilayah'        => $item->wilayah,
                'periode'        => $tanggal->format('Y-m'),   // 2024-01
                'bulan'          => $tanggal->month,           // 1–12
                'tahun'          => $tanggal->year,            // 2024
                'waktu'          => now(),                      // waktu import
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);
        }
    }
}
