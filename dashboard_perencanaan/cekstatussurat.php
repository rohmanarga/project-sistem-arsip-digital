<?php
include '../koneksi.php';
session_start();

// Cek login admin
if (!isset($_SESSION['admin'])) {
    header("Location: ../loginadmin.php");
    exit;
}

/* ================== HELPER WARNA ================== */
function statusSudahBelumBadge($status) {
    return strtolower($status) == 'sudah'
        ? '<span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Sudah</span>'
        : '<span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">Belum</span>';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Cek Status Surat</title>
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
</style>
</head>

<body class="bg-gradient-to-r from-blue-300 via-blue-400 to-blue-500 min-h-screen p-6">

<!-- BACK -->
<button onclick="window.location.href='dashboard_perencanaan.php'"
class="fixed top-6 left-6 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow z-50">
Back
</button>

<h1 class="text-2xl font-bold text-white text-center mb-6">
Cek Status Surat
</h1>

<div class="bg-white rounded-2xl shadow-2xl p-6 max-w-full mx-auto">

<div class="flex justify-between items-center mb-4">
  <input id="searchInput" type="text" placeholder="Cari surat..."
    class="border px-3 py-2 rounded-lg w-64 focus:ring-2 focus:ring-blue-500">
</div>

<div class="overflow-x-auto">
<table class="table-auto w-full border border-blue-300 text-sm">

<thead class="text-white text-xs">
<tr class="bg-gradient-to-r from-blue-400 to-blue-600">
<th rowspan="3">No</th>
<th rowspan="3">Nama</th>
<th colspan="2">Disposisi</th>
<th rowspan="3">Tanggal<br>Survey</th>
<th colspan="3">Jawaban</th>
<th colspan="4">Perizinan Jalan</th>
<th colspan="3">HPS</th>
<th rowspan="3">Rilis</th>
</tr>

<tr class="bg-gradient-to-r from-blue-400 to-blue-600">
<th rowspan="2">Link</th>
<th rowspan="2">Tgl Masuk</th>
<th rowspan="2">Gambar</th>
<th colspan="2">RAB</th>
<th rowspan="2">Pengajuan</th>
<th rowspan="2">Survey</th>
<th rowspan="2">Revisi</th>
<th rowspan="2">Terbit</th>
<th rowspan="2">Gambar</th>
<th colspan="2">RAB</th>
</tr>

<tr class="bg-gradient-to-r from-blue-400 to-blue-600">
<th>Nominal</th>
<th>Tanggal</th>
<th>Nominal</th>
<th>Tanggal</th>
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
<td><?= $no++ ?></td>
<td><?= htmlspecialchars($row['nama_surat']) ?></td>

<td>
<?php if ($row['disposisi_link']) : ?>
<a href="<?= $row['disposisi_link'] ?>" target="_blank"
 class="bg-blue-600 hover:bg-blue-700 text-white text-xs px-3 py-1 rounded-lg">
Lihat
</a>
<?php else : ?>-<?php endif; ?>
</td>

<td><?= $row['tgl_masuk'] ? date('d/m/Y', strtotime($row['tgl_masuk'])) : '-' ?></td>
<td><?= $row['tgl_survey'] ? date('d/m/Y', strtotime($row['tgl_survey'])) : '-' ?></td>

<td>
<?php if ($row['jawaban_gambar']) : ?>
<a href="../uploads/<?= $row['jawaban_gambar'] ?>" target="_blank"
 class="bg-green-600 hover:bg-green-700 text-white text-xs px-3 py-1 rounded-lg">
Lihat
</a>
<?php else : ?>-<?php endif; ?>
</td>

<td><?= $row['jawaban_rab_nominal'] ? number_format($row['jawaban_rab_nominal'],0,',','.') : '-' ?></td>
<td><?= $row['jawaban_rab_tanggal'] ? date('d/m/Y', strtotime($row['jawaban_rab_tanggal'])) : '-' ?></td>

<td><?= statusSudahBelumBadge($row['izin_pengajuan_status']) ?></td>
<td><?= statusSudahBelumBadge($row['izin_survey_status']) ?></td>
<td><?= statusSudahBelumBadge($row['izin_revisi_status']) ?></td>
<td><?= statusSudahBelumBadge($row['izin_terbit_status']) ?></td>

<td>
<?php if ($row['hps_gambar']) : ?>
<a href="../uploads/<?= $row['hps_gambar'] ?>" target="_blank"
 class="bg-purple-600 hover:bg-purple-700 text-white text-xs px-3 py-1 rounded-lg">
Lihat
</a>
<?php else : ?>-<?php endif; ?>
</td>

<td><?= $row['hps_rab_nominal'] ? number_format($row['hps_rab_nominal'],0,',','.') : '-' ?></td>
<td><?= $row['hps_rab_tanggal'] ? date('d/m/Y', strtotime($row['hps_rab_tanggal'])) : '-' ?></td>

<td><?= statusSudahBelumBadge($row['rilis_status']) ?></td>
</tr>

<?php endwhile; else: ?>
<tr>
<td colspan="19" class="py-4 text-gray-500">Belum ada data</td>
</tr>
<?php endif; ?>
</tbody>
</table>
</div>
</div>

<script>
document.getElementById("searchInput").addEventListener("keyup", function(){
  let key = this.value.toLowerCase();
  document.querySelectorAll("#dataTable tr").forEach(row=>{
    row.style.display = row.textContent.toLowerCase().includes(key) ? "" : "none";
  });
});
</script>

</body>
</html>
