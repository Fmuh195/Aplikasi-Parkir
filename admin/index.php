<?php
session_start();

if (!isset($_SESSION['login']) || !isset($_SESSION['user']) || !isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'admin') {
	header("location:../index.php");
	exit;
}

include('../config/config.php');

// Get total vehicles currently parked
$queryTotalParked = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM parkir");
$totalParked = mysqli_fetch_assoc($queryTotalParked)['total'];

// Get total registered users
$queryTotalUsers = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM user WHERE role = 'user'");
$totalUsers = mysqli_fetch_assoc($queryTotalUsers)['total'];

// Get total kasir
$queryTotalKasir = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM user WHERE role = 'kasir'");
$totalKasir = mysqli_fetch_assoc($queryTotalKasir)['total'];

// Get total registered vehicles
$queryTotalVehicles = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM kendaraan");
$totalVehicles = mysqli_fetch_assoc($queryTotalVehicles)['total'];
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&amp;subset=devanagari,latin-ext" rel="stylesheet">

	<title>Admin Dashboard - Parkir Barcode</title>

	<link rel="shortcut icon" type="image/icon" href="assets/logo/favicon.png" />
	<link rel="stylesheet" href="assets/css/font-awesome.min.css">
	<link rel="stylesheet" href="assets/css/flaticon.css">
	<link rel="stylesheet" href="assets/css/animate.css">
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="assets/css/bootsnav.css">
	<link rel="stylesheet" href="assets/css/style.css">
	<link rel="stylesheet" href="assets/css/responsive.css">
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
							<li class="active"><a href="#">Dashboard</a></li>
							<li><a href="kendaraanparkir.php">Kendaraan Parkir</a></li>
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
			<div class="row">
				<div class="col-md-12 text-center">
					<div class="header-text">
						<h2>Admin Dashboard</h2>
						<div class="row mt-5">
							<div class="col-md-4">
								<div class="panel panel-primary">
									<div class="panel-heading">
										<h3 class="panel-title">Kendaraan Parkir</h3>
									</div>
									<div class="panel-body">
										<h1><?php echo $totalParked; ?></h1>
									</div>
								</div>
							</div>
							<div class="col-md-4">
								<div class="panel panel-success">
									<div class="panel-heading">
										<h3 class="panel-title">Total Users</h3>
									</div>
									<div class="panel-body">
										<h1><?php echo $totalUsers; ?></h1>
									</div>
								</div>
							</div>
							<div class="col-md-3">
								<div class="panel panel-info">
									<div class="panel-heading">
										<h3 class="panel-title">Total Kendaraan</h3>
									</div>
									<div class="panel-body">
										<h1><?php echo $totalVehicles; ?></h1>
									</div>
								</div>
							</div>
							<div class="col-md-3">
								<div class="panel panel-warning">
									<div class="panel-heading">
										<h3 class="panel-title">Total Kasir</h3>
									</div>
									<div class="panel-body">
										<h1><?php echo $totalKasir; ?></h1>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<script src="assets/js/jquery.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/modernizr/2.8.3/modernizr.min.js"></script>
	<script src="assets/js/bootstrap.min.js"></script>
	<script src="assets/js/bootsnav.js"></script>
	<script src="assets/js/jquery.sticky.js"></script>
	<script src="assets/js/progressbar.js"></script>
	<script src="assets/js/jquery.appear.js"></script>
	<script src="assets/js/owl.carousel.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>
	<script src="assets/js/custom.js"></script>
</body>

</html>