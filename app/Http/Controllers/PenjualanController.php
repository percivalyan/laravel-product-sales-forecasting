<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\Dataset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenjualanController extends Controller
{
    public function index()
    {
        $penjualan = Penjualan::with(['produk', 'dataset'])
            ->orderBy('tanggal_penjualan', 'desc')
            ->get();

        return view('penjualan.index', compact('penjualan'));
    }

    public function create()
    {
        $produk = Produk::orderBy('nama_produk')->get();
        return view('penjualan.create', compact('produk'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id'         => 'required|exists:produk,id',
            'wilayah'           => 'required|string|max:100',
            'kategori'          => 'required|in:product_result,sales_result',
            'tanggal_penjualan' => 'required|date',
            'jumlah_terjual'    => 'required|integer|min:1',
        ]);

        Penjualan::create([
            'user_id'           => Auth::id(),
            'produk_id'         => $request->produk_id,
            'wilayah'           => $request->wilayah,
            'kategori'          => $request->kategori,
            'tanggal_penjualan' => $request->tanggal_penjualan,
            'jumlah_terjual'    => $request->jumlah_terjual,
        ]);

        return redirect()
            ->route('penjualan.index')
            ->with('success', 'Data penjualan berhasil disimpan');
    }

    public function edit(Penjualan $penjualan)
    {
        $produk = Produk::orderBy('nama_produk')->get();
        return view('penjualan.edit', compact('penjualan', 'produk'));
    }

    public function update(Request $request, Penjualan $penjualan)
    {
        $request->validate([
            'produk_id'         => 'required|exists:produk,id',
            'wilayah'           => 'required|string|max:100',
            'kategori'          => 'required|in:product_result,sales_result',
            'tanggal_penjualan' => 'required|date',
            'jumlah_terjual'    => 'required|integer|min:1',
        ]);

        $penjualan->update($request->only([
            'produk_id',
            'wilayah',
            'kategori',
            'tanggal_penjualan',
            'jumlah_terjual',
        ]));

        return redirect()
            ->route('penjualan.index')
            ->with('success', 'Data penjualan berhasil diperbarui');
    }

    /**
     * ==========================
     * IMPORT DATASET
     * ==========================
     */
    public function import(Request $request, Penjualan $penjualan)
    {
        $request->validate([
            'waktu' => 'required|date',
        ]);

        $penjualan->load('produk');

        Dataset::importFromPenjualan($penjualan, $request->waktu);

        return redirect()
            ->route('penjualan.index')
            ->with('success', 'Data berhasil di-import ke dataset');
    }

    public function dataset(Request $request)
    {
        $produkId = $request->produk_id;

        $dataset = Dataset::with('penjualan.produk')
            ->when($produkId, function ($q) use ($produkId) {
                $q->whereHas('penjualan', function ($q2) use ($produkId) {
                    $q2->where('produk_id', $produkId);
                });
            })
            ->orderBy('waktu', 'desc')
            ->get();

        $produk = Produk::orderBy('nama_produk')->get();

        return view('penjualan.dataset', compact('dataset', 'produk', 'produkId'));
    }

    public function cancelImport(Penjualan $penjualan)
    {
        if (!$penjualan->dataset) {
            return redirect()
                ->route('penjualan.index')
                ->with('error', 'Data belum di-import');
        }

        Dataset::cancelImportByPenjualan($penjualan->id);

        return redirect()
            ->route('penjualan.index')
            ->with('success', 'Import dataset berhasil dibatalkan');
    }
}
