<?php

session_start();

if (!isset($_SESSION['login']) || !isset($_SESSION['user']) || !isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'user') {
    header("location:../../index.php");
    exit;
}

include('../../config/config.php');

$user_id = $_SESSION['user_id'];

$query = mysqli_query(
    $koneksi,
    "SELECT *
     FROM parkir
     WHERE user_id='$user_id'
     AND status='parkir'
     LIMIT 1"
);

$data = mysqli_fetch_assoc($query);

$mulai = strtotime($data['mulai_parkir']);
$selesai = time();

$durasiMenit =
floor(($selesai - $mulai)/60);

$biaya =
$data['biaya'];

mysqli_query(
    $koneksi,
    "UPDATE parkir
     SET
     selesai_parkir = NOW(),
     durasi_menit = '$durasiMenit',
     status='selesai',
     status_bayar='sudah_bayar'
     WHERE id_parkir='".$data['id_parkir']."'"
);

echo "success";