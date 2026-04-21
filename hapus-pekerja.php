<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: masuk.php');
    exit;
}

require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin-pekerja.php');
    exit;
}

$applicationId = (int)($_POST['application_id'] ?? 0);

if ($applicationId <= 0) {
    $_SESSION['flash'] = 'ID pendaftaran pekerja tidak valid.';
    header('Location: admin-pekerja.php');
    exit;
}

$stmt = $pdo->prepare("SELECT id, nama_pekerja FROM worker_applications WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $applicationId]);
$app = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$app) {
    $_SESSION['flash'] = 'Data calon pekerja tidak ditemukan.';
    header('Location: admin-pekerja.php');
    exit;
}

$delete = $pdo->prepare("DELETE FROM worker_applications WHERE id = :id");
$delete->execute([':id' => $applicationId]);

$_SESSION['flash'] = 'Data calon pekerja ' . $app['nama_pekerja'] . ' berhasil dihapus.';
header('Location: admin-pekerja.php');
exit;
?>