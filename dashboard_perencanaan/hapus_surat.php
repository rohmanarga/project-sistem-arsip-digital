<?php
include '../koneksi.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: ../loginadmin.php");
    exit;
}

$id = $_POST['id_surat'] ?? null;

if (!$id) {
    exit('ID tidak valid');
}

/* OPTIONAL: hapus file upload */
$q = $conn->prepare("SELECT jawaban_gambar, hps_gambar FROM surat WHERE id_surat=?");
$q->bind_param("i", $id);
$q->execute();
$data = $q->get_result()->fetch_assoc();

if ($data) {
    if ($data['jawaban_gambar']) @unlink('../uploads/'.$data['jawaban_gambar']);
    if ($data['hps_gambar']) @unlink('../uploads/'.$data['hps_gambar']);
}

/* HAPUS DATA */
$stmt = $conn->prepare("DELETE FROM surat WHERE id_surat=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: prosessurat.php");
exit;
