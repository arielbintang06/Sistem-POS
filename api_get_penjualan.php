<?php
// =========================================================================
// CATATAN: API UNTUK MENGAMBIL DATA REKAP DAN VIEW DETAIL PENJUALAN
// =========================================================================
include 'koneksi.php';

$aksi = $_POST['aksi'];

if ($aksi == 'rekap') {
    $tglAwal = isset($_POST['tglAwal']) ? $_POST['tglAwal'] : '';
    $tglAkhir = isset($_POST['tglAkhir']) ? $_POST['tglAkhir'] : '';

    $sql = "SELECT * FROM masterpenjualan WHERE 1=1";
    
    if ($tglAwal != "" && $tglAkhir != "") {
        $sql .= " AND tanggal BETWEEN '$tglAwal' AND '$tglAkhir'";
    }
    $sql .= " ORDER BY tanggal DESC, kodepj DESC";

    $result = $conn->query($sql);
    $data = [];
    if($result) {
        while($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    echo json_encode($data);
} 
elseif ($aksi == 'detail') {
    $kodepj = $_POST['kodepj'];

    // 1. Ambil Data Master Penjualan
    $sqlMaster = "SELECT * FROM masterpenjualan WHERE kodepj='$kodepj'";
    $resMaster = $conn->query($sqlMaster)->fetch_assoc();

    // 2. Ambil Data Detail JOIN ke tabel items untuk menarik 'nama' & 'satuan' secara aman (Mencegah NULL)
    $sqlDetail = "SELECT d.kode AS kode_barang, i.nama AS nama_barang, i.satuan AS satuan_barang, d.hjual AS harga, d.qty, d.subtotal 
                  FROM detailpenjualan d 
                  LEFT JOIN items i ON d.kode = i.kode 
                  WHERE d.kodepj='$kodepj'";
                  
    $resDetail = $conn->query($sqlDetail);
    $detail = [];
    if($resDetail) {
        while($r = $resDetail->fetch_assoc()) {
            $detail[] = $r;
        }
    }

    echo json_encode(['master' => $resMaster, 'detail' => $detail]);
}
?>