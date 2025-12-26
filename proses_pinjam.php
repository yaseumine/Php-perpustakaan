<?php
ob_start();
session_start();
include "config/koneksi.php";

// Tangkap data yang dikirimkan dari form
$id_anggota = $_POST['id_anggota'];
$id_buku = $_POST['id_buku'];
$tanggal_pinjam = $_POST['tanggal_pinjam'];
$tanggal_kembali = $_POST['tanggal_kembali'];

// Mulai transaksi
mysqli_autocommit($conn, false);
$berhasil = true;

// Query untuk memasukkan data peminjaman ke dalam tabel peminjaman
$query_pinjam = "INSERT INTO pinjam_buku (id_anggota, id_buku, tanggal_pinjam, tanggal_kembali, status) 
                 VALUES ('$id_anggota', '$id_buku', '$tanggal_pinjam', '$tanggal_kembali', 'Pinjam')";

if (!mysqli_query($conn, $query_pinjam)) {
    $berhasil = false;
}

// Update stok buku
$query_update_stok = "UPDATE buku SET stok = stok - 1 WHERE id_buku = '$id_buku' AND stok > 0";
if (!mysqli_query($conn, $query_update_stok)) {
    $berhasil = false;
}

// Commit atau rollback transaksi
if ($berhasil) {
    mysqli_commit($conn);
    header('Location: datapinjam.php?status=sukses');
} else {
    mysqli_rollback($conn);
    header('Location: form_pinjam_buku.php?status=gagal');
}

// Tutup koneksi database
mysqli_close($conn);
?>
