<?php
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_pekerja = trim($_POST['nama_pekerja'] ?? '');
    $nik_pekerja = trim($_POST['nik_pekerja'] ?? '');
    $alamat_pekerja = trim($_POST['alamat_pekerja'] ?? '');
    $email_pekerja = trim($_POST['email_pekerja'] ?? '');
    $telepon_pekerja = trim($_POST['telepon_pekerja'] ?? '');
    $umur_pekerja = trim($_POST['umur_pekerja'] ?? '');
    $jenis_kelamin_pekerja = trim($_POST['jenis_kelamin_pekerja'] ?? '');
    $tanggal_lahir_pekerja = trim($_POST['tanggal_lahir_pekerja'] ?? '');
    $password_pekerja = $_POST['password_pekerja'] ?? '';
    $konfirmasi_password_pekerja = $_POST['konfirmasi_password_pekerja'] ?? '';
    $sumber_lowongan = trim($_POST['sumber_lowongan'] ?? '');

    if (
        $nama_pekerja === '' ||
        $nik_pekerja === '' ||
        $alamat_pekerja === '' ||
        $email_pekerja === '' ||
        $telepon_pekerja === '' ||
        $umur_pekerja === '' ||
        $jenis_kelamin_pekerja === '' ||
        $tanggal_lahir_pekerja === '' ||
        $password_pekerja === '' ||
        $konfirmasi_password_pekerja === '' ||
        $sumber_lowongan === ''
    ) {
        die('Semua field pendaftaran pekerja harus diisi.');
    }

    if (strlen($password_pekerja) < 8) {
        die('Password minimal 8 karakter.');
    }

    if ($password_pekerja !== $konfirmasi_password_pekerja) {
        die('Konfirmasi password tidak sama.');
    }

    $cek = $pdo->prepare("SELECT id FROM worker_applications WHERE email_pekerja = :email LIMIT 1");
    $cek->execute([':email' => $email_pekerja]);
    if ($cek->fetch()) {
        die('Email pendaftar pekerja sudah pernah digunakan.');
    }

    $cekUser = $pdo->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
    $cekUser->execute([':email' => $email_pekerja]);
    if ($cekUser->fetch()) {
        die('Email ini sudah terdaftar sebagai akun pengguna.');
    }

    $password_hash = password_hash($password_pekerja, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("
        INSERT INTO worker_applications
        (nama_pekerja, nik_pekerja, alamat_pekerja, email_pekerja, password_hash, telepon_pekerja, umur, jenis_kelamin, tanggal_lahir, sumber_lowongan, status, user_id)
        VALUES
        (:nama_pekerja, :nik_pekerja, :alamat_pekerja, :email_pekerja, :password_hash, :telepon_pekerja, :umur, :jenis_kelamin, :tanggal_lahir, :sumber_lowongan, 'pending', NULL)
    ");

    $stmt->execute([
        ':nama_pekerja' => $nama_pekerja,
        ':nik_pekerja' => $nik_pekerja,
        ':alamat_pekerja' => $alamat_pekerja,
        ':email_pekerja' => $email_pekerja,
        ':password_hash' => $password_hash,
        ':telepon_pekerja' => $telepon_pekerja,
        ':umur' => (int)$umur_pekerja,
        ':jenis_kelamin' => $jenis_kelamin_pekerja,
        ':tanggal_lahir' => $tanggal_lahir_pekerja,
        ':sumber_lowongan' => $sumber_lowongan
    ]);

    header('Location: gabung-sebagai-pekerja.php?status=sukses');
    exit;
}
?>