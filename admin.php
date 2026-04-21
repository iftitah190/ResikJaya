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

    return $initials ?: 'U';
}

function getRoleLabel($role) {
    return $role === 'worker' ? 'Pekerja' : ($role === 'admin' ? 'Admin' : 'Customer');
}

function getRoleClass($role) {
    return $role === 'worker' ? 'role-worker' : ($role === 'admin' ? 'role-admin' : 'role-customer');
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

$totalAkun = (int) $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalCustomer = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
$totalPekerja = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'worker'")->fetchColumn();

$stmt = $pdo->query("
    SELECT id, nama_lengkap, email, role, status, created_at
    FROM users
    ORDER BY created_at DESC, id DESC
");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

$adminStmt = $pdo->prepare("
    SELECT id, nama_lengkap, email, no_telepon, alamat, umur, jenis_kelamin, tanggal_lahir, status, created_at
    FROM users
    WHERE id = :id
    LIMIT 1
");
$adminStmt->execute([':id' => $_SESSION['user_id']]);
$adminProfile = $adminStmt->fetch(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ResikJaya | Admin Dashboard</title>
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
          <div class="mini-avatar"><?= htmlspecialchars(getInitials($adminProfile['nama_lengkap'] ?? 'Admin')) ?></div>
          <div class="mini-profile-text">
            <h3><?= htmlspecialchars($adminProfile['nama_lengkap'] ?? 'Admin ResikJaya') ?></h3>
            <p><?= htmlspecialchars($adminProfile['email'] ?? 'Akses Penuh Sistem') ?></p>
          </div>
        </div>

        <nav class="sidebar-menu admin-sidebar-menu">
         <a href="admin.php" class="sidebar-link active">
         <span class="sidebar-icon">👥</span>
            <span class="sidebar-label">Data Akun</span>
            </a>

         <a href="admin-customer.php" class="sidebar-link">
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
                <h1>Data Akun Pengguna</h1>
                <a href="index.php" class="breadcrumb-item">Home</a>
              </div>
              <p class="header-subtitle">
                Halaman admin untuk melihat data customer dan pekerja yang telah memiliki akun di sistem ResikJaya.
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
            <div class="stat-icon">👥</div>
            <div>
              <h3>Total Akun</h3>
              <p><?= $totalAkun ?></p>
            </div>
          </div>

          <div class="stat-card">
            <div class="stat-icon">🧍</div>
            <div>
              <h3>Total Customer</h3>
              <p><?= $totalCustomer ?></p>
            </div>
          </div>

          <div class="stat-card">
            <div class="stat-icon">🧹</div>
            <div>
              <h3>Total Pekerja</h3>
              <p><?= $totalPekerja ?></p>
            </div>
          </div>
        </section>

        <section class="dashboard-card primary-outline-card admin-profile-card">
          <div class="admin-card-head">
            <div>
              <h3>Profil Admin</h3>
              <p class="card-description">
                Data akun admin yang sedang login dan dapat digunakan untuk administrasi sistem.
              </p>
            </div>
          </div>

          <div class="admin-profile-grid">
            <div class="profile-field"><strong>Nama:</strong> <?= htmlspecialchars($adminProfile['nama_lengkap'] ?? '-') ?></div>
            <div class="profile-field"><strong>Email:</strong> <?= htmlspecialchars($adminProfile['email'] ?? '-') ?></div>
            <div class="profile-field"><strong>No. Telepon:</strong> <?= htmlspecialchars($adminProfile['no_telepon'] ?? '-') ?></div>
            <div class="profile-field"><strong>Alamat:</strong> <?= htmlspecialchars($adminProfile['alamat'] ?? '-') ?></div>
            <div class="profile-field"><strong>Umur:</strong> <?= htmlspecialchars($adminProfile['umur'] ?? '-') ?></div>
            <div class="profile-field"><strong>Jenis Kelamin:</strong> <?= htmlspecialchars($adminProfile['jenis_kelamin'] ?? '-') ?></div>
            <div class="profile-field"><strong>Tanggal Lahir:</strong> <?= htmlspecialchars($adminProfile['tanggal_lahir'] ?? '-') ?></div>
            <div class="profile-field"><strong>Status:</strong> <?= htmlspecialchars(getStatusLabel($adminProfile['status'] ?? 'active')) ?></div>
            <div class="profile-field"><strong>Dibuat:</strong> <?= htmlspecialchars($adminProfile ? date('d M Y H:i', strtotime($adminProfile['created_at'])) : '-') ?></div>
          </div>
        </section>

        <section class="dashboard-card primary-outline-card admin-table-card">
          <div class="admin-card-head">
            <div>
              <h3>Daftar Akun ResikJaya</h3>
              <p class="card-description">
                Data akun yang sudah terdaftar pada sistem dan tersimpan di database.
              </p>
            </div>
          </div>

          <div class="admin-total-row">
            <strong>Total Data: <?= $totalAkun ?> Akun</strong>
          </div>

          <div class="admin-table-wrapper">
            <table class="admin-table">
              <thead>
                <tr>
                  <th>Nama</th>
                  <th>Email</th>
                  <th>Tipe Akun</th>
                  <th>Status</th>
                  <th>Dibuat</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php if (count($users) > 0): ?>
                  <?php foreach ($users as $user): ?>
                    <tr>
                      <td>
                        <div class="admin-user">
                          <span class="admin-user-avatar"><?= htmlspecialchars(getInitials($user['nama_lengkap'])) ?></span>
                          <span><?= htmlspecialchars($user['nama_lengkap']) ?></span>
                        </div>
                      </td>
                      <td><?= htmlspecialchars($user['email']) ?></td>
                      <td>
                        <span class="role-badge <?= getRoleClass($user['role']) ?>">
                          <?= htmlspecialchars(getRoleLabel($user['role'])) ?>
                        </span>
                      </td>
                      <td>
                        <span class="status-badge <?= getStatusClass($user['status']) ?>">
                          <?= htmlspecialchars(getStatusLabel($user['status'])) ?>
                        </span>
                      </td>
                      <td><?= htmlspecialchars(date('d M Y H:i', strtotime($user['created_at']))) ?></td>
                      <td>
                        <?php if ((int)$user['id'] !== (int)$_SESSION['user_id']): ?>
                          <form action="hapus-user.php" method="post" onsubmit="return confirm('Yakin ingin menghapus akun ini?');">
                            <input type="hidden" name="user_id" value="<?= (int)$user['id'] ?>">
                            <button type="submit" class="action-btn" title="Hapus">🗑</button>
                          </form>
                        <?php else: ?>
                          <span style="color:#64748b;font-size:13px;">Akun aktif</span>
                        <?php endif; ?>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="6" style="text-align:center;padding:24px;">
                      Belum ada data akun.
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