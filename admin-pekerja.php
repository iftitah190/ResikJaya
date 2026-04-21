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

    return $initials ?: 'PK';
}

function getApplicationStatusLabel($status) {
    if ($status === 'approved') return 'Disetujui';
    if ($status === 'rejected') return 'Ditolak';
    return 'Pending';
}

function getApplicationStatusClass($status) {
    if ($status === 'approved') return 'status-approved';
    if ($status === 'rejected') return 'status-rejected';
    return 'status-process';
}

$totalWorkerUsers = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'worker'")->fetchColumn();
$totalApplications = (int) $pdo->query("SELECT COUNT(*) FROM worker_applications")->fetchColumn();

$workerUsersStmt = $pdo->query("
    SELECT id, nama_lengkap, email, no_telepon, alamat, status, created_at
    FROM users
    WHERE role = 'worker'
    ORDER BY created_at DESC, id DESC
");
$workerUsers = $workerUsersStmt->fetchAll(PDO::FETCH_ASSOC);

$appStmt = $pdo->query("
    SELECT id, nama_pekerja, nik_pekerja, alamat_pekerja, email_pekerja, telepon_pekerja, sumber_lowongan, status, user_id, created_at
    FROM worker_applications
    ORDER BY created_at DESC, id DESC
");
$applications = $appStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ResikJaya | Data Pekerja</title>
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

          <a href="admin-customer.php" class="sidebar-link">
            <span class="sidebar-icon">🧍</span>
            <span class="sidebar-label">Customer</span>
          </a>

          <a href="admin-pekerja.php" class="sidebar-link active">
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
                <h1>Data Pekerja</h1>
                <a href="admin.php" class="breadcrumb-item">Kembali</a>
              </div>
              <p class="header-subtitle">
                Menampilkan pendaftar calon pekerja dan akun pekerja yang sudah aktif.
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
            <div class="stat-icon">🧹</div>
            <div>
              <h3>Akun Pekerja Aktif</h3>
              <p><?= $totalWorkerUsers ?></p>
            </div>
          </div>

          <div class="stat-card">
            <div class="stat-icon">📝</div>
            <div>
              <h3>Pendaftaran Pekerja</h3>
              <p><?= $totalApplications ?></p>
            </div>
          </div>
        </section>

        <section class="dashboard-card primary-outline-card admin-table-card">
          <div class="admin-card-head">
            <div>
              <h3>Pendaftaran Calon Pekerja</h3>
              <p class="card-description">
                Data yang masuk dari form gabung sebagai pekerja.
              </p>
            </div>
          </div>

          <div class="admin-table-wrapper">
            <table class="admin-table">
              <thead>
                <tr>
                  <th>Nama</th>
                  <th>NIK</th>
                  <th>Alamat</th>
                  <th>Email</th>
                  <th>No Telepon</th>
                  <th>Sumber</th>
                  <th>Status</th>
                  <th>Dibuat</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php if (count($applications) > 0): ?>
                  <?php foreach ($applications as $app): ?>
                    <tr>
                      <td>
                        <div class="admin-user">
                          <span class="admin-user-avatar"><?= htmlspecialchars(getInitials($app['nama_pekerja'])) ?></span>
                          <span><?= htmlspecialchars($app['nama_pekerja']) ?></span>
                        </div>
                      </td>
                      <td><?= htmlspecialchars($app['nik_pekerja']) ?></td>
                      <td><?= htmlspecialchars($app['alamat_pekerja']) ?></td>
                      <td><?= htmlspecialchars($app['email_pekerja']) ?></td>
                      <td><?= htmlspecialchars($app['telepon_pekerja']) ?></td>
                      <td><?= htmlspecialchars($app['sumber_lowongan']) ?></td>
                      <td>
                        <span class="status-badge <?= getApplicationStatusClass($app['status']) ?>">
                          <?= htmlspecialchars(getApplicationStatusLabel($app['status'])) ?>
                        </span>
                      </td>
                      <td><?= htmlspecialchars(date('d M Y H:i', strtotime($app['created_at']))) ?></td>
                      <td>
                        <?php if (empty($app['user_id'])): ?>
                          <form action="buat-akun-pekerja.php" method="post" style="margin-bottom:8px;">
                            <input type="hidden" name="application_id" value="<?= (int)$app['id'] ?>">
                            <button type="submit" class="toolbar-btn toolbar-btn-primary" style="padding:10px 14px;">Buat Akun</button>
                          </form>
                        <?php else: ?>
                          <span style="color:#15803d;font-size:13px;font-weight:700;">Akun sudah dibuat</span>
                        <?php endif; ?>

                        <form action="hapus-pekerja.php" method="post" onsubmit="return confirm('Yakin ingin menghapus data calon pekerja ini?');">
                          <input type="hidden" name="application_id" value="<?= (int)$app['id'] ?>">
                          <button type="submit" class="action-btn" title="Hapus">🗑</button>
                        </form>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="9" style="text-align:center;padding:24px;">
                      Belum ada pendaftaran calon pekerja.
                    </td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </section>

        <section class="dashboard-card primary-outline-card admin-table-card" style="margin-top:24px;">
          <div class="admin-card-head">
            <div>
              <h3>Akun Pekerja Aktif</h3>
              <p class="card-description">
                Data pekerja yang sudah berhasil dibuatkan akun dan bisa login ke dashboard.
              </p>
            </div>
          </div>

          <div class="admin-table-wrapper">
            <table class="admin-table">
              <thead>
                <tr>
                  <th>Nama</th>
                  <th>Email</th>
                  <th>No Telepon</th>
                  <th>Alamat</th>
                  <th>Status</th>
                  <th>Dibuat</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php if (count($workerUsers) > 0): ?>
                  <?php foreach ($workerUsers as $worker): ?>
                    <tr>
                      <td>
                        <div class="admin-user">
                          <span class="admin-user-avatar"><?= htmlspecialchars(getInitials($worker['nama_lengkap'])) ?></span>
                          <span><?= htmlspecialchars($worker['nama_lengkap']) ?></span>
                        </div>
                      </td>
                      <td><?= htmlspecialchars($worker['email']) ?></td>
                      <td><?= htmlspecialchars($worker['no_telepon'] ?: '-') ?></td>
                      <td><?= htmlspecialchars($worker['alamat'] ?: '-') ?></td>
                      <td>
                        <span class="status-badge <?= $worker['status'] === 'active' ? 'status-approved' : ($worker['status'] === 'inactive' ? 'status-rejected' : 'status-process') ?>">
                          <?= htmlspecialchars($worker['status']) ?>
                        </span>
                      </td>
                      <td><?= htmlspecialchars(date('d M Y H:i', strtotime($worker['created_at']))) ?></td>
                      <td>
                        <form action="hapus-user.php" method="post" onsubmit="return confirm('Yakin ingin menghapus akun pekerja ini?');">
                          <input type="hidden" name="user_id" value="<?= (int)$worker['id'] ?>">
                          <button type="submit" class="action-btn" title="Hapus">🗑</button>
                        </form>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="7" style="text-align:center;padding:24px;">
                      Belum ada akun pekerja aktif.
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