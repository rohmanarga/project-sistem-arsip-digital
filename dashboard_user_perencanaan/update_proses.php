<?php
include '../koneksi.php';

$id = $_POST['id'];
$proses = $_POST['proses'];

$q = $conn->query("UPDATE spl_unit SET proses='$proses' WHERE id='$id'");

echo $q ? "OK" : "ERR";
?>
