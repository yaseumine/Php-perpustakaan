<?php
ob_start();
session_start();
include "proteksi_login.php";
include "config/koneksi.php";

// Pastikan id_buku tersedia dalam parameter GET
if(isset($_GET['id_buku']) && !empty($_GET['id_buku'])) {
    $id_buku = $_GET['id_buku'];

    // Query untuk menghapus buku berdasarkan id_buku
    $delete = mysqli_query($conn, "DELETE FROM buku WHERE id_buku = '$id_buku'");

    if($delete) {
        // Redirect ke halaman data buku setelah berhasil menghapus
        header('Location: databuku.php');
        exit;
    } else {
        echo "Gagal menghapus buku.";
    }
} else {
    echo "ID buku tidak valid.";
}
?>
