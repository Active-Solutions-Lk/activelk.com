<?php
/**
 * Shared Add / Edit Product Form
 * @var bool   $isEdit
 * @var string $formAction
 * @var array  $product
 */
$product      = $product ?? [];
$brandSlug    = $product['brand_slug'] ?? 'synology';
$category     = $product['category'] ?? '';
$modelName    = $product['model_name'] ?? '';
$subtitle     = $product['subtitle'] ?? '';
$sortOrder    = (int)($product['sort_order'] ?? 0);
$description  = $product['description'] ?? '';
$datasheetUrl = $product['datasheet_url'] ?? '';
$websiteUrl   = $product['website_url'] ?? '';
$websiteLabel = $product['website_label'] ?? '';
$currentImage = $product['image'] ?? '';
$featuresText = implode("\n", $product['features'] ?? []);
$currentSpecs = is_array($product['specifications'] ?? null) ? $product['specifications'] : [];
$currentTags  = (array)($product['filter_tags'] ?? []);

$brandEmblems = [
    'synology' => asset('assets/img/brands/synology.png'),
    'bdcom'    => asset('assets/img/brands/bdcom.png'),
    'draytek'  => asset('assets/img/brands/draytek.png'),
    'acronis'  => asset('assets/img/brands/acronis.png'),
    'synalyze' => asset('assets/img/brands/synology.png'),
    'vaultnx'  => asset('assets/img/logo.png'),
];
$initialPreviewImg = $currentImage !== '' ? asset($currentImage) : ($brandEmblems[$brandSlug] ?? $brandEmblems['synology']);

$tagGroupsByBrand = [
    'synology' => [
        'Drive Bays' => [
            '2 Bay' => '2 Bay', '4 Bay' => '4 Bay', '5 Bay' => '5 Bay',
            '8 Bay' => '8 Bay', '12 Bay' => '12 Bay', '16 Bay' => '16 Bay', '24 Bay' => '24 Bay',
        ],
        'Form Factor' => [
            'Desktop' => 'Desktop', 'Rack Mount' => 'Rack Mount',
        ],
    ],
    'bdcom' => [
        'Ports & Network Speed' => [
            '10/100' => '10/100', '1G' => '1G', '2.5G' => '2.5G', '10G' => '10G', '25G' => '25G',
        ],
        'Device Role & Management' => [
            'Switch' => 'Switch', 'PoE' => 'PoE', 'Non-PoE' => 'Non-PoE',
            'Manageable' => 'Manageable', 'Un-Manageable' => 'Un-Manageable',
        ],
    ],
    'draytek' => [
        'Ports & Network Speed' => [
            '1G' => '1G', '2.5G' => '2.5G', '10G' => '10G',
        ],
        'Device Role & Management' => [
            'Router / File wall' => 'Router / Firewall', 'Manageable' => 'Manageable',
        ],
    ],
    'acronis'  => [],
    'synalyze' => [],
    'vaultnx'  => [],
];
?>
<style>
  .pf-workspace {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 330px;
    gap: 1.5rem;
    align-items: start;
    max-width: 1220px;
    margin: 0 auto;
  }
  .pf-main {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
    min-width: 0;
  }
  .pf-sidebar {
    position: sticky;
    top: 84px;
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
  }
  .pf-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 1.5rem 1.75rem;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.025);
  }
  .pf-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    padding-bottom: 1rem;
    margin-bottom: 1.25rem;
    border-bottom: 1px solid #f1f5f9;
  }
  .pf-card-title-wrap {
    display: flex;
    align-items: center;
    gap: 0.7rem;
  }
  .pf-card-icon {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f0f7ff;
    color: #0a5cff;
    border: 1px solid #dbeafe;
    flex-shrink: 0;
  }
  .pf-card-icon svg {
    width: 17px;
    height: 17px;
  }
  .pf-card-title {
    margin: 0;
    font-size: 0.95rem;
    font-weight: 700;
    color: #0f172a;
    line-height: 1.25;
  }
  .pf-card-sub {
    margin: 0.15rem 0 0;
    font-size: 0.76rem;
    color: #64748b;
  }
  .pf-grid-2 {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1.15rem;
  }
  .pf-stack {
    display: flex;
    flex-direction: column;
    gap: 1.15rem;
  }
  .pf-label {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #334155;
    margin-bottom: 0.45rem;
  }
  .pf-req {
    color: #0a5cff;
  }
  .pf-input,
  .pf-select,
  .pf-textarea {
    width: 100%;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    background: #ffffff;
    color: #0f172a;
    font-family: inherit;
    font-size: 0.84rem;
    transition: border-color 0.18s ease, box-shadow 0.18s ease, background-color 0.18s ease;
  }
  .pf-input,
  .pf-select {
    height: 42px;
    padding: 0 0.85rem;
  }
  .pf-textarea {
    padding: 0.75rem 0.9rem;
    line-height: 1.6;
    resize: vertical;
  }
  .pf-input:focus,
  .pf-select:focus,
  .pf-textarea:focus {
    outline: none;
    border-color: #0a5cff;
    box-shadow: 0 0 0 3px rgba(10, 92, 255, 0.12);
  }
  .pf-hint {
    margin: 0.4rem 0 0;
    font-size: 0.74rem;
    color: #64748b;
    line-height: 1.45;
  }
  .pf-slug-bar {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.6rem 0.85rem;
    background: #f8fafc;
    border: 1px dashed #cbd5e1;
    border-radius: 10px;
    font-size: 0.76rem;
    color: #475569;
  }
  .pf-slug-code {
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    color: #0a5cff;
    font-weight: 600;
    word-break: break-all;
  }

  /* Dropzone */
  .pf-dropzone {
    display: flex;
    align-items: center;
    gap: 1.25rem;
    padding: 1.15rem;
    border: 1.5px dashed #cbd5e1;
    border-radius: 14px;
    background: #f8fafc;
    cursor: pointer;
    transition: border-color 0.2s ease, background-color 0.2s ease;
  }
  .pf-dropzone:hover,
  .pf-dropzone.is-dragover {
    border-color: #0a5cff;
    background: #f0f7ff;
  }
  .pf-drop-thumb {
    width: 88px;
    height: 76px;
    border-radius: 12px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0.4rem;
    flex-shrink: 0;
    overflow: hidden;
  }
  .pf-drop-thumb img {
    max-width: 100%;
    max-height: 100%;
    width: auto;
    height: auto;
    object-fit: contain;
  }
  .pf-drop-meta {
    display: flex;
    flex-direction: column;
    gap: 0.3rem;
    min-width: 0;
  }
  .pf-drop-title {
    font-size: 0.84rem;
    font-weight: 600;
    color: #0f172a;
  }
  .pf-drop-sub {
    font-size: 0.75rem;
    color: #64748b;
  }
  .pf-file-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    margin-top: 0.2rem;
    padding: 0.25rem 0.6rem;
    border-radius: 999px;
    background: #e0f2fe;
    color: #0369a1;
    font-size: 0.72rem;
    font-weight: 600;
    width: fit-content;
    max-width: 100%;
  }

  /* Datasheet row */
  .pf-datasheet-grid {
    display: grid;
    grid-template-columns: 1fr auto;
    gap: 0.75rem;
    align-items: center;
  }
  .pf-upload-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    height: 42px;
    padding: 0 1rem;
    border-radius: 10px;
    background: #f0f7ff;
    color: #0a5cff;
    border: 1px solid #bfdbfe;
    font-size: 0.78rem;
    font-weight: 700;
    cursor: pointer;
    white-space: nowrap;
    transition: all 0.15s ease;
  }
  .pf-upload-btn:hover {
    background: #dbeafe;
  }

  /* Spec table builder */
  .pf-preset-bar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.5rem;
  }
  .pf-btn-sm {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    padding: 0.42rem 0.75rem;
    border-radius: 8px;
    font-size: 0.74rem;
    font-weight: 600;
    border: 1px solid #e2e8f0;
    background: #f8fafc;
    color: #334155;
    cursor: pointer;
    transition: all 0.15s ease;
  }
  .pf-btn-sm:hover {
    border-color: #0a5cff;
    color: #0a5cff;
    background: #f0f7ff;
  }
  .pf-btn-primary-sm {
    background: #eff6ff;
    color: #0a5cff;
    border-color: #bfdbfe;
  }
  .pf-specs-list {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
  }
  .pf-spec-row {
    display: grid;
    grid-template-columns: 1fr 1.6fr auto;
    gap: 0.65rem;
    align-items: center;
    padding: 0.55rem;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
  }
  .pf-spec-remove {
    height: 38px;
    padding: 0 0.75rem;
    border-radius: 8px;
    border: 1px solid #fecaca;
    background: #fef2f2;
    color: #dc2626;
    font-size: 0.74rem;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.15s ease;
  }
  .pf-spec-remove:hover {
    background: #fee2e2;
  }
  .pf-empty-specs {
    padding: 1.25rem;
    text-align: center;
    border: 1px dashed #cbd5e1;
    border-radius: 12px;
    background: #f8fafc;
    font-size: 0.78rem;
    color: #64748b;
  }

  /* Filter Matrix */
  .pf-filter-matrix {
    display: flex;
    flex-direction: column;
    gap: 1.15rem;
  }
  .pf-filter-group {
    padding-bottom: 1.15rem;
    border-bottom: 1px solid #f1f5f9;
  }
  .pf-filter-group:last-child {
    padding-bottom: 0;
    border-bottom: none;
  }
  .pf-filter-heading {
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #475569;
    margin-bottom: 0.65rem;
  }
  .pf-pill-list {
    display: flex;
    flex-wrap: wrap;
    gap: 0.55rem;
  }
  .pf-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    padding: 0.45rem 0.85rem;
    border-radius: 9px;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    font-size: 0.78rem;
    font-weight: 500;
    color: #334155;
    cursor: pointer;
    user-select: none;
    transition: all 0.15s ease;
  }
  .pf-pill:hover {
    border-color: #0a5cff;
    color: #0a5cff;
    background: #f8fbff;
  }
  .pf-pill.is-checked {
    border-color: #0a5cff;
    background: #eff6ff;
    color: #0a5cff;
    font-weight: 600;
    box-shadow: 0 2px 8px rgba(10, 92, 255, 0.12);
  }
  .pf-pill input[type="checkbox"] {
    width: 14px;
    height: 14px;
    margin: 0;
    accent-color: #0a5cff;
    cursor: pointer;
  }

  /* Sidebar Live Preview Card */
  .pf-preview-box {
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 1.15rem;
    background: #ffffff;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
  }
  .pf-preview-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
  }
  .pf-preview-brand {
    display: inline-flex;
    padding: 0.22rem 0.6rem;
    border-radius: 999px;
    background: #eff6ff;
    color: #0a5cff;
    font-size: 0.68rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
  }
  .pf-preview-cat {
    font-size: 0.72rem;
    color: #64748b;
    font-weight: 500;
    text-align: right;
  }
  .pf-preview-img-wrap {
    height: 120px;
    border-radius: 10px;
    background: #f8fafc;
    border: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0.75rem;
    overflow: hidden;
  }
  .pf-preview-img-wrap img {
    max-width: 100%;
    max-height: 100%;
    width: auto;
    height: auto;
    object-fit: contain;
  }
  .pf-preview-title {
    margin: 0;
    font-size: 1rem;
    font-weight: 700;
    color: #0f172a;
    line-height: 1.3;
  }
  .pf-preview-sub {
    margin: 0;
    font-size: 0.78rem;
    color: #64748b;
  }
  .pf-preview-bullets {
    margin: 0.25rem 0 0;
    padding-left: 1.1rem;
    font-size: 0.74rem;
    color: #475569;
    display: flex;
    flex-direction: column;
    gap: 0.3rem;
  }

  /* Checklist & Actions */
  .pf-checklist {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    flex-direction: column;
    gap: 0.55rem;
    font-size: 0.78rem;
    color: #475569;
  }
  .pf-check-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
  }
  .pf-status-dot {
    font-size: 0.72rem;
    font-weight: 700;
    padding: 0.15rem 0.5rem;
    border-radius: 999px;
  }
  .pf-status-ok {
    background: #ecfdf5;
    color: #047857;
  }
  .pf-status-wait {
    background: #f1f5f9;
    color: #64748b;
  }
  .pf-actions {
    display: flex;
    flex-direction: column;
    gap: 0.65rem;
    padding-top: 1rem;
    border-top: 1px solid #f1f5f9;
  }
  .pf-submit-btn {
    width: 100%;
    height: 44px;
    border: 0;
    border-radius: 999px;
    background: linear-gradient(135deg, #2a8bff, #0a5cff);
    color: #ffffff;
    font-family: inherit;
    font-size: 0.85rem;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 6px 18px rgba(10, 92, 255, 0.28);
    transition: transform 0.15s ease, box-shadow 0.15s ease;
  }
  .pf-submit-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 10px 24px rgba(10, 92, 255, 0.36);
  }
  .pf-cancel-btn {
    width: 100%;
    height: 40px;
    border-radius: 999px;
    border: 1px solid #e2e8f0;
    background: #ffffff;
    color: #475569;
    font-size: 0.8rem;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: background-color 0.15s ease;
  }
  .pf-cancel-btn:hover {
    background: #f8fafc;
    color: #0f172a;
  }
  .pf-badge-count {
    font-size: 0.7rem;
    font-weight: 700;
    padding: 0.2rem 0.55rem;
    border-radius: 999px;
    background: #f1f5f9;
    color: #475569;
  }

  @media (max-width: 1080px) {
    .pf-workspace {
      grid-template-columns: 1fr;
    }
    .pf-sidebar {
      position: static;
    }
  }
  @media (max-width: 680px) {
    .pf-grid-2,
    .pf-datasheet-grid,
    .pf-spec-row {
      grid-template-columns: 1fr;
    }
    .pf-dropzone {
      flex-direction: column;
      align-items: flex-start;
    }
  }
</style>

<form id="product-admin-form" method="POST" action="<?= e($formAction) ?>" enctype="multipart/form-data">
  <div class="pf-workspace">
    <!-- LEFT COLUMN: Structured Form Sections -->
    <div class="pf-main">
      <!-- 1. Basic Information -->
      <section class="pf-card">
        <div class="pf-card-header">
          <div class="pf-card-title-wrap">
            <span class="pf-card-icon" aria-hidden="true"><?= icon('shield') ?></span>
            <div>
              <h2 class="pf-card-title">Basic Information</h2>
              <p class="pf-card-sub">Core identity, brand classification, and catalog URL slug</p>
            </div>
          </div>
        </div>

        <div class="pf-stack">
          <div class="pf-grid-2">
            <div>
              <label class="pf-label" for="brand_slug"><span>Brand <span class="pf-req">*</span></span></label>
              <select id="brand_slug" name="brand_slug" required class="pf-select">
                <option value="synology" <?= $brandSlug === 'synology' ? 'selected' : '' ?>>Synology (Storage / NAS)</option>
                <option value="bdcom" <?= $brandSlug === 'bdcom' ? 'selected' : '' ?>>BDCOM (Enterprise Switches)</option>
                <option value="draytek" <?= $brandSlug === 'draytek' ? 'selected' : '' ?>>DrayTek (Routers &amp; Firewalls)</option>
                <option value="acronis" <?= $brandSlug === 'acronis' ? 'selected' : '' ?>>Acronis (Cyber Protect)</option>
                <option value="synalyze" <?= $brandSlug === 'synalyze' ? 'selected' : '' ?>>SYNALYZE (NAS Log Analytics)</option>
                <option value="vaultnx" <?= $brandSlug === 'vaultnx' ? 'selected' : '' ?>>VaultNX (Encrypted NAS Vault)</option>
              </select>
            </div>

            <div>
              <label class="pf-label" for="category"><span>Category <span class="pf-req">*</span></span></label>
              <input type="text" id="category" name="category" list="category-suggestions" required
                     value="<?= e($category) ?>" placeholder="e.g. Rackmount NAS or Desktop NAS" class="pf-input" autocomplete="off">
              <datalist id="category-suggestions"></datalist>
            </div>
          </div>

          <div class="pf-grid-2">
            <div>
              <label class="pf-label" for="model_name"><span>Model Name <span class="pf-req">*</span></span></label>
              <input type="text" id="model_name" name="model_name" required
                     value="<?= e($modelName) ?>" placeholder="e.g. RS822RP+ or S1500-16P2G2S" class="pf-input">
            </div>

            <div>
              <label class="pf-label" for="subtitle"><span>Subtitle / Badge</span></label>
              <input type="text" id="subtitle" name="subtitle"
                     value="<?= e($subtitle) ?>" placeholder="e.g. 4 Bay 1U RPSU or 16 Port PoE" class="pf-input">
            </div>
          </div>

          <div class="pf-grid-2">
            <div>
              <label class="pf-label" for="sort_order"><span>Display Order</span></label>
              <input type="number" id="sort_order" name="sort_order" min="0"
                     value="<?= (int)$sortOrder ?>" placeholder="0" class="pf-input">
              <div style="font-size:0.72rem;color:#64748b;margin-top:0.35rem;">Lower numbers appear first on the Products page (0, 1, 2...).</div>
            </div>
          </div>

          <div class="pf-slug-bar">
            <span>Catalog URL Preview:</span>
            <span class="pf-slug-code" id="slug-preview">/products/<?= e(strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $brandSlug . '-' . ($modelName !== '' ? $modelName : 'model-name')))) ?></span>
          </div>
        </div>
      </section>

      <!-- 2. Media & Datasheet -->
      <section class="pf-card">
        <div class="pf-card-header">
          <div class="pf-card-title-wrap">
            <span class="pf-card-icon" aria-hidden="true"><?= icon('sparkle') ?></span>
            <div>
              <h2 class="pf-card-title">Media &amp; Datasheet</h2>
              <p class="pf-card-sub">Upload high-resolution hardware imagery and official PDF specifications</p>
            </div>
          </div>
        </div>

        <div class="pf-stack">
          <div>
            <label class="pf-label" for="image"><span>Device Photo / Logo</span></label>
            <label class="pf-dropzone" id="image-dropzone" for="image">
              <div class="pf-drop-thumb">
                <img id="image-preview-thumb" src="<?= e($initialPreviewImg) ?>" alt="Product preview">
              </div>
              <div class="pf-drop-meta">
                <span class="pf-drop-title">Click to upload or drag &amp; drop device photo</span>
                <span class="pf-drop-sub">PNG, JPG, or WEBP (recommended transparent or white background)</span>
                <span class="pf-file-chip" id="image-file-chip">
                  <?= $currentImage !== '' ? 'Current: ' . e(basename($currentImage)) : 'Using brand emblem fallback' ?>
                </span>
              </div>
              <input type="file" id="image" name="image" accept="image/png,image/jpeg,image/webp" class="hidden">
            </label>
            <?php if ($isEdit): ?>
              <p class="pf-hint">Leave empty to keep the existing device photo.</p>
            <?php endif; ?>
          </div>

          <div>
            <label class="pf-label" for="datasheet_url">
              <span>Datasheet PDF (URL or Upload)</span>
              <?php if ($datasheetUrl !== ''): ?>
                <a href="<?= str_starts_with($datasheetUrl, 'http') ? e($datasheetUrl) : asset($datasheetUrl) ?>" target="_blank" rel="noopener noreferrer" class="text-brand no-underline hover:underline" style="text-transform:none;letter-spacing:0;">View current PDF ↗</a>
              <?php endif; ?>
            </label>
            <div class="pf-datasheet-grid">
              <input type="text" id="datasheet_url" name="datasheet_url" value="<?= e($datasheetUrl) ?>"
                     placeholder="https://... or assets/datasheets/..." class="pf-input">
              <label class="pf-upload-btn" for="datasheet_file">
                <span>Upload PDF</span>
                <input type="file" id="datasheet_file" name="datasheet_file" accept=".pdf,application/pdf" class="hidden">
              </label>
            </div>
            <p class="pf-hint" id="datasheet-file-hint">Supports external datasheet links or direct `.pdf` uploads.</p>
          </div>

          <div class="pf-grid-2">
            <div>
              <label class="pf-label" for="website_url">
                <span>Product Website URL</span>
                <?php if ($websiteUrl !== ''): ?>
                  <a href="<?= e($websiteUrl) ?>" target="_blank" rel="noopener noreferrer" class="text-brand no-underline hover:underline" style="text-transform:none;letter-spacing:0;">Open link ↗</a>
                <?php endif; ?>
              </label>
              <input type="url" id="website_url" name="website_url" value="<?= e($websiteUrl) ?>"
                     placeholder="https://www.synalyze.net/" class="pf-input">
              <p class="pf-hint">Optional external product/portal link shown on the product page.</p>
            </div>

            <div>
              <label class="pf-label" for="website_label"><span>Website Button Label</span></label>
              <input type="text" id="website_label" name="website_label" value="<?= e($websiteLabel) ?>"
                     placeholder="Visit Website" class="pf-input">
              <p class="pf-hint">Defaults to <strong>Visit Website</strong> if left blank.</p>
            </div>
          </div>
        </div>
      </section>

      <!-- 3. Overview & Key Highlights -->
      <section class="pf-card">
        <div class="pf-card-header">
          <div class="pf-card-title-wrap">
            <span class="pf-card-icon" aria-hidden="true"><?= icon('bulb') ?></span>
            <div>
              <h2 class="pf-card-title">Overview &amp; Key Highlights</h2>
              <p class="pf-card-sub">Bullet points appear on catalog cards; detailed overview appears on the product page</p>
            </div>
          </div>
          <span class="pf-badge-count" id="bullets-count">0 bullets</span>
        </div>

        <div class="pf-stack">
          <div>
            <label class="pf-label" for="features_text"><span>Key Specifications / Bullet Points (One per line)</span></label>
            <textarea id="features_text" name="features_text" rows="5" class="pf-textarea"
                      placeholder="2103/1074 MB/s sequential read/write throughput&#10;Scale up to 8 drives with Synology Expansion Unit RX418&#10;Built-in 4 x 1GbE ports with 10/25 GbE expansion option&#10;Redundant power supply + Up to 32 GB DDR4 ECC"><?= e($featuresText) ?></textarea>
            <p class="pf-hint">Enter one key highlight per line. Leading bullets (`•`) are optional.</p>
          </div>

          <div>
            <label class="pf-label" for="description"><span>Product Overview / Detailed Description</span></label>
            <textarea id="description" name="description" rows="4" class="pf-textarea"
                      placeholder="Detailed overview shown on the product detail page..."><?= e($description) ?></textarea>
          </div>
        </div>
      </section>

      <!-- 4. Technical Specifications Table -->
      <section class="pf-card">
        <div class="pf-card-header">
          <div class="pf-card-title-wrap">
            <span class="pf-card-icon" aria-hidden="true"><?= icon('menu') ?></span>
            <div>
              <h2 class="pf-card-title">Technical Specifications Table</h2>
              <p class="pf-card-sub">Structured key-value specs rendered on the product detail page</p>
            </div>
          </div>
          <div class="pf-preset-bar">
            <button type="button" class="pf-btn-sm" id="load-brand-preset" data-preset="synology">+ Load Synology NAS Preset</button>
            <button type="button" id="add-spec-row" class="pf-btn-sm pf-btn-primary-sm">+ Add Spec Row</button>
          </div>
        </div>

        <div id="specs-list" class="pf-specs-list" data-next-index="<?= count($currentSpecs) ?>">
          <?php foreach ($currentSpecs as $si => $sp): ?>
            <div class="pf-spec-row spec-row">
              <input type="text" name="specifications[<?= $si ?>][label]" value="<?= e($sp['label'] ?? '') ?>" placeholder="Specification" class="pf-input" style="height:38px;">
              <input type="text" name="specifications[<?= $si ?>][value]" value="<?= e($sp['value'] ?? '') ?>" placeholder="Detail" class="pf-input" style="height:38px;">
              <button type="button" class="pf-spec-remove remove-spec-row">Remove</button>
            </div>
          <?php endforeach; ?>
        </div>
        <div id="specs-empty" class="pf-empty-specs <?= count($currentSpecs) > 0 ? 'hidden' : '' ?>">
          No technical specifications added yet. Click <strong>+ Add Spec Row</strong> or load a quick preset above.
        </div>
      </section>

      <!-- 5. Catalog Filter Tags -->
      <section class="pf-card">
        <div class="pf-card-header">
          <div class="pf-card-title-wrap">
            <span class="pf-card-icon" aria-hidden="true"><?= icon('home') ?></span>
            <div>
              <h2 class="pf-card-title">Catalog Filter Tags</h2>
              <p class="pf-card-sub" id="filter-brand-sub">Showing filter tags for <?= e(ucfirst($brandSlug)) ?></p>
            </div>
          </div>
          <div class="flex items-center gap-2">
            <span class="pf-badge-count" id="tags-count">0 selected</span>
            <button type="button" id="clear-all-tags" class="pf-btn-sm">Clear All</button>
          </div>
        </div>

        <div class="pf-filter-matrix" id="filter-matrix">
          <?php foreach ($tagGroupsByBrand as $bSlug => $groups): ?>
            <div class="pf-brand-tag-panel<?= $bSlug === $brandSlug ? '' : ' hidden' ?>" data-brand-tags="<?= e($bSlug) ?>">
              <?php if (empty($groups)): ?>
                <div class="pf-empty-specs">
                  <strong><?= e(ucfirst($bSlug)) ?></strong> products are filtered automatically by brand in the catalog (no extra hardware filter tags required).
                </div>
              <?php else: ?>
                <div class="pf-filter-matrix">
                  <?php foreach ($groups as $groupName => $tags): ?>
                    <div class="pf-filter-group">
                      <div class="pf-filter-heading"><?= e($groupName) ?></div>
                      <div class="pf-pill-list">
                        <?php foreach ($tags as $tagVal => $tagLabel):
                          $isChecked = ($bSlug === $brandSlug) && in_array($tagVal, $currentTags, true);
                        ?>
                          <label class="pf-pill<?= $isChecked ? ' is-checked' : '' ?>">
                            <input type="checkbox" name="filter_tags[]" value="<?= e($tagVal) ?>"
                                   <?= $isChecked ? 'checked' : '' ?>
                                   <?= $bSlug === $brandSlug ? '' : 'disabled' ?>>
                            <span><?= e($tagLabel) ?></span>
                          </label>
                        <?php endforeach; ?>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </section>
    </div>

    <!-- RIGHT COLUMN: Sticky Live Preview & Publish Panel -->
    <aside class="pf-sidebar">
      <div class="pf-card" style="padding:1.25rem;">
        <div class="pf-card-header" style="padding-bottom:0.75rem;margin-bottom:1rem;">
          <div>
            <h2 class="pf-card-title">Live Card Preview</h2>
            <p class="pf-card-sub">Public catalog appearance</p>
          </div>
        </div>

        <div class="pf-preview-box">
          <div class="pf-preview-top">
            <span class="pf-preview-brand" id="prev-brand"><?= e(strtoupper($brandSlug)) ?></span>
            <span class="pf-preview-cat" id="prev-cat"><?= e($category !== '' ? $category : 'Category') ?></span>
          </div>
          <div class="pf-preview-img-wrap">
            <img id="prev-img" src="<?= e($initialPreviewImg) ?>" alt="Live preview">
          </div>
          <div>
            <h3 class="pf-preview-title" id="prev-model"><?= e($modelName !== '' ? $modelName : 'Model Name') ?></h3>
            <p class="pf-preview-sub" id="prev-sub"><?= e($subtitle !== '' ? $subtitle : 'Subtitle / Hardware Badge') ?></p>
          </div>
          <ul class="pf-preview-bullets" id="prev-bullets"></ul>
        </div>
      </div>

      <div class="pf-card" style="padding:1.25rem;">
        <div class="pf-card-header" style="padding-bottom:0.75rem;margin-bottom:1rem;">
          <div>
            <h2 class="pf-card-title">Publish Readiness</h2>
            <p class="pf-card-sub">Quick completion check</p>
          </div>
        </div>

        <ul class="pf-checklist">
          <li class="pf-check-item">
            <span>Model Name</span>
            <span class="pf-status-dot pf-status-wait" id="chk-model">Required</span>
          </li>
          <li class="pf-check-item">
            <span>Category</span>
            <span class="pf-status-dot pf-status-wait" id="chk-cat">Required</span>
          </li>
          <li class="pf-check-item">
            <span>Spec Rows</span>
            <span class="pf-status-dot pf-status-wait" id="chk-specs">0 rows</span>
          </li>
          <li class="pf-check-item">
            <span>Filter Tags</span>
            <span class="pf-status-dot pf-status-wait" id="chk-tags">0 selected</span>
          </li>
        </ul>

        <div class="pf-actions" style="margin-top:1.15rem;">
          <button type="submit" class="pf-submit-btn">
            <?= $isEdit ? 'Update Product' : 'Save Product' ?>
          </button>
          <a href="<?= url('/admin/products') ?>" class="pf-cancel-btn">Cancel</a>
        </div>
      </div>
    </aside>
  </div>
</form>

<template id="tpl-spec-row">
  <div class="pf-spec-row spec-row">
    <input type="text" name="specifications[__IDX__][label]" placeholder="Specification (e.g. PoE Budget)" class="pf-input" style="height:38px;">
    <input type="text" name="specifications[__IDX__][value]" placeholder="Detail (e.g. 180W IEEE 802.3af/at)" class="pf-input" style="height:38px;">
    <button type="button" class="pf-spec-remove remove-spec-row">Remove</button>
  </div>
</template>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const brandEmblems = <?= json_encode($brandEmblems, JSON_UNESCAPED_SLASHES) ?>;
  const presets = {
    synology: [
      ['CPU', ''],
      ['Memory', ''],
      ['Drive Bays', ''],
      ['LAN Ports', ''],
      ['Form Factor', '']
    ],
    bdcom: [
      ['Ports', ''],
      ['Switching Capacity', ''],
      ['PoE Budget', ''],
      ['Uplinks', ''],
      ['Management', '']
    ],
    draytek: [
      ['WAN Ports', ''],
      ['LAN Ports', ''],
      ['VPN Tunnels', ''],
      ['Firewall Throughput', ''],
      ['Wireless', '']
    ],
    acronis: [
      ['License Type', ''],
      ['Protected Workloads', ''],
      ['Backup Storage', ''],
      ['Ransomware Protection', ''],
      ['Management Console', '']
    ],
    synalyze: [
      ['Deployment', ''],
      ['Supported Platforms', ''],
      ['Key Capabilities', ''],
      ['Official Website', '']
    ],
    vaultnx: [
      ['Encryption Standard', ''],
      ['Architecture', ''],
      ['Storage Protocol', ''],
      ['Official Website', '']
    ]
  };
  const presetLabels = {
    synology: '+ Load Synology NAS Preset',
    bdcom: '+ Load BDCOM Switch Preset',
    draytek: '+ Load DrayTek Router Preset',
    acronis: '+ Load Acronis Cyber Protect Preset',
    synalyze: '+ Load SYNALYZE Preset',
    vaultnx: '+ Load VaultNX Preset'
  };
  const categoriesByBrand = {
    synology: {
      placeholder: 'e.g. Rackmount NAS or Desktop NAS',
      items: ['Rackmount NAS', 'Desktop NAS', 'Expansion Unit', 'High-Density Storage', 'Surveillance NVR']
    },
    bdcom: {
      placeholder: 'e.g. Managed PoE Switch or L3 Core Switch',
      items: ['Managed PoE Switch', 'Managed Switch', 'Unmanaged Switch', 'L3 Core Switch', 'Industrial Switch', 'OLT / GPON']
    },
    draytek: {
      placeholder: 'e.g. Multi-WAN VPN Router or Enterprise Firewall',
      items: ['Multi-WAN VPN Router', 'Enterprise Firewall', 'LTE / 5G Router', 'VDSL2 / Fiber Router', 'Access Point']
    },
    acronis: {
      placeholder: 'e.g. Cyber Backup & Security',
      items: ['Cyber Backup & Security', 'Endpoint Protection', 'Disaster Recovery', 'Cloud Backup', 'Email Security']
    },
    synalyze: {
      placeholder: 'e.g. NAS Log Analytics & Security Auditing',
      items: ['NAS Log Analytics & Security Auditing', 'Compliance & Audit Reporting', 'File Event Monitoring']
    },
    vaultnx: {
      placeholder: 'e.g. Encrypted NAS File Vault',
      items: ['Encrypted NAS File Vault', 'Local-First File Encryption', 'NAS Security Software']
    }
  };

  const brandEl = document.getElementById('brand_slug');
  const catEl = document.getElementById('category');
  const modelEl = document.getElementById('model_name');
  const subEl = document.getElementById('subtitle');
  const featEl = document.getElementById('features_text');
  const imgInput = document.getElementById('image');
  const dropzone = document.getElementById('image-dropzone');
  const thumbImg = document.getElementById('image-preview-thumb');
  const fileChip = document.getElementById('image-file-chip');
  const sheetInput = document.getElementById('datasheet_file');
  const sheetHint = document.getElementById('datasheet-file-hint');
  const slugPrev = document.getElementById('slug-preview');

  const prevBrand = document.getElementById('prev-brand');
  const prevCat = document.getElementById('prev-cat');
  const prevImg = document.getElementById('prev-img');
  const prevModel = document.getElementById('prev-model');
  const prevSub = document.getElementById('prev-sub');
  const prevBullets = document.getElementById('prev-bullets');
  const bulletsCount = document.getElementById('bullets-count');

  const specsList = document.getElementById('specs-list');
  const specsEmpty = document.getElementById('specs-empty');
  const tplSpec = document.getElementById('tpl-spec-row');

  let hasCustomImage = <?= $currentImage !== '' ? 'true' : 'false' ?>;

  const syncPreview = () => {
    const brand = brandEl.value || 'synology';
    const model = modelEl.value.trim();
    const cat = catEl.value.trim();
    const sub = subEl.value.trim();

    const slug = (brand + '-' + (model || 'model-name')).toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
    slugPrev.textContent = '/products/' + slug;

    prevBrand.textContent = brand.toUpperCase();
    prevCat.textContent = cat || 'Category';
    prevModel.textContent = model || 'Model Name';
    prevSub.textContent = sub || 'Subtitle / Hardware Badge';

    if (!hasCustomImage && brandEmblems[brand]) {
      thumbImg.src = brandEmblems[brand];
      prevImg.src = brandEmblems[brand];
    }

    const lines = featEl.value.split('\n').map(l => l.replace(/^[•\-\*]\s*/, '').trim()).filter(Boolean);
    bulletsCount.textContent = lines.length + (lines.length === 1 ? ' bullet' : ' bullets');
    prevBullets.innerHTML = '';
    const previewLines = lines.length ? lines.slice(0, 3) : ['Key specifications appear here...'];
    previewLines.forEach(txt => {
      const li = document.createElement('li');
      li.textContent = txt;
      prevBullets.appendChild(li);
    });

    const chkModel = document.getElementById('chk-model');
    const chkCat = document.getElementById('chk-cat');
    chkModel.textContent = model ? 'Ready' : 'Required';
    chkModel.className = 'pf-status-dot ' + (model ? 'pf-status-ok' : 'pf-status-wait');
    chkCat.textContent = cat ? 'Ready' : 'Required';
    chkCat.className = 'pf-status-dot ' + (cat ? 'pf-status-ok' : 'pf-status-wait');
  };

  const syncCategoryOptions = () => {
    const activeBrand = brandEl.value || 'synology';
    const cfg = categoriesByBrand[activeBrand] || categoriesByBrand.synology;
    const dl = document.getElementById('category-suggestions');
    if (dl) {
      dl.innerHTML = '';
      cfg.items.forEach(item => {
        const opt = document.createElement('option');
        opt.value = item;
        dl.appendChild(opt);
      });
    }
    if (catEl && cfg.placeholder) {
      catEl.placeholder = cfg.placeholder;
    }
  };

  const syncSpecsState = () => {
    const activeBrand = brandEl.value || 'synology';
    const presetBtn = document.getElementById('load-brand-preset');
    if (presetBtn) {
      presetBtn.setAttribute('data-preset', activeBrand);
      presetBtn.textContent = presetLabels[activeBrand] || '+ Load Brand Preset';
    }
    const count = specsList.querySelectorAll('.spec-row').length;
    specsEmpty.classList.toggle('hidden', count > 0);
    const chkSpecs = document.getElementById('chk-specs');
    chkSpecs.textContent = count + (count === 1 ? ' row' : ' rows');
    chkSpecs.className = 'pf-status-dot ' + (count > 0 ? 'pf-status-ok' : 'pf-status-wait');
  };

  const syncTagsState = () => {
    const activeBrand = brandEl.value || 'synology';
    const brandNames = { synology: 'Synology', bdcom: 'BDCOM', draytek: 'DrayTek', acronis: 'Acronis', synalyze: 'SYNALYZE', vaultnx: 'VaultNX' };
    const subEl = document.getElementById('filter-brand-sub');
    if (subEl) subEl.textContent = 'Showing filter tags for ' + (brandNames[activeBrand] || activeBrand);

    let checked = 0;
    document.querySelectorAll('.pf-brand-tag-panel').forEach(panel => {
      const isMatch = panel.getAttribute('data-brand-tags') === activeBrand;
      panel.classList.toggle('hidden', !isMatch);
      panel.querySelectorAll('input[name="filter_tags[]"]').forEach(cb => {
        cb.disabled = !isMatch;
        if (!isMatch) {
          cb.checked = false;
        }
        const pill = cb.closest('.pf-pill');
        if (isMatch && cb.checked) checked++;
        if (pill) pill.classList.toggle('is-checked', isMatch && cb.checked);
      });
    });

    document.getElementById('tags-count').textContent = checked + ' selected';
    const chkTags = document.getElementById('chk-tags');
    chkTags.textContent = checked + ' selected';
    chkTags.className = 'pf-status-dot ' + (checked > 0 ? 'pf-status-ok' : 'pf-status-wait');
  };

  const addSpecRow = (label = '', value = '') => {
    const idx = parseInt(specsList.dataset.nextIndex || '0', 10);
    specsList.dataset.nextIndex = String(idx + 1);
    const wrap = document.createElement('div');
    wrap.innerHTML = tplSpec.innerHTML.replace(/__IDX__/g, String(idx)).trim();
    const row = wrap.firstElementChild;
    if (row) {
      const inputs = row.querySelectorAll('input');
      if (inputs[0]) inputs[0].value = label;
      if (inputs[1]) inputs[1].value = value;
      specsList.appendChild(row);
    }
    syncSpecsState();
  };

  const handleImageFile = (file) => {
    if (!file) return;
    if (!['image/png', 'image/jpeg', 'image/webp'].includes(file.type)) {
      fileChip.textContent = 'Unsupported file type. Please choose PNG, JPG, or WEBP.';
      return;
    }
    const reader = new FileReader();
    reader.onload = (ev) => {
      hasCustomImage = true;
      thumbImg.src = ev.target.result;
      prevImg.src = ev.target.result;
      const kb = Math.max(1, Math.round(file.size / 1024));
      fileChip.textContent = file.name + ' (' + kb + ' KB)';
    };
    reader.readAsDataURL(file);
  };

  [brandEl, catEl, modelEl, subEl, featEl].forEach(el => {
    el?.addEventListener('input', syncPreview);
    el?.addEventListener('change', syncPreview);
  });
  brandEl?.addEventListener('change', () => {
    syncCategoryOptions();
    syncTagsState();
    syncSpecsState();
  });

  imgInput?.addEventListener('change', (e) => {
    if (e.target.files?.[0]) handleImageFile(e.target.files[0]);
  });

  if (dropzone) {
    ['dragenter', 'dragover'].forEach(evt => {
      dropzone.addEventListener(evt, (e) => {
        e.preventDefault();
        dropzone.classList.add('is-dragover');
      });
    });
    ['dragleave', 'drop'].forEach(evt => {
      dropzone.addEventListener(evt, (e) => {
        e.preventDefault();
        dropzone.classList.remove('is-dragover');
      });
    });
    dropzone.addEventListener('drop', (e) => {
      const file = e.dataTransfer?.files?.[0];
      if (file && imgInput) {
        const dt = new DataTransfer();
        dt.items.add(file);
        imgInput.files = dt.files;
        handleImageFile(file);
      }
    });
  }

  sheetInput?.addEventListener('change', (e) => {
    const file = e.target.files?.[0];
    if (file) {
      const kb = Math.max(1, Math.round(file.size / 1024));
      sheetHint.textContent = 'Selected PDF: ' + file.name + ' (' + kb + ' KB)';
    }
  });

  document.getElementById('add-spec-row')?.addEventListener('click', () => addSpecRow());
  document.querySelectorAll('[data-preset]').forEach(btn => {
    btn.addEventListener('click', () => {
      const key = btn.getAttribute('data-preset');
      (presets[key] || []).forEach(([l, v]) => addSpecRow(l, v));
    });
  });

  document.addEventListener('click', (e) => {
    const rem = e.target.closest('.remove-spec-row');
    if (rem) {
      rem.closest('.spec-row')?.remove();
      syncSpecsState();
    }
  });

  document.querySelectorAll('input[name="filter_tags[]"]').forEach(cb => {
    cb.addEventListener('change', syncTagsState);
  });
  document.getElementById('clear-all-tags')?.addEventListener('click', () => {
    document.querySelectorAll('input[name="filter_tags[]"]').forEach(cb => { cb.checked = false; });
    syncTagsState();
  });

  syncPreview();
  syncCategoryOptions();
  syncSpecsState();
  syncTagsState();
});
</script>
