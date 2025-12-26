<?php  
// Panggil file config.php untuk menghubungkan ke server
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'config/koneksi.php';


    $id_anggota = $_POST['id_anggota']; // Ambil id_anggota dari form

    $nama = $_POST['nama'];
    $tgl_lahir = $_POST['tgl_lahir'];
    $kelas = $_POST['kelas'];
    $jurusan = $_POST['jurusan'];

    // Prepared statement
    $query = "UPDATE anggota SET nama=?, tgl_lahir=?, kelas=?, jurusan=? WHERE id_anggota=?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'ssssi', $nama, $tgl_lahir, $kelas, $jurusan, $id_anggota);
    $result = mysqli_stmt_execute($stmt);

    if($result){
        header('Location: dataanggota.php');
        exit;
    } else {
        echo "Gagal mengupdate data: " . mysqli_error($conn);
    }

    mysqli_stmt_close($stmt);

?>
