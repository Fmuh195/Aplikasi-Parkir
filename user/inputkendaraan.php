<?php
session_start();

if (!isset($_SESSION['login']) || !isset($_SESSION['user']) || !isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'user') {
    header("location:../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];


include('../config/config.php');

// Cek apakah ada data kendaraan untuk user_id 
$query = mysqli_query($koneksi, "SELECT * FROM kendaraan WHERE user_id = '$user_id'");
$data = mysqli_fetch_assoc($query);
$isEdit = false;

if ($data) {
	$isEdit = true; // Data ditemukan, jadi kita dalam mode edit
	$nopol = $data['nopol'];
	$tipe = $data['tipe_kendaraan'];
	$merek = $data['merek'];
	$model = $data['model'];
	$warna = $data['warna'];
	$kontak = $data['kontak'];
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

	<link rel="stylesheet" href="assets/css/card.css">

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

	<!--responsive.css-->
	<link rel="stylesheet" href="assets/css/responsive.css">
	<link rel="stylesheet" href="assets/css/navbar.css">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
	<link rel="stylesheet" href="assets/css/fom.css">

</head>

<body>


	<?php include 'navbar.php'; ?>
	<!-- /.top-area-->
	<!-- top-area End -->

	<!--welcome-hero start -->
	<section id="welcome-hero" class="welcome-hero">
		<div class="container d-flex align-items-center justify-content-center vh-100">
			<div class="row">
				<div class="col-md-12">
					<div class="card">
						<h2>Input Data Kendaraan</h2>
						<form action="process/<?php echo $isEdit ? 'proseseditkendaraan.php' : 'prosesinputkendaraan.php'; ?>" method="POST">
							<input type="hidden" id="user_id" name="user_id" value="<?php echo $user_id; ?>">

							<div class="input-group">
								<label for="nomor_polisi">Nomor Polisi</label>
								<input type="text" id="nomor_polisi" name="nopol" value="<?php echo $isEdit ? $nopol : ''; ?>" required>
							</div>

							<div class="input-group">
								<label for="tipe_kendaraan">Tipe Kendaraan</label>
								<select id="tipe_kendaraan" name="tipekendaraan" required>
									<option value="" <?php echo !$isEdit ? 'selected' : ''; ?>>Pilih Tipe Kendaraan</option>
									<option value="Motor" <?php echo ($isEdit && $tipe === 'Motor') ? 'selected' : ''; ?>>Motor</option>
									<option value="Mobil" <?php echo ($isEdit && $tipe === 'Mobil') ? 'selected' : ''; ?>>Mobil</option>
								</select>
							</div>

							<div class="input-group">
								<label for="merek">Merek</label>
								<input type="text" id="merek" name="merek" value="<?php echo $isEdit ? $merek : ''; ?>" required>
							</div>

							<div class="input-group">
								<label for="model">Model</label>
								<input type="text" id="model" name="model" value="<?php echo $isEdit ? $model : ''; ?>" required>
							</div>

							<div class="input-group">
								<label for="warna">Warna</label>
								<input type="text" id="warna" name="warna" value="<?php echo $isEdit ? $warna : ''; ?>" required>
							</div>

							<div class="input-group">
								<label for="nomor_telepon">Nomor Telepon</label>
								<input type="tel" id="nomor_telepon" name="kontak" value="<?php echo $isEdit ? $kontak : ''; ?>" required>
							</div>

							<button type="submit" class="submit-btn"><?php echo $isEdit ? 'Edit Data' : 'Submit'; ?></button>
						</form>
					</div>
				</div>
			</div>
		</div>
		<!-- /.container-->

	</section><!--/.welcome-hero-->
	<!--welcome-hero end -->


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