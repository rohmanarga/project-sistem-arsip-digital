<?php
session_start();

// 1. Cek apakah sudah login
if (!isset($_SESSION['admin'])) {
    header("Location: loginadmin.php");
    exit;
}

// 2. Timeout (30 menit)
$timeout = 1800; // 30 menit
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout) {
    session_unset();
    session_destroy();
    header("Location: loginadmin.php?timeout=1");
    exit;
}
$_SESSION['last_activity'] = time();

// 3. (Opsional) Cek role
if (isset($_SESSION['role']) && $_SESSION['role'] !== 'admin') {
    header("Location: loginadmin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Menu Pilihan</title>
<style>
    body {
        margin: 0;
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #0033cc, #005ce6, #0099ff);
        overflow: hidden;
        color: white;
    }
    
    /* Tombol Logout */
    .btn-logout {
        position: fixed;
        top: 15px;
        right: 20px;
        background: #e63946;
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

    /* Tombol Back */
.btn-back {
    position: fixed;
    top: 15px;
    left: 20px;
    background: #3b82f6; /* biru */
    color: white;
    padding: 10px 16px;
    font-size: 14px;
    border-radius: 6px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.3s;
    box-shadow: 0 4px 12px rgba(0,0,0,0.25);
    z-index: 10;
    border: none;
    cursor: pointer;
}

.btn-back:hover {
    background: #1d4ed8;
    transform: scale(1.05);
}

    /* Background animasi wave */
    .wave {
        position: fixed;
        bottom: -30px;
        left: 0;
        width: 200%;
        height: 250px;
        background: rgba(255, 255, 255, 0.25);
        border-radius: 50%;
        animation: waveMove 6s infinite linear;
        z-index: -3;
    }
    .wave:nth-child(2) {
        animation-delay: -3s;
        opacity: 0.6;
    }
    @keyframes waveMove {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }

    /* Efek percikan air */
    .splash {
        position: fixed;
        top: -20px;
        background: rgba(255, 255, 255, 0.7);
        border-radius: 50%;
        animation: splashFall linear infinite;
        z-index: -2;
    }
    @keyframes splashFall {
        0% { transform: translateY(0) scale(1); opacity: 1; }
        80% { opacity: 0.8; }
        100% { transform: translateY(110vh) scale(0.5); opacity: 0; }
    }

    /* Kontainer menu */
    .center-screen {
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .container {
        display: grid;
        grid-template-columns: repeat(2, 1fr); /* 3 kolom per baris */
        gap: 25px;
        justify-items: center;
        z-index: 1;
    }

    /* Card menu */
    .menu-card {
        background: rgba(255,255,255,0.15);
        border-radius: 15px;
        padding: 30px 25px;
        text-align: center;
        color: white;
        text-decoration: none;
        font-weight: 600;
        font-size: 16px;
        width: 160px; /* ukuran seragam */
        box-shadow: 0 6px 15px rgba(0,0,0,0.2);
        transition: 0.3s;
        backdrop-filter: blur(8px);
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .menu-card i {
        font-size: 38px;
        margin-bottom: 12px;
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
<!-- Icon -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<a href="pilihan.php" class="btn-back">Back</a>
<a href="logout.php" class="btn-logout">LOG OUT</a>

<div class="wave"></div>
<div class="wave"></div>

<!-- Percikan air -->
<script>
    for (let i = 0; i < 25; i++) {
        let splash = document.createElement("div");
        splash.classList.add("splash");
        let size = Math.random() * 10 + 5;
        splash.style.width = size + "px";
        splash.style.height = size + "px";
        splash.style.left = Math.random() * 100 + "vw";
        splash.style.animationDuration = (Math.random() * 4 + 3) + "s";
        splash.style.animationDelay = Math.random() * 5 + "s";
        document.body.appendChild(splash);
    }
</script>

<div class="center-screen">
    <div class="container">
        <a href="dashboard_barang_produksi/dashboard_barang_produksi.php" class="menu-card">
            <i class="fas fa-flask"></i>
            Perpanelan Produksi
        </a>
        <a href="dashboard_produksi_kua/produksi_kualitas_air.php" class="menu-card">
            <i class="fas fa-industry"></i>
            KUA (Kualitas Air)
        </a>
    </div>
</div>

</body>
</html>
