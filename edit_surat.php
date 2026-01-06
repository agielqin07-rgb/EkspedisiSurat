<?php
include 'koneksi.php';
$data=mysqli_fetch_assoc(mysqli_query($koneksi,
"SELECT * FROM surat WHERE id='$_GET[id]'"));
?>
<form action="update_surat.php" method="POST">
<input type="hidden" name="id" value="<?= $data['id'] ?>">
Jenis Surat: <input name="jenis_surat" value="<?= $data['jenis_surat'] ?>"><br>
Deskripsi: <textarea name="deskripsi"><?= $data['deskripsi'] ?></textarea><br>
<button>Update</button>
</form>
