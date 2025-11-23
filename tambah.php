<?php
session_start();
include 'db.php';

if (isset($_POST['tambah'])) {
    mysqli_query($conn, "INSERT INTO barang(
        kode, nama, deskripsi, jumlah, tersedia, lokasi
    )
    VALUES(
        '$_POST[kode]',
        '$_POST[nama]',
        '$_POST[deskripsi]',
        '$_POST[jumlah]',
        '$_POST[tersedia]',
        '$_POST[lokasi]'
    )");

    header('location: dashboard.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang | Inventaris Barang</title>
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/tambah.css">
</head>
<body>
    <div class="sidebar">
        <h2 class="logo">INVENTARIS</h2>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="tambah.php" class="active">Tambah Barang</a></li>
            <li><a href="peminjaman.php">Peminjaman</a></li>
            <li><a href="logout.php" class="logout">Logout</a></li>
        </ul>
    </div>
    <div class="content">
        <h1>Tambah Barang</h1>
        <div class="form-container">
            <form action="tambah.php" method="post">
                <input type="text" name="kode" placeholder="Kode Barang" required>
                <input type="text" name="nama" placeholder="Nama Barang" required>
                <textarea name="deskripsi" placeholder="Deskripsi Barang" required></textarea>
                <input type="number" name="jumlah" placeholder="Jumlah Barang" required>
                <input type="number" name="tersedia" placeholder="Jumlah Tersedia" required>
                <input type="text" name="lokasi" placeholder="Lokasi Barang" required>
                <button type="submit" name="tambah" class="btn-submit">Tambah</button>
                <a href="dashboard.php" class="btn-back">Kembali</a>
            </form>
        </div>
    </div>
</body>
</html>