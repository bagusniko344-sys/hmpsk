<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

include '../config/koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM portfolio WHERE id='$id'");
$d = mysqli_fetch_array($query);

if (!$d) {
    header("Location: portfolio.php");
    exit;
}

if (isset($_POST['submit'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    $gambar = $_FILES['gambar']['name'];
    $tmp_name = $_FILES['gambar']['tmp_name'];

    if ($gambar != "") {
        // Handle new image upload
        $ext = pathinfo($gambar, PATHINFO_EXTENSION);
        $filename = time() . '_' . uniqid() . '.' . $ext;
        $upload_dir = '../assets/upload/portfolio/';
        
        if (move_uploaded_file($tmp_name, $upload_dir . $filename)) {
            // Delete old image file if it exists
            $old_image = $d['gambar'];
            if ($old_image && file_exists($upload_dir . $old_image) && !in_array($old_image, ['arduino.jpg', 'smarthome.jpg', 'juara.jpg'])) {
                unlink($upload_dir . $old_image);
            }
            
            $update = mysqli_query($conn, "UPDATE portfolio SET judul='$judul', kategori='$kategori', tanggal='$tanggal', deskripsi='$deskripsi', gambar='$filename' WHERE id='$id'");
        } else {
            $error = "Gagal mengunggah gambar baru.";
        }
    } else {
        // Keep old image
        $update = mysqli_query($conn, "UPDATE portfolio SET judul='$judul', kategori='$kategori', tanggal='$tanggal', deskripsi='$deskripsi' WHERE id='$id'");
    }

    if (isset($update) && $update) {
        header("Location: portfolio.php");
        exit;
    } else if (!isset($error)) {
        $error = "Gagal memperbarui database.";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Portfolio - HMPSK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        select.form-control option {
            background: #0f172a;
            color: white;
        }
        .current-image-preview {
            width: 150px;
            height: 90px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            margin-top: 10px;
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
                            <h2 class="mb-4 text-center">Edit Portfolio</h2>
                            
                            <?php if (isset($error)) { ?>
                                <div class="alert alert-danger"><?= $error ?></div>
                            <?php } ?>

                            <form method="POST" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label class="form-label">Judul Portfolio</label>
                                    <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($d['judul']) ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Kategori</label>
                                    <select name="kategori" class="form-control" required>
                                        <option value="Workshop" <?= $d['kategori'] == 'Workshop' ? 'selected' : '' ?>>Workshop</option>
                                        <option value="Project" <?= $d['kategori'] == 'Project' ? 'selected' : '' ?>>Project</option>
                                        <option value="Prestasi" <?= $d['kategori'] == 'Prestasi' ? 'selected' : '' ?>>Prestasi</option>
                                        <option value="Kegiatan" <?= $d['kategori'] == 'Kegiatan' ? 'selected' : '' ?>>Kegiatan</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Tanggal</label>
                                    <input type="date" name="tanggal" class="form-control" value="<?= $d['tanggal'] ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Deskripsi</label>
                                    <textarea name="deskripsi" rows="5" class="form-control" required><?= htmlspecialchars($d['deskripsi']) ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Gambar Portfolio (Biarkan kosong jika tidak ingin mengubah)</label>
                                    <input type="file" name="gambar" class="form-control" accept="image/*">
                                    <div class="mt-2">
                                        <span class="d-block text-secondary small">Gambar Saat Ini:</span>
                                        <img src="../assets/upload/portfolio/<?= htmlspecialchars($d['gambar']) ?>" alt="" class="current-image-preview">
                                    </div>
                                </div>

                                <div class="d-flex gap-3 mt-4">
                                    <button type="submit" name="submit" class="btn-cyber flex-grow-1">
                                        Simpan Perubahan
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
