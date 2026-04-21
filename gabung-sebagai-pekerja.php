<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ResikJaya | Gabung Sebagai Pekerja</title>
    <meta
      name="description"
      content="Formulir pendaftaran calon pekerja ResikJaya."
    />
    <link rel="stylesheet" href="style.css" />
  </head>
  <body class="worker-join-page">
    <header>
      <div class="container navbar auth-navbar">
        <div class="logo">Resik<span>Jaya</span></div>

        <nav class="auth-top-link">
          <a href="index.php#pekerja">Beranda</a>
        </nav>
      </div>
    </header>

    <main>
        <?php if (isset($_GET['status']) && $_GET['status'] === 'sukses'): ?>
  <div class="container" style="margin-top: 24px;">
    <div class="admin-alert">
      <strong>Terimakasih telah mendaftarkan diri sebagai calon pekerja.</strong><br>
      Admin akan segera memverifikasi data anda dengan secepat mungkin.
    </div>
  </div>
<?php endif; ?>
      <section class="worker-join-section">
        <div class="container worker-join-shell">
          <div class="worker-form-card">
            <div class="worker-form-top">
              <div class="worker-form-top-left">
                <div class="worker-form-icon">🧹</div>

                <div>
                  <h1 class="worker-form-title">Gabung Sebagai Pekerja</h1>
                  <p class="worker-form-subtitle">
                    Isi formulir pendaftaran calon pekerja ResikJaya.
                  </p>
                </div>
              </div>

              <a
                href="index.php#pekerja"
                class="worker-form-close"
                aria-label="Tutup"
                title="Kembali"
              >
                ×
              </a>
            </div>

            <form action="proses-gabung-pekerja.php" method="post">
  <div class="worker-form-grid">
    <div class="worker-form-group">
      <label for="nama-pekerja">Nama lengkap sesuai KTP</label>
      <input
        type="text"
        id="nama-pekerja"
        name="nama_pekerja"
        placeholder="Masukkan nama lengkap sesuai KTP"
        required
      />
    </div>

    <div class="worker-form-group">
      <label for="nik-pekerja">NIK (Nomor Induk Kependudukan)</label>
      <input
        type="text"
        id="nik-pekerja"
        name="nik_pekerja"
        placeholder="Masukkan NIK"
        required
      />
    </div>

    <div class="worker-form-group full-width">
      <label for="alamat-pekerja">Alamat sesuai KTP</label>
      <textarea
        id="alamat-pekerja"
        name="alamat_pekerja"
        placeholder="Masukkan alamat lengkap sesuai KTP"
        required
      ></textarea>
    </div>

    <div class="worker-form-group">
      <label for="email-pekerja">Email</label>
      <input
        type="email"
        id="email-pekerja"
        name="email_pekerja"
        placeholder="Masukkan email"
        required
      />
    </div>

    <div class="worker-form-group">
      <label for="telepon-pekerja">Nomor Telefon</label>
      <input
        type="tel"
        id="telepon-pekerja"
        name="telepon_pekerja"
        placeholder="Masukkan nomor telefon"
        required
      />
    </div>

    <div class="worker-form-group">
      <label for="umur-pekerja">Umur</label>
      <input
        type="number"
        id="umur-pekerja"
        name="umur_pekerja"
        placeholder="Masukkan umur"
        min="1"
        required
      />
    </div>

    <div class="worker-form-group">
      <label for="jenis-kelamin-pekerja">Jenis Kelamin</label>
      <select id="jenis-kelamin-pekerja" name="jenis_kelamin_pekerja" required>
        <option value="">Pilih jenis kelamin</option>
        <option value="Laki-laki">Laki-laki</option>
        <option value="Perempuan">Perempuan</option>
      </select>
    </div>

    <div class="worker-form-group full-width">
      <label for="tanggal-lahir-pekerja">Tanggal Lahir</label>
      <input
        type="date"
        id="tanggal-lahir-pekerja"
        name="tanggal_lahir_pekerja"
        required
      />
    </div>

    <div class="worker-form-group">
      <label for="password-pekerja">Password</label>
      <input
        type="password"
        id="password-pekerja"
        name="password_pekerja"
        placeholder="Masukkan password"
        required
        minlength="8"
      />
    </div>

    <div class="worker-form-group">
      <label for="konfirmasi-password-pekerja">Konfirmasi Password</label>
      <input
        type="password"
        id="konfirmasi-password-pekerja"
        name="konfirmasi_password_pekerja"
        placeholder="Ulangi password"
        required
        minlength="8"
      />
    </div>

    <div class="worker-form-group full-width">
      <label for="sumber-lowongan">
        Mengetahui lowongan ResikJaya dari?
      </label>
      <select id="sumber-lowongan" name="sumber_lowongan" required>
        <option value="">Pilih sumber informasi</option>
        <option value="website">Website</option>
        <option value="instagram">Instagram</option>
        <option value="tiktok">TikTok</option>
        <option value="facebook">Facebook</option>
        <option value="whatsapp">WhatsApp</option>
        <option value="teman-keluarga">Teman / Keluarga</option>
        <option value="lainnya">Lainnya</option>
      </select>
    </div>
  </div>

  <div class="worker-form-actions">
    <a href="index.php#pekerja" class="worker-btn-secondary">Batal</a>
    <button type="submit" class="worker-btn-primary">
      Kirim Pendaftaran
    </button>
  </div>
</form>
            </form>
          </div>
        </div>
      </section>
    </main>

    <footer class="auth-footer">
      <div class="container">
        <p><strong>© 2026 ResikJaya. Semua hak dilindungi.</strong></p>
        <p>
          Jasa Layanan Kebersihan Profesional untuk Rumah, Kantor, dan Tempat
          Usaha.
        </p>
      </div>
    </footer>
  </body>
</html>
