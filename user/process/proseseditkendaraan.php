<?php
session_start();

if (!isset($_SESSION['login']) || !isset($_SESSION['user']) || !isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'user') {
    header("location:../../index.php");
    exit;
}

include('../../config/config.php');

$user_id = $_SESSION['user_id'];
$nopol = $_POST['nopol'];
$tipe = $_POST['tipekendaraan'];
$merek = $_POST['merek'];
$model = $_POST['model'];
$warna = $_POST['warna'];
$kontak = $_POST['kontak'];

$query = mysqli_query($koneksi, "UPDATE kendaraan SET nopol='$nopol', tipe_kendaraan='$tipe', merek='$merek', model='$model', warna='$warna', kontak='$kontak' WHERE user_id='$user_id'");

if ($query) {
    header("location:../index.php");
} else {
    echo "ERROR, data gagal diupdate: " . mysqli_error($koneksi);
}

?>