<?php
session_start();

if (!isset($_SESSION['login']) || !isset($_SESSION['user']) || !isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'user') {
    header("location:../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

include('../config/config.php');

$query = mysqli_query($koneksi, "SELECT * FROM kendaraan WHERE user_id = '$user_id'");
$data = mysqli_fetch_assoc($query);
$isEdit = false;

if ($data) {
	$isEdit = true; // Data ditemukan
}

$queryCheckParkir = mysqli_query($koneksi, "SELECT * FROM parkir WHERE user_id = '$user_id' AND status = 'parkir'");
$dataParkir = mysqli_fetch_assoc($queryCheckParkir);
$isParkir = false;

if ($dataParkir) {
	$isParkir = true;
}

?>
<!doctype html>
<html class="no-js" lang="en">

<head>
	<!-- meta data -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">


	<!--font-family-->
	<link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&amp;subset=devanagari,latin-ext" rel="stylesheet">

	<!-- title of site -->
	<title>Parkir Barcode</title>

	<!-- For favicon png -->
	<link rel="shortcut icon" type="image/icon" href="assets/logo/favicon.png" />

	<!--font-awesome.min.css-->
	<link rel="stylesheet" href="assets/css/font-awesome.min.css">

	<!--flat icon css-->
	<link rel="stylesheet" href="assets/css/flaticon.css">

	<!--animate.css-->
	<link rel="stylesheet" href="assets/css/animate.css">


	<!--owl.carousel.css-->
	<link rel="stylesheet" href="assets/css/owl.carousel.min.css">
	<link rel="stylesheet" href="assets/css/owl.theme.default.min.css">

	<!--bootstrap.min.css-->
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">

	<!-- bootsnav -->
	<link rel="stylesheet" href="assets/css/bootsnav.css">

	<!--style.css-->
	<link rel="stylesheet" href="assets/css/style.css">
	<link rel="stylesheet" href="assets/css/taik.css">
	<link rel="stylesheet" href="assets/css/navbar.css">
	<!--responsive.css-->
	<link rel="stylesheet" href="assets/css/responsive.css">


	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>

<body>

	<!-- top-area Start -->
	<?php include 'navbar.php'; ?>



	<!-- /.top-area-->
	<!-- top-area End -->

	<!--welcome-hero start -->
	<section id="welcome-hero" class="welcome-hero">
		<div class="container">
			<div class="row">
				<div class="col-md-12 text-center">
					<div class="header-text">
						<h2>Selamat Datang</h2>
						<p><?php echo $isParkir ? 'Anda Sedang Parkir'  : 'Mau Parkir?' ?></p>
						<a href='#' onclick="<?php echo $isParkir ? 'handleDetailParkir()' : 'handleParkingClick()'; ?>"><?php echo $isParkir ? 'Lihat Detail & Bayar' : 'Klik Disini'; ?></a>
					</div><!--/.header-text-->
				</div><!--/.col-->
			</div><!-- /.row-->
		</div><!-- /.container-->

	</section><!--/.welcome-hero-->
	<!--welcome-hero end -->

	<script>
		function handleParkingClick() {
			<?php if (!$isEdit): ?>
				// Jika data kendaraan tidak ditemukan
				alert('Anda belum mengisi data kendaraan. Silakan isi data kendaraan terlebih dahulu.');
				window.location.href = 'inputkendaraan.php';
			<?php else: ?>
				window.location.href = 'scanbarcode.php';
			<?php endif; ?>
		}

		function handleDetailParkir() {
			<?php if ($isParkir): ?>
				window.location.href = 'detailParkir.php';
			<?php else: ?>
				alert('Mohon Maaf Terdapat Kesalahan, Anda Belum Terdaftar Parkir!.');
			<?php endif; ?>
		}
	</script>
	<script>

	</script>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


	<script src="assets/js/jquery.js"></script>

	<!--modernizr.min.js-->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/modernizr/2.8.3/modernizr.min.js"></script>

	<!--bootstrap.min.js-->
	<script src="assets/js/bootstrap.min.js"></script>

	<!-- bootsnav js -->
	<script src="assets/js/bootsnav.js"></script>

	<!-- jquery.sticky.js -->
	<script src="assets/js/jquery.sticky.js"></script>

	<!-- for progress bar start-->

	<!-- progressbar js -->
	<script src="assets/js/progressbar.js"></script>

	<!-- appear js -->
	<script src="assets/js/jquery.appear.js"></script>

	<!-- for progress bar end -->

	<!--owl.carousel.js-->
	<script src="assets/js/owl.carousel.min.js"></script>


	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>


	<!--Custom JS-->
	<script src="assets/js/custom.js"></script>

</body>

</html>