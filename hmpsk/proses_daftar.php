<?php

include 'config/koneksi.php';

$nama = $_POST['nama'];
$nim = $_POST['nim'];
$prodi = $_POST['prodi'];
$semester = $_POST['semester'];
$email = $_POST['email'];
$nohp = $_POST['nohp'];
$motivasi = $_POST['motivasi'];

$foto = $_FILES['foto']['name'];

move_uploaded_file(
$_FILES['foto']['tmp_name'],
'assets/upload/'.$foto
);

mysqli_query($conn,"
INSERT INTO pendaftaran
(
nama,
nim,
prodi,
semester,
email,
nohp,
motivasi,
foto
)

VALUES
(
'$nama',
'$nim',
'$prodi',
'$semester',
'$email',
'$nohp',
'$motivasi',
'$foto'
)
");

header("Location:index.php");