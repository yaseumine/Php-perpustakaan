<?php 
ob_start();
session_start();
include "proteksi_login.php";
include "config/koneksi.php";
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html>
<head>
    <!-- Basic Page Info -->
    <meta charset="utf-8">
    <title>Form Pengembalian Buku</title>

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
</head>
<body>
    <?php 
    include 'header.php';
    include 'sidebar.php';
    ?>
    <div class="mobile-menu-overlay"></div>

    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                <!-- Default Basic Forms Start -->
                <div class="pd-20 card-box mb-30">
                    <div class="clearfix">
                        <div class="pull-left">
                            <h4 class="text-blue h4">Form Pengembalian Buku</h4>
                            <p class="mb-30">Silahkan input data Pengembalian Buku pada tabel dibawah ini!</p>
                        </div>
                    </div>
                    <form action="proses_pengembalian.php" method="POST">
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">ID Peminjaman</label>
                            <div class="col-sm-12 col-md-10">
                                <select class="custom-select col-12" name="id_pinjam" required>
                                    <option selected disabled>Pilih ID Peminjaman</option>
                                    <?php
                                    $query_peminjaman = mysqli_query($conn, "
                                        SELECT pb.id_pinjam, a.nama AS nama_anggota, b.judul AS judul_buku, pb.tanggal_pinjam, pb.tanggal_kembali 
                                        FROM pinjam_buku pb
                                        JOIN anggota a ON pb.id_anggota = a.id_anggota
                                        JOIN buku b ON pb.id_buku = b.id_buku
                                        WHERE pb.status = 'Pinjam'
                                    ");
                                    while ($row_peminjaman = mysqli_fetch_array($query_peminjaman)) {
                                        echo "<option value='".$row_peminjaman['id_pinjam']."'>
                                            ID Peminjaman: ".$row_peminjaman['id_pinjam']." | Nama Anggota: ".$row_peminjaman['nama_anggota']." | Judul Buku: ".$row_peminjaman['judul_buku']." | Tanggal Pinjam: ".$row_peminjaman['tanggal_pinjam']." | Tanggal Kembali: ".$row_peminjaman['tanggal_kembali']."
                                        </option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Tanggal Pengembalian</label>
                            <div class="col-sm-12 col-md-10">
                                <input class="form-control" type="date" name="tanggal_pengembalian" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-sm-12 col-md-12 text-right">
                                <input class="btn btn-primary" type="submit" value="Submit">
                            </div>
                        </div>
                    </form>
                </div>
                <!-- Default Basic Forms End -->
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
