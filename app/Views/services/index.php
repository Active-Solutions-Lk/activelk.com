<?php
$services      = $services ?? \App\Models\ServiceContent::getAll();
$hero          = $services['hero'] ?? [];
$pillars       = $services['pillars'] ?? [];
$pillarItems   = $pillars['items'] ?? [];
$domains       = $services['domains'] ?? [];
$domainItems   = $domains['items'] ?? [];
$partner       = $services['partner'] ?? [];
$perks         = $partner['perks'] ?? [];
$workflow      = $services['workflow'] ?? [];
$workflowItems = $workflow['items'] ?? [];
$kwsa          = $services['kwsa'] ?? [];
$kwsaItems     = $kwsa['items'] ?? [];

$title = $hero['meta_title'] ?? "Services & Support | Active Solutions";
$description = $hero['meta_description'] ?? "End-to-end IT infrastructure services in Sri Lanka: consulting & solution design, turnkey installation & integration, 24/7 SLA support, and reseller enablement.";

$resolveHref = function (string $href): string {
    if ($href === '' || str_starts_with($href, '#') || str_starts_with($href, 'http://') || str_starts_with($href, 'https://') || str_starts_with($href, 'mailto:') || str_starts_with($href, 'tel:')) {
        return $href;
    }
    return url($href);
};

ob_start();
?>
<style>
  .services-section {
    margin-bottom: 4.5rem;
  }
  .services-anchor {
    scroll-margin-top: 6.5rem;
  }
  .services-hero-banner {
    background: linear-gradient(135deg, #061c3d 0%, #0b2c59 55%, #0a4bd6 100%);
    border-radius: 28px;
    padding: clamp(2.5rem, 5vw, 4.25rem) clamp(1.5rem, 4vw, 3.5rem);
    color: #fff;
    text-align: center;
    margin-bottom: 3.5rem;
    position: relative;
    overflow: hidden;
    box-shadow: 0 24px 54px rgba(6, 28, 61, 0.18);
  }
  .services-hero-banner::after {
    content: "";
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at 80% 15%, rgba(42, 139, 255, 0.35), transparent 45%);
    pointer-events: none;
  }
  .services-hero-actions {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 1rem;
    margin-top: 2rem;
    position: relative;
    z-index: 1;
  }
  .services-hero-secondary {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.78rem 1.45rem;
    border-radius: 999px;
    font-size: 0.92rem;
    font-weight: 600;
    color: #fff;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.3);
    text-decoration: none;
    transition: background 0.2s ease, transform 0.2s ease;
  }
  .services-hero-secondary:hover {
    background: rgba(255, 255, 255, 0.22);
    transform: translateY(-2px);
  }
  .pillars-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 1.5rem;
    margin-top: 2.5rem;
  }
  .pillar-card {
    display: flex;
    flex-direction: column;
    gap: 0.9rem;
    padding: 2rem 1.75rem;
    position: relative;
    overflow: hidden;
  }
  .pillar-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #2a8bff, #0a5cff);
  }
  .pillar-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
  }
  .pillar-icon {
    width: 3rem;
    height: 3rem;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #0a5cff;
    background: linear-gradient(135deg, rgba(42, 139, 255, 0.14), rgba(10, 92, 255, 0.06));
    border: 1px solid rgba(10, 92, 255, 0.18);
  }
  .pillar-tag {
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: #0a5cff;
  }
  .pillar-list {
    list-style: none;
    padding: 0;
    margin: 0.25rem 0 0.75rem;
    display: flex;
    flex-direction: column;
    gap: 0.55rem;
    flex-grow: 1;
  }
  .pillar-list li {
    position: relative;
    padding-left: 1.25rem;
    font-size: 0.9rem;
    color: #334155;
    line-height: 1.45;
  }
  .pillar-list li::before {
    content: "";
    position: absolute;
    left: 0;
    top: 0.45rem;
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #0a5cff;
  }
  .spec-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
    gap: 1.5rem;
    margin-top: 2.5rem;
  }
  .spec-grid.spec-grid--5 {
    grid-template-columns: repeat(6, minmax(0, 1fr));
  }
  .spec-card {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    padding: 1.85rem;
  }
  .spec-grid--5 .spec-card {
    grid-column: span 2;
  }
  .spec-grid--5 .spec-card:nth-child(4),
  .spec-grid--5 .spec-card:nth-child(5) {
    grid-column: span 3;
  }
  .spec-link {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    font-size: 0.9rem;
    font-weight: 600;
    color: #0a5cff;
    text-decoration: none;
    margin-top: auto;
    padding-top: 0.5rem;
  }
  .spec-link svg {
    width: 16px;
    height: 16px;
    transition: transform 0.2s ease;
  }
  .spec-link:hover svg {
    transform: translateX(3px);
  }
  .partner-banner {
    border-radius: 24px;
    padding: clamp(2.25rem, 4.5vw, 3.5rem) clamp(1.5rem, 4vw, 3rem);
    color: #fff;
    display: grid;
    grid-template-columns: 1.3fr 0.9fr;
    gap: 2rem;
    align-items: center;
    box-shadow: 0 22px 48px rgba(6, 28, 61, 0.16);
  }
  .partner-perks {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 0.85rem;
  }
  .partner-perk {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.18);
    border-radius: 14px;
    padding: 1rem;
    font-size: 0.88rem;
    line-height: 1.45;
  }
  .partner-perk strong {
    display: block;
    font-size: 0.92rem;
    margin-bottom: 0.2rem;
    color: #fff;
  }
  .workflow-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 1.25rem;
    margin-top: 2.5rem;
  }
  .workflow-card {
    padding: 1.6rem 1.4rem;
    display: flex;
    flex-direction: column;
    gap: 0.55rem;
  }
  .workflow-num {
    font-size: 1.65rem;
    font-weight: 800;
    color: #0a5cff;
    line-height: 1;
  }
  /* Why Choose Us (KWSA Accordion) */
  .kwsa-grid {
    display: grid;
    grid-template-columns: 0.9fr 1.35fr;
    gap: 2.5rem;
    align-items: center;
  }
  .kwsa-intro {
    position: relative;
    padding-top: 1.5rem;
  }
  .kwsa-watermark {
    position: absolute;
    top: -0.6rem;
    left: 0;
    font-size: clamp(2.4rem, 4.5vw, 3.6rem);
    font-weight: 800;
    letter-spacing: 0.04em;
    color: rgba(11, 44, 89, 0.055);
    line-height: 1;
    pointer-events: none;
    user-select: none;
    text-transform: uppercase;
    white-space: nowrap;
  }
  .kwsa-container {
    display: flex;
    gap: 0.85rem;
    height: 340px;
  }
  .kwsa-card {
    position: relative;
    flex: 1;
    height: 100%;
    border-radius: 20px;
    background: linear-gradient(155deg, #0b2c59, #061c3d);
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
    box-shadow: 0 12px 28px rgba(6, 28, 61, 0.14);
    transition: flex 0.8s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.25s ease, border-color 0.25s ease;
  }
  .kwsa-card::before {
    content: "";
    position: absolute;
    top: -36px;
    left: -36px;
    width: 112px;
    height: 112px;
    border-radius: 50%;
    border: 14px solid rgba(255, 255, 255, 0.06);
    pointer-events: none;
  }
  .kwsa-card.is-expanded {
    flex: 3.1;
    border-color: rgba(42, 139, 255, 0.55);
    box-shadow: 0 18px 40px rgba(10, 92, 255, 0.22);
  }
  .kwsa-icon {
    width: 56px;
    height: 56px;
    border-radius: 50%;
    background: #fff;
    color: #0b2c59;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1rem;
    flex-shrink: 0;
  }
  .kwsa-card:not(.is-expanded) .kwsa-icon,
  .kwsa-card:not(.is-expanded) .kwsa-desc {
    display: none;
  }
  .kwsa-title {
    font-size: 1.2rem;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    margin: 0;
    white-space: nowrap;
  }
  .kwsa-card:not(.is-expanded) .kwsa-title {
    writing-mode: vertical-rl;
    transform: rotate(180deg);
    font-size: 1.05rem;
    letter-spacing: 0.14em;
    opacity: 0.92;
  }
  .kwsa-desc {
    margin-top: 0.85rem;
    font-size: 0.94rem;
    line-height: 1.65;
    color: rgba(255, 255, 255, 0.88);
    width: 30ch;
    max-width: 100%;
  }
  @media (max-width: 960px) {
    .pillars-grid,
    .spec-grid,
    .spec-grid.spec-grid--5,
    .partner-banner,
    .workflow-grid,
    .kwsa-grid {
      grid-template-columns: 1fr;
    }
    .spec-grid--5 .spec-card,
    .spec-grid--5 .spec-card:nth-child(4),
    .spec-grid--5 .spec-card:nth-child(5) {
      grid-column: span 1;
    }
    .kwsa-container {
      flex-direction: column;
      height: auto;
    }
    .kwsa-card {
      flex: none;
      height: auto;
      padding: 1.35rem;
    }
    .kwsa-card:not(.is-expanded) .kwsa-title {
      writing-mode: horizontal-tb;
      transform: none;
    }
  }
</style>

<div class="page-container">
  <!-- 1. Hero Banner -->
  <section class="services-hero-banner">
    <?php if (!empty($hero['badge'])): ?>
      <span class="badge inline-block mb-3 relative z-10" style="border-color:rgba(255,255,255,0.3);background:rgba(255,255,255,0.12);color:#fff;">
        <?= e($hero['badge']) ?>
      </span>
    <?php endif; ?>
    <h1 class="text-[clamp(2.1rem,4vw,3.3rem)] font-bold mb-4 tracking-[-0.02em] leading-tight relative z-10">
      <?= e($hero['title'] ?? 'End-to-End IT Infrastructure Services') ?>
    </h1>
    <?php if (!empty($hero['subtitle'])): ?>
      <p class="text-white/85 text-lg leading-relaxed max-w-[760px] mx-auto relative z-10">
        <?= e($hero['subtitle']) ?>
      </p>
    <?php endif; ?>
    <div class="services-hero-actions">
      <?php if (!empty($hero['primary_label'])): ?>
        <a class="btn" href="<?= e($resolveHref($hero['primary_href'] ?? '/contact')) ?>">
          <span><?= e($hero['primary_label']) ?></span>
          <?= icon('arrow') ?>
        </a>
      <?php endif; ?>
      <?php if (!empty($hero['secondary_label'])): ?>
        <a class="services-hero-secondary" href="<?= e($resolveHref($hero['secondary_href'] ?? '/reseller-register')) ?>">
          <span><?= e($hero['secondary_label']) ?></span>
          <?= icon('arrow') ?>
        </a>
      <?php endif; ?>
    </div>
  </section>

  <!-- 2. Core Service Pillars -->
  <?php if (!empty($pillarItems)): ?>
  <section class="services-section">
    <div class="text-center max-w-[680px] mx-auto mb-10">
      <?php if (!empty($pillars['badge'])): ?>
        <span class="badge inline-block mb-3"><?= e($pillars['badge']) ?></span>
      <?php endif; ?>
      <h2 class="text-[clamp(1.7rem,3vw,2.4rem)] font-bold text-navy mb-3 tracking-[-0.02em]">
        <?= e($pillars['title'] ?? '') ?>
      </h2>
      <?php if (!empty($pillars['subtitle'])): ?>
        <p class="text-navy-600 text-base leading-relaxed">
          <?= e($pillars['subtitle']) ?>
        </p>
      <?php endif; ?>
    </div>

    <div class="pillars-grid">
      <?php foreach ($pillarItems as $p): ?>
        <article id="<?= e($p['id'] ?? '') ?>" class="standard-card as-3d-card pillar-card services-anchor">
          <div class="pillar-head">
            <div class="pillar-icon"><?= icon($p['icon'] ?? 'shield') ?></div>
            <span class="pillar-tag"><?= e($p['tag'] ?? '') ?></span>
          </div>
          <h3 class="text-xl font-bold text-navy m-0"><?= e($p['title'] ?? '') ?></h3>
          <p class="text-navy-600 text-[0.94rem] leading-relaxed m-0"><?= e($p['summary'] ?? '') ?></p>
          <?php if (!empty($p['points'])): ?>
            <ul class="pillar-list">
              <?php foreach ($p['points'] as $pt): ?>
                <li><?= e($pt) ?></li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
          <?php if (!empty($p['ctaLabel'])): ?>
            <a class="btn w-full justify-center" href="<?= e($resolveHref($p['ctaHref'] ?? '/contact')) ?>">
              <span><?= e($p['ctaLabel']) ?></span>
              <?= icon('arrow') ?>
            </a>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <!-- 3. Technology Specializations -->
  <?php if (!empty($domainItems)): ?>
  <section class="services-section">
    <div class="text-center max-w-[680px] mx-auto mb-10">
      <?php if (!empty($domains['badge'])): ?>
        <span class="badge inline-block mb-3"><?= e($domains['badge']) ?></span>
      <?php endif; ?>
      <h2 class="text-[clamp(1.7rem,3vw,2.4rem)] font-bold text-navy mb-3 tracking-[-0.02em]">
        <?= e($domains['title'] ?? '') ?>
      </h2>
      <?php if (!empty($domains['subtitle'])): ?>
        <p class="text-navy-600 text-base leading-relaxed">
          <?= e($domains['subtitle']) ?>
        </p>
      <?php endif; ?>
    </div>

    <div class="spec-grid<?= count($domainItems) === 5 ? ' spec-grid--5' : '' ?>">
      <?php foreach ($domainItems as $sp): ?>
        <?php
          $href = $resolveHref($sp['href'] ?? '/products');
          $extAttr = !empty($sp['external']) ? ' target="_blank" rel="noopener noreferrer"' : '';
        ?>
        <article class="standard-card as-3d-card spec-card">
          <?php if (!empty($sp['badge'])): ?>
            <span class="badge w-fit"><?= e($sp['badge']) ?></span>
          <?php endif; ?>
          <h3 class="text-xl font-bold text-navy m-0"><?= e($sp['title'] ?? '') ?></h3>
          <p class="text-navy-600 text-[0.94rem] leading-relaxed m-0"><?= e($sp['desc'] ?? '') ?></p>
          <?php if (!empty($sp['linkText'])): ?>
            <a class="spec-link" href="<?= e($href) ?>"<?= $extAttr ?>>
              <span><?= e($sp['linkText']) ?></span>
              <?= icon('arrow') ?>
            </a>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <!-- 4. Value-Added Reseller Enablement -->
  <?php if (!empty($partner['title']) || !empty($perks)): ?>
  <section class="services-section">
    <div class="partner-banner mesh-gradient-bg">
      <div>
        <?php if (!empty($partner['badge'])): ?>
          <span class="badge inline-block mb-3" style="border-color:rgba(255,255,255,0.35);background:rgba(255,255,255,0.12);color:#fff;">
            <?= e($partner['badge']) ?>
          </span>
        <?php endif; ?>
        <h2 class="text-[clamp(1.6rem,3vw,2.25rem)] font-bold mb-3 leading-tight">
          <?= e($partner['title'] ?? '') ?>
        </h2>
        <p class="text-white/85 text-base leading-relaxed mb-6">
          <?= e($partner['description'] ?? '') ?>
        </p>
        <?php if (!empty($partner['cta_label'])): ?>
          <a class="btn" href="<?= e($resolveHref($partner['cta_href'] ?? '/reseller-register')) ?>">
            <span><?= e($partner['cta_label']) ?></span>
            <?= icon('arrow') ?>
          </a>
        <?php endif; ?>
      </div>
      <?php if (!empty($perks)): ?>
        <div class="partner-perks">
          <?php foreach ($perks as $pk): ?>
            <div class="partner-perk">
              <strong><?= e($pk['title'] ?? '') ?></strong>
              <?= e($pk['description'] ?? '') ?>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>
  <?php endif; ?>

  <!-- 5. Engagement Workflow -->
  <?php if (!empty($workflowItems)): ?>
  <section class="services-section">
    <div class="text-center max-w-[660px] mx-auto mb-10">
      <?php if (!empty($workflow['badge'])): ?>
        <span class="badge inline-block mb-3"><?= e($workflow['badge']) ?></span>
      <?php endif; ?>
      <h2 class="text-[clamp(1.7rem,3vw,2.4rem)] font-bold text-navy mb-3 tracking-[-0.02em]">
        <?= e($workflow['title'] ?? '') ?>
      </h2>
    </div>

    <div class="workflow-grid">
      <?php foreach ($workflowItems as $wf): ?>
        <div class="standard-card workflow-card">
          <div class="workflow-num"><?= e($wf['step'] ?? '') ?></div>
          <h3 class="text-lg font-bold text-navy m-0"><?= e($wf['title'] ?? '') ?></h3>
          <p class="text-navy-600 text-sm leading-relaxed m-0"><?= e($wf['desc'] ?? '') ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <!-- 6. Why Choose Us (Knowledge, Warranty, Support, Availability) -->
  <?php if (!empty($kwsaItems)): ?>
  <section class="services-section">
    <div class="kwsa-grid">
      <div class="kwsa-intro">
        <?php if (!empty($kwsa['watermark'])): ?>
          <span class="kwsa-watermark" aria-hidden="true"><?= e($kwsa['watermark']) ?></span>
        <?php endif; ?>
        <?php if (!empty($kwsa['badge'])): ?>
          <span class="badge inline-block mb-3 relative z-10"><?= e($kwsa['badge']) ?></span>
        <?php endif; ?>
        <h2 class="text-[clamp(1.75rem,3vw,2.4rem)] font-bold text-navy mb-3 tracking-[-0.02em] leading-tight uppercase relative z-10">
          <?= e($kwsa['title'] ?? '') ?>
        </h2>
        <p class="text-navy-600 text-base leading-relaxed mb-6 relative z-10">
          <?= e($kwsa['description'] ?? '') ?>
        </p>
        <?php if (!empty($kwsa['cta_label'])): ?>
          <a class="btn relative z-10" href="<?= e($resolveHref($kwsa['cta_href'] ?? '/reseller-register')) ?>">
            <span><?= e($kwsa['cta_label']) ?></span>
            <?= icon('arrow') ?>
          </a>
        <?php endif; ?>
      </div>

      <div class="kwsa-container" id="kwsa-container">
        <?php foreach ($kwsaItems as $idx => $item): ?>
          <?php $expanded = $idx === 0; ?>
          <div class="kwsa-card<?= $expanded ? ' is-expanded' : '' ?>"
               data-kwsa="<?= e($item['key'] ?? '') ?>"
               tabindex="0"
               role="button"
               aria-expanded="<?= $expanded ? 'true' : 'false' ?>">
            <div class="kwsa-icon"><?= icon($item['icon'] ?? 'bulb') ?></div>
            <h3 class="kwsa-title"><?= e($item['title'] ?? '') ?></h3>
            <p class="kwsa-desc"><?= e($item['desc'] ?? '') ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const kwsaCards = document.querySelectorAll('.kwsa-card');
  const activateKwsa = (target) => {
    kwsaCards.forEach((c) => {
      const active = c === target;
      c.classList.toggle('is-expanded', active);
      c.setAttribute('aria-expanded', active ? 'true' : 'false');
    });
  };
  kwsaCards.forEach((card) => {
    card.addEventListener('click', () => activateKwsa(card));
    card.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        activateKwsa(card);
      }
    });
  });
});
</script>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/layout/base.php';
