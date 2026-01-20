<?php
include "koneksi.php";

$kategoriId = intval($_POST['kategori_id'] ?? 0);

// Ambil info kategori
$sqlKategori = "SELECT id as kategori_id, judul_arsip, jumlah_slot 
                FROM arsip_kategori 
                WHERE id = $kategoriId";
$resKategori = $conn->query($sqlKategori);
$kategori = $resKategori->fetch_assoc();

if (!$kategori) {
    echo json_encode(["error" => "Kategori tidak ditemukan"]);
    exit;
}

// Ambil semua dokumen yang ada di kategori ini
$sqlDokumen = "SELECT id, nama_dokumen, file_path 
               FROM arsip_dokumen 
               WHERE kategori_id = $kategoriId
               ORDER BY id ASC";
$resDokumen = $conn->query($sqlDokumen);

$dokumenList = [];
while ($row = $resDokumen->fetch_assoc()) {
    $dokumenList[] = $row;
}

// Siapkan array slot
$slots = [];
for ($i = 1; $i <= $kategori['jumlah_slot']; $i++) {
    if (isset($dokumenList[$i-1])) {
        $slots[] = [
            "nomor" => $i,
            "id" => $dokumenList[$i-1]['id'], // penting utk rename
            "nama_dokumen" => $dokumenList[$i-1]['nama_dokumen'] ?: "Dokumen $i",
            "ada_file" => !empty($dokumenList[$i-1]['file_path']),
            "file_path" => $dokumenList[$i-1]['file_path']
        ];
    } else {
        $slots[] = [
            "nomor" => $i,
            "id" => null,
            "nama_dokumen" => "Dokumen $i",
            "ada_file" => false,
            "file_path" => null
        ];
    }
}

header('Content-Type: application/json');
echo json_encode([
    "kategori_id" => $kategori['kategori_id'],
    "judul_arsip" => $kategori['judul_arsip'],
    "jumlah_slot" => $kategori['jumlah_slot'],
    "slots" => $slots
]);
