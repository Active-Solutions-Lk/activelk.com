<?php
use App\Models\CareerPost;

$post       = $post ?? [];
$applyEmail = $applyEmail ?? 'sales@activelk.com';

$empLabel  = CareerPost::EMPLOYMENT_TYPES[$post['employment_type'] ?? 'full_time'] ?? 'Full-Time';
$modeLabel = CareerPost::WORK_MODES[$post['work_mode'] ?? 'onsite'] ?? 'Onsite';

$title       = ($post['title'] ?? 'Career Opportunity') . ' | Careers | Active Solutions';
$description = $post['summary'] ?? 'Explore this career opportunity at Active Solutions in Sri Lanka.';

$mailSubject = 'Application: ' . ($post['title'] ?? 'Position');
$mailBody    = "Hello Active Solutions Hiring Team,\n\nI am writing to apply for the "
    . ($post['title'] ?? 'position')
    . " role.\n\nPlease find my CV attached.\n\nName:\nPhone:\nNotice Period / Availability:\n\nBest regards,";
$mailtoHref  = 'mailto:' . $applyEmail
    . '?subject=' . rawurlencode($mailSubject)
    . '&body=' . rawurlencode($mailBody);

ob_start();
?>
<style>
  .career-detail-header {
    padding-top: 1.75rem;
    margin-bottom: 2.25rem;
  }
  .career-breadcrumb {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.45rem;
    font-size: 0.82rem;
    color: #64748b;
    margin-bottom: 1rem;
  }
  .career-breadcrumb a {
    color: #0a5cff;
    text-decoration: none;
    font-weight: 600;
  }
  .career-breadcrumb a:hover {
    text-decoration: underline;
  }
  .career-detail-badges {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-bottom: 0.9rem;
  }
  .career-detail-pill {
    display: inline-flex;
    align-items: center;
    padding: 0.32rem 0.8rem;
    border-radius: 999px;
    font-size: 0.78rem;
    font-weight: 600;
    background: #f1f5f9;
    color: #334155;
  }
  .career-detail-pill--dept {
    background: #eff6ff;
    color: #0a5cff;
  }
  .career-detail-h1 {
    font-size: clamp(1.9rem, 3.6vw, 2.85rem);
    font-weight: 800;
    color: #081225;
    line-height: 1.18;
    margin: 0 0 0.85rem;
  }
  .career-detail-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem 1.5rem;
    font-size: 0.9rem;
    color: #475569;
  }
  .career-detail-grid {
    display: grid;
    grid-template-columns: 1fr 350px;
    gap: 2rem;
    align-items: start;
  }
  .career-detail-main {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
  }
  .career-section-card {
    padding: 1.85rem;
  }
  .career-section-card h2 {
    font-size: 1.15rem;
    font-weight: 700;
    color: #081225;
    margin: 0 0 0.9rem;
  }
  .career-overview-text {
    font-size: 0.96rem;
    line-height: 1.75;
    color: #334155;
    white-space: pre-line;
  }
  .career-list {
    margin: 0;
    padding: 0;
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    color: #334155;
    font-size: 0.95rem;
    line-height: 1.65;
  }
  .career-list li {
    position: relative;
    padding-left: 1.75rem;
  }
  .career-list li::before {
    content: "✓";
    position: absolute;
    left: 0;
    top: 0.2rem;
    width: 1.2rem;
    height: 1.2rem;
    border-radius: 999px;
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    color: #0a5cff;
    font-size: 0.72rem;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    line-height: 1;
  }
  .career-apply-card {
    padding: 1.75rem;
    position: sticky;
    top: 6.25rem;
    border-color: rgba(10, 92, 255, 0.24);
  }
  .career-apply-eyebrow {
    display: block;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #0a5cff;
    margin-bottom: 0.35rem;
  }
  .career-apply-title {
    font-size: 1.25rem;
    font-weight: 800;
    color: #081225;
    margin: 0 0 0.5rem;
  }
  .career-apply-desc {
    font-size: 0.88rem;
    line-height: 1.6;
    color: #475569;
    margin: 0 0 1.25rem;
  }
  .career-apply-btn {
    display: inline-flex;
    align-items: center;
    width: 100%;
    justify-content: center;
    gap: 0.6rem;
    height: 48px;
    font-size: 0.92rem;
    margin-bottom: 1rem;
  }
  .career-email-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 0.85rem 1rem;
    margin-bottom: 1rem;
  }
  .career-email-label {
    font-size: 0.7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #64748b;
    margin-bottom: 0.3rem;
  }
  .career-email-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
  }
  .career-email-code {
    font-size: 0.82rem;
    font-weight: 700;
    color: #0f172a;
    word-break: break-all;
  }
  .career-copy-btn {
    padding: 0.3rem 0.65rem;
    border-radius: 8px;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #334155;
    font-size: 0.75rem;
    font-weight: 600;
    cursor: pointer;
    flex-shrink: 0;
  }
  .career-copy-btn:hover {
    background: #f1f5f9;
  }
  .career-checklist {
    border-top: 1px solid #e2e8f0;
    padding-top: 0.9rem;
    font-size: 0.8rem;
    line-height: 1.65;
    color: #64748b;
  }
  .career-back-link {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    font-size: 0.9rem;
    font-weight: 600;
    color: #475569;
    text-decoration: none;
  }
  .career-back-link:hover {
    color: #0a5cff;
  }

  @media (max-width: 920px) {
    .career-detail-grid {
      grid-template-columns: 1fr;
    }
    .career-apply-card {
      position: static;
    }
  }
</style>

<div class="page-container">
  <!-- Header -->
  <header class="career-detail-header">
    <nav aria-label="Breadcrumb" class="career-breadcrumb">
      <a href="<?= url('/') ?>">Home</a>
      <span>/</span>
      <a href="<?= url('/careers') ?>">Careers</a>
      <span>/</span>
      <span><?= e($post['department']) ?></span>
    </nav>

    <div class="career-detail-badges">
      <span class="career-detail-pill career-detail-pill--dept"><?= e($post['department']) ?></span>
      <span class="career-detail-pill"><?= e($empLabel) ?></span>
      <span class="career-detail-pill"><?= e($modeLabel) ?></span>
    </div>

    <h1 class="career-detail-h1"><?= e($post['title']) ?></h1>

    <div class="career-detail-meta">
      <span>📍 <?= e($post['location'] ?: 'Colombo, Sri Lanka') ?></span>
      <?php if (!empty($post['experience_level'])): ?>
        <span>💼 Experience: <?= e($post['experience_level']) ?></span>
      <?php endif; ?>
      <?php if (!empty($post['salary_range'])): ?>
        <span>💰 <?= e($post['salary_range']) ?></span>
      <?php endif; ?>
      <?php if (!empty($post['application_deadline'])): ?>
        <span>⏳ Deadline : <?= e(date('F j, Y', strtotime($post['application_deadline']))) ?></span>
      <?php endif; ?>
    </div>
  </header>

  <!-- Body -->
  <div class="career-detail-grid">
    <div class="career-detail-main">
      <?php if (!empty($post['image'])): ?>
        <div class="standard-card" style="padding:0; overflow:hidden; background:#ffffff;">
          <img src="<?= asset($post['image']) ?>" alt="<?= e($post['title']) ?>" style="width:100%; height:auto; display:block;">
        </div>
      <?php endif; ?>

      <?php if (!empty($post['description'])): ?>
        <div class="standard-card career-section-card">
          <h2>Role Overview</h2>
          <div class="career-overview-text"><?= e($post['description']) ?></div>
        </div>
      <?php endif; ?>

      <?php if (!empty($post['responsibilities'])): ?>
        <div class="standard-card career-section-card">
          <h2>Key Responsibilities</h2>
          <ul class="career-list">
            <?php foreach ($post['responsibilities'] as $item): ?>
              <li><?= e($item) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <?php if (!empty($post['requirements'])): ?>
        <div class="standard-card career-section-card">
          <h2>Requirements &amp; Qualifications</h2>
          <ul class="career-list">
            <?php foreach ($post['requirements'] as $item): ?>
              <li><?= e($item) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <?php if (!empty($post['benefits'])): ?>
        <div class="standard-card career-section-card">
          <h2>What We Offer</h2>
          <ul class="career-list">
            <?php foreach ($post['benefits'] as $item): ?>
              <li><?= e($item) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <div>
        <a href="<?= url('/careers') ?>" class="career-back-link">← Back to all open positions</a>
      </div>
    </div>

    <!-- Email CV Apply Card -->
    <aside class="standard-card career-apply-card">
      <span class="career-apply-eyebrow">Apply for this role</span>
      <h2 class="career-apply-title">Send Your CV via Email</h2>
      <p class="career-apply-desc">
        Attach your updated CV (PDF recommended) and send it directly to our hiring team.
      </p>

      <a href="<?= e($mailtoHref) ?>" class="btn career-apply-btn">
        <?= icon('mail') ?>
        <span>Send Your CV</span>
      </a>

      <div class="career-email-box">
        <div class="career-email-label">Hiring Email</div>
        <div class="career-email-row">
          <code class="career-email-code"><?= e($applyEmail) ?></code>
          <button
            type="button"
            class="career-copy-btn"
            onclick="navigator.clipboard.writeText('<?= e($applyEmail) ?>').then(() => { this.textContent = 'Copied!'; setTimeout(() => { this.textContent = 'Copy'; }, 1800); })"
          >
            Copy
          </button>
        </div>
      </div>

      <div class="career-checklist">
        <div style="font-weight:700; color:#334155; margin-bottom:0.25rem;">When emailing, please include:</div>
        <div>• Subject: <strong><?= e($post['title']) ?></strong></div>
        <div>• Your updated CV / Resume (PDF)</div>
        <div>• Contact number &amp; notice period</div>
      </div>
    </aside>
  </div>
</div>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/layout/base.php';
