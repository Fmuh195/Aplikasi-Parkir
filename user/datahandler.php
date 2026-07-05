<?php
// ============================================
// datahandler.php
// Menangani logika scan barcode masuk & keluar
// ============================================

session_start();

if (!isset($_SESSION['login']) || !isset($_SESSION['user']) || !isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'user') {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

include('../config/config.php');

$user_id = $_SESSION['user_id'];
$barcode = isset($_POST['barcode']) ? mysqli_real_escape_string($koneksi, $_POST['barcode']) : '';

// Kasir context (jika role kasir login)
$kasir_id = null;
$kasir_nama = null;
if (isset($_SESSION['user']) && isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'kasir') {
    $kasir_id = (int)$_SESSION['user_id'];
    $kasir_nama = isset($_SESSION['uname']) ? $_SESSION['uname'] : null;
}


if (empty($barcode)) {
    echo json_encode(['status' => 'error', 'message' => 'Barcode tidak valid']);
    exit;
}

// Cek apakah kendaraan user sedang dalam status parkir aktif
$cekParkir = mysqli_query($koneksi,
    "SELECT * FROM parkir WHERE user_id = '$user_id' AND status = 'parkir' LIMIT 1"
);
$dataParkir = mysqli_fetch_assoc($cekParkir);

if (!$dataParkir) {
    // ============================================
    // SCAN MASUK - Belum ada parkir aktif
    // ============================================

    // Ambil data kendaraan milik user
    $cekKendaraan = mysqli_query($koneksi,
        "SELECT * FROM kendaraan WHERE user_id = '$user_id' LIMIT 1"
    );
    $dataKendaraan = mysqli_fetch_assoc($cekKendaraan);

    if (!$dataKendaraan) {
        echo json_encode(['status' => 'error', 'message' => 'Data kendaraan tidak ditemukan. Silakan input kendaraan terlebih dahulu.']);
        exit;
    }

    $kendaraan_id = $dataKendaraan['kendaraan_id'];
    $nopol        = mysqli_real_escape_string($koneksi, $dataKendaraan['nopol']);

    date_default_timezone_set('Asia/Makassar');
    $waktuMasuk = date('Y-m-d H:i:s');

    $insertFields = "user_id, kendaraan_id, nopol, mulai_parkir, status";
    $insertValues = "'$user_id', '$kendaraan_id', '$nopol', '$waktuMasuk', 'parkir'";

    // Jika kasir login, simpan identitas kasir
    if (!empty($kasir_id) && !empty($kasir_nama)) {
        $insertFields .= ", kasir_id, kasir_nama";
        $insertValues .= ", '$kasir_id', '$kasir_nama'";
    }

    $insert = mysqli_query(
        $koneksi,
        "INSERT INTO parkir ($insertFields) VALUES ($insertValues)"
    );

    if ($insert) {
        echo json_encode([
            'status'  => 'masuk',
            'message' => 'Check-in berhasil! Selamat parkir.',
            'nopol'   => $nopol,
            'waktu'   => $waktuMasuk
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan data parkir: ' . mysqli_error($koneksi)]);
    }

} else {
    // ============================================
    // SCAN KELUAR - Ada parkir aktif, catat waktu keluar
    // ============================================

    $id_parkir = $dataParkir['id_parkir'];

    date_default_timezone_set('Asia/Makassar');
    $waktuKeluar = date('Y-m-d H:i:s');

    // Hitung durasi dan biaya parkir
    $mulai = new DateTime($dataParkir['mulai_parkir']);
    $selesai = new DateTime($waktuKeluar);
    $diff = $mulai->diff($selesai);
    $jamParkir = ($diff->days * 24) + $diff->h;
    if ($diff->i > 0 || $diff->s > 0) {
        $jamParkir++;
    }
    if ($jamParkir < 1) $jamParkir = 1;

    $tipe = mysqli_query($koneksi, "SELECT tipe_kendaraan FROM kendaraan WHERE kendaraan_id = '{$dataParkir['kendaraan_id']}'");
    $dataTipe = mysqli_fetch_assoc($tipe);
    $tipe_kendaraan = $dataTipe['tipe_kendaraan'] ?? 'Motor';

    if ($tipe_kendaraan == 'Mobil') {
        $biaya = 7000 + (($jamParkir - 1) * 3000);
    } else {
        $biaya = 5000 + (($jamParkir - 1) * 2000);
    }

    // Jika kasir login, simpan identitas kasir juga saat checkout
    $setKasir = '';
    if (!empty($kasir_id) && !empty($kasir_nama)) {
        $setKasir = ", kasir_id = '$kasir_id', kasir_nama = '$kasir_nama', waktu_transaksi = NOW()";
    }

    $update = mysqli_query(
        $koneksi,
        "UPDATE parkir 
         SET selesai_parkir = '$waktuKeluar', status = 'selesai', total_biaya = '$biaya'{$setKasir}
         WHERE id_parkir = '$id_parkir'"
    );

    if ($update) {
        echo json_encode([
            'status'  => 'keluar',
            'message' => 'Check-out berhasil! Mengarahkan ke halaman pembayaran...',
            'nopol'   => $dataParkir['nopol'],
            'waktu'   => $waktuKeluar,
            'biaya'   => $biaya
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal update data parkir: ' . mysqli_error($koneksi)]);
    }
}
?>