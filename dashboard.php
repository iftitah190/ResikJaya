<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'worker') {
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
        u.status,
        wa.nik_pekerja,
        wa.sumber_lowongan,
        wa.created_at AS tanggal_daftar
    FROM users u
    LEFT JOIN worker_applications wa ON wa.user_id = u.id
    WHERE u.id = :id
    LIMIT 1
");
$stmt->execute([':id' => $_SESSION['user_id']]);
$worker = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$worker) {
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
    return $initials ?: 'PK';
}
?>

<?php if (!empty($_SESSION['flash_worker'])): ?>
  <div class="admin-alert">
    <?= htmlspecialchars($_SESSION['flash_worker']) ?>
  </div>
  <?php unset($_SESSION['flash_worker']); ?>
<?php endif; ?>

<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ResikJaya | Dashboard Pekerja</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="dashboard.css" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  </head>
  <body>
    <div class="dashboard-wrapper">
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
          <div class="mini-avatar"><?= htmlspecialchars(getInitials($worker['nama_lengkap'])) ?></div>
          <div class="mini-profile-text">
            <h3><?= htmlspecialchars($worker['nama_lengkap']) ?></h3>
            <p>Pekerja Aktif</p>
          </div>
        </div>

        <nav class="sidebar-menu">
          <a href="dashboard.php#profil-pekerja" class="sidebar-link active">
            <span class="sidebar-icon">👤</span>
            <span class="sidebar-label">Profil</span>
          </a>

          <a href="kegiatan-saya.php" class="sidebar-link">
            <span class="sidebar-icon">📝</span>
            <span class="sidebar-label">Kegiatan Saya</span>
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

      <main class="dashboard-main" id="dashboardMain">
        <div class="dashboard-topbar">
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
              <div>
                <div class="header-title-row">
                  <h1><?= htmlspecialchars($worker['nama_lengkap']) ?></h1>
                  <a href="index.php" class="breadcrumb-item">Home</a>
                </div>
                <p class="header-subtitle">
                  Dashboard pekerja untuk melihat data diri, pemasukan, layanan favorit, dan riwayat kegiatan kerja.
                </p>
              </div>
            </div>
          </div>
        </div>

        <section class="content-section" id="profil-pekerja">
          <div class="profile-card">
            <div class="profile-card-head">
              <div>
                <h2>Informasi Profil</h2>
                <p class="profile-card-description">
                  Detail akun dan data diri pekerja yang tersimpan di sistem ResikJaya.
                </p>
              </div>
              <div class="profile-card-badge">Profil</div>
            </div>

            <div class="profile-grid">
              <div class="profile-card-item">
                <label>Nama Lengkap</label>
                <span><?= htmlspecialchars($worker['nama_lengkap']) ?></span>
              </div>
              <div class="profile-card-item">
                <label>Email</label>
                <span><?= htmlspecialchars($worker['email']) ?></span>
              </div>
              <div class="profile-card-item">
                <label>No Telepon</label>
                <span><?= htmlspecialchars($worker['no_telepon'] ?: '-') ?></span>
              </div>
              <div class="profile-card-item">
                <label>Alamat</label>
                <span><?= htmlspecialchars($worker['alamat'] ?: '-') ?></span>
              </div>
              <div class="profile-card-item">
                <label>NIK</label>
                <span><?= htmlspecialchars($worker['nik_pekerja'] ?: '-') ?></span>
              </div>
              <div class="profile-card-item">
                <label>Mengetahui lowongan dari</label>
                <span><?= htmlspecialchars($worker['sumber_lowongan'] ?: '-') ?></span>
              </div>
              <div class="profile-card-item">
                <label>Status Akun</label>
                <span><?= htmlspecialchars($worker['status']) ?></span>
              </div>
              <div class="profile-card-item">
                <label>Tanggal Diverifikasi</label>
                <span><?= htmlspecialchars($worker['tanggal_daftar'] ? date('d M Y H:i', strtotime($worker['tanggal_daftar'])) : '-') ?></span>
              </div>
            </div>
          </div>
        </section>

        <section class="dashboard-content-grid">
          <div class="left-column">
            <div class="dashboard-card primary-outline-card">
              <div class="card-header">
                <h3>Data Diri Pekerja</h3>
                <p class="card-description">
                  Anda dapat memperbarui data diri yang tersimpan pada sistem ResikJaya.
                </p>
              </div>

  <form action="update-profile-pekerja.php" method="post" class="worker-profile-form">
    <div class="profile-edit-grid">
      <div class="profile-edit-group">
        <label for="nama_lengkap">Nama Lengkap</label>
        <input
          type="text"
          id="nama_lengkap"
          name="nama_lengkap"
          value="<?= htmlspecialchars($worker['nama_lengkap'] ?? '') ?>"
          required
        />
      </div>

      <div class="profile-edit-group">
        <label for="email">Email</label>
        <input
          type="email"
          id="email"
          name="email"
          value="<?= htmlspecialchars($worker['email'] ?? '') ?>"
          required
        />
      </div>

      <div class="profile-edit-group">
        <label for="no_telepon">No Telepon</label>
        <input
          type="text"
          id="no_telepon"
          name="no_telepon"
          value="<?= htmlspecialchars($worker['no_telepon'] ?? '') ?>"
          required
        />
      </div>

      <div class="profile-edit-group">
        <label for="nik_pekerja">NIK</label>
        <input
          type="text"
          id="nik_pekerja"
          name="nik_pekerja"
          value="<?= htmlspecialchars($worker['nik_pekerja'] ?? '') ?>"
          required
        />
      </div>

      <div class="profile-edit-group full-width">
        <label for="alamat">Alamat</label>
        <textarea
          id="alamat"
          name="alamat"
          rows="4"
          required
        ><?= htmlspecialchars($worker['alamat'] ?? '') ?></textarea>
      </div>

      <div class="profile-edit-group full-width">
        <label for="sumber_lowongan">Mengetahui lowongan dari</label>
        <select id="sumber_lowongan" name="sumber_lowongan" required>
          <?php
            $sumberList = ['website', 'instagram', 'tiktok', 'facebook', 'whatsapp', 'teman-keluarga', 'lainnya'];
            $selectedSumber = $worker['sumber_lowongan'] ?? '';
          ?>
          <option value="">Pilih sumber informasi</option>
          <?php foreach ($sumberList as $sumber): ?>
            <option value="<?= htmlspecialchars($sumber) ?>" <?= $selectedSumber === $sumber ? 'selected' : '' ?>>
              <?= htmlspecialchars(ucwords(str_replace('-', ' / ', $sumber))) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="profile-edit-actions">
      <button type="submit" class="upload-btn">Simpan Perubahan</button>
    </div>
  </form>
</div>
          </div>
        </section>
      </main>
    </div>

    <script src="dashboard.js"></script>
  </body>
</html>