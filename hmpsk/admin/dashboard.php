<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

include '../config/koneksi.php';

$total = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT * FROM pendaftaran"
    )
);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Dashboard HMPSK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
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

<h1 class="mb-4">
Dashboard Admin
</h1>

<div class="row">

<div class="col-md-4">

<div class="stat-card">

<h2>
<?= $total ?>
</h2>

<p>
Total Pendaftar
</p>

</div>

</div>

</div>

<br>

<table class="table table-dark table-hover align-middle">

<tr>

<th>No</th>
<th>Nama</th>
<th>NIM</th>
<th>Prodi</th>
<th>Status</th>
<th>Aksi</th>

</tr>

<?php

$no=1;

$data=mysqli_query(
$conn,
"SELECT * FROM pendaftaran
ORDER BY id DESC"
);

while($d=mysqli_fetch_array($data))
{
    $status = isset($d['status']) ? $d['status'] : 'Pending';
?>

<tr>

<td><?= $no++ ?></td>

<td><?= htmlspecialchars($d['nama']) ?></td>

<td><?= htmlspecialchars($d['nim']) ?></td>

<td><?= htmlspecialchars($d['prodi']) ?></td>

<td>
    <?php
    if ($status == 'Diterima') {
        echo '<span class="badge bg-success" style="box-shadow: 0 0 10px rgba(40, 167, 69, 0.4);">Diterima</span>';
    } elseif ($status == 'Ditolak') {
        echo '<span class="badge bg-danger" style="box-shadow: 0 0 10px rgba(220, 53, 69, 0.4);">Ditolak</span>';
    } else {
        echo '<span class="badge bg-warning text-dark" style="box-shadow: 0 0 10px rgba(255, 193, 7, 0.4);">Pending</span>';
    }
    ?>
</td>

<td>
    <div class="d-flex gap-2">
        <?php if ($status == 'Pending') { ?>
            <a href="status_pendaftaran.php?id=<?= $d['id'] ?>&status=Diterima" class="btn btn-success btn-sm">
                Terima
            </a>
            <a href="status_pendaftaran.php?id=<?= $d['id'] ?>&status=Ditolak" class="btn btn-danger btn-sm">
                Tolak
            </a>
        <?php } else { ?>
            <a href="status_pendaftaran.php?id=<?= $d['id'] ?>&status=Pending" class="btn btn-secondary btn-sm">
                Reset
            </a>
        <?php } ?>
        <a href="edit.php?id=<?= $d['id']?>" class="btn btn-warning btn-sm">
            Edit
        </a>
        <a href="hapus.php?id=<?= $d['id']?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus pendaftar ini?')">
            Hapus
        </a>
    </div>
</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</div>

</body>

</html>