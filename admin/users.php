<?php
session_start();

if (!isset($_SESSION['login']) || !isset($_SESSION['user']) || !isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'admin') {
    header("location:../index.php");
    exit;
}

include('../config/config.php');

// Query untuk mendapatkan data user selain admin
$query = "SELECT user_id, username, password, role FROM user WHERE role != 'admin' ORDER BY username ASC";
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

    <title>Kelola Users - Admin</title>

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
        .table-title {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #333;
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
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(0, 0, 0, .02);
        }
        .table-bordered td,
        .table-bordered th {
            border: 1px solid #e3e6f0;
        }
        .table td {
            white-space: nowrap;
            vertical-align: middle;
        }
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            padding: 0;
        }
        .table-responsive .dataTables_wrapper {
            overflow-x: auto;
            min-width: 100%;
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
        .role-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }
        .role-user { background: #cce5ff; color: #004085; }
        .role-kasir { background: #d4edda; color: #155724; }
        .role-admin { background: #f8d7da; color: #721c24; }
        @media print {
            header, .filter-box, .no-print { display: none !important; }
            .welcome-hero { padding: 20px 0; }
            .content-wrapper { box-shadow: none; margin-top: 0; }
            .table thead th { background-color: #4e73df !important; color: white !important; }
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
                            <li><a href="kendaraanparkir.php">Kendaraan Parkir</a></li>
                            <li class="active"><a href="#">Kelola Users</a></li>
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
            <div class="content-wrapper"><?php if (isset($_GET['status'])): ?>
                    <div class="alert alert-<?php echo $_GET['status'] == 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                        <?php echo $_GET['status'] == 'success'
                                                    ? 'User berhasil diperbarui.'
                                                    : 'Gagal memperbarui user. Silakan coba lagi.'; ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>

                <h2 class="table-title">Kelola Users</h2>
                    <div class="table-responsive">
                        <table id="userTable" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>ID User</th>
                                    <th>Username</th>
                                    <th>Password</th>
                                    <th>Role</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = mysqli_fetch_assoc($result)) {
                                    $role_class = 'role-' . $row['role'];
                                ?>
                                    <tr>
                                        <td><?php echo $row['user_id']; ?></td>
                                        <td><?php echo htmlspecialchars($row['username']); ?></td>
                                        <td title="<?php echo htmlspecialchars($row['password']); ?>" style="cursor:help; color:#888; font-size:13px;">••••••••••••••••</td>
                                        <td><span class="role-badge <?php echo $role_class; ?>"><?php echo ucfirst($row['role']); ?></span></td>
                                        <td>
                                            <button class="btn btn-info btn-sm" onclick="editUser(<?php echo $row['user_id']; ?>)">
                                                <i class="fa fa-edit"></i> Edit
                                            </button>
                                            <button class="btn btn-danger btn-sm" onclick="confirmDelete(<?php echo $row['user_id']; ?>)"><i class="fa fa-trash"></i> Hapus</button>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
            </div>
        </div>
    </section>

    <!-- Modal untuk Edit User -->
    <div id="editUserModal" class="modal fade" tabindex="-1" role="dialog">
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form id="editUserForm" action="process/edit_user.php" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit User</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="user_id" id="editUserId">

                        <div class="form-group">
                            <label for="editUsername">Username</label>
                            <input type="text" class="form-control" id="editUsername" name="username" required>
                        </div>

                        <div class="form-group">
                            <label for="password">Password (Biarkan kosong jika tidak ingin diubah)</label>
                            <input type="password" class="form-control" id="password" name="password">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- Modal Konfirmasi Hapus -->
    <div id="confirmDeleteModal" class="modal fade" tabindex="-1" role="dialog">
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus user ini?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteButton">Hapus</button>
                </div>
            </div>
        </div>
    </div>





    <script src="assets/js/jquery.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/modernizr/2.8.3/modernizr.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#userTable').DataTable({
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

        function editUser(id) {
            // Lakukan AJAX untuk mengambil data user berdasarkan ID
            $.ajax({
                url: 'process/get_user.php', // Endpoint PHP untuk mendapatkan data user
                type: 'POST',
                data: {
                    user_id: id
                },
                dataType: 'json',
                success: function(data) {
                    // Isi modal dengan data user
                    $('#editUserId').val(data.user_id);
                    $('#editUsername').val(data.username);
                    $('#editPassword').val(data.password);

                    // Tampilkan modal
                    $('#editUserModal').modal('show');
                },
                error: function() {
                    alert('Terjadi kesalahan saat mengambil data user.');
                }
            });
        }


        let deleteUserId = null; // Variabel untuk menyimpan ID user yang akan dihapus

        function confirmDelete(id) {
            deleteUserId = id; // Simpan ID user ke variabel
            $('#confirmDeleteModal').modal('show'); // Tampilkan modal konfirmasi
        }

        // Ketika tombol "Hapus" di modal diklik
        $('#confirmDeleteButton').on('click', function() {
            if (deleteUserId !== null) {
                $.ajax({
                    url: 'process/delete_user.php', // Endpoint PHP untuk menghapus user
                    type: 'POST',
                    data: {
                        user_id: deleteUserId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === "success") {
                            alert(response.message);
                            location.reload(); // Reload halaman untuk memperbarui data tabel
                        } else {
                            alert(response.message);
                        }
                    },
                    error: function() {
                        alert('Terjadi kesalahan saat menghapus user.');
                    }
                });
                $('#confirmDeleteModal').modal('hide'); // Sembunyikan modal
            }
        });
    </script>
</body>

</html>