<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('produk')->insert([
            [
                'nama_produk'    => 'Kulkas 2 Pintu',
                'kategori_produk'=> 'Kulkas',
                'harga'          => 3500000,
                'stok'           => 5000,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'nama_produk'    => 'Kulkas 1 Pintu',
                'kategori_produk'=> 'Kulkas',
                'harga'          => 2500000,
                'stok'           => 5000,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
        ]);
    }
}
