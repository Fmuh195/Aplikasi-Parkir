<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("location:../index.php");
    exit;
}

if (!isset($_SESSION['user']) || !isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'kasir') {
    header("location:../index.php");
    exit;
}

include('../config/config.php');
$kasir_id = (int)$_SESSION['user_id'];
$kasir_nama = isset($_SESSION['uname']) ? $_SESSION['uname'] : '';

$status_msg = isset($_GET['status']) ? $_GET['status'] : '';
$status_text = isset($_GET['msg']) ? $_GET['msg'] : '';

// Ambil daftar transaksi yang butuh konfirmasi pembayaran
$query_selesai = mysqli_query($koneksi, "
    SELECT p.id_parkir, p.nopol, p.mulai_parkir, p.selesai_parkir, p.total_biaya,
           p.status_bayar, p.kasir_nama, p.kasir_id, p.bukti_bayar,
           k.tipe_kendaraan, k.merek, k.model, k.warna,
           u.username
    FROM parkir p
    LEFT JOIN kendaraan k ON p.kendaraan_id = k.kendaraan_id
    LEFT JOIN user u ON p.user_id = u.user_id
    WHERE p.status = 'selesai'
    ORDER BY p.selesai_parkir DESC
");

// Ambil daftar yang sedang parkir
$query_aktif = mysqli_query($koneksi, "
    SELECT p.id_parkir, p.nopol, p.mulai_parkir,
           k.tipe_kendaraan, k.merek, k.model,
           u.username, u.user_id
    FROM parkir p
    LEFT JOIN kendaraan k ON p.kendaraan_id = k.kendaraan_id
    LEFT JOIN user u ON p.user_id = u.user_id
    WHERE p.status = 'parkir'
    ORDER BY p.mulai_parkir DESC
");
?>
<!doctype html>
<html class="no-js" lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&amp;subset=devanagari,latin-ext" rel="stylesheet">
    <title>Kelola Transaksi - Kasir</title>
    <link rel="shortcut icon" type="image/icon" href="../admin/assets/logo/favicon.png" />
    <link rel="stylesheet" href="../admin/assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="../admin/assets/css/flaticon.css">
    <link rel="stylesheet" href="../admin/assets/css/animate.css">
    <link rel="stylesheet" href="../admin/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../admin/assets/css/bootsnav.css">
    <link rel="stylesheet" href="../admin/assets/css/style.css">
    <link rel="stylesheet" href="../admin/assets/css/responsive.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/dataTables.bootstrap.min.css">
    <style>
        .welcome-hero {
            display: block;
            height: auto;
            background: linear-gradient(rgba(248, 248, 255, 0.9), rgba(248, 248, 255, 0.9)), url('../admin/assets/images/bg-pattern.png');
            padding: 130px 0 50px;
        }
        .content-wrapper {
            background: white;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            padding: 25px;
            margin-top: 20px;
        }
        body {
            overflow-x: visible !important;
        }
        .table thead th {
            background-color: #4e73df;
            color: white;
            border: none;
            padding: 12px;
            font-size: 13px;
            white-space: nowrap;
        }
        .table td {
            white-space: nowrap;
            vertical-align: middle;
        }
        .table-responsive {
            padding: 0;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        .table-responsive .dataTables_wrapper {
            overflow-x: auto;
            min-width: 100%;
        }
        .table-responsive table {
            min-width: 900px;
            width: 100%;
        }
        .section-title {
            color: #333;
            font-weight: 600;
            font-size: 20px;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #4e73df;
        }
        .badge-status {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-parkir { background: #cce5ff; color: #004085; }
        .badge-selesai { background: #d4edda; color: #155724; }
        .badge-belum-bayar { background: #fff3cd; color: #856404; }
        .badge-sudah-bayar { background: #d4edda; color: #155724; }
        .badge-ditolak { background: #f8d7da; color: #721c24; }
        .search-box {
            background: #f8f9fc;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 25px;
            border: 1px solid #e3e6f0;
        }
        .search-result {
            background: #f0f4ff;
            border-radius: 8px;
            padding: 15px;
            margin-top: 15px;
            border-left: 4px solid #4e73df;
        }
        .btn-acc { background: #1cc88a; color: #fff; }
        .btn-acc:hover { background: #17a673; color: #fff; }
        .btn-tolak { background: #e74a3b; color: #fff; }
        .btn-tolak:hover { background: #d52a1a; color: #fff; }
        .btn-proses { background: #4e73df; color: #fff; }
        .btn-keluar { background: #f6c23e; color: #fff; }
        .panel-card {
            background: #f8f9fc;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
            border: 1px solid #e3e6f0;
        }
        @media print {
            header, .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <section id="welcome-hero" class="welcome-hero">
        <div class="container">
            <div class="content-wrapper">

                <?php if ($status_msg === 'success'): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fa fa-check-circle"></i> <?php echo htmlspecialchars($status_text); ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    </div>
                <?php elseif ($status_msg === 'error'): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fa fa-exclamation-circle"></i> <?php echo htmlspecialchars($status_text); ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    </div>
                <?php endif; ?>

                <h2 class="section-title"><i class="fa fa-shopping-cart"></i> Kelola Transaksi</h2>
                <p style="color: #888; margin-bottom: 20px;">Kasir: <strong><?php echo htmlspecialchars($kasir_nama); ?></strong></p>

                <!-- Search Pelanggan -->
                <div class="search-box no-print">
                    <form method="GET" class="row align-items-end">
                        <div class="col-md-5">
                            <label style="font-size: 13px; color: #555;">Cari Pelanggan</label>
                            <input type="text" name="cari" class="form-control" placeholder="Cari username atau nomor polisi..."
                                   value="<?php echo isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : ''; ?>">
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary" style="margin-top: 24px; width: 100%;"><i class="fa fa-search"></i> Cari</button>
                        </div>
                    </form>

                    <?php if (isset($_GET['cari']) && !empty($_GET['cari'])):

                        $cari = mysqli_real_escape_string($koneksi, $_GET['cari']);
                        $cari_pelanggan = mysqli_query($koneksi, "
                            SELECT u.user_id, u.username,
                                   k.kendaraan_id, k.nopol, k.tipe_kendaraan, k.merek, k.model, k.warna
                            FROM user u
                            LEFT JOIN kendaraan k ON u.user_id = k.user_id
                            WHERE (u.username LIKE '%$cari%' OR k.nopol LIKE '%$cari%')
                              AND u.role = 'user'
                            LIMIT 5
                        ");
                        if ($cari_pelanggan && mysqli_num_rows($cari_pelanggan) > 0):
                    ?>
                        <div class="search-result">
                            <h5 style="color: #4e73df; font-weight: 600; margin-bottom: 10px;">
                                <i class="fa fa-user"></i> Hasil Pencarian:
                            </h5>
                            <?php while ($pelanggan = mysqli_fetch_assoc($cari_pelanggan)):
                                $user_id_target = (int)$pelanggan['user_id'];
                                $cek_aktif = mysqli_query($koneksi, "SELECT id_parkir FROM parkir WHERE user_id = '$user_id_target' AND status = 'parkir' LIMIT 1");
                                $sedang_parkir = $cek_aktif && mysqli_num_rows($cek_aktif) > 0;
                            ?>
                                <div class="panel-card">
                                    <div class="row align-items-center">
                                        <div class="col-md-3">
                                            <strong><?php echo htmlspecialchars($pelanggan['username']); ?></strong>
                                        </div>
                                        <div class="col-md-2">
                                            <?php echo htmlspecialchars($pelanggan['nopol'] ?? '-'); ?>
                                        </div>
                                        <div class="col-md-2">
                                            <?php if ($pelanggan['tipe_kendaraan']): ?>
                                                <span class="badge-status badge-parkir"><?php echo htmlspecialchars($pelanggan['tipe_kendaraan']); ?></span>
                                            <?php else: ?>
                                                <span style="color: #888;">-</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-md-2">
                                            <?php echo htmlspecialchars(($pelanggan['merek'] ?? '') . ' ' . ($pelanggan['model'] ?? '')); ?>
                                        </div>
                                        <div class="col-md-3 text-right">
                                            <?php if ($pelanggan['kendaraan_id']): ?>
                                                <?php if ($sedang_parkir): ?>
                                                    <a href="proses_keluar.php?user_id=<?php echo $user_id_target; ?>" class="btn btn-warning btn-sm" onclick="return confirm('Proses check-out untuk <?php echo htmlspecialchars($pelanggan['username']); ?>?')">
                                                        <i class="fa fa-sign-out"></i> Proses Keluar
                                                    </a>
                                                <?php else: ?>
                                                    <a href="proses_masuk.php?user_id=<?php echo $user_id_target; ?>" class="btn btn-primary btn-sm" onclick="return confirm('Proses check-in untuk <?php echo htmlspecialchars($pelanggan['username']); ?>?')">
                                                        <i class="fa fa-sign-in"></i> Proses Masuk
                                                    </a>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span style="color: #888; font-size: 12px;">Belum ada kendaraan</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                        <?php else: ?>
                            <div class="alert alert-info" style="margin-top: 15px; margin-bottom: 0;">Pelanggan tidak ditemukan.</div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

                <!-- Sedang Parkir -->
                <h3 class="section-title" style="font-size: 17px;"><i class="fa fa-car"></i> Sedang Parkir</h3>
                <div class="table-responsive" style="margin-bottom: 30px;">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Pemilik</th>
                                <th>No. Kendaraan</th>
                                <th>Jenis</th>
                                <th>Waktu Masuk</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($query_aktif && mysqli_num_rows($query_aktif) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($query_aktif)): ?>
                                    <tr>
                                        <td><?php echo (int)$row['id_parkir']; ?></td>
                                        <td><?php echo htmlspecialchars($row['username'] ?? '-'); ?></td>
                                        <td><?php echo htmlspecialchars($row['nopol']); ?></td>
                                        <td><?php echo htmlspecialchars($row['tipe_kendaraan'] ?? '-'); ?></td>
                                        <td><?php echo !empty($row['mulai_parkir']) ? date('d/m/Y H:i', strtotime($row['mulai_parkir'])) : '-'; ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="5" style="text-align:center; color:#888;">Tidak ada kendaraan yang sedang parkir.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Riwayat Transaksi + ACC/TIDAK -->
                <h3 class="section-title" style="font-size: 17px;"><i class="fa fa-file-text"></i> Riwayat Transaksi</h3>
                <div class="table-responsive">
                    <table id="transaksiTable" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Pemilik</th>
                                <th>No. Kendaraan</th>
                                <th>Jenis</th>
                                <th>Waktu Masuk</th>
                                <th>Waktu Keluar</th>
                                <th>Durasi</th>
                                <th>Biaya</th>
                                <th>Status</th>
                                <th>Kasir</th>
                                <th style="min-width: 140px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($query_selesai && mysqli_num_rows($query_selesai) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($query_selesai)):
                                    $selesai = $row['selesai_parkir'];
                                    $durasi = '';
                                    if (!empty($selesai)) {
                                        $mulai = new DateTime($row['mulai_parkir']);
                                        $selesai_dt = new DateTime($selesai);
                                        $diff = $mulai->diff($selesai_dt);
                                        if ($diff->days > 0) $durasi .= $diff->days . 'h ';
                                        if ($diff->h > 0) $durasi .= $diff->h . 'j ';
                                        $durasi .= $diff->i . 'm';
                                    } else {
                                        $durasi = '-';
                                    }
                                    $status_bayar = $row['status_bayar'] ?? 'belum_bayar';
                                    $badge_class = 'badge-belum-bayar';
                                    $badge_text = 'Belum Bayar';
                                    if ($status_bayar === 'sudah_bayar') {
                                        $badge_class = 'badge-sudah-bayar';
                                        $badge_text = 'Sudah Bayar';
                                    } elseif ($status_bayar === 'ditolak') {
                                        $badge_class = 'badge-ditolak';
                                        $badge_text = 'Ditolak';
                                    }
                                ?>
                                    <tr>
                                        <td><?php echo (int)$row['id_parkir']; ?></td>
                                        <td><?php echo htmlspecialchars($row['username'] ?? '-'); ?></td>
                                        <td><?php echo htmlspecialchars($row['nopol']); ?></td>
                                        <td><?php echo htmlspecialchars($row['tipe_kendaraan'] ?? '-'); ?></td>
                                        <td><?php echo !empty($row['mulai_parkir']) ? date('d/m/Y H:i', strtotime($row['mulai_parkir'])) : '-'; ?></td>
                                        <td><?php echo !empty($selesai) ? date('d/m/Y H:i', strtotime($selesai)) : '-'; ?></td>
                                        <td><?php echo $durasi; ?></td>
                                        <td>Rp <?php echo number_format((float)($row['total_biaya'] ?? 0), 0, ',', '.'); ?></td>
                                        <td>
                                            <span class="badge-status <?php echo $badge_class; ?>"><?php echo $badge_text; ?></span>
                                        </td>
                                        <td><?php echo htmlspecialchars($row['kasir_nama'] ?? '-'); ?></td>
                                        <td>
                                            <?php if ($status_bayar === 'belum_bayar'): ?>
                                                <?php if (!empty($row['bukti_bayar'])): ?>
                                                    <a href="../user/uploads/<?php echo htmlspecialchars($row['bukti_bayar']); ?>" target="_blank" class="btn btn-info btn-sm" title="Lihat Bukti Bayar">
                                                        <i class="fa fa-image"></i>
                                                    </a>
                                                <?php endif; ?>
                                                <a href="konfirmasi_bayar.php?id=<?php echo (int)$row['id_parkir']; ?>&aksi=acc" class="btn btn-acc btn-sm" onclick="return confirm('Setujui pembayaran ini?')">
                                                    <i class="fa fa-check"></i> ACC
                                                </a>
                                                <a href="konfirmasi_bayar.php?id=<?php echo (int)$row['id_parkir']; ?>&aksi=tolak" class="btn btn-tolak btn-sm" onclick="return confirm('Tolak pembayaran ini?')">
                                                    <i class="fa fa-times"></i> TIDAK
                                                </a>
                                            <?php else: ?>
                                                <span style="color:#888; font-size:12px;">-</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="11" style="text-align:center; color:#888;">Belum ada transaksi.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </section>

    <script src="../admin/assets/js/jquery.js"></script>
    <script src="../admin/assets/js/bootstrap.min.js"></script>
    <script src="../admin/assets/js/bootsnav.js"></script>
    <script src="../admin/assets/js/jquery.sticky.js"></script>
    <script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#transaksiTable').DataTable({
                "pageLength": 10,
                "order": [[0, "desc"]],
                "language": {
                    "lengthMenu": "Tampilkan _MENU_ data per halaman",
                    "zeroRecords": "Data tidak ditemukan",
                    "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                    "infoEmpty": "Tidak ada data",
                    "infoFiltered": "(difilter dari _MAX_ total data)",
                    "search": "Cari:",
                    "paginate": {
                        "first": "Pertama",
                        "last": "Terakhir",
                        "next": "Selanjutnya",
                        "previous": "Sebelumnya"
                    }
                }
            });
        });
    </script>
</body>
</html>
