<?php
include "koneksi.php";

$kode = $_POST['kode'];
$sql = "DELETE FROM items WHERE kode='$kode'";

if($conn->query($sql) === TRUE){
    echo "Data produk berhasil dihapus!";
}else{
    echo "Error : " . $conn->error;
}
$conn->close();
?>