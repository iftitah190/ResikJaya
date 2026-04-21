<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ResikJaya | Jasa Layanan Kebersihan</title>
    <meta
      name="description"
      content="ResikJaya adalah jasa layanan kebersihan profesional untuk rumah, kantor, dan tempat usaha Anda."
    />
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <header>
      <div class="container navbar">
        <div class="navbar-left">
          <div class="logo">Resik<span>Jaya</span></div>

          <button
            class="menu-toggle"
            id="menuToggle"
            aria-label="Buka menu"
            aria-expanded="false"
            aria-controls="navMenu"
          >
            <span></span>
            <span></span>
            <span></span>
          </button>

          <nav class="nav-menu" id="navMenu">
            <ul>
              <li><a href="#beranda">Beranda</a></li>
              <li><a href="#tentang">Tentang Kami</a></li>
              <li><a href="#layanan">Layanan</a></li>
              <li><a href="#faq">FAQ</a></li>
              <li><a href="#kontak">Kontak</a></li>
              <li class="auth-mobile-only"><a href="masuk.php">Masuk</a></li>
              <li class="auth-mobile-only"><a href="daftar.php">Daftar</a></li>
            </ul>
          </nav>
        </div>

        <div class="auth-nav">
          <a href="masuk.php" class="auth-link">Masuk</a>
          <a href="daftar.php" class="auth-link auth-link-primary">Daftar</a>
        </div>
      </div>
    </header>

    <main>
      <section class="hero" id="beranda">
        <div class="container hero-content">
          <h1>
            ResikJaya, solusi kebersihan terpercaya untuk rumah dan tempat usaha
            Anda.
          </h1>
          <p>
            Kami hadir untuk membantu Anda mendapatkan lingkungan yang bersih,
            sehat, nyaman, dan rapi tanpa repot. Dengan layanan yang
            profesional, cepat, dan terpercaya, ResikJaya siap menjadi partner
            kebersihan terbaik untuk kebutuhan sehari-hari Anda.
          </p>
          <div class="hero-buttons">
            <a href="masuk.php" class="btn-primary">Pesan Sekarang</a>
            <a href="#tentang" class="btn-secondary">Pelajari Lebih Lanjut</a>
          </div>
        </div>
      </section>

      <section id="tentang">
        <div class="container">
          <h2 class="section-title">Mengapa Memilih ResikJaya?</h2>
          <p class="section-subtitle">
            ResikJaya adalah layanan kebersihan yang mengutamakan kualitas
            kerja, ketepatan waktu, dan kepuasan pelanggan dalam setiap layanan
            yang kami berikan.
          </p>

          <div class="about-grid">
            <div class="card">
              <h3>Tenaga Profesional</h3>
              <p>
                Tim kami bekerja dengan teliti, disiplin, dan ramah untuk
                memastikan area Anda benar-benar bersih dan nyaman digunakan.
              </p>
            </div>
            <div class="card">
              <h3>Pelayanan Cepat</h3>
              <p>
                Kami siap merespons kebutuhan Anda dengan cepat agar proses
                kebersihan bisa segera dijadwalkan tanpa ribet.
              </p>
            </div>
            <div class="card">
              <h3>Jadwal Fleksibel</h3>
              <p>
                Layanan dapat disesuaikan dengan waktu luang Anda, baik untuk
                rumah, kantor, apartemen, maupun tempat usaha.
              </p>
            </div>
            <div class="card">
              <h3>Pemesanan Mudah</h3>
              <p>
                Proses pemesanan dibuat sederhana agar pelanggan bisa langsung
                mengajukan layanan hanya dalam beberapa langkah.
              </p>
            </div>
          </div>

          <div class="highlight-box">
            <strong>Komitmen kami:</strong> bukan hanya membuat tempat Anda
            bersih, tetapi juga menciptakan kenyamanan dan rasa tenang melalui
            pelayanan yang rapi, jelas, dan dapat dipercaya.
          </div>
        </div>
      </section>

      <section id="layanan">
        <div class="container">
          <h2 class="section-title">Layanan ResikJaya</h2>
          <p class="section-subtitle">
            Kami menyediakan layanan kebersihan untuk kebutuhan skala kecil
            maupun skala besar. Pilih kategori layanan sesuai kebutuhan Anda
            untuk melihat rincian paket yang tersedia.
          </p>

          <div class="service-category-grid">
            <div class="service-card">
              <div class="service-icon">🏠</div>
              <h3>Skala Kecil</h3>
              <p>
                Cocok untuk kebutuhan kebersihan hunian dan tempat tinggal
                seperti
                <strong>rumah, kos, dan apartemen</strong>.
              </p>
              <ul>
                <li>Rumah</li>
                <li>Kos</li>
                <li>Apartemen</li>
              </ul>
              <a href="skala-kecil.php" class="btn-primary"
                >Lihat Layanan Skala Kecil</a
              >
            </div>

            <div class="service-card">
              <div class="service-icon">🏢</div>
              <h3>Skala Besar</h3>
              <p>
                Cocok untuk kebutuhan area luas dan operasional besar seperti
                <strong>kantor, sekolah, rumah sakit, dan tempat umum</strong>.
              </p>
              <ul>
                <li>Kantor</li>
                <li>Sekolah</li>
                <li>Rumah Sakit</li>
                <li>Tempat Umum</li>
              </ul>
              <a href="skala-besar.php" class="btn-primary"
                >Lihat Layanan Skala Besar</a
              >
            </div>
          </div>
        </div>
      </section>

      <section id="faq">
        <div class="container">
          <h2 class="section-title">Pertanyaan yang Sering Diajukan</h2>
          <p class="section-subtitle">
            Berikut beberapa pertanyaan umum yang sering ditanyakan pelanggan
            sebelum menggunakan layanan ResikJaya.
          </p>

          <div class="faq-item">
            <h3>1. Layanan kebersihan apa saja yang tersedia di ResikJaya?</h3>
            <p>
              Kami menyediakan layanan kebersihan untuk rumah, kantor,
              apartemen, ruko, dan tempat usaha. Layanan dapat disesuaikan untuk
              pembersihan rutin, pembersihan mendalam, maupun kebutuhan khusus.
            </p>
          </div>

          <div class="faq-item">
            <h3>
              2. Apakah saya perlu menyiapkan alat dan bahan kebersihan sendiri?
            </h3>
            <p>
              Tidak selalu. ResikJaya dapat menyiapkan alat dan bahan
              kebersihan. Namun, jika Anda memiliki produk khusus yang ingin
              digunakan, tim kami dapat menyesuaikannya.
            </p>
          </div>

          <div class="faq-item">
            <h3>3. Bagaimana cara menggunakan layanan ResikJaya?</h3>
            <p>
              Anda dapat menghubungi tim ResikJaya melalui WhatsApp atau email
              yang tersedia pada bagian <strong>Kontak</strong>. Tim kami akan
              membantu konsultasi kebutuhan dan memberikan informasi lanjutan.
            </p>
          </div>

          <div class="faq-item">
            <h3>4. Apakah jadwal layanan bisa diubah atau dibatalkan?</h3>
            <p>
              Bisa. Jika ada perubahan jadwal, silakan hubungi tim kami sesegera
              mungkin agar kami dapat membantu penjadwalan ulang sesuai
              ketersediaan tim.
            </p>
          </div>
        </div>
      </section>

      <section id="kontak">
        <div class="container">
          <h2 class="section-title">Hubungi Kami</h2>
          <p class="section-subtitle">
            Butuh layanan kebersihan yang cepat dan terpercaya? Jangan ragu
            untuk menghubungi ResikJaya. Tim kami siap membantu Anda bertanya,
            berkonsultasi, atau langsung melakukan pemesanan.
          </p>

          <div class="contact-grid">
            <div class="contact-box">
              <h3>WhatsApp</h3>
              <p>
                Ingin respon yang cepat? Hubungi kami melalui WhatsApp untuk
                konsultasi, menanyakan layanan, atau langsung melakukan
                pemesanan.
              </p>
              <p>
                <a href="https://wa.me/6281234567890" target="_blank"
                  >+62 812-3456-7890</a
                >
              </p>
            </div>

            <div class="contact-box">
              <h3>Email</h3>
              <p>
                Untuk pertanyaan kerja sama, kebutuhan bisnis, atau informasi
                lebih detail, Anda bisa menghubungi kami melalui email resmi
                ResikJaya.
              </p>
              <p><a href="mailto:info@resikjaya.com">info@resikjaya.com</a></p>
            </div>
          </div>
        </div>
      </section>

      <section id="pekerja">
        <div class="container">
          <h2 class="section-title">Gabung sebagai Pekerja ResikJaya</h2>
          </a>
          <p class="section-subtitle">
            Apakah Anda seseorang yang rajin, teliti, dan memiliki semangat
            kerja yang baik? ResikJaya membuka kesempatan bagi Anda untuk
            bergabung sebagai tim kebersihan profesional kami.
          </p>
          </div>

          <div class="partner-grid">
            <div class="card">
              <h3>Mengapa Bergabung?</h3>
              <p>
                Kami percaya bahwa tim yang hebat adalah kunci layanan yang
                berkualitas. Karena itu, kami mencari pekerja yang siap tumbuh
                bersama dan memberikan pelayanan terbaik kepada pelanggan.
              </p>
            </div>

            <div class="card">
              <h3>Manfaat Bergabung</h3>
              <ul>
                <li>Kesempatan mendapatkan pekerjaan secara rutin</li>
                <li>Lingkungan kerja yang positif dan profesional</li>
                <li>Sistem kerja yang jelas dan terarah</li>
                <li>Peluang berkembang bersama bisnis yang terus bertumbuh</li>
                <li>Dukungan tim dan komunikasi yang baik</li>
              </ul>
            </div>

            <div class="card">
              <h3>Kelebihan Menjadi Pekerja</h3>
              <ul>
                <li>Jadwal kerja lebih teratur</li>
                <li>Standar kerja jelas</li>
                <li>Kesempatan menambah pengalaman</li>
                <li>Menjadi bagian dari tim yang dipercaya pelanggan</li>
              </ul>
            </div>
          </div>

          <div class="pekerja-cta-wrapper">
            <a href="gabung-sebagai-pekerja.php" class="btn-primary pekerja-cta-button"
              >Gabung sebagai Pekerja</a
            >
          </div>

          <div class="highlight-box">
            <strong>Mari bergabung dengan ResikJaya</strong> dan jadilah bagian
            dari layanan kebersihan profesional yang memberikan manfaat bagi
            banyak orang.
          </div>
        </div>
      </section>
    </main>

    <footer>
      <div class="container">
        <p>&copy; 2026 ResikJaya. Semua hak dilindungi.</p>
        <p>
          Jasa Layanan Kebersihan Profesional untuk Rumah, Kantor, dan Tempat
          Usaha.
        </p>
      </div>
    </footer>

    <script src="script.js"></script>
  </body>
</html>
