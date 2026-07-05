<?php
session_start();

if (!isset($_SESSION['login']) || !isset($_SESSION['user']) || !isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'admin') {
    header("location:../index.php");
    exit;
}

include('../../config/config.php');

if (isset($_POST['id_parkir'])) {
    $id_parkir = intval($_POST['id_parkir']);

    $query = "DELETE FROM parkir WHERE id_parkir = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, 'i', $id_parkir);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(["status" => "success", "message" => "Data berhasil dihapus"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal menghapus data"]);
    }

    mysqli_stmt_close($stmt);
} else {
    echo json_encode(["status" => "error", "message" => "ID parkir tidak ditemukan"]);
}
