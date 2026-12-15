<?php
$legal     = $legal ?? [];
$pageKey   = $pageKey ?? \App\Models\LegalContent::PAGE_PRIVACY;
$sections  = array_values((array)($legal['sections'] ?? []));

$title       = $legal['meta_title'] ?? ($legal['title'] ?? 'Legal | Active Solutions');
$description = $legal['meta_description'] ?? '';

$isPrivacy  = $pageKey === \App\Models\LegalContent::PAGE_PRIVACY;
$otherLabel = $isPrivacy ? 'Terms of Use' : 'Privacy Policy';
$otherHref  = $isPrivacy ? '/terms-of-use' : '/privacy-policy';

/**
 * Formats plain-text body with blank-line paragraphs and "- " bullet lists safely.
 */
$renderBody = static function (string $text): string {
    $text = str_replace(["\r\n", "\r"], "\n", trim($text));
    if ($text === '') return '';

    $blocks = preg_split("/\n{2,}/", $text) ?: [];
    $html = '';

    foreach ($blocks as $block) {
        $lines = explode("\n", trim($block));
        $listItems = [];
        $paraLines = [];

        $flushPara = static function () use (&$paraLines, &$html): void {
            if ($paraLines) {
                $html .= '<p>' . nl2br(e(implode("\n", $paraLines))) . '</p>';
                $paraLines = [];
            }
        };
        $flushList = static function () use (&$listItems, &$html): void {
            if ($listItems) {
                $html .= '<ul>';
                foreach ($listItems as $li) {
                    $html .= '<li>' . e($li) . '</li>';
                }
                $html .= '</ul>';
                $listItems = [];
            }
        };

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '') continue;
            if (preg_match('/^[-*]\s+(.+)$/', $trimmed, $m)) {
                $flushPara();
                $listItems[] = $m[1];
            } else {
                $flushList();
                $paraLines[] = $trimmed;
            }
        }
        $flushPara();
        $flushList();
    }

    return $html;
};

ob_start();
?>
<style>
  .legal-hero-banner {
    background: linear-gradient(135deg, #061c3d 0%, #0b2c59 55%, #0a4bd6 100%);
    border-radius: 28px;
    padding: clamp(2.5rem, 5vw, 4rem) clamp(1.5rem, 4vw, 3.5rem);
    color: #fff;
    text-align: center;
    margin-bottom: 3rem;
    position: relative;
    overflow: hidden;
    box-shadow: 0 24px 54px rgba(6, 28, 61, 0.18);
  }
  .legal-hero-banner::after {
    content: "";
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at 80% 15%, rgba(42, 139, 255, 0.35), transparent 48%);
    pointer-events: none;
  }
  .legal-hero-banner h1 {
    font-size: clamp(2.1rem, 4vw, 3.3rem);
    font-weight: 700;
    letter-spacing: -0.02em;
    line-height: 1.15;
    margin: 0 0 1rem;
    position: relative;
    z-index: 1;
    color: #fff;
  }
  .legal-hero-subtitle {
    color: rgba(255, 255, 255, 0.85);
    font-size: 1.1rem;
    line-height: 1.65;
    max-width: 740px;
    margin: 0 auto;
    position: relative;
    z-index: 1;
  }
  .legal-hero-meta {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: center;
    gap: 0.85rem;
    margin-top: 1.75rem;
    position: relative;
    z-index: 1;
  }
  .legal-hero-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    padding: 0.55rem 1.1rem;
    border-radius: 999px;
    font-size: 0.84rem;
    font-weight: 600;
    color: rgba(255, 255, 255, 0.92);
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.24);
  }
  .legal-hero-switch {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    padding: 0.55rem 1.2rem;
    border-radius: 999px;
    font-size: 0.84rem;
    font-weight: 600;
    color: #fff;
    background: rgba(255, 255, 255, 0.16);
    border: 1px solid rgba(255, 255, 255, 0.34);
    text-decoration: none;
    transition: background 0.2s ease, transform 0.2s ease;
  }
  .legal-hero-switch:hover {
    background: rgba(255, 255, 255, 0.26);
    transform: translateY(-2px);
  }

  .legal-grid {
    display: grid;
    grid-template-columns: 280px minmax(0, 1fr);
    gap: 2rem;
    align-items: start;
  }

  .legal-toc {
    position: sticky;
    top: 6.5rem;
    padding: 1.5rem;
    overflow: hidden;
  }
  .legal-toc::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #2a8bff, #0a5cff);
  }
  .legal-toc-title {
    font-size: 0.74rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #64748b;
    margin: 0 0 0.9rem;
  }
  .legal-toc-list {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    flex-direction: column;
    gap: 0.35rem;
  }
  .legal-toc-link {
    display: flex;
    align-items: flex-start;
    gap: 0.55rem;
    padding: 0.5rem 0.65rem;
    border-radius: 10px;
    font-size: 0.83rem;
    font-weight: 600;
    color: #334155;
    text-decoration: none;
    line-height: 1.38;
    transition: background-color 0.18s ease, color 0.18s ease, transform 0.18s ease;
  }
  .legal-toc-link:hover,
  .legal-toc-link.is-active {
    background: rgba(10, 92, 255, 0.08);
    color: #0a5cff;
  }
  .legal-toc-link:hover {
    transform: translateX(2px);
  }

  .legal-sections-stack {
    display: flex;
    flex-direction: column;
    gap: 1.35rem;
  }
  .legal-section-card {
    position: relative;
    overflow: hidden;
    padding: 1.85rem 2.1rem;
    transition: border-color 0.22s ease, box-shadow 0.22s ease;
  }
  .legal-section-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #2a8bff, #0a5cff);
    opacity: 0.85;
  }
  .legal-section-card:hover {
    border-color: rgba(10, 92, 255, 0.26);
  }
  .legal-section-head {
    display: flex;
    align-items: center;
    gap: 0.9rem;
    margin-bottom: 1rem;
  }
  .legal-section-num {
    width: 2.25rem;
    height: 2.25rem;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 0.8rem;
    font-weight: 800;
    color: #0a5cff;
    background: linear-gradient(135deg, rgba(42, 139, 255, 0.14), rgba(10, 92, 255, 0.06));
    border: 1px solid rgba(10, 92, 255, 0.2);
  }
  .legal-section-title {
    font-size: 1.2rem;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
    scroll-margin-top: 6.5rem;
  }
  .legal-section-body {
    color: #334155;
    font-size: 0.96rem;
    line-height: 1.78;
  }
  .legal-section-body p {
    margin: 0 0 0.95rem;
  }
  .legal-section-body p:last-child {
    margin-bottom: 0;
  }
  .legal-section-body ul {
    margin: 0.5rem 0 1rem;
    padding-left: 1.35rem;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
  }
  .legal-section-body li {
    line-height: 1.68;
  }
  .legal-section-body li::marker {
    color: #0a5cff;
  }

  .legal-contact-banner {
    margin-top: 0.5rem;
    background: linear-gradient(135deg, #061c3d 0%, #0b2c59 70%, #0a4bd6 100%);
    border-radius: 22px;
    padding: 2rem 2.25rem;
    color: #fff;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 1.25rem;
    position: relative;
    overflow: hidden;
    box-shadow: 0 18px 42px rgba(6, 28, 61, 0.16);
  }
  .legal-contact-banner::after {
    content: "";
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at 85% 20%, rgba(42, 139, 255, 0.32), transparent 50%);
    pointer-events: none;
  }
  .legal-contact-title {
    font-size: 1.15rem;
    font-weight: 700;
    color: #fff;
    margin: 0 0 0.35rem;
  }
  .legal-contact-note {
    font-size: 0.92rem;
    color: rgba(255, 255, 255, 0.82);
    line-height: 1.6;
    margin: 0;
  }

  @media (max-width: 900px) {
    .legal-grid {
      grid-template-columns: 1fr;
    }
    .legal-toc {
      position: static;
    }
    .legal-section-card {
      padding: 1.45rem;
    }
    .legal-contact-banner {
      padding: 1.6rem;
    }
  }
</style>

<div class="page-container">
  <!-- Hero Banner -->
  <section class="legal-hero-banner">
    <?php if (!empty($legal['badge'])): ?>
      <span class="badge inline-block mb-3 relative z-10" style="border-color:rgba(255,255,255,0.3);background:rgba(255,255,255,0.12);color:#fff;">
        <?= e($legal['badge']) ?>
      </span>
    <?php endif; ?>
    <h1 class="relative z-10">
      <?= e($legal['title'] ?? 'Legal Information') ?>
    </h1>
    <?php if (!empty($legal['subtitle'])): ?>
      <p class="legal-hero-subtitle">
        <?= e($legal['subtitle']) ?>
      </p>
    <?php endif; ?>

    <div class="legal-hero-meta">
      <?php if (!empty($legal['last_updated'])): ?>
        <span class="legal-hero-pill">
          <?= icon('shield') ?>
          <span>Last Updated: <strong><?= e($legal['last_updated']) ?></strong></span>
        </span>
      <?php endif; ?>
      <a class="legal-hero-switch" href="<?= url($otherHref) ?>">
        <span>View <?= e($otherLabel) ?></span>
        <?= icon('arrow') ?>
      </a>
    </div>
  </section>

  <!-- Main Content Grid -->
  <div class="legal-grid">
    <!-- Quick Jump Table of Contents -->
    <aside class="standard-card legal-toc" aria-label="Document sections">
      <h2 class="legal-toc-title">On This Page</h2>
      <?php if (!empty($sections)): ?>
        <ul class="legal-toc-list">
          <?php foreach ($sections as $idx => $sec): ?>
            <li>
              <a class="legal-toc-link" href="#legal-sec-<?= $idx + 1 ?>">
                <span><?= e($sec['title'] ?? ('Section ' . ($idx + 1))) ?></span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <p class="text-xs text-slate-500 m-0">No sections configured yet.</p>
      <?php endif; ?>
    </aside>

    <!-- Document Sections -->
    <div class="legal-sections-stack">
      <?php if (!empty($sections)): ?>
        <?php foreach ($sections as $idx => $sec): ?>
          <section class="standard-card legal-section-card">
            <div class="legal-section-head">
              <span class="legal-section-num" aria-hidden="true"><?= sprintf('%02d', $idx + 1) ?></span>
              <h2 id="legal-sec-<?= $idx + 1 ?>" class="legal-section-title">
                <?= e($sec['title'] ?? '') ?>
              </h2>
            </div>
            <div class="legal-section-body">
              <?= $renderBody((string)($sec['body'] ?? '')) ?>
            </div>
          </section>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="standard-card legal-section-card">
          <p class="text-navy-600 m-0">Content is currently being updated. Please check back shortly.</p>
        </div>
      <?php endif; ?>

      <?php
        $cHeading = trim((string)($legal['contact_heading'] ?? ''));
        $cNote    = trim((string)($legal['contact_note'] ?? ''));
        $cEmail   = trim((string)($legal['contact_email'] ?? ''));
      ?>
      <?php if ($cHeading !== '' || $cNote !== '' || $cEmail !== ''): ?>
        <div class="legal-contact-banner">
          <div class="max-w-[54ch] relative z-10">
            <?php if ($cHeading !== ''): ?>
              <h3 class="legal-contact-title"><?= e($cHeading) ?></h3>
            <?php endif; ?>
            <?php if ($cNote !== ''): ?>
              <p class="legal-contact-note"><?= e($cNote) ?></p>
            <?php endif; ?>
          </div>
          <?php if ($cEmail !== ''): ?>
            <a class="btn shrink-0 relative z-10" href="mailto:<?= e($cEmail) ?>">
              <span><?= e($cEmail) ?></span>
              <?= icon('arrow') ?>
            </a>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/layout/base.php';
