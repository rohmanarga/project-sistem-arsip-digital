<?php
include '../koneksi.php';

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan.");
}

$id = $_GET['id'];

// Ambil data file berdasarkan ID
$query = $conn->query("SELECT * FROM spl_unit WHERE id = $id");
$row = $query->fetch_assoc();

if (!$row) {
    die("Data tidak ditemukan.");
}

$nama_unit = preg_replace('/[^a-zA-Z0-9_-]/', '_', $row['nama_unit']);
$folder_path = "../dashboard_spl_unit/";

// Nama zip
$zip_name = $nama_unit . ".zip";

// File yang akan dimasukkan
$files = [
    'KTP' => $row['file_ktp'],
    'SPL' => $row['file_spl'],
    'MAP' => $row['file_map'],
    'RAB' => $row['file_rab']
];

// Buat ZIP
$zip = new ZipArchive;
$tmp_file = tempnam('.', '');

if ($zip->open($tmp_file, ZipArchive::CREATE) !== TRUE) {
    die("Gagal membuat ZIP");
}

// Masukkan file ke ZIP jika ada
foreach ($files as $label => $file) {
    if (!empty($file) && file_exists($folder_path . $file)) {
        // Rename file di dalam zip agar rapi: KTP_namaunit.ext
        $ext = pathinfo($file, PATHINFO_EXTENSION);
        $zip->addFile($folder_path . $file, $label . "_" . $nama_unit . "." . $ext);
    }
}

$zip->close();

// Download file
header('Content-Type: application/zip');
header('Content-disposition: attachment; filename=' . $zip_name);
header('Content-Length: ' . filesize($tmp_file));
readfile($tmp_file);

// Hapus file temp
unlink($tmp_file);
exit;
?>
