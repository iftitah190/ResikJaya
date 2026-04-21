<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'worker') {
    header('Location: masuk.php');
    exit;
}

require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];

$nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
$email = trim($_POST['email'] ?? '');
$no_telepon = trim($_POST['no_telepon'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$nik_pekerja = trim($_POST['nik_pekerja'] ?? '');
$sumber_lowongan = trim($_POST['sumber_lowongan'] ?? '');

if (
    $nama_lengkap === '' ||
    $email === '' ||
    $no_telepon === '' ||
    $alamat === '' ||
    $nik_pekerja === '' ||
    $sumber_lowongan === ''
) {
    $_SESSION['flash_worker'] = 'Semua data pekerja wajib diisi.';
    header('Location: dashboard.php#profil-pekerja');
    exit;
}

$checkEmail = $pdo->prepare("
    SELECT id
    FROM users
    WHERE email = :email AND id != :id
    LIMIT 1
");
$checkEmail->execute([
    ':email' => $email,
    ':id' => $userId
]);

if ($checkEmail->fetch()) {
    $_SESSION['flash_worker'] = 'Email sudah digunakan oleh akun lain.';
    header('Location: dashboard.php#profil-pekerja');
    exit;
}

$pdo->beginTransaction();

try {
    $updateUser = $pdo->prepare("
        UPDATE users
        SET nama_lengkap = :nama_lengkap,
            email = :email,
            no_telepon = :no_telepon,
            alamat = :alamat
        WHERE id = :id
    ");

    $updateUser->execute([
        ':nama_lengkap' => $nama_lengkap,
        ':email' => $email,
        ':no_telepon' => $no_telepon,
        ':alamat' => $alamat,
        ':id' => $userId
    ]);

    $checkApplication = $pdo->prepare("
        SELECT id
        FROM worker_applications
        WHERE user_id = :user_id
        LIMIT 1
    ");
    $checkApplication->execute([':user_id' => $userId]);
    $application = $checkApplication->fetch(PDO::FETCH_ASSOC);

    if ($application) {
        $updateApplication = $pdo->prepare("
            UPDATE worker_applications
            SET nama_pekerja = :nama_pekerja,
                email_pekerja = :email_pekerja,
                telepon_pekerja = :telepon_pekerja,
                alamat_pekerja = :alamat_pekerja,
                nik_pekerja = :nik_pekerja,
                sumber_lowongan = :sumber_lowongan
            WHERE user_id = :user_id
        ");

        $updateApplication->execute([
            ':nama_pekerja' => $nama_lengkap,
            ':email_pekerja' => $email,
            ':telepon_pekerja' => $no_telepon,
            ':alamat_pekerja' => $alamat,
            ':nik_pekerja' => $nik_pekerja,
            ':sumber_lowongan' => $sumber_lowongan,
            ':user_id' => $userId
        ]);
    } else {
        $insertApplication = $pdo->prepare("
            INSERT INTO worker_applications
            (nama_pekerja, nik_pekerja, alamat_pekerja, email_pekerja, telepon_pekerja, sumber_lowongan, status, user_id)
            VALUES
            (:nama_pekerja, :nik_pekerja, :alamat_pekerja, :email_pekerja, :telepon_pekerja, :sumber_lowongan, 'approved', :user_id)
        ");

        $insertApplication->execute([
            ':nama_pekerja' => $nama_lengkap,
            ':nik_pekerja' => $nik_pekerja,
            ':alamat_pekerja' => $alamat,
            ':email_pekerja' => $email,
            ':telepon_pekerja' => $no_telepon,
            ':sumber_lowongan' => $sumber_lowongan,
            ':user_id' => $userId
        ]);
    }

    $pdo->commit();

    $_SESSION['nama_lengkap'] = $nama_lengkap;
    $_SESSION['flash_worker'] = 'Data diri pekerja berhasil diperbarui.';
    header('Location: dashboard.php#profil-pekerja');
    exit;
} catch (Exception $e) {
    $pdo->rollBack();
    $_SESSION['flash_worker'] = 'Gagal memperbarui data pekerja.';
    header('Location: dashboard.php#profil-pekerja');
    exit;
}
?>