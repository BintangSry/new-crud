<?php
session_start();
include 'db.php';

$sql = mysqli_query($conn, "SELECT * FROM users WHERE user_id = '$_GET[user_id]'");
$data = mysqli_fetch_assoc($sql);

if(isset($_POST['edit'])){
    mysqli_query($conn, "UPDATE users SET
        username = '$_POST[username]',
        password = '$_POST[password]',
        role = '$_POST[role]'
    WHERE user_id = '$_POST[user_id]'
    ");
    header('location: superadmin.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Admin | Inventaris Barang</title>
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/edit.css">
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
        <h2>Edit Admin</h2>
        <div class="form-container">
            <form action="edit_admin.php" method="post">
                <input type="hidde" name="user_id" value="<?= $data['user_id'] ?>">
                <input type="text" name="username" value="<?= $data['username'] ?>" required>
                <input type="text" name="password" value="<?= $data['password'] ?>" required>
                <select name="role">
                    <option>Pilih Role</option>
                    <option value="admin" <?= $data['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                    <option value="superadmin" <?= $data['role'] == 'superadmin' ? 'selected' : '' ?>>Superadmin</option>
                </select>
                <button type="submit" name="edit" class="btn-submit">Edit</button>
                <a href="superadmin.php" class="btn-back">Kembali</a>
            </form>
        </div>
    </div>
</body>
</html>