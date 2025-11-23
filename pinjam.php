<?php
session_start();
include 'db.php';

$sql = mysqli_query($conn, "SELECT * FROM barang WHERE id_barang = '$_GET[id_barang]'");
$data = mysqli_fetch_assoc($sql);

if(isset($_POST['pinjam'])){
    if($_POST['jumlah_pinjam'] <= $data['tersedia']){
        mysqli_query($conn, "INSERT INTO transaksi(id_barang, nama_peminjam, jumlah_pinjam, status)
        VALUES ('$_POST[id_barang]', '$_POST[nama_peminjam]', '$_POST[jumlah_pinjam]', 'dipinjam') 
        ");
        mysqli_query($conn, "UPDATE barang SET tersedia = tersedia - '$_POST[jumlah_pinjam]' WHERE id_barang = '$_POST[id_barang]'");
        header('location: dashboard.php');
    }else{
        echo '<script>alert("Jumlah pinjaman tidak boleh lebih dari jumlah tersedia");</script>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjam | Inventaris Barang</title>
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
        <h2>Pinjam Barang</h2>
        <div class="form-container">
            <form action="pinjam.php?id_barang=<?= $data['id_barang'] ?>" method="post">
                <input type="hidden" name="id_barang" value="<?= $data['id_barang'] ?>">
                <input type="text" name="nama_peminjam" placeholder="Masukkan Nama Peminjam" required>
                <input type="number" name="jumlah_pinjam" placeholder="Masukan Jumlah Pinjaman" required>
                <button type="submit" name="pinjam" class="btn-submit">Pinjam</button>
                <a href="dashboard.php" class="btn-back">Kembali</a>
            </form>
        </div>
    </div>
</body>
</html>