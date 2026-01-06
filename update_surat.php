<?php
include 'koneksi.php';
mysqli_query($koneksi,"UPDATE surat SET
jenis_surat='$_POST[jenis_surat]',
deskripsi='$_POST[deskripsi]'
WHERE id='$_POST[id]'");
header("Location: dashboard.php");
