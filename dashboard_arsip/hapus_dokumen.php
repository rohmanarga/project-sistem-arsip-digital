<?php
include "koneksi.php";

$id = intval($_POST['id'] ?? 0);
$kategoriId = intval($_POST['kategori_id'] ?? 0);

if ($id && $kategoriId) {
    // Ambil file_path dulu
    $stmt = $conn->prepare("SELECT file_path FROM arsip_dokumen WHERE id=? AND kategori_id=?");
    $stmt->bind_param("ii", $id, $kategoriId);
    $stmt->execute();
    $result = $stmt->get_result();
    $dok = $result->fetch_assoc();

    if ($dok) {
        // Hapus file fisik kalau ada
        if (!empty($dok['file_path']) && file_exists($dok['file_path'])) {
            unlink($dok['file_path']);
        }

        // Hapus row dari database
        $del = $conn->prepare("DELETE FROM arsip_dokumen WHERE id=? AND kategori_id=?");
        $del->bind_param("ii", $id, $kategoriId);
        if ($del->execute()) {
            echo "Dokumen berhasil dihapus.";
        } else {
            echo "Gagal menghapus dokumen dari database.";
        }
    } else {
        echo "Dokumen tidak ditemukan.";
    }
} else {
    echo "Data tidak lengkap.";
}
?>
