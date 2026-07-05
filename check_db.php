<?php
include 'config/config.php';

echo "=== TABEL USER ===\n";
$result = mysqli_query($koneksi, "DESCRIBE user");
while ($row = mysqli_fetch_assoc($result)) {
    print_r($row);
}

echo "\n=== TABEL PARKIR ===\n";
$result = mysqli_query($koneksi, "DESCRIBE parkir");
while ($row = mysqli_fetch_assoc($result)) {
    print_r($row);
}

echo "\n=== TEST ROLE KASIR ===\n";
$result = mysqli_query($koneksi, "SELECT user_id, username, role FROM user WHERE role='kasir'");
echo "Kasir count: " . mysqli_num_rows($result) . "\n";
?>