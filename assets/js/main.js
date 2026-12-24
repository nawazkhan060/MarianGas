/**
 * Marian Gas Parts & Solutions — Shared UI Components & Interactions
 */

(function () {
  const DATA = window.MARIAN_DATA;
  if (!DATA) return;

  const currentPage = (() => {
    const path = window.location.pathname.split("/").pop() || "index.html";
    return path === "" ? "index.html" : path.toLowerCase();
  })();

  function safeUrl(path) {
    if (/^(products|installations)\//i.test(path) && /\.(jpg|jpeg|png)$/i.test(path)) {
      return encodeURI("assets/opt/" + path);
    }
    if (/^videos\//i.test(path) && /\.mp4$/i.test(path)) {
      return encodeURI("assets/opt/" + path);
    }
    return encodeURI(path);
  }

  function showToast(message) {
    let toast = document.getElementById("siteToast");
    if (!toast) {
      toast = document.createElement("div");
      toast.id = "siteToast";
      toast.className = "site-toast";
      document.body.appendChild(toast);
    }
    toast.textContent = message;
    toast.classList.add("show");
    clearTimeout(toast._timer);
    toast._timer = setTimeout(() => toast.classList.remove("show"), 2800);
  }

  window.marianShowToast = showToast;
  window.marianSafeUrl = safeUrl;

  function escapeHtml(str) {
    return String(str).replace(/[&<>"']/g, (c) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));
  }

  window.marianEsc = escapeHtml;

  // Product card description: 2-line preview, "Read more" opens the full product pop-up
  const CARD_DESC_LIMIT = 70;
  window.marianCardDesc = function (p) {
    const text = p.desc || p.tag || "";
    if (!text) return `<div class="mb-3"></div>`;
    const imgArg = p.image.replace(/\\/g, "\\\\").replace(/'/g, "\\'");
    const readMore = text.length > CARD_DESC_LIMIT
      ? `<button type="button" class="card-read-more" onclick="openMarianPreview({image: '${escapeHtml(imgArg)}'})">Read More...</button>`
      : "";
    return `<div class="small mb-3"><span class="card-desc-clamp card-red-desc">${escapeHtml(text)}</span>${readMore}</div>`;
  };

  // 1. Render Top Bar + Navbar + Glowing Bottom Ribbon
  function renderNavbar() {
    const target = document.getElementById("site-header");
    if (!target) return;

    const currentHash = window.location.hash.toLowerCase();
    const navItems = [
      { label: "Home", href: "index.html", icon: "bi-house-door" },
      { label: "About Us", href: "about.html", icon: "bi-building" },
      { label: "Founder", href: "about.html#founder-profile", icon: "bi-person-badge" },
      { label: "Products", href: "products.html", icon: "bi-box-seam" },
      { label: "Installations", href: "installations.html", icon: "bi-gear-wide-connected" },
      { label: "Contact Us", href: "contact.html", icon: "bi-telephone" }
    ];

    const linksHtml = navItems
      .map((item) => {
        let isActive = false;
        if (item.href === "about.html#founder-profile") {
          isActive = currentPage === "about.html" && currentHash === "#founder-profile";
        } else if (item.href === "about.html") {
          isActive = currentPage === "about.html" && currentHash !== "#founder-profile";
        } else {
          isActive = currentPage === item.href;
        }
        return `<li class="nav-item">
          <a class="nav-link-custom ${isActive ? "active" : ""}" href="${item.href}">
            <i class="bi ${item.icon} small"></i>
            <span>${item.label}</span>
          </a>
        </li>`;
      })
      .join("");

    target.className = "site-header-sticky";
    target.innerHTML = `
      <!-- Top Utility Bar -->
      <div class="top-utility-bar py-2 d-none d-lg-block">
        <div class="container d-flex justify-content-between align-items-center">
          <div class="d-flex align-items-center gap-2">
            <a href="${DATA.company.mapsUrl}" target="_blank" rel="noopener" class="top-bar-pill">
              <i class="bi bi-geo-alt-fill text-danger"></i>
              <span>Mohan Nagar, Nagpur - 440001</span>
            </a>
            <a href="mailto:${DATA.company.email}" class="top-bar-pill">
              <i class="bi bi-envelope-fill text-danger"></i>
              <span>${DATA.company.email}</span>
            </a>
          </div>
          <div class="d-flex align-items-center gap-2">
            <span class="top-bar-pill">
              <span class="top-live-dot"></span>
              <span>25+ Years &bull; 2,800+ Installations</span>
            </span>
            <a href="#call" data-call-picker="true" class="top-bar-call-pill">
              <i class="bi bi-telephone-fill"></i>
              <span>${DATA.company.phones[0]} / ${DATA.company.phones[1]}</span>
            </a>
          </div>
        </div>
      </div>

      <!-- Main Sticky Navbar -->
      <nav class="navbar navbar-expand-lg site-navbar py-2">
        <div class="container">
          <a class="navbar-brand d-flex align-items-center py-0" href="index.html">
            <div class="nav-logo-box">
              <img src="logo.png" alt="Marian Gas Parts & Solutions Logo">
            </div>
          </a>

          <div class="d-flex align-items-center gap-2 d-lg-none">
            <button type="button" data-call-picker="true" class="btn btn-sm btn-outline-brand px-2.5 py-1.5" aria-label="Call Now">
              <i class="bi bi-telephone-fill"></i>
            </button>
            <button class="navbar-toggler navbar-toggler-custom shadow-none p-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbarCollapse" aria-controls="mainNavbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
              <i class="bi bi-list fs-4"></i>
            </button>
          </div>

          <div class="collapse navbar-collapse" id="mainNavbarCollapse">
            <ul class="navbar-nav mx-auto mb-3 mb-lg-0 gap-1 gap-xl-2 pt-3 pt-lg-0 align-items-center">
              ${linksHtml}
            </ul>
            <div class="nav-cta-wrap d-flex flex-column flex-lg-row align-items-center gap-2 pb-3 pb-lg-0">
              <a href="contact.html" class="btn-brand px-3 px-xl-4 py-2 text-nowrap small">
                <i class="bi bi-chat-square-text-fill"></i> Get Quote
              </a>
            </div>
          </div>
        </div>
      </nav>
      <!-- Animated Glowing Underline Bar -->
      <div class="navbar-glow-bar" aria-hidden="true"></div>
    `;

    const navEl = target.querySelector(".site-navbar");
    window.addEventListener("scroll", () => {
      if (window.scrollY > 24) navEl.classList.add("scrolled");
      else navEl.classList.remove("scrolled");
    });

    const collapseEl = document.getElementById("mainNavbarCollapse");
    if (collapseEl) {
      collapseEl.querySelectorAll("a").forEach((link) => {
        link.addEventListener("click", () => {
          if (window.innerWidth < 992 && collapseEl.classList.contains("show")) {
            bootstrap.Collapse.getOrCreateInstance(collapseEl).hide();
          }
        });
      });
    }
  }

  // 2. Render Footer
  function renderFooter() {
    const target = document.getElementById("site-footer");
    if (!target) return;

    const gasesBadges = DATA.company.gases
      .map((g) => `<span class="gas-chip">${g}</span>`)
      .join("");

    target.innerHTML = `
      <div class="footer-glow-bar" aria-hidden="true"></div>
      <footer class="site-footer-modern mt-auto">
        <div class="container text-center text-md-start">
          <div class="row g-4 g-lg-5 pb-4 justify-content-center">
            <div class="col-12 col-md-6 col-lg-4">
              <div class="footer-logo-box mb-4 shadow-sm mx-auto mx-md-0">
                <img src="logo.png" alt="Marian Gas Parts & Solutions">
              </div>
              <p class="footer-text-bright mb-4" style="line-height: 1.8; font-size: 0.96rem;">
                Founded by <strong class="text-white">${DATA.company.founder}</strong>, delivering 25+ years of engineering excellence and 2,800+ industrial &amp; commercial gas installations.
              </p>
              <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-md-start">
                ${gasesBadges}
              </div>
            </div>

            <div class="col-12 col-md-6 col-lg-2">
              <h6 class="footer-heading">Navigation</h6>
              <ul class="list-unstyled d-flex flex-column gap-3 mb-0 align-items-center align-items-md-start">
                <li><a href="index.html" class="footer-link"><i class="bi bi-chevron-right text-danger small"></i>Home</a></li>
                <li><a href="about.html" class="footer-link"><i class="bi bi-chevron-right text-danger small"></i>About Us</a></li>
                <li><a href="products.html" class="footer-link"><i class="bi bi-chevron-right text-danger small"></i>Products</a></li>
                <li><a href="installations.html" class="footer-link"><i class="bi bi-chevron-right text-danger small"></i>Installations</a></li>
                <li><a href="contact.html" class="footer-link"><i class="bi bi-chevron-right text-danger small"></i>Contact Us</a></li>
              </ul>
            </div>

            <div class="col-12 col-md-6 col-lg-3">
              <h6 class="footer-heading">Core Systems</h6>
              <ul class="list-unstyled d-flex flex-column gap-3 footer-text-bright mb-0 align-items-center align-items-md-start" style="font-size: 0.95rem;">
                <li class="d-flex align-items-start justify-content-center justify-content-md-start gap-2"><i class="bi bi-check2-circle text-danger mt-1"></i><span>Manifold Types: LPG (LOT/VOT) &amp; Industrial Gas</span></li>
                <li class="d-flex align-items-start justify-content-center justify-content-md-start gap-2"><i class="bi bi-check2-circle text-danger mt-1"></i><span>Vaporizer Types: Water Bath / Dry / Ambient Air Draft</span></li>
                <li class="d-flex align-items-start justify-content-center justify-content-md-start gap-2"><i class="bi bi-check2-circle text-danger mt-1"></i><span>Gas Trains, Gas Burners, BMS Control Panels</span></li>
                <li class="d-flex align-items-start justify-content-center justify-content-md-start gap-2"><i class="bi bi-check2-circle text-danger mt-1"></i><span>Pipelines for: LPG, O₂, N₂ &amp; Air</span></li>
              </ul>
            </div>

            <div class="col-12 col-md-6 col-lg-3">
              <h6 class="footer-heading">Head Office — Nagpur</h6>
              <ul class="list-unstyled d-flex flex-column gap-3 footer-text-bright mb-0 align-items-center align-items-md-start" style="font-size: 0.95rem;">
                <li class="d-flex flex-column flex-md-row align-items-center align-items-md-start gap-2 gap-md-3">
                  <i class="bi bi-geo-alt-fill text-danger mt-md-1 fs-5"></i>
                  <a href="${DATA.company.mapsUrl}" target="_blank" rel="noopener" class="footer-text-bright text-decoration-none" style="line-height: 1.6;">${DATA.company.address}</a>
                </li>
                <li class="d-flex flex-column flex-md-row align-items-center align-items-md-start gap-2 gap-md-3">
                  <i class="bi bi-telephone-fill text-danger mt-md-1 fs-5"></i>
                  <div>
                    <a href="tel:+919370707073" class="text-white fw-semibold text-decoration-none d-block">9370707073</a>
                    <a href="tel:+919370633321" class="text-white text-decoration-none d-block">9370633321</a>
                    <a href="tel:+918608600565" class="footer-text-bright text-decoration-none d-block">8608600565</a>
                  </div>
                </li>
                <li class="d-flex flex-column flex-md-row align-items-center align-items-md-start gap-2 gap-md-3">
                  <i class="bi bi-envelope-fill text-danger mt-md-1 fs-5"></i>
                  <a href="mailto:${DATA.company.email}" class="text-white fw-medium text-decoration-none text-break">${DATA.company.email}</a>
                </li>
              </ul>
            </div>
          </div>

          <hr class="border-light border-opacity-25 my-4">
          <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 pt-2 small footer-text-bright text-center text-md-start">
            <div>&copy; ${new Date().getFullYear()} <strong class="text-white">Marian Gas Parts &amp; Solutions</strong>. All Rights Reserved.</div>
            <div>25+ Years Expertise &bull; 2,800+ Successful Installations &bull; Nagpur, India</div>
          </div>
        </div>
      </footer>
    `;
  }

  // 3. Render Sticky Right-Side Floating Contact Widget (Call, WhatsApp, Instagram, Share)
  function renderStickyContact() {
    if (document.getElementById("stickyContactWidget")) return;

    const widget = document.createElement("div");
    widget.id = "stickyContactWidget";
    widget.className = "sticky-contact-widget";

    const waMsg = encodeURIComponent(
      "Hello Marian Gas Parts & Solutions, I would like to inquire about gas equipment / pipeline installation."
    );

    widget.innerHTML = `
      <div class="contact-fab-menu" id="contactFabMenu" aria-hidden="true">
        <button type="button" data-call-picker="true" class="fab-action-item" title="Call Us">
          <span>Call Us</span>
          <span class="fab-action-icon" style="background: #1d4ed8;">
            <i class="bi bi-telephone-fill"></i>
          </span>
        </button>
        <a href="https://wa.me/${DATA.company.whatsappNumber}?text=${waMsg}" target="_blank" rel="noopener" class="fab-action-item" title="Chat on WhatsApp">
          <span>WhatsApp</span>
          <span class="fab-action-icon" style="background: #16a34a;">
            <i class="bi bi-whatsapp"></i>
          </span>
        </a>
        <a href="${DATA.company.instagramUrl}" target="_blank" rel="noopener" class="fab-action-item" title="Follow on Instagram">
          <span>Instagram</span>
          <span class="fab-action-icon" style="background: linear-gradient(45deg, #f58529, #dd2a7b, #8134af);">
            <i class="bi bi-instagram"></i>
          </span>
        </a>
        <button type="button" id="fabShareBtn" class="fab-action-item" title="Share Website">
          <span>Share</span>
          <span class="fab-action-icon" style="background: #1f242d;">
            <i class="bi bi-share-fill"></i>
          </span>
        </button>
      </div>

      <button type="button" id="fabToggleBtn" class="fab-main-btn" aria-label="Open quick contact options" aria-expanded="false">
        <span class="fab-pulse"></span>
        <i class="bi bi-headset" id="fabToggleIcon"></i>
      </button>
    `;

    document.body.appendChild(widget);

    const toggleBtn = document.getElementById("fabToggleBtn");
    const toggleIcon = document.getElementById("fabToggleIcon");
    const menu = document.getElementById("contactFabMenu");
    const shareBtn = document.getElementById("fabShareBtn");

    function setOpen(isOpen) {
      widget.classList.toggle("open", isOpen);
      toggleBtn.setAttribute("aria-expanded", String(isOpen));
      menu.setAttribute("aria-hidden", String(!isOpen));
      toggleIcon.className = isOpen ? "bi bi-plus-lg" : "bi bi-headset";
    }

    toggleBtn.addEventListener("click", (e) => {
      e.stopPropagation();
      setOpen(!widget.classList.contains("open"));
    });

    document.addEventListener("click", (e) => {
      if (!widget.contains(e.target) && widget.classList.contains("open")) {
        setOpen(false);
      }
    });

    shareBtn.addEventListener("click", async () => {
      const shareData = {
        title: DATA.company.name,
        text: `${DATA.company.name} — ${DATA.company.tagline} (25+ Years Expertise, 2,800+ Installations)`,
        url: window.location.href
      };
      if (navigator.share) {
        try {
          await navigator.share(shareData);
          return;
        } catch (err) {
          if (err.name === "AbortError") return;
        }
      }
      try {
        await navigator.clipboard.writeText(window.location.href);
        showToast("Website link copied to clipboard!");
      } catch {
        showToast("Copy link: " + window.location.href);
      }
    });
  }

  // 4. Shared Studio Lightbox Preview & Inquiry Modal (with Prev/Next browsing)
  let modalItemsList = [];
  let modalCurrentIndex = -1;

  function renderSharedModal() {
    if (document.getElementById("marianPreviewModal")) return;
    const modalWrapper = document.createElement("div");
    modalWrapper.innerHTML = `
      <div class="modal fade" id="marianPreviewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable preview-modal-dialog px-2 px-sm-0">
          <div class="modal-content preview-modal-shell border-0">
            <div class="modal-body p-0 bg-white">
              <div class="row g-0">
                <!-- Left Studio Image Stage -->
                <div class="col-lg-7 preview-stage">
                  <span class="position-absolute top-0 start-0 m-3 badge rounded-pill px-3 py-2" style="background: rgba(200,30,30,0.92); letter-spacing: 0.04em;">
                    <i class="bi bi-patch-check-fill me-1"></i> <span id="previewModalTag">Category</span>
                  </span>
                  <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3 d-lg-none shadow-none bg-dark bg-opacity-50 rounded-circle p-2" data-bs-dismiss="modal" aria-label="Close"></button>
                  <button type="button" id="previewPrevBtn" class="preview-stage-nav prev" aria-label="Previous item">
                    <i class="bi bi-chevron-left"></i>
                  </button>
                  <img id="previewModalImg" src="" alt="">
                  <button type="button" id="previewNextBtn" class="preview-stage-nav next" aria-label="Next item">
                    <i class="bi bi-chevron-right"></i>
                  </button>
                  <div class="position-absolute bottom-0 start-0 end-0 px-3 py-2 d-flex justify-content-between align-items-center small text-white text-opacity-75" style="background: linear-gradient(transparent, rgba(0,0,0,0.65));">
                    <span><i class="bi bi-zoom-in me-1"></i> Marian Gas Genuine Equipment</span>
                    <span id="previewModalCounter"></span>
                  </div>
                </div>

                <!-- Right Engineering Specs & Quote Panel -->
                <div class="col-lg-5 p-3 p-sm-4 d-flex flex-column justify-content-between bg-white">
                  <div>
                    <div class="d-none d-lg-flex justify-content-between align-items-start gap-2 mb-2">
                      <span class="text-danger fw-bold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.08em;">Marian Gas Parts &amp; Solutions</span>
                      <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <h4 class="font-display fw-bold text-dark mb-1" id="previewModalTitle">Item Title</h4>
                    <div class="mb-3" id="previewModalDescWrap">
                      <div class="preview-red-desc" id="previewModalDesc"></div>
                      <button type="button" class="card-read-more" id="previewDescToggle">Read More...</button>
                    </div>

                    <div class="preview-feature-row mb-3 mb-sm-4">
                      <i class="bi bi-question-circle text-danger fs-5 lh-1"></i>
                      <div class="small" style="line-height: 1.6;" id="previewHelpBlock"></div>
                    </div>
                  </div>

                  <div class="pt-3 border-top">
                    <div class="row g-2">
                      <div class="col-6">
                        <button type="button" data-call-picker="true" class="btn-brand w-100 py-2.5 small">
                          <i class="bi bi-telephone-fill"></i> Call Now
                        </button>
                      </div>
                      <div class="col-6">
                        <a href="#" id="previewWhatsappBtn" target="_blank" rel="noopener" class="btn-whatsapp-inquire w-100 py-2.5 small">
                          <i class="bi bi-whatsapp"></i> Inquire Now
                        </a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    `;
    document.body.appendChild(modalWrapper);

    document.getElementById("previewPrevBtn").addEventListener("click", () => stepPreviewModal(-1));
    document.getElementById("previewNextBtn").addEventListener("click", () => stepPreviewModal(1));
    document.getElementById("previewDescToggle").addEventListener("click", () => {
      document.getElementById("previewModalDesc").classList.toggle("is-collapsed");
      updatePreviewDescToggle();
    });
    // Measure overflow once the modal is actually visible
    document.getElementById("marianPreviewModal").addEventListener("shown.bs.modal", updatePreviewDescToggle);
  }

  const PREVIEW_HELP_HTML = {
    product: `
      <div class="fw-bold text-dark mb-1">Need Help Selecting the Right Product?</div>
      <p class="text-muted mb-2">For technical assistance, product selection, or compatibility guidance, our technical team will assist you in identifying the right product based on your application and system specifications.</p>
      <p class="text-muted mb-2">Our technical expertise is just an inquiry away.</p>
      <p class="fw-semibold text-dark mb-0">Kindly submit your inquiry.</p>`,
    installation: `
      <div class="fw-bold text-dark mb-1">Are you in need of assistance with your gas system installation?</div>
      <p class="text-muted mb-2">Whether you require technical support, product selection, or installation guidance, our technical team is prepared to assist you at every stage of the process. We provide precise technical guidance and tailored solutions designed to meet your specific requirements and site conditions.</p>
      <p class="fw-semibold text-dark mb-0">Our technical expertise is readily available to address your needs. Please submit your inquiry for further assistance.</p>`
  };

  function updatePreviewDescToggle() {
    const descEl = document.getElementById("previewModalDesc");
    const toggle = document.getElementById("previewDescToggle");
    if (!descEl || !toggle) return;
    if (!descEl.classList.contains("is-collapsed")) {
      toggle.style.display = "";
      toggle.textContent = "Show less";
      return;
    }
    const overflowing = descEl.scrollHeight > descEl.clientHeight + 1;
    toggle.style.display = overflowing ? "" : "none";
    toggle.textContent = "Read More...";
  }

  function populatePreviewModal(item) {
    const kind = item.kind === "installation" ? "installation" : "product";
    document.getElementById("previewHelpBlock").innerHTML = PREVIEW_HELP_HTML[kind];
    document.getElementById("previewModalTitle").textContent = item.title;
    document.getElementById("previewModalTag").textContent = item.tag || "Marian Gas";
    const imgEl = document.getElementById("previewModalImg");
    imgEl.src = safeUrl(item.image);
    imgEl.alt = item.title;
    // Description sits in the red line under the title; long text collapses behind "Read more"
    const descText = item.desc || item.subtag || "";
    const descEl = document.getElementById("previewModalDesc");
    descEl.textContent = descText;
    descEl.classList.add("is-collapsed");
    document.getElementById("previewModalDescWrap").style.display = descText ? "" : "none";
    requestAnimationFrame(updatePreviewDescToggle);

    const waLines = [
      `Hello ${DATA.company.name},`,
      "",
      `I would like to inquire about this ${kind}:`,
      `*${item.title}*`
    ];
    if (item.desc) waLines.push(item.desc);
    waLines.push("", kind === "installation" ? "Please share more details." : "Please share price and availability.");
    document.getElementById("previewWhatsappBtn").href =
      `https://wa.me/${DATA.company.whatsappNumber}?text=${encodeURIComponent(waLines.join("\n"))}`;

    const counterEl = document.getElementById("previewModalCounter");
    const prevBtn = document.getElementById("previewPrevBtn");
    const nextBtn = document.getElementById("previewNextBtn");
    if (modalItemsList.length > 1 && modalCurrentIndex >= 0) {
      counterEl.textContent = `${modalCurrentIndex + 1} / ${modalItemsList.length}`;
      prevBtn.style.display = "inline-flex";
      nextBtn.style.display = "inline-flex";
    } else {
      counterEl.textContent = "";
      prevBtn.style.display = "none";
      nextBtn.style.display = "none";
    }
  }

  function stepPreviewModal(delta) {
    if (!modalItemsList.length) return;
    modalCurrentIndex = (modalCurrentIndex + delta + modalItemsList.length) % modalItemsList.length;
    populatePreviewModal(modalItemsList[modalCurrentIndex]);
  }

  window.openMarianPreview = function ({ title, tag, image, desc, subtag }) {
    renderSharedModal();

    // Match against products or installations for seamless modal Prev/Next browsing
    const prodMatchIdx = DATA.products.findIndex((p) => p.image === image);
    const instMatchIdx = DATA.installations.findIndex((i) => i.image === image);

    if (prodMatchIdx >= 0) {
      modalItemsList = DATA.products.map((p) => ({
        kind: "product",
        title: p.name,
        tag: p.category,
        subtag: "",
        image: p.image,
        desc: p.desc || ""
      }));
      modalCurrentIndex = prodMatchIdx;
    } else if (instMatchIdx >= 0) {
      modalItemsList = DATA.installations.map((i) => ({
        kind: "installation",
        title: i.title,
        tag: i.sector,
        subtag: "",
        image: i.image,
        desc: i.description
      }));
      modalCurrentIndex = instMatchIdx;
    } else {
      modalItemsList = [{ title, tag, subtag, image, desc }];
      modalCurrentIndex = 0;
    }

    populatePreviewModal(modalItemsList[modalCurrentIndex]);
    const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById("marianPreviewModal"));
    modal.show();
  };

  // 5. Horizontal Slider Controller (Auto-slide + Prev/Next + Pause on hover)
  window.initHorizontalSlider = function (trackId, prevBtnId, nextBtnId, autoIntervalMs = 3400) {
    const track = document.getElementById(trackId);
    const prevBtn = document.getElementById(prevBtnId);
    const nextBtn = document.getElementById(nextBtnId);
    if (!track) return;

    const getStep = () => {
      const card = track.querySelector(".slider-card-item, .inst-slider-item");
      return card ? card.offsetWidth + 18 : 310;
    };

    const slideNext = () => {
      const maxScroll = track.scrollWidth - track.clientWidth - 8;
      if (track.scrollLeft >= maxScroll) {
        track.scrollTo({ left: 0, behavior: "smooth" });
      } else {
        track.scrollBy({ left: getStep(), behavior: "smooth" });
      }
    };

    const slidePrev = () => {
      if (track.scrollLeft <= 8) {
        track.scrollTo({ left: track.scrollWidth, behavior: "smooth" });
      } else {
        track.scrollBy({ left: -getStep(), behavior: "smooth" });
      }
    };

    let timer = setInterval(slideNext, autoIntervalMs);
    const resetAutoTimer = () => {
      clearInterval(timer);
      timer = setInterval(slideNext, autoIntervalMs);
    };

    if (prevBtn) {
      prevBtn.addEventListener("click", () => {
        slidePrev();
        resetAutoTimer();
      });
    }
    if (nextBtn) {
      nextBtn.addEventListener("click", () => {
        slideNext();
        resetAutoTimer();
      });
    }

    track.addEventListener("mouseenter", () => clearInterval(timer));
    track.addEventListener("mouseleave", resetAutoTimer);
  };

  // 6. GPU-Composited Marquee Helper + Offscreen Video Pause
  window.initContinuousMarquee = function (trackId, prevBtnId, nextBtnId) {
    const track = document.getElementById(trackId);
    const prevBtn = document.getElementById(prevBtnId);
    const nextBtn = document.getElementById(nextBtnId);
    if (!track || !track.parentElement) return;

    const viewport = track.parentElement;
    viewport.style.overflowX = "auto";
    viewport.style.scrollbarWidth = "none";

    const stepCard = () => {
      const card = track.querySelector(".sector-slider-item");
      return card ? card.offsetWidth + 20 : 340;
    };

    let resumeTimer = null;
    const pauseBriefly = () => {
      track.style.animationPlayState = "paused";
      clearTimeout(resumeTimer);
      resumeTimer = setTimeout(() => { track.style.animationPlayState = "running"; }, 1800);
    };

    if (prevBtn) {
      prevBtn.addEventListener("click", () => {
        pauseBriefly();
        const halfWidth = track.scrollWidth / 2;
        if (viewport.scrollLeft <= 8 && halfWidth > 0) {
          viewport.scrollLeft = halfWidth;
        }
        viewport.scrollBy({ left: -stepCard(), behavior: "smooth" });
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener("click", () => {
        pauseBriefly();
        const maxScroll = Math.max(0, viewport.scrollWidth - viewport.clientWidth - 8);
        if (viewport.scrollLeft >= maxScroll) {
          viewport.scrollTo({ left: 0, behavior: "smooth" });
        } else {
          viewport.scrollBy({ left: stepCard(), behavior: "smooth" });
        }
      });
    }
  };

  function formatVideoTime(sec) {
    if (!Number.isFinite(sec) || sec < 0) return "0:00";
    const total = Math.floor(sec);
    const m = Math.floor(total / 60);
    const s = total % 60;
    return `${m}:${String(s).padStart(2, "0")}`;
  }

  function initCustomVideoPlayers(rootEl = document) {
    const stages = rootEl.querySelectorAll(".marian-video-stage");
    stages.forEach((stage) => {
      const video = stage.querySelector("video");
      if (!video || stage.querySelector(".custom-video-controls")) return;

      video.removeAttribute("controls");
      video.volume = 0.8;

      const centerPlayBtn = document.createElement("button");
      centerPlayBtn.type = "button";
      centerPlayBtn.className = "vid-center-play";
      centerPlayBtn.setAttribute("aria-label", "Play Video");
      centerPlayBtn.innerHTML = '<i class="bi bi-play-fill"></i>';
      stage.appendChild(centerPlayBtn);

      const loaderEl = document.createElement("div");
      loaderEl.className = "vid-custom-loader";
      loaderEl.setAttribute("aria-live", "polite");
      loaderEl.innerHTML = `
        <span class="vid-loader-spinner" aria-hidden="true"></span>
        <span class="vid-loader-label">Loading video...</span>
      `;
      stage.appendChild(loaderEl);

      const bar = document.createElement("div");
      bar.className = "custom-video-controls";
      bar.innerHTML = `
        <div class="vid-seek-row">
          <div class="vid-seek-wrap">
            <div class="vid-seek-track">
              <div class="vid-seek-buffered"></div>
              <div class="vid-seek-fill"></div>
            </div>
            <input type="range" class="vid-seek-slider" min="0" max="1000" step="1" value="0" aria-label="Seek video timeline">
          </div>
          <span class="vid-time-display">0:00 / 0:00</span>
        </div>
        <div class="vid-ctrl-bar-bottom">
          <div class="vid-ctrl-group">
            <button type="button" class="vid-ctrl-btn is-primary" data-action="toggle-play" aria-label="Play or Pause Video">
              <i class="bi bi-play-fill"></i>
            </button>
            <button type="button" class="vid-ctrl-btn is-skip" data-action="skip-back" aria-label="Skip backward 10 seconds" title="Back 10s">
              <i class="bi bi-arrow-counterclockwise"></i><span>10s</span>
            </button>
            <button type="button" class="vid-ctrl-btn is-skip" data-action="skip-forward" aria-label="Skip forward 10 seconds" title="Forward 10s">
              <span>10s</span><i class="bi bi-arrow-clockwise"></i>
            </button>
          </div>
          <div class="vid-ctrl-group">
            <button type="button" class="vid-ctrl-btn" data-action="toggle-mute" aria-label="Mute or Unmute Video">
              <i class="bi bi-volume-up-fill"></i>
            </button>
            <input type="range" class="vid-volume-slider" min="0" max="1" step="0.05" value="0.8" aria-label="Volume control">
            <button type="button" class="vid-ctrl-btn" data-action="fullscreen" aria-label="Fullscreen Video" title="Fullscreen">
              <i class="bi bi-arrows-fullscreen"></i>
            </button>
          </div>
        </div>
      `;
      stage.appendChild(bar);

      const playBtn = bar.querySelector('[data-action="toggle-play"]');
      const playIcon = playBtn.querySelector("i");
      const skipBackBtn = bar.querySelector('[data-action="skip-back"]');
      const skipFwdBtn = bar.querySelector('[data-action="skip-forward"]');
      const muteBtn = bar.querySelector('[data-action="toggle-mute"]');
      const muteIcon = muteBtn.querySelector("i");
      const volSlider = bar.querySelector(".vid-volume-slider");
      const fsBtn = bar.querySelector('[data-action="fullscreen"]');
      const fsIcon = fsBtn.querySelector("i");
      const seekSlider = bar.querySelector(".vid-seek-slider");
      const seekFill = bar.querySelector(".vid-seek-fill");
      const seekBuffered = bar.querySelector(".vid-seek-buffered");
      const timeDisplay = bar.querySelector(".vid-time-display");

      let lastVolume = 0.8;
      let hideTimer = null;
      let isSeeking = false;

      function showControlsTemporarily() {
        stage.classList.add("controls-visible");
        clearTimeout(hideTimer);
        hideTimer = setTimeout(() => {
          if (!video.paused) {
            stage.classList.remove("controls-visible");
          }
        }, 3500);
      }

      function syncPlayUi() {
        const paused = video.paused;
        stage.classList.toggle("is-playing", !paused);
        playIcon.className = paused ? "bi bi-play-fill" : "bi bi-pause-fill";
      }

      function syncAudioUi() {
        const effectiveVol = video.muted ? 0 : video.volume;
        volSlider.value = String(effectiveVol);
        if (effectiveVol === 0) {
          muteIcon.className = "bi bi-volume-mute-fill";
        } else if (effectiveVol < 0.5) {
          muteIcon.className = "bi bi-volume-down-fill";
        } else {
          muteIcon.className = "bi bi-volume-up-fill";
        }
      }

      function syncTimelineUi() {
        const dur = video.duration;
        const cur = video.currentTime || 0;
        if (Number.isFinite(dur) && dur > 0) {
          if (!isSeeking) {
            const pct = Math.min(100, Math.max(0, (cur / dur) * 100));
            seekSlider.value = String(Math.round(pct * 10));
            seekFill.style.width = `${pct}%`;
          }
          if (video.buffered && video.buffered.length > 0) {
            const bufEnd = video.buffered.end(video.buffered.length - 1);
            const bufPct = Math.min(100, Math.max(0, (bufEnd / dur) * 100));
            seekBuffered.style.width = `${bufPct}%`;
          }
          timeDisplay.textContent = `${formatVideoTime(cur)} / ${formatVideoTime(dur)}`;
        } else {
          timeDisplay.textContent = `${formatVideoTime(cur)} / 0:00`;
        }
      }

      function pauseOtherVideos() {
        document.querySelectorAll(".marian-video-stage video").forEach((other) => {
          if (other !== video && !other.paused) {
            other.pause();
          }
        });
      }

      function setLoading(isLoading) {
        stage.classList.toggle("is-loading", isLoading);
      }

      function togglePlay() {
        if (video.paused) {
          pauseOtherVideos();
          if (video.readyState < 3) setLoading(true);
          video.play().then(() => {
            setLoading(false);
            showControlsTemporarily();
          }).catch(() => {
            setLoading(false);
          });
        } else {
          video.pause();
          stage.classList.add("controls-visible");
          clearTimeout(hideTimer);
        }
      }

      function skipSeconds(delta) {
        const dur = Number.isFinite(video.duration) ? video.duration : 0;
        const target = Math.max(0, dur > 0 ? Math.min(dur, (video.currentTime || 0) + delta) : (video.currentTime || 0) + delta);
        video.currentTime = target;
        syncTimelineUi();
        showControlsTemporarily();
      }

      centerPlayBtn.addEventListener("click", (e) => {
        e.stopPropagation();
        togglePlay();
      });

      playBtn.addEventListener("click", (e) => {
        e.stopPropagation();
        togglePlay();
      });

      skipBackBtn.addEventListener("click", (e) => {
        e.stopPropagation();
        skipSeconds(-10);
      });

      skipFwdBtn.addEventListener("click", (e) => {
        e.stopPropagation();
        skipSeconds(10);
      });

      seekSlider.addEventListener("input", (e) => {
        e.stopPropagation();
        isSeeking = true;
        const pct = parseFloat(seekSlider.value) / 10;
        seekFill.style.width = `${pct}%`;
        if (Number.isFinite(video.duration) && video.duration > 0) {
          const previewSec = (pct / 100) * video.duration;
          timeDisplay.textContent = `${formatVideoTime(previewSec)} / ${formatVideoTime(video.duration)}`;
        }
        showControlsTemporarily();
      });

      seekSlider.addEventListener("change", (e) => {
        e.stopPropagation();
        const pct = parseFloat(seekSlider.value) / 1000;
        if (Number.isFinite(video.duration) && video.duration > 0) {
          video.currentTime = pct * video.duration;
        }
        isSeeking = false;
        showControlsTemporarily();
      });

      video.addEventListener("click", (e) => {
        e.stopPropagation();
        togglePlay();
      });

      document.addEventListener("click", (e) => {
        if (!stage.contains(e.target) && !video.paused) {
          stage.classList.remove("controls-visible");
          clearTimeout(hideTimer);
        }
      });

      bar.addEventListener("click", (e) => {
        e.stopPropagation();
        showControlsTemporarily();
      });

      video.addEventListener("loadstart", () => {
        if (!video.paused) setLoading(true);
      });
      video.addEventListener("waiting", () => setLoading(true));
      video.addEventListener("seeking", () => {
        if (!video.paused) setLoading(true);
      });
      video.addEventListener("canplay", () => setLoading(false));
      video.addEventListener("playing", () => {
        setLoading(false);
        syncPlayUi();
      });
      video.addEventListener("seeked", () => setLoading(false));
      video.addEventListener("loadedmetadata", () => {
        if (video.videoHeight > video.videoWidth) {
          stage.classList.add("is-portrait");
          const card = stage.closest(".marian-video-card");
          if (card) card.classList.add("is-portrait");
        }
        syncTimelineUi();
      });
      video.addEventListener("timeupdate", syncTimelineUi);
      video.addEventListener("progress", syncTimelineUi);
      video.addEventListener("play", syncPlayUi);
      video.addEventListener("pause", () => {
        setLoading(false);
        syncPlayUi();
      });

      muteBtn.addEventListener("click", (e) => {
        e.stopPropagation();
        if (video.muted || video.volume === 0) {
          video.muted = false;
          video.volume = lastVolume > 0 ? lastVolume : 0.8;
        } else {
          lastVolume = video.volume;
          video.muted = true;
        }
        syncAudioUi();
        showControlsTemporarily();
      });

      volSlider.addEventListener("input", (e) => {
        e.stopPropagation();
        const val = parseFloat(volSlider.value);
        if (val <= 0) {
          video.muted = true;
          video.volume = 0;
        } else {
          video.muted = false;
          video.volume = val;
          lastVolume = val;
        }
        syncAudioUi();
        showControlsTemporarily();
      });

      fsBtn.addEventListener("click", (e) => {
        e.stopPropagation();
        if (document.fullscreenElement === stage) {
          document.exitFullscreen().catch(() => {});
        } else if (stage.requestFullscreen) {
          stage.requestFullscreen().catch(() => {});
        } else if (video.webkitEnterFullscreen) {
          video.webkitEnterFullscreen();
        }
        showControlsTemporarily();
      });

      document.addEventListener("fullscreenchange", () => {
        const isFs = document.fullscreenElement === stage;
        fsIcon.className = isFs ? "bi bi-fullscreen-exit" : "bi bi-arrows-fullscreen";
      });

      syncPlayUi();
      syncAudioUi();
      syncTimelineUi();
    });
  }

  function initSmartVideoPlayback() {
    const videos = document.querySelectorAll(".marian-video-stage video");
    if (!videos.length || !("IntersectionObserver" in window)) return;
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting && !entry.target.paused) {
            entry.target.pause();
          }
        });
      },
      { threshold: 0.1 }
    );
    videos.forEach((v) => observer.observe(v));
  }

  window.renderFieldVideos = function (containerId) {
    const root = document.getElementById(containerId);
    if (!root || !DATA.videoGroups) return;

    let activeGroup = "All";

    const render = () => {
      const visibleGroups = activeGroup === "All"
        ? DATA.videoGroups
        : DATA.videoGroups.filter((g) => g.id === activeGroup);

      const pillsHtml = `
        <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
          <button type="button" class="filter-pill ${activeGroup === "All" ? "active" : ""}" data-video-group="All">
            All Videos (${DATA.videoGroups.reduce((sum, g) => sum + g.videos.length, 0)})
          </button>
          ${DATA.videoGroups
            .map((g) => `
              <button type="button" class="filter-pill ${activeGroup === g.id ? "active" : ""}" data-video-group="${g.id}">
                <i class="bi ${g.icon} me-1"></i>${g.heading} (${g.videos.length})
              </button>
            `)
            .join("")}
        </div>
      `;

      const groupsHtml = visibleGroups
        .map((group) => `
          <div class="video-group-block mb-4">
            <div class="video-group-header">
              <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                  <span class="sector-icon-badge" style="width: 36px; height: 36px; font-size: 1rem;">
                    <i class="bi ${group.icon}"></i>
                  </span>
                  <h4 class="font-display fw-bold text-dark mb-0">${group.heading}</h4>
                </div>
                <p class="small text-secondary mb-0">${group.description}</p>
              </div>
              <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-2 fw-semibold">
                ${group.videos.length} Video${group.videos.length > 1 ? "s" : ""}
              </span>
            </div>
            <div class="row g-3 g-md-4 align-items-center">
              ${group.videos
                .map((vid) => `
                  <div class="col-md-6 ${group.videos.length >= 3 ? "col-xl-4" : ""}">
                    <div class="marian-video-card ${vid.portrait ? "is-portrait" : ""}">
                      <div class="marian-video-stage ${vid.portrait ? "is-portrait" : ""}">
                        <video playsinline loop preload="metadata">
                          <source src="${safeUrl(vid.src)}" type="video/mp4">
                          Your browser does not support HTML5 video.
                        </video>
                      </div>
                      <div class="marian-video-meta">
                        <div>
                          <div class="fw-bold text-dark small lh-sm">${vid.title}</div>
                          ${vid.desc ? `<div class="small text-muted mt-1" style="line-height: 1.5;">${escapeHtml(vid.desc)}</div>` : ""}
                        </div>
                        <span class="badge bg-light text-secondary border flex-shrink-0">${vid.tag}</span>
                      </div>
                    </div>
                  </div>
                `)
                .join("")}
            </div>
          </div>
        `)
        .join("");

      root.innerHTML = pillsHtml + groupsHtml;

      root.querySelectorAll("[data-video-group]").forEach((btn) => {
        btn.addEventListener("click", () => {
          activeGroup = btn.getAttribute("data-video-group");
          render();
        });
      });

      initCustomVideoPlayers(root);
      initSmartVideoPlayback();
    };

    render();
  };

  // Call Number Selection Pop-up Modal
  function renderCallPickerModal() {
    if (document.getElementById("marianCallModal")) return;
    const callOptions = [
      {
        display: DATA.company.phones[0],
        tel: "+919370707073",
        label: "Primary Mobile • Technical Desk",
        badge: "Primary"
      },
      {
        display: DATA.company.phones[1],
        tel: "+919370633321",
        label: "Mobile • Sales & Service Support",
        badge: "Mobile"
      },
      {
        display: DATA.company.phones[2],
        tel: "+918608600565",
        label: "Mobile • Project & Site Desk",
        badge: "Mobile"
      }
    ];

    const rowsHtml = callOptions
      .map((opt, i) => `
        <a href="tel:${opt.tel}" class="d-flex align-items-center justify-content-between gap-3 p-3 rounded-4 border text-decoration-none bg-light industrial-card">
          <div class="d-flex align-items-center gap-3">
            <div class="sector-icon-badge" style="width: 44px; height: 44px; font-size: 1.15rem;">
              <i class="bi bi-telephone-fill"></i>
            </div>
            <div>
              <div class="fw-bold text-dark fs-5 lh-sm">${opt.display}</div>
              <div class="small text-secondary">${opt.label}</div>
            </div>
          </div>
          <span class="badge ${i === 0 ? "bg-danger" : "bg-dark"} rounded-pill px-3 py-2">
            <i class="bi bi-telephone-outbound me-1"></i>Call
          </span>
        </a>
      `)
      .join("");

    const wrapper = document.createElement("div");
    wrapper.innerHTML = `
      <div class="modal fade" id="marianCallModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">
            <div class="modal-header border-0 text-white px-4 py-3" style="background: linear-gradient(120deg, #c81e1e 0%, #14161a 100%);">
              <div>
                <h5 class="modal-title font-display fw-bold mb-0">
                  <i class="bi bi-telephone-outbound-fill me-2"></i>Which Number Would You Like to Call?
                </h5>
                <div class="small text-white text-opacity-75">Marian Gas Parts &amp; Solutions — Nagpur</div>
              </div>
              <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-white">
              <div class="d-flex flex-column gap-3">
                ${rowsHtml}
              </div>
            </div>
          </div>
        </div>
      </div>
    `;
    document.body.appendChild(wrapper);
  }

  window.openMarianCallPicker = function () {
    renderCallPickerModal();
    const widget = document.getElementById("stickyContactWidget");
    if (widget && widget.classList.contains("open")) {
      const fabBtn = document.getElementById("fabToggleBtn");
      if (fabBtn) fabBtn.click();
    }
    const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById("marianCallModal"));
    modal.show();
  };

  document.addEventListener("click", (e) => {
    const trigger = e.target.closest('[data-call-picker="true"]');
    if (trigger) {
      e.preventDefault();
      window.openMarianCallPicker();
      return;
    }

    const chip = e.target.closest("[data-subject-target]");
    if (chip) {
      const targetId = chip.getAttribute("data-subject-target");
      const input = document.getElementById(targetId);
      if (input) {
        input.value = chip.textContent.trim();
        input.focus();
      }
      const group = chip.closest(".subject-chip-row");
      if (group) {
        group.querySelectorAll(".subject-chip").forEach((c) => c.classList.remove("active"));
      }
      chip.classList.add("active");
    }
  });

  document.addEventListener("DOMContentLoaded", () => {
    renderNavbar();
    renderFooter();
    renderStickyContact();
    renderSharedModal();
    renderCallPickerModal();
    initCustomVideoPlayers();
    initSmartVideoPlayback();
  });
})();
