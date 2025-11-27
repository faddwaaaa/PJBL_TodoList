<?php
session_start();
require "koneksi.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}

$id_todo = $_GET['id_todo'];

$query = mysqli_query($koneksi, "SELECT * FROM todo WHERE id_todo = '$id_todo'");
$todo = mysqli_fetch_assoc($query);

$category = mysqli_query($koneksi, "SELECT * FROM category");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit TodoList</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .form-container {
            max-width: 500px;
            margin: auto;
            padding: 25px;
            border-radius: 12px;
            background: #fff;
        }
        .navbar-custom {
            background: #000;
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
<div class="container mt-5">
    <div class="form-container shadow">
        <h3 class="fw-bold text-center mb-4">Edit TodoList</h3>
        <form action="proses_edit.php" method="POST">
            <input type="hidden" name="id_todo" value="<?= $todo['id_todo']; ?>">

            <label class="fw-semibold">Judul</label>
            <input type="text" name="title" value="<?= $todo['title']; ?>" class="form-control mb-3 required">

            <label class="fw-semibold">Deskripsi</label>
            <textarea name="description" rows="4" class="form-control mb-3" required><?= $todo['description']; ?></textarea>

            <label class="fw-semibold">Kategori</label>
            <select name="id_category" class="form-select mb-3" required>
                <?php while($k = mysqli_fetch_assoc($category)) { ?>
                    <option value="<?= $k['id_category']; ?>"
                        <?= $todo['id_category'] == $k['id_category'] ? 'selected' : '' ?>>
                        <?= $k['category']; ?>
                    </option>
                <?php } ?>
            </select>

            <label class="fw-semibold">Status</label>
            <select name="status" class="form-select mb-4" required>
                <option value="Pending" <?= $todo['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                <option value="Done" <?= $todo['status'] == 'Done' ? 'selected' : '' ?>>Done</option>
            </select>

            <div class="d-flex justify-content-center">
                <button type="submit" class="btn btn-primary w-100">Simpan</button>
            </div>

        </form>
    </div>
</div>
</body>
</html>