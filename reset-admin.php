<?php
require 'koneksi.php';

$email = 'adminresikjaya@gmail.com';
$nama = 'Admin ResikJaya';
$passwordBaru = 'Admin123';
$hash = password_hash($passwordBaru, PASSWORD_DEFAULT);

// cek apakah admin sudah ada
$cek = $pdo->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
$cek->execute([':email' => $email]);
$user = $cek->fetch(PDO::FETCH_ASSOC);

if ($user) {
    $stmt = $pdo->prepare("
        UPDATE users
        SET nama_lengkap = :nama,
            password_hash = :password_hash,
            role = 'admin',
            status = 'active'
        WHERE email = :email
    ");

    $stmt->execute([
        ':nama' => $nama,
        ':password_hash' => $hash,
        ':email' => $email
    ]);

    echo "Admin berhasil diupdate. Silakan login dengan email adminresikjaya@gmail.com dan password Admin123";
} else {
    $stmt = $pdo->prepare("
        INSERT INTO users (nama_lengkap, email, password_hash, role, status)
        VALUES (:nama, :email, :password_hash, 'admin', 'active')
    ");

    $stmt->execute([
        ':nama' => $nama,
        ':email' => $email,
        ':password_hash' => $hash
    ]);

    echo "Admin berhasil dibuat. Silakan login dengan email adminresikjaya@gmail.com dan password Admin123";
}
?>