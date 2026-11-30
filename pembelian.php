<div class="container-fluid mt-4">

    <?php include 'rekap_pembelian.php'; ?>

    <div id="halaman_form" style="display: none;">
        
        <div class="card p-3 mb-3 col-md-5 shadow-sm" style="border-radius: 12px;">
            <h5>Data Transaksi Pembelian</h5>
            <div class="mb-2">
                <label>Tanggal</label>
                <input type="date" id="tgl_transaksi" class="form-control" value="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="mb-2">
                <label>Kode Supplier</label>
                <input type="text" id="kode_supplier" class="form-control bg-light" readonly onclick="bukaModalSupplier()" placeholder="Klik untuk pilih supplier...">
            </div>
            <div class="mb-2">
                <label>Nama Supplier</label>
                <input type="text" id="nama_supplier" class="form-control bg-light" readonly>
            </div>
            <div class="mb-2">
                <label>No Tlp</label>
                <input type="text" id="telp_supplier" class="form-control bg-light" readonly>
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
                    <label>Harga Beli</label>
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
            <h5>Daftar Item Pembelian</h5>
            <table class="table table-bordered text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Aksi</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Satuan</th>
                        <th class="text-end">Harga Beli</th>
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
                    <div class="mb-3">
                        <label>Grand Total</label>
                        <input type="text" class="form-control bg-light fw-bold text-end" id="grandtotal" readonly data-raw="0">
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button class="btn btn-danger w-50" id="btnCancelForm">Close</button>
                        <button class="btn btn-success w-50" style="background-color: #198754;" onclick="prosesSimpanTransaksi()">Simpan Pembelian</button>
                    </div>
                </div>
            </div>
        </div>

    </div> 
</div> 

<div class="modal fade" id="modalPilihSupplier" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">Master Supplier</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <table class="table table-hover text-center align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Action</th>
                            <th>Kode Supplier</th>
                            <th>Nama Supplier</th>
                            <th>No. Tlp Supplier</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        include "koneksi.php";
                        $resSup = $conn->query("SELECT kode, nama, telp FROM supplier");
                        if ($resSup && $resSup->num_rows > 0) {
                            while($rs = $resSup->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td><button class='btn btn-success btn-sm' onclick=\"tangkapPilihanSupplier('".$rs['kode']."', '".addslashes($rs['nama'])."', '".$rs['telp']."')\">Pilih</button></td>";
                                echo "<td>".$rs['kode']."</td>";
                                echo "<td>".$rs['nama']."</td>";
                                echo "<td>".$rs['telp']."</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4'>Tidak ada data supplier di master database.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalPilihBarang" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">Master Item (Pembelian)</h5>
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
                            <th class="text-end">Harga Beli</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $resItems = $conn->query("SELECT kode, nama, satuan, hbeli FROM items");
                        if ($resItems && $resItems->num_rows > 0) {
                            while($row = $resItems->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td><button class='btn btn-success btn-sm' onclick=\"tangkapPilihanBarang('".$row['kode']."', '".addslashes($row['nama'])."', '".$row['satuan']."', ".$row['hbeli'].")\">Pilih</button></td>";
                                echo "<td>".$row['kode']."</td>";
                                echo "<td>".$row['nama']."</td>";
                                echo "<td>".$row['satuan']."</td>";
                                echo "<td class='text-end fw-bold'>Rp " . number_format($row['hbeli'], 0, ',', '.') . "</td>";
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
    
    // NAVIGASI TOMBOL TAMBAH PEMBELIAN
    $(document).off("click", "#btnTambahPembelian").on("click", "#btnTambahPembelian", function() {
        $("#kode_supplier, #nama_supplier, #telp_supplier, #ket, #kode, #nama, #satuan, #harga, #total, #diskon_rp, #grandtotal").val("");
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
        if (typeof refreshDataRekapPembelian === "function") {
            refreshDataRekapPembelian();
        }
    });

    // LIVE CALCULATION DISKON
    $(document).off("input", "#diskon").on("input", "#diskon", kalkulasiTotalBelanja);
});

function bukaModalSupplier() { 
    var myModalSup = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalPilihSupplier'));
    myModalSup.show(); 
}

function tangkapPilihanSupplier(kode, nama, telp) {
    $("#kode_supplier").val(kode);
    $("#nama_supplier").val(nama);
    $("#telp_supplier").val(telp);
    
    var modalElement = document.getElementById('modalPilihSupplier');
    var myModalSup = bootstrap.Modal.getInstance(modalElement);
    if(myModalSup) { myModalSup.hide(); }
}

function bukaModalBarang() { 
    var myModalBarang = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalPilihBarang'));
    myModalBarang.show(); 
}

function tangkapPilihanBarang(kode, nama, satuan, hargaBeli) {
    $("#kode").val(kode); 
    $("#nama").val(nama); 
    $("#satuan").val(satuan);
    $("#harga").val(formatRupiah(hargaBeli)).attr("data-raw", hargaBeli);
    hitungSubtotalBarang(); 
    
    var modalElement = document.getElementById('modalPilihBarang');
    var myModalBarang = bootstrap.Modal.getInstance(modalElement);
    if(myModalBarang) { myModalBarang.hide(); }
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
            <td><button class="btn btn-danger btn-sm" onclick="$(this).closest('tr').remove(); kalkulasiTotalBelanja();">X</button></td>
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
}

function prosesSimpanTransaksi() {
    let grand = parseInt($("#grandtotal").attr("data-raw")) || 0;
    let kodeSup = $("#kode_supplier").val();

    if (grand == "" || grand == 0) { alert("Daftar transaksi belanja masih kosong!"); return; }
    if (kodeSup == "") { alert("Supplier wajib dipilih!"); return; }

    let masterDataPayload = {
        tanggal: $("#tgl_transaksi").val(),
        kode_supplier: kodeSup,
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
        url: 'api_pembelian.php',
        type: 'POST',
        data: { aksi: 'simpan_pembelian', data_master: JSON.stringify(masterDataPayload), data_detail: JSON.stringify(detailItemsPayload) },
        success: function(response) {
            if(response.trim() === "sukses") {
               alert("Transaksi Pembelian Berhasil Disimpan!");
               $("#halaman_form").hide();
               $("#halaman_rekap").show();
               if (typeof refreshDataRekapPembelian === "function") {
                   refreshDataRekapPembelian(); 
               }
            } else {
                alert("Gagal memproses penyimpanan transaksi: " + response);
            }
        }
    });
}
</script>