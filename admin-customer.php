<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: masuk.php');
    exit;
}

require 'koneksi.php';

$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

function getInitials($name) {
    $words = preg_split('/\s+/', trim($name));
    $initials = '';

    foreach ($words as $word) {
        if ($word !== '') {
            $initials .= strtoupper(substr($word, 0, 1));
        }
        if (strlen($initials) >= 2) {
            break;
        }
    }

    return $initials ?: 'CU';
}

function getStatusLabel($status) {
    if ($status === 'active') return 'Aktif';
    if ($status === 'inactive') return 'Nonaktif';
    return 'Pending';
}

function getStatusClass($status) {
    if ($status === 'active') return 'status-approved';
    if ($status === 'inactive') return 'status-rejected';
    return 'status-process';
}

$totalCustomer = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();

$stmt = $pdo->query("
    SELECT id, nama_lengkap, email, umur, no_telepon, alamat, jenis_kelamin, tanggal_lahir, status, created_at
    FROM users
    WHERE role = 'customer'
    ORDER BY created_at DESC, id DESC
");
$customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ResikJaya | Data Customer</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="dashboard.css" />
  </head>
  <body>
    <div class="dashboard-wrapper admin-dashboard-wrapper">
      <aside class="main-sidebar" id="mainSidebar">
        <div class="sidebar-top">
          <div class="sidebar-brand">
            <span class="brand-icon">🫧</span>
            <span class="brand-text">ResikJaya</span>
          </div>

          <button
            class="sidebar-toggle sidebar-toggle-desktop"
            id="sidebarToggleDesktop"
            aria-label="Tutup sidebar"
            type="button"
          >
            ☰
          </button>
        </div>

        <div class="sidebar-profile-mini">
          <div class="mini-avatar">AD</div>
          <div class="mini-profile-text">
            <h3>Admin ResikJaya</h3>
            <p>Akses Penuh Sistem</p>
          </div>
        </div>

        <nav class="sidebar-menu admin-sidebar-menu">
          <a href="admin.php" class="sidebar-link">
            <span class="sidebar-icon">👥</span>
            <span class="sidebar-label">Data Akun</span>
          </a>

          <a href="admin-customer.php" class="sidebar-link active">
            <span class="sidebar-icon">🧍</span>
            <span class="sidebar-label">Customer</span>
          </a>

          <a href="admin-pekerja.php" class="sidebar-link">
            <span class="sidebar-icon">🧹</span>
            <span class="sidebar-label">Pekerja</span>
          </a>

          <a href="#" class="sidebar-link">
            <span class="sidebar-icon">📊</span>
            <span class="sidebar-label">Laporan</span>
          </a>
        </nav>

        <div class="sidebar-bottom">
          <a href="logout.php" class="sidebar-link logout-link">
            <span class="sidebar-icon">↩</span>
            <span class="sidebar-label">Logout</span>
          </a>
        </div>
      </aside>

      <div class="sidebar-overlay" id="sidebarOverlay"></div>

      <main class="dashboard-main admin-dashboard-main" id="dashboardMain">
        <div class="dashboard-topbar admin-topbar">
          <div class="topbar-left">
            <button
              class="mobile-menu-btn"
              id="mobileMenuBtn"
              type="button"
              aria-label="Buka sidebar"
            >
              ☰
            </button>

            <div class="content-header">
              <div class="header-title-row">
                <h1>Data Customer</h1>
                <a href="admin.php" class="breadcrumb-item">Kembali</a>
              </div>
              <p class="header-subtitle">
                Halaman detail seluruh customer yang sudah terdaftar di sistem ResikJaya.
              </p>
            </div>
          </div>
        </div>

        <?php if ($flash): ?>
          <div class="admin-alert">
            <?= htmlspecialchars($flash) ?>
          </div>
        <?php endif; ?>

        <section class="admin-summary-grid">
          <div class="stat-card">
            <div class="stat-icon">🧍</div>
            <div>
              <h3>Total Customer</h3>
              <p><?= $totalCustomer ?></p>
            </div>
          </div>
        </section>

        <section class="dashboard-card primary-outline-card admin-table-card">
          <div class="admin-card-head">
            <div>
              <h3>Rincian Data Customer</h3>
              <p class="card-description">
                Menampilkan data customer secara lebih lengkap dari tabel users.
              </p>
            </div>
          </div>

          <div class="admin-total-row">
            <strong>Total Data: <?= $totalCustomer ?> Customer</strong>
          </div>

          <div class="admin-table-wrapper">
            <table class="admin-table">
              <thead>
                <tr>
                  <th>Nama</th>
                  <th>Email</th>
                  <th>Umur</th>
                  <th>No Telepon</th>
                  <th>Alamat</th>
                  <th>Jenis Kelamin</th>
                  <th>Tanggal Lahir</th>
                  <th>Status</th>
                  <th>Dibuat</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php if (count($customers) > 0): ?>
                  <?php foreach ($customers as $customer): ?>
                    <tr>
                      <td>
                        <div class="admin-user">
                          <span class="admin-user-avatar"><?= htmlspecialchars(getInitials($customer['nama_lengkap'])) ?></span>
                          <span><?= htmlspecialchars($customer['nama_lengkap']) ?></span>
                        </div>
                      </td>
                      <td><?= htmlspecialchars($customer['email']) ?></td>
                      <td><?= htmlspecialchars($customer['umur'] ?: '-') ?></td>
                      <td><?= htmlspecialchars($customer['no_telepon'] ?: '-') ?></td>
                      <td><?= htmlspecialchars($customer['alamat'] ?: '-') ?></td>
                      <td><?= htmlspecialchars($customer['jenis_kelamin'] ?: '-') ?></td>
                      <td><?= htmlspecialchars($customer['tanggal_lahir'] ?: '-') ?></td>
                      <td>
                        <span class="status-badge <?= getStatusClass($customer['status']) ?>">
                          <?= htmlspecialchars(getStatusLabel($customer['status'])) ?>
                        </span>
                      </td>
                      <td><?= htmlspecialchars(date('d M Y H:i', strtotime($customer['created_at']))) ?></td>
                      <td>
                        <form action="hapus-user.php" method="post" onsubmit="return confirm('Yakin ingin menghapus customer ini?');">
                          <input type="hidden" name="user_id" value="<?= (int)$customer['id'] ?>">
                          <button type="submit" class="action-btn" title="Hapus">🗑</button>
                        </form>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="10" style="text-align:center;padding:24px;">
                      Belum ada data customer.
                    </td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </section>
      </main>
    </div>

    <script src="dashboard.js"></script>
  </body>
</html>