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

$q = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM parkir WHERE kasir_id = '$kasir_id' AND status = 'parkir'");
$totalAktif = 0;
if ($q) {
    $row = mysqli_fetch_assoc($q);
    $totalAktif = (int)($row['total'] ?? 0);
}

$q2 = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM parkir WHERE kasir_id = '$kasir_id' AND status = 'selesai'");
$totalSelesai = 0;
if ($q2) {
    $row = mysqli_fetch_assoc($q2);
    $totalSelesai = (int)($row['total'] ?? 0);
}
?>
<!doctype html>
<html class="no-js" lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&amp;subset=devanagari,latin-ext" rel="stylesheet">
    <title>Dashboard Kasir - Parkir Barcode</title>
    <link rel="shortcut icon" type="image/icon" href="../admin/assets/logo/favicon.png" />
    <link rel="stylesheet" href="../admin/assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="../admin/assets/css/flaticon.css">
    <link rel="stylesheet" href="../admin/assets/css/animate.css">
    <link rel="stylesheet" href="../admin/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../admin/assets/css/bootsnav.css">
    <link rel="stylesheet" href="../admin/assets/css/style.css">
    <link rel="stylesheet" href="../admin/assets/css/responsive.css">
    <style>
        body {
            overflow-x: visible !important;
        }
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
        .panel {
            margin-bottom: 20px;
            border-radius: 8px;
            overflow: hidden;
        }
        .panel-heading {
            padding: 15px;
            font-size: 16px;
            font-weight: 600;
        }
        .panel-body {
            padding: 25px;
        }
        .panel-body h1 {
            font-size: 42px;
            font-weight: 700;
            margin: 0;
        }
        .panel-primary .panel-heading { background: #4e73df; color: white; }
        .panel-success .panel-heading { background: #1cc88a; color: white; }
        .btn-action {
            min-width: 220px;
            margin: 6px;
            padding: 12px 24px;
            font-weight: 600;
            border-radius: 6px;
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
                <div class="row">
                    <div class="col-md-12 text-center">
                        <h2 style="color: #333; font-weight: 600; margin-bottom: 5px;">Dashboard Kasir</h2>
                        <p style="color: #888; margin-bottom: 25px;">Kasir: <strong><?php echo htmlspecialchars($kasir_nama); ?></strong></p>

                        <div class="row" style="justify-content: center;">
                            <div class="col-md-4">
                                <div class="panel panel-primary">
                                    <div class="panel-heading">Transaksi Aktif</div>
                                    <div class="panel-body">
                                        <h1 style="color: #4e73df;"><?php echo $totalAktif; ?></h1>
                                        <p style="color: #888;">Sedang parkir</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="panel panel-success">
                                    <div class="panel-heading">Total Selesai</div>
                                    <div class="panel-body">
                                        <h1 style="color: #1cc88a;"><?php echo $totalSelesai; ?></h1>
                                        <p style="color: #888;">Transaksi diproses</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 no-print" style="margin-top: 20px;">
                            <a class="btn btn-primary btn-action" href="transaksi.php"><i class="fa fa-shopping-cart"></i> Kelola Transaksi</a>
                            <a class="btn btn-success btn-action" href="riwayat.php"><i class="fa fa-history"></i> Riwayat Transaksi</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="../admin/assets/js/jquery.js"></script>
    <script src="../admin/assets/js/bootstrap.min.js"></script>
    <script src="../admin/assets/js/bootsnav.js"></script>
    <script src="../admin/assets/js/jquery.sticky.js"></script>
    <script src="../admin/assets/js/custom.js"></script>
</body>
</html>
