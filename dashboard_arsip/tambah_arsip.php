<?php
include "koneksi.php";
$judul = $_POST['judul'] ?? '';
$slot = $_POST['slot'] ?? 0;
if ($judul && $slot > 0) {
    $stmt = $conn->prepare("INSERT INTO arsip_kategori (judul_arsip, jumlah_slot) VALUES (?, ?)");
    $stmt->bind_param("si", $judul, $slot);
    if ($stmt->execute()) {
        echo "Arsip berhasil ditambahkan";
    } else {
        echo "Gagal menambah arsip";
    }
} else {
    echo "Data tidak valid";
}
