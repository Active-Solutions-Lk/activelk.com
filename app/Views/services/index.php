<?php
use App\Models\Setting;

$title = "Services & Support | Active Solutions";
$description = "End-to-end IT infrastructure services in Sri Lanka: consulting & solution design, turnkey installation & integration, 24/7 SLA support, and reseller enablement.";

$contactEmail = Setting::get('contact_email', 'sales@activelk.com');
$contactPhone = Setting::get('contact_phone', '011 2 818 691');
$officeAddress = Setting::get('head_office_address', '32/2-2/1, Nandimithra Place, Colombo 06, Sri Lanka');
$phoneClean = preg_replace('/[^0-9+]/', '', $contactPhone);

$pillars = [
    [
        'id' => 'consulting',
        'icon' => 'bulb',
        'tag' => '01 / Architecture',
        'title' => 'Consulting & Solution Design',
        'summary' => 'Pre-sales technical advisory and capacity planning tailored for on-premise, cloud, and hybrid-cloud enterprise environments.',
        'points' => [
            'Storage sizing & SAN/NAS workload assessment',
            'Business continuity & Disaster Recovery (DR) architecture',
            'Network security, routing & managed Wi-Fi planning',
            'Bill of Materials (BoM) & multi-brand integration design',
        ],
        'ctaLabel' => 'Book a Consultation',
        'ctaHref' => '/contact?reason=consulting',
    ],
    [
        'id' => 'installation',
        'icon' => 'shield',
        'tag' => '02 / Deployment',
        'title' => 'Installation & Integration',
        'summary' => 'Seamless turnkey deployment and configuration so hardware and software embed cleanly into your corporate infrastructure.',
        'points' => [
            'Pre-deployment QA testing in local lab environments',
            'On-site & remote setup, data migration, and cutover',
            'Multi-site file sync, VPN & firewall policy configuration',
            'IP surveillance & SYNALYZE log monitoring integration',
        ],
        'ctaLabel' => 'Schedule Deployment',
        'ctaHref' => '/contact?reason=installation',
    ],
    [
        'id' => 'support',
        'icon' => 'headset',
        'tag' => '03 / Lifecycle Care',
        'title' => 'Support & Maintenance',
        'summary' => 'Localized technical support backed by trained engineers, local spares inventory, and flexible SLA coverage.',
        'points' => [
            'Up to 24/7 support packages for mission-critical workloads',
            'Advanced Warranty Replacement (AWR) on eligible tiers',
            'Local spares stock & dedicated RMA warranty handling',
            'Direct VIP support channel via vipsupport@activelk.com',
        ],
        'ctaLabel' => 'Request Support Plan',
        'ctaHref' => '/contact?reason=support',
    ],
];

$specializations = [
    [
        'badge' => 'Synology',
        'title' => 'Data Storage & Hybrid Cloud',
        'desc' => 'High-availability SAN/NAS clusters, immutable snapshots, and hybrid-cloud sync engineered for zero-bottleneck team collaboration.',
        'href' => '/products?brand=synology',
        'linkText' => 'Explore Synology NAS',
    ],
    [
        'badge' => 'Acronis',
        'title' => 'Disaster Recovery & Cyber Protection',
        'desc' => 'Unified endpoint, server, and Microsoft 365 backup paired with AI-driven anti-ransomware defense and rapid DR failover.',
        'href' => '/products?brand=acronis',
        'linkText' => 'Explore Acronis',
    ],
    [
        'badge' => 'BDCOM',
        'title' => 'Enterprise Switching & Core Networks',
        'desc' => 'High-density managed and PoE enterprise switches engineered for reliable campus, CCTV, and data-center switching.',
        'href' => '/products?brand=bdcom',
        'linkText' => 'Explore BDCOM Switches',
    ],
    [
        'badge' => 'DrayTek',
        'title' => 'Secure Routing, VPN & Managed Wi-Fi',
        'desc' => 'Multi-WAN VPN routers, robust firewalls, and centralized AP/switch management for branches and growing teams.',
        'href' => '/products?brand=draytek',
        'linkText' => 'Explore DrayTek Routers',
    ],
    [
        'badge' => 'SYNALYZE',
        'title' => 'Surveillance & Audit Analytics',
        'desc' => 'Centralized IP camera management and real-time NAS file-event auditing with instant alerts and compliance-ready reporting.',
        'href' => 'https://www.synalyze.net/',
        'external' => true,
        'linkText' => 'Visit SYNALYZE',
    ],
];

$workflow = [
    ['step' => '01', 'title' => 'Discovery & Sizing', 'desc' => 'We map your storage growth, user concurrency, security posture, and recovery objectives.'],
    ['step' => '02', 'title' => 'Architecture & PoC', 'desc' => 'Our pre-sales engineers design the solution and validate compatibility in local test labs.'],
    ['step' => '03', 'title' => 'Deployment & QA', 'desc' => 'Certified specialists handle installation, migration, hardening, and team handover.'],
    ['step' => '04', 'title' => 'Lifecycle & VIP SLA', 'desc' => 'Ongoing maintenance, local spares, AWR swaps, and proactive VIP support keep you online.'],
];

$kwsa = [
    [
        'key' => 'knowledge',
        'icon' => 'bulb',
        'title' => 'Knowledge',
        'desc' => 'We have unrivaled knowledge; our expert team of professionals is capable of providing solutions for all your network and infrastructure needs.',
    ],
    [
        'key' => 'warranty',
        'icon' => 'shield',
        'title' => 'Warranty',
        'desc' => 'Being your trusted IT partner for more than a decade, we are committed to delivering one- to five-year warranty coverage across our products, backed by local spares.',
    ],
    [
        'key' => 'support',
        'icon' => 'headset',
        'title' => 'Support',
        'desc' => 'Our in-house team of experts is dedicated to delivering indisputable support service beyond your expectations whenever your business requires it.',
    ],
    [
        'key' => 'availability',
        'icon' => 'sparkle',
        'title' => 'Availability',
        'desc' => 'We never put you in trouble—maintaining ready local stock, spares availability, and dedicated technical resources to ensure continuous operational readiness.',
    ],
];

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
    margin-top: 2rem;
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
    grid-template-columns: repeat(6, minmax(0, 1fr));
    gap: 1.5rem;
    margin-top: 2rem;
  }
  .spec-card {
    grid-column: span 2;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    padding: 1.85rem;
  }
  .spec-card:nth-child(4),
  .spec-card:nth-child(5) {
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
    grid-template-columns: repeat(4, minmax(0, 1fr));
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
  .support-strip {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 1.25rem;
  }
  .support-box {
    padding: 1.6rem;
    display: flex;
    flex-direction: column;
    gap: 0.35rem;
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
    .partner-banner,
    .workflow-grid,
    .support-strip,
    .kwsa-grid {
      grid-template-columns: 1fr;
    }
    .spec-card,
    .spec-card:nth-child(4),
    .spec-card:nth-child(5) {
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
    <span class="badge inline-block mb-3 relative z-10" style="border-color:rgba(255,255,255,0.3);background:rgba(255,255,255,0.12);color:#fff;">
      Value-Added Services &amp; Support
    </span>
    <h1 class="text-[clamp(2.1rem,4vw,3.3rem)] font-bold mb-4 tracking-[-0.02em] leading-tight relative z-10">
      End-to-End IT Infrastructure Services
    </h1>
    <p class="text-white/85 text-lg leading-relaxed max-w-[760px] mx-auto relative z-10">
      Operating since 2003, Active Solutions goes beyond hardware supply—delivering architecture consulting, certified deployment, local spares, and 24/7 enterprise support across Sri Lanka.
    </p>
    <div class="services-hero-actions">
      <a class="btn" href="<?= url('/contact') ?>">
        <span>Request a Consultation</span>
        <?= icon('arrow') ?>
      </a>
      <a class="services-hero-secondary" href="<?= url('/reseller-register') ?>">
        <span>Partner With Us</span>
        <?= icon('arrow') ?>
      </a>
    </div>
  </section>

  <!-- 2. Core Service Pillars -->
  <section class="services-section">
    <div class="text-center max-w-[680px] mx-auto mb-10">
      <span class="badge inline-block mb-3">Core Capabilities</span>
      <h2 class="text-[clamp(1.7rem,3vw,2.4rem)] font-bold text-navy mb-3 tracking-[-0.02em]">
        Complete Lifecycle Infrastructure Delivery
      </h2>
      <p class="text-navy-600 text-base leading-relaxed">
        From initial sizing and PoC validation to mission-critical maintenance and Advanced Warranty Replacements.
      </p>
    </div>

    <div class="pillars-grid">
      <?php foreach ($pillars as $p): ?>
        <article id="<?= e($p['id']) ?>" class="standard-card as-3d-card pillar-card services-anchor">
          <div class="pillar-head">
            <div class="pillar-icon"><?= icon($p['icon']) ?></div>
            <span class="pillar-tag"><?= e($p['tag']) ?></span>
          </div>
          <h3 class="text-xl font-bold text-navy m-0"><?= e($p['title']) ?></h3>
          <p class="text-navy-600 text-[0.94rem] leading-relaxed m-0"><?= e($p['summary']) ?></p>
          <ul class="pillar-list">
            <?php foreach ($p['points'] as $pt): ?>
              <li><?= e($pt) ?></li>
            <?php endforeach; ?>
          </ul>
          <a class="btn w-full justify-center" href="<?= url($p['ctaHref']) ?>">
            <span><?= e($p['ctaLabel']) ?></span>
            <?= icon('arrow') ?>
          </a>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- 3. Technology Specializations -->
  <section class="services-section">
    <div class="text-center max-w-[680px] mx-auto mb-10">
      <span class="badge inline-block mb-3">Technology Domains</span>
      <h2 class="text-[clamp(1.7rem,3vw,2.4rem)] font-bold text-navy mb-3 tracking-[-0.02em]">
        Specialized Across Every Layer
      </h2>
      <p class="text-navy-600 text-base leading-relaxed">
        Backed by sole agencies and authorized partnerships with globally trusted enterprise brands.
      </p>
    </div>

    <div class="spec-grid">
      <?php foreach ($specializations as $sp): ?>
        <?php
          $href = !empty($sp['external']) ? $sp['href'] : url($sp['href']);
          $extAttr = !empty($sp['external']) ? ' target="_blank" rel="noopener noreferrer"' : '';
        ?>
        <article class="standard-card as-3d-card spec-card">
          <span class="badge w-fit"><?= e($sp['badge']) ?></span>
          <h3 class="text-xl font-bold text-navy m-0"><?= e($sp['title']) ?></h3>
          <p class="text-navy-600 text-[0.94rem] leading-relaxed m-0"><?= e($sp['desc']) ?></p>
          <a class="spec-link" href="<?= e($href) ?>"<?= $extAttr ?>>
            <span><?= e($sp['linkText']) ?></span>
            <?= icon('arrow') ?>
          </a>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- 4. Value-Added Reseller Enablement -->
  <section class="services-section">
    <div class="partner-banner mesh-gradient-bg">
      <div>
        <span class="badge inline-block mb-3" style="border-color:rgba(255,255,255,0.35);background:rgba(255,255,255,0.12);color:#fff;">
          Channel &amp; Reseller Ecosystem
        </span>
        <h2 class="text-[clamp(1.6rem,3vw,2.25rem)] font-bold mb-3 leading-tight">
          Built to Empower Sri Lanka’s Reseller Network
        </h2>
        <p class="text-white/85 text-base leading-relaxed mb-6">
          We equip system integrators and channel partners with pre-sales engineering, hands-on training, test environments, and local warranty infrastructure to win enterprise deployments.
        </p>
        <a class="btn" href="<?= url('/reseller-register') ?>">
          <span>Register as a Re-Seller</span>
          <?= icon('arrow') ?>
        </a>
      </div>
      <div class="partner-perks">
        <div class="partner-perk">
          <strong>Technical Training</strong>
          Partner enablement sessions &amp; product certification guidance.
        </div>
        <div class="partner-perk">
          <strong>Local Test Labs</strong>
          Pre-sales PoC validation and rigorous QA testing before rollout.
        </div>
        <div class="partner-perk">
          <strong>Local Spares &amp; AWR</strong>
          Rapid hardware replacement and local spares to minimize downtime.
        </div>
        <div class="partner-perk">
          <strong>Knowledge Base &amp; VIP</strong>
          Dedicated engineering escalation and VIP partner support desk.
        </div>
      </div>
    </div>
  </section>

  <!-- 5. Engagement Workflow -->
  <section class="services-section">
    <div class="text-center max-w-[660px] mx-auto mb-10">
      <span class="badge inline-block mb-3">How We Deliver</span>
      <h2 class="text-[clamp(1.7rem,3vw,2.4rem)] font-bold text-navy mb-3 tracking-[-0.02em]">
        Our 4-Step Service Process
      </h2>
    </div>

    <div class="workflow-grid">
      <?php foreach ($workflow as $wf): ?>
        <div class="standard-card workflow-card">
          <div class="workflow-num"><?= e($wf['step']) ?></div>
          <h3 class="text-lg font-bold text-navy m-0"><?= e($wf['title']) ?></h3>
          <p class="text-navy-600 text-sm leading-relaxed m-0"><?= e($wf['desc']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- 6. Why Choose Us (Knowledge, Warranty, Support, Availability) -->
  <section class="services-section">
    <div class="kwsa-grid">
      <div class="kwsa-intro">
        <span class="kwsa-watermark" aria-hidden="true">WHY CHOOSE US</span>
        <span class="badge inline-block mb-3 relative z-10">Why Choose Us</span>
        <h2 class="text-[clamp(1.75rem,3vw,2.4rem)] font-bold text-navy mb-3 tracking-[-0.02em] leading-tight uppercase relative z-10">
          We Are Experts in the IT Industry
        </h2>
        <p class="text-navy-600 text-base leading-relaxed mb-6 relative z-10">
          Our diverse expertise in IT solutions has helped us and our clients leverage higher efficiencies in their IT infrastructure investments.
        </p>
        <a class="btn relative z-10" href="<?= url('/reseller-register') ?>">
          <span>Re-Seller Register</span>
          <?= icon('arrow') ?>
        </a>
      </div>

      <div class="kwsa-container" id="kwsa-container">
        <?php foreach ($kwsa as $idx => $item): ?>
          <?php $expanded = $idx === 0; ?>
          <div class="kwsa-card<?= $expanded ? ' is-expanded' : '' ?>"
               data-kwsa="<?= e($item['key']) ?>"
               tabindex="0"
               role="button"
               aria-expanded="<?= $expanded ? 'true' : 'false' ?>">
            <div class="kwsa-icon"><?= icon($item['icon']) ?></div>
            <h3 class="kwsa-title"><?= e($item['title']) ?></h3>
            <p class="kwsa-desc"><?= e($item['desc']) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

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
