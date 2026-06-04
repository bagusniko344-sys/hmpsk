<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "hmpsk_db"
);

if(!$conn){
    die("Koneksi gagal");
}
?>