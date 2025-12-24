<?php

namespace App\Http\Controllers;

use App\Models\Dataset;
use App\Models\Produk;
use App\Models\Prediksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PrediksiController extends Controller
{
    public function index()
    {
        $produk = Produk::orderBy('nama_produk')->get();

        $prediksi = Prediksi::with('produk')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('penjualan.prediksi', compact('produk', 'prediksi'));
    }

    public function predict(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produk,id',
            'periode'   => 'required|string|max:20',
        ]);

        // =========================
        // DATASET
        // =========================
        $data = Dataset::whereHas('penjualan', function ($q) use ($request) {
            $q->where('produk_id', $request->produk_id);
        })->get();

        if ($data->count() < 5) {
            return back()->with('error', 'Data tidak cukup untuk prediksi');
        }

        // =========================
        // RANDOM FOREST (SIMPLIFIED)
        // =========================
        $trees = 10;
        $predictions = [];
        $treeResults = [];

        for ($i = 1; $i <= $trees; $i++) {
            $sample = $data->random((int)($data->count() * 0.7));
            $avg = round($sample->avg('jumlah_terjual'), 2);

            $predictions[] = $avg;
            $treeResults[] = [
                'tree'  => 'Tree ' . $i,
                'hasil' => $avg
            ];
        }

        // =========================
        // FINAL PREDICTION
        // =========================
        $hasilPrediksi = round(array_sum($predictions) / count($predictions));

        // =========================
        // AKURASI SEDERHANA
        // =========================
        $actual = round($data->avg('jumlah_terjual'), 2);
        $akurasi = max(0, 100 - abs($actual - $hasilPrediksi));

        // =========================
        // SIMPAN KE DATABASE
        // =========================
        Prediksi::create([
            'user_id'        => Auth::id(),
            'produk_id'      => $request->produk_id,
            'periode'        => $request->periode,
            'hasil_prediksi' => $hasilPrediksi,
            'akurasi_model'  => round($akurasi, 2),
            'model'          => 'Random Forest',
            'detail_tree'    => json_encode($treeResults),
            'actual'         => $actual,
        ]);

        return redirect()
            ->route('penjualan.prediksi')
            ->with('success', 'Prediksi berhasil dibuat');
    }

    public function show($id)
    {
        $prediksi = Prediksi::with('produk')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('penjualan.prediksi_detail', compact('prediksi'));
    }
}
