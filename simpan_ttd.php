<?php
include 'koneksi.php';

$data = base64_decode(
 str_replace('data:image/png;base64,','',
 file_get_contents("php://input"))
);

$folder="uploads/ttd/";
if(!is_dir($folder)) mkdir($folder,0777,true);

$file=$folder.time().".png";
file_put_contents($file,$data);

mysqli_query($koneksi,"UPDATE surat SET
 ttd='$file',
 status='Sudah Ditandatangani',
 tanggal_diterima=CURDATE()
 WHERE id='$_GET[id]'");
