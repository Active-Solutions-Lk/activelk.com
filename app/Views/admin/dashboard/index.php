<?php
$title = "Dashboard";
ob_start();
?>
<style>
  .dashboard-container {
    display: flex;
    flex-direction: column;
    gap: 2rem;
  }
  .kpi-row-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 1.5rem;
  }
  .kpi-card {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 1.5rem 1.4rem;
    min-height: 135px;
    position: relative;
    overflow: hidden;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
  }
  .kpi-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #2a8bff, #0a5cff);
    opacity: 0.8;
  }
  .kpi-card-inner {
    display: flex;
    flex-direction: column;
    gap: 0.6rem;
  }
  .dashboard-action-banner {
    background: linear-gradient(135deg, #0b2545 0%, #081225 100%) !important;
    color: #ffffff !important;
    border: 1px solid rgba(255, 255, 255, 0.08) !important;
    border-radius: 16px;
    padding: 1.75rem 2rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1.5rem;
    box-shadow: 0 8px 24px rgba(11, 37, 69, 0.15);
  }
  .dashboard-section-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 2rem;
  }
  @media (max-width: 1024px) {
    .kpi-row-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .dashboard-section-grid {
      grid-template-columns: 1fr;
    }
  }
  @media (max-width: 640px) {
    .kpi-row-grid {
      grid-template-columns: 1fr;
    }
    .dashboard-action-banner {
      flex-direction: column;
      align-items: flex-start;
    }
  }
</style>
<div class="dashboard-container">
  <!-- KPI Metrics Grid: 1 Row 4 Columns -->
  <div class="kpi-row-grid">
    <a href="<?= url('/admin/products') ?>" class="kpi-card no-underline">
      <div class="kpi-card-inner">
        <div class="text-xs font-bold uppercase tracking-wider text-navy-400">Total Products</div>
        <div class="text-3xl font-extrabold text-navy"><?= (int)$totalProducts ?></div>
        <div class="text-xs text-brand font-medium">Active in Catalog</div>
      </div>
    </a>

    <a href="<?= url('/admin/leads?tab=product') ?>" class="kpi-card no-underline">
      <div class="kpi-card-inner">
        <div class="text-xs font-bold uppercase tracking-wider text-navy-400">Product Inquiries</div>
        <div class="text-3xl font-extrabold text-navy"><?= (int)($productInquiryCount ?? 0) ?></div>
        <div class="text-xs text-brand font-medium">Quote &amp; product requests</div>
      </div>
    </a>

    <a href="<?= url('/admin/leads?tab=contact') ?>" class="kpi-card no-underline">
      <div class="kpi-card-inner">
        <div class="text-xs font-bold uppercase tracking-wider text-navy-400">Contact Inquiries</div>
        <div class="text-3xl font-extrabold text-navy"><?= (int)$contactCount ?></div>
        <div class="text-xs text-emerald-600 font-medium">Total inquiries received</div>
      </div>
    </a>

    <a href="<?= url('/admin/leads?tab=reseller') ?>" class="kpi-card no-underline">
      <div class="kpi-card-inner">
        <div class="text-xs font-bold uppercase tracking-wider text-navy-400">Reseller Leads</div>
        <div class="text-3xl font-extrabold text-navy"><?= (int)$resellerCount ?></div>
        <div class="text-xs text-navy-400 font-medium">Partner applications</div>
      </div>
    </a>
  </div>

  <!-- Quick Action Banner -->
  <div class="dashboard-action-banner">
    <div style="flex: 1; min-width: 260px;">
      <h2 style="font-size: 1.15rem; font-weight: 700; color: #ffffff; margin: 0 0 0.35rem 0;">Catalog &amp; Product Management</h2>
      <p style="font-size: 0.82rem; color: rgba(255, 255, 255, 0.75); margin: 0; line-height: 1.5; max-width: 650px;">
        Add new Synology, BDCOM, DrayTek, Acronis, SYNALYZE, or VaultNX solutions, update specifications, and assign filter tags matching customer preferences.
      </p>
    </div>
    <div style="display: flex; gap: 0.85rem; align-items: center; flex-wrap: wrap;">
      <a href="<?= url('/admin/products/create') ?>" style="display: inline-flex; align-items: center; justify-content: center; height: 40px; padding: 0 1.25rem; background: #ffffff; color: #0b1f3a; border-radius: 8px; font-size: 0.8rem; font-weight: 700; text-decoration: none; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
        + Add New Product
      </a>
      <a href="<?= url('/admin/products') ?>" style="display: inline-flex; align-items: center; justify-content: center; height: 40px; padding: 0 1.25rem; background: #0a5cff; color: #ffffff; border-radius: 8px; font-size: 0.8rem; font-weight: 700; text-decoration: none; box-shadow: 0 2px 8px rgba(10,92,255,0.3);">
        View All Products
      </a>
    </div>
  </div>

  <!-- Recent Submissions Split Grid -->
  <div class="dashboard-section-grid">
    <!-- Recent Contact Inquiries -->
    <div class="admin-card flex flex-col">
      <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-3">
        <h3 class="text-sm font-bold text-navy">Recent Inquiries</h3>
        <a href="<?= url('/admin/leads') ?>" class="text-xs text-brand hover:underline font-semibold">View All</a>
      </div>

      <?php if (!empty($recentContacts)): ?>
        <div class="flex flex-col divide-y divide-slate-100">
          <?php foreach ($recentContacts as $c): ?>
            <div class="py-3 flex flex-col gap-1 text-xs">
              <div class="flex items-center justify-between gap-2">
                <span class="font-bold text-navy"><?= e($c['name'] ?? 'Inquiry') ?></span>
                <span class="text-slate-400"><?= e(date('M d, H:i', strtotime($c['created_at'] ?? 'now'))) ?></span>
              </div>
              <div class="text-slate-600 truncate">
                <?= e($c['email'] ?? '') ?> • Product / Topic:
                <span class="font-semibold text-brand"><?= e($c['interest'] ?? ($c['reason'] ?? 'General')) ?></span>
                • <span class="uppercase font-bold text-[10px] text-slate-500"><?= e($c['status'] ?? 'new') ?></span>
              </div>
              <div class="text-slate-500 line-clamp-1 italic"><?= e($c['message'] ?? 'No message body') ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <p class="text-xs text-slate-400 py-6 text-center">No recent inquiries recorded yet.</p>
      <?php endif; ?>
    </div>

    <!-- Recent Reseller Leads -->
    <div class="admin-card flex flex-col">
      <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-3">
        <h3 class="text-sm font-bold text-navy">Recent Re-Seller Applications</h3>
        <a href="<?= url('/admin/leads?tab=reseller') ?>" class="text-xs text-brand hover:underline font-semibold">View All</a>
      </div>

      <?php if (!empty($recentResellers)): ?>
        <div class="flex flex-col divide-y divide-slate-100">
          <?php foreach ($recentResellers as $r): ?>
            <div class="py-3 flex flex-col gap-1 text-xs">
              <div class="flex items-center justify-between">
                <span class="font-bold text-navy"><?= e($r['company_name'] ?? 'Company') ?></span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-amber-50 text-amber-700 border border-amber-200">
                  <?= e($r['status'] ?? 'new') ?>
                </span>
              </div>
              <div class="text-slate-600">Contact: <?= e($r['contact_name'] ?? '') ?> (<?= e($r['phone'] ?? '') ?>)</div>
              <div class="text-slate-400"><?= e($r['email'] ?? '') ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <p class="text-xs text-slate-400 py-6 text-center">No reseller applications recorded yet.</p>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/layout/base.php';
