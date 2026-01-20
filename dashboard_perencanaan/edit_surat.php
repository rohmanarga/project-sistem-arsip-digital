<?php
include '../koneksi.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: ../loginadmin.php");
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    exit('ID surat tidak ditemukan');
}

$stmt = $conn->prepare("SELECT * FROM surat WHERE id_surat = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    exit('Data surat tidak ditemukan');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Surat</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-r from-blue-300 via-blue-400 to-blue-500 min-h-screen p-6">

<div class="max-w-3xl mx-auto bg-white rounded-xl shadow-xl p-6">

<h2 class="text-xl font-bold mb-4 text-gray-700">
Edit Data Surat
</h2>

<form action="update_edit_surat.php"
      method="POST"
      enctype="multipart/form-data"
      class="grid grid-cols-2 gap-4">

<input type="hidden" name="id_surat" value="<?= $data['id_surat'] ?>">

<!-- NAMA SURAT -->
<div class="col-span-2">
<label class="text-sm font-semibold text-gray-600">Nama Surat</label>
<input type="text" name="nama_surat" required
       value="<?= htmlspecialchars($data['nama_surat']) ?>"
       class="border p-2 rounded w-full">
</div>

<!-- LINK DISPOSISI -->
<div>
<label class="text-sm font-semibold text-gray-600">Link Disposisi</label>
<input type="text" name="disposisi_link"
       value="<?= htmlspecialchars($data['disposisi_link']) ?>"
       class="border p-2 rounded w-full">
</div>

<!-- TGL MASUK -->
<div>
<label class="text-sm font-semibold text-gray-600">Tanggal Masuk</label>
<input type="date" name="tgl_masuk"
       value="<?= $data['tgl_masuk'] ?>"
       class="border p-2 rounded w-full">
</div>

<!-- TGL SURVEY -->
<div>
<label class="text-sm font-semibold text-gray-600">Tanggal Survey</label>
<input type="date" name="tgl_survey"
       value="<?= $data['tgl_survey'] ?>"
       class="border p-2 rounded w-full">
</div>

<!-- GAMBAR JAWABAN -->
<div>
<label class="text-sm font-semibold text-gray-600">Gambar Jawaban</label>
<input type="file" name="jawaban_gambar"
       accept=".jpg,.jpeg,.png,.pdf"
       class="border p-2 rounded w-full">
<?php if ($data['jawaban_gambar']) : ?>
<p class="text-xs mt-1">
File lama:
<a href="../uploads/<?= $data['jawaban_gambar'] ?>" target="_blank"
   class="text-blue-600 underline">Lihat</a>
</p>
<?php endif; ?>
</div>

<!-- RAB JAWABAN -->
<div>
<label class="text-sm font-semibold text-gray-600">RAB Jawaban</label>
<input type="number" name="jawaban_rab_nominal"
       value="<?= $data['jawaban_rab_nominal'] ?>"
       class="border p-2 rounded w-full">
</div>

<div>
<label class="text-sm font-semibold text-gray-600">Tanggal RAB</label>
<input type="date" name="jawaban_rab_tanggal"
       value="<?= $data['jawaban_rab_tanggal'] ?>"
       class="border p-2 rounded w-full">
</div>

<!-- ================= HPS ================= -->
<div class="col-span-2 mt-2">
<h3 class="text-sm font-bold text-gray-700 border-b pb-1">HPS</h3>
</div>

<div>
<label class="text-sm font-semibold text-gray-600">Gambar HPS</label>
<input type="file" name="hps_gambar"
       accept=".jpg,.jpeg,.png,.pdf"
       class="border p-2 rounded w-full">
<?php if ($data['hps_gambar']) : ?>
<p class="text-xs mt-1">
File lama:
<a href="../uploads/<?= $data['hps_gambar'] ?>" target="_blank"
   class="text-blue-600 underline">Lihat</a>
</p>
<?php endif; ?>
</div>

<div>
<label class="text-sm font-semibold text-gray-600">HPS Nominal</label>
<input type="number" name="hps_rab_nominal"
       value="<?= $data['hps_rab_nominal'] ?>"
       class="border p-2 rounded w-full">
</div>

<div>
<label class="text-sm font-semibold text-gray-600">Tanggal HPS</label>
<input type="date" name="hps_rab_tanggal"
       value="<?= $data['hps_rab_tanggal'] ?>"
       class="border p-2 rounded w-full">
</div>

<!-- BUTTON -->
<div class="col-span-2 flex justify-end gap-2 mt-4">
<a href="prosessurat.php"
   class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded">
Batal
</a>

<button type="submit"
        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded font-semibold">
Simpan Perubahan
</button>
</div>

</form>
</div>
</body>
</html>
