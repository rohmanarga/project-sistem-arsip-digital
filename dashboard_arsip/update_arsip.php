<?php
include "koneksi.php";

$id = $_POST['id'] ?? 0;
$judul = $_POST['judul'] ?? '';
$slot = $_POST['slot'] ?? 0;

if ($id && $judul && $slot > 0) {
    $stmt = $conn->prepare("UPDATE arsip_kategori SET judul_arsip = ?, jumlah_slot = ? WHERE id = ?");
    $stmt->bind_param("sii", $judul, $slot, $id);
    if ($stmt->execute()) {
        echo "Arsip berhasil diperbarui!";
    } else {
        echo "Gagal update arsip!";
    }
} else {
    echo "Data tidak valid!";
}
?>
