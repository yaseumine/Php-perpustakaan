<?php
include 'config/koneksi.php';

if (isset($_POST['update'])) {
    $id_buku = $_POST['id_buku'];
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $genre = $_POST['genre'];
    $penerbit = $_POST['penerbit'];
    $tahun_terbit = $_POST['tahun_terbit'];
    $stok = $_POST['stok'];

    // Prepared statement
    $query = "UPDATE buku SET judul=?, penulis=?, genre=?, penerbit=?, tahun_terbit=?, stok=? WHERE id_buku=?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'ssssisi', $judul, $penulis, $genre, $penerbit, $tahun_terbit, $stok, $id_buku);
    $result = mysqli_stmt_execute($stmt);

    if ($result) {
        header('Location: databuku.php');
        exit;
    } else {
        echo "Gagal mengupdate data";
    }

    mysqli_stmt_close($stmt);
}
?>
