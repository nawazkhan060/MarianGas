<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Products Catalog | Marian Gas Parts &amp; Solutions</title>
  <meta name="description" content="Explore LPG LOT/VOT Manifolds, Vaporizers, Gas Trains, Regulators, Valves, Flame & Flashback Arrestors, Industrial Burners, Flow Meters & Leak Detection Systems.">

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
          <li class="breadcrumb-item active text-light text-opacity-75" aria-current="page">Products</li>
        </ol>
      </nav>
      <h1 class="font-display fw-bold display-5 mb-2">Industrial Gas Equipment &amp; Spares</h1>
      <p class="lead text-light text-opacity-75 mb-0" style="max-width: 720px;">
        Gas Products for LPG, O₂, N₂, and Air — backed by expert technical selection guidance.
      </p>
    </div>
  </section>

  <!-- Featured Products Slider -->
  <section class="py-5" style="background-color: #f8fafc;">
    <div class="container">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
        <div>
          <span class="section-eyebrow mb-1">Featured Highlights</span>
          <h2 class="section-title h2 mb-0">High-Demand Industrial Components</h2>
        </div>
        <div class="d-flex gap-2">
          <button class="slider-nav-btn" id="pageProdPrev" type="button" aria-label="Previous"><i class="bi bi-chevron-left"></i></button>
          <button class="slider-nav-btn" id="pageProdNext" type="button" aria-label="Next"><i class="bi bi-chevron-right"></i></button>
        </div>
      </div>

      <div class="slider-viewport">
        <div class="slider-track" id="featuredProdSlider"></div>
      </div>
    </div>
  </section>

  <!-- Search & Category Filter + Complete Product Gallery -->
  <section class="py-5 bg-white">
    <div class="container">
      <div class="row g-3 align-items-center mb-4">
        <div class="col-lg-5">
          <div class="input-group input-group-lg">
            <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
            <input type="text" id="productSearchInput" class="form-control border-start-0 shadow-none" placeholder="Search valves, regulators, burners, vaporizers...">
          </div>
        </div>
        <div class="col-lg-7">
          <div class="filter-scroll-row" id="productCategoryFilters"></div>
        </div>
      </div>

      <div class="d-flex justify-content-between align-items-center mb-3 small text-muted">
        <span id="productCountLabel">Showing all products</span>
        <a href="#complete-supply-directory" class="text-danger fw-semibold text-decoration-none">Jump to Full 34-Item Supply List <i class="bi bi-arrow-down"></i></a>
      </div>

      <div id="productsGrid" class="d-flex flex-column gap-5"></div>

      <div id="noProductsFound" class="text-center py-5 d-none">
        <i class="bi bi-search fs-1 text-muted d-block mb-2"></i>
        <h5 class="fw-bold">No matching product photo found</h5>
        <p class="text-secondary small">Check our complete 34-item supply directory below or contact us directly for custom parts.</p>
        <button class="btn-outline-brand px-4 py-2" id="resetProdFilterBtn">Reset Filters</button>
      </div>
    </div>
  </section>

  <!-- Complete 34-Item Supply Directory (Light Theme) -->
  <section id="complete-supply-directory" class="py-5 light-sectors-section border-top">
    <div class="container py-lg-3">
      <div class="mb-4">
        <span class="section-eyebrow mb-2">Full Supply Capabilities</span>
        <h2 class="section-title h1 mb-2">Everything We Supply</h2>
        <p class="text-secondary mb-0">Complete range of industrial &amp; commercial gas engineering equipment available with technical guidance.</p>
      </div>

      <div class="row g-3" id="supplyDirectoryGrid"></div>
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

      // 1. Featured Slider
      const featuredSlider = document.getElementById("featuredProdSlider");
      const featuredItems = DATA.products.filter((p) => p.featured);
      featuredSlider.innerHTML = featuredItems
        .map((p) => `
          <div class="slider-card-item">
            <div class="industrial-card h-100 d-flex flex-column">
              <div class="product-img-frame" style="cursor:pointer;" onclick="openMarianPreview({image: '${p.image}'})">
                <img src="${safe(p.image)}" alt="${window.marianEsc(p.name)}" loading="lazy" decoding="async">
                <span class="position-absolute top-0 start-0 m-2 badge bg-danger">${window.marianEsc(p.category)}</span>
                <div class="product-inspect-overlay"><span class="product-inspect-pill"><i class="bi bi-arrows-fullscreen"></i> Inspect</span></div>
              </div>
              <div class="p-3 d-flex flex-column flex-grow-1">
                <h6 class="fw-bold mb-1">${window.marianEsc(p.name)}</h6>
                <div class="mb-3"></div>
                <div class="mt-auto pt-2 border-top">
                  <button type="button" class="btn-outline-brand w-100 py-1.5 small"
                    onclick="openMarianPreview({image: '${p.image}'})">
                    View Details <i class="bi bi-arrow-right ms-1"></i>
                  </button>
                </div>
              </div>
            </div>
          </div>
        `)
        .join("");

      window.initHorizontalSlider("featuredProdSlider", "pageProdPrev", "pageProdNext", 2000);

      // 2. Category Filters + Search
      const categories = ["All", ...DATA.productCategories.filter((c) => DATA.products.some((p) => p.category === c))];
      let activeCategory = "All";
      let searchTerm = new URLSearchParams(window.location.search).get("search") || "";
      const searchInput = document.getElementById("productSearchInput");
      searchInput.value = searchTerm;

      const filterContainer = document.getElementById("productCategoryFilters");
      function renderFilterPills() {
        filterContainer.innerHTML = categories
          .map((cat) => `<button type="button" class="filter-pill ${cat === activeCategory ? "active" : ""}" data-cat="${cat}">${cat}</button>`)
          .join("");
        filterContainer.querySelectorAll(".filter-pill").forEach((btn) => {
          btn.addEventListener("click", () => {
            activeCategory = btn.getAttribute("data-cat");
            renderFilterPills();
            renderProductsGrid();
          });
        });
      }

      function renderProductsGrid() {
        const q = searchInput.value.trim().toLowerCase();
        const filtered = DATA.products.filter((p) => {
          const matchesCat = activeCategory === "All" || p.category === activeCategory;
          const matchesSearch = !q || p.name.toLowerCase().includes(q) || p.category.toLowerCase().includes(q) || (p.tag && p.tag.toLowerCase().includes(q)) || (p.desc && p.desc.toLowerCase().includes(q));
          return matchesCat && matchesSearch;
        });

        const grid = document.getElementById("productsGrid");
        const empty = document.getElementById("noProductsFound");
        document.getElementById("productCountLabel").textContent = `Showing ${filtered.length} of ${DATA.products.length} products`;

        if (filtered.length === 0) {
          grid.innerHTML = "";
          empty.classList.remove("d-none");
          return;
        }
        empty.classList.add("d-none");

        const cardHtml = (p) => `
            <div class="col-sm-6 col-md-4 col-lg-3">
              <div class="industrial-card h-100 d-flex flex-column">
                <div class="product-img-frame" style="cursor:pointer;" onclick="openMarianPreview({image: '${p.image}'})">
                  <img src="${safe(p.image)}" alt="${window.marianEsc(p.name)}" loading="lazy" decoding="async">
                  <div class="product-inspect-overlay"><span class="product-inspect-pill"><i class="bi bi-arrows-fullscreen"></i> Inspect</span></div>
                </div>
                <div class="p-3 d-flex flex-column flex-grow-1">
                  <h6 class="fw-bold text-dark mb-1" style="cursor:pointer;" onclick="openMarianPreview({image: '${p.image}'})">${window.marianEsc(p.name)}</h6>
                  <div class="mb-3"></div>
                  <div class="mt-auto pt-2 border-top">
                    <button type="button" class="btn-outline-brand w-100 py-1.5 small"
                      onclick="openMarianPreview({image: '${p.image}'})">
                      View Details <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          `;

        // One section per category (Valves, Regulators, Meters, Hoses ...)
        grid.innerHTML = DATA.productCategories
          .map((cat) => {
            const items = filtered.filter((p) => p.category === cat);
            if (!items.length) return "";
            const anchor = "cat-" + cat.toLowerCase().replace(/[^a-z0-9]+/g, "-").replace(/(^-|-$)/g, "");
            return `
              <div id="${anchor}" class="product-category-section">
                <div class="d-flex align-items-center gap-3 mb-3 pb-2 border-bottom">
                  <h3 class="section-title h4 mb-0">${cat}</h3>
                  <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill">${items.length} ${items.length === 1 ? "item" : "items"}</span>
                </div>
                <div class="row g-4">${items.map(cardHtml).join("")}</div>
              </div>
            `;
          })
          .join("");
      }

      searchInput.addEventListener("input", renderProductsGrid);
      document.getElementById("resetProdFilterBtn").addEventListener("click", () => {
        activeCategory = "All";
        searchInput.value = "";
        renderFilterPills();
        renderProductsGrid();
      });

      renderFilterPills();
      renderProductsGrid();

      // 3. Complete 34-item Supply Directory (Light Theme)
      document.getElementById("supplyDirectoryGrid").innerHTML = DATA.supplyRange
        .map((item, idx) => `
          <div class="col-md-6 col-lg-4">
            <div class="sector-light-card p-3 d-flex align-items-center justify-content-between gap-2">
              <div class="d-flex align-items-center gap-3">
                <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill fw-bold">${String(idx + 1).padStart(2, "0")}</span>
                <div>
                  <div class="fw-bold text-dark small">${window.marianEsc(item.name)}</div>
                  <div class="text-secondary" style="font-size: 0.72rem;">${window.marianEsc(item.category)}</div>
                </div>
              </div>
              <a href="https://wa.me/${DATA.company.whatsappNumber}?text=${encodeURIComponent("Quote request for: " + item.name)}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-brand text-nowrap px-3">
                Quote
              </a>
            </div>
          </div>
        `)
        .join("");
    });
  </script>
</body>
</html>
