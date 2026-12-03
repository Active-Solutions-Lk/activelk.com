<?php
$title = "Product Catalog";
ob_start();
?>
<style>
  .product-row-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.02);
    transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
  }
  .product-row-card:hover {
    border-color: rgba(10, 92, 255, 0.3);
    box-shadow: 0 4px 14px rgba(10, 92, 255, 0.06);
  }
  .product-table-spaced {
    border-collapse: separate;
    border-spacing: 0 12px;
    width: 100%;
  }
  .product-table-spaced td {
    vertical-align: middle;
  }
  .product-thumb-container {
    width: 64px;
    height: 50px;
    min-width: 64px;
    max-width: 64px;
    min-height: 50px;
    max-height: 50px;
    border-radius: 8px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 4px;
    overflow: hidden;
    flex-shrink: 0;
  }
  .product-thumb-img {
    width: auto !important;
    height: auto !important;
    max-width: 100% !important;
    max-height: 100% !important;
    object-fit: contain !important;
    display: block !important;
    margin: auto !important;
  }
</style>
<div class="flex flex-col gap-6">
  <!-- Top Action Bar & Filter Row -->
  <div class="admin-card flex flex-wrap items-center justify-between gap-4">
    <div class="flex items-center gap-2 flex-wrap">
      <span class="text-xs font-bold uppercase text-navy-400 mr-2">Brand:</span>
      <?php foreach (['all' => 'All Brands', 'synology' => 'Synology', 'bdcom' => 'BDCOM', 'draytek' => 'DrayTek', 'acronis' => 'Acronis', 'synalyze' => 'SYNALYZE', 'vaultnx' => 'VaultNX'] as $slug => $label): ?>
        <a href="<?= url('/admin/products?brand=' . $slug . ($searchQuery ? '&q=' . urlencode($searchQuery) : '')) ?>"
           class="px-3 py-1 rounded-full text-xs font-semibold <?= ($selectedBrand ?? 'all') === $slug ? 'bg-brand text-white shadow' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' ?>">
          <?= $label ?>
        </a>
      <?php endforeach; ?>
    </div>

    <!-- Search input -->
    <form method="GET" action="<?= url('/admin/products') ?>" class="flex items-center gap-2">
      <input type="hidden" name="brand" value="<?= e($selectedBrand ?? 'all') ?>">
      <input type="text" name="q" value="<?= e($searchQuery ?? '') ?>" placeholder="Search model name..."
             class="h-9 px-3 rounded-lg border border-slate-200 text-xs w-48 font-inherit focus:border-brand focus:ring-1 focus:ring-brand">
      <button type="submit" class="btn h-9 px-3 text-xs">Search</button>
      <?php if ($searchQuery): ?>
        <a href="<?= url('/admin/products?brand=' . ($selectedBrand ?? 'all')) ?>" class="text-xs text-slate-400 hover:underline">Clear</a>
      <?php endif; ?>
    </form>
  </div>

  <!-- Products Data Table -->
  <div class="overflow-x-auto">
    <table class="w-full text-left product-table-spaced text-xs">
      <thead>
        <tr class="text-navy-400 uppercase tracking-wider font-bold">
          <th class="py-2.5 px-4 pl-5">Product</th>
          <th class="py-2.5 px-4">Brand</th>
          <th class="py-2.5 px-4">Category</th>
          <th class="py-2.5 px-4">Key Specifications</th>
          <th class="py-2.5 px-4">Filter Tags</th>
          <th class="py-2.5 px-4 text-right pr-5">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($products)): ?>
          <?php foreach ($products as $p): ?>
            <tr class="product-row-card">
              <td class="py-4 px-4 pl-5 rounded-l-xl">
                <div class="flex items-center gap-3">
                  <div class="product-thumb-container" style="width: 64px; height: 50px; min-width: 64px; max-width: 64px; min-height: 50px; max-height: 50px; overflow: hidden; display: flex; align-items: center; justify-content: center; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 4px; flex-shrink: 0;">
                    <img src="<?= asset($p['image']) ?>" alt="<?= e($p['model_name']) ?>" class="product-thumb-img" style="max-width: 100%; max-height: 100%; width: auto; height: auto; object-fit: contain; display: block; margin: auto;">
                  </div>
                  <div>
                    <div class="font-bold text-navy text-sm"><?= e($p['model_name']) ?></div>
                    <div class="text-[11px] text-slate-400"><?= e($p['subtitle'] ?? '') ?></div>
                  </div>
                </div>
              </td>
              <td class="py-4 px-4 whitespace-nowrap">
                <span class="px-2.5 py-1 rounded-full font-bold uppercase text-[10px] bg-sky-50 text-sky-700 border border-sky-200">
                  <?= e($p['brand_slug']) ?>
                </span>
              </td>
              <td class="py-4 px-4 font-semibold text-slate-700">
                <?= e($p['category'] ?? 'Enterprise') ?>
              </td>
              <td class="py-4 px-4 max-w-xs">
                <ul class="list-disc list-inside text-slate-600 text-[11px] space-y-1">
                  <?php foreach (array_slice($p['features'] ?? [], 0, 2) as $feat): ?>
                    <li class="truncate"><?= e($feat) ?></li>
                  <?php endforeach; ?>
                </ul>
              </td>
              <td class="py-4 px-4 max-w-[200px]">
                <div class="flex flex-wrap gap-1">
                  <?php foreach (array_slice($p['filter_tags'] ?? [], 0, 3) as $tag): ?>
                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-medium"><?= e($tag) ?></span>
                  <?php endforeach; ?>
                </div>
              </td>
              <td class="py-4 px-4 text-right pr-5 whitespace-nowrap rounded-r-xl">
                <a href="<?= url('/admin/products/' . (int)($p['id'] ?? 0) . '/edit') ?>" class="text-slate-600 hover:text-brand font-semibold mr-3">Edit</a>
                <a href="<?= url('/products?brand=' . e($p['brand_slug'])) ?>" target="_blank" class="text-brand hover:underline mr-4 font-semibold">View ↗</a>
                <?php if (!empty($p['id']) && is_numeric($p['id'])): ?>
                  <form method="POST" action="<?= url('/admin/products/' . (int)$p['id'] . '/delete') ?>" class="inline" onsubmit="return confirm('Are you sure you want to delete this product?');">
                    <button type="submit" class="text-red-500 hover:text-red-700 font-semibold cursor-pointer bg-transparent border-0 p-0">Delete</button>
                  </form>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr class="product-row-card">
            <td colspan="6" class="p-8 text-center text-slate-400 rounded-xl">
              No products found matching your filter criteria.
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/layout/base.php';
