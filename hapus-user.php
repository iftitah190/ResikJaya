<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: masuk.php');
    exit;
}

require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin.php');
    exit;
}

$userId = (int)($_POST['user_id'] ?? 0);

if ($userId <= 0) {
    $_SESSION['flash'] = 'ID user tidak valid.';
    header('Location: admin.php');
    exit;
}

if ($userId === (int)$_SESSION['user_id']) {
    $_SESSION['flash'] = 'Akun admin yang sedang login tidak bisa dihapus.';
    header('Location: admin.php');
    exit;
}

$stmt = $pdo->prepare("SELECT id, role, nama_lengkap FROM users WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    $_SESSION['flash'] = 'User tidak ditemukan.';
    header('Location: admin.php');
    exit;
}

$delete = $pdo->prepare("DELETE FROM users WHERE id = :id");
$delete->execute([':id' => $userId]);

$_SESSION['flash'] = 'Akun ' . $user['nama_lengkap'] . ' berhasil dihapus.';
header('Location: admin.php');
exit;
?>