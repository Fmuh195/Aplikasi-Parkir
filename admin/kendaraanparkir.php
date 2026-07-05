<?php
session_start();

if (!isset($_SESSION['login']) || !isset($_SESSION['user']) || !isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'admin') {
    header("location:../index.php");
    exit;
}

include('../config/config.php');

$query = "SELECT 
    p.id_parkir,
    p.mulai_parkir,
    u.username,
    k.nopol,
    k.tipe_kendaraan,
    k.merek,
    k.model,
    k.warna,
    k.kontak
FROM parkir p
JOIN user u ON p.user_id = u.user_id
JOIN kendaraan k ON p.kendaraan_id = k.kendaraan_id
ORDER BY p.mulai_parkir DESC";

$result = mysqli_query($koneksi, $query);

if (!$result) {
    die("Query Error: " . mysqli_error($koneksi));
}
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&amp;subset=devanagari,latin-ext" rel="stylesheet">

    <title>Kendaraan Parkir - Admin</title>

    <link rel="shortcut icon" type="image/icon" href="assets/logo/favicon.png" />
    <link rel="stylesheet" href="assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/css/flaticon.css">
    <link rel="stylesheet" href="assets/css/animate.css">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/bootsnav.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/dataTables.bootstrap.min.css">

    <style>
        .welcome-hero {
            display: block;
            height: auto;
            background: linear-gradient(rgba(248, 248, 255, 0.9), rgba(248, 248, 255, 0.9)), url('assets/images/bg-pattern.png');
            padding: 130px 0 50px;
        }

        .content-wrapper {
            background: white;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            padding: 25px;
            margin-top: 20px;
        }

        .table-header {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .table-title {
            margin: 0;
            color: #333;
            font-size: 24px;
            font-weight: 600;
        }

        .table-responsive {
            background: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        .table-responsive .dataTables_wrapper {
            overflow-x: auto;
            min-width: 100%;
        }

        .table {
            margin-bottom: 0;
        }

        body {
            overflow-x: visible !important;
        }
        .table td {
            white-space: nowrap;
            vertical-align: middle;
        }

        .table thead th {
            background-color: #4e73df;
            color: white;
            border: none;
            padding: 12px;
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(0, 0, 0, .02);
        }

        .table-bordered td,
        .table-bordered th {
            border: 1px solid #e3e6f0;
        }

        .btn-info {
            background-color: #36b9cc;
            border-color: #36b9cc;
        }

        .btn-danger {
            background-color: #e74a3b;
            border-color: #e74a3b;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.active {
            background: #4e73df;
            border-color: #4e73df;
            color: white !important;
        }

        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 15px;
        }

        .btn {
            margin: 2px;
        }

        /* Hover effects */
        .table tbody tr:hover {
            background-color: rgba(78, 115, 223, 0.05) !important;
        }

        .btn-info:hover {
            background-color: #2fa1b3;
            border-color: #2fa1b3;
        }

        .btn-danger:hover {
            background-color: #d52a1a;
            border-color: #d52a1a;
        }
    </style>
</head>

<body>
    <header class="top-area">
        <div class="header-area">
            <nav class="navbar navbar-default bootsnav navbar-fixed dark no-background">
                <div class="container">
                    <div class="navbar-header">
                        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-menu">
                            <i class="fa fa-bars"></i>
                        </button>
                        <a class="navbar-brand" href="index.php">Admin Dashboard</a>
                    </div>
                    <div class="collapse navbar-collapse menu-ui-design" id="navbar-menu">
                        <ul class="nav navbar-nav navbar-right" data-in="fadeInDown" data-out="fadeOutUp">
                            <li><a href="index.php">Dashboard</a></li>
                            <li class="active"><a href="#">Kendaraan Parkir</a></li>
                            <li><a href="users.php">Kelola Users</a></li>
                            <li><a href="laporan.php">Laporan</a></li>
                            <li><a href="../config/do_logout.php">Log Out</a></li>
                        </ul>
                    </div>
                </div>
            </nav>
        </div>
        <div class="clearfix"></div>
    </header>

    <section id="welcome-hero" class="welcome-hero">
        <div class="container">
            <div class="content-wrapper">
                <div class="table-header">
                    <h2 class="table-title">Daftar Kendaraan Parkir</h2>
                </div>
                <div class="table-responsive">
                    <table id="parkedVehicles" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>ID Parkir</th>
                                <th>Username</th>
                                <th>Nomor Polisi</th>
                                <th>Tipe Kendaraan</th>
                                <th>Merek & Model</th>
                                <th>Warna</th>
                                <th>Kontak</th>
                                <th>Mulai Parkir</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            date_default_timezone_set('Asia/Makassar');
                            $waktuSekarang = date('Y-m-d H:i:s');

                            while ($row = mysqli_fetch_assoc($result)) {
                                $datetimeMulai = new DateTime($row['mulai_parkir']);
                                $datetimeSekarang = new DateTime($waktuSekarang);
                                $interval = $datetimeMulai->diff($datetimeSekarang);
                                $totalJam = $interval->h + ($interval->days * 24);
                                $totalMenit = $interval->i;

                                // Hitung biaya parkir
                                $biayaParkir = 0;
                                if ($row['tipe_kendaraan'] == 'Mobil') {
                                    $biayaParkir = 3000 + (($totalJam > 1) ? ($totalJam - 1) * 2000 : 0);
                                } elseif ($row['tipe_kendaraan'] == 'Motor') {
                                    $biayaParkir = 2000 + (($totalJam > 1) ? ($totalJam - 1) * 1000 : 0);
                                }
                            ?>
                                <tr>
                                    <td><?php echo $row['id_parkir']; ?></td>
                                    <td><?php echo $row['username']; ?></td>
                                    <td><?php echo $row['nopol']; ?></td>
                                    <td><?php echo $row['tipe_kendaraan']; ?></td>
                                    <td><?php echo $row['merek'] . ' ' . $row['model']; ?></td>
                                    <td><?php echo $row['warna']; ?></td>
                                    <td><?php echo $row['kontak']; ?></td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($row['mulai_parkir'])); ?></td>
                                    <td>
                                         <!-- Tombol Edit -->
    <a href="process/edit_parkir.php?id=<?php echo $row['id_parkir']; ?>" 
       class="btn btn-warning btn-sm">
        <i class="fa fa-edit"></i>
    </a>
                                        <button class="btn btn-danger btn-sm" onclick="confirmDelete(<?php echo $row['id_parkir']; ?>)">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php } ?>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <script src="assets/js/jquery.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/modernizr/2.8.3/modernizr.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/bootsnav.js"></script>
    <script src="assets/js/jquery.sticky.js"></script>
    <script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#parkedVehicles').DataTable({
                "pageLength": 10,
                "language": {
                    "lengthMenu": "Tampilkan _MENU_ data per halaman",
                    "zeroRecords": "Data tidak ditemukan",
                    "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                    "infoEmpty": "Tidak ada data yang tersedia",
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

        function viewDetails(id) {
            // Add your view details logic here
            alert('View details for ID: ' + id);
        }

        function confirmDelete(id) {
            if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                $.ajax({
                    url: 'process/delete_parkir.php',
                    type: 'POST',
                    data: {
                        id_parkir: id
                    },
                    success: function(response) {
                        let res = JSON.parse(response);
                        if (res.status === "success") {
                            alert(res.message);
                            location.reload(); // Reload halaman untuk memperbarui tabel
                        } else {
                            alert(res.message);
                        }
                    },
                    error: function() {
                        alert('Terjadi kesalahan. Silakan coba lagi.');
                    }
                });
            }
        }
    </script>
</body>

</html>