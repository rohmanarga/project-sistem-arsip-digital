<?php
include "koneksi.php";
$kategori_id = $_POST['kategori_id'];
$slot = $_POST['slot'];
$nama = $_POST['nama'];

// Cek apakah sudah ada dokumen untuk slot ini
$cek = $conn->query("SELECT id FROM arsip_dokumen WHERE kategori_id=$kategori_id AND slot=$slot");
if ($cek->num_rows > 0) {
    $conn->query("UPDATE arsip_dokumen SET nama_dokumen='". $conn->real_escape_string($nama) ."' 
                  WHERE kategori_id=$kategori_id AND slot=$slot");
} else {
    $conn->query("INSERT INTO arsip_dokumen (kategori_id, slot, nama_dokumen) 
                  VALUES ($kategori_id, $slot, '". $conn->real_escape_string($nama) ."')");
}

echo "Nama dokumen berhasil disimpan.";
?>
