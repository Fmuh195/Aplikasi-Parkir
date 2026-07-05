<?php
session_start();

if (!isset($_SESSION['login']) || !isset($_SESSION['user']) || !isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'user') {
    header("location:../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
include('../config/config.php');

date_default_timezone_set('Asia/Makassar');

$queryCheckParkir = mysqli_query($koneksi,
    "SELECT * FROM parkir 
     WHERE user_id = '$user_id' AND status = 'selesai' 
     ORDER BY selesai_parkir DESC 
     LIMIT 1"
);
$dataParkir = mysqli_fetch_assoc($queryCheckParkir);

if (!$dataParkir) {
    header("location:scanbarcode.php");
    exit;
}

$kendaraan_id = $dataParkir['kendaraan_id'];
$nopol        = $dataParkir['nopol'];
$waktuMulai   = $dataParkir['mulai_parkir'];
$waktuSelesai = $dataParkir['selesai_parkir'];
$id_parkir    = $dataParkir['id_parkir'];
$total_biaya  = $dataParkir['total_biaya'] ?? 0;

$queryDetailKendaraan = mysqli_query($koneksi,
    "SELECT * FROM kendaraan WHERE kendaraan_id = '$kendaraan_id'"
);
$dataKendaraan = mysqli_fetch_assoc($queryDetailKendaraan);

if (!$dataKendaraan) {
    header("location:scanbarcode.php");
    exit;
}

$tipeKendaraan = $dataKendaraan['tipe_kendaraan'];
$merek         = $dataKendaraan['merek'];
$model         = $dataKendaraan['model'];
$warna         = $dataKendaraan['warna'];

$datetimeMulai   = new DateTime($waktuMulai);
$datetimeSelesai = new DateTime($waktuSelesai);
$interval        = $datetimeMulai->diff($datetimeSelesai);

$totalJam   = ($interval->days * 24) + $interval->h;
$totalMenit = $interval->i;

$waktuMulaiFormatted   = date('d/m/Y H:i:s', strtotime($waktuMulai));
$waktuSelesaiFormatted = date('d/m/Y H:i:s', strtotime($waktuSelesai));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Parkir</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            background-color: #f0f0f0;
            font-family: sans-serif;
        }
        .card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            padding: 24px;
            text-align: left;
            max-width: 420px;
            width: 100%;
            box-sizing: border-box;
        }
        h2 {
            margin-top: 0;
            margin-bottom: 20px;
            color: #333;
            text-align: center;
        }
        .divider {
            border: none;
            border-top: 1px solid #eee;
            margin: 16px 0;
        }
        .section-title {
            font-size: 13px;
            text-transform: uppercase;
            color: #888;
            letter-spacing: 0.5px;
            margin-bottom: 10px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 15px;
        }
        .detail-label {
            color: #555;
            min-width: 150px;
        }
        .detail-value {
            font-weight: 600;
            color: #222;
            text-align: right;
        }
        .highlight-row {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 10px 12px;
            margin-bottom: 8px;
        }
        .biaya-total {
            font-size: 22px;
            font-weight: 700;
            color: #28a745;
            text-align: center;
            margin: 16px 0 8px;
        }
        .biaya-label {
            text-align: center;
            color: #888;
            font-size: 13px;
            margin-bottom: 16px;
        }
        .qris-area {
            text-align: center;
            padding: 16px;
            background: #f8f9fa;
            border-radius: 10px;
            margin: 16px 0;
            border: 2px dashed #ccc;
        }
        .qris-area img {
            max-width: 200px;
            height: auto;
        }
        .qris-area p {
            margin: 8px 0 0;
            font-size: 13px;
            color: #555;
        }
        .btn-riwayat {
            background-color: #007bff;
            color: white;
            padding: 14px 20px;
            text-align: center;
            border-radius: 8px;
            border: none;
            display: block;
            width: 100%;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: 0.3s;
            box-sizing: border-box;
            text-decoration: none;
        }
        .btn-riwayat:hover { background-color: #0056b3; }
    </style>
</head>
<body>
<div class="card">
    <h2>Detail Parkir</h2>

    <div class="section-title">Info Kendaraan</div>
    <div class="detail-row">
        <span class="detail-label">Nomor Polisi</span>
        <span class="detail-value"><?php echo htmlspecialchars($nopol); ?></span>
    </div>
    <div class="detail-row">
        <span class="detail-label">Tipe</span>
        <span class="detail-value"><?php echo htmlspecialchars($tipeKendaraan); ?></span>
    </div>
    <div class="detail-row">
        <span class="detail-label">Merek & Model</span>
        <span class="detail-value"><?php echo htmlspecialchars($merek . ' ' . $model); ?></span>
    </div>

    <hr class="divider">

    <div class="section-title">Waktu Parkir</div>
    <div class="detail-row highlight-row">
        <span class="detail-label">Masuk</span>
        <span class="detail-value"><?php echo $waktuMulaiFormatted; ?></span>
    </div>
    <div class="detail-row highlight-row">
        <span class="detail-label">Keluar</span>
        <span class="detail-value"><?php echo $waktuSelesaiFormatted; ?></span>
    </div>
    <div class="detail-row">
        <span class="detail-label">Durasi</span>
        <span class="detail-value">
            <?php
            if ($totalJam > 0) echo $totalJam . ' jam ';
            echo $totalMenit . ' menit';
            ?>
        </span>
    </div>

    <hr class="divider">

    <div class="biaya-label">Total Biaya Parkir</div>
    <div class="biaya-total">Rp <?php echo number_format($total_biaya > 0 ? $total_biaya : 0, 0, ',', '.'); ?></div>
    <div class="biaya-label">
        <?php if ($tipeKendaraan == 'Motor'): ?>
            Motor: Rp 2.000 (jam ke-1) + Rp 1.000/jam berikutnya
        <?php else: ?>
            Mobil: Rp 3.000 (jam ke-1) + Rp 2.000/jam berikutnya
        <?php endif; ?>
    </div>

    <hr class="divider">

    <div class="section-title" style="text-align: center;">Pembayaran QRIS</div>
    <div class="qris-area">
        <img src="../assets/images/kiris.jpeg" alt="" width="1000" height="1    000">
        <p>Scan QRIS di atas untuk melakukan pembayaran</p>
        <p style="font-size: 12px; color: #999;">Ganti dengan QRIS asli Anda di <code>user/assets/images/qris.png</code></p>
    </div>

    <a href="riwayat.php" class="btn-riwayat">Lihat Riwayat & Upload Bukti Bayar</a>
</div>
</body>
</html>
