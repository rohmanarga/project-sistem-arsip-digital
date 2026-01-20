<?php
include '../koneksi.php';
session_start();

// Cek login admin
if (!isset($_SESSION['user'])) {
    header("Location: ../loginuser.php");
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
<title>Form Input SPL Unit</title>

<!-- TAILWIND -->
<script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-gradient-to-r from-blue-300 via-blue-400 to-blue-500 min-h-screen p-6">

<!-- Tombol Back -->
<button onclick="window.location.href='spl_unit.php'" 
        class="fixed top-6 left-6 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg shadow z-50">
    Back
</button>

<!-- Container -->
<div class="bg-white mx-auto mt-16 max-w-3xl p-8 rounded-2xl shadow-2xl">

    <h2 class="text-2xl font-bold text-blue-700 text-center mb-6">
        Form Input SPL Unit
    </h2>

    <form action="proses_simpan_spl_user.php" method="POST" enctype="multipart/form-data">

        <!-- Nama Unit -->
        <div class="mb-5">
            <label class="font-semibold text-gray-700 mb-1 block">Nama Unit</label>
            <select name="nama_unit" required
                class="w-full px-4 py-2 border rounded-lg bg-gray-50 focus:ring-2 focus:ring-blue-500 outline-none">
                <option value="">-- Pilih Nama Unit --</option>
                <option value="Sleman BNA">Sleman BNA</option>
                <option value="Tridadi">Tridadi</option>
                <option value="Minomartani / Ngaglik">Minomartani / Ngaglik</option>
                <option value="Pakem / Turi">Pakem / Turi</option>
                <option value="Ngemplak / Bimomartani">Ngemplak / Bimomartani</option>
                <option value="Kalasan">Kalasan</option>
                <option value="Prambanan">Prambanan</option>
                <option value="Mlati">Mlati</option>
                <option value="Nogotirto">Nogotirto</option>
                <option value="Sidomoyo">Sidomoyo</option>
                <option value="Gamping">Gamping</option>
                <option value="Tambakrejo">Tambakrejo</option>
                <option value="Godean">Godean</option>
            </select>
        </div>

        <!-- Upload SPL -->
        <div class="mb-5">
            <label class="font-semibold text-gray-700 mb-1 block">Upload SPL</label>
            <input type="file" name="file_spl" required
                   class="w-full px-4 py-2 border rounded-lg bg-gray-50">
        </div>

        <!-- Upload KTP -->
        <div class="mb-5">
            <label class="font-semibold text-gray-700 mb-1 block">Upload KTP Pemohon</label>
            <input type="file" name="file_ktp" required
                   class="w-full px-4 py-2 border rounded-lg bg-gray-50">
        </div>

        <!-- Upload Map Lokasi -->
        <div class="mb-5">
            <label class="font-semibold text-gray-700 mb-1 block">Upload Map / Peta Lokasi</label>
            <input type="file" name="file_map" required
                   class="w-full px-4 py-2 border rounded-lg bg-gray-50">
        </div>


        <!-- Tombol -->
        <div class="flex justify-center gap-4 mt-8">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg shadow font-semibold">
                Save
            </button>

            <a href="dashboard_spl_unit_user.php"
               class="bg-red-500 hover:bg-red-600 text-white px-6 py-2 rounded-lg shadow font-semibold">
                Cancel
            </a>
        </div>

    </form>
</div>

</body>
</html>
