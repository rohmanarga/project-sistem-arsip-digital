<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['admin'])) {
    header("Location: ../loginadmin.php");
    exit;
}

$id_surat = $_GET['id_surat'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Upload Revisi Surat</title>
</head>
<body>

<h3>Upload Revisi Surat</h3>

<form action="proses_revisi.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id_surat" value="<?= $id_surat ?>">

    <label>Status Surat</label><br>
    <select name="status" required>
        <option value="">-- Pilih Status --</option>
        <option value="Revisi">Revisi</option>
        <option value="Diterima">Diterima</option>
        <option value="Ditolak">Ditolak</option>
    </select>
    <br><br>

    <label>Upload File Revisi (PDF)</label><br>
    <input type="file" name="file_surat" accept="application/pdf" required>
    <br><br>

    <button type="submit">Upload</button>
</form>

</body>
</html>
