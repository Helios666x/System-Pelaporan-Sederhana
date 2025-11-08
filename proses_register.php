<?php
session_start();
include "koneksi.php";

$nama = mysqli_real_escape_string($conn, $_POST['nama']);
$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = md5($_POST['password']);
$telp = mysqli_real_escape_string($conn, $_POST['telp']);
$role = "masyarakat"; // default role

// Cek apakah username sudah dipakai
$cek = mysqli_query($conn, "SELECT username FROM users WHERE username='$username'");
if (mysqli_num_rows($cek) > 0) {
    $_SESSION['error'] = "Username sudah digunakan!";
    header("Location: register.php");
    exit;
}

// Simpan ke database
$query = "INSERT INTO users (nama, username, password, telp, role)
          VALUES ('$nama', '$username', '$password', '$telp', '$role')";
if (mysqli_query($conn, $query)) {
    $_SESSION['success'] = "Akun berhasil dibuat! Silakan login.";
    header("Location: register.php");
} else {
    $_SESSION['error'] = "Terjadi kesalahan. Coba lagi.";
    header("Location: register.php");
}
exit;
?>
