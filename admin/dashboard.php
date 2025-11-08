<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}



// Proses update status dan tanggapan pengaduan
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update"])) {
    $id_pengaduan = $_POST["id_pengaduan"];
    $status = $_POST["status"];
    $tanggapan = mysqli_real_escape_string($conn, $_POST["tanggapan"]);

    $query = "UPDATE pengaduan SET status='$status', tanggapan='$tanggapan' WHERE id_pengaduan='$id_pengaduan'";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Status pengaduan berhasil diupdate!'); window.location.href='dashboard.php';</script>";
    } else {
        echo "<script>alert('Gagal update status: " . mysqli_error($conn) . "');</script>";
    }
}

// Proses hapus pengaduan
if (isset($_GET['delete'])) {
    $id_pengaduan = $_GET['delete'];
    $query = "DELETE FROM pengaduan WHERE id_pengaduan='$id_pengaduan'";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Pengaduan berhasil dihapus!'); window.location.href='dashboard.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus pengaduan.');</script>";
    }
}

// Get section parameter
$section = $_GET['section'] ?? 'pengaduan-list';

// Hitung statistik pengaduan
$total_pending = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pengaduan WHERE status = 'pending'"));
$total_all = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pengaduan"));
$total_ditolak = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pengaduan WHERE status = 'ditolak'"));
$total_diterima = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pengaduan WHERE status = 'diterima'"));
$total_selesai = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pengaduan WHERE status = 'selesai'"));

// Ambil semua pengaduan dengan nama pengirim
$result_pengaduan = mysqli_query($conn, "SELECT p.*, u.nama FROM pengaduan p JOIN users u ON p.id_user = u.id_user ORDER BY p.tgl_pengaduan DESC");


?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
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
                <li class="<?php echo ($section == 'pengaduan-list') ? 'active' : ''; ?>"><a href="dashboard.php?section=pengaduan-list">Daftar Pengaduan</a></li>
                <li class="<?php echo ($section == 'statistics') ? 'active' : ''; ?>"><a href="dashboard.php?section=statistics">Statistik Pengaduan</a></li>
                <li><a href="generate_pdf.php">Laporan</a></li>
                <li><a href="add_user.php">Tambah User</a></li>
                <li><a href="list_user.php">Daftar User</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="header">
            <h2>Halo <?= $_SESSION['nama']; ?>!</h2>
            <p>Anda masuk sebagai <strong>Admin</strong>.</p>
        </div>

        <?php if ($section == 'statistics'): ?>
        <div class="section" id="statistics">
            <h3>Statistik Pengaduan</h3>
            <div class="stats">
                <div class="stat-card">
                    <h4><?php echo $total_pending; ?></h4>
                    <p>Pending</p>
                </div>
                <div class="stat-card">
                    <h4><?php echo $total_all; ?></h4>
                    <p>Total Laporan</p>
                </div>
                <div class="stat-card">
                    <h4><?php echo $total_ditolak; ?></h4>
                    <p>Ditolak</p>
                </div>
                <div class="stat-card">
                    <h4><?php echo $total_diterima; ?></h4>
                    <p>Diterima</p>
                </div>
                <div class="stat-card">
                    <h4><?php echo $total_selesai; ?></h4>
                    <p>Selesai</p>
                </div>
            </div>
        </div>
        <?php elseif ($section == 'pengaduan-list'): ?>
        <div class="section" id="pengaduan-list">
            <h3>Daftar Semua Pengaduan</h3>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pengirim</th>
                            <th>Isi Laporan</th>
                            <th>Foto</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Tanggapan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (mysqli_num_rows($result_pengaduan) > 0) {
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($result_pengaduan)) {
                                $statusClass = strtolower($row['status']);
                                echo "<tr>";
                                echo "<td>".$no++."</td>";
                                echo "<td>".htmlspecialchars($row['nama'])."</td>";
                                echo "<td>".htmlspecialchars($row['isi_laporan'])."</td>";

                                if (!empty($row['foto'])) {
                                    echo "<td><img src='../masyarakat/uploads/".$row['foto']."' alt='Foto laporan' style='max-width: 80px; border-radius: 5px;'></td>";
                                } else {
                                    echo "<td>Tidak ada foto</td>";
                                }

                                echo "<td>".$row['tgl_pengaduan']."</td>";
                                echo "<td><span class='status $statusClass'>".$row['status']."</span></td>";
                                echo "<td>".htmlspecialchars($row['tanggapan'] ?? '')."</td>";
                                echo "<td class='action-cell'>
                                    <form method='POST' class='inline-form'>
                                        <input type='hidden' name='id_pengaduan' value='".$row['id_pengaduan']."'>
                                        <select name='status' class='status-select'>
                                            <option value='pending' ".($row['status']=='pending'?'selected':'').">Pending</option>
                                            <option value='ditolak' ".($row['status']=='ditolak'?'selected':'').">Ditolak</option>
                                            <option value='diterima' ".($row['status']=='diterima'?'selected':'').">Diterima</option>
                                            <option value='selesai' ".($row['status']=='selesai'?'selected':'').">Selesai</option>
                                        </select>
                                        <textarea name='tanggapan' rows='2' placeholder='Tanggapan...' class='tanggapan-textarea'>".htmlspecialchars($row['tanggapan'] ?? '')."</textarea>
                                        <button type='submit' name='update' class='btn btn-small'>Update</button>
                                    </form>
                                    <a href='dashboard.php?section=pengaduan-list&delete=".$row['id_pengaduan']."' onclick='return confirm(\"Yakin ingin menghapus pengaduan ini?\")' class='delete-link'>Hapus</a>
                                </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='8' class='no-data'>Belum ada pengaduan.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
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
