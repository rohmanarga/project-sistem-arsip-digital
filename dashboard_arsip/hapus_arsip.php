<?php
include "koneksi.php";
$id = $_POST['id'] ?? 0;
if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM arsip_kategori WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo "Arsip berhasil dihapus";
    } else {
        echo "Gagal menghapus arsip";
    }
}
