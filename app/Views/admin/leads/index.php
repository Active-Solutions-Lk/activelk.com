<?php
$title = "Leads & Inquiries";
$activeTab = $activeTab ?? 'all';
$searchQuery = $searchQuery ?? '';
$statusFilter = $statusFilter ?? 'all';
$counts = $counts ?? ['product' => 0, 'contact' => 0, 'reseller' => 0, 'new' => 0];
$productInquiries = $productInquiries ?? [];
$contactMessages = $contactMessages ?? [];
$resellers = $resellers ?? [];

$statusStyle = static function (string $status): string {
    return match (strtolower($status)) {
        'approved', 'resolved' => 'background:#ecfdf5;color:#047857;border-color:#a7f3d0;',
        'contacted', 'reviewing' => 'background:#eff6ff;color:#0a5cff;border-color:#bfdbfe;',
        'rejected' => 'background:#fef2f2;color:#dc2626;border-color:#fecaca;',
        default => 'background:#fffbeb;color:#b45309;border-color:#fde68a;',
    };
};

$renderContactTable = static function (string $heading, string $subtitle, array $rows, string $badgeLabel, string $activeTab, string $searchQuery, string $exportType) use ($statusStyle): void {
    ?>
    <div class="admin-card p-0 overflow-hidden">
      <div class="leads-card-head">
        <div>
          <h2 class="text-sm font-bold text-navy m-0"><?= e($heading) ?> (<?= count($rows) ?>)</h2>
          <p class="text-xs text-slate-400 m-0 mt-0.5"><?= e($subtitle) ?></p>
        </div>
        <a href="<?= url('/admin/leads/export?type=' . urlencode($exportType)) ?>" class="leads-export-btn">
          Export CSV ↓
        </a>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-slate-50 border-b border-slate-100 text-navy-400 uppercase tracking-wider font-bold">
              <th class="p-3 pl-5">Date</th>
              <th class="p-3">Customer</th>
              <th class="p-3">Phone</th>
              <th class="p-3"><?= e($badgeLabel) ?></th>
              <th class="p-3">Message</th>
              <th class="p-3">Status</th>
              <th class="p-3 pr-5 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <?php if (!empty($rows)): ?>
              <?php foreach ($rows as $c): $st = strtolower((string)($c['status'] ?? 'new')); ?>
                <tr class="hover:bg-slate-50/60">
                  <td class="p-3 pl-5 text-slate-400 whitespace-nowrap">
                    <?= e(date('Y-m-d H:i', strtotime($c['created_at'] ?? 'now'))) ?>
                  </td>
                  <td class="p-3">
                    <div class="font-bold text-navy"><?= e($c['name'] ?? '') ?></div>
                    <div><a href="mailto:<?= e($c['email'] ?? '') ?>" class="text-brand hover:underline"><?= e($c['email'] ?? '') ?></a></div>
                    <?php if (!empty($c['company'])): ?>
                      <div class="text-[11px] text-slate-400"><?= e($c['company']) ?></div>
                    <?php endif; ?>
                  </td>
                  <td class="p-3 text-slate-600 whitespace-nowrap"><?= e($c['phone'] ?: '-') ?></td>
                  <td class="p-3">
                    <span class="leads-tag-pill"><?= e($c['interest'] ?: 'General') ?></span>
                    <?php if (!empty($c['source_page']) && str_starts_with((string)$c['source_page'], '/products/')): ?>
                      <div class="mt-1">
                        <a href="<?= url($c['source_page']) ?>" target="_blank" class="text-[11px] text-brand hover:underline">View Product ↗</a>
                      </div>
                    <?php endif; ?>
                  </td>
                  <td class="p-3 text-slate-600 max-w-md break-words"><?= nl2br(e($c['message'] ?? '')) ?></td>
                  <td class="p-3 whitespace-nowrap">
                    <form method="POST" action="<?= url('/admin/leads/contact/' . (int)$c['id'] . '/status') ?>" class="m-0">
                      <input type="hidden" name="return_tab" value="<?= e($activeTab) ?>">
                      <input type="hidden" name="return_q" value="<?= e($searchQuery) ?>">
                      <select name="status" onchange="this.form.submit()" class="leads-status-select" style="<?= $statusStyle($st) ?>">
                        <option value="new" <?= $st === 'new' ? 'selected' : '' ?>>New</option>
                        <option value="contacted" <?= $st === 'contacted' ? 'selected' : '' ?>>Contacted</option>
                        <option value="resolved" <?= $st === 'resolved' ? 'selected' : '' ?>>Resolved</option>
                      </select>
                    </form>
                  </td>
                  <td class="p-3 pr-5 text-right whitespace-nowrap">
                    <form method="POST" action="<?= url('/admin/leads/contact/' . (int)$c['id'] . '/delete') ?>"
                          onsubmit="return confirm('Delete this inquiry permanently?');" class="m-0 inline-block">
                      <input type="hidden" name="return_tab" value="<?= e($activeTab) ?>">
                      <input type="hidden" name="return_q" value="<?= e($searchQuery) ?>">
                      <button type="submit" class="leads-delete-btn">Delete</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="7" class="p-6 text-center text-slate-400">No matching records found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
    <?php
};

ob_start();
?>
<style>
  .leads-page-stack {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
  }
  .leads-kpi-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 1.25rem;
  }
  .leads-kpi-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 1.1rem 1.25rem;
    text-decoration: none;
    transition: border-color 0.2s ease, transform 0.2s ease;
  }
  .leads-kpi-card:hover {
    border-color: #0a5cff;
    transform: translateY(-2px);
  }
  .leads-kpi-label {
    font-size: 0.7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #64748b;
  }
  .leads-kpi-val {
    font-size: 1.65rem;
    font-weight: 800;
    color: #0f172a;
    margin-top: 0.25rem;
    line-height: 1.1;
  }
  .leads-toolbar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
  }
  .leads-tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 0.45rem;
  }
  .leads-tab {
    padding: 0.5rem 0.95rem;
    border-radius: 999px;
    font-size: 0.75rem;
    font-weight: 700;
    text-decoration: none;
    background: #f1f5f9;
    color: #475569;
    transition: all 0.15s ease;
  }
  .leads-tab:hover {
    background: #e2e8f0;
    color: #0f172a;
  }
  .leads-tab.is-active {
    background: linear-gradient(135deg, #2a8bff, #0a5cff);
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(10, 92, 255, 0.25);
  }
  .leads-filter-form {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.6rem;
  }
  .leads-filter-select,
  .leads-filter-input {
    height: 40px;
    border-radius: 10px;
    border: 1px solid #cbd5e1;
    background-color: #ffffff;
    color: #0f172a;
    font-family: inherit;
    font-size: 0.78rem;
  }
  .leads-filter-select {
    padding: 0 2.25rem 0 0.85rem;
    cursor: pointer;
  }
  .leads-filter-input {
    padding: 0 0.85rem;
    min-width: 220px;
  }
  .leads-filter-btn {
    height: 40px;
    padding: 0 1.25rem;
    border-radius: 10px;
    border: 0;
    background: linear-gradient(135deg, #2a8bff, #0a5cff);
    color: #ffffff;
    font-family: inherit;
    font-size: 0.78rem;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(10, 92, 255, 0.22);
  }
  .leads-filter-btn:hover {
    box-shadow: 0 6px 16px rgba(10, 92, 255, 0.32);
  }
  .leads-card-head {
    padding: 1rem 1.25rem;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
  }
  .leads-export-btn {
    padding: 0.4rem 0.85rem;
    border-radius: 8px;
    font-size: 0.72rem;
    font-weight: 700;
    color: #0a5cff;
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    text-decoration: none;
  }
  .leads-export-btn:hover {
    background: #dbeafe;
  }
  .leads-tag-pill {
    display: inline-block;
    padding: 0.2rem 0.55rem;
    border-radius: 6px;
    font-weight: 700;
    font-size: 0.68rem;
    background: #f1f5f9;
    color: #334155;
  }
  .leads-status-select {
    height: 30px;
    padding: 0 1.9rem 0 0.75rem;
    border-radius: 999px;
    border: 1px solid transparent;
    font-family: inherit;
    font-size: 0.7rem;
    font-weight: 700;
    cursor: pointer;
  }
  .leads-delete-btn {
    padding: 0.35rem 0.65rem;
    border-radius: 7px;
    border: 1px solid #fecaca;
    background: #fef2f2;
    color: #dc2626;
    font-family: inherit;
    font-size: 0.7rem;
    font-weight: 700;
    cursor: pointer;
  }
  .leads-delete-btn:hover {
    background: #fee2e2;
  }
  @media (max-width: 900px) {
    .leads-kpi-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }
  @media (max-width: 520px) {
    .leads-kpi-grid {
      grid-template-columns: 1fr;
    }
  }
</style>

<div class="leads-page-stack">
  <!-- Summary KPI Cards -->
  <div class="leads-kpi-grid">
    <a href="<?= url('/admin/leads?tab=product') ?>" class="leads-kpi-card">
      <div class="leads-kpi-label">Product Inquiries</div>
      <div class="leads-kpi-val"><?= (int)$counts['product'] ?></div>
    </a>
    <a href="<?= url('/admin/leads?tab=contact') ?>" class="leads-kpi-card">
      <div class="leads-kpi-label">Contact Messages</div>
      <div class="leads-kpi-val"><?= (int)$counts['contact'] ?></div>
    </a>
    <a href="<?= url('/admin/leads?tab=reseller') ?>" class="leads-kpi-card">
      <div class="leads-kpi-label">Re-Seller Applications</div>
      <div class="leads-kpi-val"><?= (int)$counts['reseller'] ?></div>
    </a>
    <a href="<?= url('/admin/leads?status=new') ?>" class="leads-kpi-card">
      <div class="leads-kpi-label">New / Unreviewed</div>
      <div class="leads-kpi-val" style="color:#0a5cff;"><?= (int)$counts['new'] ?></div>
    </a>
  </div>

  <!-- Tabs & Search Toolbar -->
  <div class="admin-card leads-toolbar">
    <div class="leads-tabs">
      <a href="<?= url('/admin/leads?tab=all') ?>" class="leads-tab <?= $activeTab === 'all' ? 'is-active' : '' ?>">All</a>
      <a href="<?= url('/admin/leads?tab=product') ?>" class="leads-tab <?= $activeTab === 'product' ? 'is-active' : '' ?>">Product Inquiries (<?= (int)$counts['product'] ?>)</a>
      <a href="<?= url('/admin/leads?tab=contact') ?>" class="leads-tab <?= $activeTab === 'contact' ? 'is-active' : '' ?>">Contact Messages (<?= (int)$counts['contact'] ?>)</a>
      <a href="<?= url('/admin/leads?tab=reseller') ?>" class="leads-tab <?= $activeTab === 'reseller' ? 'is-active' : '' ?>">Re-Seller Leads (<?= (int)$counts['reseller'] ?>)</a>
    </div>

    <form method="GET" action="<?= url('/admin/leads') ?>" class="leads-filter-form">
      <input type="hidden" name="tab" value="<?= e($activeTab) ?>">
      <select name="status" class="leads-filter-select">
        <option value="all" <?= $statusFilter === 'all' ? 'selected' : '' ?>>All Statuses</option>
        <option value="new" <?= $statusFilter === 'new' ? 'selected' : '' ?>>New</option>
        <option value="contacted" <?= $statusFilter === 'contacted' ? 'selected' : '' ?>>Contacted</option>
        <option value="resolved" <?= $statusFilter === 'resolved' ? 'selected' : '' ?>>Resolved</option>
        <option value="reviewing" <?= $statusFilter === 'reviewing' ? 'selected' : '' ?>>Reviewing</option>
        <option value="approved" <?= $statusFilter === 'approved' ? 'selected' : '' ?>>Approved</option>
        <option value="rejected" <?= $statusFilter === 'rejected' ? 'selected' : '' ?>>Rejected</option>
      </select>
      <input type="text" name="q" value="<?= e($searchQuery) ?>" placeholder="Search name, email, product..."
             class="leads-filter-input">
      <button type="submit" class="leads-filter-btn">Filter</button>
    </form>
  </div>

  <!-- 1. Product Inquiries -->
  <?php if ($activeTab === 'all' || $activeTab === 'product'): ?>
    <?php $renderContactTable(
        'Product Inquiries',
        'Direct quote and availability requests submitted from product cards & detail pages',
        $productInquiries,
        'Product',
        $activeTab,
        $searchQuery,
        'product'
    ); ?>
  <?php endif; ?>

  <!-- 2. Contact Messages -->
  <?php if ($activeTab === 'all' || $activeTab === 'contact'): ?>
    <?php $renderContactTable(
        'Contact Messages',
        'General inquiries submitted through the /contact page',
        $contactMessages,
        'Topic',
        $activeTab,
        $searchQuery,
        'contact'
    ); ?>
  <?php endif; ?>

  <!-- 3. Re-Seller Applications -->
  <?php if ($activeTab === 'all' || $activeTab === 'reseller'): ?>
    <div class="admin-card p-0 overflow-hidden">
      <div class="leads-card-head">
        <div>
          <h2 class="text-sm font-bold text-navy m-0">Re-Seller Applications (<?= count($resellers) ?>)</h2>
          <p class="text-xs text-slate-400 m-0 mt-0.5">Distributor partner registration requests</p>
        </div>
        <a href="<?= url('/admin/leads/export?type=reseller') ?>" class="leads-export-btn">
          Export CSV ↓
        </a>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-slate-50 border-b border-slate-100 text-navy-400 uppercase tracking-wider font-bold">
              <th class="p-3 pl-5">Date</th>
              <th class="p-3">Company</th>
              <th class="p-3">Contact Person</th>
              <th class="p-3">Email &amp; Phone</th>
              <th class="p-3">Notes / Message</th>
              <th class="p-3">Status</th>
              <th class="p-3 pr-5 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <?php if (!empty($resellers)): ?>
              <?php foreach ($resellers as $r): $rst = strtolower((string)($r['status'] ?? 'new')); ?>
                <tr class="hover:bg-slate-50/60">
                  <td class="p-3 pl-5 text-slate-400 whitespace-nowrap"><?= e(date('Y-m-d H:i', strtotime($r['created_at'] ?? 'now'))) ?></td>
                  <td class="p-3">
                    <div class="font-bold text-navy"><?= e($r['company_name'] ?? '') ?></div>
                    <?php if (!empty($r['website'])): ?>
                      <a href="<?= e($r['website']) ?>" target="_blank" rel="noopener noreferrer" class="text-[11px] text-brand hover:underline">
                        <?= e($r['website']) ?> ↗
                      </a>
                    <?php endif; ?>
                  </td>
                  <td class="p-3 font-medium text-slate-700"><?= e($r['contact_name'] ?? '') ?></td>
                  <td class="p-3">
                    <div><a href="mailto:<?= e($r['email'] ?? '') ?>" class="text-brand hover:underline"><?= e($r['email'] ?? '') ?></a></div>
                    <div class="text-slate-500"><?= e($r['phone'] ?? '') ?></div>
                  </td>
                  <td class="p-3 text-slate-600 max-w-sm break-words"><?= nl2br(e($r['message'] ?: '-')) ?></td>
                  <td class="p-3 whitespace-nowrap">
                    <form method="POST" action="<?= url('/admin/leads/reseller/' . (int)$r['id'] . '/status') ?>" class="m-0">
                      <input type="hidden" name="return_tab" value="<?= e($activeTab) ?>">
                      <input type="hidden" name="return_q" value="<?= e($searchQuery) ?>">
                      <select name="status" onchange="this.form.submit()" class="leads-status-select" style="<?= $statusStyle($rst) ?>">
                        <option value="new" <?= $rst === 'new' ? 'selected' : '' ?>>New</option>
                        <option value="reviewing" <?= $rst === 'reviewing' ? 'selected' : '' ?>>Reviewing</option>
                        <option value="approved" <?= $rst === 'approved' ? 'selected' : '' ?>>Approved</option>
                        <option value="rejected" <?= $rst === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                      </select>
                    </form>
                  </td>
                  <td class="p-3 pr-5 text-right whitespace-nowrap">
                    <form method="POST" action="<?= url('/admin/leads/reseller/' . (int)$r['id'] . '/delete') ?>"
                          onsubmit="return confirm('Delete this reseller application permanently?');" class="m-0 inline-block">
                      <input type="hidden" name="return_tab" value="<?= e($activeTab) ?>">
                      <input type="hidden" name="return_q" value="<?= e($searchQuery) ?>">
                      <button type="submit" class="leads-delete-btn">Delete</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="7" class="p-6 text-center text-slate-400">No reseller applications recorded yet.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php endif; ?>
</div>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/layout/base.php';
