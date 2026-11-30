<?php
// =========================================================================
// CATATAN: API PROSES SIMPAN TRANSAKSI KE DATABASE (masterpenjualan & detailpenjualan)
// =========================================================================
include 'koneksi.php';

$master = json_decode($_POST['data_master'], true);
$detail = json_decode($_POST['data_detail'], true);

// Pembuatan Kode Transaksi Otomatis unik berbasis timestamp waktu server
$kodepj = "pj" . date("YmdHis");

$tgl = $master['tanggal'];
$konsumen = $master['konsumen'];
$telp = $master['telp'];
$ket = $master['ket'];
$tot = $master['total'];
$diskon = $master['diskon'];
$grand = $master['grandtotal'];

// Masukkan data record ke tabel masterpenjualan
$sqlMaster = "INSERT INTO masterpenjualan (kodepj, tanggal, konsumen, telp, ket, total, diskon, grandtotal) 
              VALUES ('$kodepj', '$tgl', '$konsumen', '$telp', '$ket', '$tot', '$diskon', '$grand')";

if ($conn->query($sqlMaster) === TRUE) {
    
    // Perulangan untuk memasukkan seluruh item belanjaan ke tabel detailpenjualan
    foreach ($detail as $itemRow) {
        $kodeItem = $itemRow['kode_barang'];
        $hargaJual = $itemRow['harga'];
        $quantity = $itemRow['qty'];
        $subTotalItem = $itemRow['subtotal'];

        $sqlDetail = "INSERT INTO detailpenjualan (kodepj, kode, hjual, qty, subtotal) 
                      VALUES ('$kodepj', '$kodeItem', '$hargaJual', '$quantity', '$subTotalItem')";
        $conn->query($sqlDetail);
    }
    echo "sukses";
} else {
    echo "Gagal: " . $conn->error;
}
?>