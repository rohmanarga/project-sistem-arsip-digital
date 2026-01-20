<?php
include 'koneksi.php';
$id = $_GET['id'];

// Proses update data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama   = $_POST['nama_barang'];
    $seri   = $_POST['nomor_seri'];
    $jenis  = $_POST['jenis_barang'];
    $tgl    = $_POST['tanggal_terpasang'];
    $tempat = $_POST['tempat_terpasang'];
    $kondisi= $_POST['kondisi'];
    $ket    = $_POST['keterangan'];

    // Cek apakah ada file baru yang diupload
    if (!empty($_FILES['gambar']['name'])) {
        $gambar = $_FILES['gambar']['name'];
        $tmp    = $_FILES['gambar']['tmp_name'];
        $path   = "../uploads/" . $gambar; // folder upload
        
        // Pindahkan file baru
        move_uploaded_file($tmp, $path);

        // Update dengan gambar
        $sql = "UPDATE barang_produksi SET 
                nama_barang='$nama', nomor_seri='$seri', jenis_barang='$jenis',
                tanggal_terpasang='$tgl', tempat_terpasang='$tempat', 
                kondisi='$kondisi', keterangan='$ket', gambar='$gambar'
                WHERE id=$id";
    } else {
        // Update tanpa mengubah gambar
        $sql = "UPDATE barang_produksi SET 
                nama_barang='$nama', nomor_seri='$seri', jenis_barang='$jenis',
                tanggal_terpasang='$tgl', tempat_terpasang='$tempat', 
                kondisi='$kondisi', keterangan='$ket'
                WHERE id=$id";
    }

    if ($conn->query($sql) === TRUE) {
        header("Location: dashboard_barang_produksi.php");
        exit; 
    } else {
        echo "Error: " . $conn->error;
    }
}

// Ambil data lama untuk form (tanpa menampilkan foto lama)
$result = $conn->query("SELECT * FROM barang_produksi WHERE id=$id");
$data = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Barang</title>
<style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      color: white;
    }
    .background {
      position: fixed;
      width: 100%;
      height: 100%;
      background: linear-gradient(to bottom, #0f1e44, #1d4ed8, #2563eb);
      z-index: -2;
    }
    .wave {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 200%;
      height: 200px;
      background: rgba(255, 255, 255, 0.3);
      border-radius: 100%;
      animation: waveMove 6s infinite linear;
      z-index: -1;
    }
    .wave:nth-child(2) {
      animation-delay: -3s;
      opacity: 0.5;
    }
    @keyframes waveMove {
      0% { transform: translateX(0); }
      100% { transform: translateX(-50%); }
    }
    header {
      padding: 20px;
      text-align: center;
      background: rgba(15, 30, 68, 0.6);
      backdrop-filter: blur(8px);
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
    }
    header h1 {
      margin: 0;
      font-size: 1.8rem;
    }
    .container {
      max-width: 600px;
      margin: 40px auto;
      padding: 20px;
    }
    .form-card {
      background: rgba(255, 255, 255, 0.95);
      color: #000;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    form input, form select, form textarea {
      width: 100%;
      padding: 8px;
      margin-bottom: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }
    .btn-submit {
      background: #2563eb;
      color: white;
      border: none;
      padding: 10px 15px;
      border-radius: 8px;
      cursor: pointer;
      font-size: 0.95rem;
    }
    .btn-submit:hover {
      background: #1d4ed8;
    }
    .btn-cancel {
      background: #ef4444;
      color: white;
      border: none;
      padding: 10px 15px;
      border-radius: 8px;
      cursor: pointer;
      font-size: 0.95rem;
    }
    .btn-cancel:hover {
      background: #dc2626;
    }
</style>
</head>
<body>

<div class="background"></div>
<div class="wave"></div>
<div class="wave"></div>

<header>
    <h1>Edit Barang</h1>
</header>

<div class="container">
    <div class="form-card">
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="nama_barang" value="<?= $data['nama_barang'] ?>" required placeholder="Nama Barang">
            <input type="text" name="nomor_seri" value="<?= $data['nomor_seri'] ?>" required placeholder="Nomor Seri">
            <input type="text" name="jenis_barang" value="<?= $data['jenis_barang'] ?>" required placeholder="Jenis Barang">
            <input type="date" name="tanggal_terpasang" value="<?= $data['tanggal_terpasang'] ?>" required>
            <input type="text" name="tempat_terpasang" value="<?= $data['tempat_terpasang'] ?>" required placeholder="Tempat Terpasang">
            <select name="kondisi" required>
               <option value="Baru" <?= $data['kondisi']=='Baru'?'selected':'' ?>>Baru</option>
                <option value="Baik" <?= $data['kondisi']=='Baik'?'selected':'' ?>>Baik</option>
                <option value="Rusak" <?= $data['kondisi']=='Rusak'?'selected':'' ?>>Rusak</option>
                <option value="Hilang" <?= $data['kondisi']=='Hilang'?'selected':'' ?>>Hilang</option>
            </select>
            <textarea name="keterangan" placeholder="Keterangan"><?= $data['keterangan'] ?></textarea>
            <input type="file" name="gambar">

            <button type="submit" class="btn-submit">Update</button>
            <a href="dashboard_barang_produksi.php" class="btn-cancel" style="text-decoration:none;display:inline-block;text-align:center;">Batal</a>
        </form>
    </div>
</div>

</body>
</html>
