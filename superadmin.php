<?php
session_start();
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Superadmin | Inventaris Barang</title>
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>
    <div class="sidebar">
        <h2 class="logo">INVENTARIS</h2>
        <ul>
            <li><a href="superadmin.php" class="active">Kelola Admin</a></li>
            <li><a href="dashboard.php">Dashboard Barang</a></li>
            <li><a href="logout.php" class="logout">Logout</a></li>
        </ul>
    </div>
    <div class="content">
        <div class="header">
            <h1>Kelola Admin & Superadmin</h1>
            <a href="tambah_admin.php" class="btn-add">+ Tambah Admin</a>
        </div>
        <div class="table-container">
            <table>
                <tr>
                    <th>NO</th>
                    <th>USERNAME</th>
                    <th>PASSWORD</th>
                    <th>ROLE</th>
                    <th>ACTION</th>
                </tr>
                <?php
                $no = 1;
                $sql = mysqli_query($conn, "SELECT * FROM users");
                while ($data = mysqli_fetch_assoc($sql)) {
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $data['username'] ?></td>
                        <td>••••••••</td>
                        <td><?= ucfirst($data['role']) ?></td>
                        <td class="actions">
                            <a class="btn edit" href="edit_admin.php?user_id=<?= $data['user_id'] ?>">Edit</a>
                            <a class="btn delete" href="delete_admin.php?user_id=<?= $data['user_id'] ?>">Hapus</a>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>

</body>

</html>