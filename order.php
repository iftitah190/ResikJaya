<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    $redirectTarget = 'order.php';
    header('Location: masuk.php?redirect=' . urlencode($redirectTarget));
    exit;
}

require 'koneksi.php';

// Test koneksi
try {
    $pdo->query('SELECT 1');
} catch (Exception $e) {
    die('Koneksi database gagal: ' . $e->getMessage());
}


function esc($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect_with_message($message) {
    $from = $_POST['from'] ?? '';
    if ($from === 'dashboard') {
        header("Location: dashboard-customer.php?success=" . urlencode($message));
        exit;
    }
    header("Location: order.php?success=" . urlencode($message));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mode = $_POST['mode'] ?? 'create';

    $nama = trim($_POST['nama'] ?? '');
    $telepon = trim($_POST['telepon'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $layanan = trim($_POST['layanan'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $tanggal = trim($_POST['tanggal'] ?? '');
    $waktu = trim($_POST['waktu'] ?? '');
    $catatan = trim($_POST['catatan'] ?? '');

    if ($mode === 'update') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id <= 0) {
            $error = 'ID order tidak valid.';
        } else {
            $query = "UPDATE orders SET
                nama = :nama,
                telepon = :telepon,
                email = :email,
                layanan = :layanan,
                alamat = :alamat,
                tanggal = :tanggal,
                waktu = :waktu,
                catatan = :catatan
                WHERE id = :id AND user_id = :user_id";

            $stmt = $pdo->prepare($query);
            $stmt->execute([
                ':nama' => $nama,
                ':telepon' => $telepon,
                ':email' => $email,
                ':layanan' => $layanan,
                ':alamat' => $alamat,
                ':tanggal' => $tanggal,
                ':waktu' => $waktu,
                ':catatan' => $catatan,
                ':id' => $id,
                ':user_id' => $_SESSION['user_id']
            ]);

            if ($stmt->rowCount() > 0) {
                redirect_with_message('update');
            } else {
                $error = "Gagal update data order: Data tidak ditemukan atau tidak ada perubahan.";
            }
        }
    } else {
        $query = "INSERT INTO orders (nama, telepon, email, layanan, alamat, tanggal, waktu, catatan, user_id)
                  VALUES (:nama, :telepon, :email, :layanan, :alamat, :tanggal, :waktu, :catatan, :user_id)";

        $stmt = $pdo->prepare($query);
        $stmt->execute([
            ':nama' => $nama,
            ':telepon' => $telepon,
            ':email' => $email,
            ':layanan' => $layanan,
            ':alamat' => $alamat,
            ':tanggal' => $tanggal,
            ':waktu' => $waktu,
            ':catatan' => $catatan,
            ':user_id' => $_SESSION['user_id']
        ]);

        if ($stmt->rowCount() > 0) {
            redirect_with_message('tambah');
        } else {
            $error = "Gagal menyimpan data order: Tidak ada baris yang ditambahkan.";
        }
    }
}

if (isset($_GET['delete'])) {
    $deleteId = (int) $_GET['delete'];
    $deleteQuery = "DELETE FROM orders WHERE id = :id";
    $stmt = $pdo->prepare($deleteQuery);
    $stmt->execute([':id' => $deleteId]);

    if ($stmt->rowCount() > 0) {
        $from = $_GET['from'] ?? '';
        if ($from === 'dashboard') {
            header("Location: dashboard-customer.php?success=hapus");
            exit;
        }
        redirect_with_message('hapus');
    } else {
        $error = "Gagal menghapus data order: Tidak ada baris yang dihapus.";
    }
}

$orderResult = $pdo->query("SELECT * FROM orders ORDER BY id DESC");

$selectedService = $_GET['service'] ?? '';
$editOrder = null;

if (isset($_GET['edit'])) {
    $editId = (int) $_GET['edit'];
    $editQuery = $pdo->prepare("SELECT * FROM orders WHERE id = :id");
    $editQuery->execute([':id' => $editId]);
    $editOrder = $editQuery->fetch(PDO::FETCH_ASSOC);
}

$successText = '';
if (isset($_GET['success'])) {
    if ($_GET['success'] === 'tambah') {
        $successText = 'Data order berhasil disimpan.';
    } elseif ($_GET['success'] === 'update') {
        $successText = 'Data order berhasil diperbarui.';
    } elseif ($_GET['success'] === 'hapus') {
        $successText = 'Data order berhasil dihapus.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ResikJaya | Order</title>
  <link rel="stylesheet" href="dashboard.css" />
  <link rel="stylesheet" href="order.css" />
</head>
<body>
  <header>
    <div class="container navbar">
      <div class="logo">Resik<span>Jaya</span></div>
      <nav>
        <ul>
          <li><a href="dashboard-customer.php">Dashboard</a></li>
          <li><a href="order.php" class="active">Order</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <section class="page-hero">
    <div class="container">
      <h1>Order Layanan ResikJaya</h1>
      <p>Silakan isi detail layanan yang Anda butuhkan. Dari halaman ini Anda bisa menambah, mengedit, dan menghapus order.</p>
    </div>
  </section>

  <main class="container">
    <?php if (!empty($successText)): ?>
      <div class="notice"><?php echo esc($successText); ?></div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
      <div class="notice" style="border-left-color:#ef4444;"><?php echo esc($error); ?></div>
    <?php endif; ?>

    <div class="grid-2">
      <div class="panel">
        <h2 style="margin-bottom: 14px; color: var(--secondary-dark);">
          <?php echo $editOrder ? 'Edit Order' : 'Form Order Baru'; ?>
        </h2>

        <form action="order.php" method="POST" class="form-stack">
          <input type="hidden" name="mode" value="<?php echo $editOrder ? 'update' : 'create'; ?>">
          <?php if ($editOrder): ?>
            <input type="hidden" name="id" value="<?php echo (int) $editOrder['id']; ?>">
          <?php endif; ?>

          <div>
            <label for="nama">Nama Lengkap</label>
            <input id="nama" type="text" name="nama" required value="<?php echo esc($editOrder['nama'] ?? ''); ?>">
          </div>

          <div>
            <label for="telepon">No Telepon</label>
            <input id="telepon" type="text" name="telepon" required value="<?php echo esc($editOrder['telepon'] ?? ''); ?>">
          </div>

          <div>
            <label for="email">Email</label>
            <input id="email" type="email" name="email" required value="<?php echo esc($editOrder['email'] ?? ''); ?>">
          </div>

          <div>
            <label for="layanan">Jenis Layanan</label>
            <select id="layanan" name="layanan" required>
              <?php $current = $editOrder['layanan'] ?? $selectedService; ?>
              <option value="">Pilih layanan</option>
              <?php
              $services = ["ART Harian", "ART Bulanan", "Deep Cleaning", "Paket Hemat", "Paket Reguler", "Paket Super"];
              foreach ($services as $service) {
                  $selected = ($current === $service) ? 'selected' : '';
                  echo '<option value="' . esc($service) . '" ' . $selected . '>' . esc($service) . '</option>';
              }
              ?>
            </select>
          </div>

          <div>
            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" required><?php echo esc($editOrder['alamat'] ?? ''); ?></textarea>
          </div>

          <div>
            <label for="tanggal">Tanggal</label>
            <input id="tanggal" type="date" name="tanggal" required value="<?php echo esc($editOrder['tanggal'] ?? ''); ?>">
          </div>

          <div>
            <label for="waktu">Waktu</label>
            <input id="waktu" type="time" name="waktu" required value="<?php echo esc($editOrder['waktu'] ?? ''); ?>">
          </div>

          <div>
            <label for="catatan">Catatan</label>
            <textarea id="catatan" name="catatan" placeholder="Tambahkan kebutuhan khusus jika ada"><?php echo esc($editOrder['catatan'] ?? ''); ?></textarea>
          </div>

          <div class="action-row" style="margin-top: 24px;">
            <button type="submit" class="btn-primary">
              <?php echo $editOrder ? 'Update Order' : 'Simpan Order'; ?>
            </button>
            <a href="order.php" class="btn-secondary">
              <?php echo $editOrder ? 'Batal Edit' : 'Reset Form'; ?>
            </a>
          </div>
        </form>
      </div>

      <div class="panel">
        <h2 style="margin-bottom: 14px; color: var(--secondary-dark);">Daftar Order</h2>

        <?php if ($orderResult && $orderResult->rowCount() > 0): ?>
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Pemesan</th>
                  <th>Layanan</th>
                  <th>Jadwal</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php while ($row = $orderResult->fetch(PDO::FETCH_ASSOC)): ?>
                  <tr>
                    <td><?php echo (int) $row['id']; ?></td>
                    <td>
                      <strong><?php echo esc($row['nama']); ?></strong><br>
                      <?php echo esc($row['telepon']); ?><br>
                      <?php echo esc($row['email']); ?><br>
                      <?php echo nl2br(esc($row['alamat'])); ?>
                    </td>
                    <td>
                      <?php echo esc($row['layanan']); ?><br>
                      <small><?php echo esc($row['catatan']); ?></small>
                    </td>
                    <td>
                      <?php echo esc($row['tanggal']); ?><br>
                      <?php echo esc($row['waktu']); ?>
                    </td>
                    <td>
                      <div class="action-row">
                        <a class="btn-secondary" href="order.php?edit=<?php echo (int) $row['id']; ?>">Edit</a>
                        <a class="btn-danger" href="order.php?delete=<?php echo (int) $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus order ini?');">Hapus</a>
                      </div>
                    </td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <div class="empty-state">Belum ada data order. Pilih layanan lalu isi form order untuk menyimpan data.</div>
        <?php endif; ?>
      </div>
    </div>
  </main>

  <footer>
    <div class="container">
      <p>&copy; 2026 ResikJaya. Semua hak dilindungi.</p>
      <p>Halaman order sudah menangani simpan, edit, dan hapus dalam satu file.</p>
    </div>
  </footer>
</body>
</html>