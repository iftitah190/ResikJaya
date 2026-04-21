<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ResikJaya | Daftar</title>
    <meta name="description" content="Daftar akun baru di ResikJaya." />
    <link rel="stylesheet" href="style.css" />
  </head>
  <body class="auth-page">
    <header>
      <div class="container navbar auth-navbar">
        <div class="logo">Resik<span>Jaya</span></div>

        <nav class="auth-top-link">
          <a href="index.php#beranda">Beranda</a>
        </nav>
      </div>
    </header>

    <main>
      <section class="auth-section">
        <div class="container auth-container">
          <h1 class="auth-title">Daftar Akun</h1>
          <p class="auth-subtitle">Isi data berikut untuk membuat akun</p>

          <div class="auth-card">
            <form action="proses-daftar.php" method="post">
              <div class="auth-form-group">
                <label for="register-name">Nama Lengkap</label>
                <input
                  type="text"
                  id="register-name"
                  name="nama_lengkap"
                  placeholder="Masukkan nama lengkap"
                  required
                />
              </div>

              <div class="auth-form-group">
                <label for="register-email">Email</label>
                <input
                  type="email"
                  id="register-email"
                  name="email"
                  placeholder="Masukkan email"
                  required
                />
              </div>

              <div class="auth-form-group">
                <label for="register-password">Password</label>
                <input
                  type="password"
                  id="register-password"
                  name="password"
                  placeholder="Masukkan password"
                  required
                />
              </div>

              <div class="auth-form-group">
                <label for="register-age">Umur</label>
                <input
                  type="number"
                  id="register-age"
                  name="umur"
                  placeholder="Masukkan umur"
                  min="1"
                  required
                />
              </div>

              <div class="auth-form-group">
                <label for="register-phone">No Telepon</label>
                <input
                  type="tel"
                  id="register-phone"
                  name="no_telepon"
                  placeholder="Masukkan nomor telepon"
                  required
                />
              </div>

              <div class="auth-form-group">
                <label for="register-address">Alamat</label>
                <input
                  type="text"
                  id="register-address"
                  name="alamat"
                  placeholder="Masukkan alamat"
                  required
                />
              </div>

              <div class="auth-form-group">
                <label for="register-gender">Jenis Kelamin</label>
                <select id="register-gender" name="jenis_kelamin" required>
                  <option value="">Pilih jenis kelamin</option>
                  <option value="laki-laki">Laki-laki</option>
                  <option value="perempuan">Perempuan</option>
                </select>
              </div>

              <div class="auth-form-group">
                <label for="register-birthdate">Tanggal Lahir</label>
                <input
                  type="date"
                  id="register-birthdate"
                  name="tanggal_lahir"
                  required
                />
              </div>

              <button type="submit" class="auth-submit">Daftar Sekarang</button>

              <p class="auth-switch">
                Sudah punya akun? <a href="masuk.php">Masuk</a>
              </p>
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
