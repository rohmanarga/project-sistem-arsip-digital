<?php
include "koneksi.php";

$tanggal_masuk      = $_POST['tanggal_masuk'];
$tanggal_pengerjaan = $_POST['tanggal_pengerjaan'];
$unit               = $_POST['unit'];
$cabang             = $_POST['cabang'];
$pekerjaan          = $_POST['pekerjaan'];
$lokasi             = $_POST['lokasi'];
$pelaksana          = $_POST['pelaksana'];
$keterangan         = $_POST['keterangan'];

// Upload gambar
// Upload gambar
$gambar = "";
if ($_FILES['gambar']['name'] != "") {
    $target_dir = "../uploads/"; // pastikan folder benar
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

    $gambar = time() . "_" . basename($_FILES["gambar"]["name"]);
    $target_file = $target_dir . $gambar;

    move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file);
}


$sql = "INSERT INTO tb_riset (tanggal_masuk, tanggal_pengerjaan, unit, cabang, pekerjaan, lokasi, pelaksana, gambar, keterangan) 
        VALUES ('$tanggal_masuk', '$tanggal_pengerjaan', '$unit', '$cabang', '$pekerjaan', '$lokasi', '$pelaksana', '$gambar', '$keterangan')";

if ($conn->query($sql)) {
    header("Location: dashboard_admin_litbang.php");
} else {
    echo "Error: " . $conn->error;
}
?>
