<?php 
ob_start();
session_start();
include "proteksi_login.php";
include "config/koneksi.php";
$username = $_SESSION['username'];

if ($_GET['message'] == "1") {
    echo "<script>alert('Sukses Bray')</script>";
}
?>

<body onload="window.print()">
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"> 
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>LAPORAN DATA PEMINJAMAN BUKU</title>

 
  <table width="835" border="0" align="center">
    <tr>
      <td colspan="7"><div align="center" class="style21 style6"><span class="style15">LAPORAN DATA PEMINJAMAN BUKU</span></div></td>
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
      <td width="120"><div align="center" class="style22">
        <p>ID Pinjam</p>
      </div></td>
      <td width="120"><div align="center" class="style22">
        <p>ID Anggota</p>
      </div></td>
      <td width="120"><div align="center" class="style22">
        <p>ID Buku</p>
      </div></td>
      <td width="200"><div align="center" class="style22">Tanggal Pinjam</div></td>
      <td width="200"><div align="center" class="style22">Tanggal Kembali</div></td>
      <td width="120"><div align="center" class="style22">Status</div></td>
      <td width="200"><div align="center" class="style22">Nama Peminjam</div></td>
      <td width="200"><div align="center" class="style22">Judul Buku</div></td>
    </tr>
    <?php  
    $query = mysqli_query($conn, "
        SELECT pb.id_pinjam, pb.id_anggota, pb.id_buku, pb.tanggal_pinjam, pb.tanggal_kembali, pb.status, a.nama AS nama_peminjam, b.judul AS judul_buku
        FROM pinjam_buku pb
        JOIN anggota a ON pb.id_anggota = a.id_anggota
        JOIN buku b ON pb.id_buku = b.id_buku
        ORDER BY pb.id_pinjam DESC
    ");
    $no= 1;
    while ($data = mysqli_fetch_array($query)) {
    ?>
    <tr>
      <td><div align="center" class="style19"><?= $no; ?></div></td>
      <td><div align="left" class="style19"><?= $data['id_pinjam']; ?></div></td>
      <td><div align="left" class="style19"><?= $data['id_anggota']; ?></div></td>
      <td><div align="left" class="style19"><?= $data['id_buku']; ?></div></td>
      <td><div align="center" class="style19"><?= $data['tanggal_pinjam']; ?></div></td>
      <td><div align="center" class="style19"><?= $data['tanggal_kembali']; ?></div></td>
      <td><div align="center" class="style19"><?= $data['status']; ?></div></td>
      <td><div align="center" class="style19"><?= $data['nama_peminjam']; ?></div></td>
      <td><div align="center" class="style19"><?= $data['judul_buku']; ?></div></td>
    <?php 
    $no++;
    }?>
  </table>
  
  <span class="style19"></span>
</form>
</body>
</html>
<?php
// }
ob_flush();
?>
