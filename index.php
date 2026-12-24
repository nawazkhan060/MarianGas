<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Marian Gas Parts &amp; Solutions | Industrial &amp; Commercial Gas Engineering</title>
  <meta name="description"
    content="Marian Gas Parts & Solutions, founded by Mr. Marian. P. Francis, brings over 25 years of expertise and 2,800+ successful LPG & industrial gas installations.">

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
    rel="stylesheet">

  <!-- Bootstrap 5 & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      corePlugins: { preflight: false, visibility: false, container: false },
      theme: {
        extend: {
          colors: {
            brandRed: '#c81e1e',
            brandDark: '#14161a'
          }
        }
      }
    };
  </script>

  <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body class="d-flex flex-column min-vh-100">

  <!-- 1. Navbar -->
  <header id="site-header"></header>

  <!-- 2. Hero Carousel Slider (3 Installation Images — Minimal Text & Light Overlay) -->
  <section class="hero-carousel-wrapper" aria-label="Featured Installations">
    <div id="heroInstallationsCarousel" class="carousel slide carousel-fade" data-bs-interval="4500">
      <div class="carousel-indicators mb-2">
        <button type="button" data-bs-target="#heroInstallationsCarousel" data-bs-slide-to="0" class="active"
          aria-current="true" aria-label="Installation Slide 1"></button>
        <button type="button" data-bs-target="#heroInstallationsCarousel" data-bs-slide-to="1"
          aria-label="Installation Slide 2"></button>
        <button type="button" data-bs-target="#heroInstallationsCarousel" data-bs-slide-to="2"
          aria-label="Installation Slide 3"></button>
        <button type="button" data-bs-target="#heroInstallationsCarousel" data-bs-slide-to="3"
          aria-label="Installation Slide 4"></button>
      </div>

      <div class="carousel-inner" id="heroCarouselInner"></div>

      <button class="carousel-control-prev" type="button" data-bs-target="#heroInstallationsCarousel"
        data-bs-slide="prev" aria-label="Previous slide">
        <span class="carousel-control-prev-icon bg-dark bg-opacity-50 rounded-circle p-3" aria-hidden="true"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#heroInstallationsCarousel"
        data-bs-slide="next" aria-label="Next slide">
        <span class="carousel-control-next-icon bg-dark bg-opacity-50 rounded-circle p-3" aria-hidden="true"></span>
      </button>
    </div>

    <!-- Clean Trust Metrics Strip -->
    <div class="bg-white border-bottom py-3 py-md-4 shadow-sm">
      <div class="container">
        <div class="row g-2 g-md-3 text-center text-sm-start align-items-stretch">
          <div class="col-6 col-lg-3">
            <div
              class="d-flex flex-column flex-sm-row align-items-center justify-content-center justify-content-sm-start gap-2 gap-sm-3 p-2 p-sm-3 rounded-3 bg-light bg-opacity-75 h-100">
              <div class="sector-icon-badge"><i class="bi bi-award-fill"></i></div>
              <div>
                <div class="fs-5 fs-md-4 fw-bold font-display text-dark lh-1">25+ Years</div>
                <div class="small text-secondary mt-1">Industrial Experience</div>
              </div>
            </div>
          </div>
          <div class="col-6 col-lg-3">
            <div
              class="d-flex flex-column flex-sm-row align-items-center justify-content-center justify-content-sm-start gap-2 gap-sm-3 p-2 p-sm-3 rounded-3 bg-light bg-opacity-75 h-100">
              <div class="sector-icon-badge"><i class="bi bi-building-check"></i></div>
              <div>
                <div class="fs-5 fs-md-4 fw-bold font-display text-dark lh-1">2,800+</div>
                <div class="small text-secondary mt-1">Successful Installations</div>
              </div>
            </div>
          </div>
          <div class="col-6 col-lg-3">
            <div
              class="d-flex flex-column flex-sm-row align-items-center justify-content-center justify-content-sm-start gap-2 gap-sm-3 p-2 p-sm-3 rounded-3 bg-light bg-opacity-75 h-100">
              <div class="sector-icon-badge"><i class="bi bi-fuel-pump-fill"></i></div>
              <div>
                <div class="fs-5 fs-md-4 fw-bold font-display text-dark lh-1">Multi-Gas</div>
                <div class="small text-secondary mt-1">Solutions: LPG, O₂, N₂, Air</div>
              </div>
            </div>
          </div>
          <div class="col-6 col-lg-3">
            <div
              class="d-flex flex-column flex-sm-row align-items-center justify-content-center justify-content-sm-start gap-2 gap-sm-3 p-2 p-sm-3 rounded-3 bg-light bg-opacity-75 h-100">
              <div class="sector-icon-badge"><i class="bi bi-shield-fill-check"></i></div>
              <div>
                <div class="fs-5 fs-md-4 fw-bold font-display text-dark lh-1">Turnkey Work</div>
                <div class="small text-secondary mt-1">Complete project execution from initial planning to handover of a
                  fully operational system</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 3. About Us Section (with Big Cropped Brand Logo) -->
  <section id="about" class="py-5 bg-white">
    <div class="container py-lg-4">
      <div class="row g-5 align-items-center">
        <div class="col-lg-6">
          <span class="section-eyebrow mb-2">About Us</span>
          <h2 class="section-title display-6 mb-3">
            Where Industrial Expertise Meets Dependable Solutions.
          </h2>
          <div class="text-secondary d-flex flex-column gap-3" style="line-height: 1.75; font-size: 1.0125rem;">
            <p class="mb-0">
              Founded by <strong class="text-dark">Mr. Marian. P. Francis</strong>, <strong class="text-dark">Marian Gas
                Parts &amp; Solutions</strong> brings over <strong class="text-dark">25 years of specialized
                experience</strong> in gas engineering systems, covering LPG, Oxygen, Nitrogen and Compressed Air. We
              provide dependable, customized solutions to a diverse range of industrial, commercial and educational
              Establishments.
            </p>
            <p class="mb-0">
              Our approach combines sound engineering knowledge with practical site experience. From understanding
              project requirements through detailed site surveys and system design to BOQ preparation, supply,
              installation, testing, commissioning and periodic maintenance, we offer comprehensive, end-to-end
              solutions with a focus on quality, safety and operational reliability.
            </p>
            <p class="mb-0">
              With over <strong class="text-danger">2,800 successful Gas Installations</strong>
              in Maharashtra, Chhattisgarh and Madhya Pradesh, Mr. Marian Francis believes that true success lies not
              just in completing projects, but in earning the trust and confidence of every customer. His commitment is
              to understand the unique needs of each project and deliver customized, economical and dependable solutions
              backed by quality products, precision engineering, safety and dedicated after-sales service. Above all, he
              values lasting relationships over one-time business, striving to be a trusted partner whom customers can
              rely on with confidence, today and in the years to come.
            </p>
          </div>
          <div class="d-flex flex-wrap gap-3 mt-4">
            <a href="about.php" class="btn-brand px-4 py-2.5">
              Read Our Story <i class="bi bi-arrow-right"></i>
            </a>
            <a href="#contact" class="btn-outline-brand px-4 py-2.5">
              Schedule Site Visit
            </a>
          </div>
        </div>

        <div class="col-lg-6">
          <!-- Big Brand Logo Showcase -->
          <div class="industrial-card p-4 p-md-5 mb-3 text-center bg-white border"
            style="border-top: 4px solid #c81e1e;">
            <div class="about-logo-box">
              <img src="logo.png" alt="Marian Gas Parts & Solutions">
            </div>
            <div class="small text-secondary fw-semibold mt-2">
              <span class="text-danger fw-bold">25+ Years</span> of Trusted LPG &amp; Industrial Gas Engineering
            </div>
          </div>
          <div class="row g-3">
            <div class="col-sm-6">
              <div class="industrial-card p-3 p-md-4 h-100 bg-light border-0">
                <div class="rounded-3 bg-danger text-white d-inline-flex p-2 mb-2 fs-5">
                  <i class="bi bi-tools"></i>
                </div>
                <h6 class="fw-bold mb-1">Specialised Components</h6>
                <p class="small text-secondary mb-0">Manifolds, vaporizers, gas trains, regulators, valves, burners
                  &amp; safety sensors.</p>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="industrial-card p-3 p-md-4 h-100 bg-light border-0">
                <div class="rounded-3 bg-dark text-white d-inline-flex p-2 mb-2 fs-5">
                  <i class="bi bi-diagram-3-fill"></i>
                </div>
                <h6 class="fw-bold mb-1">Turnkey Pipelines</h6>
                <p class="small text-secondary mb-0">LPG, industrial gas &amp; domestic gas pipelines in copper, SS
                  &amp; MS with pressure testing.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 4. Founder Section -->
  <section id="founder" class="py-5" style="background-color: #f8fafc;">
    <div class="container py-lg-4">
      <div class="rounded-4 overflow-hidden bg-white founder-glow-card">
        <div class="row g-0 align-items-center">
          <div class="col-lg-5 p-4 p-lg-5 d-flex flex-column align-items-center justify-content-center text-center"
            style="background: radial-gradient(circle at center, rgba(200,30,30,0.06) 0%, #f8fafc 75%);">
            <div class="p-2 rounded-circle bg-white founder-avatar-glow">
              <img src="founder.jpeg" alt="Mr. Marian. P. Francis - Founder, Marian Gas Parts & Solutions"
                class="rounded-circle object-cover d-block"
                style="width: clamp(220px, 24vw, 290px); height: clamp(220px, 24vw, 290px); object-position: top center;">
            </div>
            <div class="mt-3">
              <div class="fw-bold fs-5 text-dark">Mr. Marian. P. Francis (Founder)</div>
              <div class="small text-danger fw-semibold">Gas System Solution Provider</div>
            </div>
          </div>
          <div class="col-lg-7 p-4 p-lg-5">
            <span class="section-eyebrow mb-2">Leadership &amp; Legacy</span>
            <h2 class="section-title h1 mb-3">Meet Our Founder — Mr. Marian. P. Francis</h2>
            <blockquote class="border-start border-danger border-4 ps-3 my-3 text-dark fw-medium fst-italic"
              style="font-size: 1.05rem;">
              "Choosing the right technical partner means having complete confidence in the systems you depend on."
            </blockquote>
            <p class="text-secondary mb-4" style="line-height: 1.75;">
              With over <strong class="text-dark">25 years of experience</strong> in the field of LPG, Oxygen, Nitrogen
              and Compressed Air systems, Mr. Marian Francis has personally guided more than <strong
                class="text-dark">2,800 industrial and commercial installations</strong>.
            </p>
            <a href="about.php#founder-profile" class="btn-outline-brand px-4 py-2">
              More About Leadership <i class="bi bi-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 5. Continuous 2-Second Products Carousel Slider -->
  <section id="products" class="py-5 bg-white">
    <div class="container py-lg-3">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
        <div>
          <span class="section-eyebrow mb-2">Gas Parts & Equipments</span>
          <h2 class="section-title display-6 mb-1">Products We Supply</h2>
          <p class="text-secondary mb-0">Industrial-grade Manifolds, Vaporizers, Regulators, Valves, Flame Arrestors,
            Burners
            &amp; Flow Meters Etc.</p>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
          <button class="slider-nav-btn" id="prodPrevBtn" type="button" aria-label="Previous products">
            <i class="bi bi-chevron-left"></i>
          </button>
          <button class="slider-nav-btn" id="prodNextBtn" type="button" aria-label="Next products">
            <i class="bi bi-chevron-right"></i>
          </button>
          <a href="products.php" class="btn-brand px-3 py-2 text-nowrap">
            View All Products <i class="bi bi-grid-3x3-gap-fill"></i>
          </a>
        </div>
      </div>

      <!-- Continuous 2s Auto-Sliding Product Carousel (Centered on Mobile) -->
      <div class="slider-viewport">
        <div class="slider-track" id="homeProductsTrack"></div>
      </div>
    </div>
  </section>

  <!-- 6. Categorized Field Commissioning Videos Showcase -->
  <section id="videos" class="py-5" style="background-color: #f8fafc;">
    <div class="container py-lg-3">
      <div class="text-center mb-4 mb-lg-5">
        <span class="section-eyebrow mb-2">Live Engineering Action</span>
        <h2 class="section-title display-6 mb-2">Field Commissioning Videos</h2>
        <p class="text-secondary mb-0 mx-auto" style="max-width: 640px;">
          Explore Copper Pipelines, LPG Installations, Oxygen Pipelines, and specialised BMS &amp; Burner demonstrations operating across real industrial sites.
        </p>
      </div>

      <div id="homeFieldVideosRoot"></div>
    </div>
  </section>

  <!-- 7. Installations Section (Light Theme — 3 Big Images at a Time, Zero Text Clutter) -->
  <section id="installations" class="py-5 bg-white border-top">
    <div class="container py-lg-3">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
        <div>
          <span class="section-eyebrow mb-2">Field Proven Engineering</span>
          <h2 class="section-title display-6 mb-1">Our Successful Installations</h2>
          <p class="text-secondary mb-0">2,800+ turnkey industrial &amp; commercial gas installations commissioned
            across India.</p>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
          <button class="slider-nav-btn" id="instPrevBtn" type="button" aria-label="Previous installations">
            <i class="bi bi-chevron-left"></i>
          </button>
          <button class="slider-nav-btn" id="instNextBtn" type="button" aria-label="Next installations">
            <i class="bi bi-chevron-right"></i>
          </button>
          <a href="installations.php" class="btn-brand px-3 py-2 text-nowrap">
            All Installations <i class="bi bi-images"></i>
          </a>
        </div>
      </div>

      <!-- Big 3-up Installation Image Slider (No text clutter) -->
      <div class="slider-viewport">
        <div class="slider-track" id="homeInstallationsTrack"></div>
      </div>
    </div>
  </section>

  <!-- 8. Industries & Sectors We Serve (Continuous Running Carousel — Light Theme) -->
  <section id="sectors" class="py-5 light-sectors-section border-top">
    <div class="container py-lg-4">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
        <div>
          <span class="section-eyebrow mb-2">Cross-Industry Expertise</span>
          <h2 class="section-title display-6 mb-1">Industries &amp; Sectors We Serve</h2>
          <p class="text-secondary mb-0" style="max-width: 620px;">
            Tailored LPG, Oxygen, Nitrogen &amp; Compressed Air systems trusted across 17 specialized sectors.
          </p>
        </div>
        <div class="d-flex align-items-center gap-2">
          <button class="slider-nav-btn" id="sectPrevBtn" type="button" aria-label="Previous sector">
            <i class="bi bi-chevron-left"></i>
          </button>
          <button class="slider-nav-btn" id="sectNextBtn" type="button" aria-label="Next sector">
            <i class="bi bi-chevron-right"></i>
          </button>
        </div>
      </div>

      <div class="slider-viewport">
        <div class="sectors-continuous-track" id="homeSectorsTrack"></div>
      </div>
    </div>
  </section>

  <!-- 9. Contact Us Section + Inquiry Approval + Google Map (Light Theme with contact.png) -->
  <section id="contact" class="py-5 bg-white border-top">
    <div class="container py-lg-4">
      <div class="text-center mb-5">
        <span class="section-eyebrow mb-2">Get In Touch</span>
        <h2 class="section-title display-6 mb-2">Contact Us for Project Inquiry</h2>
        <p class="text-secondary mx-auto mb-0" style="max-width: 640px;">
          Submit your requirement to get instant quotation from our Technical Team
        </p>
      </div>

      <div class="row g-4 g-lg-5 align-items-center">
        <!-- Left: contact.png Illustration + Office Info -->
        <div class="col-lg-5 text-center text-lg-start">
          <div class="p-3 p-md-4 rounded-4 bg-light border mb-4 text-center">
            <img src="contact.png" alt="Contact Marian Gas Parts & Solutions Support" class="img-fluid mx-auto"
              style="max-height: 320px; object-fit: contain;">
          </div>
          <div class="d-flex flex-column gap-2 small text-secondary">
            <div><i class="bi bi-geo-alt-fill text-danger me-2"></i><strong class="text-dark">Address:</strong> <a
                href="https://maps.app.goo.gl/ZNeXJiB9wAdpqo8M6" target="_blank" rel="noopener"
                class="text-secondary text-decoration-none">FA-01, 1st Floor, Parashar Avenue, P.K. Salve Marg, Direct
                Road, Mohan Nagar, Nagpur - 440001. Maharashtra</a></div>
            <div><i class="bi bi-telephone-fill text-danger me-2"></i><strong class="text-dark">Phone:</strong> <a
                href="tel:+919370707073" class="text-danger fw-bold text-decoration-none">9370707073</a>, <a
                href="tel:+919370633321" class="text-dark text-decoration-none fw-semibold">9370633321</a>, <a
                href="tel:+918608600565" class="text-dark text-decoration-none fw-semibold">8608600565</a></div>
            <div><i class="bi bi-envelope-fill text-danger me-2"></i><strong class="text-dark">Email:</strong> <a
                href="mailto:marianfrancis15@gmail.com"
                class="text-dark text-decoration-none">marianfrancis15@gmail.com</a></div>
          </div>
        </div>

        <!-- Right: Name, Email, Phone No, Custom Subject, Query & Submit Approval -->
        <div class="col-lg-7">
          <div class="inquiry-card-shell p-4 p-lg-5">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-1">
              <span class="section-eyebrow">Direct Inquiry</span>
              <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-1.5 fw-semibold small">Fast
                Technical Response</span>
            </div>
            <h4 class="font-display fw-bold mb-1">Send Your Requirement</h4>
            <p class="small text-secondary mb-4">Choose a quick subject below or write your own, then submit for review
              &amp; approval.</p>

            <form id="homeContactForm" class="row g-3" novalidate>
              <div class="col-md-6">
                <label class="form-label small fw-semibold text-dark" for="homeName">Full Name *</label>
                <div class="inquiry-field-box">
                  <i class="bi bi-person inquiry-field-icon"></i>
                  <input type="text" class="form-control" id="homeName" placeholder="Enter your name" required>
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold text-dark" for="homeEmail">Email Address *</label>
                <div class="inquiry-field-box">
                  <i class="bi bi-envelope inquiry-field-icon"></i>
                  <input type="email" class="form-control" id="homeEmail" placeholder="you@company.com" required>
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold text-dark" for="homePhone">Phone / WhatsApp Number *</label>
                <div class="inquiry-field-box">
                  <i class="bi bi-telephone inquiry-field-icon"></i>
                  <input type="tel" class="form-control" id="homePhone" placeholder="+91 98XXXXXXXX" required>
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold text-dark" for="homeSubject">Subject *</label>
                <div class="inquiry-field-box">
                  <i class="bi bi-tag inquiry-field-icon"></i>
                  <input type="text" class="form-control" id="homeSubject" placeholder="Type your own subject..."
                    required>
                </div>
              </div>
              <div class="col-12">
                <div class="small text-muted mb-1.5" style="font-size: 0.75rem;">Quick Select Subject (or type your own
                  above):</div>
                <div class="subject-chip-row">
                  <button type="button" class="subject-chip" data-subject-target="homeSubject">LPG Vaporizer</button>
                  <button type="button" class="subject-chip" data-subject-target="homeSubject">Pipeline
                    Installation</button>
                  <button type="button" class="subject-chip" data-subject-target="homeSubject">Burner
                    Conversion</button>
                  <button type="button" class="subject-chip" data-subject-target="homeSubject">O₂ / N₂ Manifold</button>
                  <button type="button" class="subject-chip" data-subject-target="homeSubject">Valves &amp;
                    Regulators</button>
                  <button type="button" class="subject-chip" data-subject-target="homeSubject">Maintenance /
                    AMC</button>
                </div>
              </div>
              <div class="col-12">
                <label class="form-label small fw-semibold text-dark" for="homeQuery">Your Query / Project Details
                  *</label>
                <div class="inquiry-field-box is-textarea">
                  <i class="bi bi-chat-left-text inquiry-field-icon mt-2"></i>
                  <textarea class="form-control" id="homeQuery" rows="4"
                    placeholder="Describe required gas parts, vaporizer, burner conversion, or pipeline installation..."
                    required></textarea>
                </div>
              </div>
              <div class="col-12 pt-2">
                <button type="submit" class="btn-brand w-100 py-3 fs-6 rounded-3">
                  <i class="bi bi-check-circle-fill"></i> Submit for Approval
                </button>
              </div>
            </form>

            <!-- Approval Confirmation Panel -->
            <div id="homeApprovalBox" class="alert alert-success border-success mt-4 d-none rounded-4 p-4 mb-0">
              <div class="d-flex align-items-start gap-3">
                <i class="bi bi-patch-check-fill fs-3 text-success"></i>
                <div class="flex-grow-1">
                  <h6 class="fw-bold mb-1">Inquiry Submitted &amp; Approved for Dispatch!</h6>
                  <p class="small mb-3" id="homeApprovalSummary"></p>
                  <div class="d-flex flex-wrap gap-2">
                    <a id="homeApprovalWa" href="#" target="_blank" rel="noopener"
                      class="btn btn-sm btn-success fw-semibold px-3 py-2">
                      <i class="bi bi-whatsapp me-1"></i> Send Instantly via WhatsApp
                    </a>
                    <a id="homeApprovalMail" href="#" class="btn btn-sm btn-outline-dark fw-semibold px-3 py-2">
                      <i class="bi bi-envelope-fill me-1"></i> Send via Email
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Embedded Google Map on Index Page -->
      <div class="mt-5 rounded-4 overflow-hidden border shadow-sm bg-white">
        <div
          class="px-4 py-3 border-bottom d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 bg-light">
          <div class="small">
            <i class="bi bi-pin-map-fill text-danger me-1"></i>
            <strong class="text-dark">Parashar Avenue, Mohan Nagar, Nagpur - 440001</strong>
            <span class="text-secondary ms-1">Maharashtra</span>
          </div>
          <a href="https://maps.app.goo.gl/ZNeXJiB9wAdpqo8M6" target="_blank" rel="noopener"
            class="btn btn-sm btn-outline-brand px-3 py-1">
            Open in Google Maps <i class="bi bi-box-arrow-up-right ms-1"></i>
          </a>
        </div>
        <iframe title="Marian Gas Parts & Solutions Nagpur Location"
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3720.9450225548094!2d79.08400267432178!3d21.154586080526073!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bd4c150b6aeafc3%3A0x90c7415c203d9607!2sMarian%20Gas%20Parts%20%26%20Solutions!5e0!3m2!1sen!2sin!4v1797747506228!5m2!1sen!2sin"
          class="responsive-map-frame" allowfullscreen="" loading="lazy"
          referrerpolicy="strict-origin-when-cross-origin">
        </iframe>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <div id="site-footer" class="mt-auto"></div>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <?php require_once __DIR__ . '/includes/catalog.php'; catalog_script(); ?>
  <script src="assets/js/main.js"></script>
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const DATA = window.MARIAN_DATA;
      const safe = window.marianSafeUrl;

      // 1. Minimal 3-Slide Hero Carousel (Buttons only, zero overlay text)
      const heroInner = document.getElementById("heroCarouselInner");
      heroInner.innerHTML = DATA.heroSlides
        .map((slide, idx) => `
          <div class="carousel-item hero-slide-item ${idx === 0 ? "active" : ""}">
            <img src="${safe(slide.image)}" class="hero-slide-bg" alt="" aria-hidden="true">
            <img src="${safe(slide.image)}" class="hero-slide-img" alt="${window.marianEsc(slide.title)}">
            <div class="hero-overlay">
              <div class="container">
                <div class="d-flex flex-wrap gap-2">
                  <a href="#contact" class="btn-brand px-4 py-2.5">Request Quote <i class="bi bi-arrow-right"></i></a>
                  <a href="contact.php" class="btn btn-light text-dark fw-semibold px-4 py-2.5 rounded-3">Contact Us</a>
                </div>
              </div>
            </div>
          </div>
        `)
        .join("");

      const heroCarouselEl = document.getElementById("heroInstallationsCarousel");
      if (heroCarouselEl && window.bootstrap && window.bootstrap.Carousel) {
        const heroCarousel = window.bootstrap.Carousel.getOrCreateInstance(heroCarouselEl, {
          interval: 4500,
          ride: "carousel",
          wrap: true,
          touch: true
        });
        heroCarousel.cycle();
      }

      // 2. Continuous 2-Second Products Carousel Slider
      const prodTrack = document.getElementById("homeProductsTrack");
      const sliderProducts = [
        ...DATA.products.filter((p) => p.featured),
        ...DATA.products.filter((p) => !p.featured).slice(0, 14)
      ];
      prodTrack.innerHTML = sliderProducts
        .map((p) => `
          <div class="slider-card-item">
            <div class="industrial-card h-100 d-flex flex-column">
              <div class="product-img-frame" style="cursor:pointer;" onclick="openMarianPreview({image: '${p.image}'})">
                <img src="${safe(p.image)}" alt="${window.marianEsc(p.name)}" loading="lazy" decoding="async">
                <span class="position-absolute top-0 start-0 m-2 badge bg-dark bg-opacity-75">${window.marianEsc(p.category)}</span>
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
        `)
        .join("");

      // 3. Big 3-at-a-time Installation Image Slider (Zero text clutter)
      const instTrack = document.getElementById("homeInstallationsTrack");
      instTrack.innerHTML = DATA.installations
        .map((inst) => `
          <div class="inst-slider-item">
            <div class="inst-photo-card" onclick="openMarianPreview({image: '${inst.image}'})">
              <img src="${safe(inst.image)}" alt="${window.marianEsc(inst.title)}" loading="lazy" decoding="async">
              <div class="product-inspect-overlay"><span class="product-inspect-pill"><i class="bi bi-arrows-fullscreen"></i> View</span></div>
            </div>
          </div>
        `)
        .join("");

      // 4. Continuous Running Sectors Carousel (Duplicated for seamless endless loop)
      const sectorCardHtml = (s, idx) => `
        <div class="sector-slider-item">
          <div class="sector-light-card d-flex gap-3 align-items-start">
            <div class="sector-icon-badge"><i class="bi ${window.marianEsc(s.icon)}"></i></div>
            <div>
              <div class="text-danger fw-bold mb-1" style="font-size: 0.72rem; letter-spacing: 0.08em;">SECTOR ${String(idx + 1).padStart(2, "0")}</div>
              <h6 class="fw-bold text-dark ${s.desc ? "mb-1" : "mb-0"}">${window.marianEsc(s.title)}</h6>
              ${s.desc ? `<p class="text-secondary small mb-0" style="line-height: 1.55;">${window.marianEsc(s.desc)}</p>` : ""}
            </div>
          </div>
        </div>
      `;
      const sectorsOnce = DATA.installationSectors.map(sectorCardHtml).join("");
      document.getElementById("homeSectorsTrack").innerHTML = sectorsOnce + sectorsOnce;

      // Activate Continuous 2-Second Products Slider, 3-Up Installations Slider, Sectors Marquee & Field Videos
      window.initHorizontalSlider("homeProductsTrack", "prodPrevBtn", "prodNextBtn", 2000);
      window.initHorizontalSlider("homeInstallationsTrack", "instPrevBtn", "instNextBtn", 3200);
      window.initContinuousMarquee("homeSectorsTrack", "sectPrevBtn", "sectNextBtn", 0.8);
      window.renderFieldVideos("homeFieldVideosRoot");

      // 5. Home Contact Form Submission & Approval Handler
      document.getElementById("homeContactForm").addEventListener("submit", (e) => {
        e.preventDefault();
        const name = document.getElementById("homeName").value.trim();
        const email = document.getElementById("homeEmail").value.trim();
        const phone = document.getElementById("homePhone").value.trim();
        const subject = document.getElementById("homeSubject").value.trim();
        const query = document.getElementById("homeQuery").value.trim();

        if (!name || !email || !phone || !subject || !query) {
          window.marianShowToast("Please fill in Name, Email, Phone No, Subject, and Query.");
          return;
        }

        const summary = `Thank you, ${name}. Your inquiry regarding "${subject}" has been logged for review. Click below to dispatch directly to our team.`;
        document.getElementById("homeApprovalSummary").textContent = summary;

        const waMsg = encodeURIComponent(
          `Hello Marian Gas Parts & Solutions,\nName: ${name}\nEmail: ${email}\nPhone: ${phone}\nSubject: ${subject}\nQuery: ${query}`
        );
        document.getElementById("homeApprovalWa").href = `https://wa.me/${DATA.company.whatsappNumber}?text=${waMsg}`;

        const mailSub = encodeURIComponent(`${subject} — ${name}`);
        const mailBody = encodeURIComponent(`Name: ${name}\nEmail: ${email}\nPhone: ${phone}\nSubject: ${subject}\n\nQuery:\n${query}`);
        document.getElementById("homeApprovalMail").href = `mailto:${DATA.company.email}?subject=${mailSub}&body=${mailBody}`;

        document.getElementById("homeApprovalBox").classList.remove("d-none");
        window.marianShowToast("Inquiry Approved & Ready to Send!");
      });
    });
  </script>
</body>

</html>