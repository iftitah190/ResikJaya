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
        if (strlen($initials) >= 2) {
            break;
        }
    }

    return $initials ?: 'PK';
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ResikJaya | Kegiatan Saya</title>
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
          <a href="dashboard.php" class="sidebar-link">
            <span class="sidebar-icon">👤</span>
            <span class="sidebar-label">Nama Pekerja</span>
          </a>

          <a href="kegiatan-saya.php" class="sidebar-link active">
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
                  <h1>Kegiatan Saya</h1>
                  <a href="index.php" class="breadcrumb-item">Home</a>
                </div>
                <p class="header-subtitle">
                  Halaman khusus untuk melihat riwayat aktivitas kerja <?= htmlspecialchars($worker['nama_lengkap']) ?>.
                </p>
              </div>
            </div>
          </div>
        </div>

        <section class="dashboard-content-grid">
          <div class="left-column">
            <div
              class="dashboard-card primary-outline-card activity-section-card"
              id="kegiatan-saya"
            >
              <div class="card-header activity-header-block">
                <div>
                  <h3>Kegiatan Saya</h3>
                  <p class="card-description">
                    Riwayat aktivitas pekerjaan pekerja ResikJaya ditampilkan
                    dalam halaman khusus.
                  </p>
                </div>
              </div>

              <div class="activity-summary-strip">
                <div class="activity-summary-icon">🗂</div>
                <div class="activity-summary-text">
                  <h4>Total Aktivitas Tercatat</h4>
                  <div class="activity-summary-value" id="activitySummaryValue">
                    0
                  </div>
                  <p id="activitySummaryDesc">
                    Data aktivitas akan ditampilkan di bawah ini.
                  </p>
                </div>
              </div>

              <div class="activity-toolbar">
                <div class="activity-toolbar-left">
                  <select id="activityPeriodFilter" class="activity-select">
                    <option value="semua">Semua Periode</option>
                    <option value="2026-04">April 2026</option>
                    <option value="2026-03">Maret 2026</option>
                    <option value="2026-02">Februari 2026</option>
                  </select>

                  <input
                    type="text"
                    id="activitySearch"
                    class="activity-search-input"
                    placeholder="Cari kegiatan..."
                  />
                </div>

                <div class="activity-toolbar-right">
                  <button
                    class="toolbar-btn toolbar-btn-light"
                    id="btnBackToTop"
                    type="button"
                  >
                    Kembali
                  </button>
                  <button
                    class="toolbar-btn toolbar-btn-primary"
                    id="btnAddActivity"
                    type="button"
                  >
                    Tambah
                  </button>
                </div>
              </div>

              <div class="activity-table-header">
                <div>Rincian Kegiatan</div>
                <div>Upah</div>
                <div>Status</div>
                <div>Opsi</div>
              </div>

              <div class="activity-list" id="activityList"></div>
            </div>
          </div>
        </section>
      </main>
    </div>

    <script src="dashboard.js"></script>
  </body>
</html>