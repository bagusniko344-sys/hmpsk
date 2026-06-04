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

if ($d) {
    $image = $d['gambar'];
    $upload_dir = '../assets/upload/portfolio/';
    
    // Delete image file if it exists and is not a default asset
    if ($image && file_exists($upload_dir . $image) && !in_array($image, ['arduino.jpg', 'smarthome.jpg', 'juara.jpg'])) {
        unlink($upload_dir . $image);
    }
    
    mysqli_query($conn, "DELETE FROM portfolio WHERE id='$id'");
}

header("Location: portfolio.php");
exit;
?>
