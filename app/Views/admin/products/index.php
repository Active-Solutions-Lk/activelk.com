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
    transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease, opacity 0.15s ease;
  }
  .product-row-card:hover {
    border-color: rgba(10, 92, 255, 0.3);
    box-shadow: 0 4px 14px rgba(10, 92, 255, 0.06);
  }
  .product-row-card.is-dragging {
    opacity: 0.45;
  }
  .product-row-card.is-drag-over {
    outline: 2px dashed #0a5cff;
    outline-offset: -2px;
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
  .order-cell-wrap {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
  }
  .drag-handle {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 24px;
    height: 30px;
    border-radius: 6px;
    color: #94a3b8;
    cursor: grab;
    user-select: none;
    font-size: 14px;
    letter-spacing: -2px;
    transition: background-color 0.15s ease, color 0.15s ease;
  }
  .drag-handle:hover {
    background: #f1f5f9;
    color: #0a5cff;
  }
  .drag-handle:active {
    cursor: grabbing;
  }
  .order-nudge-group {
    display: inline-flex;
    flex-direction: column;
    gap: 2px;
  }
  .order-nudge-btn {
    width: 20px;
    height: 14px;
    border: 1px solid #e2e8f0;
    background: #f8fafc;
    color: #475569;
    border-radius: 4px;
    font-size: 8px;
    line-height: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    padding: 0;
  }
  .order-nudge-btn:hover {
    background: #eff6ff;
    border-color: #93c5fd;
    color: #0a5cff;
  }
  .order-input {
    width: 52px;
    height: 30px;
    text-align: center;
    border: 1px solid #cbd5e1;
    border-radius: 7px;
    font-size: 12px;
    font-weight: 700;
    color: #0f172a;
    background: #ffffff;
  }
  .order-input:focus {
    outline: none;
    border-color: #0a5cff;
    box-shadow: 0 0 0 2px rgba(10, 92, 255, 0.14);
  }
  .order-toolbar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    padding: 0.75rem 1.1rem;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
  }
  .order-toolbar.has-changes {
    border-color: #93c5fd;
    background: #f8fbff;
  }
  .order-save-btn {
    height: 36px;
    padding: 0 1.1rem;
    border-radius: 9999px;
    border: 0;
    background: #0a5cff;
    color: #ffffff;
    font-size: 0.75rem;
    font-weight: 700;
    cursor: pointer;
    white-space: nowrap;
    transition: background-color 0.15s ease, opacity 0.15s ease;
  }
  .order-save-btn:hover:not(:disabled) {
    background: #0047d6;
  }
  .order-save-btn:disabled {
    opacity: 0.55;
    cursor: not-allowed;
  }
  .order-toast {
    display: none;
    padding: 0.65rem 1rem;
    border-radius: 10px;
    font-size: 0.78rem;
    font-weight: 600;
  }
  .order-toast.is-success {
    display: block;
    background: #ecfdf5;
    color: #065f46;
    border: 1px solid #a7f3d0;
  }
  .order-toast.is-error {
    display: block;
    background: #fef2f2;
    color: #991b1b;
    border: 1px solid #fecaca;
  }
</style>
<div class="flex flex-col gap-5">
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

  <!-- Display Order Toolbar -->
  <div id="order-toolbar" class="order-toolbar">
    <div class="text-xs text-slate-600">
      <strong class="text-navy">Product Display Order:</strong>
      Drag rows using <span style="font-weight:700;color:#475569;">&#8942;&#8942;</span>, use ▲/▼ arrows, or type an order number, then click <strong>Save Order</strong>.
    </div>
    <button type="button" id="btn-save-order" class="order-save-btn">Save Order</button>
  </div>
  <div id="order-toast" class="order-toast"></div>

  <!-- Products Data Table -->
  <div class="overflow-x-auto">
    <table class="w-full text-left product-table-spaced text-xs">
      <thead>
        <tr class="text-navy-400 uppercase tracking-wider font-bold">
          <th class="py-2.5 px-3 pl-4">Order</th>
          <th class="py-2.5 px-4">Product</th>
          <th class="py-2.5 px-4">Brand</th>
          <th class="py-2.5 px-4">Category</th>
          <th class="py-2.5 px-4">Key Specifications</th>
          <th class="py-2.5 px-4">Filter Tags</th>
          <th class="py-2.5 px-4 text-right pr-5">Actions</th>
        </tr>
      </thead>
      <tbody id="products-sortable-body">
        <?php if (!empty($products)): ?>
          <?php foreach ($products as $p): ?>
            <?php $pid = (int)($p['id'] ?? 0); $pOrder = (int)($p['sort_order'] ?? 0); ?>
            <tr class="product-row-card" draggable="true" data-product-id="<?= $pid ?>">
              <td class="py-4 px-3 pl-4 rounded-l-xl whitespace-nowrap">
                <div class="order-cell-wrap">
                  <span class="drag-handle" title="Drag to reorder">&#8942;&#8942;</span>
                  <input type="number" min="0" class="order-input" value="<?= $pOrder ?>" aria-label="Display order for <?= e($p['model_name']) ?>">
                  <div class="order-nudge-group">
                    <button type="button" class="order-nudge-btn" data-move="up" title="Move up">&#9650;</button>
                    <button type="button" class="order-nudge-btn" data-move="down" title="Move down">&#9660;</button>
                  </div>
                </div>
              </td>
              <td class="py-4 px-4">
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
                <a href="<?= url('/admin/products/' . $pid . '/edit') ?>" class="text-slate-600 hover:text-brand font-semibold mr-3">Edit</a>
                <a href="<?= url('/products?brand=' . e($p['brand_slug'])) ?>" target="_blank" class="text-brand hover:underline mr-4 font-semibold">View ↗</a>
                <?php if (!empty($p['id']) && is_numeric($p['id'])): ?>
                  <form method="POST" action="<?= url('/admin/products/' . $pid . '/delete') ?>" class="inline" onsubmit="return confirm('Are you sure you want to delete this product?');">
                    <button type="submit" class="text-red-500 hover:text-red-700 font-semibold cursor-pointer bg-transparent border-0 p-0">Delete</button>
                  </form>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr class="product-row-card">
            <td colspan="7" class="p-8 text-center text-slate-400 rounded-xl">
              No products found matching your filter criteria.
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const tbody = document.getElementById('products-sortable-body');
  const toolbar = document.getElementById('order-toolbar');
  const saveBtn = document.getElementById('btn-save-order');
  const toast = document.getElementById('order-toast');
  if (!tbody || !saveBtn) return;

  const markDirty = () => {
    toolbar?.classList.add('has-changes');
    if (toast) {
      toast.className = 'order-toast';
      toast.textContent = '';
    }
  };

  // Reassign sequential order numbers to visible rows after drag or nudge
  const renumberVisibleRows = () => {
    const rows = Array.from(tbody.querySelectorAll('tr[data-product-id]'));
    const existing = rows.map(r => parseInt(r.querySelector('.order-input')?.value || '0', 10));
    const uniqueCount = new Set(existing).size;
    // If all rows share the same number (e.g. all 0), number 1..N; otherwise preserve sorted slot pool
    const slots = uniqueCount <= 1
      ? rows.map((_, idx) => idx + 1)
      : [...existing].sort((a, b) => a - b);

    rows.forEach((row, idx) => {
      const inp = row.querySelector('.order-input');
      if (inp) inp.value = String(slots[idx]);
    });
    markDirty();
  };

  // Drag & Drop reordering
  let draggedRow = null;
  tbody.addEventListener('dragstart', (e) => {
    const row = e.target.closest('tr[data-product-id]');
    if (!row) return;
    draggedRow = row;
    row.classList.add('is-dragging');
    e.dataTransfer.effectAllowed = 'move';
  });

  tbody.addEventListener('dragend', () => {
    if (draggedRow) draggedRow.classList.remove('is-dragging');
    draggedRow = null;
    tbody.querySelectorAll('.is-drag-over').forEach(el => el.classList.remove('is-drag-over'));
  });

  tbody.addEventListener('dragover', (e) => {
    e.preventDefault();
    const target = e.target.closest('tr[data-product-id]');
    if (!target || target === draggedRow || !draggedRow) return;
    tbody.querySelectorAll('.is-drag-over').forEach(el => el.classList.remove('is-drag-over'));
    target.classList.add('is-drag-over');
  });

  tbody.addEventListener('drop', (e) => {
    e.preventDefault();
    const target = e.target.closest('tr[data-product-id]');
    if (!target || !draggedRow || target === draggedRow) return;
    target.classList.remove('is-drag-over');

    const rect = target.getBoundingClientRect();
    const after = (e.clientY - rect.top) > (rect.height / 2);
    if (after) {
      target.after(draggedRow);
    } else {
      target.before(draggedRow);
    }
    renumberVisibleRows();
  });

  // Up / Down quick move buttons
  tbody.addEventListener('click', (e) => {
    const btn = e.target.closest('.order-nudge-btn');
    if (!btn) return;
    const row = btn.closest('tr[data-product-id]');
    if (!row) return;
    const dir = btn.getAttribute('data-move');
    if (dir === 'up' && row.previousElementSibling) {
      row.previousElementSibling.before(row);
      renumberVisibleRows();
    } else if (dir === 'down' && row.nextElementSibling) {
      row.nextElementSibling.after(row);
      renumberVisibleRows();
    }
  });

  // Manual numeric input change
  tbody.addEventListener('input', (e) => {
    if (e.target.classList.contains('order-input')) {
      markDirty();
    }
  });

  // Save Order to backend
  saveBtn.addEventListener('click', async () => {
    const rows = Array.from(tbody.querySelectorAll('tr[data-product-id]'));
    if (!rows.length) return;

    const orders = rows.map(row => ({
      id: parseInt(row.getAttribute('data-product-id') || '0', 10),
      sort_order: Math.max(0, parseInt(row.querySelector('.order-input')?.value || '0', 10)),
    })).filter(item => item.id > 0);

    const originalText = saveBtn.textContent;
    saveBtn.disabled = true;
    saveBtn.textContent = 'Saving...';

    try {
      const res = await fetch('<?= url('/admin/products/reorder') ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify({ orders }),
      });
      const data = await res.json();
      if (res.ok && data.status === 'success') {
        toolbar?.classList.remove('has-changes');
        if (toast) {
          toast.className = 'order-toast is-success';
          toast.textContent = data.message || 'Product display order saved.';
        }
        // Re-sort DOM rows by the saved sort_order so manual number edits reflect immediately
        rows.sort((a, b) => {
          const va = parseInt(a.querySelector('.order-input')?.value || '0', 10);
          const vb = parseInt(b.querySelector('.order-input')?.value || '0', 10);
          return va - vb;
        }).forEach(r => tbody.appendChild(r));
      } else {
        if (toast) {
          toast.className = 'order-toast is-error';
          toast.textContent = data.message || 'Failed to save product order.';
        }
      }
    } catch (err) {
      if (toast) {
        toast.className = 'order-toast is-error';
        toast.textContent = 'Network error while saving product order.';
      }
    } finally {
      saveBtn.disabled = false;
      saveBtn.textContent = originalText;
    }
  });
});
</script>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/layout/base.php';
