<?php
session_start();

if (!isset($_SESSION['login']) || !isset($_SESSION['user']) || !isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'admin') {
    header("location:../../index.php");
    exit;
}

include('../../config/config.php');

if (!isset($_GET['id'])) {
    die("ID kendaraan tidak ditemukan");
}

$id = $_GET['id'];

$query = mysqli_query($koneksi,"
SELECT 
    p.id_parkir,
    p.kendaraan_id,
    k.nopol,
    k.tipe_kendaraan,
    k.merek,
    k.model,
    k.warna,
    k.kontak
FROM parkir p
JOIN kendaraan k
ON p.kendaraan_id = k.kendaraan_id
WHERE p.id_parkir='$id'
");

$data = mysqli_fetch_assoc($query);

if(!$data){
    die("Data tidak ditemukan");
}

/* proses update */

if(isset($_POST['update'])){

    $nopol = $_POST['nopol'];
    $tipe = $_POST['tipe_kendaraan'];
    $merek = $_POST['merek'];
    $model = $_POST['model'];
    $warna = $_POST['warna'];
    $kontak = $_POST['kontak'];

    $update = mysqli_query($koneksi,"
    UPDATE kendaraan SET
        nopol='$nopol',
        tipe_kendaraan='$tipe',
        merek='$merek',
        model='$model',
        warna='$warna',
        kontak='$kontak'
   WHERE kendaraan_id='".$data['kendaraan_id']."'
    ");

    if($update){

        echo "
        <script>
        alert('Data berhasil diupdate');
        window.location='../kendaraanparkir.php';
        </script>";

    }else{

        echo mysqli_error($koneksi);

    }
}
?>

<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&subset=devanagari,latin-ext" rel="stylesheet">

    <title>Edit Kendaraan - Admin</title>

    <link rel="shortcut icon" type="image/icon" href="../assets/logo/favicon.png"/>
    <link rel="stylesheet" href="../assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="../assets/css/flaticon.css">
    <link rel="stylesheet" href="../assets/css/animate.css">
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/bootsnav.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/responsive.css">

<style>

.welcome-hero{
    background: linear-gradient(
        rgba(248,248,255,0.9),
        rgba(248,248,255,0.9)
    ),
    url('../assets/images/bg-pattern.png');

    padding:150px 0 70px;
}

.content-wrapper{
    background:white;
    border-radius:8px;
    box-shadow:0 0 15px rgba(0,0,0,0.1);
    padding:25px;
    margin-top:20px;
}

.table-header{
    background:#f8f9fa;
    padding:15px;
    border-radius:5px;
    margin-bottom:20px;
}

.table-title{
    margin:0;
    color:#333;
    font-size:24px;
    font-weight:600;
}

.form-control{
    height:45px;
}

.btn{
    margin:2px;
}

.btn-primary{
    background:#4e73df;
    border-color:#4e73df;
}

.btn-primary:hover{
    background:#3159d1;
    border-color:#3159d1;
}

</style>

</head>

<body>

<header class="top-area">
    <div class="header-area">
        <nav class="navbar navbar-default bootsnav navbar-fixed dark no-background">

            <div class="container">

                <div class="navbar-header">

                    <button type="button"
                        class="navbar-toggle"
                        data-toggle="collapse"
                        data-target="#navbar-menu">

                        <i class="fa fa-bars"></i>

                    </button>

                    <a class="navbar-brand"
                        href="../index.php">

                        Admin Dashboard

                    </a>

                </div>

                <div class="collapse navbar-collapse menu-ui-design"
                    id="navbar-menu">

                    <ul class="nav navbar-nav navbar-right">

                        <li>
                            <a href="../index.php">Dashboard</a>
                        </li>

                        <li class="active">
                            <a href="../parkir.php">
                                Kendaraan Parkir
                            </a>
                        </li>

                        <li>
                            <a href="../users.php">
                                Kelola Users
                            </a>
                        </li>

                        <li>
                            <a href="../../config/do_logout.php">
                                Logout
                            </a>
                        </li>

                    </ul>

                </div>

            </div>

        </nav>
    </div>
</header>



<section class="welcome-hero">

<div class="container">

<div class="content-wrapper">

<div class="table-header">

<h2 class="table-title">

<i class="fa fa-edit"></i>
Edit Data Kendaraan

</h2>

</div>


<form method="POST">

<div class="row">

<div class="col-md-6">

<div class="form-group">

<label>Nomor Polisi</label>

<input type="text"
name="nopol"
class="form-control"
value="<?php echo $data['nopol']; ?>"
required>

</div>

</div>


<div class="col-md-6">

<div class="form-group">

<label>Tipe Kendaraan</label>

<select
name="tipe_kendaraan"
class="form-control">

<option value="Motor"
<?php if($data['tipe_kendaraan']=="Motor") echo "selected"; ?>>
Motor
</option>

<option value="Mobil"
<?php if($data['tipe_kendaraan']=="Mobil") echo "selected"; ?>>
Mobil
</option>

</select>

</div>

</div>

</div>


<div class="row">

<div class="col-md-6">

<div class="form-group">

<label>Merek</label>

<input type="text"
name="merek"
class="form-control"
value="<?php echo $data['merek']; ?>">

</div>

</div>


<div class="col-md-6">

<div class="form-group">

<label>Model</label>

<input type="text"
name="model"
class="form-control"
value="<?php echo $data['model']; ?>">

</div>

</div>

</div>


<div class="row">

<div class="col-md-6">

<div class="form-group">

<label>Warna</label>

<input type="text"
name="warna"
class="form-control"
value="<?php echo $data['warna']; ?>">

</div>

</div>


<div class="col-md-6">

<div class="form-group">

<label>Kontak</label>

<input type="text"
name="kontak"
class="form-control"
value="<?php echo $data['kontak']; ?>">

</div>

</div>

</div>


<hr>

<div class="text-right">

<button
type="submit"
name="update"
class="btn btn-primary">

<i class="fa fa-save"></i>
Update

</button>


<a href="../kendaraanparkir.php"
class="btn btn-danger">

<i class="fa fa-arrow-left"></i>
Kembali

</a>

</div>

</form>

</div>

</div>

</section>


<script src="../assets/js/jquery.js"></script>
<script src="../assets/js/bootstrap.min.js"></script>
<script src="../assets/js/bootsnav.js"></script>
<script src="../assets/js/jquery.sticky.js"></script>

</body>
</html>