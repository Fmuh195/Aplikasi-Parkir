<?php
session_start();

if (!isset($_SESSION['login']) || !isset($_SESSION['user']) || !isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'user') {
    header("location:../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
include('../../config/config.php');

if ($_SERVER['REQUEST_METHOD'] != 'POST' || !isset($_FILES['bukti_bayar']) || !isset($_POST['id_parkir'])) {
    header("location:../riwayat.php?upload=error");
    exit;
}

$id_parkir = mysqli_real_escape_string($koneksi, $_POST['id_parkir']);

// Validasi kepemilikan
$check = mysqli_query($koneksi, "SELECT * FROM parkir WHERE id_parkir = '$id_parkir' AND user_id = '$user_id'");
if (mysqli_num_rows($check) == 0) {
    header("location:../riwayat.php?upload=error");
    exit;
}

$file = $_FILES['bukti_bayar'];
$allowed_types = ['image/jpeg', 'image/png'];
$max_size = 2 * 1024 * 1024; // 2MB

if (!in_array($file['type'], $allowed_types)) {
    header("location:../riwayat.php?upload=error");
    exit;
}

if ($file['size'] > $max_size) {
    header("location:../riwayat.php?upload=error");
    exit;
}

$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
$filename = 'bukti_' . $id_parkir . '_' . time() . '.' . $ext;
$dest = '../uploads/' . $filename;

if (move_uploaded_file($file['tmp_name'], $dest)) {
    mysqli_query($koneksi, "UPDATE parkir SET bukti_bayar = '$filename' WHERE id_parkir = '$id_parkir'");
    header("location:../riwayat.php?upload=success");
} else {
    header("location:../riwayat.php?upload=error");
}
exit;
?>
