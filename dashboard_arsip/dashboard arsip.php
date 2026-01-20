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
    header("Location: ../loginadmin.php?expired=1");
    exit;
}
$_SESSION['LAST_ACTIVITY'] = time();

// Cek login admin
if (!isset($_SESSION['admin'])) {
    header("Location: ../loginadmin.php");
    exit;
}

// Ambil data kategori arsip
$sql = "SELECT k.id, k.judul_arsip, k.jumlah_slot, COUNT(d.id) as jumlah_dokumen 
        FROM arsip_kategori k
        LEFT JOIN arsip_dokumen d ON k.id = d.kategori_id
        GROUP BY k.id";
$result = $conn->query($sql);

$arsipData = [];
while ($row = $result->fetch_assoc()) {
    $arsipData[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Arsip</title>
<style>
  body {
    margin: 0;
    font-family: Arial, sans-serif;
    color: white;
    min-height: 100vh;
    overflow: hidden;
    position: relative;
  }

.arsip-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 10px;
  padding: 6px;
  border-bottom: 1px solid #ddd;
}

.arsip-actions {
  display: flex;
  gap: 6px;
}

  .background {
    position: fixed;
    width: 200%;
    height: 200%;
    background: linear-gradient(270deg, #0f172a, #1e3a8a, #2563eb, #3b82f6);
    background-size: 800% 800%;
    animation: gradientMove 20s ease infinite;
    z-index: -2;
  }
  @keyframes gradientMove {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
  }
  header {
    text-align: center;
    padding: 20px;
    background: rgba(0, 0, 0, 0.3);
    font-size: 24px;
    font-weight: bold;
    letter-spacing: 1px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
  }
  /*tombol logout */ 
  .logout-btn {
    position: fixed;
    top: 15px;
    right: 15px;
    background: red;
    color: white;
    padding: 10px 16px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
    z-index: 10;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
  }

  /*tombol back */
 .Back-btn {
    position: fixed;
    top: 15px;
    left: 15px;
    background:blue;
    color: white;
    padding: 10px 16px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
    z-index: 10;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
  }

  .grid-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 15px;
    padding: 20px;
    position: relative;
    z-index: 1;
  }
  .arsip-box {
    background: rgba(255, 255, 255, 0.15);
    border-radius: 15px;
    padding: 20px;
    text-align: center;
    cursor: pointer;
    transition: 0.4s;
  }
  .arsip-box:hover {
    background: rgba(255, 255, 255, 0.25);
    transform: translateY(-5px);
  }
  .arsip-title { font-size: 18px; font-weight: bold; margin-bottom: 8px; }
  .arsip-count { font-size: 14px; }
  .action-btn {
    margin-top: 10px;
    padding: 6px 12px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 14px;
    color: white;
  }
  .edit-btn { background: #10b981; }
  .delete-btn { background: red; }
  /* Modal */
  .modal {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.7);
    justify-content: center;
    align-items: center;
    z-index: 1000;
  }
  .modal-content {
    background: white;
    color: black;
    padding: 20px;
    border-radius: 12px;
    width: 80%;
    max-width: 700px;
    max-height: 80vh;
    overflow-y: auto;
  }
  .arsip-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 6px;
    border-bottom: 1px solid #ddd;
  }
  /* Tombol di dalam modal */
  .arsip-actions {
    display: flex;
    gap: 8px;
  }
  .arsip-item button {
    flex: 1;
    padding: 6px 10px;
    border: none;
    border-radius: 6px;
    font-size: 13px;
    cursor: pointer;
    transition: background 0.3s ease;
  }
  .upload-btn { background: #2563eb; color: white; }
  .upload-btn:hover { background: #1d4ed8; }

  .view-btn { background: #facc15; color: white; }
  .view-btn:hover { background: #facc15; }

  .delete-file-btn { background: #ef4444; color: white; }
  .delete-file-btn:hover { background: #dc2626; }

  .disabled { background: gray !important; cursor: not-allowed; }
  .form-container {
    display: flex;
    justify-content: space-between;  /* kiri & kanan */
    align-items: center;
    padding: 20px;
    background: rgba(255,255,255,0.1);
    border-radius: 10px;
    margin: 20px;
    gap: 20px;
  }

  /* grup kiri */
  .form-left {
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .form-left input,
  .form-left button {
    padding: 8px;
    border-radius: 6px;
    border: 1px solid #ccc;
  }

  /* search kanan */
  .form-right {
    flex: 1;
    display: flex;
    justify-content: flex-end;
  }

  .form-right input {
    width: 100%;
    max-width: 300px;
    padding: 8px;
    border-radius: 6px;
    border: 1px solid #ccc;
  }


  /* Supaya search lebih panjang */
  #searchInput {
    flex: 1;
    max-width: 300px;
  }

  .form-container {
    padding: 20px;
    background: rgba(255,255,255,0.1);
    border-radius: 10px;
    margin: 20px;
  }
  input, button {
    padding: 8px;
    margin: 5px;
  }

  #previewModal .modal-content {
  max-height: 90vh;
  overflow-y: auto;
  }
  #previewBody img {
    margin-top: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
  }

  #previewModal .modal-content {
  position: relative;           /* penting supaya close button bisa absolute */
  display: flex;
  flex-direction: column;
  align-items: center;          /* center horizontal */
  text-align: center;
  padding: 30px 20px;
  }

  #previewTitle {
    margin-bottom: 10px;
  }

  #previewBody {
    margin: 10px 0;
  }

  #previewBody a {
    display: inline-block;
    margin-bottom: 10px;
  }

  /* Modal wrapper */
  .modal {
    display: none; 
    position: fixed;
    z-index: 9999;
    left: 0; top: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.6);
    justify-content: center;
    align-items: center;
  }

  /* Modal box */
  .modal-content {
    position: relative;
    max-width: 900px;
    background: #fff;
    padding: 30px 20px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 6px 20px rgba(0,0,0,0.25);
  }

  /* Tombol Tutup */
  .close-btn {
    position: absolute;
    top: 12px;
    right: 12px;
    background: red;
    color: white;
    border: none;
    border-radius: 6px;
    padding: 6px 12px;
    cursor: pointer;
    font-size: 14px;
  }

  /* Tombol Download */
  .btn-download {
    display: inline-block;
    margin-top: 15px;
    background: #10b981;
    color: white;
    padding: 8px 16px;
    border-radius: 6px;
    text-decoration: none;
    transition: background 0.2s ease;
  }

  .btn-download:hover {
    background: #059669;
  }

</style>
</head>
<body>
<div class="background"></div>
<header>📂 Dashboard Arsip PDAM Sleman</header>
<button class="logout-btn" onclick="window.location.href='../index.php'">Logout</button>
<button class="Back-btn" onclick="window.location.href='../pilihan.php'">Back</button>

<div class="form-container">
  <!-- Kiri: tambah arsip -->
  <div class="form-left">
    <input type="text" id="judulArsip" placeholder="Judul Arsip">
    <input type="number" id="jumlahSlot" placeholder="Jumlah Slot" min="1">
    <button onclick="tambahArsip()">Tambah Arsip</button>
  </div>

  <!-- Kanan: search -->
  <div class="form-right">
    <input type="text" id="searchInput" placeholder="Cari judul arsip...">
  </div>
</div>



<div class="grid-container" id="arsipGrid">
  <?php foreach($arsipData as $arsip): ?>
    <div class="arsip-box">
      <div class="arsip-title"><?= htmlspecialchars($arsip['judul_arsip']) ?></div>
      <div class="arsip-count"><?= $arsip['jumlah_dokumen'] ?> / <?= $arsip['jumlah_slot'] ?> arsip</div>
      <button class="action-btn edit-btn" onclick="editArsip(<?= $arsip['id'] ?>)">Masukkan Dokumen</button>
      <button class="action-btn" style="background:#f59e0b" onclick="editSlot(<?= $arsip['id'] ?>, <?= $arsip['jumlah_slot'] ?>)">Edit Slot</button>
      <button class="action-btn delete-btn" onclick="deleteArsip(<?= $arsip['id'] ?>)">Hapus</button>

    </div>
  <?php endforeach; ?>
</div>

<div class="modal" id="arsipModal">
    <div class="modal-content">
      <button class="close-btn" onclick="closeModal()">Tutup</button>
      <h2 id="modalTitle"></h2>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
    <h2 id="modalTitle" style="margin: 0;"></h2>

    <!--  Input search dokumen di pojok kanan -->
    <input type="text" id="searchDokumenInput" placeholder="Cari dokumen..." 
          style="padding: 6px; border-radius: 6px; border: 1px solid #ccc; width: 200px;">
    </div>

    <div id="arsipList"></div>
  </div>
</div>

<!-- Modal Edit Arsip -->
<div class="modal" id="editSlotModal">
  <div class="modal-content">
    <button class="close-btn" onclick="closeEditSlot()">✖</button>
    <h2>Edit Arsip</h2>
    <form id="editSlotForm">
      <input type="hidden" id="editArsipId">
      <div style="margin-bottom:10px;">
        <label>Judul Arsip:</label><br>
        <input type="text" id="editJudulArsip" style="width:90%;padding:8px;">
      </div>
      <div style="margin-bottom:10px;">
        <label>Jumlah Slot:</label><br>
        <input type="number" id="editJumlahSlot" min="1" style="width:90%;padding:8px;">
      </div>
      <button type="button" onclick="simpanEditSlot()" 
        style="background:#2563eb;color:white;padding:8px 14px;border:none;border-radius:6px;cursor:pointer;">
        Simpan Perubahan
      </button>
    </form>
  </div>
</div>


<!-- Modal Preview Dokumen -->
<div class="modal" id="previewModal">
  <div class="modal-content">
    <button class="close-btn" onclick="closePreview()">✖</button>
    <h3 id="previewTitle"></h3>
    <div id="previewBody"></div>
    <a id="downloadBtn" href="#" download class="btn-download">⬇ Download</a>
  </div>
</div>

<script>
function tambahArsip() {
    let judul = document.getElementById("judulArsip").value.trim();
    let slot = document.getElementById("jumlahSlot").value;
    if (!judul || slot <= 0) {
        alert("Isi judul dan jumlah slot dengan benar");
        return;
    }
    fetch("tambah_arsip.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: `judul=${encodeURIComponent(judul)}&slot=${encodeURIComponent(slot)}`
    }).then(r => r.text()).then(res => {
        alert(res);
        location.reload();
    });
}
function simpanEditSlot() {
    let id = document.getElementById("editArsipId").value;
    let judul = document.getElementById("editJudulArsip").value.trim();
    let slot = document.getElementById("editJumlahSlot").value;

    if (!judul || slot <= 0) {
        alert("Isi judul dan jumlah slot dengan benar!");
        return;
    }

    fetch("update_arsip.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `id=${id}&judul=${encodeURIComponent(judul)}&slot=${encodeURIComponent(slot)}`
    })
    .then(r => r.text())
    .then(res => {
        alert(res);
        closeEditSlot();
        location.reload();
    });
}

function deleteArsip(id) {
    if (confirm("Hapus arsip ini?")) {
        fetch("hapus_arsip.php", {
            method: "POST",
            headers: {"Content-Type": "application/x-www-form-urlencoded"},
            body: `id=${id}`
        }).then(r => r.text()).then(res => {
            alert(res);
            location.reload();
        });
    }
}

function editArsip(id) {
    fetch("get_dokumen.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `kategori_id=${id}`
    })
    .then(r => r.json())
    .then(data => {
        document.getElementById("modalTitle").textContent = data.judul_arsip;
        let arsipList = document.getElementById("arsipList");
        arsipList.innerHTML = "";

        for (let slot of data.slots) {
            let item = document.createElement("div");
            item.classList.add("arsip-item");

            // Container untuk input + simpan
            let leftSide = document.createElement("div");
            leftSide.style.display = "flex";
            leftSide.style.gap = "6px";
            leftSide.style.alignItems = "center";
            leftSide.style.flex = "1";

            let inputBox = document.createElement("input");
            inputBox.type = "text";
            inputBox.value = slot.nama_dokumen ? slot.nama_dokumen : `Dokumen ${slot.nomor}`;
            inputBox.disabled = !slot.ada_file; // kalau belum upload file, tidak bisa edit
            inputBox.style.flex = "1";
            inputBox.style.padding = "6px";

            let saveBtn = document.createElement("button");
            saveBtn.textContent = "Simpan";
            saveBtn.style.background = "#10b981";
            saveBtn.style.color = "white";
            saveBtn.style.border = "none";
            saveBtn.style.borderRadius = "6px";
            saveBtn.style.padding = "6px 10px";
            saveBtn.style.cursor = "pointer";
            if (!slot.ada_file) {
                saveBtn.disabled = true;
                saveBtn.style.background = "gray";
                saveBtn.style.cursor = "not-allowed";
            }
            saveBtn.onclick = () => renameDokumen(slot.id, inputBox.value);

            leftSide.appendChild(inputBox);
            leftSide.appendChild(saveBtn);

            // Tombol aksi kanan
            let actions = document.createElement("div");
            actions.classList.add("arsip-actions");

            let uploadBtn = document.createElement("button");
            uploadBtn.classList.add("upload-btn");
            uploadBtn.textContent = "Upload";
            uploadBtn.onclick = () => uploadDokumen(data.kategori_id, slot.nomor);

            let viewBtn = document.createElement("button");
            viewBtn.classList.add("view-btn");
            viewBtn.textContent = "Lihat";
            if (!slot.ada_file) viewBtn.classList.add("disabled");
            viewBtn.onclick = () => {
                if (slot.ada_file) previewDokumen(slot.file_path, slot.nama_dokumen);
            };


            let deleteBtn = document.createElement("button");
            deleteBtn.classList.add("delete-file-btn");
            deleteBtn.textContent = "Hapus";
            if (!slot.ada_file) deleteBtn.classList.add("disabled");
            deleteBtn.onclick = () => {
                if (slot.ada_file) hapusDokumen(slot.id, data.kategori_id);
            };

            actions.appendChild(uploadBtn);
            actions.appendChild(viewBtn);
            actions.appendChild(deleteBtn);

            // Satukan ke item
            item.appendChild(leftSide);
            item.appendChild(actions);
            arsipList.appendChild(item);
        }

        document.getElementById("arsipModal").style.display = "flex";
    });
}

function closeModal() {
    document.getElementById("arsipModal").style.display = "none";
}

// Fungsi Search Dokumen dalam modal
document.getElementById("searchDokumenInput").addEventListener("keyup", function () {
    let keyword = this.value.toLowerCase();
    let dokumenItems = document.querySelectorAll("#arsipList .arsip-item");

    dokumenItems.forEach(item => {
        let nama = item.querySelector("input[type='text']").value.toLowerCase();
        if (nama.includes(keyword)) {
            item.style.display = "flex";
        } else {
            item.style.display = "none";
        }
    });
});


// Fungsi Search Arsip
document.getElementById("searchInput").addEventListener("keyup", function () {
    let keyword = this.value.toLowerCase();
    let arsipBoxes = document.querySelectorAll(".arsip-box");

    arsipBoxes.forEach(box => {
        let title = box.querySelector(".arsip-title").textContent.toLowerCase();
        if (title.includes(keyword)) {
            box.style.display = "block";
        } else {
            box.style.display = "none";
        }
    });
});


function renameDokumen(dokumenId, namaBaru) {
    fetch("rename_dokumen.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `id=${dokumenId}&nama_dokumen=${encodeURIComponent(namaBaru)}`
    })
    .then(r => r.text())
    .then(res => {
        alert(res);
    });
}
function editSlot(id, currentSlot) {
    // Ambil judul arsip dari box yang sesuai
    let arsipBox = event.target.closest(".arsip-box");
    let judul = arsipBox.querySelector(".arsip-title").textContent;

    // Isi form modal
    document.getElementById("editArsipId").value = id;
    document.getElementById("editJudulArsip").value = judul;
    document.getElementById("editJumlahSlot").value = currentSlot;

    // Tampilkan modal
    document.getElementById("editSlotModal").style.display = "flex";
}

function closeEditSlot() {
    document.getElementById("editSlotModal").style.display = "none";
}


// Fungsi Upload, Lihat, Hapus
function uploadDokumen(kategoriId, slot) {
    let fileInput = document.createElement("input");
    fileInput.type = "file";
    fileInput.onchange = () => {
        let formData = new FormData();
        formData.append("kategori_id", kategoriId);
        formData.append("slot", slot);
        formData.append("file", fileInput.files[0]);

        fetch("upload_dokumen.php", {
            method: "POST",
            body: formData
        })
        .then(r => r.text())
        .then(res => {
            alert(res);
            editArsip(kategoriId); // Refresh modal
        });
    };
    fileInput.click();
}
function viewDokumen(kategoriId, slot) {
    alert(`Lihat dokumen kategori ${kategoriId}, slot ${slot}`);
}
function hapusDokumen(dokumenId, kategoriId) {
    if (!confirm("Yakin hapus dokumen ini?")) return;
    fetch("hapus_dokumen.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `id=${dokumenId}&kategori_id=${kategoriId}`
    })
    .then(r => r.text())
    .then(res => {
        alert(res);
        editArsip(kategoriId); // refresh modal
    });
}

function previewDokumen(filePath, fileName) {
    let previewBody = document.getElementById("previewBody");
    let downloadBtn = document.getElementById("downloadBtn");
    document.getElementById("previewTitle").textContent = fileName;

    // Reset konten
    previewBody.innerHTML = "";

    // Deteksi ekstensi file
    let ext = filePath.split('.').pop().toLowerCase();

    if (["jpg", "jpeg", "png", "gif", "bmp", "webp"].includes(ext)) {
        let img = document.createElement("img");
        img.src = filePath;
        img.style.maxWidth = "100%";
        img.style.borderRadius = "8px";
        previewBody.appendChild(img);
    } else {
        // Kalau bukan gambar, tampilkan link
        let link = document.createElement("a");
        link.href = filePath;
        link.target = "_blank";
        link.textContent = "Buka Dokumen";
        link.style.color = "blue";
        previewBody.appendChild(link);
    }

    // Set link download
    downloadBtn.href = filePath;
    downloadBtn.setAttribute("download", fileName);

    // Tampilkan modal
    document.getElementById("previewModal").style.display = "flex";
}

function closePreview() {
    document.getElementById("previewModal").style.display = "none";
}

</script>
</body>
</html>