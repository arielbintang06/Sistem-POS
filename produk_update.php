<?php
include "koneksi.php";

$kode = $_POST['kode'];
$nama = $_POST['nama'];
$satuan = $_POST['satuan'];
$hbeli = $_POST['hbeli'];
$hjual = $_POST['hjual'];

$sql = "UPDATE items SET nama='$nama', satuan='$satuan', hBeli='$hbeli', hJual='$hjual' WHERE kode='$kode'";

if($conn->query($sql) === TRUE){
    echo "Data produk berhasil diupdate!";
}else{
    echo "Error : " . $conn->error;
}
$conn->close();
?>