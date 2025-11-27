<?php
session_start();
require "koneksi.php";

$id_user = $_SESSION['id_user'];
$query = mysqli_query($koneksi, "SELECT * FROM user WHERE id_user ='$id_user'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f5f5;
        }
        .navbar-custom {
            background: #000;
        }
        .profile-card {
            max-width: 450px;
            margin: auto;
            background: #fff;
            border-radius: 14px;
            padding: 30px;
            margin-top: 70px;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom px-4">
    <a class="navbar-brand fw-bold" href="index.php">TodoList</a>

    <div class="ms-auto">
        <a href="profil.php" class="text-white me-4 fw-semibold text-decoration-none">Profil</a>
        <a href="logout.php" class="text-white me-4 fw-semibold text-decoration-none">Logout</a>
    </div>
</nav>
<div class="container">
    <div class="profile-card shadow">
        <h3 class="text-center fw-bold mb-4">Profil Saya</h3>
        <?php while($user = mysqli_fetch_assoc($query)) { ?>
            <p><strong>Nama :</strong> <?= $user['name'] ?></p>
            <p><strong>Tanggal Lahir :</strong> <?= $user['birth_date'] ?></p>
            <p><strong>Username :</strong> <?= $user['username'] ?></p>
            <p><strong>Email :</strong> <?= $user['email'] ?></p>
            <p><strong>Password :</strong> *******</p>
        <?php } ?>
        <div class="text-center mt-4">
            <a href="index.php" class="btn btn-dark px-4">Kembali</a>
        </div>
    </div>
</div>
</body>
</html>
