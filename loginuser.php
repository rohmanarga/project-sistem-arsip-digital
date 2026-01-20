<?php
session_start();
include 'koneksi.php'; // koneksi ke database

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Query ke tabel users
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Cocokkan password yang diinput dengan yang tersimpan (bcrypt)
        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user['username'];
            $_SESSION['kategori'] = $user['kategori'];

        if ($user['kategori'] === 'Barang Distribusi') {
            header("Location: dashboard_user_barang.php");
        } elseif ($user['kategori'] === 'Barang Produksi') {
            header("Location: pil_user_produksi.php");
        } elseif ($user['kategori'] === 'Arsip') {
            header("Location: dashboard_arsip/dashboard_user_arsip.php");
        } elseif ($user['kategori'] === 'Litbang') {
            header("Location: dashboard_litbang/dashboard_user_litbang.php");
        } elseif ($user['kategori'] === 'Perencanaan') {
            header("Location: dashboard_user_perencanaan/dashboard_user_perencanaan.php");
        } elseif ($user['kategori'] === 'SPL Unit') {
            header("Location: dashboard_spl_unit/spl_unit.php");
        } else {
            echo "<script>alert('Kategori tidak dikenali!'); window.location='loginuser.php';</script>";
        }

            exit;
        } else {
            echo "<script>alert('Password salah!'); window.location='loginuser.php';</script>";
        }
    } else {
        echo "<script>alert('Username tidak ditemukan!'); window.location='loginuser.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login User</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      overflow-x: hidden;
      overflow-y: hidden; /* supaya percikan tidak bikin scroll */
    }

    /* Background gradasi biru */
    .background {
      position: fixed;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, #0052cc 0%, #0066ff 50%, #00ccff 100%);
      z-index: -3;
    }

    /* Gelombang animasi */
    .wave {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 200%;
      height: 100px;
      background: rgba(255, 255, 255, 0.3);
      border-radius: 50%;
      animation: waveMove 6s infinite linear;
      z-index: -2;
    }
    .wave:nth-child(2) {
      animation-delay: -3s;
      opacity: 0.5;
    }

    @keyframes waveMove {
      0% { transform: translateX(0); }
      100% { transform: translateX(-50%); }
    }

    /* Percikan air */
    .splash {
      position: fixed;
      top: -20px;
      background: rgba(255, 255, 255, 0.7);
      border-radius: 50%;
      animation: splashFall linear infinite;
      z-index: -1;
    }

    @keyframes splashFall {
      0% {
        transform: translateY(0) scale(1);
        opacity: 1;
      }
      80% {
        opacity: 0.8;
      }
      100% {
        transform: translateY(110vh) scale(0.5);
        opacity: 0;
      }
    }

    /* Card login */
    .login-card {
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0px 0px 15px rgba(0,0,0,0.1);
        width: 350px;
        position: relative;
        z-index: 1;
    }
    .container-center {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }
</style>
</head>
<body>

<!-- Background dan animasi -->
<div class="background"></div>
<div class="wave"></div>
<div class="wave"></div>

<!-- Percikan air -->
<script>
  for (let i = 0; i < 20; i++) {
    let splash = document.createElement("div");
    splash.classList.add("splash");

    let size = Math.random() * 8 + 4; // ukuran percikan 4-12px
    splash.style.width = size + "px";
    splash.style.height = size + "px";

    splash.style.left = Math.random() * 100 + "vw";
    splash.style.animationDuration = (Math.random() * 3 + 2) + "s";
    splash.style.animationDelay = Math.random() * 5 + "s";

    document.body.appendChild(splash);
  }
</script>

<!-- Konten Login -->
<div class="container-center">
    <div class="login-card">
        <h5 class="text-center mb-4"><b>LOGIN USER</b></h5>
        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
            <a href="index.php" class="btn btn-secondary w-100 mt-2">Kembali</a>
        </form>
    </div>
</div>

</body>
</html>
