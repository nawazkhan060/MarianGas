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
                    <div class="small fw-semibold text-danger mb-2 mb-sm-3" id="previewModalSubtag">Industrial Grade Component</div>
                    <p class="text-secondary small mb-3" id="previewModalDesc" style="line-height: 1.65;">
                      Engineered and supplied with technical guidance by Marian Gas Parts &amp; Solutions.
                    </p>

                    <div class="d-flex flex-column gap-2 mb-3 mb-sm-4">
                      <div class="preview-feature-row">
                        <i class="bi bi-shield-check text-danger fs-5 lh-1"></i>
                        <div class="small">
                          <div class="fw-bold text-dark">25+ Years Technical Guidance</div>
                          <div class="text-muted">Proper sizing, pressure matching &amp; installation support.</div>
                        </div>
                      </div>
                      <div class="preview-feature-row">
                        <i class="bi bi-building-check text-danger fs-5 lh-1"></i>
                        <div class="small">
                          <div class="fw-bold text-dark">Proven Across 2,800+ Sites</div>
                          <div class="text-muted">Ready spares &amp; turnkey pipeline commissioning available.</div>
                        </div>
                      </div>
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
                        <a href="contact.html" class="btn-outline-brand w-100 py-2.5 small">
                          <i class="bi bi-envelope-fill"></i> Enquiry Form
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
  }

  function populatePreviewModal(item) {
    document.getElementById("previewModalTitle").textContent = item.title;
    document.getElementById("previewModalTag").textContent = item.tag || "Marian Gas";
    document.getElementById("previewModalSubtag").textContent = item.subtag || "Industrial & Commercial Grade";
    const imgEl = document.getElementById("previewModalImg");
    imgEl.src = safeUrl(item.image);
    imgEl.alt = item.title;
    document.getElementById("previewModalDesc").textContent =
      item.desc || "Supplied and supported by Marian Gas Parts & Solutions with 25+ years of industrial gas engineering expertise and complete technical guidance.";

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
        title: p.name,
        tag: p.category,
        subtag: p.tag || "Industrial Gas Component",
        image: p.image,
        desc: "Precision-engineered component supplied by Marian Gas Parts & Solutions with full technical sizing and pipeline compatibility support."
      }));
      modalCurrentIndex = prodMatchIdx;
    } else if (instMatchIdx >= 0) {
      modalItemsList = DATA.installations.map((i) => ({
        title: i.title,
        tag: i.sector,
        subtag: i.location,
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

  function initCustomVideoPlayers() {
    const screens = document.querySelectorAll(".tablet-screen, .phone-screen");
    screens.forEach((screen) => {
      const video = screen.querySelector("video");
      if (!video || screen.querySelector(".custom-video-controls")) return;

      video.removeAttribute("controls");
      video.volume = 0.7;

      const bar = document.createElement("div");
      bar.className = "custom-video-controls";
      bar.innerHTML = `
        <div class="vid-ctrl-group">
          <button type="button" class="vid-ctrl-btn is-primary" data-action="toggle-play" aria-label="Play or Pause Video">
            <i class="bi bi-pause-fill"></i>
          </button>
          <span class="text-white small fw-semibold d-none d-sm-inline" style="font-size: 0.75rem;">Field Video</span>
        </div>
        <div class="vid-ctrl-group">
          <button type="button" class="vid-ctrl-btn" data-action="toggle-mute" aria-label="Mute or Unmute Video">
            <i class="bi bi-volume-mute-fill"></i>
          </button>
          <input type="range" class="vid-volume-slider" min="0" max="1" step="0.05" value="0" aria-label="Volume control">
        </div>
      `;
      screen.appendChild(bar);

      const playBtn = bar.querySelector('[data-action="toggle-play"]');
      const playIcon = playBtn.querySelector("i");
      const muteBtn = bar.querySelector('[data-action="toggle-mute"]');
      const muteIcon = muteBtn.querySelector("i");
      const volSlider = bar.querySelector(".vid-volume-slider");

      let lastVolume = 0.7;
      let userPaused = false;
      let hideTimer = null;

      function showControlsTemporarily() {
        screen.classList.add("controls-visible");
        clearTimeout(hideTimer);
        hideTimer = setTimeout(() => {
          if (!video.paused) {
            screen.classList.remove("controls-visible");
          }
        }, 4000);
      }

      function syncPlayUi() {
        playIcon.className = video.paused ? "bi bi-play-fill" : "bi bi-pause-fill";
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

      function togglePlay() {
        if (video.paused) {
          userPaused = false;
          video.play().catch(() => {});
          showControlsTemporarily();
        } else {
          userPaused = true;
          video.pause();
          screen.classList.add("controls-visible");
          clearTimeout(hideTimer);
        }
      }

      playBtn.addEventListener("click", (e) => {
        e.stopPropagation();
        togglePlay();
      });

      video.addEventListener("click", (e) => {
        e.stopPropagation();
        if (screen.classList.contains("controls-visible")) {
          screen.classList.remove("controls-visible");
          clearTimeout(hideTimer);
        } else {
          showControlsTemporarily();
        }
      });

      document.addEventListener("click", (e) => {
        if (!screen.contains(e.target) && !video.paused) {
          screen.classList.remove("controls-visible");
          clearTimeout(hideTimer);
        }
      });

      bar.addEventListener("click", (e) => {
        e.stopPropagation();
        showControlsTemporarily();
      });

      video.addEventListener("play", syncPlayUi);
      video.addEventListener("pause", syncPlayUi);

      muteBtn.addEventListener("click", (e) => {
        e.stopPropagation();
        if (video.muted || video.volume === 0) {
          video.muted = false;
          video.volume = lastVolume > 0 ? lastVolume : 0.7;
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

      video._userPausedCheck = () => userPaused;
      syncPlayUi();
      syncAudioUi();
    });
  }

  function initSmartVideoPlayback() {
    const videos = document.querySelectorAll("video[autoplay]");
    if (!videos.length || !("IntersectionObserver" in window)) return;
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          const vid = entry.target;
          if (entry.isIntersecting) {
            if (!vid._userPausedCheck || !vid._userPausedCheck()) {
              vid.play().catch(() => {});
            }
          } else {
            vid.pause();
          }
        });
      },
      { threshold: 0.15 }
    );
    videos.forEach((v) => observer.observe(v));
  }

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
