@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">

    {{-- ================= PAGE HEADING ================= --}}
    <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-tachometer-alt text-primary me-2"></i>
                Dashboard
            </h1>
            <div class="small text-muted">
                Selamat datang, <strong>{{ $user->name }}</strong>
            </div>
        </div>
    </div>

    {{-- ================= STATISTIC CARDS ================= --}}
    <div class="row">

        {{-- PRODUK --}}
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs fw-bold text-primary text-uppercase mb-1">
                            Total Produk
                        </div>
                        <div class="h5 mb-0 fw-bold text-gray-800">
                            {{ $totalProduk }}
                        </div>
                    </div>
                    <i class="fas fa-box fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>

        {{-- PENJUALAN --}}
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs fw-bold text-success text-uppercase mb-1">
                            Total Penjualan
                        </div>
                        <div class="h5 mb-0 fw-bold text-gray-800">
                            {{ $totalPenjualan }}
                        </div>
                    </div>
                    <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>

        {{-- DATASET --}}
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs fw-bold text-warning text-uppercase mb-1">
                            Dataset
                        </div>
                        <div class="h5 mb-0 fw-bold text-gray-800">
                            {{ $totalDataset }}
                        </div>
                    </div>
                    <i class="fas fa-database fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>

        {{-- PREDIKSI --}}
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs fw-bold text-danger text-uppercase mb-1">
                            Prediksi
                        </div>
                        <div class="h5 mb-0 fw-bold text-gray-800">
                            {{ $totalPrediksi }}
                        </div>
                    </div>
                    <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- ================= TABLE ================= --}}
    <div class="card shadow mb-4">

        <div class="card-header py-3">
            <h6 class="m-0 fw-bold text-primary">
                <i class="fas fa-clock me-1"></i>
                Penjualan Terbaru
            </h6>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-center">
                        <tr>
                            <th>Tanggal</th>
                            <th>Produk</th>
                            <th>Wilayah</th>
                            <th class="text-end">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($penjualanTerbaru as $item)
                            <tr>
                                <td class="text-center">
                                    {{ \Carbon\Carbon::parse($item->tanggal_penjualan)->format('d-m-Y') }}
                                </td>
                                <td class="fw-semibold">
                                    {{ $item->produk->nama_produk ?? '-' }}
                                </td>
                                <td>{{ $item->wilayah }}</td>
                                <td class="text-end">
                                    {{ number_format($item->jumlah_terjual) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                    Belum ada data penjualan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>
@endsection
