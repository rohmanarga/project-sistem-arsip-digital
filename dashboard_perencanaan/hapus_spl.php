<?php
include '../koneksi.php';
session_start();

// Cek login admin
if (!isset($_SESSION['admin'])) {
    header("Location: ../loginadmin.php");
    exit;
}

if (isset($_POST['id'])) {
    $id = $_POST['id'];

    // Ambil data dulu untuk hapus file fisik
    $query = $conn->query("SELECT * FROM spl_unit WHERE id = $id");
    $row = $query->fetch_assoc();

    if ($row) {
        // Hapus file jika ada
        $folder = "../dashboard_spl_unit/";

        if (!empty($row['file_ktp']) && file_exists($folder.$row['file_ktp'])) 
            unlink($folder.$row['file_ktp']);

        if (!empty($row['file_spl']) && file_exists($folder.$row['file_spl'])) 
            unlink($folder.$row['file_spl']);

        if (!empty($row['file_map']) && file_exists($folder.$row['file_map'])) 
            unlink($folder.$row['file_map']);

        if (!empty($row['file_rab']) && file_exists($folder.$row['file_rab'])) 
            unlink($folder.$row['file_rab']);
    }

    // Hapus database
    $conn->query("DELETE FROM spl_unit WHERE id = $id");

    header("Location: daftar_splunit.php");
    exit;
} else {
    echo "ERROR";
}
?>
