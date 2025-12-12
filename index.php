<?php
session_start();
require "koneksi.php";

if(!isset($_SESSION['id_user'])){
    header("Location: login.php");
    exit();
}

if(isset($_GET['category']) && $_GET['category'] != ""){
    $kategori_id = $_GET['category'];
    $query = mysqli_query($koneksi, "SELECT t.*, c.category AS nama_kategori
        FROM todo t
        LEFT JOIN category c ON t.id_category = c.id_category
        WHERE t.id_category = '$kategori_id'
        ORDER BY t.id_todo DESC");
} else {
    $query = mysqli_query($koneksi, "SELECT t.*, c.category AS nama_kategori
        FROM todo t
        LEFT JOIN category c ON t.id_category = c.id_category
        ORDER BY t.id_todo DESC");
}

$categori = mysqli_query($koneksi, "SELECT * FROM category");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TodoList</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f5f5f5;
        }
        .navbar-custom {
            background: #000;
        }
        .todo-card {
            border-radius: 14px;
            padding: 20px;
        }
        .todo-card.dark {
            background: #000;
            color: #868686ff;
        }
        .todo-card.light {
            background: #fff;
            border: 1px solid #ddd;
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

<div class="container text-center mt-4">
    <h2 class="fw-bold">TodoList Saya</h2>
    <form method="GET" class="d-flex justify-content-center gap-3 mt-3">
        <label class="fw-semibold mt-2">Filter Kategori</label>
        <select name="category" class="form-select w-auto" onchange="this.form.submit()">
            <option value="">Semua</option>
            <?php while($k = mysqli_fetch_assoc($categori)) { ?>
                <option value="<?= $k['id_category']; ?>"
                <?= isset($_GET['category']) && $_GET['category'] == $k['id_category'] ? 'selected' : '' ?>>
                <?= $k['category']; ?>
            </option>
            <?php } ?>
        </select>
    </form>
    <button class="btn btn-secondary mt-3" onclick="window.print()">🖨 Print</button>
    <a href="tambah.php" class="btn btn-success mt-3 px-3">(+) Tambah</a>
</div>


<div class="container mt-5">
    <div class="row g-4">
        <?php while ($todo = mysqli_fetch_assoc($query)) { ?>
        <div class="col-md-4">
            <div class="todo-card <?= $todo['status'] == 'Done' ? 'dark' : 'light' ?> shadow">
                <h5 class="fw-bold <?= $todo['status'] == 'Done' ? 'text-decoration-line-through' : 'light' ?>"><?= $todo['title']; ?></h5>

                <small style="<?= $todo['status'] == 'Done' ? 'text-decoration:line-through' : 'light' ?>"><?= $todo['description']; ?></small>
                <p class="mt-3 mb-1 <?= $todo['status'] == 'Done' ? 'text-decoration-line-through' : 'light' ?>"><strong>Kategori :</strong> <?= $todo['nama_kategori']; ?></p>
                <p class="mb-3 <?= $todo['status'] == 'Done' ? 'text-decoration-line-through' : 'light' ?>"><strong>Status :</strong> <?= $todo['status']; ?></p>

                <a href="edit.php?id_todo=<?= $todo['id_todo']; ?>" class="btn btn-primary btn-sm me-1">Edit</a>
                <a href="hapus.php?id_todo=<?= $todo['id_todo']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?');">Hapus</a>
            </div>
        </div>
        <?php } ?>
    </div>
</div>
<script src="bootstrap/js/bootstrap.bundle.min.js"></script>

</body>

</html>
