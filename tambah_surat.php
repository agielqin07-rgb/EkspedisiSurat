<!DOCTYPE html>
<html>
<head><title>Tambah Surat</title></head>
<body>
<h2>Tambah Surat</h2>
<form action="simpan_surat.php" method="POST">
    ID Pengirim: <input name="id_pengirim"><br><br>
    ID Penerima: <input name="id_penerima"><br><br>
    Jenis Surat: <input name="jenis_surat"><br><br>
    Deskripsi: <textarea name="deskripsi"></textarea><br><br>
    <button type="submit">Simpan</button>
</form>
</body>
</html>
