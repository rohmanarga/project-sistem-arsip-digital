<?php
include "koneksi.php";

if (isset($_POST['id']) && isset($_POST['slot'])) {
    $id = intval($_POST['id']);
    $slot = intval($_POST['slot']);

    if ($slot <= 0) {
        echo "Jumlah slot tidak boleh kurang dari 1";
        exit;
    }

    // Update jumlah slot
    $sql = "UPDATE arsip_kategori SET jumlah_slot = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $slot, $id);

    if ($stmt->execute()) {
        echo "Jumlah slot berhasil diperbarui!";
    } else {
        echo "Gagal memperbarui slot: " . $conn->error;
    }

    $stmt->close();
} else {
    echo "Data tidak lengkap!";
}
?>
