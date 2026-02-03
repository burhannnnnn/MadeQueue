<?php
// 1. Panggil library dompdf manual
require_once 'dompdf/autoload.inc.php'; 
include 'config.php';
use Dompdf\Dompdf;
use Dompdf\Options;

// 2. Pengaturan agar bisa baca gambar/CSS eksternal (Opsional)
$options = new Options();
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);

// 3. Ambil data dari database (Logika yang sama)
$id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : null;

if ($id) {
    // Cetap per baris
    $query = "SELECT a.*, p.name as patient_name, d.name as doctor_name 
              FROM appointments a 
              JOIN users p ON a.patient_id = p.id 
              JOIN users d ON a.doctor_id = d.id 
              WHERE a.id = '$id'";
} else {
    // Cetak semua
    $query = "SELECT a.*, p.name as patient_name, d.name as doctor_name 
              FROM appointments a 
              JOIN users p ON a.patient_id = p.id 
              JOIN users d ON a.doctor_id = d.id 
              WHERE a.status = 'COMPLETED' ORDER BY a.date DESC";
}

$result = mysqli_query($conn, $query);

// 4. Desain Tampilan PDF (HTML & CSS)
$html = '
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: "Helvetica", sans-serif; line-height: 1.6; }
        .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        .kop h2 { margin: 0; color: #0c4a6e; }
        .kop p { margin: 0; font-size: 12px; color: #64748b; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #0ea5e9; color: white; padding: 10px; font-size: 12px; }
        td { border: 1px solid #e2e8f0; padding: 10px; font-size: 11px; vertical-align: top; }
        tr:nth-child(even) { background-color: #f8fafc; }
        .footer { margin-top: 50px; float: right; width: 200px; text-align: center; }
    </style>
</head>
<body>
    <div class="kop">
        <h2>MADEQUEUE CLINIC SYSTEM</h2>
        <p>Jl. Kesehatan No. 123, Kota Anda | Telp: (021) 123456</p>
        <p><b>LAPORAN REKAM MEDIS PASIEN</b></p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="15%">Tanggal</th>
                <th width="20%">Pasien</th>
                <th width="20%">Dokter</th>
                <th>Diagnosa & Catatan Medis</th>
            </tr>
        </thead>
        <tbody>';

while($row = mysqli_fetch_assoc($result)) {
    $html .= '
        <tr>
            <td style="text-align: center;">' . date('d/m/Y', strtotime($row['date'])) . '</td>
            <td>' . $row['patient_name'] . '</td>
            <td>' . $row['doctor_name'] . '</td>
            <td>' . ($row['diagnosis'] ?: "<i>Tidak ada catatan</i>") . '</td>
        </tr>';
}

$html .= '
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada: ' . date('d F Y') . '</p>
        <br><br><br>
        <p><b>Administrasi Klinik</b></p>
    </div>
</body>
</html>';

// 5. Eksekusi Render
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// 6. Kirim ke Browser
$dompdf->stream("Laporan_Medis.pdf", ["Attachment" => false]);