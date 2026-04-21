<?php
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $umur = trim($_POST['umur'] ?? '');
    $no_telepon = trim($_POST['no_telepon'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $jenis_kelamin = trim($_POST['jenis_kelamin'] ?? '');
    $tanggal_lahir = trim($_POST['tanggal_lahir'] ?? '');

    if (
        $nama_lengkap === '' ||
        $email === '' ||
        $password === '' ||
        $umur === '' ||
        $no_telepon === '' ||
        $alamat === '' ||
        $jenis_kelamin === '' ||
        $tanggal_lahir === ''
    ) {
        die('Semua field harus diisi.');
    }

    $checkStmt = $pdo->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
    $checkStmt->execute([':email' => $email]);

    if ($checkStmt->fetch()) {
        die('Email sudah terdaftar.');
    }

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("
        INSERT INTO users
        (nama_lengkap, email, password_hash, umur, no_telepon, alamat, jenis_kelamin, tanggal_lahir, role, status)
        VALUES
        (:nama_lengkap, :email, :password_hash, :umur, :no_telepon, :alamat, :jenis_kelamin, :tanggal_lahir, 'customer', 'active')
    ");

    $stmt->execute([
        ':nama_lengkap' => $nama_lengkap,
        ':email' => $email,
        ':password_hash' => $password_hash,
        ':umur' => $umur,
        ':no_telepon' => $no_telepon,
        ':alamat' => $alamat,
        ':jenis_kelamin' => $jenis_kelamin,
        ':tanggal_lahir' => $tanggal_lahir
    ]);

    header('Location: masuk.php?register=success');
    exit;
}
?>