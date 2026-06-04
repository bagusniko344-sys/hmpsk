<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

include '../config/koneksi.php';
?>

<!DOCTYPE html>
<html>

<head>
    <title>Kelola Portfolio - HMPSK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .portfolio-thumb {
            width: 80px;
            height: 50px;
            object-fit: cover;
            border-radius: 5px;
            border: 1px solid rgba(255, 255, 255, 0.1);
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
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1>Kelola Portfolio</h1>
                    <a href="portfolio_tambah.php" class="btn-cyber text-decoration-none">
                        + Tambah Portfolio
                    </a>
                </div>

                <table class="table table-dark table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $data = mysqli_query($conn, "SELECT * FROM portfolio ORDER BY id DESC");
                        while ($d = mysqli_fetch_array($data)) {
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <img src="../assets/upload/portfolio/<?= htmlspecialchars($d['gambar']) ?>" alt="" class="portfolio-thumb">
                                </td>
                                <td><?= htmlspecialchars($d['judul']) ?></td>
                                <td>
                                    <span class="badge bg-info text-dark"><?= htmlspecialchars($d['kategori']) ?></span>
                                </td>
                                <td><?= date('d M Y', strtotime($d['tanggal'])) ?></td>
                                <td>
                                    <a href="portfolio_edit.php?id=<?= $d['id'] ?>" class="btn btn-warning btn-sm me-2">
                                        Edit
                                    </a>
                                    <a href="portfolio_hapus.php?id=<?= $d['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus portfolio ini?')">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>
