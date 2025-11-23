<?php
session_start();
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Inventaris Barang</title>
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/dashboard.css">

</head>
<body>
    <div class="sidebar">
        <h2 class="logo">INVENTARIS</h2>
        <ul>
            <li><a href="dashboard.php" class="active">Dashboard</a></li>
            <li><a href="tambah.php">Tambah Barang</a></li>
            <li><a href="peminjaman.php">Peminjaman</a></li>
            <li><a href="logout.php" class="logout">Logout</a></li>
        </ul>
    </div>
    <div class="content">
        <div class="header">
            <h1>Data Inventaris Barang</h1>
            <a href="tambah.php" class="btn-add">+ Tambah Barang</a>
        </div>
        <div class="table-container">
            <table>
                <tr>
                    <th>NO</th>
                    <th>KODE</th>
                    <th>NAMA</th>
                    <th>DESKRIPSI</th>
                    <th>JUMLAH</th>
                    <th>TERSEDIA</th>
                    <th>LOKASI</th>
                    <th>ACTION</th>
                </tr>
                <?php
                $no = 1;
                $sql = mysqli_query($conn, "SELECT * FROM barang");
                while ($data = mysqli_fetch_assoc($sql)) {
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $data['kode'] ?></td>
                        <td><?= $data['nama'] ?></td>
                        <td><?= $data['deskripsi'] ?></td>
                        <td><?= $data['jumlah'] ?></td>
                        <td><?= $data['tersedia'] ?></td>
                        <td><?= $data['lokasi'] ?></td>
                        <td class="actions">
                            <a class="btn edit" href="edit.php?id_barang=<?= $data['id_barang'] ?>">Edit</a>
                            <a class="btn delete" href="delete.php?id_barang=<?= $data['id_barang'] ?>">Hapus</a>
                            <a class="btn pinjam" href="pinjam.php?id_barang=<?= $data['id_barang'] ?>">Pinjam</a>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</body>
</html>