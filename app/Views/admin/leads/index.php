<?php
$title = "Leads & Inquiries";
ob_start();
?>
<div class="flex flex-col gap-8">
  <!-- Contact Inquiries Section -->
  <div class="admin-card p-0 overflow-hidden">
    <div class="p-4 border-b border-slate-100 flex items-center justify-between">
      <div>
        <h2 class="text-sm font-bold text-navy">Customer Inquiries (<?= count($contacts ?? []) ?>)</h2>
        <p class="text-xs text-slate-400">Submissions from /contact and product quote inquiries</p>
      </div>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse text-xs">
        <thead>
          <tr class="bg-slate-50 border-b border-slate-100 text-navy-400 uppercase tracking-wider font-bold">
            <th class="p-3 pl-5">Date</th>
            <th class="p-3">Customer</th>
            <th class="p-3">Phone</th>
            <th class="p-3">Reason / Product</th>
            <th class="p-3 pr-5">Message</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <?php if (!empty($contacts)): ?>
            <?php foreach ($contacts as $c): ?>
              <tr class="hover:bg-slate-50/60">
                <td class="p-3 pl-5 text-slate-400 whitespace-nowrap"><?= e(date('Y-m-d H:i', strtotime($c['created_at'] ?? 'now'))) ?></td>
                <td class="p-3">
                  <div class="font-bold text-navy"><?= e($c['name'] ?? '') ?></div>
                  <a href="mailto:<?= e($c['email'] ?? '') ?>" class="text-brand hover:underline"><?= e($c['email'] ?? '') ?></a>
                </td>
                <td class="p-3 text-slate-600"><?= e($c['phone'] ?? '-') ?></td>
                <td class="p-3">
                  <span class="px-2 py-0.5 rounded font-bold uppercase text-[10px] bg-slate-100 text-slate-700">
                    <?= e($c['reason'] ?? $c['interest'] ?? 'General') ?>
                  </span>
                </td>
                <td class="p-3 pr-5 text-slate-600 max-w-md break-words"><?= nl2br(e($c['message'] ?? '')) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="5" class="p-6 text-center text-slate-400">No contact inquiries found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Reseller Leads Section -->
  <div class="admin-card p-0 overflow-hidden">
    <div class="p-4 border-b border-slate-100 flex items-center justify-between">
      <div>
        <h2 class="text-sm font-bold text-navy">Re-Seller Applications (<?= count($resellers ?? []) ?>)</h2>
        <p class="text-xs text-slate-400">Distributor partner registration requests</p>
      </div>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse text-xs">
        <thead>
          <tr class="bg-slate-50 border-b border-slate-100 text-navy-400 uppercase tracking-wider font-bold">
            <th class="p-3 pl-5">Date</th>
            <th class="p-3">Company</th>
            <th class="p-3">Contact Person</th>
            <th class="p-3">Email &amp; Phone</th>
            <th class="p-3">Status</th>
            <th class="p-3 pr-5">Notes / Message</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <?php if (!empty($resellers)): ?>
            <?php foreach ($resellers as $r): ?>
              <tr class="hover:bg-slate-50/60">
                <td class="p-3 pl-5 text-slate-400 whitespace-nowrap"><?= e(date('Y-m-d H:i', strtotime($r['created_at'] ?? 'now'))) ?></td>
                <td class="p-3 font-bold text-navy"><?= e($r['company_name'] ?? '') ?></td>
                <td class="p-3 font-medium text-slate-700"><?= e($r['contact_name'] ?? '') ?></td>
                <td class="p-3">
                  <div><a href="mailto:<?= e($r['email'] ?? '') ?>" class="text-brand hover:underline"><?= e($r['email'] ?? '') ?></a></div>
                  <div class="text-slate-500"><?= e($r['phone'] ?? '') ?></div>
                </td>
                <td class="p-3">
                  <span class="px-2 py-0.5 rounded-full font-bold uppercase text-[10px] bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <?= e($r['status'] ?? 'new') ?>
                  </span>
                </td>
                <td class="p-3 pr-5 text-slate-600 max-w-sm break-words"><?= nl2br(e($r['message'] ?? '-')) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="6" class="p-6 text-center text-slate-400">No reseller applications recorded yet.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/layout/base.php';
