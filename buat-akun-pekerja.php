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

$stmt = $pdo->prepare("
    SELECT *
    FROM worker_applications
    WHERE id = :id
    LIMIT 1
");
$stmt->execute([':id' => $applicationId]);
$app = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$app) {
    $_SESSION['flash'] = 'Data pendaftar pekerja tidak ditemukan.';
    header('Location: admin-pekerja.php');
    exit;
}

if (!empty($app['user_id'])) {
    $_SESSION['flash'] = 'Akun pekerja untuk data ini sudah pernah dibuat.';
    header('Location: admin-pekerja.php');
    exit;
}

$checkUser = $pdo->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
$checkUser->execute([':email' => $app['email_pekerja']]);
$existingUser = $checkUser->fetch(PDO::FETCH_ASSOC);

if ($existingUser) {
    $_SESSION['flash'] = 'Email ini sudah dipakai pada tabel users. Tidak bisa membuat akun pekerja baru.';
    header('Location: admin-pekerja.php');
    exit;
}

$passwordHash = $app['password_hash'] ?? '';

if ($passwordHash === '') {
    $_SESSION['flash'] = 'Password pendaftar tidak ditemukan. Silakan periksa data lamaran.';
    header('Location: admin-pekerja.php');
    exit;
}
$pdo->beginTransaction();

try {
    $insertUser = $pdo->prepare("
        INSERT INTO users
        (nama_lengkap, email, password_hash, umur, no_telepon, alamat, jenis_kelamin, tanggal_lahir, role, status)
        VALUES
        (:nama_lengkap, :email, :password_hash, :umur, :no_telepon, :alamat, :jenis_kelamin, :tanggal_lahir, 'worker', 'active')
    ");

    $insertUser->execute([
        ':nama_lengkap' => $app['nama_pekerja'],
        ':email' => $app['email_pekerja'],
        ':password_hash' => $passwordHash,
        ':umur' => (int)($app['umur'] ?? 0),
        ':no_telepon' => $app['telepon_pekerja'],
        ':alamat' => $app['alamat_pekerja'],
        ':jenis_kelamin' => $app['jenis_kelamin'] ?? 'Laki-laki',
        ':tanggal_lahir' => $app['tanggal_lahir'] ?? '1970-01-01'
    ]);

    $userId = $pdo->lastInsertId();

    $updateApplication = $pdo->prepare("
        UPDATE worker_applications
        SET status = 'approved', user_id = :user_id
        WHERE id = :id
    ");
    $updateApplication->execute([
        ':user_id' => $userId,
        ':id' => $applicationId
    ]);

    $pdo->commit();

    $_SESSION['flash'] = 'Akun pekerja berhasil dibuat untuk ' . $app['nama_pekerja'] . '. Pekerja kini dapat login menggunakan email dan password yang didaftarkan saat mengisi formulir.';

    header('Location: admin-pekerja.php');
    exit;
} catch (Exception $e) {
    $pdo->rollBack();
    $_SESSION['flash'] = 'Gagal membuat akun pekerja: ' . $e->getMessage();
    header('Location: admin-pekerja.php');
    exit;
}
?>