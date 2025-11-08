<?php
session_start();
include "koneksi.php";

$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = md5($_POST['password']);

$query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password' LIMIT 1");

if (mysqli_num_rows($query) > 0) {
    $user = mysqli_fetch_assoc($query);

    $_SESSION['id_user'] = $user['id_user'];
    $_SESSION['nama'] = $user['nama'];
    $_SESSION['role'] = $user['role'];

    switch ($user['role']) {
        case 'admin':
            header("Location: admin/dashboard.php");
            break;
        case 'petugas':
            header("Location: petugas/dashboard.php");
            break;
        default:
            header("Location: masyarakat/dashboard.php");
            break;
    }
    exit;
} else {
    $_SESSION['error'] = "Username atau password salah!";
    header("Location: index.php");
    exit;
}
?>
