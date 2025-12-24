@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Tambah Penjualan</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('penjualan.index') }}">Penjualan</a></li>
        <li class="breadcrumb-item active">Tambah</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-plus me-1"></i> Form Penjualan
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('penjualan.store') }}">
                @csrf

                {{-- PRODUK --}}
                <div class="mb-3">
                    <label class="form-label">Produk</label>
                    <select name="produk_id" class="form-select" required>
                        <option value="">-- Pilih Produk --</option>
                        @foreach($produk as $p)
                            <option value="{{ $p->id }}">{{ $p->nama_produk }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- KATEGORI ENUM --}}
                <div class="mb-3">
                    <label class="form-label">Kategori Hasil</label>
                    <select name="kategori" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="product_result">Product Result</option>
                        <option value="sales_result">Sales Result</option>
                    </select>
                </div>

                {{-- WILAYAH --}}
                <div class="mb-3">
                    <label class="form-label">Wilayah</label>
                    <input type="text" name="wilayah" class="form-control" required>
                </div>

                {{-- TANGGAL --}}
                <div class="mb-3">
                    <label class="form-label">Tanggal Penjualan</label>
                    <input type="date" name="tanggal_penjualan" class="form-control" required>
                </div>

                {{-- JUMLAH --}}
                <div class="mb-3">
                    <label class="form-label">Jumlah Terjual</label>
                    <input type="number" name="jumlah_terjual" class="form-control" min="1" required>
                </div>

                <button class="btn btn-success">
                    <i class="fas fa-save me-1"></i> Simpan
                </button>
                <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
