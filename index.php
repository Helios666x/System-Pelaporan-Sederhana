<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login Pengaduan Masyarakat</title>
  <link rel="stylesheet" href="assets/style_login.css">
</head>
<body>
  <div class="auth-container">
    <div class="auth-box">
      <h2>Masuk ke Akun</h2>
      <?php if (isset($_SESSION['error'])): ?>
        <p class="error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></p>
      <?php endif; ?>
      <form action="proses_login.php" method="POST">
        <label>Username</label>
        <input type="text" name="username" placeholder="Masukkan username" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Masukkan password" required>

        <button type="submit" class="btn">Masuk</button>
      </form>
      <p class="switch-text">
        Belum punya akun? <a href="register.php">Daftar</a>
      </p>
    </div>
  </div>
</body>
</html>
