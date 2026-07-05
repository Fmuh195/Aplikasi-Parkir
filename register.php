<?php
session_start();

// Periksa apakah user sudah login
if (isset($_SESSION['login']) && isset($_SESSION['user']) && isset($_SESSION['user']['role'])) {
	// Cek role user yang login
	if ($_SESSION['user']['role'] === 'admin') {
		header("location: admin/index.php");
	} elseif ($_SESSION['user']['role'] === 'user') {
		header("location: user/index.php");
	}
	exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
	<title>Login V2</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="assets/css/register.css">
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

	<body>
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-md-4">
					<div class="register-container text-center">
						<h2 class="mb-4">Register</h2>
						<form method="post" action="config/do_register.php">
							<div class="mb-3">
								<input type="text" name="username" class="form-control" placeholder="Username" required>
							</div>
							<div class="mb-3">
								<input type="password" name="password" class="form-control" placeholder="Password" required>
							</div>
							<div class="mb-3">
								<input type="password" name="password2" class="form-control" placeholder="Confirm Password" required>
							</div>
							<button type="submit" class="btn btn-custom w-100">Sign Up</button>
						</form>
						<p class="mt-3">Sudah Punya Akun? <a href="index.php">Login</a></p>
					</div>
				</div>
			</div>
		</div>
	</body>


	<div id="dropDownSelect1"></div>

	<!--===============================================================================================-->
	<script src="vendor/jquery/jquery-3.2.1.min.js"></script>
	<!--===============================================================================================-->
	<script src="vendor/animsition/js/animsition.min.js"></script>
	<!--===============================================================================================-->
	<script src="vendor/bootstrap/js/popper.js"></script>
	<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
	<!--===============================================================================================-->
	<script src="vendor/select2/select2.min.js"></script>
	<!--===============================================================================================-->
	<script src="vendor/daterangepicker/moment.min.js"></script>
	<script src="vendor/daterangepicker/daterangepicker.js"></script>
	<!--===============================================================================================-->
	<script src="vendor/countdowntime/countdowntime.js"></script>
	<!--===============================================================================================-->
	<script src="js/main.js"></script>

</body>

</html>