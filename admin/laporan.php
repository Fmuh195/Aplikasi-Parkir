<?php
session_start();

if (!isset($_SESSION['login']) || !isset($_SESSION['user']) || !isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'admin') {
    header("location:../index.php");
    exit;
}

include('../config/config.php');

$filter_nama = isset($_GET['nama']) ? mysqli_real_escape_string($koneksi, $_GET['nama']) : '';
$filter_nopol = isset($_GET['nopol']) ? mysqli_real_escape_string($koneksi, $_GET['nopol']) : '';
$filter_tgl_mulai = isset($_GET['tgl_mulai']) ? mysqli_real_escape_string($koneksi, $_GET['tgl_mulai']) : '';
$filter_tgl_selesai = isset($_GET['tgl_selesai']) ? mysqli_real_escape_string($koneksi, $_GET['tgl_selesai']) : '';
$filter_kasir = isset($_GET['kasir']) ? mysqli_real_escape_string($koneksi, $_GET['kasir']) : '';

// Ambil daftar kasir untuk dropdown filter
$daftar_kasir = mysqli_query($koneksi, "SELECT user_id, username FROM user WHERE role = 'kasir' ORDER BY username ASC");

$where = "WHERE p.status = 'selesai'";
$params = [];

if (!empty($filter_nama)) {
    $where .= " AND u.username LIKE '%$filter_nama%'";
}
if (!empty($filter_nopol)) {
    $where .= " AND p.nopol LIKE '%$filter_nopol%'";
}
if (!empty($filter_tgl_mulai)) {
    $where .= " AND p.mulai_parkir >= '$filter_tgl_mulai 00:00:00'";
}
if (!empty($filter_tgl_selesai)) {
    $where .= " AND p.selesai_parkir <= '$filter_tgl_selesai 23:59:59'";
}
if (!empty($filter_kasir)) {
    $where .= " AND p.kasir_nama LIKE '%$filter_kasir%'";
}

$query = "SELECT 
    p.id_parkir,
    p.nopol,
    p.mulai_parkir,
    p.selesai_parkir,
    p.status,
    p.total_biaya,
    p.status_bayar,
    p.kasir_nama,
    u.username,
    k.tipe_kendaraan,
    k.merek,
    k.model,
    k.warna
FROM parkir p
JOIN user u ON p.user_id = u.user_id
JOIN kendaraan k ON p.kendaraan_id = k.kendaraan_id
$where
ORDER BY p.mulai_parkir DESC";

$result = mysqli_query($koneksi, $query);

// Hitung ringkasan
$total_kendaraan = 0;
$total_transaksi = 0;
$total_pemasukan = 0;
$data_rows = [];
while ($row = mysqli_fetch_assoc($result)) {
    $total_transaksi++;
    $total_pemasukan += $row['total_biaya'];
    $data_rows[] = $row;
}
$total_kendaraan = $total_transaksi;
?>
<!doctype html>
<html class="no-js" lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&amp;subset=devanagari,latin-ext" rel="stylesheet">
    <title>Laporan Parkir - Admin</title>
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
        .summary-card {
            border-radius: 10px;
            padding: 20px;
            color: #fff;
            margin-bottom: 20px;
            text-align: center;
        }
        .summary-card h3 { font-size: 28px; font-weight: 700; margin: 0; }
        .summary-card p { margin: 5px 0 0; opacity: 0.9; font-size: 14px; }
        .card-blue { background: linear-gradient(135deg, #4e73df, #224abe); }
        .card-green { background: linear-gradient(135deg, #1cc88a, #13855c); }
        .card-orange { background: linear-gradient(135deg, #f6c23e, #dda20a); }
        .filter-box {
            background: #f8f9fc;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid #e3e6f0;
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
            min-width: 900px;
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
        .export-btn {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            margin-right: 5px;
        }
        .btn-print { background: #4e73df; color: #fff; }
        .btn-pdf { background: #e74a3b; color: #fff; }
        .btn-excel { background: #1cc88a; color: #fff; }
        .btn-print:hover { background: #2e59d9; color: #fff; }
        .btn-pdf:hover { background: #d52a1a; color: #fff; }
        .btn-excel:hover { background: #17a673; color: #fff; }
        @media print {
            header, .filter-box, .no-print { display: none !important; }
            .welcome-hero { padding: 20px 0; }
            .content-wrapper { box-shadow: none; margin-top: 0; }
            .table thead th { background-color: #4e73df !important; color: white !important; }
            body { font-size: 12px; }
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
                            <li><a href="users.php">Kelola Users</a></li>
                            <li class="active"><a href="#">Laporan</a></li>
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
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h2 style="margin: 0; color: #333; font-weight: 600;">Laporan Parkir</h2>
                    <div class="no-print">
                        <button class="export-btn btn-print" onclick="window.print()"><i class="fa fa-print"></i> Cetak</button>
                        <button class="export-btn btn-pdf" onclick="exportPDF()"><i class="fa fa-file-pdf-o"></i> Export PDF</button>
                        <button class="export-btn btn-excel" onclick="exportExcel()"><i class="fa fa-file-excel-o"></i> Export Excel</button>
                    </div>
                </div>

                <!-- Ringkasan -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="summary-card card-blue">
                            <h3><?php echo $total_kendaraan; ?></h3>
                            <p>Total Kendaraan Parkir</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="summary-card card-green">
                            <h3><?php echo $total_transaksi; ?></h3>
                            <p>Total Transaksi</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="summary-card card-orange">
                            <h3>Rp <?php echo number_format($total_pemasukan, 0, ',', '.'); ?></h3>
                            <p>Total Pemasukan</p>
                        </div>
                    </div>
                </div>

                <!-- Filter -->
                <div class="filter-box no-print">
                    <form method="GET" class="row align-items-end">
                        <div class="col-md-3">
                            <label style="font-size: 13px; color: #555;">Nama Pengguna</label>
                            <input type="text" name="nama" class="form-control" placeholder="Cari nama..." value="<?php echo htmlspecialchars($filter_nama); ?>">
                        </div>
                        <div class="col-md-3">
                            <label style="font-size: 13px; color: #555;">Nomor Kendaraan</label>
                            <input type="text" name="nopol" class="form-control" placeholder="Cari nopol..." value="<?php echo htmlspecialchars($filter_nopol); ?>">
                        </div>
                        <div class="col-md-2">
                            <label style="font-size: 13px; color: #555;">Dari Tanggal</label>
                            <input type="date" name="tgl_mulai" class="form-control" value="<?php echo $filter_tgl_mulai; ?>">
                        </div>
                        <div class="col-md-2">
                            <label style="font-size: 13px; color: #555;">Sampai Tanggal</label>
                            <input type="date" name="tgl_selesai" class="form-control" value="<?php echo $filter_tgl_selesai; ?>">
                        </div>
                        <div class="col-md-2">
                            <label style="font-size: 13px; color: #555;">Kasir</label>
                            <select name="kasir" class="form-control">
                                <option value="">Semua</option>
                                <?php if ($daftar_kasir): ?>
                                    <?php while ($k = mysqli_fetch_assoc($daftar_kasir)): ?>
                                        <option value="<?php echo htmlspecialchars($k['username']); ?>" <?php echo $filter_kasir === $k['username'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($k['username']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-md-2" style="margin-top: 24px;">
                            <button type="submit" class="btn btn-primary" style="width: 100%;"><i class="fa fa-search"></i> Filter</button>
                        </div>
                    </form>
                </div>

                <!-- Tabel Laporan -->
                <div class="table-responsive">
                    <table id="laporanTable" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Pemilik</th>
                                <th>No. Kendaraan</th>
                                <th>Jenis</th>
                                <th>Waktu Masuk</th>
                                <th>Waktu Keluar</th>
                                <th>Durasi</th>
                                <th>Biaya</th>
                                <th>Status Bayar</th>
                                <th>Diproses Oleh</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($data_rows)): ?>
                                <tr>
                                    <td colspan="10" style="text-align: center; color: #888;">Tidak ada data laporan.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($data_rows as $row):
                                    $selesai = $row['selesai_parkir'];
                                    $durasi = '';
                                    if (!empty($selesai)) {
                                        $mulai = new DateTime($row['mulai_parkir']);
                                        $selesai_dt = new DateTime($selesai);
                                        $diff = $mulai->diff($selesai_dt);
                                        if ($diff->days > 0) $durasi .= $diff->days . 'h ';
                                        if ($diff->h > 0) $durasi .= $diff->h . 'j ';
                                        $durasi .= $diff->i . 'm';
                                    } else {
                                        $durasi = '-';
                                    }
                                ?>
                                    <tr>
                                        <td><?php echo $row['id_parkir']; ?></td>
                                        <td><?php echo htmlspecialchars($row['username']); ?></td>
                                        <td><?php echo htmlspecialchars($row['nopol']); ?></td>
                                        <td><?php echo htmlspecialchars($row['tipe_kendaraan']); ?></td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($row['mulai_parkir'])); ?></td>
                                        <td><?php echo !empty($selesai) ? date('d/m/Y H:i', strtotime($selesai)) : '-'; ?></td>
                                        <td><?php echo $durasi; ?></td>
                                        <td>Rp <?php echo number_format($row['total_biaya'], 0, ',', '.'); ?></td>
                                        <td>
                                            <span class="badge-status <?php echo ($row['status_bayar'] ?? 'belum_bayar') == 'sudah_bayar' ? 'badge-sudah-bayar' : 'badge-belum-bayar'; ?>">
                                                <?php echo ($row['status_bayar'] ?? 'belum_bayar') == 'sudah_bayar' ? 'Sudah Bayar' : 'Belum Bayar'; ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($row['kasir_nama'] ?? '-'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#laporanTable').DataTable({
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

        function exportPDF() {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF({ orientation: 'landscape' });

            doc.setFontSize(16);
            doc.text('Laporan Parkir', 14, 20);
            doc.setFontSize(10);
            doc.text('Tanggal: ' + new Date().toLocaleDateString('id-ID'), 14, 28);

            const rows = [];
            $('#laporanTable tbody tr').each(function() {
                const row = [];
                $(this).find('td').each(function() {
                    row.push($(this).text().trim());
                });
                if (row.length > 0) rows.push(row);
            });

            doc.autoTable({
                head: [['ID', 'Pemilik', 'No. Kendaraan', 'Jenis', 'Waktu Masuk', 'Waktu Keluar', 'Durasi', 'Biaya', 'Status Bayar', 'Diproses Oleh']],
                body: rows,
                startY: 35,
                theme: 'grid',
                styles: { fontSize: 8 },
                headStyles: { fillColor: [78, 115, 223] }
            });

            doc.save('laporan_parkir.pdf');
        }

        function exportExcel() {
            var table = document.getElementById('laporanTable');
            var html = table.outerHTML;
            var blob = new Blob(['\uFEFF' + html], { type: 'application/vnd.ms-excel' });
            var url = URL.createObjectURL(blob);
            var a = document.createElement('a');
            a.href = url;
            a.download = 'laporan_parkir.xls';
            a.click();
            URL.revokeObjectURL(url);
        }
    </script>
</body>
</html>
