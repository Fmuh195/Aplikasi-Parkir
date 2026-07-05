<?php
session_start();
if (!isset($_SESSION['login']) || !isset($_SESSION['user']) || !isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'admin') {
    header("location:../../index.php");
    exit;
}

include('../../config/config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = intval($_POST['user_id']);
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Ambil hash password lama dari database jika password baru kosong
    if (empty($password)) {
        $query = "SELECT password FROM user WHERE user_id = ?";
        $stmt = $koneksi->prepare($query);
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $hashedPassword = $user['password']; // Gunakan hash lama
        } else {
            // Jika user tidak ditemukan
            $_SESSION['status'] = 'error';
            $_SESSION['message'] = 'User tidak ditemukan!';
            header("Location: kelola_users.php");
            exit;
        }
    } else {
        // Jika password diisi, buat hash baru
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    }

    // Update data user
    $updateQuery = "UPDATE user SET username = ?, password = ? WHERE user_id = ?";
    $stmt = $koneksi->prepare($updateQuery);
    $stmt->bind_param('ssi', $username, $hashedPassword, $user_id);

    if ($stmt->execute()) {
        $_SESSION['status'] = 'success';
        $_SESSION['message'] = 'User berhasil diperbarui!';
    } else {
        $_SESSION['status'] = 'error';
        $_SESSION['message'] = 'Gagal memperbarui user!';
    }

    $stmt->close();
    header("Location: ../users.php");
    exit;
}
