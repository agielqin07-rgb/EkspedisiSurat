<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = md5($_POST['password']);

$query = mysqli_query($koneksi, "SELECT * FROM users 
    WHERE username='$username' AND password='$password'");
$data = mysqli_fetch_array($query);

if ($data) {
    $_SESSION['username'] = $data['username'];
    $_SESSION['role'] = $data['role'];
    $_SESSION['badge']    = $data['no_badge'];
    header("Location: dashboard.php");
} else {
    echo "<script>alert('Login gagal!');window.location='index.php';</script>";
}
?>
