<?php 
// dashboard_barang.php
include "../koneksi.php";

session_start([
    'cookie_httponly' => true,
    'cookie_secure'   => isset($_SERVER['HTTPS']),
    'cookie_samesite' => 'Strict'
]);

// Timeout session (30 menit)
$timeout = 1800;
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > $timeout)) {
    session_unset();
    session_destroy();
    header("Location: ../loginuser.php?expired=1");
    exit;
}
$_SESSION['LAST_ACTIVITY'] = time();

// Cek login user
if (!isset($_SESSION['user'])) {
    header("Location: ../loginuser.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Perencanaan</title>
<style>
    body {
        margin: 0;
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #0033cc, #005ce6, #0099ff);
        color: white;
        height: 100vh;
        overflow: hidden;
    }

    /* Tombol Kembali */
    .btn-back {
        position: fixed;
        top: 15px;
        left: 20px;
        background: #00bfa6;
        color: white;
        padding: 10px 16px;
        font-size: 14px;
        border-radius: 6px;
        font-weight: 600;
        text-decoration: none;
        transition: 0.3s;
        box-shadow: 0 4px 12px rgba(0,0,0,0.25);
        z-index: 10;
    }
    .btn-back:hover {
        background: #009688;
        transform: scale(1.05);
    }

    /* Tombol Logout */
    .btn-logout {
        position: fixed;
        top: 15px;
        right: 20px;
        background: #e53935;
        color: white;
        padding: 10px 16px;
        font-size: 14px;
        border-radius: 6px;
        font-weight: 600;
        text-decoration: none;
        transition: 0.3s;
        box-shadow: 0 4px 12px rgba(0,0,0,0.25);
        z-index: 10;
    }
    .btn-logout:hover {
        background: #c62828;
        transform: scale(1.05);
    }

    /* Layout utama */
    .center-screen {
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
    }

    .title {
        font-size: 26px;
        font-weight: 700;
        color: #fff;
        margin-bottom: 40px;
        letter-spacing: 1px;
    }

    .container {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 40px;
        justify-items: center;
    }

    /* Card menu */
    .menu-card {
        background: rgba(255,255,255,0.15);
        border-radius: 15px;
        padding: 40px 30px;
        text-align: center;
        color: white;
        text-decoration: none;
        font-weight: 600;
        font-size: 16px;
        width: 180px;
        box-shadow: 0 6px 15px rgba(0,0,0,0.2);
        transition: 0.3s;
        backdrop-filter: blur(8px);
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .menu-card i {
        font-size: 42px;
        margin-bottom: 15px;
        color: #e0f2ff;
        transition: 0.3s;
    }
    .menu-card:hover {
        background: rgba(255,255,255,0.25);
        transform: translateY(-8px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.35);
    }
    .menu-card:hover i {
        color: #fff;
        transform: scale(1.15);
    }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<!-- Tombol logout -->
<a href="../logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>

<div class="center-screen">
    <div class="container">

        <!-- Pilihan Proses Surat -->
        <a href="prosessurat.php" class="menu-card">
            <i class="fas fa-file-signature"></i>
            Proses Surat
        </a>

        <!-- Pilihan Cek Status Surat -->
        <a href="cekstatussurat.php" class="menu-card">
            <i class="fas fa-envelope-open-text"></i>
            Cek Status Surat

        </a>
        <a href="daftar_splunit.php" class="menu-card">
            <i class="fas fa-bolt"></i>
            SPL Unit
        </a>
    </div>
</div>

</body>
</html>
