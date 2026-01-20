<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_barang       = $_POST['nama_barang'];
    $nomor_seri        = $_POST['nomor_seri'];
    $jenis_barang      = $_POST['jenis_barang'];
    $tanggal_terpasang = $_POST['tanggal_terpasang'];
    $tempat_terpasang  = $_POST['tempat_terpasang'];
    $kondisi           = $_POST['kondisi'];
    $keterangan        = $_POST['keterangan'];
    $kategori          = $_POST['kategori']; // Tambahan kategori

    // --- Proses Upload Gambar ---
    $gambar = null;
    if (!empty($_FILES['gambar']['name'])) {
        $targetDir = "../uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $fileName = time() . "_" . basename($_FILES["gambar"]["name"]);
        $targetFilePath = $targetDir . $fileName;
        $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

        // Cek format file (hanya gambar)
        $allowTypes = array('jpg','jpeg','png','gif');
        if (in_array($fileType, $allowTypes)) {
            if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $targetFilePath)) {
                $gambar = $fileName;
            } else {
                echo "Gagal upload gambar.";
                exit;
            }
        } else {
            echo "Format file tidak didukung. Hanya JPG, JPEG, PNG, GIF.";
            exit;
        }
    }

    // --- Simpan ke Database ---
    $sql = "INSERT INTO barang_produksi 
        (nama_barang, nomor_seri, jenis_barang, tanggal_terpasang, tempat_terpasang, kondisi, keterangan, gambar, kategori) 
        VALUES 
        ('$nama_barang', '$nomor_seri', '$jenis_barang', '$tanggal_terpasang', '$tempat_terpasang', '$kondisi', '$keterangan', '$gambar', '$kategori')";

    if ($conn->query($sql) === TRUE) {
        header("Location: dashboard_barang_produksi.php?status=sukses");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>
