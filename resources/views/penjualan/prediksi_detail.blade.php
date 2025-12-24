@extends('layouts.app')

@section('content')
    <div class="container-fluid px-4">

        {{-- ================= PAGE HEADING ================= --}}
        <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
            <div>
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-project-diagram text-primary me-2"></i>
                    Detail Prediksi Random Forest
                </h1>
                <div class="small text-muted">
                    Penjabaran hasil perhitungan model
                </div>
            </div>

            <a href="{{ route('penjualan.prediksi') }}" class="btn btn-outline-secondary btn-sm shadow-sm">
                <i class="fas fa-arrow-left me-1"></i>
                Kembali
            </a>
        </div>

        {{-- ================= INFO RINGKAS ================= --}}
        <div class="row mb-4">

            {{-- PRODUK --}}
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="text-xs fw-bold text-primary text-uppercase mb-1">
                            Produk
                        </div>
                        <div class="h6 mb-0 fw-bold text-gray-800">
                            {{ $prediksi->produk->nama_produk }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- PERIODE --}}
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card border-left-secondary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="text-xs fw-bold text-secondary text-uppercase mb-1">
                            Periode
                        </div>
                        <div class="h6 mb-0 fw-bold text-gray-800">
                            {{ $prediksi->periode }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- HASIL --}}
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body">
                        <div class="text-xs fw-bold text-info text-uppercase mb-1">
                            Hasil Prediksi
                        </div>
                        <div class="h6 mb-0 fw-bold text-gray-800">
                            {{ number_format($prediksi->hasil_prediksi) }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- AKURASI --}}
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="text-xs fw-bold text-success text-uppercase mb-1">
                            Akurasi Model
                        </div>
                        <div class="h6 mb-0 fw-bold text-gray-800">
                            {{ $prediksi->akurasi_model }}%
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- ================= GRAFIK ================= --}}
        <div class="row mb-4">

            {{-- AKTUAL VS PREDIKSI --}}
            <div class="col-lg-6 mb-3">
                <div class="card shadow h-100">
                    <div class="card-header py-3">
                        <h6 class="m-0 fw-bold text-primary">
                            <i class="fas fa-balance-scale me-1"></i>
                            Aktual vs Prediksi
                        </h6>
                    </div>
                    <div class="card-body">
                        <canvas id="compareChart"></canvas>
                    </div>
                </div>
            </div>

            {{-- TREE --}}
            <div class="col-lg-6 mb-3">
                <div class="card shadow h-100">
                    <div class="card-header py-3">
                        <h6 class="m-0 fw-bold text-primary">
                            <i class="fas fa-sitemap me-1"></i>
                            Prediksi Tiap Decision Tree
                        </h6>
                    </div>
                    <div class="card-body">
                        <canvas id="treeChart"></canvas>
                    </div>
                </div>
            </div>

        </div>

        {{-- ================= DETAIL TREE ================= --}}
        <div class="card shadow mb-5">

            <div class="card-header py-3">
                <h6 class="m-0 fw-bold text-primary">
                    <i class="fas fa-table me-1"></i>
                    Detail Perhitungan Random Forest
                </h6>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Decision Tree</th>
                                <th class="text-end">Hasil Prediksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach (json_decode($prediksi->detail_tree, true) as $t)
                                <tr>
                                    <td>{{ $t['tree'] }}</td>
                                    <td class="text-end">
                                        {{ number_format($t['hasil']) }}
                                    </td>
                                </tr>
                            @endforeach
                            <tr class="table-success fw-bold">
                                <td>Prediksi Akhir (Rata-rata)</td>
                                <td class="text-end">
                                    {{ number_format($prediksi->hasil_prediksi) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    {{-- ================= CHART JS ================= --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // ===== TREE BAR CHART =====
        const treeLabels = {!! json_encode(collect(json_decode($prediksi->detail_tree, true))->pluck('tree')) !!};
        const treeValues = {!! json_encode(collect(json_decode($prediksi->detail_tree, true))->pluck('hasil')) !!};

        new Chart(document.getElementById('treeChart'), {
            type: 'bar',
            data: {
                labels: treeLabels,
                datasets: [{
                    label: 'Hasil Prediksi',
                    data: treeValues,
                    backgroundColor: '#4e73df'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        // ===== PIE AKTUAL VS PREDIKSI =====
        new Chart(document.getElementById('compareChart'), {
            type: 'pie',
            data: {
                labels: ['Aktual', 'Prediksi'],
                datasets: [{
                    data: [
                        {{ $prediksi->actual }},
                        {{ $prediksi->hasil_prediksi }}
                    ],
                    backgroundColor: ['#1cc88a', '#4e73df']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>
@endsection
