<?php 
ob_start();
session_start();
include "proteksi_login.php";
include "config/koneksi.php";
$username = $_SESSION['username'];

if (isset($_GET['message']) && $_GET['message'] == "1") {
    echo "<script>alert('Sukses Bray')</script>";
}
?>

<body onload="window.print()">
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"> 
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>LAPORAN DATA ANGGOTA</title>

  <table width="835" border="0" align="center">
    <tr>
      <td colspan="7"><div align="center" class="style21 style6"><span class="style15">LAPORAN DATA ANGGOTA</span></div></td>
    </tr>
    <tr>
      <td colspan="7"><div align="center" class="style21">EPUSTAKA || SINJAY</div></td>
    </tr>
    <tr>
      <td colspan="7"><div align="center" class="style19">Jl. Raya Rajeg No.Km. 03, Sindang Panon, Kec. Sindang Jaya, Kabupaten Tangerang, Banten 15560</div></td>
    </tr>
    <br>
    <tr>
      <td><span class="style22"></span></td>
      <td><span class="style19"></span></td>
      <td><span class="style19"></span></td>
      <td><span class="style19"></span></td>
      <td><span class="style19"></span></td>
    </tr>
    <tr>
  </table>
  <br />
  <table width="834" height="101" border="1" align="center">
    <tr>
      <td width="40"><div align="center" class="style22">NO</div></td>
      <td width="200"><div align="center" class="style22">Nama</div></td>
      <td width="200"><div align="center" class="style22">NISN</div></td>
      <td width="200"><div align="center" class="style22">Tanggal lahir</div></td>
      <td width="200"><div align="center" class="style22">kelas</div></td>
      <td width="200"><div align="center" class="style22">Jurusan</div></td>
    </tr>
    <?php  
    $query = mysqli_query($conn, "
        SELECT id_anggota, nama, nisn, tgl_lahir, kelas, jurusan
        FROM anggota
        ORDER BY id_anggota ASC
    ");
    $no = 1;
    while ($data = mysqli_fetch_array($query)) {
    ?>
    <tr>
      <td><div align="center" class="style19"><?= $no; ?></div></td>
      <td><div align="left" class="style19"><?= $data['nama']; ?></div></td>
      <td><div align="left" class="style19"><?= $data['nisn']; ?></div></td>
      <td><div align="left" class="style19"><?= $data['tgl_lahir']; ?></div></td>
      <td><div align="left" class="style19"><?= $data['kelas']; ?></div></td>
      <td><div align="left" class="style19"><?= $data['jurusan']; ?></div></td>
    </tr>
    <?php 
    $no++;
    } ?>
  </table>
  
  <span class="style19"></span>
</body>
</html>
<?php
ob_flush();
?>
