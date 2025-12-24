@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">

    {{-- ================= PAGE HEADING ================= --}}
    <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-chart-line text-primary me-2"></i>
                Prediksi Penjualan
            </h1>
            <div class="small text-muted">
                Metode Random Forest
            </div>
        </div>
    </div>

    {{-- ================= ALERT ================= --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-1"></i>
            {{ session('success') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle me-1"></i>
            {{ session('error') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ================= FORM PREDIKSI ================= --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 fw-bold text-primary">
                <i class="fas fa-cogs me-1"></i>
                Parameter Prediksi
            </h6>
        </div>

        <form method="POST"
              action="{{ route('penjualan.prediksi.run') }}">
            @csrf

            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            Produk
                        </label>
                        <select name="produk_id"
                                class="form-select"
                                required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach ($produk as $p)
                                <option value="{{ $p->id }}">
                                    {{ $p->nama_produk }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            Periode
                        </label>
                        <input type="month"
                               name="periode"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-md-4 d-flex align-items-end">
                        <button class="btn btn-primary w-100 shadow-sm">
                            <i class="fas fa-play me-1"></i>
                            Proses Prediksi
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- ================= HASIL PREDIKSI ================= --}}
    <div class="card shadow mb-4">

        <div class="card-header py-3">
            <h6 class="m-0 fw-bold text-primary">
                <i class="fas fa-table me-1"></i>
                Hasil Prediksi
            </h6>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-center">
                        <tr>
                            <th>Produk</th>
                            <th>Periode</th>
                            <th class="text-end">Hasil</th>
                            <th>Akurasi</th>
                            <th>Model</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($prediksi as $p)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $p->produk->nama_produk }}
                                </td>

                                <td class="text-center">
                                    {{ $p->periode }}
                                </td>

                                <td class="text-end">
                                    {{ number_format($p->hasil_prediksi) }}
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-success">
                                        {{ $p->akurasi_model }}%
                                    </span>
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-info text-dark">
                                        {{ $p->model }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('penjualan.prediksi.show', $p->id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6"
                                    class="text-center text-muted py-4">
                                    <i class="fas fa-chart-bar fa-2x mb-2 d-block"></i>
                                    Belum ada hasil prediksi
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
