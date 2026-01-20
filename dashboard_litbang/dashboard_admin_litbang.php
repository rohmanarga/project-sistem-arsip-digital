<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Arsip Penelitian dan Pengembangan</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* Saat print: tampilkan hanya tabel, sembunyikan yang class no-print */
    @media print {
      @page {
        size: A4 portrait;   /* Ukuran kertas A4 potrait */
        margin: 10mm;        /* Atur margin biar tidak mepet */
      }

      body * {
        visibility: hidden;
      }
      #printArea, #printArea * {
        visibility: visible;
      }
      #printArea {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
      }
      .no-print {
        display: none !important;
      }

      /* Supaya tabel menyesuaikan kertas */
      table {
        width: 100% !important;
        table-layout: fixed;
        border-collapse: collapse;
        font-size: 12px; /* perkecil font agar muat */
      }
      th, td {
        word-wrap: break-word;
        padding: 4px;
      }
    }
  </style>
</head>
<body class="bg-gradient-to-r from-blue-300 via-blue-400 to-blue-500 min-h-screen p-6">

  <!-- Header -->
  <div class="flex justify-between items-center mb-6 no-print">
    <button onclick="window.location.href='../pilihan.php'" 
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow">
      Back
    </button>
    
    <h1 class="text-2xl font-bold text-white">Dashboard Arsip Penelitian dan Pengembangan</h1>
    
    <!-- Tombol Logout -->
    <button onclick="window.location.href='../index.php'" 
            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg shadow">
      Logout
    </button>
  </div>

  <div class="bg-white shadow-2xl rounded-2xl p-6 max-w-7xl mx-auto">

    <!-- Tombol Tambah + Search + Print -->
    <div class="flex justify-between items-center mb-4 no-print">
      <!-- Kiri -->
      <button id="btnShowForm" 
              class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg shadow">
        + Tambah Data
      </button>

      <!-- Kanan -->
      <div class="flex gap-3">
        <input type="text" id="searchInput" placeholder="Cari data..." 
               class="px-3 py-2 border border-gray-300 rounded-lg w-64 focus:outline-none focus:ring-2 focus:ring-blue-500">

        <button id="btnPrint" onclick="window.print()" 
                class="bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded-lg shadow">
          Print
        </button>
      </div>
    </div>

    <!-- Form Tambah -->
    <div id="formTambah" class="hidden mb-6 bg-gray-50 p-4 rounded-lg border border-gray-200 shadow-inner no-print">
      <h2 class="text-lg font-bold mb-3 text-blue-700">Tambah Data Riset</h2>
      <form action="proses_tambah.php" method="POST" enctype="multipart/form-data">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <input type="date" name="tanggal_masuk" class="border rounded px-3 py-2">
          <input type="date" name="tanggal_pengerjaan" class="border rounded px-3 py-2">
          <input type="text" name="unit" class="border rounded px-3 py-2" placeholder="Unit">
          <input type="text" name="cabang" class="border rounded px-3 py-2" placeholder="Cabang">
          <input type="text" name="pekerjaan" class="border rounded px-3 py-2 col-span-2" placeholder="Pekerjaan">
          <input type="text" name="lokasi" class="border rounded px-3 py-2 col-span-2" placeholder="Lokasi">
          <input type="text" name="pelaksana" class="border rounded px-3 py-2" placeholder="Pelaksana">
          <input type="file" name="gambar" class="border rounded px-3 py-2" accept="image/*">
          <textarea name="keterangan" class="border rounded px-3 py-2 col-span-2" placeholder="Keterangan"></textarea>
        </div>
        <div class="mt-4 flex gap-3">
          <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">Simpan</button>
          <button type="button" id="btnHideForm" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">Batal</button>
        </div>
      </form>
    </div>

    <!-- Tabel Data -->
    <div id="printArea" class="overflow-x-auto">
      <table class="table-auto w-full border border-blue-300 rounded-xl">
        <thead class="bg-gradient-to-r from-blue-400 to-blue-600 text-white">
        <tr>
            <th class="px-3 py-2 border">No</th>
            <th class="px-3 py-2 border">Tanggal Masuk</th>
            <th class="px-3 py-2 border">Tanggal Pengerjaan</th>
            <th class="px-3 py-2 border">Unit</th>
            <th class="px-3 py-2 border">Cabang</th>
            <th class="px-3 py-2 border">Pekerjaan</th>
            <th class="px-3 py-2 border">Lokasi</th>
            <th class="px-3 py-2 border">Pelaksana</th>
            <th class="px-3 py-2 border no-print">Gambar</th>
            <th class="px-3 py-2 border no-print">Edit</th>
            <th class="px-3 py-2 border no-print">Hapus</th>
            <th class="px-3 py-2 border">Keterangan</th>
        </tr>
        </thead>
        <tbody id="dataTable" class="text-gray-700">
        <?php
        $no = 1;
        $result = $conn->query("SELECT * FROM tb_riset ORDER BY id DESC");
        while ($row = $result->fetch_assoc()) {
        ?>
        <tr class="hover:bg-blue-50">
            <td class="px-3 py-2 border text-center"><?= $no++ ?></td>
            <td class="px-3 py-2 border"><?= $row['tanggal_masuk'] ?></td>
            <td class="px-3 py-2 border"><?= $row['tanggal_pengerjaan'] ?></td>
            <td class="px-3 py-2 border"><?= $row['unit'] ?></td>
            <td class="px-3 py-2 border"><?= $row['cabang'] ?></td>
            <td class="px-3 py-2 border"><?= $row['pekerjaan'] ?></td>
            <td class="px-3 py-2 border"><?= $row['lokasi'] ?></td>
            <td class="px-3 py-2 border"><?= $row['pelaksana'] ?></td>

            <!-- Tombol Lihat (Modal) -->
            <td class="px-3 py-2 border text-center no-print">
            <?php if ($row['gambar']) { ?>
               <button 
              onclick="openModal('../uploads/<?= $row['gambar'] ?>')"
              class="bg-green-500 hover:bg-green-600 text-white font-semibold px-4 py-1 rounded">
              Lihat
            </button>
            <?php } else { ?>
                <span class="text-gray-400">-</span>
            <?php } ?>
            </td>

            <!-- Tombol Edit -->
            <td class="px-3 py-2 border text-center no-print">
              <a href="edit.php?id=<?= $row['id'] ?>&redirect=admin" 
                 class="bg-yellow-400 hover:bg-yellow-500 text-black font-semibold px-4 py-1 rounded">
                 Edit
              </a>
            </td>

            <!-- Tombol Hapus -->
            <td class="px-3 py-2 border text-center no-print">
              <a href="hapus.php?id=<?= $row['id'] ?>" 
                  onclick="return confirm('Hapus data ini?')" 
                  class="bg-red-500 hover:bg-red-600 text-white font-semibold px-4 py-1 rounded">
                  Hapus
              </a>
            </td>

            <td class="px-3 py-2 border"><?= $row['keterangan'] ?></td>
        </tr>
        <?php } ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Modal Lihat -->
  <div id="modalLihat" class="fixed inset-0 hidden bg-black bg-opacity-50 flex items-center justify-center z-50 no-print">
    <div class="bg-white rounded-xl shadow-2xl max-w-3xl w-full p-4">
      <div class="flex justify-between items-center mb-3">
        <h2 class="text-lg font-bold text-blue-600">Preview Gambar</h2>
        <button onclick="closeModal()" class="text-red-500 hover:text-red-700 text-xl font-bold">&times;</button>
      </div>
      <div class="overflow-auto max-h-[70vh] flex justify-center">
        <img id="previewImage" src="" alt="Preview" class="rounded-lg shadow-lg">
      </div>
      <div class="mt-4 text-center">
        <!-- Tombol Download -->
        <button onclick="downloadImage()" 
                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
          Download
        </button>
      </div>
    </div>
  </div>

  <script>
    // Toggle form
    document.getElementById("btnShowForm").addEventListener("click", function(){
      document.getElementById("formTambah").classList.remove("hidden");
      this.style.display = "none"; 
      document.getElementById("btnPrint").style.display = "none"; 
    });

    document.getElementById("btnHideForm").addEventListener("click", function(){
      document.getElementById("formTambah").classList.add("hidden");
      document.getElementById("btnShowForm").style.display = "inline-block"; 
      document.getElementById("btnPrint").style.display = "inline-block"; 
    });

    // Search filter
    document.getElementById("searchInput").addEventListener("keyup", function(){
      let keyword = this.value.toLowerCase();
      let rows = document.querySelectorAll("#dataTable tr");
      rows.forEach(row => {
        let text = row.textContent.toLowerCase();
        row.style.display = text.includes(keyword) ? "" : "none";
      });
    });

    // Modal Lihat
    function openModal(src) {
      document.getElementById("previewImage").src = src;
      document.getElementById("modalLihat").classList.remove("hidden");
    }
    function closeModal() {
      document.getElementById("modalLihat").classList.add("hidden");
      document.getElementById("previewImage").src = "";
    }

    // Download Gambar
    function downloadImage() {
      let imageSrc = document.getElementById("previewImage").src;
      let fileName = imageSrc.split('/').pop();

      let link = document.createElement('a');
      link.href = imageSrc;
      link.download = fileName;
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);

      closeModal();
    }
  </script>

</body>
</html>
