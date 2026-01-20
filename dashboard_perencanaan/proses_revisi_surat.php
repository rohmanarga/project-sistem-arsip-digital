<?php
include '../koneksi.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: ../loginadmin.php");
    exit;
}

if (isset($_POST['id_surat'], $_POST['status'], $_FILES['file_surat'])) {

    $id_surat = $_POST['id_surat'];
    $status   = $_POST['status'];
    $file     = $_FILES['file_surat'];

    $targetDir = "../uploads/";
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $fileName = time() . "_" . basename($file['name']);
    $targetFile = $targetDir . $fileName;
    $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    // ✅ HANYA PDF
    if ($fileType !== 'pdf') {
        echo "<script>
            alert('File harus berupa PDF!');
            window.history.back();
        </script>";
        exit;
    }

    if (move_uploaded_file($file['tmp_name'], $targetFile)) {

        $stmt = $conn->prepare(
            "UPDATE surat SET file_surat = ?, status = ? WHERE id_surat = ?"
        );
        $stmt->bind_param("ssi", $fileName, $status, $id_surat);
        $stmt->execute();
        $stmt->close();

        echo "<script>
            alert('Revisi berhasil diupload!');
            window.location.href='cek_status.php';
        </script>";

    } else {
        echo "<script>
            alert('Gagal mengupload file!');
            window.history.back();
        </script>";
    }

} else {
    header("Location: cek_status.php");
    exit;
}
?>
