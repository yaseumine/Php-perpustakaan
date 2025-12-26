<?php 
ob_start();
session_start();
include "proteksi_login.php";
include "config/koneksi.php";
$username = $_SESSION['username'];

if(isset($_GET['id_buku'])){
    $id_buku = $_GET['id_buku'];
    $query = mysqli_query($conn, "SELECT * FROM buku WHERE id_buku='$id_buku'");
    $data = mysqli_fetch_array($query);
} else {
    header('Location: index.php');
}
?>
<!DOCTYPE html>
<html>
<head>
    <!-- Basic Page Info -->
    <meta charset="utf-8">
    <title>Form Edit Buku</title>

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
    <!-- <div class="pre-loader">
        <div class="pre-loader-box">
            <div class="loader-logo"><img src="vendors/images/deskapp-logo.svg" alt=""></div>
            <div class='loader-progress' id="progress_div">
                <div class='bar' id='bar1'></div>
            </div>
            <div class='percent' id='percent1'>0%</div>
            <div class="loading-text">
                Loading...
            </div>
        </div>
    </div> -->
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
                            <h4 class="text-blue h4">Edit Buku</h4>
                            <p class="mb-30">Edit Detail Buku disini</p>
                        </div>
                    </div>
                    <form action="edit_buku.php" method="POST">
                        <input type="hidden" name="id_buku" value="<?= $data['id_buku']; ?>">
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Judul</label>
                            <div class="col-sm-12 col-md-10">
                                <input class="form-control" placeholder="Tulis Judul Disini" type="text" name="judul" required value="<?= $data['judul']; ?>" >
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Penulis</label>
                            <div class="col-sm-12 col-md-10">
                                <input class="form-control" placeholder="Tulis Nama Penulis Disini" type="text" name="penulis" required value="<?= $data['penulis']; ?>" >
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Genre</label>
                            <div class="col-sm-12 col-md-10">
                                <input class="form-control" placeholder="Tulis Genre Buku Disini" type="text" name="genre" required value="<?= $data['genre']; ?>" >
                            </div>
                        </div>                          
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Penerbit</label>
                            <div class="col-sm-12 col-md-10">
                                <input class="form-control" placeholder="Tulis Nama Penerbit Disini" type="text" name="penerbit" required value="<?= $data['penerbit']; ?>" >
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Tahun Terbit</label>
                            <div class="col-sm-12 col-md-10">
                                <input class="form-control" placeholder="Tulis Tahun Terbit Disini" type="number" name="tahun_terbit" required value="<?= $data['tahun_terbit']; ?>" >
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Stok</label>
                            <div class="col-sm-12 col-md-10">
                                <input class="form-control" type="number" placeholder="Tulis Jumlah Stok disini" name="stok" required value="<?= $data['stok']; ?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-12 col-md-12 text-right">
                                <input class="btn btn-primary" type="submit" name="update" value="Update">
                            </div>
                        </div>
                    </form>
                    <div class="collapse collapse-box" id="basic-form1" >
                        <div class="code-box">
                            <div class="clearfix">
                                <a href="javascript:;" class="btn btn-primary btn-sm code-copy pull-left"  data-clipboard-target="#copy-pre"><i class="fa fa-clipboard"></i> Copy Code</a>
                                <a href="#basic-form1" class="btn btn-primary btn-sm pull-right" rel="content-y"  data-toggle="collapse" role="button"><i class="fa fa-eye-slash"></i> Hide Code</a>
                            </div>
                            <pre><code class="xml copy-pre" id="copy-pre">
                            </code></pre>
                        </div>
                    </div>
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
