<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Installations | Marian Gas Parts &amp; Solutions</title>
  <meta name="description" content="Over 2,800 successful industrial and commercial LPG, Oxygen, Nitrogen & Compressed Air pipeline installations by Marian Gas Parts & Solutions.">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>tailwind.config = { corePlugins: { preflight: false, visibility: false, container: false } };</script>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="d-flex flex-column min-vh-100">

  <header id="site-header"></header>

  <!-- Page Banner -->
  <section class="page-hero-banner py-5">
    <div class="container py-3 position-relative">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-2 small">
          <li class="breadcrumb-item"><a href="index.php" class="text-danger text-decoration-none">Home</a></li>
          <li class="breadcrumb-item active text-light text-opacity-75" aria-current="page">Installations</li>
        </ol>
      </nav>
      <h1 class="font-display fw-bold display-5 mb-2">2,800+ Successful Gas Installations</h1>
      <p class="lead text-light text-opacity-75 mb-0" style="max-width: 720px;">
        LPG / Oxygen / Nitrogen / Compressed Air Systems
      </p>
    </div>
  </section>

  <!-- Running Installation Highlight Slider -->
  <section class="py-5" style="background-color: #f8fafc;">
    <div class="container">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
        <div>
          <span class="section-eyebrow mb-1">Field Showcase</span>
          <h2 class="section-title h2 mb-0">Commissioned Systems at a Glance</h2>
        </div>
        <div class="d-flex gap-2">
          <button class="slider-nav-btn" id="instPagePrev" type="button" aria-label="Previous"><i class="bi bi-chevron-left"></i></button>
          <button class="slider-nav-btn" id="instPageNext" type="button" aria-label="Next"><i class="bi bi-chevron-right"></i></button>
        </div>
      </div>

      <div class="slider-viewport">
        <div class="slider-track" id="instFeaturedSlider"></div>
      </div>
    </div>
  </section>

  <!-- Filterable Project Gallery + Site Video -->
  <section class="py-5 bg-white">
    <div class="container">
      <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
        <div>
          <span class="section-eyebrow mb-1">Project Portfolio</span>
          <h2 class="section-title h2 mb-0">Explore Site Installations</h2>
        </div>
        <div class="filter-scroll-row" id="instFilterPills"></div>
      </div>

      <div class="row g-4" id="installationsGrid"></div>

      <!-- Categorized Field Videos Showcase -->
      <div class="mt-5 pt-4 border-top">
        <div class="text-center mb-4">
          <span class="section-eyebrow mb-2">Live Engineering Action</span>
          <h3 class="section-title h2 mb-1">Field Commissioning Videos</h3>
          <p class="text-secondary small mb-0 mx-auto" style="max-width: 620px;">
            Browse site commissioning reels grouped by Copper Pipelines, LPG Installations, Oxygen Pipelines, and Burner &amp; BMS Control Panels.
          </p>
        </div>
        <div id="instFieldVideosRoot"></div>
      </div>
    </div>
  </section>

  <!-- 17 Core Installation Sectors (Continuous Running Carousel — Light Theme) -->
  <section class="py-5 light-sectors-section border-top">
    <div class="container py-lg-3">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
        <div>
          <span class="section-eyebrow mb-2">Sector Expertise</span>
          <h2 class="section-title h1 mb-1">Our Successful Installations Include</h2>
          <p class="text-secondary mb-0">Proven engineering across 17 specialized industrial, commercial, medical, and laboratory domains.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
          <button class="slider-nav-btn" id="instSectPrev" type="button" aria-label="Previous sector"><i class="bi bi-chevron-left"></i></button>
          <button class="slider-nav-btn" id="instSectNext" type="button" aria-label="Next sector"><i class="bi bi-chevron-right"></i></button>
        </div>
      </div>
      <div class="slider-viewport">
        <div class="sectors-continuous-track" id="allSectorsTrack"></div>
      </div>
    </div>
  </section>

  <div id="site-footer" class="mt-auto"></div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <?php require_once __DIR__ . '/includes/catalog.php'; catalog_script(); ?>
  <script src="assets/js/main.js"></script>
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const DATA = window.MARIAN_DATA;
      const safe = window.marianSafeUrl;

      // 1. Featured Slider (3 Big Images at a Time, Zero Text Clutter)
      document.getElementById("instFeaturedSlider").innerHTML = DATA.installations.slice(0, 9)
        .map((inst) => `
          <div class="inst-slider-item">
            <div class="inst-photo-card" onclick="openMarianPreview({image: '${inst.image}'})">
              <img src="${safe(inst.image)}" alt="${window.marianEsc(inst.title)}" loading="lazy" decoding="async">
              <div class="product-inspect-overlay"><span class="product-inspect-pill"><i class="bi bi-arrows-fullscreen"></i> View</span></div>
            </div>
          </div>
        `)
        .join("");

      window.initHorizontalSlider("instFeaturedSlider", "instPagePrev", "instPageNext", 3200);

      // 2. Sector Filter Pills + Grid
      const sectors = ["All", ...new Set(DATA.installations.map((i) => i.sector))];
      let activeSector = "All";
      const pillsEl = document.getElementById("instFilterPills");

      function renderPills() {
        pillsEl.innerHTML = sectors
          .map((s) => `<button type="button" class="filter-pill ${s === activeSector ? "active" : ""}" data-sector="${s}">${s}</button>`)
          .join("");
        pillsEl.querySelectorAll(".filter-pill").forEach((btn) => {
          btn.addEventListener("click", () => {
            activeSector = btn.getAttribute("data-sector");
            renderPills();
            renderGrid();
          });
        });
      }

      function renderGrid() {
        const list = activeSector === "All"
          ? DATA.installations
          : DATA.installations.filter((i) => i.sector === activeSector);

        document.getElementById("installationsGrid").innerHTML = list
          .map((inst) => `
            <div class="col-md-6 col-lg-4">
              <div class="inst-photo-card" onclick="openMarianPreview({image: '${inst.image}'})">
                <img src="${safe(inst.image)}" alt="${window.marianEsc(inst.title)}" loading="lazy" decoding="async">
                <div class="product-inspect-overlay"><span class="product-inspect-pill"><i class="bi bi-arrows-fullscreen"></i> View</span></div>
              </div>
            </div>
          `)
          .join("");
      }

      renderPills();
      renderGrid();
      window.renderFieldVideos("instFieldVideosRoot");

      // 3. All 13 Sectors Continuous Running Carousel (Light Theme)
      const instSectorHtml = (s, idx) => `
        <div class="sector-slider-item">
          <div class="sector-light-card d-flex gap-3 align-items-start">
            <div class="sector-icon-badge"><i class="bi ${window.marianEsc(s.icon)}"></i></div>
            <div>
              <div class="text-danger fw-bold mb-1" style="font-size: 0.72rem; letter-spacing: 0.08em;">SECTOR ${String(idx + 1).padStart(2, "0")}</div>
              <h6 class="fw-bold text-dark ${s.desc ? "mb-1" : "mb-0"}">${window.marianEsc(s.title)}</h6>
              ${s.desc ? `<p class="small text-secondary mb-0" style="line-height: 1.55;">${window.marianEsc(s.desc)}</p>` : ""}
            </div>
          </div>
        </div>
      `;
      const instSectorsOnce = DATA.installationSectors.map(instSectorHtml).join("");
      document.getElementById("allSectorsTrack").innerHTML = instSectorsOnce + instSectorsOnce;
      window.initContinuousMarquee("allSectorsTrack", "instSectPrev", "instSectNext", 0.8);
    });
  </script>
</body>
</html>
