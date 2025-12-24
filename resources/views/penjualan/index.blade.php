@extends('layouts.app')

@section('content')
    <div class="container-fluid px-4">

        {{-- ================= PAGE HEADING ================= --}}
        <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
            <div>
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-shopping-cart text-primary me-2"></i>
                    Data Penjualan
                </h1>
                <div class="small text-muted">
                    Data penjualan historis
                </div>
            </div>

            <a href="{{ route('penjualan.create') }}" class="btn btn-primary btn-sm shadow-sm">
                <i class="fas fa-plus fa-sm me-1"></i>
                Tambah Penjualan
            </a>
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

        {{-- ================= CARD TABLE ================= --}}
        <div class="card shadow mb-4">

            <div class="card-header py-3 d-flex align-items-center">
                <h6 class="m-0 fw-bold text-primary">
                    <i class="fas fa-list me-1"></i>
                    Daftar Penjualan
                </h6>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-center">
                            <tr>
                                <th width="5%">#</th>
                                <th class="text-start">Produk</th>
                                <th>Kategori</th>
                                <th>Wilayah</th>
                                <th>Tanggal</th>
                                <th class="text-end">Jumlah</th>
                                <th>Status Dataset</th>
                                <th width="8%">Import</th>
                                <th width="8%">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($penjualan as $i => $p)
                                <tr>
                                    <td class="text-center">{{ $i + 1 }}</td>

                                    <td class="fw-semibold">
                                        {{ $p->produk->nama_produk }}
                                    </td>

                                    <td class="text-center">
                                        <span class="badge bg-info text-dark">
                                            {{ ucfirst(str_replace('_', ' ', $p->kategori)) }}
                                        </span>
                                    </td>

                                    <td>{{ $p->wilayah }}</td>

                                    <td class="text-center">
                                        {{ $p->tanggal_penjualan->format('d-m-Y') }}
                                    </td>

                                    <td class="text-end">
                                        {{ number_format($p->jumlah_terjual) }}
                                    </td>

                                    {{-- STATUS DATASET --}}
                                    <td class="text-center">
                                        @if ($p->dataset_exists)
                                            <span class="badge bg-success">
                                                <i class="fas fa-check me-1"></i>
                                                Sudah Import
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-clock me-1"></i>
                                                Belum Import
                                            </span>
                                        @endif
                                    </td>

                                    {{-- IMPORT --}}
                                    <td class="text-center">
                                        @if ($p->dataset_exists)
                                            <form action="{{ route('penjualan.cancelImport', $p->id) }}" method="POST"
                                                class="d-inline" onsubmit="return confirm('Batalkan import dataset ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        @else
                                            <button class="btn btn-sm btn-outline-success" data-bs-toggle="modal"
                                                data-bs-target="#importModal{{ $p->id }}">
                                                <i class="fas fa-file-import"></i>
                                            </button>
                                        @endif
                                    </td>

                                    {{-- AKSI --}}
                                    <td class="text-center">
                                        <a href="{{ route('penjualan.edit', $p->id) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">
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

    {{-- ================= MODAL IMPORT ================= --}}
    @foreach ($penjualan as $p)
        <div class="modal fade" id="importModal{{ $p->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <form action="{{ route('penjualan.import', $p->id) }}" method="POST">
                    @csrf

                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">
                                <i class="fas fa-file-import me-1"></i>
                                Import Dataset
                            </h5>
                            <button class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Waktu Dataset
                                </label>
                                <input type="date" name="waktu" class="form-control" required>
                            </div>

                            <div class="alert alert-info mb-0">
                                <i class="fas fa-info-circle me-1"></i>
                                Data penjualan ini akan disalin ke tabel dataset.
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button class="btn btn-secondary" data-bs-dismiss="modal">
                                Batal
                            </button>
                            <button class="btn btn-success">
                                Import
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
@endsection
