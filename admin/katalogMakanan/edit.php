<?php
session_start();
include '../../config/config.php';

// Cek login admin
if (!isset($_SESSION['admin'])) { 
    header("Location: ../login.php"); 
    exit; 
}

// Ambil ID dari URL
$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM produk WHERE id = $id");
$data = mysqli_fetch_assoc($query);

// Jika ID tidak ditemukan
if (mysqli_num_rows($query) < 1) {
    die("Data tidak ditemukan...");
}

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    
    // Cek apakah admin mengupload gambar baru
    if ($_FILES['gambar']['name'] != "") {
        $gambar_baru = $_FILES['gambar']['name'];
        $target = "../../assets/img/" . basename($gambar_baru);
        
        // Hapus gambar lama agar folder tidak penuh
        if (file_exists("../../assets/img/" . $data['gambar'])) {
            unlink("../../assets/img/" . $data['gambar']);
        }
        
        // Upload gambar baru
        move_uploaded_file($_FILES['gambar']['tmp_name'], $target);
        $sql = "UPDATE produk SET nama='$nama', harga='$harga', gambar='$gambar_baru' WHERE id=$id";
    } else {
        // Jika tidak upload gambar baru, gunakan nama gambar lama
        $sql = "UPDATE produk SET nama='$nama', harga='$harga' WHERE id=$id";
    }

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Data berhasil diupdate!'); window.location='index.php';</script>";
    } else {
        echo "Gagal mengupdate data.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Makanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card mx-auto" style="max-width: 500px;">
            <div class="card-body">
                <h4 class="card-title">Edit Menu Makanan</h4>
                <hr>
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label>Nama Makanan</label>
                        <input type="text" name="nama" class="form-control" value="<?= $data['nama']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" value="<?= $data['harga']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Gambar Saat Ini</label><br>
                        <img src="../../assets/img/<?= $data['gambar']; ?>" width="100" class="mb-2 img-thumbnail">
                        <br>
                        <label>Ganti Gambar (Kosongkan jika tidak ingin ganti)</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                    </div>
                    <div class="d-flex justify-content-between">
                        <button type="submit" name="update" class="btn btn-primary">Update Data</button>
                        <a href="index.php" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>