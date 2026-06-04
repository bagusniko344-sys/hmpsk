<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

include '../config/koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM pendaftaran WHERE id='$id'");
$d = mysqli_fetch_array($query);

if (!$d) {
    header("Location: dashboard.php");
    exit;
}

if (isset($_POST['submit'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $nim = mysqli_real_escape_string($conn, $_POST['nim']);
    $prodi = mysqli_real_escape_string($conn, $_POST['prodi']);
    $semester = mysqli_real_escape_string($conn, $_POST['semester']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $nohp = mysqli_real_escape_string($conn, $_POST['nohp']);
    $motivasi = mysqli_real_escape_string($conn, $_POST['motivasi']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $foto = $_FILES['foto']['name'];
    $tmp_name = $_FILES['foto']['tmp_name'];

    if ($foto != "") {
        // Handle new photo upload
        $ext = pathinfo($foto, PATHINFO_EXTENSION);
        $filename = time() . '_' . uniqid() . '.' . $ext;
        $upload_dir = '../assets/upload/';
        
        if (move_uploaded_file($tmp_name, $upload_dir . $filename)) {
            // Delete old photo file if it exists
            $old_foto = $d['foto'];
            if ($old_foto && file_exists($upload_dir . $old_foto)) {
                unlink($upload_dir . $old_foto);
            }
            
            $update = mysqli_query($conn, "UPDATE pendaftaran SET nama='$nama', nim='$nim', prodi='$prodi', semester='$semester', email='$email', nohp='$nohp', motivasi='$motivasi', foto='$filename', status='$status' WHERE id='$id'");
        } else {
            $error = "Gagal mengunggah foto baru.";
        }
    } else {
        // Keep old photo
        $update = mysqli_query($conn, "UPDATE pendaftaran SET nama='$nama', nim='$nim', prodi='$prodi', semester='$semester', email='$email', nohp='$nohp', motivasi='$motivasi', status='$status' WHERE id='$id'");
    }

    if (isset($update) && $update) {
        header("Location: dashboard.php");
        exit;
    } else if (!isset($error)) {
        $error = "Gagal memperbarui data pendaftaran.";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Pendaftar - HMPSK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .current-photo-preview {
            width: 120px;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            margin-top: 10px;
        }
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
                            <h2 class="mb-4 text-center">Edit Data Pendaftar</h2>
                            
                            <?php if (isset($error)) { ?>
                                <div class="alert alert-danger"><?= $error ?></div>
                            <?php } ?>

                            <form method="POST" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Nama Lengkap</label>
                                        <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($d['nama']) ?>" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">NIM</label>
                                        <input type="text" name="nim" class="form-control" value="<?= htmlspecialchars($d['nim']) ?>" required>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Program Studi</label>
                                        <input type="text" name="prodi" class="form-control" value="<?= htmlspecialchars($d['prodi']) ?>" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Semester</label>
                                        <input type="number" name="semester" class="form-control" value="<?= htmlspecialchars($d['semester']) ?>" required>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($d['email']) ?>" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">No HP</label>
                                        <input type="text" name="nohp" class="form-control" value="<?= htmlspecialchars($d['nohp']) ?>" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Motivasi Bergabung</label>
                                    <textarea name="motivasi" rows="4" class="form-control" required><?= htmlspecialchars($d['motivasi']) ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Status Pendaftaran</label>
                                    <select name="status" class="form-control" required>
                                        <option value="Pending" <?= $d['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="Diterima" <?= $d['status'] == 'Diterima' ? 'selected' : '' ?>>Diterima (Lolos)</option>
                                        <option value="Ditolak" <?= $d['status'] == 'Ditolak' ? 'selected' : '' ?>>Ditolak (Tidak Lolos)</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Foto (Biarkan kosong jika tidak ingin mengubah)</label>
                                    <input type="file" name="foto" class="form-control" accept="image/*">
                                    <div class="mt-2">
                                        <span class="d-block text-secondary small">Foto Saat Ini:</span>
                                        <?php if ($d['foto']) { ?>
                                            <img src="../assets/upload/<?= htmlspecialchars($d['foto']) ?>" alt="" class="current-photo-preview">
                                        <?php } else { ?>
                                            <span class="text-warning">Tidak ada foto</span>
                                        <?php } ?>
                                    </div>
                                </div>

                                <div class="d-flex gap-3 mt-4">
                                    <button type="submit" name="submit" class="btn-cyber flex-grow-1">
                                        Simpan Perubahan
                                    </button>
                                    <a href="dashboard.php" class="btn btn-secondary rounded-pill px-4 align-self-center py-2 text-decoration-none">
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
