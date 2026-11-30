<?php
$title = "Site Settings";
ob_start();
?>
<div class="max-w-3xl mx-auto">
  <div class="admin-card">
    <form method="POST" action="<?= url('/admin/settings/update') ?>" class="flex flex-col gap-5">
      <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="contact_email">Head Office Sales Email</label>
        <input type="email" id="contact_email" name="contact_email" value="<?= e($settings['contact_email'] ?? '') ?>" required
               class="w-full h-10 px-3 rounded-lg border border-slate-200 text-xs font-inherit">
      </div>

      <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="contact_phone">Hot-line Number</label>
        <input type="text" id="contact_phone" name="contact_phone" value="<?= e($settings['contact_phone'] ?? '') ?>" required
               class="w-full h-10 px-3 rounded-lg border border-slate-200 text-xs font-inherit">
      </div>

      <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="head_office_address">Head Office Address</label>
        <textarea id="head_office_address" name="head_office_address" rows="3" required
                  class="w-full p-3 rounded-lg border border-slate-200 text-xs font-inherit resize-y leading-relaxed"><?= e($settings['head_office_address'] ?? '') ?></textarea>
      </div>

      <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="site_title">Global Site Title</label>
        <input type="text" id="site_title" name="site_title" value="<?= e($settings['site_title'] ?? '') ?>" required
               class="w-full h-10 px-3 rounded-lg border border-slate-200 text-xs font-inherit">
      </div>

      <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="site_description">Meta Description</label>
        <textarea id="site_description" name="site_description" rows="2"
                  class="w-full p-3 rounded-lg border border-slate-200 text-xs font-inherit resize-y leading-relaxed"><?= e($settings['site_description'] ?? '') ?></textarea>
      </div>

      <div class="flex justify-end pt-3 border-t border-slate-100">
        <button type="submit" class="btn h-10 px-6 text-xs font-semibold cursor-pointer border-0">
          Save Settings
        </button>
      </div>
    </form>
  </div>
</div>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/layout/base.php';
