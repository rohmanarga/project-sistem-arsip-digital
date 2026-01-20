<?php
include '../koneksi.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: ../loginadmin.php");
    exit;
}

/* ================= VALIDASI ================= */
$nama_surat = trim($_POST['nama_surat']);
if ($nama_surat === '') {
    die("Nama surat wajib diisi");
}

/* ================= AMBIL DATA ================= */
$disposisi_link = $_POST['disposisi_link'] ?? null;
$tgl_masuk      = $_POST['tgl_masuk'] ?: date('Y-m-d');
$tgl_survey     = $_POST['tgl_survey'] ?: null;

$jawaban_rab_nominal = $_POST['jawaban_rab_nominal'] ?: null;
$jawaban_rab_tanggal = $_POST['jawaban_rab_tanggal'] ?: null;

$hps_rab_nominal = $_POST['hps_rab_nominal'] ?: null;
$hps_rab_tanggal = $_POST['hps_rab_tanggal'] ?: null;

/* ================= UPLOAD FILE ================= */
$upload_dir = '../uploads/';

$jawaban_gambar = null;
$hps_gambar     = null;

/* Upload Gambar Jawaban */
if (!empty($_FILES['jawaban_gambar']['name'])) {
    $ext = pathinfo($_FILES['jawaban_gambar']['name'], PATHINFO_EXTENSION);
    $jawaban_gambar = 'jawaban_' . time() . '.' . $ext;
    move_uploaded_file(
        $_FILES['jawaban_gambar']['tmp_name'],
        $upload_dir . $jawaban_gambar
    );
}

/* Upload Gambar HPS */
if (!empty($_FILES['hps_gambar']['name'])) {
    $ext = pathinfo($_FILES['hps_gambar']['name'], PATHINFO_EXTENSION);
    $hps_gambar = 'hps_' . time() . '.' . $ext;
    move_uploaded_file(
        $_FILES['hps_gambar']['tmp_name'],
        $upload_dir . $hps_gambar
    );
}

/* ================= STATUS DEFAULT ================= */
$izin_default = 'belum';
$rilis_status = 'belum';

/* ================= INSERT DATA ================= */
$stmt = $conn->prepare("
INSERT INTO surat (
    nama_surat,
    disposisi_link,
    tgl_masuk,
    tgl_survey,
    jawaban_gambar,
    jawaban_rab_nominal,
    jawaban_rab_tanggal,
    izin_pengajuan_status,
    izin_survey_status,
    izin_revisi_status,
    izin_terbit_status,
    hps_gambar,
    hps_rab_nominal,
    hps_rab_tanggal,
    rilis_status
) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
");

$stmt->bind_param(
    "sssssssssssssss",
    $nama_surat,
    $disposisi_link,
    $tgl_masuk,
    $tgl_survey,
    $jawaban_gambar,
    $jawaban_rab_nominal,
    $jawaban_rab_tanggal,
    $izin_default,
    $izin_default,
    $izin_default,
    $izin_default,
    $hps_gambar,
    $hps_rab_nominal,
    $hps_rab_tanggal,
    $rilis_status
);

$stmt->execute();

/* ================= REDIRECT ================= */
header("Location: prosessurat.php");
exit;
