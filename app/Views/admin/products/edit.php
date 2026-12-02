<?php
$title = "Edit Product";
ob_start();

$featuresText = implode("\n", $product['features'] ?? []);
$currentTags = (array)($product['filter_tags'] ?? []);
?>
<style>
  .filter-matrix-card {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 1.5rem;
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
  }
  .filter-section-row {
    padding-bottom: 1.25rem;
    border-bottom: 1px solid #e2e8f0;
  }
  .filter-section-row:last-child {
    padding-bottom: 0;
    border-bottom: none;
  }
  .filter-section-heading {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #0f172a;
    margin-bottom: 0.75rem;
  }
  .filter-options-flex {
    display: flex;
    flex-wrap: wrap;
    gap: 0.6rem 0.85rem;
    align-items: center;
  }
  .filter-pill-label {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    cursor: pointer;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    padding: 0.4rem 0.8rem;
    font-size: 12px;
    font-weight: 500;
    color: #334155;
    transition: all 0.15s ease;
  }
  .filter-pill-label:hover {
    border-color: #0a5cff;
    color: #0a5cff;
    background: #f0f7ff;
  }
  .filter-pill-label input[type="checkbox"] {
    width: 15px;
    height: 15px;
    margin: 0;
    cursor: pointer;
    accent-color: #0a5cff;
  }
</style>
<div class="max-w-4xl mx-auto">
  <div class="admin-card">
    <form method="POST" action="<?= url('/admin/products/' . (int)$product['id'] . '/update') ?>" enctype="multipart/form-data" class="flex flex-col gap-6">
      <!-- Brand & Category -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="brand_slug">Brand *</label>
          <select id="brand_slug" name="brand_slug" required class="w-full h-10 px-3 rounded-lg border border-slate-200 text-xs bg-white font-inherit">
            <option value="synology" <?= ($product['brand_slug'] ?? '') === 'synology' ? 'selected' : '' ?>>Synology (Storage / NAS)</option>
            <option value="bdcom" <?= ($product['brand_slug'] ?? '') === 'bdcom' ? 'selected' : '' ?>>BDCOM (Enterprise Switches)</option>
            <option value="draytek" <?= ($product['brand_slug'] ?? '') === 'draytek' ? 'selected' : '' ?>>DrayTek (Routers &amp; Firewalls)</option>
            <option value="acronis" <?= ($product['brand_slug'] ?? '') === 'acronis' ? 'selected' : '' ?>>Acronis (Cyber Protect)</option>
          </select>
        </div>

        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="category">Category *</label>
          <input type="text" id="category" name="category" required value="<?= e($product['category'] ?? '') ?>" placeholder="e.g. Rackmount NAS / PoE Switch"
                 class="w-full h-10 px-3 rounded-lg border border-slate-200 text-xs font-inherit">
        </div>
      </div>

      <!-- Model Name & Subtitle -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="model_name">Model Name *</label>
          <input type="text" id="model_name" name="model_name" required value="<?= e($product['model_name'] ?? '') ?>" placeholder="e.g. RS822RP+ or S1500-16P2G2S"
                 class="w-full h-10 px-3 rounded-lg border border-slate-200 text-xs font-inherit">
        </div>

        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="subtitle">Subtitle / Badge</label>
          <input type="text" id="subtitle" name="subtitle" value="<?= e($product['subtitle'] ?? '') ?>" placeholder="e.g. 4 Bay 1U RPSU or 16 Port PoE"
                 class="w-full h-10 px-3 rounded-lg border border-slate-200 text-xs font-inherit">
        </div>
      </div>

      <!-- Current Image & New Image Upload -->
      <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="image">Device Photo</label>
        <?php if (!empty($product['image'])): ?>
          <div class="flex items-center gap-3 mb-2 p-2 bg-slate-50 border border-slate-200 rounded-lg w-fit">
            <div style="width: 50px; height: 40px; min-width: 50px; max-width: 50px; min-height: 40px; max-height: 40px; overflow: hidden; display: flex; align-items: center; justify-content: center; background: #fff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 2px;">
              <img src="<?= asset($product['image']) ?>" alt="" style="max-width: 100%; max-height: 100%; width: auto; height: auto; object-fit: contain;">
            </div>
            <span class="text-[11px] text-slate-500 font-medium">Current photo: <?= e(basename($product['image'])) ?></span>
          </div>
        <?php endif; ?>
        <input type="file" id="image" name="image" accept="image/png,image/jpeg,image/webp"
               class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100">
        <p class="text-[11px] text-slate-400 mt-1">Leave empty to keep the existing device photo.</p>
      </div>

      <!-- Feature Bullet Points -->
      <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="features_text">Key Specifications / Bullet Points (One per line)</label>
        <textarea id="features_text" name="features_text" rows="5" placeholder="• Specification bullet item..."
                  class="w-full p-3 rounded-lg border border-slate-200 text-xs font-inherit resize-y leading-relaxed"><?= e($featuresText) ?></textarea>
      </div>

      <!-- Product Overview & Datasheet -->
      <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="description">Product Overview / Detailed Description</label>
        <textarea id="description" name="description" rows="3" placeholder="Detailed overview shown on the product detail page..."
                  class="w-full p-3 rounded-lg border border-slate-200 text-xs font-inherit resize-y leading-relaxed"><?= e($product['description'] ?? '') ?></textarea>
      </div>

      <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="datasheet_url">Datasheet PDF (Path/URL or Upload PDF)</label>
        <input type="text" id="datasheet_url" name="datasheet_url" value="<?= e($product['datasheet_url'] ?? '') ?>" placeholder="https://... or assets/datasheets/..."
               class="w-full h-10 px-3 rounded-lg border border-slate-200 text-xs font-inherit mb-2">
        <input type="file" name="datasheet_file" accept=".pdf"
               class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100">
      </div>

      <!-- Technical Specifications Table -->
      <?php $currentSpecs = is_array($product['specifications'] ?? null) ? $product['specifications'] : []; ?>
      <div>
        <div class="flex items-center justify-between mb-2">
          <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 m-0">Technical Specifications Table</label>
          <button type="button" id="add-spec-row" class="text-xs font-bold text-brand bg-sky-50 border border-sky-200 rounded-lg px-3 py-1.5 cursor-pointer">+ Add Spec Row</button>
        </div>
        <div id="specs-list" class="flex flex-col gap-2" data-next-index="<?= count($currentSpecs) ?>">
          <?php foreach ($currentSpecs as $si => $sp): ?>
            <div style="display:grid;grid-template-columns:1fr 1.6fr auto;gap:0.6rem;align-items:center;" class="spec-row">
              <input type="text" name="specifications[<?= $si ?>][label]" value="<?= e($sp['label'] ?? '') ?>" placeholder="Specification" class="h-9 px-3 rounded-lg border border-slate-200 text-xs font-inherit">
              <input type="text" name="specifications[<?= $si ?>][value]" value="<?= e($sp['value'] ?? '') ?>" placeholder="Detail" class="h-9 px-3 rounded-lg border border-slate-200 text-xs font-inherit">
              <button type="button" class="remove-spec-row text-xs font-bold text-red-600 bg-red-50 border border-red-200 rounded-lg px-2.5 py-1.5 cursor-pointer">Delete</button>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Filter Tags Selection Matrix -->
      <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-2">Assign Filter Tags (Matches catalog sidebar)</label>
        <div class="filter-matrix-card">
          <!-- Drive Bays -->
          <div class="filter-section-row">
            <div class="filter-section-heading">Drive Bays:</div>
            <div class="filter-options-flex">
              <?php foreach (['2 Bay', '4 Bay', '5 Bay', '8 Bay', '12 Bay', '16 Bay', '24 Bay'] as $tag): ?>
                <label class="filter-pill-label">
                  <input type="checkbox" name="filter_tags[]" value="<?= e($tag) ?>" <?= in_array($tag, $currentTags, true) ? 'checked' : '' ?>>
                  <span><?= $tag ?></span>
                </label>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Form Factor -->
          <div class="filter-section-row">
            <div class="filter-section-heading">Form Factor:</div>
            <div class="filter-options-flex">
              <?php foreach (['Desktop', 'Rack Mount'] as $tag): ?>
                <label class="filter-pill-label">
                  <input type="checkbox" name="filter_tags[]" value="<?= e($tag) ?>" <?= in_array($tag, $currentTags, true) ? 'checked' : '' ?>>
                  <span><?= $tag ?></span>
                </label>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Ports & Network Speed -->
          <div class="filter-section-row">
            <div class="filter-section-heading">Ports &amp; Network Speed:</div>
            <div class="filter-options-flex">
              <?php foreach (['10/100', '1G', '2.5G', '10G', '25G'] as $tag): ?>
                <label class="filter-pill-label">
                  <input type="checkbox" name="filter_tags[]" value="<?= e($tag) ?>" <?= in_array($tag, $currentTags, true) ? 'checked' : '' ?>>
                  <span><?= $tag ?></span>
                </label>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Device Role -->
          <div class="filter-section-row">
            <div class="filter-section-heading">Device Role:</div>
            <div class="filter-options-flex">
              <?php foreach (['PoE', 'Non-PoE', 'Manageable', 'Un-Manageable', 'Switch', 'Router / File wall'] as $tag): ?>
                <label class="filter-pill-label">
                  <input type="checkbox" name="filter_tags[]" value="<?= e($tag) ?>" <?= in_array($tag, $currentTags, true) ? 'checked' : '' ?>>
                  <span><?= $tag ?></span>
                </label>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>

      <!-- Submit Row -->
      <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
        <a href="<?= url('/admin/products') ?>" class="btn h-10 px-4 bg-slate-100 text-slate-700 hover:bg-slate-200 text-xs">Cancel</a>
        <button type="submit" class="btn h-10 px-6 text-xs font-semibold cursor-pointer border-0">Update Product</button>
      </div>
    </form>
  </div>
</div>

<template id="tpl-spec-row">
  <div style="display:grid;grid-template-columns:1fr 1.6fr auto;gap:0.6rem;align-items:center;" class="spec-row">
    <input type="text" name="specifications[__IDX__][label]" placeholder="Specification (e.g. PoE Budget)" class="h-9 px-3 rounded-lg border border-slate-200 text-xs font-inherit">
    <input type="text" name="specifications[__IDX__][value]" placeholder="Detail (e.g. 180W IEEE 802.3af/at)" class="h-9 px-3 rounded-lg border border-slate-200 text-xs font-inherit">
    <button type="button" class="remove-spec-row text-xs font-bold text-red-600 bg-red-50 border border-red-200 rounded-lg px-2.5 py-1.5 cursor-pointer">Delete</button>
  </div>
</template>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const list = document.getElementById('specs-list');
  const tpl = document.getElementById('tpl-spec-row');
  document.getElementById('add-spec-row')?.addEventListener('click', () => {
    const idx = parseInt(list.dataset.nextIndex || '0', 10);
    list.dataset.nextIndex = String(idx + 1);
    const wrap = document.createElement('div');
    wrap.innerHTML = tpl.innerHTML.replace(/__IDX__/g, String(idx)).trim();
    if (wrap.firstElementChild) list.appendChild(wrap.firstElementChild);
  });
  document.addEventListener('click', (e) => {
    const btn = e.target.closest('.remove-spec-row');
    if (btn) btn.closest('.spec-row')?.remove();
  });
});
</script>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/layout/base.php';
