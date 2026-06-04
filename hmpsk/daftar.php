<!DOCTYPE html>
<html>
<head>

<title>Pendaftaran HMPSK</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="assets/css/style.css">

</head>

<body>

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-md-8">

<div class="cyber-card">

<h2 class="text-center mb-4">
Form Pendaftaran
</h2>

<form action="proses_daftar.php"
method="POST"
enctype="multipart/form-data">

<div class="mb-3">
<input type="text"
name="nama"
placeholder="Nama Lengkap"
class="form-control">
</div>

<div class="mb-3">
<input type="text"
name="nim"
placeholder="NIM"
class="form-control">
</div>

<div class="mb-3">
<input type="text"
name="prodi"
placeholder="Program Studi"
class="form-control">
</div>

<div class="mb-3">
<input type="number"
name="semester"
placeholder="Semester"
class="form-control">
</div>

<div class="mb-3">
<input type="email"
name="email"
placeholder="Email"
class="form-control">
</div>

<div class="mb-3">
<input type="text"
name="nohp"
placeholder="No HP"
class="form-control">
</div>

<div class="mb-3">
<textarea
name="motivasi"
placeholder="Motivasi Bergabung"
class="form-control"></textarea>
</div>

<div class="mb-3">
<input type="file"
name="foto"
class="form-control">
</div>

<button class="btn-cyber w-100">
Daftar Sekarang
</button>

</form>

</div>

</div>

</div>

</div>

</body>
</html>