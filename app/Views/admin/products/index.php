<?php
$title = "Product Catalog";
ob_start();
?>
<div class="flex flex-col gap-6">
  <!-- Top Action Bar & Filter Row -->
  <div class="admin-card flex flex-wrap items-center justify-between gap-4">
    <div class="flex items-center gap-2 flex-wrap">
      <span class="text-xs font-bold uppercase text-navy-400 mr-2">Brand:</span>
      <?php foreach (['all' => 'All Brands', 'synology' => 'Synology', 'bdcom' => 'BDCOM', 'draytek' => 'DrayTek', 'acronis' => 'Acronis'] as $slug => $label): ?>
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
  <div class="admin-card p-0 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse text-xs">
        <thead>
          <tr class="bg-slate-50 border-b border-slate-100 text-navy-400 uppercase tracking-wider font-bold">
            <th class="p-3.5 pl-5">Product</th>
            <th class="p-3.5">Brand</th>
            <th class="p-3.5">Category</th>
            <th class="p-3.5">Key Specifications</th>
            <th class="p-3.5">Filter Tags</th>
            <th class="p-3.5 text-right pr-5">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <?php if (!empty($products)): ?>
            <?php foreach ($products as $p): ?>
              <tr class="hover:bg-slate-50/60 transition-colors">
                <td class="p-3.5 pl-5 flex items-center gap-3">
                  <div class="w-12 h-10 rounded-lg bg-slate-100 border border-slate-200/80 flex items-center justify-center p-1 shrink-0">
                    <img src="<?= asset($p['image']) ?>" alt="" class="max-h-full max-w-full object-contain">
                  </div>
                  <div>
                    <div class="font-bold text-navy text-sm"><?= e($p['model_name']) ?></div>
                    <div class="text-[11px] text-slate-400"><?= e($p['subtitle'] ?? '') ?></div>
                  </div>
                </td>
                <td class="p-3.5">
                  <span class="px-2.5 py-0.5 rounded-full font-bold uppercase text-[10px] bg-sky-50 text-sky-700 border border-sky-200">
                    <?= e($p['brand_slug']) ?>
                  </span>
                </td>
                <td class="p-3.5 font-medium text-slate-700">
                  <?= e($p['category'] ?? 'Enterprise') ?>
                </td>
                <td class="p-3.5 max-w-xs">
                  <ul class="list-disc list-inside text-slate-500 text-[11px] space-y-0.5">
                    <?php foreach (array_slice($p['features'] ?? [], 0, 2) as $feat): ?>
                      <li class="truncate"><?= e($feat) ?></li>
                    <?php endforeach; ?>
                  </ul>
                </td>
                <td class="p-3.5 max-w-[200px]">
                  <div class="flex flex-wrap gap-1">
                    <?php foreach (array_slice($p['filter_tags'] ?? [], 0, 3) as $tag): ?>
                      <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px]"><?= e($tag) ?></span>
                    <?php endforeach; ?>
                  </div>
                </td>
                <td class="p-3.5 text-right pr-5 whitespace-nowrap">
                  <a href="<?= url('/products?brand=' . e($p['brand_slug'])) ?>" target="_blank" class="text-brand hover:underline mr-3 font-semibold">View ↗</a>
                  <?php if (!empty($p['id']) && is_numeric($p['id'])): ?>
                    <form method="POST" action="<?= url('/admin/products/' . (int)$p['id'] . '/delete') ?>" class="inline" onsubmit="return confirm('Are you sure you want to delete this product?');">
                      <button type="submit" class="text-red-500 hover:text-red-700 font-semibold cursor-pointer bg-transparent border-0 p-0">Delete</button>
                    </form>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="6" class="p-8 text-center text-slate-400">
                No products found matching your filter criteria.
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/layout/base.php';
