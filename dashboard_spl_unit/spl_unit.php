<?php
session_start();

// 1. Cek login
if (!isset($_SESSION['user'])) {
    header("Location: loginuser.php");
    exit;
}

// 2. Timeout (30 menit)
$timeout = 1800;
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout) {
    session_unset();
    session_destroy();
    header("Location: loginuser.php?timeout=1");
    exit;
}
$_SESSION['last_activity'] = time();

// 3. Cek role
if (isset($_SESSION['role']) && $_SESSION['role'] !== 'user') {
    header("Location: loginuser.php");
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
    }

    /* Tombol Logout Merah */
    .btn-logout {
        position: fixed;
        top: 15px;
        right: 20px;
        background: #e60023;
        color: #fff;
        padding: 10px 18px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 14px;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(0,0,0,0.25);
        transition: 0.3s;
        z-index: 20;
    }
    .btn-logout:hover {
        background: #cc001f;
        transform: scale(1.05);
    }

    /* Layout utama tengah */
    .center-screen {
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        text-align: center;
    }

    .container {
        display: flex;
        justify-content: center;
        align-items: center;
    }

    /* Card SPL Unit */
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

<!-- Tombol Logout -->
<a href="../index.php" class="btn-logout">
    <i class="fas fa-sign-out-alt"></i> Logout
</a>

<div class="center-screen">

    <div class="container">
        <a href="dashboard_spl_unit_user.php" class="menu-card">
            <i class="fas fa-bolt"></i>
            SPL Unit
        </a>
    </div>

</div>

</body>
</html>
