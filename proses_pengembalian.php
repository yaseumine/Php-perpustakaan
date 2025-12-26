<?php
ob_start();
session_start();
include "config/koneksi.php";

// Tangkap data yang dikirimkan dari form
$id_pinjam = $_POST['id_pinjam'];
$tanggal_pengembalian = $_POST['tanggal_pengembalian']; // Menggunakan nama variabel tanggal_pengembalian

// Mulai transaksi
mysqli_autocommit($conn, false);
$berhasil = true;

// Query untuk mengupdate status peminjaman menjadi "Kembali" dan tanggal_pengembalian
$query_pengembalian = "UPDATE pinjam_buku SET status = 'Kembali', tanggal_kembali = '$tanggal_pengembalian' 
                        WHERE id_pinjam = '$id_pinjam'";
if (!mysqli_query($conn, $query_pengembalian)) {
    $berhasil = false;
}

// Ambil id_buku dari peminjaman
$query_id_buku = "SELECT id_buku FROM pinjam_buku WHERE id_pinjam = '$id_pinjam'";
$result_id_buku = mysqli_query($conn, $query_id_buku);
$row_id_buku = mysqli_fetch_assoc($result_id_buku);
$id_buku = $row_id_buku['id_buku'];

// Update stok buku
$query_update_stok = "UPDATE buku SET stok = stok + 1 WHERE id_buku = '$id_buku'";
if (!mysqli_query($conn, $query_update_stok)) {
    $berhasil = false;
}

// Commit atau rollback transaksi
if ($berhasil) {
    mysqli_commit($conn);
    header('Location: datapinjam.php?status=sukses');
} else {
    mysqli_rollback($conn);
    header('Location: form_pengembalian.php?status=gagal');
}

// Tutup koneksi database
mysqli_close($conn);
?>
