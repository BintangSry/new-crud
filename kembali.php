<?php
session_start();
include 'db.php';

if(isset($_GET['id_transaksi'])){
    $sql = mysqli_query($conn, "SELECT * FROM transaksi WHERE id_transaksi = '$_GET[id_transaksi]'");
    $data = mysqli_fetch_assoc($sql);

    mysqli_query($conn, "UPDATE transaksi SET tanggal_kembali = NOW(), status = 'dikembalikan' WHERE id_transaksi = '$data[id_transaksi]'");
    mysqli_query($conn, "UPDATE barang SET tersedia = tersedia + '$data[jumlah_pinjam]' WHERE id_barang = '$data[id_barang]'");
    header('location: peminjaman.php');
}
?>