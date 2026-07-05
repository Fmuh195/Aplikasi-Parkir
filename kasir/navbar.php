<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<header class="top-area">
    <div class="header-area">
        <nav class="navbar navbar-default bootsnav navbar-fixed dark no-background">
            <div class="container">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-menu">
                        <i class="fa fa-bars"></i>
                    </button>
                    <a class="navbar-brand" href="index.php">Kasir Parkir</a>
                </div>
                <div class="collapse navbar-collapse menu-ui-design" id="navbar-menu">
                    <ul class="nav navbar-nav navbar-right" data-in="fadeInDown" data-out="fadeOutUp">
                        <li <?php echo $current_page === 'index.php' ? 'class="active"' : ''; ?>><a href="index.php">Dashboard</a></li>
                        <li <?php echo $current_page === 'transaksi.php' ? 'class="active"' : ''; ?>><a href="transaksi.php">Transaksi Parkir</a></li>
                        <li <?php echo $current_page === 'riwayat.php' ? 'class="active"' : ''; ?>><a href="riwayat.php">Riwayat Transaksi</a></li>
                        <li><a href="../config/do_logout.php">Log Out</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </div>
    <div class="clearfix"></div>
</header>
