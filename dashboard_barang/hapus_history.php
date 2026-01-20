<?php
session_start();
include 'koneksi.php';

// cek login
if (!isset($_SESSION['admin'])) {
    header("Location: loginadmin.php");
    exit;
}

$id = $_GET['id'];
$id_barang = $_GET['id_barang'];

// hapus history
$conn->query("DELETE FROM history WHERE id=$id");

// kembali ke halaman history barang
header("Location: history.php?id=$id_barang");
exit;
?>
