<?php
session_start();

include "config.php";

$username = $_POST['username'];
$password = $_POST['password'];

$result = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username'");

if (mysqli_num_rows($result) === 1) {
    $row = mysqli_fetch_assoc($result);

    if (password_verify($password, $row['password'])) {
        // Simpan user_id ke session
        $_SESSION['login'] = true;
        $_SESSION['user_id'] = $row['user_id'];
        $_SESSION['uname'] = $row['username'];  // Simpan user_id ke dalam session
        $_SESSION['user'] = $row;

        // Pemeriksaan role
        if ($row['role'] === 'admin') {
            echo "<script>
                window.location.href='../admin/index.php'; 
            </script>";
        } elseif ($row['role'] === 'user') {
            echo "<script>
                window.location.href='../user/index.php'; 
            </script>";
        } elseif ($row['role'] === 'kasir') {
            echo "<script>
                window.location.href='../kasir/index.php'; 
            </script>";
        } else {
            echo "<script>
                alert('Role tidak dikenali!');
                window.location.href='../index.php'; 
            </script>";
        }
    } else {
        echo "<script>
            alert('Login Gagal! Password Salah');
            window.location.href='../index.php'; 
        </script>";
    }
} else {
    echo "<script>
        alert('Login Gagal! Username Tidak Terdaftar');
        window.location.href='../index.php';
    </script>";
}
