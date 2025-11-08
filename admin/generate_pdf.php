<?php
session_start();
include "../koneksi.php";
require_once '../vendor/setasign/fpdf/fpdf.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

// Ambil data pengaduan
$result_pengaduan = mysqli_query($conn, "SELECT p.*, u.nama FROM pengaduan p JOIN users u ON p.id_user = u.id_user ORDER BY p.tgl_pengaduan DESC");

// Hitung statistik
$total_pending = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pengaduan WHERE status = 'pending'"));
$total_all = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pengaduan"));
$total_ditolak = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pengaduan WHERE status = 'ditolak'"));
$total_diterima = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pengaduan WHERE status = 'diterima'"));
$total_selesai = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pengaduan WHERE status = 'selesai'"));

// Buat PDF
$pdf = new FPDF('P', 'mm', 'A4'); // Portrait orientation for A4 paper
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);

// Header
$pdf->Cell(0, 15, 'Laporan Pengaduan Masyarakat', 0, 1, 'C');
$pdf->SetFont('Arial', '', 10);
date_default_timezone_set('Asia/Jakarta');
$pdf->Cell(0, 8, 'Tanggal Generate: ' . date('d-m-Y H:i:s'), 0, 1, 'C');
$pdf->Ln(5);

// Statistik
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'Statistik Pengaduan', 0, 1);
$pdf->SetFont('Arial', '', 10);

// Statistik dalam bentuk tabel
$pdf->SetFillColor(240, 240, 240);
$pdf->Cell(40, 8, 'Total Laporan', 1, 0, 'L', true);
$pdf->Cell(20, 8, $total_all, 1, 1, 'C');

$pdf->Cell(40, 8, 'Pending', 1, 0, 'L');
$pdf->Cell(20, 8, $total_pending, 1, 1, 'C');

$pdf->Cell(40, 8, 'Ditolak', 1, 0, 'L');
$pdf->Cell(20, 8, $total_ditolak, 1, 1, 'C');

$pdf->Cell(40, 8, 'Diterima', 1, 0, 'L');
$pdf->Cell(20, 8, $total_diterima, 1, 1, 'C');

$pdf->Cell(40, 8, 'Selesai', 1, 0, 'L');
$pdf->Cell(20, 8, $total_selesai, 1, 1, 'C');

$pdf->Ln(10);

// Tabel pengaduan
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'Daftar Pengaduan', 0, 1);

// Header tabel
$pdf->SetFont('Arial', 'B', 6);
$pdf->SetFillColor(200, 200, 200);
$pdf->Cell(8, 8, 'No', 1, 0, 'C', true);
$pdf->Cell(30, 8, 'Nama', 1, 0, 'C', true);
$pdf->Cell(50, 8, 'Isi Laporan', 1, 0, 'C', true);
$pdf->Cell(25, 8, 'Tanggal', 1, 0, 'C', true);
$pdf->Cell(20, 8, 'Status', 1, 0, 'C', true);
$pdf->Cell(35, 8, 'Tanggapan', 1, 1, 'C', true);

// Data tabel
$pdf->SetFont('Arial', '', 7);
$no = 1;
$fill = false;
while ($row = mysqli_fetch_assoc($result_pengaduan)) {
    $pdf->SetFillColor(245, 245, 245);
    $pdf->Cell(8, 6, $no++, 1, 0, 'C', $fill);
    $pdf->Cell(30, 6, substr($row['nama'], 0, 20), 1, 0, 'L', $fill);

    // MultiCell untuk isi laporan yang panjang
    $x = $pdf->GetX();
    $y = $pdf->GetY();
    $pdf->MultiCell(50, 6, substr($row['isi_laporan'], 0, 60), 1, 'L', $fill);
    $pdf->SetXY($x + 50, $y);

    $pdf->Cell(25, 6, $row['tgl_pengaduan'], 1, 0, 'C', $fill);
    $pdf->Cell(20, 6, $row['status'], 1, 0, 'C', $fill);

    // MultiCell untuk tanggapan yang panjang
    $x2 = $pdf->GetX();
    $y2 = $pdf->GetY();
    $pdf->MultiCell(35, 6, substr($row['tanggapan'] ?? '', 0, 45), 1, 'L', $fill);
    $pdf->SetXY($x2 + 35, $y2);

    $pdf->Ln();
    $fill = !$fill;
}

// Output PDF
$pdf->Output('D', 'laporan_pengaduan_' . date('Y-m-d') . '.pdf');
?>
