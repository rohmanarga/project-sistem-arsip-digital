<?php
include '../koneksi.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: ../loginadmin.php");
    exit;
}

$id = $_POST['id_surat'];

$nama_surat   = $_POST['nama_surat'];
$disposisi    = $_POST['disposisi_link'];
$tgl_masuk    = $_POST['tgl_masuk'];
$tgl_survey   = $_POST['tgl_survey'];
$rab_nominal  = $_POST['jawaban_rab_nominal'];
$rab_tanggal  = $_POST['jawaban_rab_tanggal'];
$hps_nominal  = $_POST['hps_rab_nominal'];
$hps_tanggal  = $_POST['hps_rab_tanggal'];

$upload_dir = '../uploads/';

/* Ambil file lama */
$q = $conn->prepare("SELECT jawaban_gambar, hps_gambar FROM surat WHERE id_surat=?");
$q->bind_param("i", $id);
$q->execute();
$old = $q->get_result()->fetch_assoc();

/* Upload jawaban */
$jawaban_gambar = $old['jawaban_gambar'];
if (!empty($_FILES['jawaban_gambar']['name'])) {
    $jawaban_gambar = 'jawaban_' . time() . '.' . pathinfo($_FILES['jawaban_gambar']['name'], PATHINFO_EXTENSION);
    move_uploaded_file($_FILES['jawaban_gambar']['tmp_name'], $upload_dir . $jawaban_gambar);
}

/* Upload HPS */
$hps_gambar = $old['hps_gambar'];
if (!empty($_FILES['hps_gambar']['name'])) {
    $hps_gambar = 'hps_' . time() . '.' . pathinfo($_FILES['hps_gambar']['name'], PATHINFO_EXTENSION);
    move_uploaded_file($_FILES['hps_gambar']['tmp_name'], $upload_dir . $hps_gambar);
}

/* UPDATE */
$stmt = $conn->prepare("
UPDATE surat SET
    nama_surat=?,
    disposisi_link=?,
    tgl_masuk=?,
    tgl_survey=?,
    jawaban_gambar=?,
    jawaban_rab_nominal=?,
    jawaban_rab_tanggal=?,
    hps_gambar=?,
    hps_rab_nominal=?,
    hps_rab_tanggal=?
WHERE id_surat=?
");

$stmt->bind_param(
    "ssssssssssi",
    $nama_surat,
    $disposisi,
    $tgl_masuk,
    $tgl_survey,
    $jawaban_gambar,
    $rab_nominal,
    $rab_tanggal,
    $hps_gambar,
    $hps_nominal,
    $hps_tanggal,
    $id
);

$stmt->execute();

header("Location: prosessurat.php");
exit;
