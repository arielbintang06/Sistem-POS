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
    <h3>Master Produk</h3>
    <?php
    include "koneksi.php";
    $sql = "SELECT * FROM items";
    $result = $conn->query($sql);
    ?>
    
    <button type="button" class="btn btn-success mb-3 mt-2" data-bs-toggle="modal" data-bs-target="#myModal">
        Tambah Produk
    </button>
    
    <div class="card p-3 shadow-sm" style="border-radius: 12px;">
        <table class="table table-striped table-hover text-center align-middle" id="tabelProdukUtama" style="width: 100%;">
            <thead class="table-dark">
                <tr>
                    <th class="text-center">Action</th>
                    <th class="text-center">Kode</th>
                    <th class="text-center">Nama</th>
                    <th class="text-center">Satuan</th>
                    <th class="text-end">Harga Beli</th>
                    <th class="text-end">Harga Jual</th>
                </tr>
            </thead>
            <tbody>   
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr><td>";
                    // Data atribut tetap menggunakan angka murni agar form input number tidak error
                    echo '<button type="button" class="btn btn-danger btn-sm editBtn"
                        data-kode="'.$row["kode"].'"
                        data-nama="'.$row["nama"].'"
                        data-satuan="'.$row["satuan"].'"
                        data-beli="'.$row["hbeli"].'"
                        data-jual="'.$row["hjual"].'"
                        data-bs-toggle="modal" 
                        data-bs-target="#myModal1">Ubah</button>';
                    echo "</td><td>";    
                    echo $row["kode"];
                    echo "</td><td>";    
                    echo $row["nama"];
                    echo "</td><td>"; 
                    echo $row["satuan"];
                    echo "</td><td class='text-end'>"; 
                    // Ditampilkan dalam format Rupiah
                    echo "Rp " . number_format($row["hbeli"], 0, ',', '.');
                    echo "</td><td class='text-end'>"; 
                    echo "Rp " . number_format($row["hjual"], 0, ',', '.');  
                    echo "</td></tr>"; 
                }
            }
            $conn->close();
            ?>    
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="myModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h4 class="modal-title">Tambah Produk</h4>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label for="kode" class="form-label">Kode:</label>
                    <input type="text" class="form-control" id="kode" placeholder="Enter kode">
                </div>
                <div class="mb-2">
                    <label for="nama" class="form-label">Nama:</label>
                    <input type="text" class="form-control" id="nama" placeholder="Enter nama">
                </div>
                <div class="mb-2">
                    <label for="satuan" class="form-label">Satuan:</label>
                    <input type="text" class="form-control" id="satuan" placeholder="Enter satuan">
                </div>
                <div class="mb-2">
                    <label for="beli" class="form-label">Harga Beli:</label>
                    <input type="number" class="form-control" id="beli" placeholder="Enter beli">
                </div>
                <div class="mb-2">
                    <label for="jual" class="form-label">Harga Jual:</label>
                    <input type="number" class="form-control" id="jual" placeholder="Enter jual">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" data-bs-dismiss="modal" id="save">Save</button>
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="myModal1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h4 class="modal-title">Ubah Produk</h4>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label for="kode1" class="form-label">Kode:</label>
                    <input type="text" class="form-control bg-light" id="kode1" readonly>
                </div>
                <div class="mb-2">
                    <label for="nama1" class="form-label">Nama:</label>
                    <input type="text" class="form-control" id="nama1">
                </div>
                <div class="mb-2">
                    <label for="satuan1" class="form-label">Satuan:</label>
                    <input type="text" class="form-control" id="satuan1">
                </div>
                <div class="mb-2">
                    <label for="beli1" class="form-label">Harga Beli:</label>
                    <input type="number" class="form-control" id="beli1">
                </div>
                <div class="mb-2">
                    <label for="jual1" class="form-label">Harga Jual:</label>
                    <input type="number" class="form-control" id="jual1">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal" id="update">Update</button>
                <button type="button" class="btn btn-warning" data-bs-dismiss="modal" id="delete">Delete</button>
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // INISIALISASI DATATABLES
        $('#tabelProdukUtama').DataTable({
            ordering: true, // Mengaktifkan sorting panah atas bawah
            columnDefs: [
                { targets: 0, orderable: false } // Mematikan panah sorting khusus untuk kolom 'Action'
            ],
            language: {
                search: "Search:",
                lengthMenu: "_MENU_ entries per page",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                infoEmpty: "Showing 0 to 0 of 0 entries",
                zeroRecords: "Data produk tidak ditemukan",
                paginate: {
                    first: "«",
                    last: "»",
                    next: "›",
                    previous: "‹"
                }
            }
        });
    });

    // Menyalin data ke Modal Edit
    $(".editBtn").click(function(){
        $("#kode1").val($(this).data("kode"));
        $("#nama1").val($(this).data("nama"));
        $("#satuan1").val($(this).data("satuan"));
        $("#beli1").val($(this).data("beli"));
        $("#jual1").val($(this).data("jual"));
    });

    // Fitur Tambah Data
    $("#save").click(function(){
        var formData = new FormData();
        formData.append('kode', $("#kode").val());
        formData.append('nama', $("#nama").val());
        formData.append('satuan', $("#satuan").val());
        formData.append('hbeli', $("#beli").val());
        formData.append('hjual', $("#jual").val());
        
        $.ajax({
            url: 'produk_save.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                alert(response);
                cleanupModalDanRefresh();
            }
        });
    });

    // Fitur Hapus Data
    $("#delete").click(function(){
        var formData = new FormData();
        formData.append('kode', $("#kode1").val());
        
        $.ajax({
            url: 'produk_delete.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response){
                alert(response);
                cleanupModalDanRefresh();
            }
        });
    });

    // Fitur Update Data
    $("#update").click(function(){
        var formData = new FormData();
        formData.append('kode', $("#kode1").val());
        formData.append('nama', $("#nama1").val());
        formData.append('satuan', $("#satuan1").val());
        formData.append('hbeli', $("#beli1").val());
        formData.append('hjual', $("#jual1").val());
        
        $.ajax({
            url: 'produk_update.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response){
                alert(response);
                cleanupModalDanRefresh();
            }
        });
    });

    // Fungsi pembersihan modal & refresh agar tidak numpuk
    function cleanupModalDanRefresh() {
        $(".modal-backdrop").remove();
        $("body").removeClass("modal-open");
        $("body").css("padding-right", "");
        $("#isi").load("produk.php"); 
    }
</script>