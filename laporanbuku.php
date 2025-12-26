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
<title>LAPORAN DATA BUKU</title>

  <table width="835" border="0" align="center">
    <tr>
      <td colspan="7"><div align="center" class="style21 style6"><span class="style15">LAPORAN DATA BUKU</span></div></td>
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
      <td width="120"><div align="center" class="style22">ID Buku</div></td>
      <td width="200"><div align="center" class="style22">Judul</div></td>
      <td width="200"><div align="center" class="style22">Penulis</div></td>
      <td width="200"><div align="center" class="style22">Penerbit</div></td>
      <td width="120"><div align="center" class="style22">Tahun Terbit</div></td>
      <td width="200"><div align="center" class="style22">Stok</div></td>
    </tr>
    <?php  
    $query = mysqli_query($conn, "
        SELECT id_buku, judul, penulis, penerbit, tahun_terbit, stok
        FROM buku
        ORDER BY id_buku ASC
    ");
    $no = 1;
    while ($data = mysqli_fetch_array($query)) {
    ?>
    <tr>
      <td><div align="center" class="style19"><?= $no; ?></div></td>
      <td><div align="left" class="style19"><?= $data['id_buku']; ?></div></td>
      <td><div align="left" class="style19"><?= $data['judul']; ?></div></td>
      <td><div align="left" class="style19"><?= $data['penulis']; ?></div></td>
      <td><div align="left" class="style19"><?= $data['penerbit']; ?></div></td>
      <td><div align="center" class="style19"><?= $data['tahun_terbit']; ?></div></td>
      <td><div align="left" class="style19"><?= $data['stok']; ?></div></td>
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
