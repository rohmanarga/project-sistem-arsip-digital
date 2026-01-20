<?php
include '../koneksi.php';
session_start();

/* ================= CEK LOGIN ================= */
if (!isset($_SESSION['admin'])) {
    header("Location: ../loginadmin.php");
    exit;
}

/* ================= VALIDASI INPUT ================= */
$id     = $_POST['id_surat'] ?? null;
$kolom  = $_POST['kolom'] ?? null;
$status = $_POST['status'] ?? null;

if (!$id || !$kolom || !$status) {
    exit('Data tidak lengkap');
}

/* ================= KOLOM DIIZINKAN ================= */
$allowed_columns = [
    'izin_pengajuan_status',
    'izin_survey_status',
    'izin_revisi_status',
    'izin_terbit_status',
    'rilis_status'
];

if (!in_array($kolom, $allowed_columns)) {
    exit('Kolom tidak valid');
}

/* ================= STATUS DIIZINKAN ================= */
$allowed_status = ['belum', 'sudah'];

if (!in_array($status, $allowed_status)) {
    exit('Status tidak valid');
}

/* ================= ATURAN KHUSUS RILIS ================= */
if ($kolom === 'rilis_status' && $status === 'sudah') {

    $cek = $conn->prepare("
        SELECT 
            izin_pengajuan_status,
            izin_survey_status,
            izin_revisi_status,
            izin_terbit_status
        FROM surat
        WHERE id_surat = ?
    ");
    $cek->bind_param("i", $id);
    $cek->execute();
    $data = $cek->get_result()->fetch_assoc();

    if (
        $data['izin_pengajuan_status'] !== 'sudah' ||
        $data['izin_survey_status']    !== 'sudah' ||
        $data['izin_revisi_status']    !== 'sudah' ||
        $data['izin_terbit_status']    !== 'sudah'
    ) {
        exit('Rilis hanya bisa dilakukan jika seluruh perizinan jalan sudah selesai');
    }
}

/* ================= UPDATE DATA ================= */
$sql = "UPDATE surat SET $kolom = ? WHERE id_surat = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $status, $id);
$stmt->execute();

/* ================= KEMBALI ================= */
header("Location: " . $_SERVER['HTTP_REFERER']);
exit;
