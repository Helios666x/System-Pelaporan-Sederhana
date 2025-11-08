<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

// Proses tambah user
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["tambah_user"])) {
    $nama = mysqli_real_escape_string($conn, $_POST["nama"]);
    $username = mysqli_real_escape_string($conn, $_POST["username"]);
    $password = md5($_POST["password"]);
    $telp = mysqli_real_escape_string($conn, $_POST["telp"]);
    $role = $_POST["role"];

    // Cek apakah username sudah ada
    $cek = mysqli_query($conn, "SELECT username FROM users WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Username sudah digunakan!');</script>";
    } else {
        $query = "INSERT INTO users (nama, username, password, telp, role) VALUES ('$nama', '$username', '$password', '$telp', '$role')";
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('User berhasil ditambahkan!'); window.location.href='add_user.php';</script>";
        } else {
            echo "<script>alert('Gagal menambahkan user.');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah User - Admin</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <button class="hamburger" id="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <div class="menu" id="menu">
            <ul>
                <li><a href="dashboard.php?section=pengaduan-list">Daftar Pengaduan</a></li>
                <li><a href="dashboard.php?section=statistics">Statistik Pengaduan</a></li>
                <li><a href="generate_pdf.php">Laporan</a></li>
                <li class="active"><a href="add_user.php">Tambah User</a></li>
                <li><a href="list_user.php">Daftar User</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="header">
            <h2>Tambah User Baru</h2>
            <p>Anda masuk sebagai <strong>Admin</strong>.</p>
        </div>

        <div class="section">
            <form method="POST">
                <div class="form-group">
                    <label for="nama">Nama:</label>
                    <input type="text" name="nama" id="nama" required>
                </div>
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" name="username" id="username" required>
                </div>
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" name="password" id="password" required>
                </div>
                <div class="form-group">
                    <label for="telp">Telepon:</label>
                    <input type="text" name="telp" id="telp" required>
                </div>
                <div class="form-group">
                    <label for="role">Role:</label>
                    <select name="role" id="role" required>
                        <option value="masyarakat">Masyarakat</option>
                        <option value="petugas">Petugas</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <button type="submit" name="tambah_user" class="btn">Tambah User</button>
            </form>
        </div>
    </div>

    <div class="logout-section" style="position: fixed; bottom: 10px; left: 10px;">
        <a href="../logout.php" class="btn logout-btn">Logout</a>
    </div>

    <script>
        const hamburger = document.getElementById('hamburger');
        const menu = document.getElementById('menu');

        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            menu.classList.toggle('active');
        });
    </script>
</body>
</html>
