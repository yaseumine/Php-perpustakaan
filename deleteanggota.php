<?php
ob_start();
session_start();
include "proteksi_login.php";
include "config/koneksi.php";
$username = $_SESSION['username'];

$id_anggota = $_GET['id_anggota'];

// Pertama, hapus semua baris terkait di pinjam_buku
$query1 = "DELETE FROM pinjam_buku WHERE id_anggota = '$id_anggota'";
mysqli_query($conn, $query1);

// Kemudian, hapus baris di anggota
$query2 = "DELETE FROM anggota WHERE id_anggota = '$id_anggota'";
mysqli_query($conn, $query2);

if (mysqli_affected_rows($conn) > 0) {
    header("Location: dataanggota.php?message=1");
} else {
    echo "Error deleting record: " . mysqli_error($conn);
}
?>
