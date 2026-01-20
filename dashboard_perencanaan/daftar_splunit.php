<?php
include '../koneksi.php';
session_start();

// Cek login admin
if (!isset($_SESSION['admin'])) {
    header("Location: ../loginadmin.php");
    exit;
}

// Ambil data SPL dari database
$result = $conn->query("SELECT * FROM spl_unit ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar SPL Unit</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-r from-blue-300 via-blue-400 to-blue-500 min-h-screen p-6">

  <!-- Tombol Kembali -->
  <button onclick="window.location.href='dashboard_perencanaan.php'" 
          class="fixed top-6 left-6 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg shadow z-50">
    Back
  </button>

  <div class="flex items-center justify-center mb-6">
    <h1 class="text-2xl font-bold text-white text-center">Daftar SPL Unit</h1>
  </div>

  <div class="bg-white shadow-2xl rounded-2xl p-6 max-w-6xl mx-auto">

    <div class="flex justify-between items-center mb-4">
      <input 
        type="text" 
        id="searchInput" 
        placeholder="Cari unit..."
        class="px-3 py-2 border border-gray-300 rounded-lg w-64 focus:outline-none focus:ring-2 focus:ring-blue-500"
      >
    </div>

    <div class="overflow-x-auto">
      <table class="table-auto w-full border border-blue-300 rounded-xl text-sm shadow-md">
        <thead>
          <tr class="bg-gradient-to-r from-blue-400 to-blue-600 text-white">
            <th class="border px-3 py-2">No</th>
            <th class="border px-3 py-2">Nama Unit</th>
            <th class="border px-3 py-2">Tanggal Input</th>
            <th class="border px-3 py-2">KTP</th>
            <th class="border px-3 py-2">SPL</th>
            <th class="border px-3 py-2">MAP</th>
            <th class="border px-3 py-2">RAB</th>
            <th class="border px-3 py-2">Download</th>
            <th class="border px-3 py-2">Proses</th>
            <th class="border px-3 py-2">Hapus</th>
          </tr>
        </thead>

        <tbody id="dataTable" class="text-gray-700">

<?php
$no = 1;
if ($result && $result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {

    // ================================
    // PERBAIKAN PATH FILE BAGIAN PENTING
    // ================================
    $path_ktp = "../dashboard_spl_unit/" . $row['file_ktp'];
    $path_spl = "../dashboard_spl_unit/" . $row['file_spl'];
    $path_map = "../dashboard_spl_unit/" . $row['file_map'];
    $path_rab = !empty($row['file_rab']) ? "../dashboard_spl_unit/" . $row['file_rab'] : "";
?>
          <tr class="hover:bg-blue-50 text-center transition">
            <td class="border px-3 py-2"><?= $no ?></td>
            <td class="border px-3 py-2"><?= htmlspecialchars($row['nama_unit']) ?></td>

            <td class="border px-3 py-2"><?= htmlspecialchars($row['created_at']) ?></td>

            <!-- BUTTON KTP -->
            <td class="border px-3 py-2">
              <a href="<?= $path_ktp ?>" target="_blank"
                 class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-lg text-xs shadow">
                Lihat
              </a>
            </td>

            <!-- BUTTON SPL -->
            <td class="border px-3 py-2">
              <a href="<?= $path_spl ?>" target="_blank"
                 class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-lg text-xs shadow">
                Lihat
              </a>
            </td>

            <!-- BUTTON MAP -->
            <td class="border px-3 py-2">
              <a href="<?= $path_map ?>" target="_blank"
                 class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-lg text-xs shadow">
                Lihat
              </a>
            </td>

            <!-- BUTTON RAB -->
            <td class="border px-3 py-2">

              <!-- Tombol Upload RAB -->
              <button onclick="openModalRab(<?= $row['id'] ?>)"
                class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-lg text-xs shadow block mb-1">
                Upload RAB
              </button>


              <!-- Tombol Lihat RAB -->
              <?php if (!empty($row['file_rab'])) { 
                  $path_rab = "../dashboard_spl_unit/" . $row['file_rab'];
              ?>
                <a href="<?= $path_rab ?>" target="_blank"
                  class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-lg text-xs shadow block">
                  Lihat RAB
                </a>
              <?php } else { ?>
                <span class="text-gray-400 text-xs italic block text-center">Belum ada RAB</span>
              <?php } ?>

            </td>

            <td class="border px-3 py-2">
              <a href="download_zip.php?id=<?= $row['id'] ?>"
                class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded-lg text-xs shadow">
                ZIP
              </a>
            </td>

            <!-- Tombol Proses -->
            <td class="border px-3 py-2">

              <!-- Tampilkan status proses -->
              <span class="
                  px-3 py-1 rounded-lg text-white text-xs shadow font-semibold
                  <?php 
                    if ($row['proses'] == 'Permintaan RAB') echo 'bg-blue-600';
                    else if ($row['proses'] == 'Terkirim Hublang') echo 'bg-green-600';
                    else echo 'bg-gray-500';
                  ?>">
                <?= !empty($row['proses']) ? $row['proses'] : 'Belum diproses' ?>
              </span>

              <!-- Tombol ubah proses -->
              <button onclick="openModal(<?= $row['id'] ?>)" 
                class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-lg text-xs shadow ml-2">
                Ubah
              </button>
              <!-- BUTTON HAPUS -->
              <td class="border px-3 py-2">
                <button 
                  onclick="openDeleteModal(<?= $row['id'] ?>)" 
                  class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg text-xs shadow">
                  Hapus
                </button>
              </td>
            </td>
          </tr>
<?php
    $no++;
  }
} else {
  echo "<tr><td colspan='7' class='text-center py-4 text-gray-500'>Belum ada data</td></tr>";
}
?>

        </tbody>
      </table>
    </div>
  </div>

  <!-- Modal -->
  <div id="modalPopup" class="fixed inset-0 hidden bg-black bg-opacity-40 backdrop-blur-sm flex items-center justify-center z-50">
    <div class="bg-white w-80 p-6 rounded-xl shadow-2xl text-center animate-fadeIn">
      <h2 class="text-lg font-semibold text-gray-700 mb-4">Pilih Proses</h2>

      <a id="btnRab" href="#" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg mb-2 block">Permintaan RAB</a>
      <a id="btnHublang" href="#" class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg mb-4 block">Terkirim Hublang</a>

      <button onclick="closeModal()" class="w-full bg-gray-400 hover:bg-gray-500 text-white py-2 rounded-lg">Tutup</button>
    </div>
  </div>
  <!-- Modal Upload RAB -->
  <div id="modalUploadRab" class="fixed inset-0 hidden bg-black bg-opacity-40 backdrop-blur-sm flex items-center justify-center z-50">
    <div class="bg-white w-96 p-6 rounded-xl shadow-2xl text-center animate-fadeIn">
      <h2 class="text-lg font-semibold text-gray-700 mb-4">Upload RAB</h2>

      <form action="upload_rab.php" method="POST" enctype="multipart/form-data">
          <input type="hidden" id="rabId" name="id">

          <input 
            type="file" 
            name="rab_file" 
            required
            class="border p-2 w-full mb-4 rounded-lg"
          >

          <button type="submit"
            class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg mb-2">
            Upload
          </button>

          <button type="button" onclick="closeModalRab()"
            class="w-full bg-gray-400 hover:bg-gray-500 text-white py-2 rounded-lg">
            Tutup
          </button>
      </form>
    </div>
  </div>
  <!-- Modal Hapus -->
  <div id="modalDelete" class="fixed inset-0 hidden bg-black bg-opacity-40 backdrop-blur-sm flex items-center justify-center z-50">
    <div class="bg-white w-80 p-6 rounded-xl shadow-2xl text-center animate-fadeIn">
      <h2 class="text-lg font-semibold text-gray-700 mb-4">Yakin ingin menghapus?</h2>

      <form action="hapus_spl.php" method="POST">
        <input type="hidden" id="deleteId" name="id">

        <button type="submit"
          class="w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded-lg mb-2">
          Hapus
        </button>

        <button type="button" onclick="closeDeleteModal()"
          class="w-full bg-gray-400 hover:bg-gray-500 text-white py-2 rounded-lg">
          Batal
        </button>
      </form>
    </div>
  </div>



<script>
function openModalRab(id) {
  document.getElementById("rabId").value = id;
  document.getElementById("modalUploadRab").classList.remove("hidden");
}

function closeModalRab() {
  document.getElementById("modalUploadRab").classList.add("hidden");
}

function openModal(id) {
  document.getElementById("btnRab").onclick = () => updateProses(id, 'Permintaan RAB');
  document.getElementById("btnHublang").onclick = () => updateProses(id, 'Terkirim Hublang');
  document.getElementById("modalPopup").classList.remove("hidden");
}

function updateProses(id, proses) {
  fetch("update_proses.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: "id=" + id + "&proses=" + encodeURIComponent(proses)
  })
  .then(res => res.text())
  .then(resp => {
    if (resp.trim() === "OK") {
      closeModal();
      setTimeout(() => location.reload(), 200);
    } else {
      alert("Gagal mengubah proses");
    }
  });
}


function closeModal() {
  document.getElementById("modalPopup").classList.add("hidden");
}

// Search
document.getElementById("searchInput").addEventListener("keyup", function () {
  let keyword = this.value.toLowerCase();
  let rows = document.querySelectorAll("#dataTable tr");
  rows.forEach(row => row.style.display = row.textContent.toLowerCase().includes(keyword) ? "" : "none");
});

function openDeleteModal(id) {
  document.getElementById("deleteId").value = id;
  document.getElementById("modalDelete").classList.remove("hidden");
}

function closeDeleteModal() {
  document.getElementById("modalDelete").classList.add("hidden");
}

</script>

<style>
@keyframes fadeIn { from{opacity:0;transform:scale(.9)} to{opacity:1;transform:scale(1)} }
.animate-fadeIn { animation: fadeIn .2s ease-in-out; }
</style>

</body>
</html>
