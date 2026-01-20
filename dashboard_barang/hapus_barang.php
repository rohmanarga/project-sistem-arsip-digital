<?php
include 'koneksi.php';
$id = $_GET['id'];
$conn->query("DELETE FROM barang WHERE id=$id");
header("Location: dashboard barang.php");
exit;
?>
