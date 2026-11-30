<?php
// =========================================================================
// BACKEND CETAK PDF LAPORAN REKAP PENJUALAN MENGGUNAKAN FPDF
// =========================================================================
include 'koneksi.php';
require('fpdf/fpdf.php'); // Sesuaikan path ini dengan letak fpdf.php milikmu

$tglAwal = isset($_GET['tglAwal']) ? $_GET['tglAwal'] : '';
$tglAkhir = isset($_GET['tglAkhir']) ? $_GET['tglAkhir'] : '';

// 1. Mengambil data transaksi dari database berdasarkan filter parameter
$sql = "SELECT * FROM masterpenjualan WHERE 1=1";
if ($tglAwal != "" && $tglAkhir != "") {
    $sql .= " AND tanggal BETWEEN '$tglAwal' AND '$tglAkhir'";
}
$sql .= " ORDER BY tanggal DESC, kodepj DESC";
$result = $conn->query($sql);

// 2. Kustomisasi Class PDF dengan FPDF
class PDF extends FPDF {
    // Fungsi Header / Kepala Dokumen Halaman
    function Header() {
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 10, 'LAPORAN REKAP PENJUALAN', 0, 1, 'C');
        
        $this->SetFont('Arial', 'I', 10);
        $tglAwal = isset($_GET['tglAwal']) ? $_GET['tglAwal'] : '';
        $tglAkhir = isset($_GET['tglAkhir']) ? $_GET['tglAkhir'] : '';
        
        if ($tglAwal != "" && $tglAkhir != "") {
            $ta = explode('-', $tglAwal);
            $tk = explode('-', $tglAkhir);
            $periodeText = 'Periode Transaksi: ' . $ta[2].'-'.$ta[1].'-'.$ta[0] . ' s/d ' . $tk[2].'-'.$tk[1].'-'.$tk[0];
            $this->Cell(0, 6, $periodeText, 0, 1, 'C');
        } else {
            $this->Cell(0, 6, 'Periode Transaksi: Semua Periode', 0, 1, 'C');
        }
        
        // Garis batas dekoratif mendatar
        $this->Line(10, 28, 200, 28);
        $this->Ln(8);
    }
    
    // Fungsi Footer / Catatan Kaki Halaman
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Halaman ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
}

// 3. Memulai pembuatan lembar PDF (Ukuran A4 Potrait)
$pdf = new PDF('P', 'mm', 'A4');
$pdf->AliasNbPages();
$pdf->AddPage();

// Membuat struktur Tabel Header Utama
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(230, 230, 230); // Warna background abu-abu terang

$pdf->Cell(45, 8, 'Kode', 1, 0, 'C', true);
$pdf->Cell(35, 8, 'Tanggal', 1, 0, 'C', true);
$pdf->Cell(60, 8, 'Konsumen', 1, 0, 'C', true);
$pdf->Cell(50, 8, 'Grand Total', 1, 1, 'C', true);

// Loop data baris isi tabel rekap
$pdf->SetFont('Arial', '', 10);
$totalKeseluruhan = 0;

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $totalKeseluruhan += $row['grandtotal'];
        
        // Membalik format tanggal database YYYY-MM-DD ke Indonesia DD-MM-YYYY
        $t = explode('-', $row['tanggal']);
        $tglIndo = $t[2] . '-' . $t[1] . '-' . $t[0];
        
        $pdf->Cell(45, 8, $row['kodepj'], 1, 0, 'C');
        $pdf->Cell(35, 8, $tglIndo, 1, 0, 'C');
        $pdf->Cell(60, 8, ' ' . $row['konsumen'], 1, 0, 'L');
        $pdf->Cell(50, 8, 'Rp ' . number_format($row['grandtotal'], 0, ',', '.') . ' ', 1, 1, 'R');
    }
} else {
    $pdf->Cell(190, 8, 'Tidak ada riwayat data transaksi yang ditemukan.', 1, 1, 'C');
}

// Baris Footer untuk Total Keseluruhan
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(140, 8, 'Total Keseluruhan  ', 1, 0, 'R');
$pdf->Cell(50, 8, 'Rp ' . number_format($totalKeseluruhan, 0, ',', '.') . ' ', 1, 1, 'R');

// Mengirim hasil ke browser dengan mode "I" (Inline view di browser tab)
$pdf->Output('I', 'Laporan_Rekap_Penjualan.pdf');
?>