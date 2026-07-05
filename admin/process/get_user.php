<?php
session_start();
if (!isset($_SESSION['login']) || !isset($_SESSION['user']) || !isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

include('../../config/config.php');

// Cek apakah `user_id` dikirim melalui POST
if (isset($_POST['user_id'])) {
    $user_id = intval($_POST['user_id']);

    // Query untuk mendapatkan data user berdasarkan `user_id`
    $query = "SELECT user_id, username, password FROM user WHERE user_id = ?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        echo json_encode($user); // Kirim data sebagai JSON
    } else {
        echo json_encode(['error' => 'User tidak ditemukan']);
    }

    $stmt->close();
} else {
    echo json_encode(['error' => 'Invalid request']);
}
