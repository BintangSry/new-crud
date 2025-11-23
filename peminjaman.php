<?php
session_start();
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pinjaman | Inventaris Barang</title>
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>
    <div class="sidebar">
        <h2 class="logo">INVENTARIS</h2>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="tambah.php">Tambah Barang</a></li>
            <li><a href="peminjaman.php" class="active">Peminjaman</a></li>
            <li><a href="logout.php" class="logout">Logout</a></li>
        </ul>
    </div>
    <div class="content">
        <div class="header">
            <h1>Data Peminjam Barang</h1>
        </div>
        <div class="table-container">
            <table>
                <tr>
                    <th>No</th>
                    <th>Id Barang</th>
                    <th>Nama Peminjam</th>
                    <th>Jumlah Pinjam</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                <?php
                    $no = 1;
                    $sql = mysqli_query($conn, "SELECT * FROM transaksi");
                    while($data = mysqli_fetch_assoc($sql)){
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $data['id_barang'] ?></td>
                    <td><?= $data['nama_peminjam'] ?></td>
                    <td><?= $data['jumlah_pinjam'] ?></td>
                    <td><?= $data['tanggal_pinjam'] ?></td>
                    <td><?= $data['tanggal_kembali'] ?></td>
                    <td><?= $data['status'] ?></td>
                    <td>
                        <?php if ($data['status'] == 'dikembalikan') : ?>
                            <span class="btn edit">Dikembalikan</span>
                        <?php else : ?>
                            <a class="btn pinjam" href="kembali.php?id_transaksi=<?= $data['id_transaksi'] ?>"
                            onclick="return confirm('Yakin ingin mengembalikan barang ini?')">
                            Kembalikan
                            </a>
                        <?php endif; ?>
                    </td>
        
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</body>
</html>