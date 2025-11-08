<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "masyarakat") {
    header("Location: ../index.php");
    exit;
}

$id_user = $_SESSION["id_user"];
$nama = $_SESSION["nama"];

// Get section parameter
$section = $_GET['section'] ?? 'form-pengaduan';

// Hitung statistik laporan masyarakat
$total_laporan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pengaduan WHERE id_user = '$id_user'"));
$total_pending = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pengaduan WHERE id_user = '$id_user' AND status = 'pending'"));
$total_ditolak = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pengaduan WHERE id_user = '$id_user' AND status = 'ditolak'"));
$total_diterima = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pengaduan WHERE id_user = '$id_user' AND status = 'diterima'"));
$total_selesai = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pengaduan WHERE id_user = '$id_user' AND status = 'selesai'"));

// Proses kirim pengaduan
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["lapor"])) {
    $isi = mysqli_real_escape_string($conn, $_POST["isi_laporan"]);
    $fotoName = "";

    // Upload foto jika ada
    if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] === 0) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $fileName = time() . "_" . basename($_FILES["foto"]["name"]);
        $targetFile = $targetDir . $fileName;
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

        $allowed = ["jpg", "jpeg", "png"];

        if (in_array($fileType, $allowed)) {
            if (move_uploaded_file($_FILES["foto"]["tmp_name"], $targetFile)) {
                $fotoName = $fileName;
            } else {
                echo "<script>alert('Gagal mengupload foto! Error: " . $_FILES["foto"]["error"] . "');</script>";
            }
        } else {
            echo "<script>alert('Format foto harus JPG, JPEG, atau PNG!');</script>";
        }
    }

    if (!empty($isi)) {
        $query = "INSERT INTO pengaduan (id_user, isi_laporan, foto, status) VALUES ('$id_user', '$isi', '$fotoName', 'pending')";
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Pengaduan berhasil dikirim!'); window.location.href='dashboard.php';</script>";
        } else {
            echo "<script>alert('Gagal mengirim pengaduan.');</script>";
        }
    } else {
        echo "<script>alert('Isi laporan tidak boleh kosong!');</script>";
    }
}

// Proses hapus pengaduan
if (isset($_GET['delete'])) {
    $id_pengaduan = $_GET['delete'];
    // Pastikan pengaduan milik user dan status tidak selesai
    $check = mysqli_query($conn, "SELECT * FROM pengaduan WHERE id_pengaduan = '$id_pengaduan' AND id_user = '$id_user' AND status != 'selesai'");
    if (mysqli_num_rows($check) > 0) {
        mysqli_query($conn, "DELETE FROM pengaduan WHERE id_pengaduan = '$id_pengaduan'");
        echo "<script>alert('Pengaduan berhasil dihapus!'); window.location.href='dashboard.php';</script>";
    } else {
        echo "<script>alert('Tidak dapat menghapus pengaduan ini!');</script>";
    }
}

// Proses edit pengaduan
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["edit"])) {
    $id_pengaduan = $_POST["id_pengaduan"];
    $isi = mysqli_real_escape_string($conn, $_POST["isi_laporan"]);
    $fotoName = "";

    // Pastikan pengaduan milik user dan status tidak selesai
    $check = mysqli_query($conn, "SELECT * FROM pengaduan WHERE id_pengaduan = '$id_pengaduan' AND id_user = '$id_user' AND status != 'selesai'");
    if (mysqli_num_rows($check) > 0) {
        // Upload foto baru jika ada
        if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] === 0) {
            $targetDir = "uploads/";
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0777, true);
            }
            $fileName = time() . "_" . basename($_FILES["foto"]["name"]);
            $targetFile = $targetDir . $fileName;
            $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

            $allowed = ["jpg", "jpeg", "png"];

            if (in_array($fileType, $allowed)) {
                if (move_uploaded_file($_FILES["foto"]["tmp_name"], $targetFile)) {
                    $fotoName = $fileName;
                } else {
                    echo "<script>alert('Gagal mengupload foto! Error: " . $_FILES["foto"]["error"] . "');</script>";
                }
            } else {
                echo "<script>alert('Format foto harus JPG, JPEG, atau PNG!');</script>";
            }
        }

        if (!empty($isi)) {
            if (!empty($fotoName)) {
                $query = "UPDATE pengaduan SET isi_laporan='$isi', foto='$fotoName' WHERE id_pengaduan='$id_pengaduan'";
            } else {
                $query = "UPDATE pengaduan SET isi_laporan='$isi' WHERE id_pengaduan='$id_pengaduan'";
            }
            if (mysqli_query($conn, $query)) {
                echo "<script>alert('Pengaduan berhasil diupdate!'); window.location.href='dashboard.php';</script>";
            } else {
                echo "<script>alert('Gagal update pengaduan.');</script>";
            }
        } else {
            echo "<script>alert('Isi laporan tidak boleh kosong!');</script>";
        }
    } else {
        echo "<script>alert('Tidak dapat mengedit pengaduan ini!');</script>";
    }
}

// Ambil semua pengaduan milik user
$result = mysqli_query($conn, "SELECT * FROM pengaduan WHERE id_user = '$id_user' ORDER BY tgl_pengaduan DESC");

// Jika ada parameter edit, tampilkan form edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $id_edit = $_GET['edit'];
    $edit_query = mysqli_query($conn, "SELECT * FROM pengaduan WHERE id_pengaduan = '$id_edit' AND id_user = '$id_user' AND status != 'selesai'");
    if (mysqli_num_rows($edit_query) > 0) {
        $edit_data = mysqli_fetch_assoc($edit_query);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Masyarakat</title>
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
                <li class="<?php echo ($section == 'form-pengaduan') ? 'active' : ''; ?>"><a href="dashboard.php?section=form-pengaduan">Form Pengaduan</a></li>
                <li class="<?php echo ($section == 'statistics') ? 'active' : ''; ?>"><a href="dashboard.php?section=statistics">Statistik Laporan</a></li>
                <li class="<?php echo ($section == 'pengaduan-list') ? 'active' : ''; ?>"><a href="dashboard.php?section=pengaduan-list">Daftar Pengaduan</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="header">
            <h2>Anda masuk sebagai Masyarakat</h2>
            <p>Selamat datang, <?php echo htmlspecialchars($nama); ?>!</p>
        </div>

        <?php if ($section == 'form-pengaduan'): ?>
        <div class="section" id="form-pengaduan">
            <?php if ($edit_data): ?>
            <h3>Edit Pengaduan</h3>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id_pengaduan" value="<?php echo $edit_data['id_pengaduan']; ?>">
                <div class="form-group">
                    <label for="isi_laporan">Isi Laporan:</label>
                    <textarea name="isi_laporan" id="isi_laporan" rows="5" placeholder="Tulis pengaduan anda di sini..." required><?php echo htmlspecialchars($edit_data['isi_laporan']); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="foto">Upload Foto Baru (opsional):</label>
                    <input type="file" name="foto" id="foto" accept=".jpg, .jpeg, .png">
                </div>

                <button type="submit" name="edit" class="btn">Update Pengaduan</button>
                <a href="dashboard.php" class="btn btn-secondary">Batal</a>
            </form>
            <?php else: ?>
            <h3>Form Pengaduan</h3>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="isi_laporan">Isi Laporan:</label>
                    <textarea name="isi_laporan" id="isi_laporan" rows="5" placeholder="Tulis pengaduan anda di sini..." required></textarea>
                </div>

                <div class="form-group">
                    <label for="foto">Upload Foto (opsional):</label>
                    <input type="file" name="foto" id="foto" accept=".jpg, .jpeg, .png">
                </div>

                <button type="submit" name="lapor" class="btn">Kirim Pengaduan</button>
            </form>
            <?php endif; ?>
        </div>
        <?php elseif ($section == 'statistics'): ?>
        <div class="section" id="statistics">
            <h3>Statistik Laporan Anda</h3>
            <div class="stats">
                <div class="stat-card">
                    <h4><?php echo $total_laporan; ?></h4>
                    <p>Total Laporan</p>
                </div>
                <div class="stat-card">
                    <h4><?php echo $total_pending; ?></h4>
                    <p>Pending</p>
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
            <h3>Daftar Pengaduan Anda</h3>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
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
                        if (mysqli_num_rows($result) > 0) {
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($result)) {
                                $statusClass = strtolower($row['status']);
                                echo "<tr>";
                                echo "<td>".$no++."</td>";
                                echo "<td>".htmlspecialchars($row['isi_laporan'])."</td>";

                                if (!empty($row['foto'])) {
                                    echo "<td><img src='uploads/".$row['foto']."' alt='Foto laporan' style='max-width: 80px; border-radius: 5px;'></td>";
                                } else {
                                    echo "<td>Tidak ada foto</td>";
                                }

                                echo "<td>".$row['tgl_pengaduan']."</td>";
                                echo "<td><span class='status $statusClass'>".$row['status']."</span></td>";
                                echo "<td>".htmlspecialchars($row['tanggapan'] ?? '')."</td>";
                                if ($row['status'] != 'selesai') {
                                    echo "<td class='action-links'>
                                        <a href='dashboard.php?edit=".$row['id_pengaduan']."' onclick='return confirm(\"Yakin ingin mengedit pengaduan ini?\")'>Edit</a>
                                        <a href='dashboard.php?delete=".$row['id_pengaduan']."' onclick='return confirm(\"Yakin ingin menghapus pengaduan ini?\")'>Hapus</a>
                                    </td>";
                                } else {
                                    echo "<td>-</td>";
                                }
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7' class='no-data'>Belum ada pengaduan.</td></tr>";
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
