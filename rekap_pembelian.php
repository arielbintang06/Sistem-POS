<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" /> 
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>

<style>
    div.dt-container div.dt-layout-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.75rem;
        margin-top: 0.75rem;
    }
    div.dt-container div.dt-layout-cell.dt-start { text-align: left; }
    div.dt-container div.dt-layout-cell.dt-end { text-align: right; }
</style>

<div id="halaman_rekap">
    <h3>Rekap Pembelian</h3>
    
    <div class="d-flex justify-content-between align-items-center mb-4 mt-3 flex-wrap gap-2">
        <button class="btn btn-success" style="background-color: #00b427; border-color: #00b427;" id="btnTambahPembelian">Tambah Pembelian</button>
        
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
                    <th>Supplier</th>
                    <th class="text-end">Grand Total</th>
                </tr>
            </thead>
            <tbody id="tabelRekapPembelian">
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

<div class="modal fade" id="modalViewPembelian" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content" style="background: #eef2f7;">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">Master Pembelian & Detail Transaksi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                
                <div class="card p-3 mb-3 col-md-5 shadow-sm" style="border-radius: 12px;">
                    <h5>Data Transaksi</h5>
                    <div class="mb-2">
                        <label>Kode Transaksi (PB)</label>
                        <input type="text" id="v_kodepb" class="form-control bg-light fw-bold text-success" readonly>
                    </div>
                    <div class="mb-2">
                        <label>Tanggal</label>
                        <input type="text" id="v_tanggal" class="form-control bg-light" readonly>
                    </div>
                    <div class="mb-2">
                        <label>Supplier</label>
                        <input type="text" id="v_supplier" class="form-control bg-light" readonly>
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
                    <h5>Daftar Item Belanja</h5>
                    <table class="table table-bordered text-center align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Satuan</th>
                                <th class="text-end">Harga Beli</th>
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
function formatRupiah(angka) {
    return "Rp " + parseInt(angka).toLocaleString('id-ID');
}

function formatTanggalIndo(tglStr) {
    if(!tglStr) return "";
    let komponen = tglStr.split('-');
    if(komponen.length === 3) {
        return komponen[2] + '-' + komponen[1] + '-' + komponen[0];
    }
    return tglStr;
}

function refreshDataRekapPembelian() {
    let tglAwal = $("#tglAwal").val();
    let tglAkhir = $("#tglAkhir").val();

    $.ajax({
        url: 'api_pembelian.php',
        type: 'POST',
        data: { aksi: 'rekap', tglAwal: tglAwal, tglAkhir: tglAkhir },
        dataType: 'json',
        success: function(response) {
            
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
                            <td><button class="btn btn-success btn-sm btn-trigger-view" data-idkodepb="${item.kodepb}">View</button></td>
                            <td>${item.kodepb}</td>
                            <td>${formatTanggalIndo(item.tanggal)}</td>
                            <td>${item.nama_supplier ? item.nama_supplier : 'Tanpa Supplier'}</td>
                            <td class="text-end fw-bold">${formatRupiah(item.grandtotal)}</td>
                        </tr>
                    `;
                });
            }
            
            $("#tabelRekapPembelian").html(htmlRows);
            $("#totalRekapKeseluruhan").text(formatRupiah(grandTotalSemuaBaris));

            $('#tabelRekapUtama').DataTable({
                ordering: true,
                columnDefs: [
                    { targets: 0, orderable: false }
                ],
                language: {
                    search: "Search:",
                    lengthMenu: "_MENU_ entries per page",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    infoEmpty: "Showing 0 to 0 of 0 entries",
                    zeroRecords: "Data tidak ditemukan",
                    paginate: { first: "«", last: "»", next: "›", previous: "‹" }
                }
            });
        }
    });
}

$(document).ready(function() {
    refreshDataRekapPembelian();

    $("#btnFilter").click(function() {
        refreshDataRekapPembelian();
    });

    $("#btnResetFilter").click(function() {
        let hariIni = "<?php echo date('Y-m-d'); ?>";
        $("#tglAwal").val(hariIni);
        $("#tglAkhir").val(hariIni);
        refreshDataRekapPembelian();
    });

    // Fitur Cetak PDF Pembelian (Membuka Tab Baru)
    $("#btnCetakPDF").click(function() {
        let tglAwal = $("#tglAwal").val();
        let tglAkhir = $("#tglAkhir").val();
        // Arahkan ke file cetak khusus pembelian
        window.open(`cetak_rekap_pembelian.php?tglAwal=${tglAwal}&tglAkhir=${tglAkhir}`, '_blank');
    });

    // Pemicu Buka Modal View Detail
    $(document).off("click", ".btn-trigger-view").on("click", ".btn-trigger-view", function() {
        let kodeTarget = $(this).data("idkodepb");
        
        $.ajax({
            url: 'api_pembelian.php',
            type: 'POST',
            data: { aksi: 'detail', kodepb: kodeTarget },
            dataType: 'json',
            success: function(res) {
                $("#v_kodepb").val(res.master.kodepb); 
                $("#v_tanggal").val(formatTanggalIndo(res.master.tanggal));
                $("#v_supplier").val(res.master.nama_supplier);
                $("#v_telp").val(res.master.telp_supplier);
                $("#v_ket").val(res.master.ket);
                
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
                
                var myModalView = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalViewPembelian'));
                myModalView.show();
            }
        });
    });
});
</script>