<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("location:../index.php");
    exit;
}

if (!isset($_SESSION['user']) || !isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'kasir') {
    header("location:../index.php");
    exit;
}

include('../config/config.php');

$kasir_id = (int)$_SESSION['user_id'];
$kasir_nama = isset($_SESSION['uname']) ? $_SESSION['uname'] : '';
$user_id_target = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;

if ($user_id_target <= 0) {
    header("location:transaksi.php?status=error&msg=ID pelanggan tidak valid");
    exit;
}

// Cari parkir aktif
$cek_parkir = mysqli_query($koneksi, "
    SELECT p.*, k.tipe_kendaraan
    FROM parkir p
    LEFT JOIN kendaraan k ON p.kendaraan_id = k.kendaraan_id
    WHERE p.user_id = '$user_id_target' AND p.status = 'parkir'
    LIMIT 1
");
$data_parkir = mysqli_fetch_assoc($cek_parkir);

if (!$data_parkir) {
    header("location:transaksi.php?status=error&msg=Tidak ada parkir aktif untuk pelanggan ini");
    exit;
}

$id_parkir = $data_parkir['id_parkir'];

date_default_timezone_set('Asia/Makassar');
$waktuKeluar = date('Y-m-d H:i:s');

// Hitung durasi dan biaya
$mulai = new DateTime($data_parkir['mulai_parkir']);
$selesai = new DateTime($waktuKeluar);
$diff = $mulai->diff($selesai);
$jamParkir = ($diff->days * 24) + $diff->h;
if ($diff->i > 0 || $diff->s > 0) {
    $jamParkir++;
}
if ($jamParkir < 1) $jamParkir = 1;

$tipe_kendaraan = $data_parkir['tipe_kendaraan'] ?? 'Motor';

if ($tipe_kendaraan == 'Mobil') {
    $biaya = 3000 + (($jamParkir - 1) * 2000);
} else {
    $biaya = 2000 + (($jamParkir - 1) * 1000);
}

$update = mysqli_query($koneksi, "
    UPDATE parkir
    SET selesai_parkir = '$waktuKeluar',
        status = 'selesai',
        total_biaya = '$biaya',
        kasir_id = '$kasir_id',
        kasir_nama = '$kasir_nama',
        waktu_transaksi = NOW()
    WHERE id_parkir = '$id_parkir'
");

if ($update) {
    header("location:transaksi.php?status=success&msg=Check-out berhasil! Biaya: Rp " . number_format($biaya, 0, ',', '.'));
} else {
    header("location:transaksi.php?status=error&msg=Gagal check-out: " . mysqli_error($koneksi));
}
