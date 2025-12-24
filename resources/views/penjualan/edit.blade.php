@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Edit Penjualan</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('penjualan.index') }}">Penjualan</a></li>
        <li class="breadcrumb-item active">Edit</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-edit me-1"></i> Edit Data Penjualan
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('penjualan.update', $penjualan->id) }}">
                @csrf
                @method('PUT')

                {{-- PRODUK --}}
                <div class="mb-3">
                    <label class="form-label">Produk</label>
                    <select name="produk_id" class="form-select" required>
                        @foreach($produk as $p)
                            <option value="{{ $p->id }}"
                                {{ $penjualan->produk_id == $p->id ? 'selected' : '' }}>
                                {{ $p->nama_produk }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- KATEGORI --}}
                <div class="mb-3">
                    <label class="form-label">Kategori Hasil</label>
                    <select name="kategori" class="form-select" required>
                        <option value="product_result"
                            {{ $penjualan->kategori === 'product_result' ? 'selected' : '' }}>
                            Product Result
                        </option>
                        <option value="sales_result"
                            {{ $penjualan->kategori === 'sales_result' ? 'selected' : '' }}>
                            Sales Result
                        </option>
                    </select>
                </div>

                {{-- WILAYAH --}}
                <div class="mb-3">
                    <label class="form-label">Wilayah</label>
                    <input type="text" name="wilayah" class="form-control"
                           value="{{ $penjualan->wilayah }}" required>
                </div>

                {{-- TANGGAL --}}
                <div class="mb-3">
                    <label class="form-label">Tanggal Penjualan</label>
                    <input type="date" name="tanggal_penjualan" class="form-control"
                           value="{{ $penjualan->tanggal_penjualan->format('Y-m-d') }}" required>
                </div>

                {{-- JUMLAH --}}
                <div class="mb-3">
                    <label class="form-label">Jumlah Terjual</label>
                    <input type="number" name="jumlah_terjual" class="form-control"
                           value="{{ $penjualan->jumlah_terjual }}" min="1" required>
                </div>

                <button class="btn btn-success">
                    <i class="fas fa-save me-1"></i> Update
                </button>
                <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
