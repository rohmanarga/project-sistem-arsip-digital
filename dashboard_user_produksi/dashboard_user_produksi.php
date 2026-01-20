<?php 
// dashboard.php
include "koneksi.php";

// dashboard_barang.php
session_start([
    'cookie_httponly' => true,
    'cookie_secure'   => isset($_SERVER['HTTPS']), // aktifkan secure cookie jika pakai HTTPS
    'cookie_samesite' => 'Strict'
]);

// Timeout session (30 menit)
$timeout = 1800;
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > $timeout)) {
    session_unset();
    session_destroy();
    header("Location: ../loginuser.php?expired=1");
    exit;
}
$_SESSION['LAST_ACTIVITY'] = time();

// Cek login admin
if (!isset($_SESSION['user'])) {
    header("Location: ../loginuser.php");
    exit;
}

// Pencarian data khusus kategori "Perpanelan Produksi"
$search = "";
if (isset($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
    $sql = "SELECT * FROM barang_produksi 
            WHERE kategori = 'Perpanelan Produksi' AND (
                nama_barang LIKE '%$search%' 
                OR nomor_seri LIKE '%$search%' 
                OR jenis_barang LIKE '%$search%' 
                OR tempat_terpasang LIKE '%$search%' 
            )
            ORDER BY id ASC";
} else {
    $sql = "SELECT * FROM barang_produksi 
            WHERE kategori = 'Perpanelan Produksi'
            ORDER BY id ASC";
}
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Barang Produksi</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      color: white;
      overflow-x: hidden;
    }

    /* Background gradient */
    .background {
      position: fixed;
      width: 100%;
      height: 100%;
      background: linear-gradient(to bottom, #0f1e44, #1d4ed8, #2563eb);
      z-index: -2;
    }

    /* Animasi wave */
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
      position: relative;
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

    /* Tombol Logout */
    .logout-btn {
      position: absolute;
      top: 20px;
      right: 20px;
      background: #ef4444;
      color: white;
      border: none;
      padding: 8px 14px;
      border-radius: 8px;
      cursor: pointer;
      font-size: 0.95rem;
      transition: background 0.3s ease;
    }
    .logout-btn:hover {
      background: #dc2626;
    }

    /* Tombol Back */
    .back-btn {
      position: absolute;
      top: 20px;
      left: 20px;
      background: #3b82f6;
      color: white;
      border: none;
      padding: 8px 14px;
      border-radius: 8px;
      cursor: pointer;
      font-size: 0.95rem;
      transition: background 0.3s ease;
    }
    .back-btn:hover {
      background: #1d4ed8;
    }

    .container {
      max-width: 1200px;
      margin: auto;
      padding: 20px;
    }

    .table-card {
      background: rgba(255, 255, 255, 0.9);
      color: #000;
      border-radius: 15px;
      padding: 20px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
      backdrop-filter: blur(6px);
      overflow-x: auto;
    }

    h2 {
      margin-top: 0;
      color: #1e3a8a;
      text-align: center;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }
    th, td {
      border: 1px solid #ddd;
      padding: 10px;
      text-align: left;
    }
    th {
      background: #1e3a8a;
      color: white;
    }
    tr:hover { background: #f9fafb; }

    /* Tombol aksi */
    .btn {
      padding: 5px 10px;
      border-radius: 5px;
      border: none;
      cursor: pointer;
      font-size: 0.85rem;
      color: white;
    }
    .btn-edit {
      background: #facc15; /* kuning cerah */
      color: black;
    }
    .btn-edit:hover {
      background: #eab308; /* kuning gelap */
    }
    .btn-hapus {
      background: #ef4444; /* merah */
    }
    .btn-hapus:hover {
      background: #dc2626; /* merah gelap */
    }
    .btn-ganti { background: #22c55e; }
    .btn-log { background: #22c55e; }
    .role-admin { background: #ef4444; padding: 5px 10px; border-radius: 5px; color: white; }
    .role-user { background: #22c55e; padding: 5px 10px; border-radius: 5px; color: white; }

    /* Tombol Upload */
    .upload-btn {
      cursor: pointer;
      font-size: 1.2rem;
      margin-left: 8px;
      transition: transform 0.2s ease;
    }
    .upload-btn:hover {
      transform: scale(1.2);
      color: #1e3a8a;
    }

    @media (max-width: 600px) {
      th, td {
        font-size: 0.9rem;
        padding: 8px;
      }
    }
    
    .btn-tambah {
      background: #2563eb;
      color: white;
      border: none;
      padding: 10px 15px;
      border-radius: 8px;
      cursor: pointer;
      font-size: 0.95rem;
      margin-bottom: 15px;
    }
    .btn-tambah:hover {
      background: #1d4ed8;
    }
    form input, form select, form textarea {
      width: 100%;
      padding: 8px;
      margin-bottom: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }
    .form-card {
      background: rgba(255, 255, 255, 0.95);
      color: #000;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
      margin-bottom: 20px;
    }
  </style>
</head>
<body>
  <div class="background"></div>
  <div class="wave"></div>
  <div class="wave"></div>

  <header>
    <button class="back-btn" onclick="window.location.href='../pil_user_produksi.php'">Back</button>
    <h1>Dashboard Barang Produksi</h1>
    <p>Perpanelan Produksi</p>
    <button class="logout-btn" onclick="window.location.href='../logout.php'">Logout</button>
  </header>

  <div class="container">
    <!-- Tombol Tambah -->
    <button class="btn-tambah" id="btnShowForm">+ Tambah Barang</button>

    <!-- Form Tambah -->
    <div class="form-card" id="formTambahBarang" style="display: none;">
      <h2>Tambah Barang</h2>
      <form action="tambah_barang.php" method="POST" enctype="multipart/form-data">
        <input type="text" name="nama_barang" placeholder="Nama Barang" required>
        <input type="text" name="nomor_seri" placeholder="Nomor Seri" required>
        <input type="text" name="jenis_barang" placeholder="Jenis Barang" required>
        <select name="kategori" required>
          <option value="">Pilih Kategori</option>
          <option value="Perpanelan Produksi">Perpanelan Produksi</option>
          <option value="KUA (Kualitas Air)">KUA (Kualitas Air)</option>
        </select>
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
        <input type="file" name="gambar" accept="image/*">

        <button type="submit" class="btn-tambah">Simpan</button>
        <button type="button" class="btn-hapus" id="btnHideForm">Batal</button>
      </form>
    </div>

    <!-- Modal Gambar -->
    <div id="imgModal">
      <span onclick="closeModal()">&times;</span>
      <img id="modalImage" src="">
    </div>

    <!-- Data Barang -->
    <div class="table-card">
      <h2>Data Barang Produksi</h2>
    <div style="margin-bottom:15px; text-align:right;">
    <input type="text" id="searchInput" placeholder="Cari barang..." style="padding:6px; border-radius:6px; border:1px solid #ccc; width:250px;">
    </div>

      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Nomor Seri</th>
            <th>Jenis Barang</th>
            <th>Tanggal Terpasang</th>
            <th>Tempat Terpasang</th>
            <th>Kondisi</th>
            <th>Keterangan</th>
            <th>Gambar</th>
            <th>Edit</th>
            <th>Ganti</th>
            <th>History</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if ($result->num_rows > 0) {
              $no = 1;
              while ($row = $result->fetch_assoc()) {
                  $gambarPath = !empty($row['gambar']) ? "../uploads/" . $row['gambar'] : "../uploads/noimage.png";
                  echo "<tr>
                          <td>{$no}</td>
                          <td>{$row['nama_barang']}</td>
                          <td>{$row['nomor_seri']}</td>
                          <td>{$row['jenis_barang']}</td>
                          <td>{$row['tanggal_terpasang']}</td>
                          <td>{$row['tempat_terpasang']}</td>
                          <td>{$row['kondisi']}</td>
                          <td>{$row['keterangan']}</td>
                          <td><button class='btn btn-ganti' onclick='showImage(\"{$gambarPath}\")'>Lihat</button></td>
                          <td><a href='edit_barang.php?id={$row['id']}' class='btn btn-edit'>Edit</a></td>
                          <td><a href='ganti_barang.php?id={$row['id']}' class='btn btn-ganti'>Ganti</a></td>
                          <td><a href='history.php?id={$row['id']}' class='btn btn-log'>History</a></td>
                        </tr>";
                  $no++;
              }
          } else {
              echo "<tr><td colspan='13' style='text-align:center;'>Belum ada data</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>

  <script>
    function showImage(src) {
      document.getElementById("imgModal").style.display = "flex";
      document.getElementById("modalImage").src = src;
    }
    function closeModal() {
      document.getElementById("imgModal").style.display = "none";
    }

    document.getElementById("btnShowForm").addEventListener("click", function(){
      document.getElementById("formTambahBarang").style.display = "block";
      this.style.display = "none";
    });
    document.getElementById("btnHideForm").addEventListener("click", function(){
      document.getElementById("formTambahBarang").style.display = "none";
      document.getElementById("btnShowForm").style.display = "inline-block";
    });
    // Search filter real-time (username, kategori, dll)
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let keyword = this.value.toLowerCase();
        let rows = document.querySelectorAll('tbody tr');
        rows.forEach(row => {
            let text = row.textContent.toLowerCase();
            if (text.includes(keyword)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });

    // Tombol clear reset pencarian
    document.getElementById('btnClear').addEventListener('click', function() {
        document.getElementById('searchInput').value = "";
        let rows = document.querySelectorAll('tbody tr');
        rows.forEach(row => row.style.display = '');
    });

  </script>
</body>
</html>
