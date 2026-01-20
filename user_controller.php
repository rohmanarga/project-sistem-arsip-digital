<?php
session_start();
include "koneksi.php";

// Tambah user
if (isset($_POST['tambah_user'])) {
    $username       = trim($_POST['username']);
    $password_plain = trim($_POST['password']);
    $kategori       = trim($_POST['kategori']);

    if ($username && $password_plain && $kategori) {
        // Hash untuk login, plain untuk ditampilkan
        $password_hash = password_hash($password_plain, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (username, password, plain_password, kategori, created_at) 
                                VALUES (?, ?, ?, ?, NOW())");
        $stmt->bind_param("ssss", $username, $password_hash, $password_plain, $kategori);
        $stmt->execute();

        $_SESSION['success'] = "User berhasil ditambahkan";
    } else {
        $_SESSION['error'] = "Semua field wajib diisi";
    }

    header("Location: dashboard anggota user.php");
    exit;
}

// Edit user (AJAX)
if (isset($_POST['edit_user'])) {
    $id             = intval($_POST['id']);
    $username       = trim($_POST['username']);
    $password_plain = trim($_POST['password']);
    $kategori       = trim($_POST['kategori']);

    if ($password_plain != "") {
        $password_hash = password_hash($password_plain, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("UPDATE users 
                                SET username=?, password=?, plain_password=?, kategori=? 
                                WHERE id=?");
        $stmt->bind_param("ssssi", $username, $password_hash, $password_plain, $kategori, $id);
    } else {
        $stmt = $conn->prepare("UPDATE users 
                                SET username=?, kategori=? 
                                WHERE id=?");
        $stmt->bind_param("ssi", $username, $kategori, $id);
    }

    if ($stmt->execute()) {
        echo json_encode([
            "success" => true,
            "data" => [
                "id" => $id,
                "username" => $username,
                "kategori" => $kategori,
                "password" => $password_plain // supaya bisa update plain_password di tabel
            ]
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Gagal update data"
        ]);
    }
    exit; // penting supaya tidak lanjut ke redirect
}


// Hapus user
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $_SESSION['success'] = "User berhasil dihapus";
    header("Location: dashboard anggota user.php");
    exit;
}

// Default redirect
header("Location: dashboard anggota user.php");
exit;
