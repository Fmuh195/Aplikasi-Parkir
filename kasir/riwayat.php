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

$query = mysqli_query($koneksi, "
    SELECT p.id_parkir, p.nopol, p.mulai_parkir, p.selesai_parkir, p.total_biaya,
           p.status_bayar, p.kasir_nama, p.waktu_transaksi,
           k.tipe_kendaraan, k.merek, k.model, k.warna,
           u.username
    FROM parkir p
    LEFT JOIN kendaraan k ON p.kendaraan_id = k.kendaraan_id
    LEFT JOIN user u ON p.user_id = u.user_id
    WHERE p.kasir_id = '$kasir_id' AND p.status = 'selesai'
    ORDER BY p.waktu_transaksi DESC
");
?>
<!doctype html>
<html class="no-js" lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&amp;subset=devanagari,latin-ext" rel="stylesheet">
    <title>Riwayat Transaksi - Kasir</title>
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
            min-width: 600px;
            width: 100%;
        }
        .badge-status {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-belum-bayar { background: #fff3cd; color: #856404; }
        .badge-sudah-bayar { background: #d4edda; color: #155724; }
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
                <h2 style="color: #333; font-weight: 600; margin-bottom: 20px;">Riwayat Transaksi</h2>

                <div class="table-responsive">
                    <table id="riwayatTable" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Pemilik</th>
                                <th>No. Kendaraan</th>
                                <th>Jenis</th>
                                <th>Waktu Masuk</th>
                                <th>Waktu Keluar</th>
                                <th>Biaya</th>
                                <th>Status Bayar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($query && mysqli_num_rows($query) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($query)):
                                    $status_bayar = $row['status_bayar'] ?? 'belum_bayar';
                                ?>
                                    <tr>
                                        <td><?php echo (int)$row['id_parkir']; ?></td>
                                        <td><?php echo htmlspecialchars($row['username'] ?? '-'); ?></td>
                                        <td><?php echo htmlspecialchars($row['nopol']); ?></td>
                                        <td><?php echo htmlspecialchars($row['tipe_kendaraan'] ?? '-'); ?></td>
                                        <td><?php echo !empty($row['mulai_parkir']) ? date('d/m/Y H:i', strtotime($row['mulai_parkir'])) : '-'; ?></td>
                                        <td><?php echo !empty($row['selesai_parkir']) ? date('d/m/Y H:i', strtotime($row['selesai_parkir'])) : '-'; ?></td>
                                        <td>Rp <?php echo number_format((float)($row['total_biaya'] ?? 0), 0, ',', '.'); ?></td>
                                        <td>
                                            <span class="badge-status <?php echo $status_bayar === 'sudah_bayar' ? 'badge-sudah-bayar' : 'badge-belum-bayar'; ?>">
                                                <?php echo $status_bayar === 'sudah_bayar' ? 'Sudah Bayar' : 'Belum Bayar'; ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="8" style="text-align:center; color:#888;">Belum ada riwayat transaksi.</td></tr>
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
            $('#riwayatTable').DataTable({
                "pageLength": 10,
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
