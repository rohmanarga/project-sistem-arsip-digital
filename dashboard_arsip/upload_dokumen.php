<?php
include "koneksi.php";

$kategoriId = intval($_POST['kategori_id'] ?? 0);
$slot = intval($_POST['slot'] ?? 0);

// Cek file
if (!isset($_FILES['file']) || $_FILES['file']['error'] != 0) {
    echo "Gagal: File tidak ada atau error.";
    exit;
}

// Buat folder upload
$uploadDir = "uploads/$kategoriId/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$fileName = "slot_" . $slot . "_" . basename($_FILES['file']['name']);
$filePath = $uploadDir . $fileName;

if (move_uploaded_file($_FILES['file']['tmp_name'], $filePath)) {
    // Simpan / update di DB
    $check = $conn->prepare("SELECT id FROM arsip_dokumen WHERE kategori_id = ? AND nama_dokumen = ?");
    $namaDokumen = "Dokumen " . $slot;
    $check->bind_param("is", $kategoriId, $namaDokumen);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        // Update
        $stmt = $conn->prepare("UPDATE arsip_dokumen SET file_path = ?, tanggal_upload = NOW() WHERE kategori_id = ? AND nama_dokumen = ?");
        $stmt->bind_param("sis", $filePath, $kategoriId, $namaDokumen);
        $stmt->execute();
    } else {
        // Insert
        $stmt = $conn->prepare("INSERT INTO arsip_dokumen (kategori_id, nama_dokumen, file_path, tanggal_upload) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("iss", $kategoriId, $namaDokumen, $filePath);
        $stmt->execute();
    }

    echo "Berhasil upload dokumen.";
} else {
    echo "Gagal upload file.";
}
