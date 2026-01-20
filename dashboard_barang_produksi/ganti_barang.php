<?php
session_start();
include 'koneksi.php';

// cek login
if (!isset($_SESSION['admin'])) {
    header("Location: loginadmin.php");
    exit;
}

$id = $_GET['id'];
// ambil data barang lama
$sql = "SELECT * FROM barang_produksi WHERE id=$id";
$result = $conn->query($sql);
$barang = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // simpan ke history
    $sqlHistory = "INSERT INTO history 
        (id_barang, nama_barang, nomor_seri, jenis_barang, tanggal_terpasang, tempat_terpasang, kondisi, keterangan, gambar, aksi, tanggal_aksi) 
        VALUES (
            '{$barang['id']}',
            '{$barang['nama_barang']}',
            '{$barang['nomor_seri']}',
            '{$barang['jenis_barang']}',
            '{$barang['tanggal_terpasang']}',
            '{$barang['tempat_terpasang']}',
            '{$barang['kondisi']}',
            '{$barang['keterangan']}',
            '{$barang['gambar']}',
            'Diganti',
            NOW()
        )";
    $conn->query($sqlHistory);

    // update barang dengan data baru
    $nama_barang       = $_POST['nama_barang'];
    $nomor_seri        = $_POST['nomor_seri'];
    $jenis_barang      = $_POST['jenis_barang'];
    $tanggal_terpasang = $_POST['tanggal_terpasang'];
    $tempat_terpasang  = $_POST['tempat_terpasang'];
    $kondisi           = $_POST['kondisi'];
    $keterangan        = $_POST['keterangan'];

    // upload file gambar baru
    $gambar = $barang['gambar']; // default tetap gambar lama
    if (!empty($_FILES['gambar']['name'])) {
        $targetDir = "../uploads/";

        // pastikan folder ada
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $fileName = time() . "_" . basename($_FILES['gambar']['name']);
        $targetFile = $targetDir . $fileName;

        // validasi file
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        $allowed  = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($fileType, $allowed)) {
            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $targetFile)) {
                $gambar = $fileName;
            }
        }
    }

    $sqlUpdate = "UPDATE barang_produksi SET 
                    nama_barang='$nama_barang',
                    nomor_seri='$nomor_seri',
                    jenis_barang='$jenis_barang',
                    tanggal_terpasang='$tanggal_terpasang',
                    tempat_terpasang='$tempat_terpasang',
                    kondisi='$kondisi',
                    keterangan='$keterangan',
                    gambar='$gambar'
                WHERE id=$id";
    $conn->query($sqlUpdate);

    header("Location: dashboard_barang_produksi.php");
    exit;
}
?>



<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Ganti Barang</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: linear-gradient(to bottom, #0a3d91, #0056d6);
        margin: 0;
        padding: 0;
        color: #fff;
    }
    .container {
        max-width: 600px;
        margin: 50px auto;
        background: #f9f9f9;
        color: #000;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0px 5px 15px rgba(0,0,0,0.2);
    }
    h2 {
        text-align: center;
        color: #0a3d91;
        margin-bottom: 20px;
    }
    form {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    input[type="text"],
    input[type="date"],
    select,
    textarea,
    input[type="file"] {
        padding: 7px 10px;   /* lebih kecil dari sebelumnya */
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 14px;
        width: 100%;
    }
    textarea {
        height: 60px; /* tidak terlalu tinggi */
        resize: none;
    }
    button {
        background: #007bff;
        color: #fff;
        border: none;
        padding: 10px;
        border-radius: 6px;
        font-size: 15px;
        cursor: pointer;
        transition: 0.3s;
    }
    button:hover {
        background: #0056b3;
    }
    .back-btn {
        display: inline-block;
        margin-bottom: 15px;
        background: #1567c0ff;
        padding: 6px 12px;
        border-radius: 6px;
        color: #fff;
        font-size: 13px;
        text-decoration: none;
    }
    .back-btn:hover {
        background: #0056b3;
    }
</style>
</head>
<body>
    <div class="container">
        <a href="dashboard_barang_produksi.php" class="back-btn">Back</a>
        <h2>Ganti Barang - <?= $barang['nama_barang'] ?></h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="nama_barang" placeholder="Nama Barang Baru" required>
            <input type="text" name="nomor_seri" placeholder="Nomor Seri Baru" required>
            <input type="text" name="jenis_barang" placeholder="Jenis Barang" required>
            <input type="date" name="tanggal_terpasang" required>
            <input type="text" name="tempat_terpasang" placeholder="Tempat Terpasang" required>
            <select name="kondisi" required>
                <option value="">Pilih Kondisi</option>
                <option value="Baru">Baru</option>
                <option value="Baik">Baik</option>
                <option value="Rusak">Rusak</option>
                <option value="Hilang">Hilang</option>
            </select>
            <textarea name="keterangan" placeholder="Keterangan"></textarea>
            <input type="file" name="gambar">
            <button type="submit">Simpan Penggantian</button>
        </form>
    </div>
</body>
</html>

