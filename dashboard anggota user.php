<?php
session_start();
include "koneksi.php";
$result = $conn->query("SELECT * FROM users ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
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
      0% { transform: translateY(0) scale(1); opacity: 1; }
      80% { opacity: 0.8; }
      100% { transform: translateY(110vh) scale(0.5); opacity: 0; }
    }

    /* Container putih transparan */
    .container {
      background: rgba(255, 255, 255, 0.9);
      padding: 20px;
      border-radius: 12px;
      margin-top: 20px;
      box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
      position: relative;
      z-index: 1;
    }

    .table thead { background: #0d6efd; color: white; }
    .modal-body { background: #f8f9fa; }
    .form-card { background: white; border-radius: 8px; padding: 15px; box-shadow: 0 2px 6px rgba(0,0,0,0.08); }

    /* Hilangkan outline biru saat focus */
    #searchInput:focus, 
    #btnClear:focus {
      box-shadow: none !important;
      outline: none !important;
      border-color: #ced4da !important;
    }
    .table-scroll {
      max-height: 60vh;   /* tinggi area scroll */
      overflow-y: auto;   /* aktifkan scroll vertikal */
      overflow-x: auto;   /* scroll horizontal jika kolom kepanjangan */
      border-radius: 10px;
    }

  </style>
</head>
<body>

<!-- Background + Wave -->
<div class="background"></div>
<div class="wave"></div>
<div class="wave"></div>

<!-- Percikan air -->
<script>
  for (let i = 0; i < 20; i++) {
    let splash = document.createElement("div");
    splash.classList.add("splash");

    let size = Math.random() * 8 + 4;
    splash.style.width = size + "px";
    splash.style.height = size + "px";

    splash.style.left = Math.random() * 100 + "vw";
    splash.style.animationDuration = (Math.random() * 3 + 2) + "s";
    splash.style.animationDelay = Math.random() * 5 + "s";

    document.body.appendChild(splash);
  }
</script>

<header class="d-flex justify-content-between align-items-center p-3">
  <a href="pilihan.php" class="btn btn-primary">
    Back
  <a href="logout.php" class="btn btn-danger">
    <i class="bi bi-box-arrow-right"></i> Logout
  </a>
</header>

<div class="container">
    <h2 class="text-primary fw-bold">Dashboard Data User</h2>
    <small class="text-muted">Kelola Akun User</small>
    <hr>

<div class="d-flex justify-content-between align-items-center mb-3">
    <!-- Tombol Tambah User -->
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-plus-lg"></i> Tambah User
    </button>

    <!-- Form Pencarian -->
    <div class="input-group w-25">
        <input type="text" id="searchInput" class="form-control" placeholder="Cari Username / Kategori">
        <button class="btn btn-outline-secondary" type="button" id="btnClear">
            <i class="bi bi-x-circle"></i>
        </button>
</div>
</div>


    <div class="table-responsive table-scroll">
        <table class="table table-bordered align-middle table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Username</th>
                    <th>Kategori</th>
                    <th>Password</th>
                    <th>Tanggal Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="userTable">
                <?php 
                $no = 1;
                while($row = $result->fetch_assoc()) { 
                ?>
                <tr id="row<?= $row['id'] ?>" 
                    data-id="<?= $row['id'] ?>" 
                    data-username="<?= htmlspecialchars($row['username']) ?>" 
                    data-kategori="<?= $row['kategori'] ?>">
                    <td><?= $no++ ?></td>
                    <td class="username"><?= $row['username'] ?></td>
                    <td class="kategori"><?= $row['kategori'] ?></td>
                    <td>
                        <div class="input-group input-group-sm">
                            <input type="password" 
                                  value="<?= htmlspecialchars($row['plain_password']) ?>" 
                                  class="form-control password-field" readonly>
                            <button type="button" class="btn btn-outline-secondary btnToggle">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </td>
                    <td><?= $row['created_at'] ?></td>
                    <td>
                        <button class="btn btn-warning btn-sm btnEdit">
                            <i class="bi bi-pencil-square"></i> Edit
                        </button>
                        <a href="user_controller.php?hapus=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus user ini?')">
                            <i class="bi bi-trash"></i> Hapus
                        </a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" method="POST" action="user_controller.php">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Tambah User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="form-card">
          <div class="mb-3">
              <label class="form-label fw-semibold">Username</label>
              <input type="text" name="username" class="form-control" required>
          </div>
          <div class="mb-3">
              <label class="form-label fw-semibold">Password</label>
              <div class="input-group">
                  <input type="password" name="password" class="form-control password-field" required>
                  <button type="button" class="btn btn-outline-secondary btnToggle">
                      <i class="bi bi-eye"></i>
                  </button>
              </div>
          </div>
          <div class="mb-3">
              <label class="form-label fw-semibold">Kategori</label>
              <select name="kategori" class="form-select" required>
                  <option>Barang Distribusi</option>
                  <option>Barang Produksi</option>
                  <option>Arsip</option>
                  <option>Litbang</option>
                  <option>Perencanaan</option>
                  <option>SPL Unit</option>
              </select>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-success px-4" type="submit" name="tambah_user">
          <i class="bi bi-save"></i> Simpan
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" id="editForm">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="bi bi-pencil-square"></i> Edit User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="form-card">
          <input type="hidden" name="id" id="editId">
          <div class="mb-3">
              <label class="form-label fw-semibold">Username</label>
              <input type="text" name="username" id="editUsername" class="form-control" required>
          </div>
          <div class="mb-3">
              <label class="form-label fw-semibold">Password <small class="text-muted">(kosongkan jika tidak diubah)</small></label>
              <div class="input-group">
                  <input type="password" name="password" id="editPassword" class="form-control password-field">
                  <button type="button" class="btn btn-outline-secondary btnToggle">
                      <i class="bi bi-eye"></i>
                  </button>
              </div>
          </div>
          <div class="mb-3">
              <label class="form-label fw-semibold">Kategori</label>
              <select name="kategori" id="editKategori" class="form-select">
                  <option>Barang Distribusi</option>
                  <option>Barang Produksi</option>
                  <option>Arsip</option>
                  <option>Litbang</option>
                  <option>Perencanaan</option>
                  <option>SPL Unit</option>
              </select>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-success px-4" type="submit">
          <i class="bi bi-save"></i> Simpan
        </button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Toggle password (semua tempat: tabel, tambah, edit)
document.addEventListener('click', function(e) {
    if (e.target.closest('.btnToggle')) {
        let btn = e.target.closest('.btnToggle');
        let input = btn.parentElement.querySelector('.password-field');
        if (input.type === "password") {
            input.type = "text";
            btn.innerHTML = '<i class="bi bi-eye-slash"></i>';
        } else {
            input.type = "password";
            btn.innerHTML = '<i class="bi bi-eye"></i>';
        }
    }
});

// Isi form edit saat tombol Edit diklik
document.querySelectorAll('.btnEdit').forEach(btn => {
    btn.addEventListener('click', function() {
        let row = this.closest('tr');
        document.getElementById('editId').value = row.dataset.id;
        document.getElementById('editUsername').value = row.dataset.username;
        document.getElementById('editPassword').value = "";
        document.getElementById('editKategori').value = row.dataset.kategori;
        new bootstrap.Modal(document.getElementById('modalEdit')).show();
    });
});

// AJAX update tanpa reload
document.getElementById('editForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    let formData = new FormData(this);
    formData.append('edit_user', true);

    let res = await fetch('user_controller.php', {
        method: 'POST',
        body: formData
    });
    let result = await res.json();

    if (result.success) {
        let id = document.getElementById('editId').value;
        let row = document.getElementById(`row${id}`);

        row.querySelector('.username').textContent = result.data.username;
        row.querySelector('.kategori').textContent = result.data.kategori;

        if (result.data.password !== "") {
            row.querySelector('.password-field').value = result.data.password;
        }

        row.dataset.username = result.data.username;
        row.dataset.kategori = result.data.kategori;

        bootstrap.Modal.getInstance(document.getElementById('modalEdit')).hide();
    } else {  
        alert("Gagal update: " + result.message);
    }
});

// Search filter untuk Username & Kategori
document.getElementById('searchInput').addEventListener('keyup', function() {
    let keyword = this.value.toLowerCase();
    let rows = document.querySelectorAll('#userTable tr');
    rows.forEach(row => {
        let username = row.querySelector('.username').textContent.toLowerCase();
        let kategori = row.querySelector('.kategori').textContent.toLowerCase();
        if (username.includes(keyword) || kategori.includes(keyword)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});

// Tombol Clear pencarian
document.getElementById('btnClear').addEventListener('click', function() {
    document.getElementById('searchInput').value = "";
    let rows = document.querySelectorAll('#userTable tr');
    rows.forEach(row => row.style.display = '');
});



</script>
</body>
</html>
