<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" /> 
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>

<style>
    /* Sedikit penyesuaian CSS agar DataTables lebih rapi dan presisi dengan gaya Bootstrap 5 */
    div.dt-container div.dt-layout-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.75rem;
        margin-top: 0.75rem;
    }
    div.dt-container div.dt-layout-cell.dt-start {
        text-align: left;
    }
    div.dt-container div.dt-layout-cell.dt-end {
        text-align: right;
    }
</style>

<div id="halaman_rekap">
    <h3>Rekap Penjualan</h3>
    
    <div class="d-flex justify-content-between align-items-center mb-4 mt-3 flex-wrap gap-2">
        <button class="btn btn-success" style="background-color: #00b427; border-color: #00b427;" id="btnTambahPenjualan">Tambah Penjualan</button>
        
        <div class="d-flex gap-2 align-items-center flex-wrap">
            <label class="mb-0 text-nowrap">Tanggal Awal</label>
            <input type="date" id="tglAwal" class="form-control" style="width: auto;" value="<?php echo date('Y-m-d'); ?>">
            <label class="mb-0 text-nowrap">Tanggal Akhir</label>
            <input type="date" id="tglAkhir" class="form-control" style="width: auto;" value="<?php echo date('Y-m-d'); ?>">
            <button class="btn btn-secondary" id="btnFilter">Filter</button>
            <button class="btn btn-warning" id="btnResetFilter">Reset</button>
            <button class="btn btn-danger" id="btnCetakPDF">Cetak PDF</button>
        </div>
    </div>

    <div class="card p-3 shadow-sm" style="border-radius: 12px;">
        <table class="table table-striped table-hover text-start align-middle" id="tabelRekapUtama" style="width: 100%;">
            <thead class="table-dark">
                <tr>
                    <th>Action</th>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Konsumen</th>
                    <th class="text-end">Grand Total</th>
                </tr>
            </thead>
            <tbody id="tabelRekapPenjualan">
            </tbody>
            <tfoot class="table-light">
                <tr>
                    <th colspan="4" class="text-end">Total Keseluruhan</th>
                    <th id="totalRekapKeseluruhan" class="text-end">Rp 0</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<div class="modal fade" id="modalViewPenjualan" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content" style="background: #eef2f7;">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">Master Penjualan & Detail Transaksi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                
                <div class="card p-3 mb-3 col-md-5 shadow-sm" style="border-radius: 12px;">
                    <h5>Data Transaksi</h5>
                    <div class="mb-2">
                        <label>Kode Transaksi (PJ)</label>
                        <input type="text" id="v_kodepj" class="form-control bg-light fw-bold text-primary" readonly>
                    </div>
                    <div class="mb-2">
                        <label>Tanggal</label>
                        <input type="text" id="v_tanggal" class="form-control bg-light" readonly>
                    </div>
                    <div class="mb-2">
                        <label>Customer</label>
                        <input type="text" id="v_konsumen" class="form-control bg-light" readonly>
                    </div>
                    <div class="mb-2">
                        <label>No Tlp</label>
                        <input type="text" id="v_telp" class="form-control bg-light" readonly>
                    </div>
                    <div class="mb-2">
                        <label>Keterangan</label>
                        <input type="text" id="v_ket" class="form-control bg-light" readonly>
                    </div>
                </div>

                <div class="card p-3 shadow-sm" style="border-radius: 12px;">
                    <h5>Daftar Transaksi</h5>
                    <table class="table table-bordered text-center align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Satuan</th>
                                <th class="text-end">Harga</th>
                                <th>Qty</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody id="v_tabel_detail_barang">
                        </tbody>
                    </table>

                    <div class="row justify-content-end mt-3">
                        <div class="col-md-4">
                            <div class="mb-2">
                                <label>Total</label>
                                <input type="text" class="form-control bg-light text-end" id="v_total" readonly>
                            </div>
                            <div class="mb-2">
                                <label>Diskon (%)</label>
                                <input type="text" class="form-control bg-light text-end" id="v_diskon" readonly>
                            </div>
                            <div class="mb-3">
                                <label>Grand Total</label>
                                <input type="text" class="form-control bg-success text-white fw-bold text-end" id="v_grandtotal" readonly>
                            </div>
                            <div class="text-end">
                                <button type="button" class="btn btn-danger w-100" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
// Helper Fungsi Format Rupiah JavaScript
function formatRupiah(angka) {
    return "Rp " + parseInt(angka).toLocaleString('id-ID');
}

// Helper Fungsi Format Tanggal MySQL ke Indonesia (dd-mm-yyyy)
function formatTanggalIndo(tglStr) {
    if(!tglStr) return "";
    let komponen = tglStr.split('-');
    if(komponen.length === 3) {
        return komponen[2] + '-' + komponen[1] + '-' + komponen[0];
    }
    return tglStr;
}

function refreshDataRekapPenjualan() {
    let tglAwal = $("#tglAwal").val();
    let tglAkhir = $("#tglAkhir").val();

    $.ajax({
        url: 'api_get_penjualan.php',
        type: 'POST',
        data: { aksi: 'rekap', tglAwal: tglAwal, tglAkhir: tglAkhir },
        dataType: 'json',
        success: function(response) {
            
            // 1. HANCURKAN DATATABLE LAMA DULU (Wajib sebelum mengubah isi tbody)
            if ($.fn.DataTable.isDataTable('#tabelRekapUtama')) {
                $('#tabelRekapUtama').DataTable().destroy();
            }

            let htmlRows = '';
            let grandTotalSemuaBaris = 0;

            if(response.length > 0) {
                $.each(response, function(index, item) {
                    grandTotalSemuaBaris += parseInt(item.grandtotal);
                    htmlRows += `
                        <tr>
                            <td><button class="btn btn-primary btn-sm btn-trigger-view" data-idkodepj="${item.kodepj}">View</button></td>
                            <td>${item.kodepj}</td>
                            <td>${formatTanggalIndo(item.tanggal)}</td>
                            <td>${item.konsumen}</td>
                            <td class="text-end fw-bold">${formatRupiah(item.grandtotal)}</td>
                        </tr>
                    `;
                });
            }
            
            // 2. MASUKKAN DATA BARU
            $("#tabelRekapPenjualan").html(htmlRows);
            $("#totalRekapKeseluruhan").text(formatRupiah(grandTotalSemuaBaris));

            // 3. BANGUN ULANG DATATABLE DENGAN LAYOUT BARU
            $('#tabelRekapUtama').DataTable({
                ordering: true, // Mengaktifkan fitur sorting (panah atas bawah)
                columnDefs: [
                    { targets: 0, orderable: false } // Mematikan panah sorting khusus untuk kolom 'Action'
                ],
                layout: {
                    // Menyusun posisi elemen DataTables
                    topStart: 'pageLength', // Jumlah entries di kiri atas
                    topEnd: 'search',       // Kotak pencarian di kanan atas
                    bottomStart: 'info',    // Info "Showing..." di kiri bawah
                    bottomEnd: 'paging'     // Tombol navigasi halaman di kanan bawah
                },
                language: {
                    // Menyamakan teks dengan yang ada di gambar referensi
                    search: "Search:",
                    lengthMenu: "_MENU_ entries per page",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    infoEmpty: "Showing 0 to 0 of 0 entries",
                    zeroRecords: "Data tidak ditemukan",
                    paginate: {
                        first: "«",
                        last: "»",
                        next: "›",
                        previous: "‹"
                    }
                }
            });
        }
    });
}

$(document).ready(function() {
    
    refreshDataRekapPenjualan();

    $("#btnFilter").click(function() {
        refreshDataRekapPenjualan();
    });

    // Fitur Reset Filter Tanggal ke Tanggal Hari Ini
    $("#btnResetFilter").click(function() {
        let hariIni = "<?php echo date('Y-m-d'); ?>";
        $("#tglAwal").val(hariIni);
        $("#tglAkhir").val(hariIni);
        refreshDataRekapPenjualan();
    });

    // Fitur Cetak PDF via FPDF (Membuka Tab Baru)
    $("#btnCetakPDF").click(function() {
        let tglAwal = $("#tglAwal").val();
        let tglAkhir = $("#tglAkhir").val();
        window.open(`cetak_rekap.php?tglAwal=${tglAwal}&tglAkhir=${tglAkhir}`, '_blank');
    });

    // BUKA DETAIL MODAL VIEW TRANSAKSI
    $(document).off("click", ".btn-trigger-view").on("click", ".btn-trigger-view", function() {
        let kodeTarget = $(this).data("idkodepj");
        
        $.ajax({
            url: 'api_get_penjualan.php',
            type: 'POST',
            data: { aksi: 'detail', kodepj: kodeTarget },
            dataType: 'json',
            success: function(res) {
                $("#v_kodepj").val(res.master.kodepj); 
                $("#v_tanggal").val(formatTanggalIndo(res.master.tanggal));
                $("#v_konsumen").val(res.master.konsumen);
                $("#v_telp").val(res.master.telp);
                $("#v_ket").val(res.master.ket);
                
                // Formatted outputs
                $("#v_total").val(formatRupiah(res.master.total));
                $("#v_diskon").val(res.master.diskon + " %");
                $("#v_grandtotal").val(formatRupiah(res.master.grandtotal));

                let htmlDetailRows = '';
                $.each(res.detail, function(i, d) {
                    htmlDetailRows += `<tr>
                        <td>${d.kode_barang}</td>
                        <td>${d.nama_barang}</td>
                        <td>${d.satuan_barang}</td>
                        <td class="text-end">${formatRupiah(d.harga)}</td>
                        <td>${d.qty}</td>
                        <td class="text-end fw-bold">${formatRupiah(d.subtotal)}</td>
                    </tr>`;
                });
                $("#v_tabel_detail_barang").html(htmlDetailRows);
                
                var myModalView = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalViewPenjualan'));
                myModalView.show();
            }
        });
    });
});
</script>