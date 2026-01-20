<?php
include '../koneksi.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: ../loginadmin.php");
    exit;
}

/* ================== HELPER WARNA ================== */
function statusColorSelect($status) {
    $status = strtolower(trim($status));
    if ($status == 'selesai') return 'bg-green-100 border-green-500 text-green-700';
    if ($status == 'proses') return 'bg-yellow-100 border-yellow-500 text-yellow-700';
    if ($status == 'belum') return 'bg-red-100 border-red-500 text-red-700';
    return 'bg-gray-100 border-gray-300 text-gray-700';
}

function statusSudahBelum($status) {
    return strtolower($status) == 'sudah'
        ? 'bg-green-100 border-green-500 text-green-700'
        : 'bg-red-100 border-red-500 text-red-700';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Proses Surat</title>
<script src="https://cdn.tailwindcss.com"></script>

<style>
table {
    border-collapse: collapse;
    width: 100%;
    min-width: 1600px;
}
th, td {
    border: 1px solid #cbd5e1;
    padding: 8px 6px;
    text-align: center;
    white-space: nowrap;
}
thead th {
    font-size: 12px;
    font-weight: 700;
}
tbody td {
    font-size: 13px;
}
select.status-dropdown {
    width: 100%;
    min-width: 90px;
    padding: 6px;
    font-weight: 600;
    border-radius: 8px;
}
</style>
</head>

<body class="bg-gradient-to-r from-blue-300 via-blue-400 to-blue-500 min-h-screen p-6">

<!-- BACK -->
<button onclick="window.location.href='dashboard_perencanaan.php'"
class="fixed top-6 left-6 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow z-50">
Back
</button>

<h1 class="text-2xl font-bold text-white text-center mb-6">
Proses Surat - Bagian Perencanaan
</h1>

<div class="bg-white rounded-2xl shadow-2xl p-6 max-w-full mx-auto">

<div class="flex justify-between items-center mb-4">
  <input id="searchInput" type="text" placeholder="Cari surat..."
    class="border px-3 py-2 rounded-lg w-64 focus:ring-2 focus:ring-blue-500">

  <button onclick="openAddModal()"
    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-semibold shadow">
    + Tambah Surat
  </button>
</div>

<div class="overflow-x-auto">
<table class="table-auto w-full border border-blue-300 text-sm">

<thead class="text-white text-xs">
<tr class="bg-gradient-to-r from-blue-400 to-blue-600">
<th rowspan="3" class="border">No</th>
<th rowspan="3" class="border">Nama</th>
<th colspan="2" class="border">Disposisi</th>
<th rowspan="3" class="border">Tanggal<br>Survey</th>
<th colspan="3" class="border">Jawaban</th>
<th colspan="4" class="border">Perizinan Jalan</th>
<th colspan="3" class="border">HPS</th>
<th rowspan="3" class="border">Rilis</th>
<th rowspan="3" class="border">Aksi</th>
</tr>

<tr class="bg-gradient-to-r from-blue-400 to-blue-600">
<th rowspan="2" class="border">Link</th>
<th rowspan="2" class="border">Tgl Masuk</th>
<th rowspan="2" class="border">Gambar</th>
<th colspan="2" class="border">RAB</th>
<th rowspan="2" class="border">Pengajuan</th>
<th rowspan="2" class="border">Survey</th>
<th rowspan="2" class="border">Revisi</th>
<th rowspan="2" class="border">Terbit</th>
<th rowspan="2" class="border">Gambar</th>
<th colspan="2" class="border">RAB</th>
</tr>

<tr class="bg-gradient-to-r from-blue-400 to-blue-600">
<th class="border">Nominal</th>
<th class="border">Tanggal</th>
<th class="border">Nominal</th>
<th class="border">Tanggal</th>
</tr>
</thead>

<tbody id="dataTable">
<?php
$no = 1;
$q = $conn->query("SELECT * FROM surat ORDER BY id_surat ASC");
if ($q && $q->num_rows > 0):
while ($row = $q->fetch_assoc()):
?>
<tr class="hover:bg-blue-50">
<td class="border"><?= $no++ ?></td>
<td class="border"><?= htmlspecialchars($row['nama_surat']) ?></td>
<td class="border">
<?php if ($row['disposisi_link']) : ?>
  <a href="<?= $row['disposisi_link'] ?>" target="_blank"
   class="inline-block bg-blue-600 hover:bg-blue-700 text-white text-xs px-3 py-1 rounded-lg shadow">
   Lihat
</a>

<?php else : ?>
  -
<?php endif; ?>
</td>

<td class="border">
<?= $row['tgl_masuk'] ? date('d/m/Y', strtotime($row['tgl_masuk'])) : '-' ?>
</td>

<td class="border">
<?= $row['tgl_survey'] ? date('d/m/Y', strtotime($row['tgl_survey'])) : '-' ?>
</td>


<td class="border">
<?php if ($row['jawaban_gambar']) : ?>
  <a href="../uploads/<?= $row['jawaban_gambar'] ?>" target="_blank"
   class="inline-block bg-green-600 hover:bg-green-700 text-white text-xs px-3 py-1 rounded-lg shadow">
   Lihat
</a>

<?php else : ?>
  -
<?php endif; ?>
</td>


<td class="border">
<?= $row['jawaban_rab_nominal']
  ? number_format($row['jawaban_rab_nominal'],0,',','.')
  : '-' ?>
</td>

<td class="border">
<?= $row['jawaban_rab_tanggal']
  ? date('d/m/Y', strtotime($row['jawaban_rab_tanggal']))
  : '-' ?>
</td>



<td class="border">
<form method="POST" action="update_status.php">
<input type="hidden" name="id_surat" value="<?= $row['id_surat'] ?>">
<input type="hidden" name="kolom" value="izin_pengajuan_status">
<select name="status" onchange="this.form.submit()"
class="status-dropdown <?= statusSudahBelum($row['izin_pengajuan_status']) ?>">
<option value="belum" <?= $row['izin_pengajuan_status']=='belum'?'selected':'' ?>>
  Belum
</option>
<option value="sudah" <?= $row['izin_pengajuan_status']=='sudah'?'selected':'' ?>>
  Sudah
</option>

</select>
</form>
</td>

<td class="border">
<form method="POST" action="update_status.php">
<input type="hidden" name="id_surat" value="<?= $row['id_surat'] ?>">
<input type="hidden" name="kolom" value="izin_survey_status">
<select name="status" onchange="this.form.submit()"
class="status-dropdown <?= statusSudahBelum($row['izin_survey_status']) ?>">
<option value="belum" <?= $row['izin_survey_status']=='belum'?'selected':'' ?>>Belum</option>
<option value="sudah" <?= $row['izin_survey_status']=='sudah'?'selected':'' ?>>Sudah</option>
</select>
</form>
</td>

<td class="border">
<form method="POST" action="update_status.php">
<input type="hidden" name="id_surat" value="<?= $row['id_surat'] ?>">
<input type="hidden" name="kolom" value="izin_revisi_status">
<select name="status" onchange="this.form.submit()"
class="status-dropdown <?= statusSudahBelum($row['izin_revisi_status']) ?>">
<option value="belum" <?= $row['izin_revisi_status']=='belum'?'selected':'' ?>>
  Belum
</option>
<option value="sudah" <?= $row['izin_revisi_status']=='sudah'?'selected':'' ?>>
  Sudah
</option>
</select>
</form>
</td>

<td class="border">
<form method="POST" action="update_status.php">
<input type="hidden" name="id_surat" value="<?= $row['id_surat'] ?>">
<input type="hidden" name="kolom" value="izin_terbit_status">
<select name="status" onchange="this.form.submit()"
class="status-dropdown <?= statusSudahBelum($row['izin_terbit_status']) ?>">
<option value="belum" <?= $row['izin_terbit_status']=='belum'?'selected':'' ?>>
  Belum
</option>
<option value="sudah" <?= $row['izin_terbit_status']=='sudah'?'selected':'' ?>>
  Sudah
</option>

</select>
</form>
</td>

<td class="border">
<?php if ($row['hps_gambar']) : ?>
  <a href="../uploads/<?= $row['hps_gambar'] ?>" target="_blank"
   class="inline-block bg-purple-600 hover:bg-purple-700 text-white text-xs px-3 py-1 rounded-lg shadow">
   Lihat
</a>

<?php else : ?>
  -
<?php endif; ?>
</td>



<td class="border">
<?= $row['hps_rab_nominal']
  ? number_format($row['hps_rab_nominal'],0,',','.')
  : '-' ?>
</td>

<td class="border">
<?= $row['hps_rab_tanggal']
  ? date('d/m/Y', strtotime($row['hps_rab_tanggal']))
  : '-' ?>
</td>

<td class="border">
<form method="POST" action="update_status.php">
<input type="hidden" name="id_surat" value="<?= $row['id_surat'] ?>">
<input type="hidden" name="kolom" value="rilis_status">

<select name="status"
        onchange="this.form.submit()"
        class="status-dropdown <?= statusSudahBelum($row['rilis_status']) ?>">

<option value="belum" <?= $row['rilis_status']=='belum'?'selected':'' ?>>
  Belum
</option>

<option value="sudah" <?= $row['rilis_status']=='sudah'?'selected':'' ?>>
  Sudah
</option>

</select>
</form>
</td>


<td class="border">
<div class="flex justify-center gap-2">

  <!-- EDIT -->
  <a href="edit_surat.php?id=<?= $row['id_surat'] ?>"
     class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-xs shadow">
     Edit
  </a>

  <!-- HAPUS -->
  <form action="hapus_surat.php" method="POST"
        onsubmit="return confirm('Yakin ingin menghapus surat ini?');">
    <input type="hidden" name="id_surat" value="<?= $row['id_surat'] ?>">
    <button type="submit"
            class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs shadow">
      Hapus
    </button>
  </form>

</div>
</td>

</tr>
<?php endwhile; else: ?>
<tr><td colspan="20" class="py-4 text-gray-500">Belum ada data</td></tr>
<?php endif; ?>
</tbody>
</table>
</div>
</div>

<!-- ================= MODAL TAMBAH SURAT ================= -->
<div id="addModal"
     class="hidden fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50">

  <div class="bg-white rounded-xl shadow-xl w-full max-w-3xl p-6">
    <h2 class="text-xl font-bold mb-4 text-gray-700">
      Tambah Data Surat
    </h2>

        <form action="tambah_surat.php"
          method="POST"
          enctype="multipart/form-data"
          class="grid grid-cols-2 gap-4">

      <!-- NAMA SURAT (WAJIB) -->
      <div class="col-span-2">
        <label class="text-sm font-semibold text-gray-600">
          Nama Surat <span class="text-red-500">*</span>
        </label>
        <input type="text" name="nama_surat" required
              placeholder="Contoh: Permohonan Izin Galian"
              class="border p-2 rounded w-full focus:ring-2 focus:ring-blue-500">
      </div>

      <!-- LINK DISPOSISI -->
      <div>
        <label class="text-sm font-semibold text-gray-600">Link Disposisi</label>
        <input type="text" name="disposisi_link"
              placeholder="https://..."
              class="border p-2 rounded w-full">
      </div>

      <!-- TANGGAL MASUK (WAJIB, DEFAULT HARI INI) -->
      <div>
        <label class="text-sm font-semibold text-gray-600">
          Tanggal Masuk <span class="text-red-500">*</span>
        </label>
        <input type="date" name="tgl_masuk" required
              value="<?= date('Y-m-d') ?>"
              class="border p-2 rounded w-full">
      </div>

      <!-- TANGGAL SURVEY -->
      <div>
        <label class="text-sm font-semibold text-gray-600">Tanggal Survey</label>
        <input type="date" name="tgl_survey"
              class="border p-2 rounded w-full">
      </div>

      <!-- GAMBAR JAWABAN -->
      <div>
        <label class="text-sm font-semibold text-gray-600">Gambar Jawaban</label>
        <input type="file" name="jawaban_gambar"
              accept=".jpg,.jpeg,.png,.pdf"
              class="border p-2 rounded w-full">
        <p class="text-xs text-gray-400 mt-1">
          jpg / png / pdf
        </p>
      </div>

      <!-- RAB JAWABAN -->
      <div>
        <label class="text-sm font-semibold text-gray-600">RAB Jawaban (Nominal)</label>
        <input type="number" name="jawaban_rab_nominal"
              placeholder="Contoh: 15000000"
              class="border p-2 rounded w-full">
      </div>

      <!-- TANGGAL RAB -->
      <div>
        <label class="text-sm font-semibold text-gray-600">Tanggal RAB</label>
        <input type="date" name="jawaban_rab_tanggal"
              class="border p-2 rounded w-full">
      </div>

      <!-- ================= HPS ================= -->
      <div class="col-span-2 mt-2">
        <h3 class="text-sm font-bold text-gray-700 border-b pb-1">
          HPS
        </h3>
      </div>

      <!-- HPS GAMBAR -->
      <div>
        <label class="text-sm font-semibold text-gray-600">Gambar HPS</label>
        <input type="file" name="hps_gambar"
              accept=".jpg,.jpeg,.png,.pdf"
              class="border p-2 rounded w-full">
        <p class="text-xs text-gray-400 mt-1">
          jpg / png / pdf
        </p>
      </div>

      <!-- HPS RAB NOMINAL -->
      <div>
        <label class="text-sm font-semibold text-gray-600">HPS Nominal</label>
        <input type="number" name="hps_rab_nominal"
              placeholder="Contoh: 25000000"
              class="border p-2 rounded w-full">
      </div>

      <!-- HPS RAB TANGGAL -->
      <div>
        <label class="text-sm font-semibold text-gray-600">Tanggal HPS</label>
        <input type="date" name="hps_rab_tanggal"
              class="border p-2 rounded w-full">
      </div>


      <!-- INFO STATUS -->
      <div class="col-span-2 bg-blue-50 border border-blue-200 rounded p-3 text-sm text-blue-700">
        Status izin <b>Pengajuan, Survey, Revisi, Terbit</b> akan otomatis diset ke
        <b>Belum</b> setelah data disimpan.
      </div>

      <!-- TOMBOL -->
      <div class="col-span-2 flex justify-end gap-2 pt-2">
        <button type="button"
                onclick="closeAddModal()"
                class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded">
          Batal
        </button>

        <button type="submit"
                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded font-semibold">
          Simpan
        </button>
      </div>

    </form>
  </div>
</div>


<script>
document.getElementById("searchInput").addEventListener("keyup", function(){
let key = this.value.toLowerCase();
document.querySelectorAll("#dataTable tr").forEach(row=>{
row.style.display = row.textContent.toLowerCase().includes(key) ? "" : "none";
});
});

function openAddModal() {
    document.getElementById('addModal').classList.remove('hidden');
}
function closeAddModal() {
    document.getElementById('addModal').classList.add('hidden');
}

</script>

</body>
</html>
