<div class="container-fluid mt-4">

    <?php include 'rekap_penjualan.php'; ?>

    <div id="halaman_form" style="display: none;">
        
        <div class="card p-3 mb-3 col-md-5 shadow-sm" style="border-radius: 12px;">
            <h5>Data Transaksi</h5>
            <div class="mb-2">
                <label>Tanggal</label>
                <input type="date" id="tgl_transaksi" class="form-control" value="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="mb-2">
                <label>Customer</label>
                <input type="text" id="konsumen" class="form-control">
            </div>
            <div class="mb-2">
                <label>No Tlp</label>
                <input type="text" id="telp" class="form-control">
            </div>
            <div class="mb-2">
                <label>Keterangan</label>
                <input type="text" id="ket" class="form-control">
            </div>
        </div>

        <div class="card p-3 mb-3 shadow-sm" style="border-radius: 12px;">
            <h5>Input Barang</h5>
            <div class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label>Kode Barang</label>
                    <input type="text" id="kode" class="form-control bg-light" readonly onclick="bukaModalBarang()" placeholder="Klik untuk pilih...">
                </div>
                <div class="col-md-3">
                    <label>Nama</label>
                    <input type="text" id="nama" class="form-control bg-light" readonly onclick="bukaModalBarang()">
                </div>
                <div class="col-md-1">
                    <label>Satuan</label>
                    <input type="text" id="satuan" class="form-control bg-light" readonly>
                </div>
                <div class="col-md-2">
                    <label>Harga</label>
                    <input type="text" id="harga" class="form-control bg-light text-end" readonly data-raw="0">
                </div>
                <div class="col-md-1">
                    <label>Qty</label>
                    <input type="number" id="qty" class="form-control text-center" value="1" oninput="hitungSubtotalBarang()">
                </div>
                <div class="col-md-2">
                    <label>Subtotal</label>
                    <input type="text" id="subtotalInput" class="form-control bg-light text-end" readonly data-raw="0">
                </div>
                <div class="col-md-1">
                    <button class="btn btn-primary w-100" onclick="tambahItemKeTabel()">+</button>
                </div>
            </div>
        </div>

        <div class="card p-3 shadow-sm" style="border-radius: 12px;">
            <h5>Daftar Transaksi</h5>
            <table class="table table-bordered text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Aksi</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Satuan</th>
                        <th class="text-end">Harga</th>
                        <th>Qty</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody id="tabel_input_sementara">
                </tbody>
            </table>

            <div class="row justify-content-end mt-3">
                <div class="col-md-4">
                    <div class="mb-2">
                        <label>Total</label>
                        <input type="text" class="form-control bg-light text-end" id="total" readonly data-raw="0">
                    </div>
                    <div class="mb-2">
                        <label>Diskon (%)</label>
                        <div class="input-group">
                            <input type="number" class="form-control text-center" id="diskon" value="0">
                            <input type="text" class="form-control bg-light text-secondary text-end" id="diskon_rp" readonly placeholder="Rp 0">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label>Grand Total</label>
                        <input type="text" class="form-control bg-light fw-bold text-end" id="grandtotal" readonly data-raw="0">
                    </div>
                    <div class="mb-2">
                        <label>Bayar</label>
                        <input type="number" class="form-control text-end" id="bayar" placeholder="Masukkan jumlah uang...">
                    </div>
                    <div class="mb-3">
                        <label>Kembali</label>
                        <input type="text" class="form-control bg-light fw-bold text-end" id="kembali" readonly>
                    </div>

                    <div class="d-flex gap-2">
                        <button class="btn btn-danger w-50" id="btnCancelForm">Close</button>
                        <button class="btn btn-success w-50" style="background-color: #198754;" onclick="prosesSimpanTransaksi()">Simpan Penjualan</button>
                    </div>
                </div>
            </div>
        </div>

    </div> 
</div> 

<div class="modal fade" id="modalPilihBarang" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">Master Item</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <table class="table table-hover text-center align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Pilih</th>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Satuan</th>
                            <th class="text-end">Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        include "koneksi.php";
                        $sqlItems = "SELECT kode, nama, satuan, hjual FROM items";
                        $resItems = $conn->query($sqlItems);
                        if ($resItems && $resItems->num_rows > 0) {
                            while($row = $resItems->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td><button class='btn btn-success btn-sm' onclick=\"tangkapPilihanBarang('".$row['kode']."', '".$row['nama']."', '".$row['satuan']."', ".$row['hjual'].")\">Pilih</button></td>";
                                echo "<td>".$row['kode']."</td>";
                                echo "<td>".$row['nama']."</td>";
                                echo "<td>".$row['satuan']."</td>";
                                echo "<td class='text-end fw-bold'>Rp " . number_format($row['hjual'], 0, ',', '.') . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5'>Tidak ada data item di master database.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    
    // HANDLER BUTTON NAVIGASI FORM
    $(document).off("click", "#btnTambahPenjualan").on("click", "#btnTambahPenjualan", function() {
        $("#konsumen, #telp, #ket, #kode, #nama, #satuan, #harga, #total, #diskon_rp, #grandtotal, #bayar, #kembali").val("");
        $("#harga, #subtotalInput, #total, #grandtotal").attr("data-raw", 0);
        $("#qty").val(1);
        $("#diskon").val(0);
        $("#tabel_input_sementara").empty();
        
        $("#halaman_rekap").hide();
        $("#halaman_form").show();
    });

    $(document).off("click", "#btnCancelForm").on("click", "#btnCancelForm", function() {
        $("#halaman_form").hide();
        $("#halaman_rekap").show();
        if (typeof refreshDataRekapPenjualan === "function") {
            refreshDataRekapPenjualan();
        }
    });

    // LIVE CALCULATION DISKON & KEMBALIAN
    $(document).off("input", "#diskon").on("input", "#diskon", kalkulasiTotalBelanja);
    
    $(document).off("input", "#bayar").on("input", "#bayar", function() {
        hitungUangKembalian();
    });

});

function bukaModalBarang() { 
    var myModalBarang = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalPilihBarang'));
    myModalBarang.show(); 
}

function tangkapPilihanBarang(kode, nama, satuan, harga) {
    $("#kode").val(kode); 
    $("#nama").val(nama); 
    $("#satuan").val(satuan);
    $("#harga").val(formatRupiah(harga)).attr("data-raw", harga);
    hitungSubtotalBarang(); 
    
    var modalElement = document.getElementById('modalPilihBarang');
    var myModalBarang = bootstrap.Modal.getInstance(modalElement);
    if(myModalBarang) {
        myModalBarang.hide();
    }
}

function hitungSubtotalBarang() {
    let harga = parseInt($("#harga").attr("data-raw")) || 0; 
    let qty = parseInt($("#qty").val()) || 0;
    let subtotal = harga * qty;
    $("#subtotalInput").val(formatRupiah(subtotal)).attr("data-raw", subtotal);
}

function tambahItemKeTabel() {
    let kode = $("#kode").val();
    let nama = $("#nama").val();
    let satuan = $("#satuan").val();
    let harga = parseInt($("#harga").attr("data-raw")) || 0;
    let qty = parseInt($("#qty").val()) || 0;

    if (kode === "" || kode === undefined) { 
        alert("Pilih barang terlebih dahulu melalui master item!"); 
        return; 
    }

    let subtotal = harga * qty;
    let rowMarkup = `
        <tr>
            <td><button class="btn btn-danger btn-sm" onclick="hapusBarangDariForm(this)">X</button></td>
            <td class="cell-kode">${kode}</td>
            <td class="cell-nama">${nama}</td>
            <td class="cell-satuan">${satuan}</td>
            <td class="cell-harga text-end" data-value="${harga}">${formatRupiah(harga)}</td>
            <td class="cell-qty">${qty}</td>
            <td class="cell-subtotal text-end fw-bold" data-value="${subtotal}">${formatRupiah(subtotal)}</td>
        </tr>
    `;
    $("#tabel_input_sementara").append(rowMarkup);
    
    $("#kode, #nama, #satuan, #harga, #subtotalInput").val(""); 
    $("#harga, #subtotalInput").attr("data-raw", 0);
    $("#qty").val(1);
    kalkulasiTotalBelanja();
}

function hapusBarangDariForm(btnElement) {
    $(btnElement).closest("tr").remove();
    kalkulasiTotalBelanja();
}

function kalkulasiTotalBelanja() {
    let runningTotal = 0;
    $(".cell-subtotal").each(function () {
        runningTotal += parseInt($(this).attr("data-value")) || 0;
    });
    $("#total").val(formatRupiah(runningTotal)).attr("data-raw", runningTotal);

    let diskonPersen = parseFloat($("#diskon").val()) || 0;
    let nominalPotongan = runningTotal * (diskonPersen / 100);
    
    $("#diskon_rp").val(formatRupiah(nominalPotongan)); 
    
    let grandTotalAkhir = runningTotal - nominalPotongan;
    $("#grandtotal").val(formatRupiah(grandTotalAkhir)).attr("data-raw", grandTotalAkhir);

    hitungUangKembalian(grandTotalAkhir);
}

function hitungUangKembalian(passedGrandTotal = null) {
    let targetGrand = passedGrandTotal !== null ? passedGrandTotal : (parseInt($("#grandtotal").attr("data-raw")) || 0);
    let totalBayar = parseInt($("#bayar").val()) || 0;

    if ($("#bayar").val() === "") {
        $("#kembali").val("");
        return;
    }

    if (totalBayar < targetGrand) {
        $("#kembali").val("Uang Kurang");
        $("#kembali").css("color", "red");
    } else {
        let selisihKembalian = totalBayar - targetGrand;
        $("#kembali").val(formatRupiah(selisihKembalian));
        $("#kembali").css("color", "black");
    }
}

function resetFormPenjualan() {
    $("#tgl_transaksi").val("<?php echo date('Y-m-d'); ?>");
    $("#konsumen, #telp, #ket, #kode, #nama, #satuan, #harga, #subtotalInput, #total, #grandtotal, #bayar, #kembali").val("");
    $("#harga, #subtotalInput, #total, #grandtotal").attr("data-raw", 0);
    $("#qty").val(1);
    $("#diskon").val(0);
    $("#diskon_rp").val("Rp 0");
    $("#tabel_input_sementara").empty();
}

function prosesSimpanTransaksi() {
    let tgl = $("#tgl_transaksi").val();
    let konsumen = $("#konsumen").val();
    let grand = parseInt($("#grandtotal").attr("data-raw")) || 0;

    if (grand == "" || grand == 0) { alert("Daftar transaksi belanja masih kosong!"); return; }
    if (konsumen == "") { alert("Nama Customer/Konsumen harus diisi!"); return; }
    if ($("#kembali").val() === "Uang Kurang") { alert("Gagal Simpan! Jumlah pembayaran uang kurang."); return; }

    let masterDataPayload = {
        tanggal: tgl,
        konsumen: konsumen,
        telp: $("#telp").val(),
        ket: $("#ket").val(),
        total: $("#total").attr("data-raw"),
        diskon: $("#diskon").val(),
        grandtotal: grand
    };

    let detailItemsPayload = [];
    $("#tabel_input_sementara tr").each(function() {
        detailItemsPayload.push({
            kode_barang: $(this).find(".cell-kode").text(),
            harga: $(this).find(".cell-harga").attr("data-value"),
            qty: $(this).find(".cell-qty").text(),
            subtotal: $(this).find(".cell-subtotal").attr("data-value")
        });
    });

    $.ajax({
        url: 'api_save_penjualan.php',
        type: 'POST',
        data: { data_master: JSON.stringify(masterDataPayload), data_detail: JSON.stringify(detailItemsPayload) },
        success: function(response) {
            if(response.trim() === "sukses") {
               alert("Transaksi Berhasil Disimpan!");
               resetFormPenjualan();
               $("#halaman_form").hide();
               $("#halaman_rekap").show();
               if (typeof refreshDataRekapPenjualan === "function") {
                   refreshDataRekapPenjualan(); 
               }
            } else {
                alert("Gagal memproses penyimpanan transaksi: " + response);
            }
        }
    });
}
</script>