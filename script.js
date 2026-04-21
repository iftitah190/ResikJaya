document.addEventListener("DOMContentLoaded", function () {
  injectExtraStyles();
  setupMobileMenu();
  setupRevealAnimation();
  setupNavbarActiveLink();
  setupHeroTypingEffect();
  setupFAQAccordion();
  setupBookingForm();
  setupServiceDetailCTA();
  setupPrefillBookingFromURL();
  setupServiceCardHoverEffect();
  setupButtonEffects();
  setupHeaderScrollEffect();
  setupCurrentDateLimit();
});

function injectExtraStyles() {
  const style = document.createElement("style");
  style.textContent = `
    .reveal-item {
      opacity: 0;
      transform: translateY(35px);
      transition: opacity 0.8s ease, transform 0.8s ease;
    }

    .reveal-item.show {
      opacity: 1;
      transform: translateY(0);
    }

    .nav-active {
      background: rgba(255,255,255,0.18) !important;
      color: #ffffff !important;
      box-shadow: 0 8px 16px rgba(0,0,0,0.08);
    }

    header.header-scrolled {
      background: rgba(11, 102, 80, 0.97) !important;
      box-shadow: 0 12px 28px rgba(0,0,0,0.14);
      transition: all 0.3s ease;
    }

    .typing-cursor {
      display: inline-block;
      margin-left: 4px;
      animation: blink 0.7s infinite;
    }

    @keyframes blink {
      0%, 50% { opacity: 1; }
      51%, 100% { opacity: 0; }
    }

    .faq-item {
      cursor: pointer;
      overflow: hidden;
    }

    .faq-item p {
      max-height: 500px;
      opacity: 1;
      transition: all 0.35s ease;
    }

    .faq-item.collapsed p {
      max-height: 0;
      opacity: 0;
      margin-top: 0;
      overflow: hidden;
    }

    .faq-item h3 {
      position: relative;
      padding-right: 34px;
    }

    .faq-item h3::after {
      content: '+';
      position: absolute;
      right: 0;
      top: 0;
      width: 28px;
      height: 28px;
      border-radius: 50%;
      background: rgba(16,185,129,0.12);
      color: #0f8b6d;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 800;
      transition: transform 0.3s ease;
    }

    .faq-item.open h3::after {
      content: '–';
      transform: rotate(180deg);
    }

    .toast-success {
      position: fixed;
      right: 24px;
      bottom: 24px;
      background: linear-gradient(135deg, #10b981, #14b8a6);
      color: white;
      padding: 16px 20px;
      border-radius: 14px;
      box-shadow: 0 16px 30px rgba(16,185,129,0.25);
      z-index: 9999;
      font-size: 14px;
      font-weight: 600;
      opacity: 0;
      transform: translateY(20px);
      transition: all 0.35s ease;
      max-width: 360px;
    }

    .toast-success.show {
      opacity: 1;
      transform: translateY(0);
    }

    .field-error {
      border-color: #ef4444 !important;
      box-shadow: 0 0 0 4px rgba(239,68,68,0.12) !important;
    }

    .floating-bubble {
      position: fixed;
      bottom: -60px;
      border-radius: 50%;
      background: rgba(255,255,255,0.18);
      pointer-events: none;
      animation: bubbleUp linear forwards;
      z-index: 1;
      backdrop-filter: blur(2px);
    }

    @keyframes bubbleUp {
      from {
        transform: translateY(0) scale(1);
        opacity: 0.8;
      }
      to {
        transform: translateY(-120vh) scale(1.3);
        opacity: 0;
      }
    }

    .button-ripple {
      position: absolute;
      border-radius: 50%;
      transform: scale(0);
      animation: ripple-animation 0.6s linear;
      background: rgba(255, 255, 255, 0.55);
      pointer-events: none;
    }

    @keyframes ripple-animation {
      to {
        transform: scale(4);
        opacity: 0;
      }
    }
  `;
  document.head.appendChild(style);
}

function setupRevealAnimation() {
  const elements = document.querySelectorAll(
    ".card, .faq-item, .contact-box, .highlight-box, form, .section-title, .section-subtitle, .steps li",
  );

  elements.forEach((el, index) => {
    el.classList.add("reveal-item");
    el.style.transitionDelay = `${index * 0.06}s`;
  });

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("show");
        }
      });
    },
    { threshold: 0.12 },
  );

  elements.forEach((el) => observer.observe(el));
}

function setupNavbarActiveLink() {
  const navLinks = document.querySelectorAll("nav ul li a");
  const currentPage = window.location.pathname.split("/").pop() || "index.php";

  function clearActive() {
    navLinks.forEach((link) => link.classList.remove("nav-active"));
  }

  // Jika berada di halaman detail layanan
  if (
    currentPage === "skala-kecil.php" ||
    currentPage === "skala-besar.php"
  ) {
    clearActive();
    navLinks.forEach((link) => {
      const href = link.getAttribute("href");
      if (href && href.includes("#layanan")) {
        link.classList.add("nav-active");
      }
    });
    return;
  }

  // Jika berada di halaman utama
  const sections = document.querySelectorAll("main section[id]");

  function activateLink() {
    let currentSection = "";

    sections.forEach((section) => {
      const sectionTop = section.offsetTop - 130;
      const sectionHeight = section.offsetHeight;

      if (
        window.scrollY >= sectionTop &&
        window.scrollY < sectionTop + sectionHeight
      ) {
        currentSection = section.getAttribute("id");
      }
    });

    clearActive();

    navLinks.forEach((link) => {
      const href = link.getAttribute("href");
      if (href === `#${currentSection}`) {
        link.classList.add("nav-active");
      }
    });
  }

  window.addEventListener("scroll", activateLink);
  activateLink();
}

function setupHeroTypingEffect() {
  const heroTitle = document.querySelector(".hero h1");
  if (!heroTitle) return;

  const originalText = heroTitle.textContent.trim();
  heroTitle.textContent = "";

  let index = 0;
  const cursor = document.createElement("span");
  cursor.className = "typing-cursor";
  cursor.textContent = "|";
  heroTitle.appendChild(cursor);

  const typingInterval = setInterval(() => {
    if (index < originalText.length) {
      heroTitle.insertBefore(
        document.createTextNode(originalText.charAt(index)),
        cursor,
      );
      index++;
    } else {
      clearInterval(typingInterval);
      setTimeout(() => cursor.remove(), 1500);
    }
  }, 32);
}

function setupFAQAccordion() {
  const faqItems = document.querySelectorAll(".faq-item");
  if (!faqItems.length) return;

  faqItems.forEach((item, index) => {
    if (index !== 0) {
      item.classList.add("collapsed");
    } else {
      item.classList.add("open");
    }

    item.addEventListener("click", () => {
      const isOpen = item.classList.contains("open");

      faqItems.forEach((faq) => {
        faq.classList.remove("open");
        faq.classList.add("collapsed");
      });

      if (!isOpen) {
        item.classList.remove("collapsed");
        item.classList.add("open");
      }
    });
  });
}

function setupBookingForm() {
  const form = document.querySelector("form");
  if (!form) return;

  form.addEventListener("submit", function (e) {
    e.preventDefault();

    const nama = document.getElementById("nama");
    const layanan = document.getElementById("layanan");
    const alamat = document.getElementById("alamat");
    const tanggal = document.getElementById("tanggal");
    const waktu = document.getElementById("waktu");
    const whatsapp = document.getElementById("whatsapp");
    const email = document.getElementById("email");
    const catatan = document.getElementById("catatan");

    const fields = [nama, layanan, alamat, tanggal, waktu, whatsapp, email];
    let valid = true;

    fields.forEach((field) => {
      field.classList.remove("field-error");
      if (!field.value.trim()) {
        field.classList.add("field-error");
        valid = false;
      }
    });

    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (email.value.trim() && !emailPattern.test(email.value.trim())) {
      email.classList.add("field-error");
      valid = false;
    }

    const phonePattern = /^[0-9+]{10,15}$/;
    const cleanedPhone = whatsapp.value.replace(/[^0-9+]/g, "");
    if (whatsapp.value.trim() && !phonePattern.test(cleanedPhone)) {
      whatsapp.classList.add("field-error");
      valid = false;
    }

    if (!valid) {
      showToast("Mohon lengkapi data pemesanan dengan benar terlebih dahulu.");
      return;
    }

    const message =
      `Halo ResikJaya, saya ingin memesan layanan kebersihan.%0A%0A` +
      `Nama: ${encodeURIComponent(nama.value)}%0A` +
      `Jenis Layanan: ${encodeURIComponent(layanan.options[layanan.selectedIndex].text)}%0A` +
      `Alamat: ${encodeURIComponent(alamat.value)}%0A` +
      `Tanggal: ${encodeURIComponent(tanggal.value)}%0A` +
      `Waktu: ${encodeURIComponent(waktu.value)}%0A` +
      `WhatsApp: ${encodeURIComponent(whatsapp.value)}%0A` +
      `Email: ${encodeURIComponent(email.value)}%0A` +
      `Catatan: ${encodeURIComponent(catatan.value || "-")}%0A%0A` +
      `Mohon informasi lebih lanjut. Terima kasih.`;

    showToast(
      "Permintaan Anda berhasil disiapkan. Anda akan diarahkan ke WhatsApp ResikJaya.",
    );

    setTimeout(() => {
      window.open(`https://wa.me/6281234567890?text=${message}`, "_blank");
      form.reset();
    }, 1000);
  });
}

function setupButtonEffects() {
  const buttons = document.querySelectorAll(
    ".btn-primary, .btn-secondary, button.btn-primary",
  );

  buttons.forEach((button) => {
    button.style.position = "relative";
    button.style.overflow = "hidden";

    button.addEventListener("click", function (e) {
      const circle = document.createElement("span");
      const diameter = Math.max(button.clientWidth, button.clientHeight);
      const radius = diameter / 2;

      circle.style.width = circle.style.height = `${diameter}px`;
      circle.style.left = `${e.clientX - button.getBoundingClientRect().left - radius}px`;
      circle.style.top = `${e.clientY - button.getBoundingClientRect().top - radius}px`;
      circle.classList.add("button-ripple");

      const existingRipple = button.querySelector(".button-ripple");
      if (existingRipple) {
        existingRipple.remove();
      }

      button.appendChild(circle);
    });
  });

  createFloatingBubbles();
}

function setupHeaderScrollEffect() {
  const header = document.querySelector("header");
  if (!header) return;

  function toggleHeaderClass() {
    if (window.scrollY > 20) {
      header.classList.add("header-scrolled");
    } else {
      header.classList.remove("header-scrolled");
    }
  }

  window.addEventListener("scroll", toggleHeaderClass);
  toggleHeaderClass();
}

function setupCurrentDateLimit() {
  const tanggalInput = document.getElementById("tanggal");
  if (!tanggalInput) return;

  const today = new Date();
  const year = today.getFullYear();
  const month = String(today.getMonth() + 1).padStart(2, "0");
  const day = String(today.getDate()).padStart(2, "0");
  tanggalInput.min = `${year}-${month}-${day}`;
}

function showToast(message) {
  const existingToast = document.querySelector(".toast-success");
  if (existingToast) {
    existingToast.remove();
  }

  const toast = document.createElement("div");
  toast.className = "toast-success";
  toast.textContent = message;
  document.body.appendChild(toast);

  setTimeout(() => {
    toast.classList.add("show");
  }, 100);

  setTimeout(() => {
    toast.classList.remove("show");
    setTimeout(() => toast.remove(), 350);
  }, 3200);
}

function createFloatingBubbles() {
  setInterval(() => {
    const bubble = document.createElement("span");
    bubble.className = "floating-bubble";

    const size = Math.random() * 28 + 12;
    bubble.style.width = `${size}px`;
    bubble.style.height = `${size}px`;
    bubble.style.left = `${Math.random() * 100}vw`;
    bubble.style.animationDuration = `${Math.random() * 5 + 6}s`;

    document.body.appendChild(bubble);

    setTimeout(() => {
      bubble.remove();
    }, 11000);
  }, 1400);
}

// ======================================
// MOBILE MENU / HAMBURGER MENU
// ======================================
function setupMobileMenu() {
  const menuToggle = document.getElementById("menuToggle");
  const navMenu = document.getElementById("navMenu");

  if (!menuToggle || !navMenu) return;

  const navLinks = navMenu.querySelectorAll("a");

  function openMenu() {
    navMenu.classList.add("active");
    menuToggle.classList.add("active");
    menuToggle.setAttribute("aria-expanded", "true");
    document.body.classList.add("menu-open");
  }

  function closeMenu() {
    navMenu.classList.remove("active");
    menuToggle.classList.remove("active");
    menuToggle.setAttribute("aria-expanded", "false");
    document.body.classList.remove("menu-open");
  }

  menuToggle.addEventListener("click", function (e) {
    e.stopPropagation();

    if (navMenu.classList.contains("active")) {
      closeMenu();
    } else {
      openMenu();
    }
  });

  navLinks.forEach((link) => {
    link.addEventListener("click", function () {
      closeMenu();
    });
  });

  document.addEventListener("click", function (e) {
    if (!navMenu.contains(e.target) && !menuToggle.contains(e.target)) {
      closeMenu();
    }
  });

  window.addEventListener("resize", function () {
    if (window.innerWidth > 992) {
      closeMenu();
    }
  });
}

// ======================================
// TOMBOL OTOMATIS DI HALAMAN DETAIL LAYANAN
// ======================================
function setupServiceDetailCTA() {
  const detailCards = document.querySelectorAll(".detail-card");
  if (!detailCards.length) return;

  detailCards.forEach((card) => {
    const titleElement = card.querySelector("h3");
    if (!titleElement) return;

    const serviceName = titleElement.textContent.trim();
    const encodedService = encodeURIComponent(
      serviceName.toLowerCase().replace(/\s+/g, "-"),
    );

    // Cegah duplikasi tombol
    if (card.querySelector(".dynamic-service-button")) return;

    const button = document.createElement("a");
    button.href = "index.php#kontak";
    button.className = "btn-primary dynamic-service-button";
    button.textContent = "Hubungi untuk layanan ini";
    button.style.marginTop = "18px";
    button.style.width = "100%";

    card.appendChild(button);
  });
}

// ======================================
// AUTO-FILL FORM BERDASARKAN LAYANAN TERPILIH
// ======================================
function setupPrefillBookingFromURL() {
  const form = document.querySelector("form");
  if (!form) return;

  const layananSelect = document.getElementById("layanan");
  const catatanInput = document.getElementById("catatan");

  if (!layananSelect || !catatanInput) return;

  const hash = window.location.hash || "";
  const urlParams = new URLSearchParams(
    hash.split("?")[1] || window.location.search.substring(1),
  );
  const serviceFromURL = urlParams.get("service");
  const serviceFromSession = sessionStorage.getItem("selectedServiceName");

  const selectedServiceRaw = serviceFromURL || serviceFromSession;
  if (!selectedServiceRaw) return;

  const serviceMap = {
    "art-harian": {
      label: "ART Harian",
      selectValue: "rumah",
      note: "Saya tertarik dengan layanan ART Harian.",
    },
    "art-bulanan": {
      label: "ART Bulanan",
      selectValue: "rumah",
      note: "Saya tertarik dengan layanan ART Bulanan.",
    },
    "deep-cleaning": {
      label: "Deep Cleaning",
      selectValue: "deep-cleaning",
      note: "Saya tertarik dengan layanan Deep Cleaning.",
    },
    "paket-hemat": {
      label: "Paket Hemat",
      selectValue: "kantor",
      note: "Saya tertarik dengan layanan Paket Hemat untuk skala besar.",
    },
    "paket-reguler": {
      label: "Paket Reguler",
      selectValue: "kantor",
      note: "Saya tertarik dengan layanan Paket Reguler untuk skala besar.",
    },
    "paket-super": {
      label: "Paket Super",
      selectValue: "kantor",
      note: "Saya tertarik dengan layanan Paket Super untuk skala besar.",
    },
  };

  let selectedService = selectedServiceRaw.toLowerCase().trim();

  if (selectedService.includes(" ")) {
    selectedService = selectedService.replace(/\s+/g, "-");
  }

  const config = serviceMap[selectedService];
  if (!config) return;

  layananSelect.value = config.selectValue;
  catatanInput.value = config.note;

  const pesanSection = document.getElementById("pesan");
  if (pesanSection) {
    setTimeout(() => {
      pesanSection.scrollIntoView({ behavior: "smooth", block: "start" });
    }, 250);
  }

  sessionStorage.removeItem("selectedServiceName");
}

// ======================================
// EFEK HOVER HALUS PADA KARTU LAYANAN
// ======================================
function setupServiceCardHoverEffect() {
  const cards = document.querySelectorAll(".service-card, .detail-card");
  if (!cards.length) return;

  cards.forEach((card) => {
    card.addEventListener("mousemove", function (e) {
      const rect = card.getBoundingClientRect();
      const x = e.clientX - rect.left;
      const y = e.clientY - rect.top;

      const rotateX = (y / rect.height - 0.5) * -6;
      const rotateY = (x / rect.width - 0.5) * 6;

      card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-6px)`;
    });

    card.addEventListener("mouseleave", function () {
      card.style.transform = "translateY(0)";
    });
  });
}
