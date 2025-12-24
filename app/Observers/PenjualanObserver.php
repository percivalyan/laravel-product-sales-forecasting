<?php

namespace App\Observers;

use App\Models\Penjualan;
use App\Models\Dataset;
use Carbon\Carbon;

class PenjualanObserver
{
    public function created(Penjualan $penjualan): void
    {
        $penjualan->load('produk');

        Dataset::updateOrCreate(
            ['penjualan_id' => $penjualan->id],
            $this->datasetPayload($penjualan)
        );
    }

    public function updated(Penjualan $penjualan): void
    {
        $penjualan->load('produk');

        if ($penjualan->dataset) {
            $penjualan->dataset->update(
                $this->datasetPayload($penjualan)
            );
        }
    }

    public function deleted(Penjualan $penjualan): void
    {
        Dataset::where('penjualan_id', $penjualan->id)->delete();
    }

    private function datasetPayload(Penjualan $penjualan): array
    {
        $tanggal = Carbon::parse($penjualan->tanggal_penjualan);

        return [
            'kategori'        => $penjualan->kategori,
            'harga'           => $penjualan->produk->harga,
            'jumlah_terjual'  => $penjualan->jumlah_terjual, // ✅ FIX
            'wilayah'         => $penjualan->wilayah,
            'periode'         => $tanggal->format('Y-m'),
            'bulan'           => $tanggal->month,
            'tahun'           => $tanggal->year,
            'waktu'           => $penjualan->tanggal_penjualan,
        ];
    }
}
