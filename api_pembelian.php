<?php
// =========================================================================
// BACKEND API UNTUK MODUL PEMBELIAN (REKAP, DETAIL, & SIMPAN TRANSAKSI)
// =========================================================================
include 'koneksi.php';

if (!isset($_POST['aksi'])) {
    echo "Aksi tidak valid";
    exit;
}

$aksi = $_POST['aksi'];

// 1. Ambil Data Rekap Pembelian
if ($aksi == 'rekap') {
    $tglAwal = isset($_POST['tglAwal']) ? $_POST['tglAwal'] : '';
    $tglAkhir = isset($_POST['tglAkhir']) ? $_POST['tglAkhir'] : '';
    
    $sql = "SELECT m.*, s.nama AS nama_supplier 
            FROM masterpembelian m 
            LEFT JOIN supplier s ON m.kode_supplier = s.kode 
            WHERE 1=1";
            
    if ($tglAwal != "" && $tglAkhir != "") {
        $sql .= " AND m.tanggal BETWEEN '$tglAwal' AND '$tglAkhir'";
    }
    $sql .= " ORDER BY m.tanggal DESC, m.kodepb DESC";
    
    $result = $conn->query($sql);
    $data = [];
    if($result) {
        while($row = $result->fetch_assoc()) { 
            $data[] = $row; 
        }
    }
    echo json_encode($data);
} 

// 2. Ambil Detail Transaksi Pembelian (Untuk Modal View)
elseif ($aksi == 'detail') {
    $kodepb = $_POST['kodepb'];
    
    $sqlMaster = "SELECT m.*, s.nama AS nama_supplier, s.telp AS telp_supplier 
                  FROM masterpembelian m 
                  LEFT JOIN supplier s ON m.kode_supplier = s.kode 
                  WHERE m.kodepb='$kodepb'";
    $resMaster = $conn->query($sqlMaster)->fetch_assoc();

    $sqlDetail = "SELECT d.kode AS kode_barang, i.nama AS nama_barang, i.satuan AS satuan_barang, d.hbeli AS harga, d.qty, d.subtotal 
                  FROM detailpembelian d 
                  LEFT JOIN items i ON d.kode = i.kode 
                  WHERE d.kodepb='$kodepb'";
    $resDetail = $conn->query($sqlDetail);
    
    $detail = [];
    if($resDetail) {
        while($r = $resDetail->fetch_assoc()) { 
            $detail[] = $r; 
        }
    }
    echo json_encode(['master' => $resMaster, 'detail' => $detail]);
}

// 3. Proses Simpan Transaksi Pembelian (Master & Detail)
elseif ($aksi == 'simpan_pembelian') {
    $master = json_decode($_POST['data_master'], true);
    $detail = json_decode($_POST['data_detail'], true);

    $kodepb = "pb" . date("YmdHis");
    $tgl = $master['tanggal'];
    $supplier = $master['kode_supplier'];
    $ket = $master['ket'];
    $tot = $master['total'];
    $diskon = $master['diskon'];
    $grand = $master['grandtotal'];

    $sqlMaster = "INSERT INTO masterpembelian (kodepb, tanggal, kode_supplier, ket, total, diskon, grandtotal) 
                  VALUES ('$kodepb', '$tgl', '$supplier', '$ket', '$tot', '$diskon', '$grand')";

    if ($conn->query($sqlMaster) === TRUE) {
        foreach ($detail as $itemRow) {
            $kodeItem = $itemRow['kode_barang'];
            $hargaBeli = $itemRow['harga'];
            $quantity = $itemRow['qty'];
            $subTotalItem = $itemRow['subtotal'];

            $sqlDetail = "INSERT INTO detailpembelian (kodepb, kode, hbeli, qty, subtotal) 
                          VALUES ('$kodepb', '$kodeItem', '$hargaBeli', '$quantity', '$subTotalItem')";
            $conn->query($sqlDetail);
        }
        echo "sukses";
    } else {
        echo "Gagal: " . $conn->error;
    }
}
$conn->close();
?>