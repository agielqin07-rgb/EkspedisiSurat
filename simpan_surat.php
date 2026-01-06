<?php
include 'koneksi.php';

mysqli_query($koneksi,"INSERT INTO surat
(id_pengirim,id_penerima,jenis_surat,deskripsi,tanggal_kirim)
VALUES
('$_POST[id_pengirim]','$_POST[id_penerima]',
 '$_POST[jenis_surat]','$_POST[deskripsi]',CURDATE())");

header("Location: dashboard.php");
