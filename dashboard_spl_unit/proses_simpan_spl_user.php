<?php
// Koneksi ke database
$koneksi = new mysqli("localhost", "root", "", "pdam");

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Ambil data form
$nama_unit = $_POST['nama_unit'];

// Fungsi upload file
function upload_file($file_input_name, $folder)
{
    $file_name = $_FILES[$file_input_name]['name'];
    $file_tmp  = $_FILES[$file_input_name]['tmp_name'];

    // Ambil ekstensi
    $ext = pathinfo($file_name, PATHINFO_EXTENSION);

    // Validasi ekstensi (hanya file umum)
    $allowed = ['pdf', 'jpg', 'jpeg', 'png'];
    if (!in_array(strtolower($ext), $allowed)) {
        echo "<script>alert('Format file tidak diperbolehkan!');history.back();</script>";
        exit;
    }

    // Rename file (biar unik)
    $new_name = $folder . "_" . time() . "_" . rand(1000, 9999) . "." . $ext;

    // Path tujuan
    $upload_path = "uploads/$folder/" . $new_name;

    // Proses upload
    move_uploaded_file($file_tmp, $upload_path);

    return $upload_path;
}

// Upload semua file
$file_spl    = upload_file('file_spl', 'spl');
$file_ktp    = upload_file('file_ktp', 'ktp');
$file_map    = upload_file('file_map', 'map');

// Insert ke database
$sql = "INSERT INTO spl_unit (nama_unit, file_spl, file_ktp, file_map)
        VALUES ('$nama_unit', '$file_spl', '$file_ktp', '$file_map')";

if ($koneksi->query($sql) === TRUE) {
    echo "<script>alert('Data berhasil disimpan!');window.location='dashboard_spl_unit_user.php';</script>";
} else {
    echo "Error: " . $sql . "<br>" . $koneksi->error;
}

$koneksi->close();
?>
