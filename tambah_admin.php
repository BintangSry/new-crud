<?php
session_start();
include 'db.php';

if(isset($_POST['tambah'])){
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    mysqli_query($conn, "INSERT INTO  users(username, password, role)
    VALUES ('$_POST[username]', '$password', '$_POST[role]')
    ");
    header('location: superadmin.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Admin | Inventaris Barang</title>
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/tambah.css">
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
        <h2>Tambah Admin</h2>
        <div class="form-container">
            <form action="tambah_admin.php" method="post">
                <input type="text" name="username" placeholder="Masukkan Username" required>
                <input type="text" name="password" placeholder="Masukkan Password" required>
                <select name="role">
                    <option>Pilih Role</option>
                    <option value="admin">Admin</option>
                    <option value="superadmin">Superadmin</option>
                </select>
                <button type="submit" name="tambah" class="btn-submit">Tambah</button>
                <a href="superadmin.php" class="btn-back">Kembali</a>
            </form>
        </div>
    </div>
</body>
</html>