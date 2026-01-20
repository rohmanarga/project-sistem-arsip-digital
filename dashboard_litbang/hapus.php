<?php
include "koneksi.php";

$id = $_GET['id'];

// Hapus file gambar
$result = $conn->query("SELECT gambar FROM tb_riset WHERE id=$id");
$row = $result->fetch_assoc();
if ($row['gambar'] && file_exists("uploads/".$row['gambar'])) {
    unlink("uploads/".$row['gambar']);
}

// Hapus data
$conn->query("DELETE FROM tb_riset WHERE id=$id");

header("Location: dashboard_admin_litbang.php");
?>
