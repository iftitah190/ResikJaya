<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: masuk.php');
    exit;
}

require 'koneksi.php';

$stmt = $pdo->prepare("
    SELECT 
        u.id,
        u.nama_lengkap,
        u.email,
        u.no_telepon,
        u.alamat,
        u.umur,
        u.jenis_kelamin,
        u.tanggal_lahir,
        u.status,
        u.created_at AS tanggal_daftar
    FROM users u
    WHERE u.id = :id
    LIMIT 1
");
$stmt->execute([':id' => $_SESSION['user_id']]);
$customer = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$customer) {
    session_unset();
    session_destroy();
    header('Location: masuk.php');
    exit;
}

function getInitials($name) {
    $words = preg_split('/\s+/', trim($name));
    $initials = '';
    foreach ($words as $word) {
        if ($word !== '') {
            $initials .= strtoupper(substr($word, 0, 1));
        }
        if (strlen($initials) >= 2) break;
    }
    return $initials ?: 'CS';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Customer - Resik Jaya</title>
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="order.css">
    <style>
        .order-form {
            max-width: 600px;
            margin: 0 auto;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .btn-submit {
            background-color: #15803d;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .btn-submit:hover {
            background-color: #166534;
        }
        .success-message {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            border: 1px solid #c3e6cb;
            border-radius: 4px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="avatar">
                    <span><?php echo getInitials($customer['nama_lengkap']); ?></span>
                </div>
                <h2><?php echo htmlspecialchars($customer['nama_lengkap']); ?></h2>
                <p>Customer</p>
            </div>
            <nav class="sidebar-nav">
                <a href="#profile" class="nav-link active">Profil</a>
                <a href="#order" class="nav-link">Pesan Layanan</a>
                <a href="kegiatan-saya.php" class="nav-link">Kegiatan Saya</a>
                <a href="logout.php" class="nav-link">Logout</a>
            </nav>
        </aside>
        <main class="main-content">
            <header class="main-header">
                <h1>Selamat Datang, <?php echo htmlspecialchars($customer['nama_lengkap']); ?>!</h1>
                <p>Dashboard Customer Resik Jaya</p>
                <?php if (isset($_GET['success'])): ?>
                    <div class="success-message">
                        <?php
                        if ($_GET['success'] === 'tambah') {
                            echo 'Data order berhasil disimpan.';
                        } elseif ($_GET['success'] === 'update') {
                            echo 'Data order berhasil diperbarui.';
                        } elseif ($_GET['success'] === 'hapus') {
                            echo 'Data order berhasil dihapus.';
                        }
                        ?>
                    </div>
                <?php endif; ?>
            </header>
            <section id="profile" class="content-section">
                <h2>Informasi Profil</h2>
                <div class="profile-info">
                    <div class="info-item">
                        <label>Nama Lengkap:</label>
                        <span><?php echo htmlspecialchars($customer['nama_lengkap']); ?></span>
                    </div>
                    <div class="info-item">
                        <label>Email:</label>
                        <span><?php echo htmlspecialchars($customer['email']); ?></span>
                    </div>
                    <div class="info-item">
                        <label>No. Telepon:</label>
                        <span><?php echo htmlspecialchars($customer['no_telepon']); ?></span>
                    </div>
                    <div class="info-item">
                        <label>Alamat:</label>
                        <span><?php echo htmlspecialchars($customer['alamat']); ?></span>
                    </div>
                    <div class="info-item">
                        <label>Umur:</label>
                        <span><?php echo htmlspecialchars($customer['umur']); ?> tahun</span>
                    </div>
                    <div class="info-item">
                        <label>Jenis Kelamin:</label>
                        <span><?php echo htmlspecialchars($customer['jenis_kelamin']); ?></span>
                    </div>
                    <div class="info-item">
                        <label>Tanggal Lahir:</label>
                        <span><?php echo htmlspecialchars($customer['tanggal_lahir']); ?></span>
                    </div>
                    <div class="info-item">
                        <label>Status:</label>
                        <span><?php echo htmlspecialchars($customer['status']); ?></span>
                    </div>
                    <div class="info-item">
                        <label>Tanggal Daftar:</label>
                        <span><?php echo htmlspecialchars($customer['tanggal_daftar']); ?></span>
                    </div>
                </div>
            </section>
            <section id="order" class="content-section">
                <h2>Pesan Layanan</h2>
                <form action="order.php" method="POST" class="order-form">
                    <input type="hidden" name="from" value="dashboard">
                    <div class="form-group">
                        <label for="nama">Nama:</label>
                        <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($customer['nama_lengkap']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="telepon">Telepon:</label>
                        <input type="text" id="telepon" name="telepon" value="<?php echo htmlspecialchars($customer['no_telepon']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($customer['email']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="layanan">Layanan:</label>
                        <select id="layanan" name="layanan" required>
                            <option value="">Pilih Layanan</option>
                            <option value="skala-kecil">Skala Kecil</option>
                            <option value="skala-besar">Skala Besar</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="alamat">Alamat:</label>
                        <textarea id="alamat" name="alamat" required><?php echo htmlspecialchars($customer['alamat']); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="tanggal">Tanggal:</label>
                        <input type="date" id="tanggal" name="tanggal" required>
                    </div>
                    <div class="form-group">
                        <label for="waktu">Waktu:</label>
                        <input type="time" id="waktu" name="waktu" required>
                    </div>
                    <div class="form-group">
                        <label for="catatan">Catatan:</label>
                        <textarea id="catatan" name="catatan"></textarea>
                    </div>
                    <button type="submit" class="btn-submit">Pesan Sekarang</button>
                </form>
            </section>
        </main>
    </div>
    <script src="dashboard.js"></script>
</body>
</html>