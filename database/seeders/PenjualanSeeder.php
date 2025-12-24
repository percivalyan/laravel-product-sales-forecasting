<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PenjualanSeeder extends Seeder
{
    public function run(): void
    {
        $userId = 1;

        // Produk tetap: Kulkas 2 Pintu
        $produkId = DB::table('produk')
            ->where('nama_produk', 'Kulkas 2 Pintu')
            ->value('id');

        /**
         * DATA: Country → Category → [Jan..Jun]
         * null = tanda "-" pada tabel
         */

        $data = [

            'ARAB SAUDI' => [
                'product_result' => [1895, 566, 963, 854, 2426, 694],
                'sales_result'   => [1522, 1467, 617, 1255, 2012, 1122],
            ],

            'ARGENTINA' => [
                'product_result' => [null, null, null, null, null, null],
                'sales_result'   => [null, null, null, null, null, null],
            ],

            'AUSTRALIA' => [
                'product_result' => [4382, 1376, 4313, 5667, 5330, 2787],
                'sales_result'   => [3135, 2830, 3555, 4768, 3831, 5779],
            ],

            'BRAZIL' => [
                'product_result' => [7987, 5542, 8883, 8028, 10014, 5682],
                'sales_result'   => [8844, 5762, 9179, 7703, 5424, 8575],
            ],

            'EUROPE' => [
                'product_result' => [1230, 1583, 3404, 4040, 3158, 1951],
                'sales_result'   => [1788, 1417, 2984, 4403, 1538, 3035],
            ],

            'KOREA' => [
                'product_result' => [7576, 5707, 13459, 10014, 16209, 14659],
                'sales_result'   => [7183, 8389, 11132, 12582, 11593, 14393],
            ],

            'LOCAL' => [
                'product_result' => [46428, 43841, 42176, 39452, 50094, 48164],
                'sales_result'   => [50892, 44136, 43482, 39870, 47989, 48255],
            ],

            'MALAYSIA' => [
                'product_result' => [1664, 2557, 2556, 2203, 2329, 2834],
                'sales_result'   => [2042, 1957, 2475, 2570, 2032, 3257],
            ],

            'NIGERIA' => [
                'product_result' => [7964, 2079, 2480, 3848, 3289, 4563],
                'sales_result'   => [7964, 2079, 2480, 3817, 1689, 5294],
            ],

            'PANAMA' => [
                'product_result' => [2783, 7949, 5375, 5237, 8676, 10437],
                'sales_result'   => [477, 9009, 5253, 3020, 8694, 7873],
            ],

            'PHILIPPINES' => [
                'product_result' => [9824, 7758, 5246, 4734, 9662, 7379],
                'sales_result'   => [9382, 9461, 5973, 4387, 6934, 6996],
            ],

            'SINGAPORE' => [
                'product_result' => [643, 473, 397, 389, 787, 787],
                'sales_result'   => [414, 657, 694, 310, 710, 644],
            ],

            'TAIWAN' => [
                'product_result' => [2293, 1361, 946, 792, 3595, 2445],
                'sales_result'   => [4113, 1532, 741, 601, 3616, 2381],
            ],

            'THAILAND' => [
                'product_result' => [15188, 10174, 10491, 6452, 16442, 8722],
                'sales_result'   => [14723, 11731, 9058, 8323, 12565, 10471],
            ],

            'USA' => [
                'product_result' => [15548, 17893, 15796, 15976, 22492, 18460],
                'sales_result'   => [22986, 36285, 27503, 28109, 32532, 43001],
            ],

            'VIETNAM' => [
                'product_result' => [3168, 2019, 7253, 5262, 7685, 5679],
                'sales_result'   => [4445, 1016, 6967, 5931, 6313, 6594],
            ],

            'CHILE' => [
                'product_result' => [501, 333, 1423, 954, 1983, 719],
                'sales_result'   => [710, 400, 910, 1316, 1000, 1525],
            ],
            'COLUMBIA' => [
                'product_result' => [1517, 146, 2463, 949, 3129, 3094],
                'sales_result'   => [1553, 833, 2076, 931, 2520, 2130],
            ],
            'INDIA' => [
                'product_result' => [1153, 1040, 551, 939, 1031, 755],
                'sales_result'   => [null, 1648, 825, 766, 990, 1210],
            ],
            'MAROKO' => [
                'product_result' => [294, 701, 999, 393, 439, null],
                'sales_result'   => [525, 289, 1333, 413, 165, 331],
            ],
            'MEXICO' => [
                'product_result' => [2576, 936, 1614, 1180, 1528, 3353],
                'sales_result'   => [3173, 896, 1655, 1339, 731, 2487],
            ],
            'PERU' => [
                'product_result' => [9563, 3820, 6820, 4512, 4808, 3734],
                'sales_result'   => [10081, 3766, 5853, 5235, 2853, 5466],
            ],
            'HONGKONG' => [
                'product_result' => [228, 318, 503, 30, 778, 570],
                'sales_result'   => [null, 610, 301, 229, 652, 354],
            ],
            'IRAQ' => [
                'product_result' => [null, 958, 573, 998, 226, 3434],
                'sales_result'   => [null, 762, 427, 1078, 339, 1873],
            ],
            'ISRAEL' => [
                'product_result' => [1643, 170, 1593, 816, 1386, 1032],
                'sales_result'   => [2417, 220, 1216, 1188, 854, 1502],
            ],
        ];

        foreach ($data as $wilayah => $categories) {
            foreach ($categories as $kategori => $values) {
                foreach ($values as $index => $jumlah) {

                    // Skip data "-"
                    if (is_null($jumlah)) {
                        continue;
                    }

                    DB::table('penjualan')->insert([
                        'user_id'           => $userId,
                        'produk_id'         => $produkId,
                        'wilayah'           => $wilayah,
                        'kategori'          => $kategori, // ENUM
                        'tanggal_penjualan' => Carbon::create(2024, $index + 1, 28),
                        'jumlah_terjual'    => $jumlah,
                        'created_at'        => now(),
                        'updated_at'        => now(),
                    ]);
                }
            }
        }
    }
}
