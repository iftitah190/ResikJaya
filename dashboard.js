document.addEventListener("DOMContentLoaded", function () {
  setupSidebar();
  setupProfileUpload();
  setupFavoriteChart();
  setupActivitiesSection();
  if (
    !activityList ||
    !activitySearch ||
    !activityPeriodFilter ||
    !btnBackToTop ||
    !btnAddActivity ||
    !activitySummaryValue ||
    !activitySummaryDesc
  ) {
    return;
  }
});

function setupSidebar() {
  const body = document.body;
  const sidebarOverlay = document.getElementById("sidebarOverlay");
  const desktopToggle = document.getElementById("sidebarToggleDesktop");
  const mobileMenuBtn = document.getElementById("mobileMenuBtn");

  const desktopBreakpoint = 991;
  const savedSidebarState = localStorage.getItem("resikjaya-sidebar");

  if (
    window.innerWidth > desktopBreakpoint &&
    savedSidebarState === "collapsed"
  ) {
    body.classList.add("sidebar-collapsed");
  }

  desktopToggle.addEventListener("click", function () {
    if (window.innerWidth > desktopBreakpoint) {
      body.classList.toggle("sidebar-collapsed");

      if (body.classList.contains("sidebar-collapsed")) {
        localStorage.setItem("resikjaya-sidebar", "collapsed");
      } else {
        localStorage.setItem("resikjaya-sidebar", "expanded");
      }
    }
  });

  mobileMenuBtn.addEventListener("click", function () {
    if (window.innerWidth <= desktopBreakpoint) {
      body.classList.add("sidebar-open");
    }
  });

  sidebarOverlay.addEventListener("click", function () {
    body.classList.remove("sidebar-open");
  });

  window.addEventListener("resize", function () {
    if (window.innerWidth > desktopBreakpoint) {
      body.classList.remove("sidebar-open");
    } else {
      body.classList.remove("sidebar-collapsed");
    }
  });

  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") {
      body.classList.remove("sidebar-open");
    }
  });
}

function setupProfileUpload() {
  const uploadButton = document.getElementById("btnUploadPhoto");
  const uploadInput = document.getElementById("uploadPhoto");
  const profileImage = document.getElementById("profileImage");

  if (!uploadButton || !uploadInput || !profileImage) return;

  uploadButton.addEventListener("click", function () {
    uploadInput.click();
  });

  uploadInput.addEventListener("change", function (e) {
    const file = e.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function (event) {
      profileImage.src = event.target.result;
    };
    reader.readAsDataURL(file);
  });
}

function setupFavoriteChart() {
  const chartCanvas = document.getElementById("favoriteChart");
  const favoriteDetailList = document.getElementById("favoriteDetailList");

  if (!chartCanvas) return;

  const favoriteData = [
    { label: "Deep Cleaning", value: 5 },
    { label: "ART Harian", value: 3 },
    { label: "ART Bulanan", value: 2 },
    { label: "Paket Super", value: 2 },
  ];

  const totalPekerjaan = favoriteData.reduce(
    (sum, item) => sum + item.value,
    0,
  );

  if (favoriteDetailList) {
    favoriteDetailList.innerHTML = favoriteData
      .map(
        (item) => `
          <div class="favorite-detail-item">
            <div class="favorite-detail-value">${item.value}</div>
            <div class="favorite-detail-label">${item.label}</div>
          </div>
        `,
      )
      .join("");
  }

  const valueLabelPlugin = {
    id: "valueLabelPlugin",
    afterDatasetsDraw(chart) {
      const { ctx } = chart;
      const meta = chart.getDatasetMeta(0);
      const dataset = chart.data.datasets[0];

      ctx.save();

      meta.data.forEach((arc, index) => {
        const value = dataset.data[index];
        const angle = (arc.startAngle + arc.endAngle) / 2;
        const radius = (arc.innerRadius + arc.outerRadius) / 2;
        const x = arc.x + Math.cos(angle) * radius;
        const y = arc.y + Math.sin(angle) * radius;

        ctx.fillStyle = "#ffffff";
        ctx.font = "bold 14px Arial";
        ctx.textAlign = "center";
        ctx.textBaseline = "middle";
        ctx.fillText(value, x, y);
      });

      ctx.fillStyle = "#0f172a";
      ctx.font = "bold 28px Arial";
      ctx.textAlign = "center";
      ctx.textBaseline = "middle";
      ctx.fillText(totalPekerjaan, chart.width / 2, chart.height / 2 - 8);

      ctx.fillStyle = "#64748b";
      ctx.font = "12px Arial";
      ctx.fillText("Total", chart.width / 2, chart.height / 2 + 16);

      ctx.restore();
    },
  };

  new Chart(chartCanvas, {
    type: "doughnut",
    data: {
      labels: favoriteData.map((item) => item.label),
      datasets: [
        {
          data: favoriteData.map((item) => item.value),
          backgroundColor: ["#16a34a", "#2563eb", "#38bdf8", "#facc15"],
          borderWidth: 0,
          hoverOffset: 8,
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      cutout: "62%",
      plugins: {
        legend: {
          display: false,
        },
        tooltip: {
          callbacks: {
            label: function (context) {
              return context.raw + " - " + context.label;
            },
          },
        },
      },
    },
    plugins: [valueLabelPlugin],
  });
}

function setupActivitiesSection() {
  const activities = [
    {
      title: "PEMBERSIHAN RUMAH CLUSTER ANGGREK BLOK B12",
      subtitle: "Layanan Rumah Tangga → Deep Cleaning",
      lokasi: "Perumahan Anggrek Residence",
      kategori: "Skala Kecil",
      periode: "2026-04",
      tanggalKerja: "08 April 2026 s.d. 08 April 2026",
      dibuat: "08 April 2026, 09.15 WIB",
      upah: "Rp150.000",
      status: "Disetujui",
    },
    {
      title: "PEMBERSIHAN KANTOR ADMINISTRASI PT SEJAHTERA JAYA",
      subtitle: "Layanan Kantor → Pembersihan Reguler",
      lokasi: "Surabaya Barat",
      kategori: "Skala Besar",
      periode: "2026-04",
      tanggalKerja: "06 April 2026 s.d. 06 April 2026",
      dibuat: "06 April 2026, 17.40 WIB",
      upah: "Rp220.000",
      status: "Disetujui",
    },
    {
      title: "PEMBERSIHAN APARTEMEN TAMAN CITY TOWER A",
      subtitle: "Layanan Hunian → ART Harian",
      lokasi: "Apartemen Taman City",
      kategori: "Skala Kecil",
      periode: "2026-03",
      tanggalKerja: "29 Maret 2026 s.d. 29 Maret 2026",
      dibuat: "29 Maret 2026, 08.30 WIB",
      upah: "Rp120.000",
      status: "Disetujui",
    },
    {
      title: "PEMBERSIHAN RUANG RAPAT GEDUNG GRAHA BERSIH",
      subtitle: "Layanan Kantor → Pembersihan Meeting Room",
      lokasi: "Graha Bersih Center",
      kategori: "Skala Besar",
      periode: "2026-03",
      tanggalKerja: "24 Maret 2026 s.d. 24 Maret 2026",
      dibuat: "24 Maret 2026, 16.10 WIB",
      upah: "Rp175.000",
      status: "Diproses",
    },
    {
      title: "PEMBERSIHAN RUMAH IBU NISA KOMPLEK MAWAR",
      subtitle: "Layanan Rumah Tangga → ART Bulanan",
      lokasi: "Komplek Mawar Indah",
      kategori: "Skala Kecil",
      periode: "2026-02",
      tanggalKerja: "18 Februari 2026 s.d. 18 Februari 2026",
      dibuat: "18 Februari 2026, 13.20 WIB",
      upah: "Rp130.000",
      status: "Ditolak",
    },
  ];

  const activityList = document.getElementById("activityList");
  const activitySearch = document.getElementById("activitySearch");
  const activityPeriodFilter = document.getElementById("activityPeriodFilter");
  const btnBackToTop = document.getElementById("btnBackToTop");
  const btnAddActivity = document.getElementById("btnAddActivity");
  const activitySummaryValue = document.getElementById("activitySummaryValue");
  const activitySummaryDesc = document.getElementById("activitySummaryDesc");

  function getStatusClass(status) {
    if (status === "Disetujui") return "status-approved";
    if (status === "Diproses") return "status-process";
    return "status-rejected";
  }

  function getFilteredActivities() {
    const keyword = activitySearch.value.trim().toLowerCase();
    const selectedPeriod = activityPeriodFilter.value;

    return activities.filter((item) => {
      const matchKeyword =
        item.title.toLowerCase().includes(keyword) ||
        item.subtitle.toLowerCase().includes(keyword) ||
        item.lokasi.toLowerCase().includes(keyword) ||
        item.kategori.toLowerCase().includes(keyword) ||
        item.status.toLowerCase().includes(keyword);

      const matchPeriod =
        selectedPeriod === "semua" || item.periode === selectedPeriod;

      return matchKeyword && matchPeriod;
    });
  }

  function updateActivitySummary(data) {
    activitySummaryValue.textContent = data.length;

    if (data.length === 0) {
      activitySummaryDesc.textContent =
        "Belum ada aktivitas yang sesuai dengan filter pencarian.";
      return;
    }

    const approvedCount = data.filter(
      (item) => item.status === "Disetujui",
    ).length;
    const percent = Math.round((approvedCount / data.length) * 100);

    activitySummaryDesc.textContent =
      percent + "% aktivitas pada daftar ini telah berstatus disetujui.";
  }

  function renderActivities() {
    const filteredActivities = getFilteredActivities();
    updateActivitySummary(filteredActivities);

    if (!filteredActivities.length) {
      activityList.innerHTML = `
        <div class="empty-state">
          Tidak ada aktivitas yang ditemukan.
        </div>
      `;
      return;
    }

    activityList.innerHTML = filteredActivities
      .map((item, index) => {
        return `
          <div class="activity-row">
            <div class="activity-detail">
              <h4 class="activity-title">${item.title}</h4>
              <p class="activity-subtitle">${item.subtitle}</p>

              <div class="activity-meta">
                <div class="activity-meta-item">📍 ${item.lokasi}</div>
                <div class="activity-meta-item">🧩 ${item.kategori}</div>
                <div class="activity-meta-item">📅 Periode ${item.periode}</div>
                <div class="activity-meta-item">🗓 ${item.tanggalKerja}</div>
                <div class="activity-meta-item">⏰ ${item.dibuat}</div>
              </div>
            </div>

            <div class="activity-amount">${item.upah}</div>

            <div class="activity-status">
              <span class="status-badge ${getStatusClass(item.status)}">
                ${item.status}
              </span>
            </div>

            <div class="activity-actions">
              <button class="action-btn" type="button" data-action="detail" data-index="${index}" title="Detail">
                ≣
              </button>
              <button class="action-btn" type="button" data-action="print" data-index="${index}" title="Cetak">
                🖨
              </button>
              <button class="action-btn" type="button" data-action="history" data-index="${index}" title="Riwayat">
                ↺
              </button>
            </div>
          </div>
        `;
      })
      .join("");
  }

  activityList.addEventListener("click", function (e) {
    const button = e.target.closest(".action-btn");
    if (!button) return;

    const action = button.dataset.action;
    const index = Number(button.dataset.index);
    const filteredActivities = getFilteredActivities();
    const activity = filteredActivities[index];

    if (!activity) return;

    if (action === "detail") {
      alert("Detail aktivitas:\\n" + activity.title);
    }

    if (action === "print") {
      alert("Cetak data aktivitas:\\n" + activity.title);
    }

    if (action === "history") {
      alert("Riwayat aktivitas:\\n" + activity.title);
    }
  });

  activitySearch.addEventListener("input", renderActivities);
  activityPeriodFilter.addEventListener("change", renderActivities);

  btnBackToTop.addEventListener("click", function () {
    window.scrollTo({
      top: 0,
      behavior: "smooth",
    });
  });

  btnAddActivity.addEventListener("click", function () {
    alert("Arahkan ke form tambah kegiatan baru.");
  });

  renderActivities();
}
