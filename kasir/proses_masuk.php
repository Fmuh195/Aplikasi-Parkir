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

// Cek apakah user target adalah role 'user' (bukan admin/kasir)
$cek_user = mysqli_query($koneksi, "SELECT user_id FROM user WHERE user_id = '$user_id_target' AND role = 'user'");
if (!$cek_user || mysqli_num_rows($cek_user) == 0) {
    header("location:transaksi.php?status=error&msg=Pelanggan tidak ditemukan");
    exit;
}

// Cek apakah sudah ada parkir aktif
$cek_aktif = mysqli_query($koneksi, "SELECT id_parkir FROM parkir WHERE user_id = '$user_id_target' AND status = 'parkir' LIMIT 1");
if ($cek_aktif && mysqli_num_rows($cek_aktif) > 0) {
    header("location:transaksi.php?status=error&msg=Pelanggan sedang parkir");
    exit;
}

// Ambil data kendaraan
$cek_kendaraan = mysqli_query($koneksi, "SELECT * FROM kendaraan WHERE user_id = '$user_id_target' LIMIT 1");
$data_kendaraan = mysqli_fetch_assoc($cek_kendaraan);

if (!$data_kendaraan) {
    header("location:transaksi.php?status=error&msg=Pelanggan belum punya data kendaraan");
    exit;
}

$kendaraan_id = $data_kendaraan['kendaraan_id'];
$nopol = mysqli_real_escape_string($koneksi, $data_kendaraan['nopol']);

date_default_timezone_set('Asia/Makassar');
$waktuMasuk = date('Y-m-d H:i:s');

$insert = mysqli_query($koneksi, "
    INSERT INTO parkir (user_id, kasir_id, kasir_nama, kendaraan_id, nopol, mulai_parkir, status)
    VALUES ('$user_id_target', '$kasir_id', '$kasir_nama', '$kendaraan_id', '$nopol', '$waktuMasuk', 'parkir')
");

if ($insert) {
    header("location:transaksi.php?status=success&msg=Check-in berhasil untuk $nopol");
} else {
    header("location:transaksi.php?status=error&msg=Gagal check-in: " . mysqli_error($koneksi));
}
