<?php
// koneksi
include "koneksi.php";

// Ambil ID dokumen dari URL
$id = intval($_GET['id'] ?? 0);

// Cek database
$stmt = $conn->prepare("SELECT file_path, nama_dokumen FROM arsip_dokumen WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $filePath = $row['file_path']; // contoh: uploads/1/slot_1_test.pdf
    $namaDokumen = $row['nama_dokumen'];

    if (file_exists($filePath)) {
        // Tentukan MIME type
        $mime = mime_content_type($filePath);
        header("Content-Type: $mime");
        header("Content-Disposition: inline; filename=\"" . basename($filePath) . "\"");
        readfile($filePath);
        exit;
    } else {
        echo "File tidak ditemukan.";
    }
} else {
    echo "Dokumen tidak ditemukan di database.";
}
?>
