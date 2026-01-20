<?php
include 'koneksi.php';

$id = $_GET['id'];
$redirect = $_GET['redirect'] ?? 'admin';

// Proses update data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tgl_masuk   = $_POST['tanggal_masuk'];
    $tgl_kerja   = $_POST['tanggal_pengerjaan'];
    $unit        = $_POST['unit'];
    $cabang      = $_POST['cabang'];
    $pekerjaan   = $_POST['pekerjaan'];
    $lokasi      = $_POST['lokasi'];
    $pelaksana   = $_POST['pelaksana'];
    $keterangan  = $_POST['keterangan'];

    // cek file upload
    if (!empty($_FILES['gambar']['name'])) {
        $gambar = $_FILES['gambar']['name'];
        $tmp    = $_FILES['gambar']['tmp_name'];
        $path   = "../uploads/" . $gambar;

        move_uploaded_file($tmp, $path);

        $sql = "UPDATE tb_riset SET 
                tanggal_masuk='$tgl_masuk', tanggal_pengerjaan='$tgl_kerja', 
                unit='$unit', cabang='$cabang', pekerjaan='$pekerjaan',
                lokasi='$lokasi', pelaksana='$pelaksana', 
                gambar='$gambar', keterangan='$keterangan'
                WHERE id=$id";
    } else {
        $sql = "UPDATE tb_riset SET 
                tanggal_masuk='$tgl_masuk', tanggal_pengerjaan='$tgl_kerja', 
                unit='$unit', cabang='$cabang', pekerjaan='$pekerjaan',
                lokasi='$lokasi', pelaksana='$pelaksana', 
                keterangan='$keterangan'
                WHERE id=$id";
    }

    if ($conn->query($sql) === TRUE) {
        if ($redirect == 'user') {
            header("Location: dashboard_user_litbang.php");
        } else {
            header("Location: dashboard_admin_litbang.php");
        }
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}

// Ambil data lama
$result = $conn->query("SELECT * FROM tb_riset WHERE id=$id");
$data = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Data Riset</title>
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
    .modal {
      position: fixed;
      top:0; left:0; right:0; bottom:0;
      background: rgba(0,0,0,0.5);
      display:flex;
      justify-content:center;
      align-items:center;
    }
    .form-card {
      background: #fff;
      color: #000;
      padding: 20px;
      border-radius: 12px;
      width: 500px;
      max-height: 90vh;
      overflow-y: auto;
      box-shadow: 0 4px 15px rgba(0,0,0,0.3);
    }
    form input, form textarea {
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
    }
    .btn-cancel {
      background: #ef4444;
      color: white;
      border: none;
      padding: 10px 15px;
      border-radius: 8px;
      cursor: pointer;
      text-decoration:none;
      display:inline-block;
    }
</style>
</head>
<body>
<div class="background"></div>

<div class="modal">
  <div class="form-card">
    <h2 style="margin-bottom:15px;color:#2563eb;">Edit Data Riset</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Tanggal Masuk</label>
        <input type="date" name="tanggal_masuk" value="<?= $data['tanggal_masuk'] ?>" required>
        
        <label>Tanggal Pengerjaan</label>
        <input type="date" name="tanggal_pengerjaan" value="<?= $data['tanggal_pengerjaan'] ?>" required>
        
        <label>Unit</label>
        <input type="text" name="unit" value="<?= $data['unit'] ?>" required>
        
        <label>Cabang</label>
        <input type="text" name="cabang" value="<?= $data['cabang'] ?>" required>
        
        <label>Pekerjaan</label>
        <textarea name="pekerjaan" required><?= $data['pekerjaan'] ?></textarea>
        
        <label>Lokasi</label>
        <input type="text" name="lokasi" value="<?= $data['lokasi'] ?>" required>
        
        <label>Pelaksana</label>
        <input type="text" name="pelaksana" value="<?= $data['pelaksana'] ?>">
        
        <label>Gambar</label>
        <input type="file" name="gambar">
        
        <label>Keterangan</label>
        <textarea name="keterangan"><?= $data['keterangan'] ?></textarea>
      
        <button type="submit" class="btn-submit">Update</button>
        <a href="<?= ($redirect == 'user') ? 'dashboard_user_litbang.php' : 'dashboard_admin_litbang.php' ?>" class="btn-cancel">Batal</a>
    </form>
  </div>
</div>
</body>
</html>
