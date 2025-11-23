<?php
session_start();
include 'db.php';
$sql = mysqli_query($conn, "SELECT * FROM barang WHERE id_barang = '$_GET[id_barang]'");
$data = mysqli_fetch_assoc($sql);

if (isset($_POST['edit'])) {
    mysqli_query($conn, "UPDATE barang SET
        kode = '$_POST[kode]',
        nama = '$_POST[nama]',
        deskripsi = '$_POST[deskripsi]',
        jumlah = '$_POST[jumlah]',
        tersedia = '$_POST[tersedia]',
        lokasi = '$_POST[lokasi]'
    WHERE id_barang = '$_POST[id_barang]'");

    header('location: dashboard.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang | Inventaris Barang</title>
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/edit.css">
</head>

<body>
    <div class="sidebar">
        <h2 class="logo">INVENTARIS</h2>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="tambah.php">Tambah Barang</a></li>
            <li><a href="peminjaman.php">Peminjaman</a></li>
            <li><a href="logout.php" class="logout">Logout</a></li>
        </ul>
    </div>
    <div class="content">
        <h1>Edit Barang</h1>
        <div class="form-container">
            <form action="edit.php" method="post">
                <input type="hidden" name="id_barang" value="<?= $data['id_barang'] ?>">
                <input type="text" name="kode" value="<?= $data['kode'] ?>" required>
                <input type="text" name="nama" value="<?= $data['nama'] ?>" required>
                <textarea name="deskripsi" required><?= $data['deskripsi'] ?></textarea>
                <input type="number" name="jumlah" value="<?= $data['jumlah'] ?>" required>
                <input type="number" name="tersedia" value="<?= $data['tersedia'] ?>" required>
                <input type="text" name="lokasi" value="<?= $data['lokasi'] ?>" required>
                <button type="submit" name="edit" class="btn-submit">Simpan Perubahan</button>
                <a href="dashboard.php" class="btn-back">Kembali</a>
            </form>
        </div>
    </div>
</body>
</html>