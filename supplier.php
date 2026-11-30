<?php
include "koneksi.php";

// API INTERNAL UNTUK PROSES CRUD VIA AJAX
if (isset($_POST['action'])) {
    $action = $_POST['action'];
    
    if ($action == 'save') {
        $kode = $_POST['kode']; $nama = $_POST['nama']; $telp = $_POST['telp']; $kota = $_POST['kota']; $ket = $_POST['ket'];
        $sql = "INSERT INTO supplier VALUES ('$kode', '$nama', '$telp', '$kota', '$ket')";
        if ($conn->query($sql) === TRUE) echo "Data supplier berhasil ditambahkan!";
        else echo "Error: " . $conn->error;
    }
    elseif ($action == 'update') {
        $kode = $_POST['kode']; $nama = $_POST['nama']; $telp = $_POST['telp']; $kota = $_POST['kota']; $ket = $_POST['ket'];
        $sql = "UPDATE supplier SET nama='$nama', telp='$telp', kota='$kota', ket='$ket' WHERE kode='$kode'";
        if ($conn->query($sql) === TRUE) echo "Data supplier berhasil diupdate!";
        else echo "Error: " . $conn->error;
    }
    elseif ($action == 'delete') {
        $kode = $_POST['kode'];
        $sql = "DELETE FROM supplier WHERE kode='$kode'";
        if ($conn->query($sql) === TRUE) echo "Data supplier berhasil dihapus!";
        else echo "Error: " . $conn->error;
    }
    $conn->close();
    exit;
}

// BACA DATA UNTUK TAMPILAN UTAMA
$sql = "SELECT * FROM supplier";
$result = $conn->query($sql);
?>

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

<div class="container mt-3">
    <h3>Master Supplier</h3>
    
    <button type="button" class="btn btn-success mb-3 mt-2" data-bs-toggle="modal" data-bs-target="#modalTambahSupplier">
        Tambah Supplier
    </button>
    
    <div class="card p-3 shadow-sm" style="border-radius: 12px;">
        <table class="table table-striped table-hover text-center align-middle" id="tabelSupplierUtama" style="width:100%;">
            <thead class="table-dark">
                <tr>
                    <th class="text-center">Action</th>
                    <th class="text-center">Kode</th>
                    <th class="text-center">Nama Supplier</th>
                    <th class="text-start">No. Tlp</th>
                    <th class="text-center">Kota</th>
                    <th class="text-center">Keterangan</th>
                </tr>
            </thead>
            <tbody>   
            <?php
            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr><td>";
                    echo '<button type="button" class="btn btn-danger btn-sm editBtnSupplier"
                        data-kode="'.$row["kode"].'"
                        data-nama="'.$row["nama"].'"
                        data-telp="'.$row["telp"].'"
                        data-kota="'.$row["kota"].'"
                        data-ket="'.$row["ket"].'"
                        data-bs-toggle="modal" 
                        data-bs-target="#modalUbahSupplier">Ubah</button>';
                    echo "</td><td>".$row["kode"]."</td>";    
                    echo "<td>".$row["nama"]."</td>";    
                    // Khusus kolom No. Tlp diset rata kiri (text-start)
                    echo "<td class='text-start'>".$row["telp"]."</td>"; 
                    echo "<td>".$row["kota"]."</td>"; 
                    echo "<td>".$row["ket"]."</td></tr>"; 
                }
            }
            ?>    
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalTambahSupplier">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h4 class="modal-title">Tambah Supplier</h4>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label">Kode:</label><input type="text" class="form-control" id="s_kode" placeholder="Enter kode"></div>
                <div class="mb-2"><label class="form-label">Nama Supplier:</label><input type="text" class="form-control" id="s_nama" placeholder="Enter nama"></div>
                <div class="mb-2"><label class="form-label">No. Tlp:</label><input type="text" class="form-control" id="s_telp" placeholder="Enter no tlp"></div>
                <div class="mb-2"><label class="form-label">Kota:</label><input type="text" class="form-control" id="s_kota" placeholder="Enter kota"></div>
                <div class="mb-2"><label class="form-label">Keterangan:</label><input type="text" class="form-control" id="s_ket" placeholder="Enter keterangan"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" data-bs-dismiss="modal" id="saveSupplier">Save</button>
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalUbahSupplier">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h4 class="modal-title">Ubah Supplier</h4>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label">Kode:</label><input type="text" class="form-control bg-light" id="s_kode1" readonly></div>
                <div class="mb-2"><label class="form-label">Nama Supplier:</label><input type="text" class="form-control" id="s_nama1"></div>
                <div class="mb-2"><label class="form-label">No. Tlp:</label><input type="text" class="form-control" id="s_telp1"></div>
                <div class="mb-2"><label class="form-label">Kota:</label><input type="text" class="form-control" id="s_kota1"></div>
                <div class="mb-2"><label class="form-label">Keterangan:</label><input type="text" class="form-control" id="s_ket1"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal" id="updateSupplier">Update</button>
                <button type="button" class="btn btn-warning" data-bs-dismiss="modal" id="deleteSupplier">Delete</button>
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Inisialisasi DataTables
        $('#tabelSupplierUtama').DataTable({
            ordering: true, // Mengaktifkan fitur sorting (panah atas bawah)
            columnDefs: [
                { targets: 0, orderable: false } // Mematikan panah sorting khusus untuk kolom 'Action'
            ],
            language: {
                search: "Search:",
                lengthMenu: "_MENU_ entries per page",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                paginate: { first: "«", last: "»", next: "›", previous: "‹" }
            }
        });
    });

    $(".editBtnSupplier").click(function(){
        $("#s_kode1").val($(this).data("kode"));
        $("#s_nama1").val($(this).data("nama"));
        $("#s_telp1").val($(this).data("telp"));
        $("#s_kota1").val($(this).data("kota"));
        $("#s_ket1").val($(this).data("ket"));
    });

    $("#saveSupplier").click(function(){
        $.ajax({
            url: 'supplier.php',
            type: 'POST',
            data: { action: 'save', kode: $("#s_kode").val(), nama: $("#s_nama").val(), telp: $("#s_telp").val(), kota: $("#s_kota").val(), ket: $("#s_ket").val() },
            success: function(response) {
                alert(response);
                cleanupModal();
            }
        });
    });

    $("#updateSupplier").click(function(){
        $.ajax({
            url: 'supplier.php',
            type: 'POST',
            data: { action: 'update', kode: $("#s_kode1").val(), nama: $("#s_nama1").val(), telp: $("#s_telp1").val(), kota: $("#s_kota1").val(), ket: $("#s_ket1").val() },
            success: function(response){
                alert(response);
                cleanupModal();
            }
        });
    });

    $("#deleteSupplier").click(function(){
        $.ajax({
            url: 'supplier.php',
            type: 'POST',
            data: { action: 'delete', kode: $("#s_kode1").val() },
            success: function(response){
                alert(response);
                cleanupModal();
            }
        });
    });

    function cleanupModal() {
        $(".modal-backdrop").remove();
        $("body").removeClass("modal-open").css("padding-right", "");
        $("#isi").load("supplier.php");
    }
</script>