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

$query = mysqli_query($koneksi, "INSERT INTO `kendaraan`(`user_id`, `nopol`, `tipe_kendaraan`, `merek`, `model`, `warna`, `kontak`) 
VALUES ('$user_id', '$nopol', '$tipe', '$merek', '$model', '$warna', '$kontak')");


if ($query) {
    # credirect ke page index
    header("location:../index.php");
} else {
    echo "ERROR, data gagal diupload" . mysqli_error($koneksi);
}

//mysql_close($host);
