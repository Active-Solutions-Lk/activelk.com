<?php
$title = "About Us | Active Solutions";
$description = "Learn about Active Solutions — over 14 years as a trusted IT value-added distributor in Sri Lanka for Synology, BDCOM, DrayTek, Acronis, and GajShield.";
ob_start();
?>
<style>
  /* ===== About Page Layout & Components ===== */
  .about-section {
    margin-bottom: 4.5rem;
  }
  .about-hero-grid {
    display: grid;
    grid-template-columns: 1.15fr 0.85fr;
    gap: 2rem;
    align-items: stretch;
    margin-top: 2.5rem;
  }
  .vm-container {
    display: flex;
    gap: 1rem;
    min-height: 290px;
  }
  .vm-card {
    position: relative;
    flex: 1;
    border-radius: 20px;
    background: linear-gradient(145deg, #0b2c59, #061c3d);
    color: #fff;
    padding: 2rem 1.5rem;
    cursor: pointer;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    border: 1px solid rgba(42, 139, 255, 0.25);
    box-shadow: 0 12px 30px rgba(6, 28, 61, 0.16);
    transition: flex 0.55s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.3s ease, border-color 0.3s ease;
  }
  .vm-card::before {
    content: "";
    position: absolute;
    top: -40px;
    left: -40px;
    width: 120px;
    height: 120px;
    border-radius: 50%;
    border: 14px solid rgba(255, 255, 255, 0.06);
    pointer-events: none;
  }
  .vm-card.is-expanded {
    flex: 2.8;
    border-color: rgba(42, 139, 255, 0.55);
    box-shadow: 0 18px 40px rgba(10, 92, 255, 0.22);
  }
  .vm-icon {
    width: 56px;
    height: 56px;
    border-radius: 50%;
    background: #fff;
    color: #0b2c59;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1rem;
    transition: transform 0.35s ease, opacity 0.3s ease;
  }
  .vm-card:not(.is-expanded) .vm-icon,
  .vm-card:not(.is-expanded) .vm-desc {
    display: none;
  }
  .vm-title {
    font-size: 1.25rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    margin: 0;
    white-space: nowrap;
  }
  .vm-card:not(.is-expanded) .vm-title {
    writing-mode: vertical-rl;
    transform: rotate(180deg);
    font-size: 1.1rem;
    letter-spacing: 0.12em;
    opacity: 0.9;
  }
  .vm-desc {
    margin-top: 0.85rem;
    font-size: 0.95rem;
    line-height: 1.65;
    color: rgba(255, 255, 255, 0.86);
    max-width: 36ch;
  }

  /* Video Showcase Card */
  .about-media-card {
    position: relative;
    border-radius: 20px;
    overflow: hidden;
    min-height: 290px;
    background: #081225;
    box-shadow: 0 16px 36px rgba(8, 18, 37, 0.14);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
  }
  .about-media-card img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 0.72;
    transition: transform 0.6s ease, opacity 0.4s ease;
  }
  .about-media-card:hover img {
    transform: scale(1.04);
    opacity: 0.85;
  }
  .about-play-btn {
    position: relative;
    z-index: 2;
    width: 68px;
    height: 68px;
    border-radius: 50%;
    background: linear-gradient(135deg, #2a8bff, #0a5cff);
    color: #fff;
    border: 3px solid rgba(255, 255, 255, 0.85);
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 0 0 0 rgba(42, 139, 255, 0.6);
    animation: aboutPulse 2.2s infinite;
    transition: transform 0.25s ease;
  }
  .about-media-card:hover .about-play-btn {
    transform: scale(1.08);
  }
  .about-media-caption {
    position: absolute;
    bottom: 1rem;
    left: 1.25rem;
    right: 1.25rem;
    z-index: 2;
    color: #fff;
    font-size: 0.85rem;
    font-weight: 600;
    letter-spacing: 0.04em;
    text-shadow: 0 2px 8px rgba(0, 0, 0, 0.7);
  }
  @keyframes aboutPulse {
    0% { box-shadow: 0 0 0 0 rgba(42, 139, 255, 0.55); }
    70% { box-shadow: 0 0 0 18px rgba(42, 139, 255, 0); }
    100% { box-shadow: 0 0 0 0 rgba(42, 139, 255, 0); }
  }

  /* Milestones Grid */
  .milestones-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 1.5rem;
  }
  .milestone-card {
    position: relative;
    overflow: hidden;
    padding: 1.75rem;
    display: flex;
    flex-direction: column;
    gap: 1rem;
  }
  .milestone-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.65rem;
    padding: 0.65rem 1rem;
    border-radius: 12px;
    font-size: 0.82rem;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: #fff;
    width: fit-content;
  }
  .milestone-badge.is-red {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    box-shadow: 0 6px 18px rgba(220, 38, 38, 0.25);
  }
  .milestone-badge.is-navy {
    background: linear-gradient(135deg, #0b3b75, #061c3d);
    box-shadow: 0 6px 18px rgba(6, 28, 61, 0.22);
  }
  .milestone-badge.is-brand {
    background: linear-gradient(135deg, #2a8bff, #0a5cff);
    box-shadow: 0 6px 18px rgba(10, 92, 255, 0.25);
  }
  .milestone-stat {
    font-size: 2rem;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.1;
  }

  /* Distribution Banner & Brands */
  .dist-banner {
    border-radius: 24px;
    padding: clamp(2.5rem, 5vw, 4rem) clamp(1.5rem, 4vw, 3.5rem);
    color: #fff;
    text-align: center;
    position: relative;
    overflow: hidden;
  }
  .brands-strip {
    overflow: hidden;
    margin-top: 2.25rem;
    padding: 0.5rem 0;
    mask-image: linear-gradient(to right, transparent, black 8%, black 92%, transparent);
    -webkit-mask-image: linear-gradient(to right, transparent, black 8%, black 92%, transparent);
  }
  .brands-track {
    display: flex;
    width: max-content;
    animation: brandMarqueeLTR 22s linear infinite;
  }
  .brands-strip:hover .brands-track {
    animation-play-state: paused;
  }
  .brands-group {
    display: flex;
    gap: 1.25rem;
    padding-right: 1.25rem;
  }
  @keyframes brandMarqueeLTR {
    0% { transform: translateX(-50%); }
    100% { transform: translateX(0%); }
  }
  .brand-pill {
    width: 190px;
    flex-shrink: 0;
    background: rgba(197, 209, 227, 0.88);
    border: 1px solid rgba(255, 255, 255, 0.35);
    border-radius: 14px;
    padding: 0.9rem 1.25rem;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 70px;
    backdrop-filter: blur(8px);
    transition: transform 0.25s ease, background 0.25s ease, border-color 0.25s ease;
  }
  .brand-pill img {
    max-height: 36px;
    width: auto;
    max-width: 100%;
    object-fit: contain;
    display: block;
  }
  .brand-pill:hover {
    transform: translateY(-3px);
    background: rgba(214, 224, 238, 0.96);
    border-color: rgba(42, 139, 255, 0.65);
  }

  /* What We Perceive: Donut Chart + Accordion */
  .perceive-grid {
    display: grid;
    grid-template-columns: 0.95fr 1.05fr;
    gap: 2.5rem;
    align-items: center;
  }
  .donut-wrap {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 1.75rem;
  }
  .donut-svg-box {
    position: relative;
    width: 260px;
    height: 260px;
  }
  .donut-svg {
    width: 100%;
    height: 100%;
    transform: rotate(-90deg);
  }
  .donut-segment {
    fill: none;
    stroke-width: 34;
    cursor: pointer;
    transition: stroke-width 0.25s ease, opacity 0.25s ease;
  }
  .donut-segment.is-highlighted {
    stroke-width: 40;
  }
  .donut-center {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    pointer-events: none;
    padding: 2rem;
  }
  .donut-center-val {
    font-size: 2rem;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.1;
  }
  .donut-center-lbl {
    font-size: 0.8rem;
    font-weight: 600;
    color: #64748b;
    margin-top: 0.25rem;
  }
  .donut-legend {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 0.75rem 1.5rem;
    width: 100%;
    max-width: 380px;
  }
  .legend-item {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    font-size: 0.88rem;
    font-weight: 600;
    color: #334155;
    cursor: pointer;
    padding: 0.35rem 0.5rem;
    border-radius: 8px;
    transition: background 0.2s ease;
  }
  .legend-item:hover, .legend-item.is-active {
    background: rgba(10, 92, 255, 0.08);
    color: #0f172a;
  }
  .legend-dot {
    width: 12px;
    height: 12px;
    border-radius: 4px;
    shrink: 0;
    flex-shrink: 0;
  }

  /* Accordion */
  .about-accordion {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    margin-top: 1.5rem;
  }
  .acc-item {
    border: 1px solid rgba(15, 23, 42, 0.1);
    border-radius: 14px;
    background: #fff;
    overflow: hidden;
    transition: border-color 0.25s ease, box-shadow 0.25s ease;
  }
  .acc-item.is-open {
    border-color: rgba(10, 92, 255, 0.35);
    box-shadow: 0 8px 24px rgba(10, 92, 255, 0.08);
  }
  .acc-trigger {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    padding: 1.15rem 1.25rem;
    background: transparent;
    border: none;
    cursor: pointer;
    text-align: left;
    font-family: inherit;
    font-size: 1.05rem;
    font-weight: 700;
    color: #0f172a;
  }
  .acc-chevron {
    transition: transform 0.3s ease;
    color: #0a5cff;
    display: inline-flex;
  }
  .acc-item.is-open .acc-chevron {
    transform: rotate(180deg);
  }
  .acc-body {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.35s ease, padding 0.35s ease;
    padding: 0 1.25rem;
    color: #475569;
    font-size: 0.95rem;
    line-height: 1.65;
  }
  .acc-item.is-open .acc-body {
    max-height: 220px;
    padding: 0 1.25rem 1.25rem;
  }

  /* Corporate Values Grid */
  .values-banner {
    background: linear-gradient(135deg, #4b5d7a, #334155);
    color: #fff;
    border-radius: 16px;
    padding: 1.5rem 2rem;
    text-align: center;
    margin-bottom: 2rem;
    box-shadow: 0 10px 26px rgba(15, 23, 42, 0.14);
  }
  .values-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 1.5rem;
  }
  .value-card {
    position: relative;
    overflow: hidden;
    padding: 2rem 1.5rem;
    text-align: center;
    align-items: center;
    background: #f8fafc;
  }
  .value-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #2a8bff, #0a5cff);
  }

  /* Video Modal */
  .video-modal {
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(8, 18, 37, 0.85);
    backdrop-filter: blur(8px);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 1.5rem;
  }
  .video-modal.is-open {
    display: flex;
  }
  .video-modal-inner {
    position: relative;
    width: 100%;
    max-width: 900px;
    border-radius: 18px;
    overflow: hidden;
    background: #000;
    box-shadow: 0 24px 60px rgba(0, 0, 0, 0.5);
  }
  .video-modal-close {
    position: absolute;
    top: 0.75rem;
    right: 0.75rem;
    z-index: 2;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    border: none;
    background: rgba(255, 255, 255, 0.9);
    color: #0f172a;
    font-size: 1.25rem;
    font-weight: 700;
    cursor: pointer;
  }

  /* Responsive */
  @media (max-width: 960px) {
    .about-hero-grid,
    .perceive-grid {
      grid-template-columns: 1fr;
    }
    .milestones-grid,
    .values-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }
  @media (max-width: 640px) {
    .vm-container {
      flex-direction: column;
    }
    .vm-card:not(.is-expanded) .vm-title {
      writing-mode: horizontal-tb;
      transform: none;
    }
    .milestones-grid,
    .values-grid {
      grid-template-columns: 1fr;
    }
  }
</style>

<div class="page-container">
  <!-- 1. Hero: Who We Are & What We Do -->
  <section class="about-section">
    <div class="max-w-[760px] mb-10 about-reveal">
      <span class="badge inline-block mb-3">About Us</span>
      <h1 class="text-[clamp(2.1rem,4vw,3.3rem)] font-bold mb-4 tracking-[-0.02em] leading-tight">
        Who We Are &amp; What We Do
      </h1>
      <p class="text-navy-600 text-lg leading-relaxed ">
        We are your trusted IT solution provider assisting you in every technology requirement with industry-leading storage, networking, and security solutions.
      </p>
    </div>

    <div class="about-hero-grid">
      <!-- Interactive Vision / Mission Split Cards -->
      <div class="vm-container about-reveal" id="vm-container">
        <div class="vm-card is-expanded" data-vm="vision" tabindex="0" role="button" aria-expanded="true">
          <div class="vm-icon"><?= icon('bulb') ?></div>
          <h2 class="vm-title">Our Vision</h2>
          <p class="vm-desc">
            To be the premier IT solutions provider in Sri Lanka by delivering reliable, affordable, and future-ready technology tailored to customer requirements.
          </p>
        </div>
        <div class="vm-card" data-vm="mission" tabindex="0" role="button" aria-expanded="false">
          <div class="vm-icon"><?= icon('sparkle') ?></div>
          <h2 class="vm-title">Our Mission</h2>
          <p class="vm-desc">
            Deliver the best customer experience in every market we serve—acting proactively on customer satisfaction and creating a win-win partnership for our clients and our team.
          </p>
        </div>
      </div>

      <!-- Interactive Video Showcase -->
      <div class="about-media-card about-reveal" id="about-video-trigger" role="button" tabindex="0" aria-label="Play Active Solutions overview video">
        <img src="<?= asset('assets/video/poster.jpg') ?>" alt="Active Solutions Infrastructure Overview">
        <div class="about-play-btn">
          <?= icon('play') ?>
        </div>
        <div class="about-media-caption">Watch Active Solutions Overview</div>
      </div>
    </div>
  </section>

  <!-- 2. Company Milestones & Objective -->
  <section class="about-section">
    <div class="milestones-grid">
      <div class="standard-card as-3d-card milestone-card about-stagger">
        <span class="milestone-badge is-red">Long Company History</span>
        <div class="milestone-stat"><span class="stat-num">10+</span> Years</div>
        <p class="text-navy-600 text-[0.95rem] leading-relaxed m-0">
          More than a decade-long company history as an island-wide recognized corporate partner delivering IT solutions to diverse enterprises.
        </p>
      </div>

      <div class="standard-card as-3d-card milestone-card about-stagger">
        <span class="milestone-badge is-navy">Unbeatable Success</span>
        <div class="milestone-stat"><span class="stat-num">14+</span> Years</div>
        <p class="text-navy-600 text-[0.95rem] leading-relaxed m-0">
          Over 14 years pioneering customized IT solutions across Sri Lanka as sole agents for globally recognized technology brands.
        </p>
      </div>

      <div class="standard-card as-3d-card milestone-card about-stagger">
        <span class="milestone-badge is-brand">Our Objective</span>
        <div class="milestone-stat">100% Focus</div>
        <p class="text-navy-600 text-[0.95rem] leading-relaxed m-0">
          Targeted to offer affordable Information Technology products &amp; services engineered to maximize customer productivity.
        </p>
      </div>
    </div>
  </section>

  <!-- 3. Value-Added Distribution Banner & Brand Strip -->
  <section class="about-section">
    <div class="dist-banner mesh-gradient-bg about-reveal">
      <span class="badge inline-block mb-4" style="border-color:rgba(255,255,255,0.35);background:rgba(255,255,255,0.1);color:#fff;">
        Value Added Distributor
      </span>
      <h2 class="text-[clamp(1.6rem,3vw,2.4rem)] font-bold mb-4 max-w-[820px] mx-auto leading-tight">
        Value-Added Distributed Products &amp; Services Supported by a World-Class Team
      </h2>
      <p class="text-white/80 text-base leading-relaxed max-w-[780px] mx-auto">
        As an authorized distributor for globally recognized brands, we provide more than hardware—we deliver a complete support ecosystem. Across every specialization, we maintain local spares, trained technical staff, test environments, and a dedicated knowledge base with rigorous QA testing for every reseller partner.
      </p>

      <div class="brands-strip">
        <div class="brands-track">
          <div class="brands-group">
            <div class="brand-pill"><img src="<?= asset('assets/img/brands/bdcom.png') ?>" alt="BDCOM"></div>
            <div class="brand-pill"><img src="<?= asset('assets/img/brands/synology.png') ?>" alt="Synology"></div>
            <div class="brand-pill"><img src="<?= asset('assets/img/brands/draytek.png') ?>" alt="DrayTek"></div>
            <div class="brand-pill"><img src="<?= asset('assets/img/brands/acronis.png') ?>" alt="Acronis"></div>
            <div class="brand-pill"><img src="<?= asset('assets/img/brands/gajshield.png') ?>" alt="GajShield"></div>
          </div>
          <div class="brands-group" aria-hidden="true">
            <div class="brand-pill"><img src="<?= asset('assets/img/brands/bdcom.png') ?>" alt=""></div>
            <div class="brand-pill"><img src="<?= asset('assets/img/brands/synology.png') ?>" alt=""></div>
            <div class="brand-pill"><img src="<?= asset('assets/img/brands/draytek.png') ?>" alt=""></div>
            <div class="brand-pill"><img src="<?= asset('assets/img/brands/acronis.png') ?>" alt=""></div>
            <div class="brand-pill"><img src="<?= asset('assets/img/brands/gajshield.png') ?>" alt=""></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 4. What We Perceive: Interactive Donut Chart + Accordion -->
  <section class="about-section">
    <div class="standard-card p-[clamp(1.75rem,4vw,3rem)] about-reveal">
      <div class="perceive-grid">
        <!-- Interactive SVG Donut Chart -->
        <div class="donut-wrap">
          <div class="donut-svg-box">
            <svg class="donut-svg" viewBox="0 0 220 220" aria-label="Solution distribution chart">
              <!-- Circumference for r=80 is ~502.65 -->
              <circle class="donut-segment" data-seg="storage" cx="110" cy="110" r="80"
                stroke="#f59e0b" stroke-dasharray="150.8 502.65" stroke-dashoffset="0" />
              <circle class="donut-segment" data-seg="dr" cx="110" cy="110" r="80"
                stroke="#14b8a6" stroke-dasharray="150.8 502.65" stroke-dashoffset="-150.8" />
              <circle class="donut-segment" data-seg="security" cx="110" cy="110" r="80"
                stroke="#3b82f6" stroke-dasharray="125.66 502.65" stroke-dashoffset="-301.6" />
              <circle class="donut-segment" data-seg="backup" cx="110" cy="110" r="80"
                stroke="#ef4444" stroke-dasharray="75.4 502.65" stroke-dashoffset="-427.26" />
            </svg>
            <div class="donut-center">
              <span class="donut-center-val" id="donut-val">100%</span>
              <span class="donut-center-lbl" id="donut-lbl">Core Focus</span>
            </div>
          </div>

          <div class="donut-legend" id="donut-legend">
            <div class="legend-item" data-seg="security" data-val="25%" data-lbl="Security">
              <span class="legend-dot" style="background:#3b82f6"></span> Security: 25%
            </div>
            <div class="legend-item" data-seg="storage" data-val="30%" data-lbl="Storage">
              <span class="legend-dot" style="background:#f59e0b"></span> Storage: 30%
            </div>
            <div class="legend-item" data-seg="backup" data-val="15%" data-lbl="Backup Solutions">
              <span class="legend-dot" style="background:#ef4444"></span> Backup: 15%
            </div>
            <div class="legend-item" data-seg="dr" data-val="30%" data-lbl="Disaster Recovery">
              <span class="legend-dot" style="background:#14b8a6"></span> Disaster Recovery: 30%
            </div>
          </div>
        </div>

        <!-- Accordion Content -->
        <div>
          <span class="badge inline-block mb-3">Our Services</span>
          <h2 class="text-[clamp(1.7rem,3vw,2.3rem)] font-bold mb-3 tracking-[-0.02em]">
            What We Perceive
          </h2>
          <p class="text-navy-600 text-[0.98rem] leading-relaxed">
            Active Solutions has provided data storage and data management solutions to companies throughout Sri Lanka for the past 14 years, specializing in on-premise, cloud, and hybrid-cloud technologies.
          </p>

          <div class="about-accordion" id="about-accordion">
            <div class="acc-item is-open">
              <button type="button" class="acc-trigger" aria-expanded="true">
                <span>High-tech branded products</span>
                <span class="acc-chevron"><?= icon('chevron') ?></span>
              </button>
              <div class="acc-body">
                We are happy to assist all our customer needs since we maintain the sole agentship to many globally recognized branded IT products.
              </div>
            </div>

            <div class="acc-item">
              <button type="button" class="acc-trigger" aria-expanded="false">
                <span>Multiple services</span>
                <span class="acc-chevron"><?= icon('chevron') ?></span>
              </button>
              <div class="acc-body">
                We offer diverse IT related solutions to our customers. We specialize in developing solutions based on your requirements, and how you run your business.
              </div>
            </div>

            <div class="acc-item">
              <button type="button" class="acc-trigger" aria-expanded="false">
                <span>Total customer satisfaction</span>
                <span class="acc-chevron"><?= icon('chevron') ?></span>
              </button>
              <div class="acc-body">
                We specialize in providing affordable and effective IT products and Solutions for customers beyond their expectation to maintain total customer satisfaction.
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 5. Corporate Values Grid -->
  <section class="about-section">
    <div class="values-banner about-reveal">
      <h2 class="text-[clamp(1.35rem,2.4vw,1.85rem)] font-bold m-0 tracking-[-0.01em]">
        “Our Corporate Values Enable Us to Power the Island’s Largest Organizations for Over 14 Years”
      </h2>
    </div>

    <div class="values-grid">
      <div class="standard-card as-3d-card value-card about-stagger">
        <h3 class="text-base font-bold uppercase tracking-wider text-navy m-0">Reliability</h3>
        <p class="text-navy-600 text-[0.92rem] leading-relaxed m-0">
          We put our customers at the heart of our business and deliver what matters to them most.
        </p>
      </div>

      <div class="standard-card as-3d-card value-card about-stagger">
        <h3 class="text-base font-bold uppercase tracking-wider text-navy m-0">Flexibility</h3>
        <p class="text-navy-600 text-[0.92rem] leading-relaxed m-0">
          We understand that every company has different requirements, hence we offer a flexible service.
        </p>
      </div>

      <div class="standard-card as-3d-card value-card about-stagger">
        <h3 class="text-base font-bold uppercase tracking-wider text-navy m-0">Commitment</h3>
        <p class="text-navy-600 text-[0.92rem] leading-relaxed m-0">
          We work hard to understand your business needs and help you in every possible way to achieve your goals.
        </p>
      </div>

      <div class="standard-card as-3d-card value-card about-stagger">
        <h3 class="text-base font-bold uppercase tracking-wider text-navy m-0">Confidentiality</h3>
        <p class="text-navy-600 text-[0.92rem] leading-relaxed m-0">
          We understand that confidentiality in detail is essential to maintain in the IT industry.
        </p>
      </div>

      <div class="standard-card as-3d-card value-card about-stagger">
        <h3 class="text-base font-bold uppercase tracking-wider text-navy m-0">Efficiency</h3>
        <p class="text-navy-600 text-[0.92rem] leading-relaxed m-0">
          We offer an efficient service to deliver quick results for our customers’ needs while saving their time.
        </p>
      </div>

      <div class="standard-card as-3d-card value-card about-stagger">
        <h3 class="text-base font-bold uppercase tracking-wider text-navy m-0">Accountability</h3>
        <p class="text-navy-600 text-[0.92rem] leading-relaxed m-0">
          We acknowledge ownership and accountability of our actions and stand behind every solution we deliver.
        </p>
      </div>
    </div>
  </section>

  <!-- 6. Bottom CTA -->
  <!-- <section class="text-center standard-card p-[clamp(2rem,4vw,3rem)] about-reveal">
    <h2 class="text-[clamp(1.5rem,2.6vw,2.1rem)] font-bold mb-3">Ready to Partner With Us?</h2>
    <p class="text-navy-600 max-w-[580px] mx-auto mb-6">
      Whether you are looking for enterprise infrastructure or interested in becoming an authorized reseller, our team is ready to help.
    </p>
    <div class="flex gap-4 justify-center flex-wrap">
      <a class="btn" href="<?= url('/contact') ?>">
        <span>Contact Us</span>
        <?= icon('arrow') ?>
      </a>
      <a class="btn bg-transparent text-brand border border-brand hover:bg-brand/5" href="<?= url('/reseller-register') ?>">
        <span>Become a Re-Seller</span>
      </a>
    </div>
  </section> -->
</div>

<!-- Video Modal -->
<div class="video-modal" id="about-video-modal" aria-hidden="true">
  <div class="video-modal-inner">
    <button type="button" class="video-modal-close" id="about-video-close" aria-label="Close video">&times;</button>
    <video id="about-modal-player" controls playsinline style="width:100%;display:block;" poster="<?= asset('assets/video/poster.jpg') ?>">
      <source src="<?= asset('assets/video/scroll-720.mp4') ?>" type="video/mp4">
    </video>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  // 1. Vision / Mission Interactive Switcher
  const vmCards = document.querySelectorAll('.vm-card');
  vmCards.forEach(card => {
    const activate = () => {
      vmCards.forEach(c => {
        const isTarget = c === card;
        c.classList.toggle('is-expanded', isTarget);
        c.setAttribute('aria-expanded', isTarget ? 'true' : 'false');
      });
    };
    card.addEventListener('click', activate);
    card.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        activate();
      }
    });
  });

  // 2. Accordion Toggle
  const accItems = document.querySelectorAll('#about-accordion .acc-item');
  accItems.forEach(item => {
    const btn = item.querySelector('.acc-trigger');
    btn.addEventListener('click', () => {
      const wasOpen = item.classList.contains('is-open');
      accItems.forEach(i => {
        i.classList.remove('is-open');
        i.querySelector('.acc-trigger').setAttribute('aria-expanded', 'false');
      });
      if (!wasOpen) {
        item.classList.add('is-open');
        btn.setAttribute('aria-expanded', 'true');
      }
    });
  });

  // 3. Interactive Donut Chart Hover Sync
  const donutVal = document.getElementById('donut-val');
  const donutLbl = document.getElementById('donut-lbl');
  const segments = document.querySelectorAll('.donut-segment');
  const legendItems = document.querySelectorAll('.legend-item');

  const highlightSeg = (segKey) => {
    const matchLegend = document.querySelector(`.legend-item[data-seg="${segKey}"]`);
    segments.forEach(s => {
      const active = s.dataset.seg === segKey;
      s.classList.toggle('is-highlighted', active);
      s.style.opacity = segKey && !active ? '0.45' : '1';
    });
    legendItems.forEach(l => l.classList.toggle('is-active', l.dataset.seg === segKey));
    if (segKey && matchLegend) {
      donutVal.textContent = matchLegend.dataset.val;
      donutLbl.textContent = matchLegend.dataset.lbl;
    } else {
      donutVal.textContent = '100%';
      donutLbl.textContent = 'Core Focus';
    }
  };

  segments.forEach(s => {
    s.addEventListener('mouseenter', () => highlightSeg(s.dataset.seg));
    s.addEventListener('mouseleave', () => highlightSeg(null));
  });
  legendItems.forEach(l => {
    l.addEventListener('mouseenter', () => highlightSeg(l.dataset.seg));
    l.addEventListener('mouseleave', () => highlightSeg(null));
  });

  // 4. Video Modal
  const modal = document.getElementById('about-video-modal');
  const trigger = document.getElementById('about-video-trigger');
  const closeBtn = document.getElementById('about-video-close');
  const player = document.getElementById('about-modal-player');

  const closeModal = () => {
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    if (player) player.pause();
  };
  if (trigger && modal) {
    trigger.addEventListener('click', () => {
      modal.classList.add('is-open');
      modal.setAttribute('aria-hidden', 'false');
      if (player) player.play().catch(() => {});
    });
    closeBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', (e) => {
      if (e.target === modal) closeModal();
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && modal.classList.contains('is-open')) closeModal();
    });
  }

  // 5. GSAP ScrollTrigger Animations
  if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
    gsap.registerPlugin(ScrollTrigger);

    gsap.utils.toArray('.about-reveal').forEach((el) => {
      gsap.from(el, {
        y: 28,
        opacity: 0,
        duration: 0.75,
        ease: 'power3.out',
        clearProps: 'transform,opacity',
        scrollTrigger: { trigger: el, start: 'top 86%', once: true }
      });
    });

    gsap.utils.toArray('.milestones-grid, .values-grid').forEach((grid) => {
      const cards = grid.querySelectorAll('.about-stagger');
      if (cards.length) {
        gsap.from(cards, {
          y: 26,
          opacity: 0,
          duration: 0.65,
          stagger: 0.1,
          ease: 'power2.out',
          clearProps: 'transform,opacity',
          scrollTrigger: { trigger: grid, start: 'top 85%', once: true }
        });
      }
    });
  }
});
</script>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/layout/base.php';
