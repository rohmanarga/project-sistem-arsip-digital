<?php
include 'koneksi.php';
$id = $_GET['id'];
$conn->query("DELETE FROM barang_produksi WHERE id=$id");
header("Location: dashboard_barang_produksi.php");
exit;
?>
