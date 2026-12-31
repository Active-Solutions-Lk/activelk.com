<?php
$about        = $about ?? \App\Models\AboutContent::getAll();
$hero         = $about['hero'] ?? [];
$milestones   = $about['milestones'] ?? [];
$distribution = $about['distribution'] ?? [];
$brands       = $distribution['brands'] ?? [];
$perceive     = $about['perceive'] ?? [];
$segments     = $perceive['segments'] ?? [];
$accordion    = $perceive['accordion'] ?? [];
$values       = $about['values'] ?? [];
$valueItems   = $values['items'] ?? [];
$cta          = $about['cta'] ?? [];

$title = $hero['meta_title'] ?? "About Us | Active Solutions";
$description = $hero['meta_description'] ?? "Learn about Active Solutions — over 14 years as a trusted IT value-added distributor in Sri Lanka for Synology, BDCOM, DrayTek, Acronis, and GajShield.";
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
    background: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.9);
    border-radius: 14px;
    padding: 0.95rem 1.35rem;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 72px;
    box-shadow: 0 8px 24px rgba(2, 12, 32, 0.22);
    transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
  }
  .brand-pill img {
    max-height: 38px;
    width: auto;
    max-width: 100%;
    object-fit: contain;
    display: block;
    filter: none;
  }
  .brand-pill:hover {
    transform: translateY(-3px);
    background: #ffffff;
    border-color: rgba(42, 139, 255, 0.85);
    box-shadow: 0 12px 28px rgba(10, 92, 255, 0.28);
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
      <span class="badge inline-block mb-3"><?= e($hero['badge'] ?? 'About Us') ?></span>
      <h1 class="text-[clamp(2.1rem,4vw,3.3rem)] font-bold mb-4 tracking-[-0.02em] leading-tight">
        <?= e($hero['title'] ?? 'Who We Are & What We Do') ?>
      </h1>
      <p class="text-navy-600 text-lg leading-relaxed ">
        <?= e($hero['subtitle'] ?? '') ?>
      </p>
    </div>

    <div class="about-hero-grid">
      <!-- Interactive Vision / Mission Split Cards -->
      <div class="vm-container about-reveal" id="vm-container">
        <div class="vm-card is-expanded" data-vm="vision" tabindex="0" role="button" aria-expanded="true">
          <div class="vm-icon"><?= icon('bulb') ?></div>
          <h2 class="vm-title"><?= e($hero['vision_title'] ?? 'Our Vision') ?></h2>
          <p class="vm-desc">
            <?= e($hero['vision_desc'] ?? '') ?>
          </p>
        </div>
        <div class="vm-card" data-vm="mission" tabindex="0" role="button" aria-expanded="false">
          <div class="vm-icon"><?= icon('sparkle') ?></div>
          <h2 class="vm-title"><?= e($hero['mission_title'] ?? 'Our Mission') ?></h2>
          <p class="vm-desc">
            <?= e($hero['mission_desc'] ?? '') ?>
          </p>
        </div>
      </div>

      <!-- Interactive Video Showcase -->
      <div class="about-media-card about-reveal" id="about-video-trigger" role="button" tabindex="0" aria-label="Play Active Solutions overview video">
        <img src="<?= asset($hero['video_poster'] ?? 'assets/video/poster.jpg') ?>" alt="Active Solutions Infrastructure Overview">
        <div class="about-play-btn">
          <?= icon('play') ?>
        </div>
        <div class="about-media-caption"><?= e($hero['video_caption'] ?? 'Watch Active Solutions Overview') ?></div>
      </div>
    </div>
  </section>

  <!-- 2. Company Milestones & Objective -->
  <?php if (!empty($milestones)): ?>
  <section class="about-section">
    <div class="milestones-grid">
      <?php foreach ($milestones as $m): ?>
        <div class="standard-card as-3d-card milestone-card about-stagger">
          <?php if (!empty($m['badge'])): ?>
            <span class="milestone-badge <?= e($m['badge_tone'] ?? 'is-brand') ?>"><?= e($m['badge']) ?></span>
          <?php endif; ?>
          <div class="milestone-stat"><?= e($m['stat'] ?? '') ?></div>
          <p class="text-navy-600 text-[0.95rem] leading-relaxed m-0">
            <?= e($m['description'] ?? '') ?>
          </p>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <!-- 3. Value-Added Distribution Banner & Brand Strip -->
  <section class="about-section">
    <div class="dist-banner mesh-gradient-bg about-reveal">
      <span class="badge inline-block mb-4" style="border-color:rgba(255,255,255,0.35);background:rgba(255,255,255,0.1);color:#fff;">
        <?= e($distribution['badge'] ?? 'Value Added Distributor') ?>
      </span>
      <h2 class="text-[clamp(1.6rem,3vw,2.4rem)] font-bold mb-4 max-w-[820px] mx-auto leading-tight">
        <?= e($distribution['title'] ?? '') ?>
      </h2>
      <p class="text-white/80 text-base leading-relaxed max-w-[780px] mx-auto">
        <?= e($distribution['description'] ?? '') ?>
      </p>

      <?php if (!empty($brands)): ?>
      <div class="brands-strip">
        <div class="brands-track">
          <div class="brands-group">
            <?php foreach ($brands as $b): ?>
              <div class="brand-pill"><img src="<?= asset($b['logo'] ?? '') ?>" alt="<?= e($b['name'] ?? '') ?>"></div>
            <?php endforeach; ?>
          </div>
          <div class="brands-group" aria-hidden="true">
            <?php foreach ($brands as $b): ?>
              <div class="brand-pill"><img src="<?= asset($b['logo'] ?? '') ?>" alt=""></div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- 4. What We Perceive: Interactive Donut Chart + Accordion -->
  <section class="about-section">
    <div class="standard-card p-[clamp(1.75rem,4vw,3rem)] about-reveal">
      <div class="perceive-grid">
        <!-- Interactive SVG Donut Chart -->
        <?php
          $circ = 2 * M_PI * 80; // ~502.65
          $totalPct = array_sum(array_map(fn($s) => (float)($s['percent'] ?? 0), $segments));
          $scale = $totalPct > 0 ? (100.0 / $totalPct) : 1.0;
          $offset = 0.0;
        ?>
        <div class="donut-wrap">
          <div class="donut-svg-box">
            <svg class="donut-svg" viewBox="0 0 220 220" aria-label="Solution distribution chart">
              <?php foreach ($segments as $seg): ?>
                <?php
                  $pct = (float)($seg['percent'] ?? 0);
                  $dash = round(($pct * $scale / 100.0) * $circ, 2);
                  $dashOffset = round(-$offset, 2);
                  $offset += $dash;
                ?>
                <circle class="donut-segment" data-seg="<?= e($seg['key'] ?? '') ?>" cx="110" cy="110" r="80"
                  stroke="<?= e($seg['color'] ?? '#3b82f6') ?>" stroke-dasharray="<?= $dash ?> <?= round($circ, 2) ?>" stroke-dashoffset="<?= $dashOffset ?>" />
              <?php endforeach; ?>
            </svg>
            <div class="donut-center">
              <span class="donut-center-val" id="donut-val"><?= e($perceive['chart_center_val'] ?? '100%') ?></span>
              <span class="donut-center-lbl" id="donut-lbl"><?= e($perceive['chart_center_lbl'] ?? 'Core Focus') ?></span>
            </div>
          </div>

          <div class="donut-legend" id="donut-legend">
            <?php foreach ($segments as $seg): ?>
              <?php
                $pctVal = (float)($seg['percent'] ?? 0);
                $pctStr = (fmod($pctVal, 1.0) == 0.0 ? (string)(int)$pctVal : (string)$pctVal) . '%';
              ?>
              <div class="legend-item" data-seg="<?= e($seg['key'] ?? '') ?>" data-val="<?= e($pctStr) ?>" data-lbl="<?= e($seg['label'] ?? '') ?>">
                <span class="legend-dot" style="background:<?= e($seg['color'] ?? '#3b82f6') ?>"></span> <?= e($seg['legend_label'] ?? $seg['label'] ?? '') ?>: <?= e($pctStr) ?>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Accordion Content -->
        <div>
          <span class="badge inline-block mb-3"><?= e($perceive['badge'] ?? 'Our Services') ?></span>
          <h2 class="text-[clamp(1.7rem,3vw,2.3rem)] font-bold mb-3 tracking-[-0.02em]">
            <?= e($perceive['title'] ?? 'What We Perceive') ?>
          </h2>
          <p class="text-navy-600 text-[0.98rem] leading-relaxed">
            <?= e($perceive['intro'] ?? '') ?>
          </p>

          <div class="about-accordion" id="about-accordion">
            <?php foreach ($accordion as $idx => $acc): ?>
              <?php $isOpen = $idx === 0; ?>
              <div class="acc-item<?= $isOpen ? ' is-open' : '' ?>">
                <button type="button" class="acc-trigger" aria-expanded="<?= $isOpen ? 'true' : 'false' ?>">
                  <span><?= e($acc['title'] ?? '') ?></span>
                  <span class="acc-chevron"><?= icon('chevron') ?></span>
                </button>
                <div class="acc-body">
                  <?= e($acc['body'] ?? '') ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 5. Corporate Values Grid -->
  <section class="about-section">
    <?php if (!empty($values['banner_quote'])): ?>
    <div class="values-banner about-reveal">
      <h2 class="text-[clamp(1.35rem,2.4vw,1.85rem)] font-bold m-0 tracking-[-0.01em]">
        <?= e($values['banner_quote']) ?>
      </h2>
    </div>
    <?php endif; ?>

    <?php if (!empty($valueItems)): ?>
    <div class="values-grid">
      <?php foreach ($valueItems as $v): ?>
        <div class="standard-card as-3d-card value-card about-stagger">
          <h3 class="text-base font-bold uppercase tracking-wider text-navy m-0"><?= e($v['title'] ?? '') ?></h3>
          <p class="text-navy-600 text-[0.92rem] leading-relaxed m-0">
            <?= e($v['description'] ?? '') ?>
          </p>
        </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </section>

  <!-- 6. Bottom CTA (Optional, controlled via Admin Panel) -->
  <?php if (!empty($cta['enabled'])): ?>
  <section class="text-center standard-card p-[clamp(2rem,4vw,3rem)] about-reveal">
    <h2 class="text-[clamp(1.5rem,2.6vw,2.1rem)] font-bold mb-3"><?= e($cta['title'] ?? 'Ready to Partner With Us?') ?></h2>
    <p class="text-navy-600 max-w-[580px] mx-auto mb-6">
      <?= e($cta['description'] ?? '') ?>
    </p>
    <div class="flex gap-4 justify-center flex-wrap">
      <?php if (!empty($cta['primary_label'])): ?>
        <a class="btn" href="<?= url($cta['primary_href'] ?? '/contact') ?>">
          <span><?= e($cta['primary_label']) ?></span>
          <?= icon('arrow') ?>
        </a>
      <?php endif; ?>
      <?php if (!empty($cta['secondary_label'])): ?>
        <a class="btn bg-transparent text-brand border border-brand hover:bg-brand/5" href="<?= url($cta['secondary_href'] ?? '/reseller-register') ?>">
          <span><?= e($cta['secondary_label']) ?></span>
        </a>
      <?php endif; ?>
    </div>
  </section>
  <?php endif; ?>
</div>

<!-- Video Modal -->
<div class="video-modal" id="about-video-modal" aria-hidden="true">
  <div class="video-modal-inner">
    <button type="button" class="video-modal-close" id="about-video-close" aria-label="Close video">&times;</button>
    <video id="about-modal-player" controls playsinline style="width:100%;display:block;" poster="<?= asset($hero['video_poster'] ?? 'assets/video/poster.jpg') ?>">
      <source src="<?= asset($hero['video_src'] ?? 'assets/video/scroll-720.mp4') ?>" type="video/mp4">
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
      donutVal.textContent = <?= json_encode($perceive['chart_center_val'] ?? '100%') ?>;
      donutLbl.textContent = <?= json_encode($perceive['chart_center_lbl'] ?? 'Core Focus') ?>;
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
