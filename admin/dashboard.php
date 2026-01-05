<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-danger px-3">
        <a class="navbar-brand" href="#">Panel Admin</a>
        <div class="ms-auto">
            <a href="infoUser.php" class="btn btn-light btn-sm">Kelola User</a>
            <a href="katalogMakanan/index.php" class="btn btn-light btn-sm">Kelola Makanan</a>
            <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </nav>
    <div class="container mt-5 text-center">
        <div class="p-5 mb-4 bg-light rounded-3 shadow-sm">
            <h1>Selamat Datang Admin, <?php echo $_SESSION['admin']; ?>!</h1>
            <p>Gunakan menu navigasi untuk melihat data pengguna.</p>
        </div>
    </div>
</body>
</html>