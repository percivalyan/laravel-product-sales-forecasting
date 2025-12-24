@extends('layouts.app')

@section('title', 'Data Produk')

@section('content')
    <div class="container-fluid px-4">

        {{-- ================= PAGE HEADING ================= --}}
        <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
            <div>
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-box text-primary me-2"></i>
                    Data Produk
                </h1>
                <div class="small text-muted">
                    Manajemen data produk
                </div>
            </div>

            <a href="{{ route('produk.create') }}" class="btn btn-primary btn-sm shadow-sm">
                <i class="fas fa-plus fa-sm me-1"></i>
                Tambah Produk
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

        {{-- ================= CARD TABLE ================= --}}
        <div class="card shadow mb-4">

            <div class="card-header py-3">
                <h6 class="m-0 fw-bold text-primary">
                    <i class="fas fa-table me-1"></i>
                    Daftar Produk
                </h6>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-center">
                            <tr>
                                <th width="5%">No</th>
                                <th class="text-start">Nama Produk</th>
                                <th>Kategori</th>
                                <th width="15%" class="text-end">Harga</th>
                                <th width="10%">Stok</th>
                                <th width="20%">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($produk as $index => $item)
                                <tr>
                                    <td class="text-center">
                                        {{ $index + 1 }}
                                    </td>

                                    <td class="fw-semibold">
                                        {{ $item->nama_produk }}
                                    </td>

                                    <td class="text-center">
                                        <span class="badge bg-info text-dark">
                                            {{ $item->kategori }}
                                        </span>
                                    </td>

                                    <td class="text-end">
                                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                                    </td>

                                    <td class="text-center">
                                        {{ $item->stok }}
                                    </td>

                                    <td class="text-center">
                                        <a href="{{ route('produk.edit', $item->id) }}"
                                            class="btn btn-sm btn-outline-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('produk.destroy', $item->id) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="fas fa-box-open fa-2x mb-2 d-block"></i>
                                        Data produk belum tersedia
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
