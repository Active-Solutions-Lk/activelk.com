<?php
$title = "Add Product";
ob_start();
?>
<div class="max-w-4xl mx-auto">
  <div class="admin-card">
    <form method="POST" action="<?= url('/admin/products/store') ?>" enctype="multipart/form-data" class="flex flex-col gap-5">
      <!-- Brand & Category -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="brand_slug">Brand *</label>
          <select id="brand_slug" name="brand_slug" required class="w-full h-10 px-3 rounded-lg border border-slate-200 text-xs bg-white font-inherit">
            <option value="synology">Synology (Storage / NAS)</option>
            <option value="bdcom">BDCOM (Enterprise Switches)</option>
            <option value="draytek">DrayTek (Routers &amp; Firewalls)</option>
            <option value="acronis">Acronis (Cyber Protect)</option>
          </select>
        </div>

        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="category">Category *</label>
          <input type="text" id="category" name="category" required placeholder="e.g. Rackmount NAS / PoE Switch"
                 class="w-full h-10 px-3 rounded-lg border border-slate-200 text-xs font-inherit">
        </div>
      </div>

      <!-- Model Name & Subtitle -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="model_name">Model Name *</label>
          <input type="text" id="model_name" name="model_name" required placeholder="e.g. RS822RP+ or S1500-16P2G2S"
                 class="w-full h-10 px-3 rounded-lg border border-slate-200 text-xs font-inherit">
        </div>

        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="subtitle">Subtitle / Badge</label>
          <input type="text" id="subtitle" name="subtitle" placeholder="e.g. 4 Bay 1U RPSU or 16 Port PoE"
                 class="w-full h-10 px-3 rounded-lg border border-slate-200 text-xs font-inherit">
        </div>
      </div>

      <!-- Image Upload -->
      <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="image">Device Photo / Logo</label>
        <input type="file" id="image" name="image" accept="image/png,image/jpeg,image/webp"
               class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100">
        <p class="text-[11px] text-slate-400 mt-1">If not uploaded, the brand's official emblem will be used automatically.</p>
      </div>

      <!-- Feature Bullet Points -->
      <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="features_text">Key Specifications / Bullet Points (One per line)</label>
        <textarea id="features_text" name="features_text" rows="5" placeholder="• 2103/1074 MB/s sequential read/write throughput&#10;• Scale up to 8 drives with Synology Expansion Unit RX418&#10;• Built-in 4 x 1GbE ports with 10/25 GbE expansion option&#10;• Redundant power supply + Up to 32 GB DDR4 ECC"
                  class="w-full p-3 rounded-lg border border-slate-200 text-xs font-inherit resize-y leading-relaxed"></textarea>
      </div>

      <!-- Filter Tags Selection Matrix -->
      <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-2">Assign Filter Tags (Matches catalog sidebar)</label>
        <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 flex flex-wrap gap-x-6 gap-y-3 text-xs">
          <div>
            <div class="font-bold text-navy-700 mb-1">Drive Bays:</div>
            <div class="flex flex-wrap gap-2">
              <?php foreach (['2 Bay', '4 Bay', '5 Bay', '8 Bay', '12 Bay', '16 Bay', '24 Bay'] as $tag): ?>
                <label class="inline-flex items-center gap-1.5 cursor-pointer text-slate-600">
                  <input type="checkbox" name="filter_tags[]" value="<?= e($tag) ?>" class="rounded text-brand"> <?= $tag ?>
                </label>
              <?php endforeach; ?>
            </div>
          </div>

          <div>
            <div class="font-bold text-navy-700 mb-1">Form Factor:</div>
            <div class="flex flex-wrap gap-2">
              <?php foreach (['Desktop', 'Rack Mount'] as $tag): ?>
                <label class="inline-flex items-center gap-1.5 cursor-pointer text-slate-600">
                  <input type="checkbox" name="filter_tags[]" value="<?= e($tag) ?>" class="rounded text-brand"> <?= $tag ?>
                </label>
              <?php endforeach; ?>
            </div>
          </div>

          <div>
            <div class="font-bold text-navy-700 mb-1">Ports &amp; Network Speed:</div>
            <div class="flex flex-wrap gap-2">
              <?php foreach (['10/100', '1G', '2.5G', '10G', '25G'] as $tag): ?>
                <label class="inline-flex items-center gap-1.5 cursor-pointer text-slate-600">
                  <input type="checkbox" name="filter_tags[]" value="<?= e($tag) ?>" class="rounded text-brand"> <?= $tag ?>
                </label>
              <?php endforeach; ?>
            </div>
          </div>

          <div>
            <div class="font-bold text-navy-700 mb-1">Device Role:</div>
            <div class="flex flex-wrap gap-2">
              <?php foreach (['PoE', 'Non-PoE', 'Manageable', 'Un-Manageable', 'Switch', 'Router / File wall'] as $tag): ?>
                <label class="inline-flex items-center gap-1.5 cursor-pointer text-slate-600">
                  <input type="checkbox" name="filter_tags[]" value="<?= e($tag) ?>" class="rounded text-brand"> <?= $tag ?>
                </label>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>

      <!-- Submit Row -->
      <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
        <a href="<?= url('/admin/products') ?>" class="btn h-10 px-4 bg-slate-100 text-slate-700 hover:bg-slate-200 text-xs">Cancel</a>
        <button type="submit" class="btn h-10 px-6 text-xs font-semibold cursor-pointer border-0">Save Product</button>
      </div>
    </form>
  </div>
</div>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/layout/base.php';
