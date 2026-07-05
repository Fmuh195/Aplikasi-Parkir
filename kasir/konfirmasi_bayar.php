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
$id_parkir = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$aksi = isset($_GET['aksi']) ? $_GET['aksi'] : '';

if ($id_parkir <= 0 || !in_array($aksi, ['acc', 'tolak'])) {
    header("location:transaksi.php?status=error&msg=Aksi tidak valid");
    exit;
}

// Verifikasi data parkir exists
$cek = mysqli_query($koneksi, "SELECT id_parkir, status_bayar FROM parkir WHERE id_parkir = '$id_parkir' AND status = 'selesai'");
if (!$cek || mysqli_num_rows($cek) == 0) {
    header("location:transaksi.php?status=error&msg=Transaksi tidak ditemukan");
    exit;
}

$data = mysqli_fetch_assoc($cek);
if ($data['status_bayar'] === 'sudah_bayar') {
    header("location:transaksi.php?status=error&msg=Transaksi sudah dibayar sebelumnya");
    exit;
}

if ($aksi === 'acc') {
    $update = mysqli_query($koneksi, "
        UPDATE parkir
        SET status_bayar = 'sudah_bayar',
            kasir_id = '$kasir_id',
            kasir_nama = '$kasir_nama',
            waktu_transaksi = NOW()
        WHERE id_parkir = '$id_parkir'
    ");

    if ($update) {
        header("location:transaksi.php?status=success&msg=Pembayaran berhasil dikonfirmasi");
    } else {
        header("location:transaksi.php?status=error&msg=Gagal konfirmasi pembayaran");
    }
} elseif ($aksi === 'tolak') {
    $update = mysqli_query($koneksi, "
        UPDATE parkir
        SET status_bayar = 'ditolak',
            kasir_id = '$kasir_id',
            kasir_nama = '$kasir_nama',
            waktu_transaksi = NOW()
        WHERE id_parkir = '$id_parkir'
    ");

    if ($update) {
        header("location:transaksi.php?status=success&msg=Pembayaran ditolak");
    } else {
        header("location:transaksi.php?status=error&msg=Gagal menolak pembayaran");
    }
}
