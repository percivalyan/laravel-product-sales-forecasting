<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Produk;
use App\Models\Penjualan;
use App\Models\Dataset;
use App\Models\Prediksi;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $totalProduk     = Produk::count();
        $totalPenjualan  = Penjualan::count();
        $totalDataset    = Dataset::count();
        $totalPrediksi   = Prediksi::count();
        $totalUser       = User::count();

        $penjualanTerbaru = Penjualan::with('produk')
            ->orderBy('tanggal_penjualan', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'user',
            'totalProduk',
            'totalPenjualan',
            'totalDataset',
            'totalPrediksi',
            'totalUser',
            'penjualanTerbaru'
        ));
    }
}
