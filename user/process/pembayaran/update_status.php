<?php
session_start();
if (!isset($_SESSION['login']) || !isset($_SESSION['user']) || !isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'user') {
    http_response_code(401);
    exit;
}

include('../../../config/config.php');

$id_parkir = isset($_POST['id_parkir']) ? mysqli_real_escape_string($koneksi, $_POST['id_parkir']) : 0;
$order_id = isset($_POST['order_id']) ? mysqli_real_escape_string($koneksi, $_POST['order_id']) : '';

if ($id_parkir > 0) {
    mysqli_query($koneksi, "UPDATE parkir SET status_bayar = 'sudah_bayar' WHERE id_parkir = '$id_parkir'");
}

echo json_encode(['status' => 'ok']);
?>
