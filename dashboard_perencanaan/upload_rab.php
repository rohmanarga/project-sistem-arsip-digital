<?php
include '../koneksi.php';

$id = $_POST['id'];

if (!empty($_FILES['rab_file']['name'])) {
    $folder = "../dashboard_spl_unit/uploads/rab/";
    if (!file_exists($folder)) {
        mkdir($folder, 0777, true);
    }

    $ext = pathinfo($_FILES['rab_file']['name'], PATHINFO_EXTENSION);
    $newName = "rab_" . time() . "_" . rand(1000,9999) . "." . $ext;

    $target = $folder . $newName;

    if (move_uploaded_file($_FILES['rab_file']['tmp_name'], $target)) {
        $savePath = "uploads/rab/" . $newName;

        $conn->query("UPDATE spl_unit SET file_rab='$savePath' WHERE id=$id");

        header("Location: daftar_splunit.php?success=1");
        exit;
    }
}

header("Location: daftar_splunit.php?error=1");
exit;
?>
