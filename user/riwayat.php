<?php
session_start();

if (!isset($_SESSION['login']) || !isset($_SESSION['user']) || !isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'user') {
    header("location:../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
include('../config/config.php');

$query = mysqli_query($koneksi,
    "SELECT p.*, k.tipe_kendaraan, k.merek, k.model, k.warna
     FROM parkir p
     LEFT JOIN kendaraan k ON p.kendaraan_id = k.kendaraan_id
     WHERE p.user_id = '$user_id'
     ORDER BY p.mulai_parkir DESC"
);
?>
<!doctype html>
<html class="no-js" lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&amp;subset=devanagari,latin-ext" rel="stylesheet">
    <title>Riwayat Parkir</title>
    <link rel="shortcut icon" type="image/icon" href="assets/logo/favicon.png" />
    <link rel="stylesheet" href="assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/css/flaticon.css">
    <link rel="stylesheet" href="assets/css/animate.css">
    <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="assets/css/owl.theme.default.min.css">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/bootsnav.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/taik.css">
    <link rel="stylesheet" href="assets/css/navbar.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <style>
        .riwayat-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .riwayat-card .badge-status {
            font-size: 12px;
            padding: 4px 12px;
            border-radius: 20px;
        }
        .badge-belum-bayar {
            background: #fff3cd;
            color: #856404;
        }
        .badge-sudah-bayar {
            background: #d4edda;
            color: #155724;
        }
        .badge-menunggu {
            background: #cce5ff;
            color: #004085;
        }
        .btn-selesai {
            background: #28a745;
            color: #fff;
            border: none;
            padding: 10px 24px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-selesai:hover {
            background: #218838;
            color: #fff;
        }
        .upload-btn {
            background: #007bff;
            color: #fff;
            border: none;
            padding: 8px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }
        .upload-btn:hover {
            background: #0069d9;
        }
        .preview-img {
            max-width: 120px;
            max-height: 90px;
            border-radius: 6px;
            object-fit: cover;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <section id="welcome-hero" class="welcome-hero">
        <div class="container" style="padding-top: 120px; padding-bottom: 40px;">
            <div class="row">
                <div class="col-md-12">
                    <h2 style="color: #fff; margin-bottom: 24px; text-align: center;">Riwayat Parkir</h2>

                    <?php if (mysqli_num_rows($query) == 0): ?>
                        <div class="riwayat-card text-center" style="color: #888;">
                            <i class="fa fa-history" style="font-size: 48px; margin-bottom: 16px;"></i>
                            <p>Belum ada riwayat parkir.</p>
                            <a href="index.php" class="btn-selesai">Kembali ke Dashboard</a>
                        </div>
                    <?php else: ?>
                        <?php while ($row = mysqli_fetch_assoc($query)):
                            $status_bayar = $row['status_bayar'] ?? 'belum_bayar';
                            $foto_kendaraan = $row['foto_kendaraan'] ?? '';
                            $bukti_bayar = $row['bukti_bayar'] ?? '';
                            $selesai_parkir = $row['selesai_parkir'] ?? '';
                            $total_biaya = $row['total_biaya'] ?? 0;

                            $durasi = '';
                            if (!empty($selesai_parkir)) {
                                $mulai = new DateTime($row['mulai_parkir']);
                                $selesai = new DateTime($selesai_parkir);
                                $diff = $mulai->diff($selesai);
                                $durasi = '';
                                if ($diff->days > 0) $durasi .= $diff->days . ' hari ';
                                if ($diff->h > 0) $durasi .= $diff->h . ' jam ';
                                $durasi .= $diff->i . ' menit';
                            } else {
                                $durasi = 'Masih parkir';
                            }
                        ?>
                        <div class="riwayat-card">
                            <div class="row align-items-center">
                                <div class="col-md-2 text-center">
                                    <?php if (!empty($foto_kendaraan) && file_exists('uploads/' . $foto_kendaraan)): ?>
                                        <img src="uploads/<?php echo $foto_kendaraan; ?>" alt="Foto Kendaraan" class="preview-img">
                                    <?php else: ?>
                                        <div style="background: #f0f0f0; width: 80px; height: 80px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; color: #aaa;">
                                            <i class="fa fa-car" style="font-size: 32px;"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-6"><strong>No. Polisi:</strong> <?php echo htmlspecialchars($row['nopol']); ?></div>
                                        <div class="col-6"><strong>Tipe:</strong> <?php echo htmlspecialchars($row['tipe_kendaraan'] ?? '-'); ?></div>
                                        <div class="col-6"><strong>Masuk:</strong> <?php echo date('d/m/Y H:i', strtotime($row['mulai_parkir'])); ?></div>
                                        <div class="col-6"><strong>Keluar:</strong> <?php echo !empty($selesai_parkir) ? date('d/m/Y H:i', strtotime($selesai_parkir)) : '-'; ?></div>
                                        <div class="col-6"><strong>Durasi:</strong> <?php echo $durasi; ?></div>
                                        <div class="col-6"><strong>Biaya:</strong> Rp <?php echo number_format($total_biaya, 0, ',', '.'); ?></div>
                                    </div>
                                </div>
                                <div class="col-md-4 text-end">
                                    <?php
                                        if ($status_bayar == 'sudah_bayar') {
                                            $badge_label = 'Lunas';
                                            $badge_class = 'badge-sudah-bayar';
                                        } elseif (!empty($bukti_bayar)) {
                                            $badge_label = 'Menunggu Konfirmasi';
                                            $badge_class = 'badge-menunggu';
                                        } else {
                                            $badge_label = 'Belum Bayar';
                                            $badge_class = 'badge-belum-bayar';
                                        }
                                    ?>
                                    <div class="mb-2">
                                        <span class="badge-status <?php echo $badge_class; ?>"><?php echo $badge_label; ?></span>
                                    </div>

                                    <?php if ($row['status'] == 'selesai'): ?>
                                        <?php if ($status_bayar == 'sudah_bayar'): ?>
                                            <div class="mb-2">
                                                <span class="badge-status badge-sudah-bayar">Lunas</span>
                                            </div>
                                            <?php if (!empty($bukti_bayar)): ?>
                                                <div class="mb-2">
                                                    <img src="uploads/<?php echo $bukti_bayar; ?>" alt="Bukti Bayar" class="preview-img" style="border: 1px solid #ddd;">
                                                </div>
                                            <?php endif; ?>
                                            <a href="index.php" class="btn-selesai">Selesai</a>
                                        <?php elseif (!empty($bukti_bayar)): ?>
                                            <div class="mb-2">
                                                <span class="badge-status badge-menunggu">Menunggu Konfirmasi</span>
                                            </div>
                                            <div class="mb-2">
                                                <img src="uploads/<?php echo $bukti_bayar; ?>" alt="Bukti Bayar" class="preview-img" style="border: 1px solid #ddd;">
                                            </div>
                                        <?php else: ?>
                                            <div class="mb-2">
                                                <span class="badge-status badge-belum-bayar">Belum Bayar</span>
                                            </div>
                                            <form action="process/upload_bukti.php" method="POST" enctype="multipart/form-data" style="display: inline-block;">
                                                <input type="hidden" name="id_parkir" value="<?php echo $row['id_parkir']; ?>">
                                                <input type="file" name="bukti_bayar" accept=".jpg,.jpeg,.png" required style="display: none;" class="file-input" data-id="<?php echo $row['id_parkir']; ?>">
                                                <button type="button" class="upload-btn" onclick="document.querySelector('.file-input[data-id=\'<?php echo $row['id_parkir']; ?>\']').click();">
                                                    <i class="fa fa-upload"></i> Upload Bukti Bayar
                                                </button>
                                                <span class="file-name" style="font-size: 12px; color: #888; margin-left: 8px;"></span>
                                            </form>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span style="color: #ffc107; font-weight: 600;">Sedang Parkir</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/jquery.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/bootsnav.js"></script>
    <script src="assets/js/jquery.sticky.js"></script>
    <script src="assets/js/custom.js"></script>

    <script>
        document.querySelectorAll('.file-input').forEach(function(input) {
            input.addEventListener('change', function() {
                var form = this.closest('form');
                var nameSpan = form.querySelector('.file-name');
                if (this.files && this.files[0]) {
                    var file = this.files[0];
                    var validTypes = ['image/jpeg', 'image/png'];
                    var maxSize = 2 * 1024 * 1024;

                    if (!validTypes.includes(file.type)) {
                        alert('Hanya file JPG, JPEG, dan PNG yang diizinkan.');
                        this.value = '';
                        return;
                    }

                    if (file.size > maxSize) {
                        alert('Ukuran file maksimal 2MB.');
                        this.value = '';
                        return;
                    }

                    nameSpan.textContent = file.name;
                    form.submit();
                }
            });
        });

        <?php if (isset($_GET['upload'])): ?>
            alert('<?php echo $_GET['upload'] == 'success' ? 'Bukti pembayaran berhasil diupload.' : 'Gagal upload bukti pembayaran.'; ?>');
        <?php endif; ?>
    </script>
</body>
</html>
