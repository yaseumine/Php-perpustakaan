<?php
include 'config/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = $_POST['judul'];
    $genre = $_POST['genre'];
    $penulis = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    $tahun_terbit = $_POST['tahun_terbit'];
    $stok = $_POST['stok'];

    $sql = "INSERT INTO buku (judul, genre, penulis, penerbit, tahun_terbit, stok)
            VALUES ('$judul', '$genre', '$penulis', '$penerbit', '$tahun_terbit', '$stok')";

    // Menjalankan query
    $result = mysqli_query($conn, $sql);

    if ($result) {
        header('Location: databuku.php');
        exit;
    } else {
        echo "Gagal mengupdate data: " . mysqli_error($conn);
    }

    // Menutup koneksi
    mysqli_close($conn);
}
?>
