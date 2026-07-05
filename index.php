<?php
session_start();

// Periksa apakah user sudah login
if (isset($_SESSION['login']) && isset($_SESSION['user']) && isset($_SESSION['user']['role'])) {
	// Cek role user yang login
	if ($_SESSION['user']['role'] === 'admin') {
		header("location: admin/index.php");
	} elseif ($_SESSION['user']['role'] === 'user') {
		header("location: user/index.php");
	} elseif ($_SESSION['user']['role'] === 'kasir') {
		header("location: kasir/index.php");
	}
	exit;
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
	<title>Parkir Barcode</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="assets/css/login.css">
</head>

<style>
	body {
		background: url('assets/images/parkir1.jpg');
		background-position: top center;
		background-size: cover;
		height: 100vh;
		display: flex;
		justify-content: center;
		align-items: center;
	}
</style>

<body>
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-md-4">
				<div class="login-container text-center">
					<h2 class="mb-4">Welcome</h2>
					<form method="post" action="config/do_login.php">
						<div class="mb-3">
							<input type="text" name="username" class="form-control" placeholder="Username" required>
						</div>
						<div class="mb-3">
							<input type="password" name="password" class="form-control" placeholder="Password" required>
						</div>
						<button type="submit" class="btn btn-custom w-100">Login</button>
					</form>
					<p class="mt-3">Belum Punya Akun? <a href="register.php">Buat Akun</a></p>
				</div>
			</div>
		</div>
	</div>
</body>

</html>