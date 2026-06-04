<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

include '../config/koneksi.php';

if (isset($_POST['submit'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    // Handle image upload
    $gambar = $_FILES['gambar']['name'];
    $tmp_name = $_FILES['gambar']['tmp_name'];

    // Rename image to avoid duplicates
    $ext = pathinfo($gambar, PATHINFO_EXTENSION);
    $filename = time() . '_' . uniqid() . '.' . $ext;
    
    $upload_dir = '../assets/upload/portfolio/';
    
    if (move_uploaded_file($tmp_name, $upload_dir . $filename)) {
        $insert = mysqli_query($conn, "INSERT INTO portfolio (judul, kategori, tanggal, deskripsi, gambar) VALUES ('$judul', '$kategori', '$tanggal', '$deskripsi', '$filename')");
        if ($insert) {
            header("Location: portfolio.php");
            exit;
        } else {
            $error = "Gagal menyimpan ke database.";
        }
    } else {
        $error = "Gagal mengunggah gambar.";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Tambah Portfolio - HMPSK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        select.form-control option {
            background: #0f172a;
            color: white;
        }
    </style>
</head>

<body>
    <div class="d-flex">
        <div class="sidebar">
            <h3>HMPSK</h3>
            <a href="dashboard.php">Pendaftar</a>
            <a href="portfolio.php">Portfolio</a>
            <a href="logout.php">Logout</a>
        </div>

        <div class="content">
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="cyber-card">
                            <h2 class="mb-4 text-center">Tambah Portfolio Baru</h2>
                            
                            <?php if (isset($error)) { ?>
                                <div class="alert alert-danger"><?= $error ?></div>
                            <?php } ?>

                            <form method="POST" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label class="form-label">Judul Portfolio</label>
                                    <input type="text" name="judul" class="form-control" placeholder="Masukkan judul portfolio" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Kategori</label>
                                    <select name="kategori" class="form-control" required>
                                        <option value="">-- Pilih Kategori --</option>
                                        <option value="Workshop">Workshop</option>
                                        <option value="Project">Project</option>
                                        <option value="Prestasi">Prestasi</option>
                                        <option value="Kegiatan">Kegiatan</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Tanggal</label>
                                    <input type="date" name="tanggal" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Deskripsi</label>
                                    <textarea name="deskripsi" rows="5" class="form-control" placeholder="Tuliskan deskripsi portfolio..." required></textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Gambar Portfolio</label>
                                    <input type="file" name="gambar" class="form-control" accept="image/*" required>
                                </div>

                                <div class="d-flex gap-3">
                                    <button type="submit" name="submit" class="btn-cyber flex-grow-1">
                                        Simpan Portfolio
                                    </button>
                                    <a href="portfolio.php" class="btn btn-secondary rounded-pill px-4 align-self-center py-2 text-decoration-none">
                                        Kembali
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
