<?php
include 'koneksi.php';
mysqli_query($koneksi,"DELETE FROM surat WHERE id='$_GET[id]'");
header("Location: dashboard.php");
