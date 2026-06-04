<?php
session_start();
include '../config/koneksi.php';

if(isset($_POST['login']))
{
    $username=$_POST['username'];
    $password=md5($_POST['password']);

    $cek=mysqli_query(
    $conn,
    "SELECT * FROM admin
    WHERE username='$username'
    AND password='$password'"
    );

    if(mysqli_num_rows($cek)>0)
    {
        $_SESSION['login']=true;
        header("Location:dashboard.php");
    }
    else
    {
        echo "<script>
        alert('Login gagal');
        </script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="../assets/css/style.css">

</head>

<body>

<div class="container">

<div class="row justify-content-center mt-5">

<div class="col-md-5">

<div class="cyber-card">

<h2 class="text-center mb-4">
ADMIN LOGIN
</h2>

<form method="POST">

<input
type="text"
name="username"
placeholder="Username"
class="form-control mb-3">

<input
type="password"
name="password"
placeholder="Password"
class="form-control mb-3">

<button
name="login"
class="btn-cyber w-100">

Masuk

</button>

</form>

</div>

</div>

</div>

</div>

</body>
</html>