<?php
use App\Models\CareerPost;

$posts        = $posts ?? [];
$departments  = $departments ?? [];
$selectedDept = $selectedDept ?? 'all';
$selectedType = $selectedType ?? 'all';
$searchQuery  = $searchQuery ?? '';
$careersEmail = $careersEmail ?? 'sales@activelk.com';

$title       = 'Careers | Active Solutions';
$description = 'Explore career opportunities at Active Solutions — join Sri Lanka’s trusted IT value-added distributor in enterprise storage, networking, and cyber protection.';

$typeLabels = CareerPost::EMPLOYMENT_TYPES;
$modeLabels = CareerPost::WORK_MODES;

$generalMailto = 'mailto:' . $careersEmail
    . '?subject=' . rawurlencode('General Career Application - Active Solutions')
    . '&body=' . rawurlencode("Hello Active Solutions HR Team,\n\nI would like to express my interest in joining Active Solutions. Please find my CV attached.\n\nBest regards,");

ob_start();
?>
<style>
  /* ===== Careers Page Layout & Components gonna be test again ===== */
  .careers-section {
    margin-bottom: 3.75rem;
  }
  .careers-hero-header {
    max-width: 780px;
    margin-bottom: 2.25rem;
  }
  .careers-h1 {
    font-size: clamp(2.1rem, 4vw, 3.25rem);
    font-weight: 800;
    line-height: 1.15;
    letter-spacing: -0.02em;
    color: #081225;
    margin: 0.75rem 0 1rem;
  }
  .careers-lead {
    font-size: 1.08rem;
    line-height: 1.7;
    color: #475569;
    margin: 0 0 1.25rem;
  }
  .careers-hero-meta {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.85rem;
    font-size: 0.85rem;
    color: #475569;
  }
  .careers-open-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    padding: 0.4rem 0.95rem;
    border-radius: 999px;
    background: linear-gradient(135deg, rgba(42, 139, 255, 0.14), rgba(10, 92, 255, 0.06));
    border: 1px solid rgba(10, 92, 255, 0.22);
    color: #0a5cff;
    font-weight: 700;
    font-size: 0.82rem;
  }
  .careers-perks-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 1.5rem;
  }
  .careers-perk-card {
    position: relative;
    overflow: hidden;
    padding: 1.85rem 1.6rem;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
  }
  .careers-perk-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #2a8bff, #0a5cff);
    opacity: 0.85;
  }
  .careers-perk-icon {
    width: 46px;
    height: 46px;
    border-radius: 13px;
    background: linear-gradient(135deg, rgba(42, 139, 255, 0.14), rgba(10, 92, 255, 0.06));
    border: 1px solid rgba(10, 92, 255, 0.18);
    color: #0a5cff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }
  .careers-perk-title {
    font-size: 1.05rem;
    font-weight: 700;
    color: #081225;
    margin: 0;
  }
  .careers-perk-desc {
    font-size: 0.92rem;
    line-height: 1.65;
    color: #475569;
    margin: 0;
  }

  /* Section Header */
  .careers-list-header {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    justify-content: space-between;
    gap: 1rem;
    margin-bottom: 1.5rem;
  }
  .careers-section-title {
    font-size: clamp(1.6rem, 2.8vw, 2.15rem);
    font-weight: 800;
    color: #081225;
    margin: 0 0 0.35rem;
  }
  .careers-section-sub {
    font-size: 0.95rem;
    color: #64748b;
    margin: 0;
  }
  .careers-general-link {
    font-size: 0.9rem;
    font-weight: 700;
    color: #0a5cff;
    text-decoration: none;
  }
  .careers-general-link:hover {
    text-decoration: underline;
  }

  /* Filter Bar */
  .careers-filter-card {
    padding: 1.15rem 1.35rem;
    margin-bottom: 2rem;
  }
  .careers-filter-form {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
  }
  .careers-dept-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
  }
  .careers-dept-pill {
    padding: 0.48rem 1rem;
    border-radius: 999px;
    font-size: 0.82rem;
    font-weight: 600;
    text-decoration: none;
    border: 1px solid #cbd5e1;
    color: #334155;
    background: #f8fafc;
    transition: all 0.18s ease;
  }
  .careers-dept-pill:hover {
    border-color: #0a5cff;
    color: #0a5cff;
    background: #eff6ff;
  }
  .careers-dept-pill.is-active {
    background: linear-gradient(135deg, #2a8bff, #0a5cff);
    border-color: #0a5cff;
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(10, 92, 255, 0.24);
  }
  .careers-filter-controls {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.65rem;
  }
  .careers-select,
  .careers-input {
    height: 42px;
    padding: 0 0.9rem;
    border-radius: 10px;
    border: 1px solid rgba(11, 44, 89, 0.18);
    background: #ffffff;
    color: #0f172a;
    font-family: inherit;
    font-size: 0.86rem;
    font-weight: 500;
    outline: none;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
  }
  .careers-select:focus,
  .careers-input:focus {
    border-color: #0a5cff;
    box-shadow: 0 0 0 3px rgba(10, 92, 255, 0.12);
  }
  .careers-input {
    min-width: 220px;
  }
  .careers-search-btn {
    height: 42px;
    padding: 0 1.25rem;
    font-size: 0.85rem;
    cursor: pointer;
    border: none;
  }

  /* Job Cards Grid */
  .careers-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1.5rem;
  }
  .career-card {
    padding: 1.75rem;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 1.25rem;
  }
  .career-card.is-featured {
    border-color: rgba(10, 92, 255, 0.38);
    background: linear-gradient(180deg, #f5f9ff 0%, #ffffff 42%);
  }
  .career-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 0.45rem;
    margin-bottom: 0.85rem;
  }
  .career-meta-pill {
    display: inline-flex;
    align-items: center;
    padding: 0.28rem 0.72rem;
    border-radius: 999px;
    font-size: 0.75rem;
    font-weight: 600;
    background: #f1f5f9;
    color: #334155;
  }
  .career-meta-pill--dept {
    background: #eff6ff;
    color: #0a5cff;
  }
  .career-meta-pill--featured {
    background: #fef3c7;
    color: #b45309;
  }
  .career-card-title {
    font-size: 1.22rem;
    font-weight: 700;
    margin: 0 0 0.5rem;
    line-height: 1.35;
  }
  .career-card-title a {
    color: #081225;
    text-decoration: none;
  }
  .career-card-title a:hover {
    color: #0a5cff;
  }
  .career-card-summary {
    font-size: 0.92rem;
    line-height: 1.6;
    color: #475569;
    margin: 0;
  }
  .career-card-footer {
    padding-top: 1rem;
    border-top: 1px solid #e2e8f0;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
  }
  .career-card-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 0.4rem 1rem;
    font-size: 0.8rem;
    color: #64748b;
  }
  .career-card-cta {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    font-size: 0.88rem;
    font-weight: 700;
    color: #0a5cff;
    text-decoration: none;
  }
  .career-card-cta:hover {
    text-decoration: underline;
  }

  /* Empty State */
  .careers-empty {
    padding: 3rem 2rem;
    text-align: center;
  }
  .careers-empty h3 {
    font-size: 1.3rem;
    font-weight: 700;
    color: #081225;
    margin: 0 0 0.6rem;
  }
  .careers-empty p {
    font-size: 0.95rem;
    line-height: 1.65;
    color: #64748b;
    max-width: 560px;
    margin: 0 auto 1.5rem;
  }
  .careers-empty-actions {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 0.85rem;
  }
  .careers-empty-actions .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.6rem;
  }
  .careers-btn-outline {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: 44px;
    padding: 0 1.35rem;
    border-radius: 999px;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #334155;
    font-size: 0.88rem;
    font-weight: 600;
    text-decoration: none;
  }
  .careers-btn-outline:hover {
    background: #f8fafc;
    border-color: #94a3b8;
  }

  /* Bottom Banner */
  .careers-banner {
    border-radius: 22px;
    padding: clamp(2rem, 4vw, 3.25rem);
    color: #ffffff;
    text-align: center;
    position: relative;
    overflow: hidden;
  }
  .careers-banner h2 {
    font-size: clamp(1.45rem, 2.8vw, 2.1rem);
    font-weight: 800;
    margin: 0 0 0.75rem;
    color: #ffffff;
  }
  .careers-banner p {
    font-size: 0.98rem;
    line-height: 1.65;
    color: rgba(255, 255, 255, 0.84);
    max-width: 620px;
    margin: 0 auto 1.5rem;
  }

  @media (max-width: 960px) {
    .careers-perks-grid,
    .careers-grid {
      grid-template-columns: 1fr;
    }
    .careers-filter-controls {
      width: 100%;
    }
    .careers-input {
      flex: 1;
      min-width: 0;
    }
  }
</style>

<div class="page-container">
  <!-- 1. Hero Header -->
  <section class="careers-section">
    <div class="careers-hero-header">
      <span class="badge inline-block">Careers at Active Solutions</span>
      <h1 class="careers-h1">
        Build Sri Lanka’s Enterprise Technology Future With Us
      </h1>
      <p class="careers-lead">
        Join a team of storage, networking, and cybersecurity specialists partnering with global leaders like Synology, BDCOM, DrayTek, and Acronis.
      </p>
      <div class="careers-hero-meta">
        <span class="careers-open-pill">
          <?= count($posts) ?> Open <?= count($posts) === 1 ? 'Position' : 'Positions' ?>
        </span>
        <span>Colombo 06, Sri Lanka · Enterprise IT Value-Added Distributor</span>
      </div>
    </div>

    <!-- 2. Perks / Culture Cards -->
    <div class="careers-perks-grid">
      <div class="standard-card as-3d-card careers-perk-card">
        <div class="careers-perk-icon"><?= icon('bulb') ?></div>
        <h2 class="careers-perk-title">Global Vendor Certifications</h2>
        <p class="careers-perk-desc">
          Gain hands-on training and vendor-backed certifications across enterprise NAS, switching, routing, and backup ecosystems.
        </p>
      </div>

      <div class="standard-card as-3d-card careers-perk-card">
        <div class="careers-perk-icon"><?= icon('shield') ?></div>
        <h2 class="careers-perk-title">Real Enterprise Impact</h2>
        <p class="careers-perk-desc">
          Work on mission-critical infrastructure deployments for banks, telcos, SMBs, and channel partners across Sri Lanka.
        </p>
      </div>

      <div class="standard-card as-3d-card careers-perk-card">
        <div class="careers-perk-icon"><?= icon('headset') ?></div>
        <h2 class="careers-perk-title">Collaborative Growth</h2>
        <p class="careers-perk-desc">
          Direct mentorship from senior engineers, clear career progression, and a supportive, high-ownership work environment.
        </p>
      </div>
    </div>
  </section>

  <!-- 3. Open Positions & Filter Bar -->
  <section class="careers-section">
    <div class="careers-list-header">
      <div>
        <h2 class="careers-section-title">Open Positions</h2>
        <p class="careers-section-sub">Filter by department, employment type, or keyword to find your next role.</p>
      </div>
    </div>

    <div class="standard-card careers-filter-card">
      <form method="GET" action="<?= url('/careers') ?>" class="careers-filter-form">
        <div class="careers-dept-pills">
          <?php
            $allUrl = url('/careers') . ($selectedType !== 'all' || $searchQuery !== '' ? '?' . http_build_query(array_filter([
                'type' => $selectedType !== 'all' ? $selectedType : null,
                'q'    => $searchQuery !== '' ? $searchQuery : null,
            ])) : '');
          ?>
          <a href="<?= e($allUrl) ?>" class="careers-dept-pill <?= strtolower($selectedDept) === 'all' ? 'is-active' : '' ?>">
            All Departments
          </a>
          <?php foreach ($departments as $dept): ?>
            <?php
              $deptParams = array_filter([
                  'department' => $dept,
                  'type'       => $selectedType !== 'all' ? $selectedType : null,
                  'q'          => $searchQuery !== '' ? $searchQuery : null,
              ]);
              $deptUrl = url('/careers') . '?' . http_build_query($deptParams);
            ?>
            <a href="<?= e($deptUrl) ?>" class="careers-dept-pill <?= strtolower($selectedDept) === strtolower($dept) ? 'is-active' : '' ?>">
              <?= e($dept) ?>
            </a>
          <?php endforeach; ?>
        </div>

        <div class="careers-filter-controls">
          <?php if ($selectedDept !== 'all'): ?>
            <input type="hidden" name="department" value="<?= e($selectedDept) ?>">
          <?php endif; ?>
          <select name="type" onchange="this.form.submit()" class="careers-select" aria-label="Employment Type">
            <option value="all" <?= $selectedType === 'all' ? 'selected' : '' ?>>All Types</option>
            <?php foreach ($typeLabels as $key => $label): ?>
              <option value="<?= e($key) ?>" <?= $selectedType === $key ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
          <input
            type="text"
            name="q"
            value="<?= e($searchQuery) ?>"
            placeholder="Search role or location..."
            class="careers-input"
          >
          <button type="submit" class="btn careers-search-btn">Search</button>
        </div>
      </form>
    </div>

    <?php if (empty($posts)): ?>
      <div class="standard-card careers-empty">
        <h3>No matching openings right now</h3>
        <p>
          <?php if ($selectedDept !== 'all' || $selectedType !== 'all' || $searchQuery !== ''): ?>
            Try clearing your filters, or send your CV directly to our HR team for upcoming opportunities.
          <?php else: ?>
            We’re always happy to meet talented engineers, pre-sales specialists, and channel professionals. Send us your CV and we’ll keep you in mind.
          <?php endif; ?>
        </p>
        <div class="careers-empty-actions">
          <?php if ($selectedDept !== 'all' || $selectedType !== 'all' || $searchQuery !== ''): ?>
            <a href="<?= url('/careers') ?>" class="careers-btn-outline">View All Openings</a>
          <?php endif; ?>
          <a href="<?= e($generalMailto) ?>" class="btn">
            <?= icon('mail') ?>
            <span>Send Your CV</span>
          </a>
        </div>
      </div>
    <?php else: ?>
      <div class="careers-grid">
        <?php foreach ($posts as $post): ?>
          <?php
            $empLabel   = $typeLabels[$post['employment_type'] ?? 'full_time'] ?? 'Full-Time';
            $modeLabel  = $modeLabels[$post['work_mode'] ?? 'onsite'] ?? 'Onsite';
            $isFeatured = !empty($post['is_featured']);
          ?>
          <article class="standard-card as-3d-card career-card <?= $isFeatured ? 'is-featured' : '' ?>">
            <div>
              <?php if (!empty($post['image'])): ?>
                <a href="<?= url('/careers/' . urlencode($post['slug'])) ?>" style="display:block; margin-bottom:1rem; border-radius:12px; overflow:hidden; border:1px solid #e2e8f0; background:#f8fafc;">
                  <img src="<?= asset($post['image']) ?>" alt="<?= e($post['title']) ?>" style="width:100%; max-height:260px; object-fit:contain; display:block;">
                </a>
              <?php endif; ?>
              <div class="career-pills">
                <span class="career-meta-pill career-meta-pill--dept"><?= e($post['department']) ?></span>
                <span class="career-meta-pill"><?= e($empLabel) ?></span>
                <span class="career-meta-pill"><?= e($modeLabel) ?></span>
                <?php if ($isFeatured): ?>
                  <span class="career-meta-pill career-meta-pill--featured">Featured</span>
                <?php endif; ?>
              </div>

              <h3 class="career-card-title">
                <a href="<?= url('/careers/' . urlencode($post['slug'])) ?>">
                  <?= e($post['title']) ?>
                </a>
              </h3>

              <?php if (!empty($post['summary'])): ?>
                <p class="career-card-summary"><?= e($post['summary']) ?></p>
              <?php endif; ?>
            </div>

            <div class="career-card-footer">
              <div class="career-card-meta">
                <span>📍 <?= e($post['location'] ?: 'Colombo, Sri Lanka') ?></span>
                <?php if (!empty($post['experience_level'])): ?>
                  <span>💼 <?= e($post['experience_level']) ?></span>
                <?php endif; ?>
                <?php if (!empty($post['application_deadline'])): ?>
                  <span>⏳ Deadline :  <?= e(date('M j, Y', strtotime($post['application_deadline']))) ?></span>
                <?php endif; ?>
              </div>

              <a href="<?= url('/careers/' . urlencode($post['slug'])) ?>" class="career-card-cta">
                <span>View Role</span>
                <?= icon('arrow') ?>
              </a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

  <!-- 4. General Application Banner -->
  <section class="careers-section" style="margin-bottom: 1rem;">
    <div class="careers-banner mesh-gradient-bg">
      <h2>Passionate about enterprise IT?</h2>
      <p>
        Even if your ideal role isn’t listed above, we’d love to hear from you. Send your CV from your own email to <strong><?= e($careersEmail) ?></strong> and tell us how you can make an impact.
      </p>
      <div class="careers-empty-actions">
        <a href="<?= e($generalMailto) ?>" class="btn">
          <?= icon('mail') ?>
          <span>Send Your CV</span>
        </a>
      </div>
    </div>
  </section>
</div>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/layout/base.php';
