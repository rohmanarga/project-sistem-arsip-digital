<?php
include '../koneksi.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: ../loginadmin.php");
    exit;
}

if (isset($_POST['id_surat']) && isset($_FILES['file_surat'])) {
    $id_surat = $_POST['id_surat'];
    $file = $_FILES['file_surat'];

    $targetDir = "../uploads/";
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $fileName = time() . "_" . basename($file["name"]);
    $targetFile = $targetDir . $fileName;
    $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'pdf'];
    if (in_array($fileType, $allowed)) {
        if (move_uploaded_file($file["tmp_name"], $targetFile)) {
            $stmt = $conn->prepare("UPDATE surat SET file_surat = ? WHERE id_surat = ?");
            $stmt->bind_param("si", $fileName, $id_surat);
            $stmt->execute();
            $stmt->close();
            echo "<script>alert('File berhasil diupload!'); window.location.href='cek_status.php';</script>";
        } else {
            echo "<script>alert('Gagal mengunggah file.'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Tipe file tidak diizinkan! (Hanya JPG, PNG, PDF)'); window.history.back();</script>";
    }
} else {
    header("Location: cek_status.php");
    exit;
}
?>
