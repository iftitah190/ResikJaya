<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: masuk.php');
    exit;
}

require 'koneksi.php';

$errorText = '';
$successText = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['mode'] ?? '') === 'update_profile') {
    $nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $no_telepon = trim($_POST['no_telepon'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $umur = trim($_POST['umur'] ?? '');
    $jenis_kelamin = trim($_POST['jenis_kelamin'] ?? '');
    $tanggal_lahir = trim($_POST['tanggal_lahir'] ?? '');

    if ($nama_lengkap === '' || $email === '' || $no_telepon === '' || $alamat === '' || $jenis_kelamin === '') {
        $errorText = 'Nama, email, telepon, alamat, dan jenis kelamin wajib diisi.';
    } else {
        $checkEmail = $pdo->prepare("SELECT id FROM users WHERE email = :email AND id != :id LIMIT 1");
        $checkEmail->execute([
            ':email' => $email,
            ':id' => $_SESSION['user_id']
        ]);

        if ($checkEmail->fetch()) {
            $errorText = 'Email sudah digunakan oleh akun lain.';
        } else {
            try {
                $updateProfile = $pdo->prepare("UPDATE users SET nama_lengkap = :nama_lengkap, email = :email, no_telepon = :no_telepon, alamat = :alamat, umur = :umur, jenis_kelamin = :jenis_kelamin, tanggal_lahir = :tanggal_lahir WHERE id = :id");
                $updateProfile->execute([
                    ':nama_lengkap' => $nama_lengkap,
                    ':email' => $email,
                    ':no_telepon' => $no_telepon,
                    ':alamat' => $alamat,
                    ':umur' => $umur,
                    ':jenis_kelamin' => $jenis_kelamin,
                    ':tanggal_lahir' => $tanggal_lahir,
                    ':id' => $_SESSION['user_id']
                ]);

                if ($updateProfile->rowCount() > 0) {
                    $successText = 'Informasi akun berhasil diperbarui.';
                } else {
                    $successText = 'Tidak ada perubahan yang tersimpan.';
                }
            } catch (PDOException $e) {
                $errorText = 'Gagal menyimpan profil: ' . $e->getMessage();
            }
        }
    }
}

$customerOrders = $pdo->prepare("SELECT * FROM orders WHERE user_id = :user_id ORDER BY id DESC");
$customerOrders->execute([':user_id' => $_SESSION['user_id']]);
$orders = $customerOrders->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare("SELECT id, nama_lengkap, email, no_telepon, alamat, umur, jenis_kelamin, tanggal_lahir, status FROM users WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $_SESSION['user_id']]);
$customer = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$customer) {
    session_unset();
    session_destroy();
    header('Location: masuk.php');
    exit;
}

if (isset($_GET['success'])) {
    if ($_GET['success'] === 'tambah') {
        $successText = 'Order layanan berhasil dibuat.';
    } elseif ($_GET['success'] === 'update') {
        $successText = 'Order layanan berhasil diperbarui.';
    } elseif ($_GET['success'] === 'hapus') {
        $successText = 'Order layanan berhasil dihapus.';
    }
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
<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ResikJaya | Dashboard Customer</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="dashboard.css" />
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
          <div class="mini-avatar"><?= htmlspecialchars(getInitials($customer['nama_lengkap'])) ?></div>
          <div class="mini-profile-text">
            <h3><?= htmlspecialchars($customer['nama_lengkap']) ?></h3>
            <p>Customer Aktif</p>
          </div>
        </div>

        <nav class="sidebar-menu">
          <a href="dashboard-customer.php" class="sidebar-link active">
            <span class="sidebar-icon">🏠</span>
            <span class="sidebar-label">Dashboard</span>
          </a>
          <a href="#layanan-form" class="sidebar-link">
            <span class="sidebar-icon">🧹</span>
            <span class="sidebar-label">Layanan</span>
          </a>
          <a href="order.php" class="sidebar-link">
            <span class="sidebar-icon">📩</span>
            <span class="sidebar-label">Order Layanan</span>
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
                  <h1><?= htmlspecialchars($customer['nama_lengkap']) ?></h1>
                  <a href="index.php" class="breadcrumb-item">Home</a>
                </div>
                <p class="header-subtitle">
                  Dashboard pelanggan untuk melihat informasi akun dan memesan layanan ResikJaya.
                </p>
              </div>
            </div>
          </div>
        </div>

        <?php if (!empty($successText)): ?>
          <div class="admin-alert" style="margin: 24px; padding: 16px; background: #d1fae5; color: #065f46; border-radius: 8px; border: 1px solid #a7f3d0;">
            <?= htmlspecialchars($successText) ?>
          </div>
        <?php endif; ?>
        <?php if (!empty($errorText)): ?>
          <div class="admin-alert" style="margin: 24px; padding: 16px; background: #fee2e2; color: #991b1b; border-radius: 8px; border: 1px solid #fecaca;">
            <?= htmlspecialchars($errorText) ?>
          </div>
        <?php endif; ?>

        <section class="stats-grid" id="profil-customer">
          <div class="stat-card">
            <div class="stat-icon">📧</div>
            <div>
              <h3>Email</h3>
              <p style="font-size:18px;"><?= htmlspecialchars($customer['email']) ?></p>
            </div>
          </div>

          <div class="stat-card">
            <div class="stat-icon">📱</div>
            <div>
              <h3>No Telepon</h3>
              <p style="font-size:18px;"><?= htmlspecialchars($customer['no_telepon'] ?: '-') ?></p>
            </div>
          </div>

          <div class="stat-card profile-stat-card">
            <div class="profile-stat-content">
              <h3>Status Akun</h3>
              <p style="font-size:18px; color:#15803d; font-weight:700;"><?= htmlspecialchars($customer['status']) ?></p>
            </div>
          </div>
        </section>

        <section class="dashboard-content-grid">
          <div class="left-column">
            <div class="dashboard-card primary-outline-card">
              <div class="card-header">
                <h3>Bagian Layanan Customer</h3>
                <p class="card-description">
                  Pilih layanan yang ingin dipesan, atau lanjutkan langsung ke formulir order.
                </p>
              </div>

              <div class="service-grid">
                <div class="service-item">
                  <div class="service-item-icon">🏠</div>
                  <div>
                    <h4>Skala Kecil</h4>
                    <p>Pesan layanan kebersihan untuk rumah, kos, apartemen, atau ruang tinggal.</p>
                  </div>
                  <a href="skala-kecil.php" class="order-btn">Order Skala Kecil</a>
                </div>

                <div class="service-item">
                  <div class="service-item-icon">🏢</div>
                  <div>
                    <h4>Skala Besar</h4>
                    <p>Pesan layanan untuk kantor, sekolah, ruko, tempat usaha, dan area luas.</p>
                  </div>
                  <a href="skala-besar.php" class="order-btn">Order Skala Besar</a>
                </div>

                <div class="service-item">
                  <div class="service-item-icon">📩</div>
                  <div>
                    <h4>Pesan Langsung</h4>
                    <p>Lanjutkan ke daftar layanan untuk membuat request layanan secara cepat.</p>
                  </div>
                  <a href="index.php#layanan" class="order-btn">Pesan Sekarang</a>
                </div>
              </div>
            </div>

            <div id="layanan-form" class="dashboard-card primary-outline-card">
              <div class="card-header">
                <h3>Form Pemesanan Layanan</h3>
                <p class="card-description">
                  Isi detail layanan yang ingin dipesan. Form ini akan menyimpan order ke sistem.
                </p>
              </div>

              <form id="order-form" action="order.php" method="POST" class="worker-profile-form">
                <input type="hidden" name="mode" id="order-mode" value="create">
                <input type="hidden" name="id" id="order-id" value="">
                <input type="hidden" name="from" value="dashboard">

                <div class="profile-edit-grid">
                  <div class="profile-edit-group">
                    <label for="nama">Nama Lengkap</label>
                    <input
                      type="text"
                      id="nama"
                      name="nama"
                      value="<?= htmlspecialchars($customer['nama_lengkap']) ?>"
                      required
                    />
                  </div>

                  <div class="profile-edit-group">
                    <label for="telepon">No Telepon</label>
                    <input
                      type="text"
                      id="telepon"
                      name="telepon"
                      value="<?= htmlspecialchars($customer['no_telepon'] ?: '') ?>"
                      required
                    />
                  </div>

                  <div class="profile-edit-group">
                    <label for="email">Email</label>
                    <input
                      type="email"
                      id="email"
                      name="email"
                      value="<?= htmlspecialchars($customer['email']) ?>"
                      required
                    />
                  </div>

                  <div class="profile-edit-group">
                    <label for="layanan">Jenis Layanan</label>
                    <select id="layanan" name="layanan" required>
                      <option value="">Pilih layanan</option>
                      <option value="ART Harian">ART Harian</option>
                      <option value="ART Bulanan">ART Bulanan</option>
                      <option value="Deep Cleaning">Deep Cleaning</option>
                      <option value="Paket Hemat">Paket Hemat</option>
                      <option value="Paket Reguler">Paket Reguler</option>
                      <option value="Paket Super">Paket Super</option>
                    </select>
                  </div>

                  <div class="profile-edit-group full-width">
                    <label for="alamat">Alamat</label>
                    <textarea
                      id="alamat"
                      name="alamat"
                      rows="3"
                      required
                    ><?= htmlspecialchars($customer['alamat'] ?: '') ?></textarea>
                  </div>

                  <div class="profile-edit-group">
                    <label for="tanggal">Tanggal</label>
                    <input
                      type="date"
                      id="tanggal"
                      name="tanggal"
                      required
                    />
                  </div>

                  <div class="profile-edit-group">
                    <label for="waktu">Waktu</label>
                    <input
                      type="time"
                      id="waktu"
                      name="waktu"
                      required
                    />
                  </div>

                  <div class="profile-edit-group full-width">
                    <label for="catatan">Catatan</label>
                    <textarea
                      id="catatan"
                      name="catatan"
                      rows="3"
                      placeholder="Tambahkan kebutuhan khusus jika ada"
                    ></textarea>
                  </div>
                </div>

                <div class="profile-edit-actions">
                  <button type="submit" class="upload-btn" id="order-submit-btn">Pesan Layanan</button>
                  <button type="button" class="btn-secondary" id="cancel-edit-btn" style="display:none;" onclick="cancelEdit()">Batal Edit</button>
                </div>
              </form>
            </div>

            <div class="dashboard-card primary-outline-card">
              <div class="card-header">
                <h3>Daftar Order Saya</h3>
                <p class="card-description">
                  Lihat dan kelola order layanan yang sudah dipesan.
                </p>
              </div>

              <?php if (count($orders) > 0): ?>
                <div class="table-wrap">
                  <table>
                    <thead>
                      <tr>
                        <th>ID</th>
                        <th>Layanan</th>
                        <th>Jadwal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach ($orders as $order): ?>
                        <tr>
                          <td><?php echo (int) $order['id']; ?></td>
                          <td><?php echo htmlspecialchars($order['layanan']); ?></td>
                          <td><?php echo htmlspecialchars($order['tanggal']); ?> <?php echo htmlspecialchars($order['waktu']); ?></td>
                          <td><span class="status-badge status-process">Diproses</span></td>
                          <td>
                            <div class="action-row">
                              <button class="btn-secondary" onclick="editOrder(<?php echo (int) $order['id']; ?>)">Edit</button>
                              <a class="btn-danger" href="order.php?delete=<?php echo (int) $order['id']; ?>&from=dashboard" onclick="return confirm('Yakin ingin menghapus order ini?');">Hapus</a>
                            </div>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
              <?php else: ?>
                <div class="empty-state">Belum ada order. Pesan layanan menggunakan form di atas.</div>
              <?php endif; ?>
            </div>

            <div class="dashboard-card primary-outline-card">
                <div class="card-header">
                <h3>Edit Informasi Akun</h3>
                <p class="card-description">
                  Ubah data profil customer yang akan digunakan untuk pemesanan layanan.
                </p>
              </div>

              <form action="dashboard-customer.php" method="POST" class="worker-profile-form">
                <input type="hidden" name="mode" value="update_profile">

                <div class="profile-edit-grid">
                  <div class="profile-edit-group">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?= htmlspecialchars($customer['nama_lengkap']) ?>" required>
                  </div>

                  <div class="profile-edit-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($customer['email']) ?>" required>
                  </div>

                  <div class="profile-edit-group">
                    <label for="no_telepon">No Telepon</label>
                    <input type="text" id="no_telepon" name="no_telepon" value="<?= htmlspecialchars($customer['no_telepon'] ?: '') ?>" required>
                  </div>

                  <div class="profile-edit-group">
                    <label for="umur">Umur</label>
                    <input type="number" id="umur" name="umur" min="1" value="<?= htmlspecialchars($customer['umur'] ?: '') ?>">
                  </div>

                  <div class="profile-edit-group">
                    <label for="jenis_kelamin">Jenis Kelamin</label>
                    <select id="jenis_kelamin" name="jenis_kelamin" required>
                      <option value="">Pilih jenis kelamin</option>
                      <option value="Laki-laki" <?= $customer['jenis_kelamin'] === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                      <option value="Perempuan" <?= $customer['jenis_kelamin'] === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                      <option value="Lainnya" <?= $customer['jenis_kelamin'] === 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
                    </select>
                  </div>

                  <div class="profile-edit-group full-width">
                    <label for="alamat">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="3" required><?= htmlspecialchars($customer['alamat'] ?: '') ?></textarea>
                  </div>

                  <div class="profile-edit-group">
                    <label for="tanggal_lahir">Tanggal Lahir</label>
                    <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="<?= htmlspecialchars($customer['tanggal_lahir'] ?: '') ?>">
                  </div>
                </div>

                <div class="profile-edit-actions">
                  <button type="submit" class="upload-btn">Simpan Profil</button>
                </div>
              </form>
            </div>
          </div>
        </section>
      </main>
    </div>

    <script src="dashboard.js"></script>
    <script>
      const orderData = {
        <?php foreach ($orders as $order): ?>
          <?= (int) $order['id'] ?>: {
            id: <?= (int) $order['id'] ?>,
            nama: <?= json_encode($order['nama']) ?>,
            telepon: <?= json_encode($order['telepon']) ?>,
            email: <?= json_encode($order['email']) ?>,
            layanan: <?= json_encode($order['layanan']) ?>,
            alamat: <?= json_encode($order['alamat']) ?>,
            tanggal: <?= json_encode($order['tanggal']) ?>,
            waktu: <?= json_encode($order['waktu']) ?>,
            catatan: <?= json_encode($order['catatan']) ?>
          },
        <?php endforeach; ?>
      };

      function editOrder(orderId) {
        const order = orderData[orderId];
        if (!order) {
          return;
        }

        document.getElementById('order-mode').value = 'update';
        document.getElementById('order-id').value = order.id;
        document.getElementById('nama').value = order.nama;
        document.getElementById('telepon').value = order.telepon;
        document.getElementById('email').value = order.email;
        document.getElementById('layanan').value = order.layanan;
        document.getElementById('alamat').value = order.alamat;
        document.getElementById('tanggal').value = order.tanggal;
        document.getElementById('waktu').value = order.waktu;
        document.getElementById('catatan').value = order.catatan || '';

        document.getElementById('order-submit-btn').textContent = 'Update Order';
        document.getElementById('cancel-edit-btn').style.display = 'inline-flex';
        document.getElementById('layanan-form').scrollIntoView({ behavior: 'smooth', block: 'start' });
      }

      function cancelEdit() {
        document.getElementById('order-mode').value = 'create';
        document.getElementById('order-id').value = '';
        document.getElementById('order-submit-btn').textContent = 'Pesan Layanan';
        document.getElementById('cancel-edit-btn').style.display = 'none';

        document.getElementById('nama').value = <?= json_encode($customer['nama_lengkap']) ?>;
        document.getElementById('telepon').value = <?= json_encode($customer['no_telepon'] ?: '') ?>;
        document.getElementById('email').value = <?= json_encode($customer['email']) ?>;
        document.getElementById('layanan').value = '';
        document.getElementById('alamat').value = <?= json_encode($customer['alamat'] ?: '') ?>;
        document.getElementById('tanggal').value = '';
        document.getElementById('waktu').value = '';
        document.getElementById('catatan').value = '';
      }
    </script>
  </body>
</html>
