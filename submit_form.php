<?php
include 'config/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nisn = $_POST['nisn'];
    $nama = $_POST['nama'];
    $tanggal_lahir = $_POST['tgl_lahir'];
    $kelas = $_POST['kelas'];
    $jurusan = $_POST['jurusan'];

    // Debugging: Cek apakah data POST dikirim dengan benar
    echo "NISN: $nisn<br>";
    echo "Nama: $nama<br>";
    echo "Tanggal Lahir: $tanggal_lahir<br>";
    echo "Kelas: $kelas<br>";
    echo "Jurusan: $jurusan<br>";

    // Menggunakan prepared statements
    $stmt = $conn->prepare("INSERT INTO anggota (nisn, nama, tgl_lahir, kelas, jurusan) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $nisn, $nama, $tanggal_lahir, $kelas, $jurusan);

    if ($stmt->execute() === TRUE) {
        header('location:dataanggota.php?message=1');
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
