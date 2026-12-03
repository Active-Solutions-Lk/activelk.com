<?php
$title = "Site Settings";
ob_start();
?>
<style>
  .settings-row-2 {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1rem;
  }
  @media (max-width: 768px) {
    .settings-row-2 {
      grid-template-columns: 1fr;
    }
  }
  .footer-link-row {
    display: grid;
    grid-template-columns: 1fr 1.2fr auto auto;
    gap: 0.65rem;
    align-items: center;
    padding: 0.6rem;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
  }
  @media (max-width: 768px) {
    .footer-link-row {
      grid-template-columns: 1fr;
    }
  }
</style>

<div class="max-w-4xl mx-auto">
  <form method="POST" action="<?= url('/admin/settings/update') ?>" class="flex flex-col" style="gap: 1.75rem;">
    <!-- General & Contact Info -->
    <div class="admin-card flex flex-col gap-5">
      <div class="flex items-center justify-between border-b border-slate-100 pb-3">
        <h2 class="text-base font-bold text-navy m-0">General &amp; Head Office Details</h2>
        <a href="<?= url('/contact') ?>" target="_blank" class="text-xs font-bold text-brand no-underline hover:underline">View Contact Page ↗</a>
      </div>

      <div class="settings-row-2">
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
      </div>

      <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="head_office_address">Head Office Address</label>
        <textarea id="head_office_address" name="head_office_address" rows="2" required
                  class="w-full p-3 rounded-lg border border-slate-200 text-xs font-inherit resize-y leading-relaxed"><?= e($settings['head_office_address'] ?? '') ?></textarea>
      </div>

      <div class="settings-row-2">
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="site_title">Global Site Title</label>
          <input type="text" id="site_title" name="site_title" value="<?= e($settings['site_title'] ?? '') ?>" required
                 class="w-full h-10 px-3 rounded-lg border border-slate-200 text-xs font-inherit">
        </div>

        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="site_description">Meta Description</label>
          <input type="text" id="site_description" name="site_description" value="<?= e($settings['site_description'] ?? '') ?>"
                 class="w-full h-10 px-3 rounded-lg border border-slate-200 text-xs font-inherit">
        </div>
      </div>
    </div>

    <!-- Contact Page Header & Location Map -->
    <div class="admin-card flex flex-col gap-5">
      <h2 class="text-base font-bold text-navy m-0 border-b border-slate-100 pb-3">Contact Page Content &amp; Location Map</h2>

      <div class="settings-row-2">
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="contact_badge">Contact Page Badge</label>
          <input type="text" id="contact_badge" name="contact_badge" value="<?= e($settings['contact_badge'] ?? '') ?>" required
                 class="w-full h-10 px-3 rounded-lg border border-slate-200 text-xs font-inherit">
        </div>

        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="contact_title">Contact Page Headline</label>
          <input type="text" id="contact_title" name="contact_title" value="<?= e($settings['contact_title'] ?? '') ?>" required
                 class="w-full h-10 px-3 rounded-lg border border-slate-200 text-xs font-inherit">
        </div>
      </div>

      <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="contact_subtitle">Contact Page Subtitle</label>
        <textarea id="contact_subtitle" name="contact_subtitle" rows="2" required
                  class="w-full p-3 rounded-lg border border-slate-200 text-xs font-inherit resize-y leading-relaxed"><?= e($settings['contact_subtitle'] ?? '') ?></textarea>
      </div>

      <div class="settings-row-2">
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="contact_email_hint">E-mail Card Hint</label>
          <input type="text" id="contact_email_hint" name="contact_email_hint" value="<?= e($settings['contact_email_hint'] ?? '') ?>"
                 class="w-full h-10 px-3 rounded-lg border border-slate-200 text-xs font-inherit">
        </div>

        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="contact_phone_hint">Hot-line Card Hint</label>
          <input type="text" id="contact_phone_hint" name="contact_phone_hint" value="<?= e($settings['contact_phone_hint'] ?? '') ?>"
                 class="w-full h-10 px-3 rounded-lg border border-slate-200 text-xs font-inherit">
        </div>
      </div>

      <div class="settings-row-2">
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="contact_location_heading">Location Section Heading</label>
          <input type="text" id="contact_location_heading" name="contact_location_heading" value="<?= e($settings['contact_location_heading'] ?? '') ?>"
                 class="w-full h-10 px-3 rounded-lg border border-slate-200 text-xs font-inherit">
        </div>

        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="contact_map_link_url">Open in Google Maps Link (Optional)</label>
          <input type="url" id="contact_map_link_url" name="contact_map_link_url" value="<?= e($settings['contact_map_link_url'] ?? '') ?>"
                 placeholder="Leave blank to auto-generate from address"
                 class="w-full h-10 px-3 rounded-lg border border-slate-200 text-xs font-inherit">
        </div>
      </div>

      <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="contact_map_embed_url">Google Maps Embed / Street View URL (or iframe code)</label>
        <textarea id="contact_map_embed_url" name="contact_map_embed_url" rows="3" required
                  class="w-full p-3 rounded-lg border border-slate-200 text-xs font-inherit resize-y leading-relaxed"><?= e($settings['contact_map_embed_url'] ?? '') ?></textarea>
      </div>
    </div>

    <!-- Social Media Pages -->
    <div class="admin-card flex flex-col gap-5">
      <div class="flex items-center justify-between border-b border-slate-100 pb-3">
        <h2 class="text-base font-bold text-navy m-0">Social Media Pages</h2>
        <span class="text-xs text-slate-500">Leave blank to hide a platform from the website &amp; footer</span>
      </div>

      <div class="settings-row-2">
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="social_linkedin">LinkedIn URL</label>
          <input type="url" id="social_linkedin" name="social_linkedin" value="<?= e($settings['social_linkedin'] ?? '') ?>"
                 placeholder="https://lk.linkedin.com/company/active-solutions-sri-lanka"
                 class="w-full h-10 px-3 rounded-lg border border-slate-200 text-xs font-inherit">
        </div>

        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="social_facebook">Facebook URL</label>
          <input type="url" id="social_facebook" name="social_facebook" value="<?= e($settings['social_facebook'] ?? '') ?>"
                 placeholder="https://www.facebook.com/activelk/"
                 class="w-full h-10 px-3 rounded-lg border border-slate-200 text-xs font-inherit">
        </div>
      </div>

      <div class="settings-row-2">
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="social_instagram">Instagram URL</label>
          <input type="url" id="social_instagram" name="social_instagram" value="<?= e($settings['social_instagram'] ?? '') ?>"
                 placeholder="https://www.instagram.com/activesolutionssl/"
                 class="w-full h-10 px-3 rounded-lg border border-slate-200 text-xs font-inherit">
        </div>

        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="social_youtube">YouTube URL (Optional)</label>
          <input type="url" id="social_youtube" name="social_youtube" value="<?= e($settings['social_youtube'] ?? '') ?>"
                 placeholder="https://www.youtube.com/@..."
                 class="w-full h-10 px-3 rounded-lg border border-slate-200 text-xs font-inherit">
        </div>
      </div>

      <div class="settings-row-2">
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="social_x">X (Twitter) URL (Optional)</label>
          <input type="url" id="social_x" name="social_x" value="<?= e($settings['social_x'] ?? '') ?>"
                 placeholder="https://x.com/..."
                 class="w-full h-10 px-3 rounded-lg border border-slate-200 text-xs font-inherit">
        </div>
      </div>
    </div>

    <!-- Footer Navigation & Action Links -->
    <div class="admin-card flex flex-col gap-5">
      <div class="flex items-center justify-between border-b border-slate-100 pb-3">
        <div>
          <h2 class="text-base font-bold text-navy m-0">Footer Navigation &amp; Action Links</h2>
          <p class="text-xs text-slate-500 m-0 mt-0.5">Manage all CTA buttons, Company links, and Solutions links shown in the website footer</p>
        </div>
      </div>

      <div class="settings-row-2">
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="footer_cta_primary_label">Pre-Footer Primary Button Label</label>
          <input type="text" id="footer_cta_primary_label" name="footer_cta_primary_label" value="<?= e($settings['footer_cta_primary_label'] ?? '') ?>"
                 placeholder="Get In Touch" class="w-full h-10 px-3 rounded-lg border border-slate-200 text-xs font-inherit">
        </div>
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="footer_cta_primary_href">Pre-Footer Primary Button URL</label>
          <input type="text" id="footer_cta_primary_href" name="footer_cta_primary_href" value="<?= e($settings['footer_cta_primary_href'] ?? '') ?>"
                 placeholder="/contact" class="w-full h-10 px-3 rounded-lg border border-slate-200 text-xs font-inherit">
        </div>
      </div>

      <div class="settings-row-2">
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="footer_cta_secondary_label">Pre-Footer Secondary Button Label</label>
          <input type="text" id="footer_cta_secondary_label" name="footer_cta_secondary_label" value="<?= e($settings['footer_cta_secondary_label'] ?? '') ?>"
                 placeholder="Browse Solutions" class="w-full h-10 px-3 rounded-lg border border-slate-200 text-xs font-inherit">
        </div>
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="footer_cta_secondary_href">Pre-Footer Secondary Button URL</label>
          <input type="text" id="footer_cta_secondary_href" name="footer_cta_secondary_href" value="<?= e($settings['footer_cta_secondary_href'] ?? '') ?>"
                 placeholder="/products" class="w-full h-10 px-3 rounded-lg border border-slate-200 text-xs font-inherit">
        </div>
      </div>

      <div class="settings-row-2">
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="footer_partner_cta_label">Partner CTA Label</label>
          <input type="text" id="footer_partner_cta_label" name="footer_partner_cta_label" value="<?= e($settings['footer_partner_cta_label'] ?? '') ?>"
                 placeholder="Become a Partner" class="w-full h-10 px-3 rounded-lg border border-slate-200 text-xs font-inherit">
        </div>
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="footer_partner_cta_href">Partner CTA URL</label>
          <input type="text" id="footer_partner_cta_href" name="footer_partner_cta_href" value="<?= e($settings['footer_partner_cta_href'] ?? '') ?>"
                 placeholder="/reseller-register" class="w-full h-10 px-3 rounded-lg border border-slate-200 text-xs font-inherit">
        </div>
      </div>

      <div class="settings-row-2">
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="footer_support_label">Bottom Bar Link Label</label>
          <input type="text" id="footer_support_label" name="footer_support_label" value="<?= e($settings['footer_support_label'] ?? '') ?>"
                 placeholder="Support" class="w-full h-10 px-3 rounded-lg border border-slate-200 text-xs font-inherit">
        </div>
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-navy-600 mb-1.5" for="footer_support_href">Bottom Bar Link URL</label>
          <input type="text" id="footer_support_href" name="footer_support_href" value="<?= e($settings['footer_support_href'] ?? '') ?>"
                 placeholder="/contact" class="w-full h-10 px-3 rounded-lg border border-slate-200 text-xs font-inherit">
        </div>
      </div>

      <!-- Company Links Repeater -->
      <?php $companyLinks = (array)($settings['footer_company_links'] ?? []); ?>
      <div class="pt-3 border-t border-slate-100">
        <div class="flex items-center justify-between mb-3">
          <span class="text-xs font-bold uppercase tracking-wider text-navy-600">Company Column Links</span>
          <button type="button" class="text-xs font-bold text-brand bg-sky-50 border border-sky-200 rounded-lg px-3 py-1.5 cursor-pointer"
                  data-add-footer-link="footer-company-list" data-prefix="footer_company_links">+ Add Company Link</button>
        </div>
        <div id="footer-company-list" class="flex flex-col" style="gap:0.65rem;" data-next-index="<?= count($companyLinks) ?>">
          <?php foreach ($companyLinks as $ci => $cl): ?>
            <div class="footer-link-row">
              <input type="text" name="footer_company_links[<?= $ci ?>][label]" value="<?= e($cl['label'] ?? '') ?>" placeholder="Link Label" class="w-full h-9 px-3 rounded-lg border border-slate-200 text-xs font-inherit bg-white">
              <input type="text" name="footer_company_links[<?= $ci ?>][href]" value="<?= e($cl['href'] ?? '') ?>" placeholder="/about or https://..." class="w-full h-9 px-3 rounded-lg border border-slate-200 text-xs font-inherit bg-white">
              <label style="display:inline-flex;align-items:center;gap:0.35rem;font-size:11px;color:#475569;white-space:nowrap;cursor:pointer;">
                <input type="checkbox" name="footer_company_links[<?= $ci ?>][external]" value="1" <?= !empty($cl['external']) ? 'checked' : '' ?> style="accent-color:#0a5cff;">
                <span>New tab</span>
              </label>
              <button type="button" class="remove-footer-link text-xs font-bold text-red-600 bg-red-50 border border-red-200 rounded-lg px-2.5 py-1.5 cursor-pointer">Remove</button>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Solutions Links Repeater -->
      <?php $solutionsLinks = (array)($settings['footer_solutions_links'] ?? []); ?>
      <div class="pt-3 border-t border-slate-100">
        <div class="flex items-center justify-between mb-3">
          <span class="text-xs font-bold uppercase tracking-wider text-navy-600">Solutions Column Links</span>
          <button type="button" class="text-xs font-bold text-brand bg-sky-50 border border-sky-200 rounded-lg px-3 py-1.5 cursor-pointer"
                  data-add-footer-link="footer-solutions-list" data-prefix="footer_solutions_links">+ Add Solution Link</button>
        </div>
        <div id="footer-solutions-list" class="flex flex-col" style="gap:0.65rem;" data-next-index="<?= count($solutionsLinks) ?>">
          <?php foreach ($solutionsLinks as $si => $sl): ?>
            <div class="footer-link-row">
              <input type="text" name="footer_solutions_links[<?= $si ?>][label]" value="<?= e($sl['label'] ?? '') ?>" placeholder="Link Label" class="w-full h-9 px-3 rounded-lg border border-slate-200 text-xs font-inherit bg-white">
              <input type="text" name="footer_solutions_links[<?= $si ?>][href]" value="<?= e($sl['href'] ?? '') ?>" placeholder="/products?brand=... or https://..." class="w-full h-9 px-3 rounded-lg border border-slate-200 text-xs font-inherit bg-white">
              <label style="display:inline-flex;align-items:center;gap:0.35rem;font-size:11px;color:#475569;white-space:nowrap;cursor:pointer;">
                <input type="checkbox" name="footer_solutions_links[<?= $si ?>][external]" value="1" <?= !empty($sl['external']) ? 'checked' : '' ?> style="accent-color:#0a5cff;">
                <span>New tab</span>
              </label>
              <button type="button" class="remove-footer-link text-xs font-bold text-red-600 bg-red-50 border border-red-200 rounded-lg px-2.5 py-1.5 cursor-pointer">Remove</button>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="flex justify-end pt-3 border-t border-slate-100">
        <button type="submit" class="btn h-10 px-6 text-xs font-semibold cursor-pointer border-0">
          Save Settings
        </button>
      </div>
    </div>
  </form>
</div>

<template id="tpl-footer-link-row">
  <div class="footer-link-row">
    <input type="text" name="__PREFIX__[__IDX__][label]" placeholder="Link Label" class="w-full h-9 px-3 rounded-lg border border-slate-200 text-xs font-inherit bg-white">
    <input type="text" name="__PREFIX__[__IDX__][href]" placeholder="/path or https://..." class="w-full h-9 px-3 rounded-lg border border-slate-200 text-xs font-inherit bg-white">
    <label style="display:inline-flex;align-items:center;gap:0.35rem;font-size:11px;color:#475569;white-space:nowrap;cursor:pointer;">
      <input type="checkbox" name="__PREFIX__[__IDX__][external]" value="1" style="accent-color:#0a5cff;">
      <span>New tab</span>
    </label>
    <button type="button" class="remove-footer-link text-xs font-bold text-red-600 bg-red-50 border border-red-200 rounded-lg px-2.5 py-1.5 cursor-pointer">Remove</button>
  </div>
</template>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const tpl = document.getElementById('tpl-footer-link-row');
  document.querySelectorAll('[data-add-footer-link]').forEach(btn => {
    btn.addEventListener('click', () => {
      const list = document.getElementById(btn.getAttribute('data-add-footer-link'));
      const prefix = btn.getAttribute('data-prefix');
      if (!list || !tpl) return;
      const idx = parseInt(list.dataset.nextIndex || '0', 10);
      list.dataset.nextIndex = String(idx + 1);
      const wrap = document.createElement('div');
      wrap.innerHTML = tpl.innerHTML.replace(/__PREFIX__/g, prefix).replace(/__IDX__/g, String(idx)).trim();
      if (wrap.firstElementChild) list.appendChild(wrap.firstElementChild);
    });
  });
  document.addEventListener('click', (e) => {
    const rem = e.target.closest('.remove-footer-link');
    if (rem) rem.closest('.footer-link-row')?.remove();
  });
});
</script>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/layout/base.php';
