<?php
/** @var array $product */
/** @var array $related */

$brandSlug = (string)($product['brand_slug'] ?? '');
$brandName = (string)($product['brand_name'] ?? strtoupper($brandSlug));
$modelName = (string)($product['model_name'] ?? 'Product');
$category  = (string)($product['category'] ?? 'Enterprise Solution');
$subtitle  = (string)($product['subtitle'] ?? '');
$features  = is_array($product['features'] ?? null) ? $product['features'] : [];
$tags      = is_array($product['filter_tags'] ?? null) ? $product['filter_tags'] : [];
$specs     = is_array($product['specifications'] ?? null) ? $product['specifications'] : [];
$desc      = trim((string)($product['description'] ?? ''));
$datasheet = trim((string)($product['datasheet_url'] ?? ''));
$websiteUrl = trim((string)($product['website_url'] ?? ''));
$websiteLabel = trim((string)($product['website_label'] ?? '')) ?: 'Visit Website';

$title = "{$brandName} {$modelName} | Active Solutions";
$description = $desc !== ''
    ? $desc
    : "{$brandName} {$modelName} ({$category}) distributed by Active Solutions Sri Lanka.";

$displayTags = array_values(array_filter(
    $tags,
    fn($t) => strtolower((string)$t) !== strtolower($brandSlug)
));

// Fallback specification rows if custom specifications haven't been entered yet
if (empty($specs)) {
    $specs = [
        ['label' => 'Brand', 'value' => $brandName],
        ['label' => 'Model', 'value' => $modelName],
        ['label' => 'Category', 'value' => $category],
    ];
    if ($subtitle !== '') {
        $specs[] = ['label' => 'Edition / Form Factor', 'value' => $subtitle];
    }
    if (!empty($displayTags)) {
        $specs[] = ['label' => 'Supported Capabilities', 'value' => implode(' • ', $displayTags)];
    }
}

$datasheetHref = '';
if ($datasheet !== '') {
    $datasheetHref = (str_starts_with($datasheet, 'http://') || str_starts_with($datasheet, 'https://'))
        ? $datasheet
        : asset($datasheet);
}

ob_start();
?>
<style>
  .pd-breadcrumb {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.85rem;
    color: #64748b;
    margin-bottom: 1.75rem;
  }
  .pd-breadcrumb a {
    color: #0a5cff;
    text-decoration: none;
    font-weight: 600;
  }
  .pd-breadcrumb a:hover {
    text-decoration: underline;
  }
  .pd-hero-grid {
    display: grid;
    grid-template-columns: 0.95fr 1.15fr;
    gap: 2.5rem;
    align-items: start;
    margin-bottom: 3rem;
  }
  .pd-image-card {
    background: #fff;
    border: 1px solid rgba(15, 23, 42, 0.08);
    border-radius: 24px;
    padding: 0;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 12px 34px rgba(15, 23, 42, 0.05);
  }
  .pd-image-card img {
    width: 100%;
    height: auto;
    max-height: 520px;
    object-fit: contain;
    display: block;
  }
  .pd-info-card {
    display: flex;
    flex-direction: column;
    gap: 1.15rem;
  }
  .pd-badges {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    align-items: center;
  }
  .pd-category-pill {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    border-radius: 999px;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    background: #eff6ff;
    color: #0a5cff;
    border: 1px solid #bfdbfe;
  }
  .pd-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 0.45rem;
  }
  .pd-tag-chip {
    font-size: 0.76rem;
    font-weight: 600;
    padding: 0.28rem 0.7rem;
    border-radius: 8px;
    background: #f1f5f9;
    color: #334155;
    border: 1px solid #e2e8f0;
  }
  .pd-features-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 0.65rem;
  }
  .pd-features-list li {
    position: relative;
    padding-left: 1.35rem;
    font-size: 0.96rem;
    line-height: 1.55;
    color: #334155;
  }
  .pd-features-list li::before {
    content: "";
    position: absolute;
    left: 0;
    top: 0.5rem;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #0a5cff;
  }
  .pd-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.85rem;
    margin-top: 0.5rem;
  }
  .pd-btn-secondary {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.78rem 1.4rem;
    border-radius: 999px;
    font-size: 0.9rem;
    font-weight: 600;
    color: #0b2c59;
    background: #fff;
    border: 1.5px solid #cbd5e1;
    text-decoration: none;
    transition: all 0.2s ease;
  }
  .pd-btn-secondary:hover {
    border-color: #0a5cff;
    color: #0a5cff;
    transform: translateY(-1px);
  }
  .pd-specs-card {
    padding: 2rem;
    margin-bottom: 3.5rem;
  }
  .pd-specs-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 1.25rem;
  }
  .pd-specs-table th,
  .pd-specs-table td {
    padding: 0.9rem 1rem;
    text-align: left;
    border-bottom: 1px solid #e2e8f0;
    font-size: 0.93rem;
    vertical-align: top;
  }
  .pd-specs-table th {
    width: 32%;
    font-weight: 700;
    color: #0b2c59;
    background: #f8fafc;
  }
  .pd-specs-table td {
    color: #334155;
  }
  .pd-specs-table tr:last-child th,
  .pd-specs-table tr:last-child td {
    border-bottom: none;
  }
  .pd-related-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 1.25rem;
    margin-top: 1.5rem;
  }
  .pd-related-card {
    background: #fff;
    border: 1px solid rgba(15, 23, 42, 0.08);
    border-radius: 18px;
    padding: 1.25rem;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    text-decoration: none;
    color: inherit;
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
  }
  .pd-related-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 28px rgba(15, 23, 42, 0.08);
    border-color: rgba(10, 92, 255, 0.35);
  }
  .pd-related-img {
    height: 110px;
    background: #f8fafc;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0.75rem;
  }
  .pd-related-img img {
    max-width: 100%;
    max-height: 80px;
    object-fit: contain;
  }
  @media (max-width: 960px) {
    .pd-hero-grid {
      grid-template-columns: 1fr;
    }
    .pd-related-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }
  @media (max-width: 560px) {
    .pd-related-grid {
      grid-template-columns: 1fr;
    }
    .pd-specs-table th {
      width: 42%;
    }
  }
</style>

<div class="page-container">
  <!-- Breadcrumb -->
  <nav class="pd-breadcrumb" aria-label="Breadcrumb">
    <a href="<?= url('/') ?>">Home</a>
    <span>/</span>
    <a href="<?= url('/products') ?>">Products</a>
    <?php if ($brandSlug !== ''): ?>
      <span>/</span>
      <a href="<?= url('/products?brand=' . urlencode($brandSlug)) ?>"><?= e($brandName) ?></a>
    <?php endif; ?>
    <span>/</span>
    <span class="text-navy font-semibold"><?= e($modelName) ?></span>
  </nav>

  <!-- Product Hero Split -->
  <section class="pd-hero-grid">
    <div class="pd-image-card as-3d-card">
      <img src="<?= asset($product['image'] ?? 'assets/img/brands/' . $brandSlug . '.png') ?>" alt="<?= e($brandName . ' ' . $modelName) ?>">
    </div>

    <div class="pd-info-card">
      <div class="pd-badges">
        <span class="badge"><?= e($brandName) ?></span>
        <?php if ($category !== ''): ?>
          <span class="pd-category-pill"><?= e($category) ?></span>
        <?php endif; ?>
      </div>

      <div>
        <h1 class="text-[clamp(1.9rem,3.6vw,2.8rem)] font-bold text-navy m-0 leading-tight tracking-[-0.02em]">
          <?= e($modelName) ?>
        </h1>
        <?php if ($subtitle !== ''): ?>
          <p class="text-brand font-semibold text-base mt-1.5 mb-0"><?= e($subtitle) ?></p>
        <?php endif; ?>
      </div>

      <?php if ($desc !== ''): ?>
        <p class="text-navy-600 text-base leading-relaxed m-0"><?= nl2br(e($desc)) ?></p>
      <?php endif; ?>

      <?php if (!empty($features)): ?>
        <div>
          <h2 class="text-sm font-bold uppercase tracking-wider text-navy-500 mb-2.5">Key Highlights</h2>
          <ul class="pd-features-list">
            <?php foreach ($features as $feat): ?>
              <li><?= e($feat) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <?php if (!empty($displayTags)): ?>
        <div class="pd-tags">
          <?php foreach ($displayTags as $tag): ?>
            <span class="pd-tag-chip"><?= e($tag) ?></span>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <div class="pd-actions">
        <button type="button"
                class="btn border-0 cursor-pointer font-inherit gap-2"
                data-inquire-btn
                data-product="<?= e($modelName) ?>"
                data-brand="<?= e($brandName) ?>"
                data-category="<?= e($category !== '' ? $category : $subtitle) ?>"
                data-image="<?= asset($product['image'] ?? 'assets/img/brands/' . $brandSlug . '.png') ?>"
                data-source="/products/<?= e($product['slug'] ?? '') ?>">
          <span>Request Quote / Inquire</span>
          <?= icon('arrow') ?>
        </button>

        <?php if ($websiteUrl !== ''): ?>
          <a class="pd-btn-secondary" href="<?= e($websiteUrl) ?>" target="_blank" rel="noopener noreferrer">
            <span><?= e($websiteLabel) ?></span>
            <?= icon('arrow') ?>
          </a>
        <?php endif; ?>

        <?php if ($datasheetHref !== ''): ?>
          <a class="pd-btn-secondary" href="<?= e($datasheetHref) ?>" target="_blank" rel="noopener noreferrer">
            <span>Download Datasheet</span>
            <?= icon('down') ?>
          </a>
        <?php endif; ?>

        <?php if (!in_array(strtolower($brandSlug), ['synalyze', 'vaultnx'], true)): ?>
          <a class="pd-btn-secondary" href="<?= url('/products' . ($brandSlug !== '' ? '?brand=' . urlencode($brandSlug) : '')) ?>">
            <span>All <?= e($brandName) ?> Products</span>
          </a>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- Technical Specifications -->
  <section class="standard-card pd-specs-card">
    <span class="badge inline-block mb-2">Specifications</span>
    <h2 class="text-2xl font-bold text-navy m-0">Technical Specifications</h2>

    <table class="pd-specs-table">
      <tbody>
        <?php foreach ($specs as $row): ?>
          <tr>
            <th><?= e($row['label'] ?? '') ?></th>
            <td><?= nl2br(e($row['value'] ?? '')) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </section>

  <!-- Related Products -->
  <?php if (!empty($related)): ?>
    <section class="mb-6">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
          <span class="badge inline-block mb-2">More from <?= e($brandName) ?></span>
          <h2 class="text-2xl font-bold text-navy m-0">Related Products</h2>
        </div>
        <a class="text-sm font-semibold text-brand hover:underline" href="<?= url('/products?brand=' . urlencode($brandSlug)) ?>">
          View All <?= e($brandName) ?> →
        </a>
      </div>

      <div class="pd-related-grid">
        <?php foreach ($related as $rel): ?>
          <a class="pd-related-card" href="<?= url('/products/' . e($rel['slug'])) ?>">
            <div class="pd-related-img">
              <img src="<?= asset($rel['image'] ?? 'assets/img/brands/' . $brandSlug . '.png') ?>" alt="<?= e($rel['model_name']) ?>" loading="lazy">
            </div>
            <div>
              <div class="text-xs font-bold uppercase tracking-wider text-brand"><?= e($rel['category'] ?? $brandName) ?></div>
              <h3 class="text-base font-bold text-navy m-0 mt-0.5"><?= e($rel['model_name']) ?></h3>
              <?php if (!empty($rel['subtitle'])): ?>
                <p class="text-xs text-navy-500 m-0 mt-1"><?= e($rel['subtitle']) ?></p>
              <?php endif; ?>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>
</div>
<?php
component('inquiry-modal');
$content = ob_get_clean();
require dirname(__DIR__) . '/layout/base.php';
