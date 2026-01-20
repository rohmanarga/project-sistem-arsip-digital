<?php
session_start();
include 'koneksi.php';

// cek login
if (!isset($_SESSION['admin'])) {
    header("Location: loginadmin.php");
    exit;
}

$id_barang = $_GET['id'];

// ambil riwayat dari tabel history
$sql = "SELECT * FROM history WHERE id_barang=$id_barang ORDER BY tanggal_aksi DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: linear-gradient(to bottom, #0a3d91, #0056d6);
    }
    .container {
      max-width: 1100px;
      margin: 30px auto;
      background: white;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    h2 {
      margin-top: 0;
      text-align: center;
      color: #1e3a8a;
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
    .back-btn {
      display: inline-block;
      background: #2563eb;
      color: white;
      padding: 8px 14px;
      border-radius: 8px;
      text-decoration: none;
      margin-bottom: 15px;
    }
    .back-btn:hover { background: #1d4ed8; }
    .hapus-btn {
      background: #dc2626;
      color: white;
      padding: 6px 12px;
      border-radius: 6px;
      text-decoration: none;
      font-size: 13px;
    }
    .hapus-btn:hover { background: #b91c1c; }
    /* Modal */
    .modal {
      display: none;
      position: fixed;
      z-index: 999;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.7);
    }
    .modal-content {
      background: white;
      margin: 8% auto;
      padding: 20px;
      border-radius: 10px;
      width: 50%;
      text-align: center;
    }
    .modal-content img {
      max-width: 100%;
      border-radius: 10px;
    }
    .close {
      color: red;
      font-size: 20px;
      font-weight: bold;
      cursor: pointer;
      float: right;
    }
    .lihat-btn {
      background: #16a34a;
      color: white;
      padding: 6px 12px;
      border-radius: 6px;
      text-decoration: none;
      font-size: 13px;
    }
    .lihat-btn:hover { background: #15803d; }
    .print-btn {
      background: #f59e0b;
      color: white;
      padding: 8px 14px;
      border-radius: 8px;
      border: none;
      cursor: pointer;
      font-size: 14px;
    }
    .print-btn:hover { background: #d97706; }

    /* Sembunyikan tombol saat print */
   @media print {
  .back-btn, .print-btn {
    display: none !important;
  }
  .no-print {
    display: none !important;
  }
}

</style>
</head>
<body>
  <h2>History Barang</h2>
<div class="container">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom:15px;">
    <a href="dashboard_barang_produksi.php" class="back-btn">Back</a>
    <button onclick="window.print()" class="print-btn">🖨 Cetak</button>
  </div>
  <table>
    <thead>
  <tr>
    <th>No</th>
    <th>Nama Barang</th>
    <th>Nomor Seri</th>
    <th>Jenis</th>
    <th>Tanggal Terpasang</th>
    <th>Tempat</th>
    <th>Kondisi</th>
    <th>Keterangan</th>
    <th class="no-print">Lihat Gambar</th>  <!-- tambahkan class -->
    <th>Aksi</th>
    <th>Tanggal Aksi</th>
    <th class="no-print">Hapus</th>        <!-- tambahkan class -->
  </tr>
</thead>
<tbody>
  <?php
  if ($result->num_rows > 0) {
      $no = 1;
      while ($row = $result->fetch_assoc()) {
          echo "<tr>
                  <td>{$no}</td>
                  <td>{$row['nama_barang']}</td>
                  <td>{$row['nomor_seri']}</td>
                  <td>{$row['jenis_barang']}</td>
                  <td>{$row['tanggal_terpasang']}</td>
                  <td>{$row['tempat_terpasang']}</td>
                  <td>{$row['kondisi']}</td>
                  <td>{$row['keterangan']}</td>
                  <td class='no-print'><button class='lihat-btn' onclick=\"bukaModal('../uploads/{$row['gambar']}')\">Lihat</button></td>
                  <td>{$row['aksi']}</td>
                  <td>{$row['tanggal_aksi']}</td>
                  <td class='no-print'><a href='hapus_history.php?id={$row['id']}&id_barang=$id_barang' class='hapus-btn' onclick='return confirm(\"Yakin hapus history ini?\")'>Hapus</a></td>
                </tr>";
          $no++;
      }
  } else {
      echo "<tr><td colspan='12' style='text-align:center;'>Belum ada history</td></tr>";
  }
  ?>
</tbody>

<!-- Modal -->
<div id="myModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="tutupModal()">&times;</span>
    <img id="gambarPreview" src="" alt="Gambar Barang">
  </div>
</div>

<script>
function bukaModal(src) {
  document.getElementById("myModal").style.display = "block";
  document.getElementById("gambarPreview").src = src;
}
function tutupModal() {
  document.getElementById("myModal").style.display = "none";
}
window.onclick = function(event) {
  let modal = document.getElementById("myModal");
  if (event.target == modal) {
    tutupModal();
  }
}
</script>
</body>
</html>
