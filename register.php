<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Akun Baru</title>
  <link rel="stylesheet" href="assets/style_login.css">
</head>
<body>
  <div class="auth-container">
    <div class="auth-box">
      <h2>Daftar Akun Baru</h2>
      <?php if (isset($_SESSION['error'])): ?>
        <p class="error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></p>
      <?php elseif (isset($_SESSION['success'])): ?>
        <p class="success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></p>
      <?php endif; ?>

      <form action="proses_register.php" method="POST">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" placeholder="Masukkan nama lengkap" required>

        <label>Username</label>
        <input type="text" name="username" placeholder="Masukkan username" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Masukkan password" required>

        <label>No Telepon</label>
        <input type="text" name="telp" placeholder="Masukkan no telepon" required>

        <button type="submit" class="btn">Daftar</button>
      </form>

      <p class="switch-text">
        Sudah punya akun? <a href="index.php">Login</a>
      </p>
    </div>
  </div>
</body>
</html>
