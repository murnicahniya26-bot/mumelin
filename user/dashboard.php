<?php
session_start();
include '../config/config.php';
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }

$result = mysqli_query($conn, "SELECT * FROM produk");
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard - Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-primary px-3">
        <span class="navbar-brand">Kantin Online - Hello, <?= $_SESSION['user']; ?></span>
        <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </nav>

    <div class="container mt-5">
        <h2 class="text-center mb-4">Daftar Menu Makanan</h2>
        <div class="row">
            <?php while($p = mysqli_fetch_assoc($result)): ?>
            <div class="col-md-3 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="../assets/img/<?= $p['gambar']; ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title"><?= $p['nama']; ?></h5>
                        <p class="card-text text-success fw-bold">Rp <?= number_format($p['harga'], 0, ',', '.'); ?></p>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>