<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

// Proses edit user
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["edit_user"])) {
    $id_user = $_POST["id_user"];
    $nama = mysqli_real_escape_string($conn, $_POST["nama"]);
    $username = mysqli_real_escape_string($conn, $_POST["username"]);
    $telp = mysqli_real_escape_string($conn, $_POST["telp"]);
    $role = $_POST["role"];

    $query = "UPDATE users SET nama='$nama', username='$username', telp='$telp', role='$role'";

    if (!empty($_POST["password"])) {
        $password = md5($_POST["password"]);
        $query .= ", password='$password'";
    }

    $query .= " WHERE id_user='$id_user'";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('User berhasil diupdate!'); window.location.href='list_user.php';</script>";
    } else {
        echo "<script>alert('Gagal update user.');</script>";
    }
}

// Proses hapus user
if (isset($_GET['delete_user'])) {
    $id_user = $_GET['delete_user'];
    $query = "DELETE FROM users WHERE id_user='$id_user'";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('User berhasil dihapus!'); window.location.href='list_user.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus user.');</script>";
    }
}

// Ambil semua users
$result_users = mysqli_query($conn, "SELECT * FROM users ORDER BY id_user ASC");

// Jika ada parameter edit_user, tampilkan form edit
$edit_user_data = null;
if (isset($_GET['edit_user'])) {
    $id_edit = $_GET['edit_user'];
    $edit_query = mysqli_query($conn, "SELECT * FROM users WHERE id_user = '$id_edit'");
    if (mysqli_num_rows($edit_query) > 0) {
        $edit_user_data = mysqli_fetch_assoc($edit_query);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar User - Admin</title>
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
                <li><a href="add_user.php">Tambah User</a></li>
                <li class="active"><a href="list_user.php">Daftar User</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="header">
            <h2>Daftar User</h2>
            <p>Anda masuk sebagai <strong>Admin</strong>.</p>
        </div>

        <?php if ($edit_user_data): ?>
        <div class="section">
            <h3>Edit User</h3>
            <form method="POST">
                <input type="hidden" name="id_user" value="<?php echo $edit_user_data['id_user']; ?>">
                <div class="form-group">
                    <label for="nama">Nama:</label>
                    <input type="text" name="nama" id="nama" value="<?php echo htmlspecialchars($edit_user_data['nama']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" name="username" id="username" value="<?php echo htmlspecialchars($edit_user_data['username']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="password">Password Baru (kosongkan jika tidak diubah):</label>
                    <input type="password" name="password" id="password">
                </div>
                <div class="form-group">
                    <label for="telp">Telepon:</label>
                    <input type="text" name="telp" id="telp" value="<?php echo htmlspecialchars($edit_user_data['telp']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="role">Role:</label>
                    <select name="role" id="role" required>
                        <option value="masyarakat" <?php echo ($edit_user_data['role'] == 'masyarakat') ? 'selected' : ''; ?>>Masyarakat</option>
                        <option value="petugas" <?php echo ($edit_user_data['role'] == 'petugas') ? 'selected' : ''; ?>>Petugas</option>
                        <option value="admin" <?php echo ($edit_user_data['role'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                    </select>
                </div>
                <button type="submit" name="edit_user" class="btn">Update User</button>
                <a href="list_user.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
        <?php endif; ?>

        <div class="section">
            <h3>Daftar Semua User</h3>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Telepon</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (mysqli_num_rows($result_users) > 0) {
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($result_users)) {
                                echo "<tr>";
                                echo "<td>".$no++."</td>";
                                echo "<td>".htmlspecialchars($row['nama'])."</td>";
                                echo "<td>".htmlspecialchars($row['username'])."</td>";
                                echo "<td>".htmlspecialchars($row['telp'])."</td>";
                                echo "<td>".htmlspecialchars($row['role'])."</td>";
                                echo "<td class='action-links'>
                                    <a href='list_user.php?edit_user=".$row['id_user']."' onclick='return confirm(\"Yakin ingin mengedit user ini?\")'>Edit</a>
                                    <a href='list_user.php?delete_user=".$row['id_user']."' onclick='return confirm(\"Yakin ingin menghapus user ini?\")'>Hapus</a>
                                </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' class='no-data'>Belum ada user.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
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
