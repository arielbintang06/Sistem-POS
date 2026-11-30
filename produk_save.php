<?php
include "koneksi.php";
$kode = $_POST['kode'];
$nama = $_POST['nama'];
$satuan = $_POST['satuan'];
$hbeli = $_POST['hbeli'];
$hjual = $_POST['hjual'];

$sql = "INSERT INTO items VALUES ('$kode', '$nama', '$satuan', $hbeli, $hjual)";

if ($conn->query($sql) === TRUE) {
  echo "Data produk berhasil ditambahkan!";
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}
$conn->close();
?>