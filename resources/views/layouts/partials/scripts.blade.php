{{-- ================= BOOTSTRAP ================= --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
        crossorigin="anonymous"></script>

{{-- ================= SB ADMIN CORE ================= --}}
<script src="{{ asset('assets/sbadmin/js/scripts.js') }}"></script>

{{-- ================= CHART.JS ================= --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js"
        crossorigin="anonymous"></script>

{{-- (Opsional) SB Admin Chart Demo --}}
<script src="{{ asset('assets/sbadmin/assets/demo/chart-area-demo.js') }}"></script>
<script src="{{ asset('assets/sbadmin/assets/demo/chart-bar-demo.js') }}"></script>

{{-- ================= SIMPLE DATATABLE ================= --}}
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"
        crossorigin="anonymous"></script>

<script src="{{ asset('assets/sbadmin/js/datatables-simple-demo.js') }}"></script>

{{-- =====================================================
     🔥 TAMBAHAN WAJIB UNTUK EXPORT (INI YANG KURANG)
===================================================== --}}

{{-- SHEETJS (EXCEL) --}}
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

{{-- JSPDF (PDF) --}}
<script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jspdf-autotable@3.5.29/dist/jspdf.plugin.autotable.min.js"></script>

{{-- ================= SCRIPT EXPORT ================= --}}
<script>
/**
 * EXPORT EXCEL
 */
function exportExcel() {
    const table = document.getElementById('datasetTable');
    if (!table) {
        alert('Tabel dataset tidak ditemukan');
        return;
    }

    const wb = XLSX.utils.table_to_book(table, { sheet: 'Dataset' });
    XLSX.writeFile(wb, 'dataset_penjualan.xlsx');
}

/**
 * EXPORT PDF
 */
function exportPDF() {
    const table = document.getElementById('datasetTable');
    if (!table) {
        alert('Tabel dataset tidak ditemukan');
        return;
    }

    const { jsPDF } = window.jspdf;
    const doc = new jsPDF('l', 'mm', 'a4');

    doc.setFontSize(14);
    doc.text('Dataset Penjualan', 14, 15);

    doc.autoTable({
        html: '#datasetTable',
        startY: 20,
        theme: 'grid',
        styles: {
            fontSize: 8
        }
    });

    doc.save('dataset_penjualan.pdf');
}
</script>
