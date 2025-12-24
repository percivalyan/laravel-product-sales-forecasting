@extends('layouts.app')

@section('content')
    <div class="container-fluid px-4">

        {{-- ================= PAGE HEADING ================= --}}
        <h1 class="mt-4">
            <i class="fas fa-database text-primary me-2"></i>
            Dataset Penjualan (Pivot)
        </h1>

        <div class="card shadow-sm mt-3">

            {{-- ================= CARD HEADER ================= --}}
            <div class="card-header bg-white d-flex justify-content-between align-items-center">

                {{-- FILTER PRODUK --}}
                <form method="GET" class="d-flex gap-2 mb-0">
                    <select name="produk_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- Semua Produk --</option>
                        @foreach ($produk as $p)
                            <option value="{{ $p->id }}" {{ ($produkId ?? '') == $p->id ? 'selected' : '' }}>
                                {{ $p->nama_produk }}
                            </option>
                        @endforeach
                    </select>
                </form>

                {{-- EXPORT --}}
                <div class="d-flex gap-2">
                    <button type="button" onclick="exportExcel()" class="btn btn-success btn-sm">
                        <i class="fas fa-file-excel"></i> Excel
                    </button>

                    <button type="button" onclick="exportPDF()" class="btn btn-danger btn-sm">
                        <i class="fas fa-file-pdf"></i> PDF
                    </button>
                </div>
            </div>

            {{-- ================= CARD BODY ================= --}}
            <div class="card-body p-0">

                @php
                    $periodes = $dataset->pluck('periode')->unique()->sort()->values();
                    $pivot = $dataset->groupBy(['wilayah', 'kategori', 'periode']);
                @endphp

                {{-- INFO PRODUK --}}
                @if (!empty($produkId))
                    <div class="alert alert-info m-3 py-2">
                        Menampilkan dataset untuk produk:
                        <strong>
                            {{ optional($produk->firstWhere('id', $produkId))->nama_produk }}
                        </strong>
                    </div>
                @endif

                {{-- ================= TABLE ================= --}}
                <div class="table-responsive" style="max-height: 70vh;">
                    <table id="datasetTable" class="table table-hover table-sm align-middle mb-0">

                        {{-- TABLE HEAD --}}
                        <thead class="table-light text-center sticky-top">
                            <tr>
                                <th rowspan="2">Country</th>
                                <th rowspan="2">Category</th>
                                <th colspan="{{ $periodes->count() }}">Values</th>
                            </tr>
                            <tr>
                                @foreach ($periodes as $p)
                                    <th class="text-nowrap">{{ $p }}</th>
                                @endforeach
                            </tr>
                        </thead>

                        {{-- TABLE BODY --}}
                        <tbody>
                            @forelse ($pivot as $wilayah => $categories)
                                @php $rowspanWilayah = $categories->count(); @endphp

                                @foreach ($categories as $kategori => $periodeData)
                                    <tr>
                                        {{-- WILAYAH --}}
                                        @if ($loop->first)
                                            <td rowspan="{{ $rowspanWilayah }}"
                                                class="fw-bold text-center bg-light text-primary align-middle">
                                                {{ strtoupper($wilayah) }}
                                            </td>
                                        @endif

                                        {{-- KATEGORI --}}
                                        <td class="fw-semibold">
                                            {{ ucfirst(str_replace('_', ' ', $kategori)) }}
                                        </td>

                                        {{-- NILAI --}}
                                        @foreach ($periodes as $p)
                                            @php
                                                $value = ($periodeData[$p] ?? collect())->sum('jumlah_terjual');
                                            @endphp
                                            <td class="text-end">
                                                {{ number_format($value) }}
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            @empty
                                <tr>
                                    <td colspan="{{ 2 + $periodes->count() }}" class="text-center text-muted py-4">
                                        <i class="fas fa-database me-1"></i>
                                        Tidak ada data dataset
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                        {{-- TABLE FOOT --}}
                        @if ($dataset->count())
                            <tfoot class="table-secondary fw-bold">
                                <tr>
                                    <td colspan="2" class="text-center">
                                        Grand Total
                                    </td>
                                    @foreach ($periodes as $p)
                                        <td class="text-end">
                                            {{ number_format($dataset->where('periode', $p)->sum('jumlah_terjual')) }}
                                        </td>
                                    @endforeach
                                </tr>
                            </tfoot>
                        @endif

                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

{{-- ================= SCRIPTS ================= --}}
@section('scripts')
    {{-- SHEETJS --}}
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

    {{-- JSPDF --}}
    <script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jspdf-autotable@3.5.29/dist/jspdf.plugin.autotable.min.js"></script>

    <script>
        function exportExcel() {
            const table = document.getElementById('datasetTable');
            const wb = XLSX.utils.table_to_book(table, {
                sheet: 'Dataset'
            });

            let filename = 'dataset_penjualan';
            @if (!empty($produkId))
                filename += '_{{ optional($produk->firstWhere('id', $produkId))->nama_produk }}';
            @endif

            XLSX.writeFile(wb, filename + '.xlsx');
        }

        function exportPDF() {
            const {
                jsPDF
            } = window.jspdf;
            const doc = new jsPDF('l', 'mm', 'a4');

            let title = 'Dataset Penjualan';
            @if (!empty($produkId))
                title += ' - {{ optional($produk->firstWhere('id', $produkId))->nama_produk }}';
            @endif

            doc.setFontSize(14);
            doc.text(title, 14, 15);

            doc.autoTable({
                html: '#datasetTable',
                startY: 20,
                theme: 'grid',
                styles: {
                    fontSize: 8,
                    halign: 'right'
                },
                headStyles: {
                    halign: 'center'
                },
                columnStyles: {
                    0: {
                        halign: 'center'
                    },
                    1: {
                        halign: 'left'
                    }
                }
            });

            doc.save(title.replace(/\s+/g, '_').toLowerCase() + '.pdf');
        }
    </script>
@endsection
