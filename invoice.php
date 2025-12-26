<?php
ob_start();
session_start();
include "config/koneksi.php";
$username = $_SESSION['username'];

// Query untuk mengambil data peminjaman dan pengembalian buku
$query = mysqli_query($conn, "
    SELECT pb.id_pinjam, a.nama AS nama_peminjam, b.judul AS judul_buku, pb.tanggal_pinjam, pb.tanggal_kembali, pb.status
    FROM pinjam_buku pb
    JOIN anggota a ON pb.id_anggota = a.id_anggota
    JOIN buku b ON pb.id_buku = b.id_buku
    ORDER BY pb.id_pinjam DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <!-- Basic Page Info -->
    <meta charset="utf-8">
    <title>DeskApp - Bootstrap Admin Dashboard HTML Template</title>

    <!-- Site favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="vendors/images/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="vendors/images/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="vendors/images/favicon-16x16.png">

    <!-- Mobile Specific Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" type="text/css" href="vendors/styles/core.css">
    <link rel="stylesheet" type="text/css" href="vendors/styles/icon-font.min.css">
    <link rel="stylesheet" type="text/css" href="vendors/styles/style.css">

    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-119386393-1"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'UA-119386393-1');
    </script>

    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
        }
        .invoice-wrap {
            margin-top: 30px;
        }
        .invoice-box {
            background: #fff;
            padding: 20px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            max-width: 800px;
            margin: 0 auto;
        }
        .invoice-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .invoice-header img {
            max-width: 120px;
        }
        .invoice-desc {
            border-top: 1px solid #eee;
            margin-top: 30px;
            padding-top: 20px;
        }
        .invoice-desc ul {
            list-style: none;
            padding: 0;
        }
        .invoice-desc ul li {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }
        .invoice-desc ul li:last-child {
            border-bottom: none;
        }
        .text-center {
            text-align: center;
        }
        h2 {
            text-align: center;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="mobile-menu-overlay"></div>
    <?php include 'sidebar.php'; ?>

    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                <div class="invoice-wrap">
                    <div class="invoice-box">
                        <div class="invoice-header">
                            <div class="logo text-center">
                                <img src="vendors/images/deskapp-logo.png" alt="DeskApp Logo">
                            </div>
                        </div>
                        <h4 class="text-center mb-30 weight-600">LAPORAN PEMINJAMAN DAN PENGEMBALIAN BUKU</h4>
                        <div class="invoice-desc">
                            <ul>
                                <li class="clearfix">
                                    <div class="invoice-sub">No.</div>
                                    <div class="invoice-rate">Nama Peminjam</div>
                                    <div class="invoice-hours">Judul Buku</div>
                                    <div class="invoice-subtotal">Tanggal Pinjam</div>
                                    <div class="invoice-subtotal">Tanggal Kembali</div>
                                    <div class="invoice-subtotal">Status</div>
                                </li>
                                <?php
                                $no = 1;
                                while($data = mysqli_fetch_array($query)) {
                                    ?>
                                    <li class="clearfix">
                                        <div class="invoice-sub"><?= $no; ?></div>
                                        <div class="invoice-rate"><?= $data['nama_peminjam']; ?></div>
                                        <div class="invoice-hours"><?= $data['judul_buku']; ?></div>
                                        <div class="invoice-subtotal"><?= $data['tanggal_pinjam']; ?></div>
                                        <div class="invoice-subtotal"><?= $data['tanggal_kembali']; ?></div>
                                        <div class="invoice-subtotal"><?= $data['status']; ?></div>
                                    </li>
                                    <?php
                                    $no++;
                                }
                                ?>
                            </ul>
                        </div>
                        <div class="text-center">
                            <p>Dibuat oleh: <?= $username; ?></p>
                            <p>Tanggal Cetak: <?= date('d F Y'); ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer-wrap pd-20 mb-20 card-box">
                DeskApp - Bootstrap 4 Admin Template By <a href="https://github.com/dropways" target="_blank">Ankit Hingarajiya</a>
            </div>
        </div>
    </div>

    <!-- js -->
    <script src="vendors/scripts/core.js"></script>
    <script src="vendors/scripts/script.min.js"></script>
    <script src="vendors/scripts/process.js"></script>
    <script src="vendors/scripts/layout-settings.js"></script>
</body>
</html>

<?php
// Menutup koneksi database
mysqli_close($conn);
?>
