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

if ($d) {
    $foto = $d['foto'];
    $upload_dir = '../assets/upload/';
    
    // Delete photo file if it exists
    if ($foto && file_exists($upload_dir . $foto)) {
        unlink($upload_dir . $foto);
    }
    
    mysqli_query($conn, "DELETE FROM pendaftaran WHERE id='$id'");
}

header("Location: dashboard.php");
exit;
?>
