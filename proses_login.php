<?php
session_start();
include "koneksi.php"; // $pdo sudah tersedia
$conn = $pdo;

// Ambil input
$email    = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if (empty($email) || empty($password)) {
    echo "<script>alert('Email dan password harus diisi!'); window.history.back();</script>";
    exit;
}

try {
    // Cek apakah email ada
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        echo "<script>alert('Email tidak ditemukan!'); window.history.back();</script>";
        exit;
    }

    // Verifikasi password
    if (!password_verify($password, $user['password'])) {
        echo "<script>alert('Password salah!'); window.history.back();</script>";
        exit;
    }

    // Login berhasil → buat session
    $_SESSION['user_id']   = $user['id_user'];
    $_SESSION['user_nama'] = $user['nama'];
    $_SESSION['user_email']= $user['email'];

    // Jika ingin fitur Remember Me
    if (isset($_POST['remember_me'])) {
        setcookie('remember_email', $email, time() + (86400 * 30), "/"); // 30 hari
    }

    // Redirect ke halaman utama
    echo "<script>alert('Login berhasil!'); window.location='index.php?page=home';</script>";
    exit;

} catch (Exception $e) {
    error_log("Login error: " . $e->getMessage());
    echo "<script>alert('Terjadi kesalahan saat login.'); window.history.back();</script>";
    exit;
}
