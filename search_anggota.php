<?php
// Panggil file koneksi database
include 'config/koneksi.php';

// Tangkap parameter term dari AJAX request
$term = $_GET['term'];

// Query untuk mencari anggota berdasarkan ID atau Nama
$query = "SELECT id_anggota, nama FROM anggota WHERE id_anggota LIKE '%$term%' OR nama LIKE '%$term%'";

$result = mysqli_query($conn, $query);

// Masukkan hasil query ke dalam array
$data = array();
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = array(
        'id_anggota' => $row['id_anggota'],
        'nama' => $row['nama']
    );
}

// Convert array ke format JSON
echo json_encode($data);
?>
