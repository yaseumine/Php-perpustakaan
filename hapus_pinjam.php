<?php
ob_start();
session_start();
include "config/koneksi.php";

if (isset($_GET['id_pinjam'])) {
    $id_pinjam = $_GET['id_pinjam'];

    // Mulai transaksi
    mysqli_autocommit($conn, false);
    $berhasil = true;

    // Ambil id_buku dari peminjaman
    $query_id_buku = "SELECT id_buku FROM pinjam_buku WHERE id_pinjam = '$id_pinjam'";
    $result_id_buku = mysqli_query($conn, $query_id_buku);
    $row_id_buku = mysqli_fetch_assoc($result_id_buku);
    $id_buku = $row_id_buku['id_buku'];

    // Hapus data peminjaman
    $query_hapus = "DELETE FROM pinjam_buku WHERE id_pinjam = '$id_pinjam'";
    if (!mysqli_query($conn, $query_hapus)) {
        $berhasil = false;
    }

    // Update stok buku
    // $query_update_stok = "UPDATE buku SET stok = stok + 1 WHERE id_buku = '$id_buku'";
    // if (!mysqli_query($conn, $query_update_stok)) {
    //     $berhasil = false;
    // }

    // Commit atau rollback transaksi
    if ($berhasil) {
        mysqli_commit($conn);
        header('Location: datapinjam.php?status=sukses');
    } else {
        mysqli_rollback($conn);
        header('Location: datapinjam.php?status=gagal');
    }

    // Tutup koneksi database
    mysqli_close($conn);
} else {
    header('Location: datapinjam.php');
}
?>
