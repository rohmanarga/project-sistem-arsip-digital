<?php
include "koneksi.php";

$id   = intval($_POST['id'] ?? 0);
$nama = trim($_POST['nama_dokumen'] ?? "");

if ($id && $nama !== "") {
    $stmt = $conn->prepare("UPDATE arsip_dokumen SET nama_dokumen=? WHERE id=?");
    $stmt->bind_param("si", $nama, $id);

    if ($stmt->execute()) {
        echo "Nama dokumen berhasil diubah!";
    } else {
        echo "Gagal update dokumen.";
    }
} else {
    echo "Data tidak lengkap.";
}
?>
