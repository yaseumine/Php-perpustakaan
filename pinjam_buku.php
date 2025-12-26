<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Peminjaman Buku</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
    <script>
        $(document).ready(function() {
            // Autocomplete untuk mencari ID Anggota dan menampilkan nama
            $("#id_anggota").autocomplete({
                source: function(request, response) {
                    $.ajax({
                        url: "search_anggota.php",
                        dataType: "json",
                        data: {
                            term : request.term
                        },
                        success: function(data) {
                            response(data);
                        }
                    });
                },
                minLength: 2, // Minimal karakter sebelum pencarian dimulai
                select: function(event, ui) {
                    $('#nama_anggota').val(ui.item.nama);
                }
            });
        });
    </script>
</head>
<body>
    <h2>Form Peminjaman Buku</h2>
    <form method="POST" action="proses_pinjam.php">
        <label>ID Anggota:</label><br>
        <input type="text" id="id_anggota" name="id_anggota" required><br>
        
        <label>Nama Anggota:</label><br>
        <input type="text" id="nama_anggota" name="nama_anggota" readonly><br>
        
        <label>ID Buku:</label><br>
        <input type="text" name="id_buku" required><br>
        
        <label>Tanggal Pinjam:</label><br>
        <input type="date" name="tgl_pinjam" required><br>
        
        <label>Tanggal Kembali:</label><br>
        <input type="date" name="tgl_kembali" required><br>
        
        <input type="submit" name="submit" value="Pinjam">
    </form>
</body>
</html>
