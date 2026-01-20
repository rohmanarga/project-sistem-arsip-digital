<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistem Informasi Arsip Digital</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      color: white;
      overflow-x: hidden;
      overflow-y: hidden; /* supaya percikan tidak buat scroll */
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
      height: 100px; /* lebih tipis dari sebelumnya */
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

    /* Konten utama */
    .container {
      display: flex;
      justify-content: space-between;
      align-items: center;
      height: 100vh;
      padding: 0 5%;
      position: relative;
      z-index: 1;
    }

    .text-section {
      max-width: 500px;
    }

    .text-section h1 {
      font-size: 2rem;
      margin-bottom: 10px;
    }

    .text-section p {
      font-size: 1rem;
      margin-bottom: 20px;
    }

    .buttons {
      display: flex;
      gap: 10px;
    }

    .buttons a {
      text-decoration: none;
      padding: 10px 20px;
      border: 2px solid white;
      color: white;
      border-radius: 5px;
      transition: 0.3s;
    }

    .buttons a:hover {
      background-color: white;
      color: #007bff;
    }

    .image-section img {
      max-width: 500px;
      width: 100%;
      height: auto;
    }

    @media (max-width: 768px) {
      .container {
        flex-direction: column;
        text-align: center;
      }
      .image-section img {
        max-width: 300px;
      }
    }
  </style>
</head>
<body>

  <!-- Background dan animasi -->
  <div class="background"></div>
  <div class="wave"></div>
  <div class="wave"></div>

  <!-- Percikan air (dibuat banyak via JS) -->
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

  <!-- Konten -->
  <div class="container">
    <div class="text-section">
      <small>Arsip Digital</small>
      <h1>Sistem Informasi Arsip Digital</h1>
      <p>Manajemen file arsip dengan mudah dan cepat.</p>
      <div class="buttons">
        <a href="loginuser.php">LOGIN USER</a>
        <a href="loginadmin.php">LOGIN ADMIN</a>
      </div>
    </div>

    <div class="image-section">
      <img src="foto.png" alt="Logo Tirta Sembada">
    </div>
  </div>

</body>
</html>
