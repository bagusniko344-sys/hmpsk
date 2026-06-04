<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

include '../config/koneksi.php';

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $status = mysqli_real_escape_string($conn, $_GET['status']);

    // Validate status values to prevent arbitrary database updates
    if (in_array($status, ['Diterima', 'Ditolak', 'Pending'])) {
        mysqli_query($conn, "UPDATE pendaftaran SET status='$status' WHERE id='$id'");
    }
}

header("Location: dashboard.php");
exit;
?>
