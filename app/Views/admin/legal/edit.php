<?php
use App\Models\LegalContent;

$title = "Legal Pages Manager";
$legalPages = $legalPages ?? LegalContent::getAll();
$activeTab  = $activeTab ?? LegalContent::PAGE_PRIVACY;

$tabsMeta = [
    LegalContent::PAGE_PRIVACY => [
        'label' => 'Privacy Policy',
        'url'   => url('/privacy-policy'),
    ],
    LegalContent::PAGE_TERMS => [
        'label' => 'Terms of Use',
        'url'   => url('/terms-of-use'),
    ],
];

ob_start();
?>
<style>
  .legal-admin-tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 0.6rem;
  }
  .legal-admin-tab {
    padding: 0.65rem 1.2rem;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
    background: #fff;
    color: #475569;
    font-size: 0.82rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
  }
  .legal-admin-tab:hover {
    border-color: #94a3b8;
    color: #0f172a;
  }
  .legal-admin-tab.is-active {
    background: #0a5cff;
    border-color: #0a5cff;
    color: #fff;
    box-shadow: 0 4px 12px rgba(10, 92, 255, 0.24);
  }
  .legal-tab-panel {
    display: none;
  }
  .legal-tab-panel.is-active {
    display: block;
  }
  .legal-field-label {
    display: block;
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #475569;
    margin-bottom: 0.4rem;
  }
  .legal-input,
  .legal-textarea {
    width: 100%;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 0.65rem 0.85rem;
    font-size: 0.84rem;
    font-family: inherit;
    color: #0f172a;
    background: #fff;
    box-sizing: border-box;
  }
  .legal-textarea {
    resize: vertical;
    line-height: 1.6;
  }
  .legal-section-row {
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 1.15rem;
    background: #f8fafc;
  }
  .btn-row-action {
    background: #fff;
    color: #334155;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    padding: 0.3rem 0.65rem;
    font-size: 0.72rem;
    font-weight: 700;
    cursor: pointer;
  }
  .btn-row-action:hover {
    background: #f1f5f9;
  }
  .btn-remove-row {
    background: #fee2e2;
    color: #b91c1c;
    border: 1px solid #fecaca;
    border-radius: 8px;
    padding: 0.3rem 0.7rem;
    font-size: 0.72rem;
    font-weight: 700;
    cursor: pointer;
  }
  .btn-remove-row:hover {
    background: #fecaca;
  }
</style>

<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
  <div class="legal-admin-tabs" role="tablist">
    <?php foreach ($tabsMeta as $tabKey => $meta): ?>
      <button type="button"
              class="legal-admin-tab <?= $activeTab === $tabKey ? 'is-active' : '' ?>"
              data-legal-tab="<?= e($tabKey) ?>">
        <?= e($meta['label']) ?>
      </button>
    <?php endforeach; ?>
  </div>
</div>

<?php foreach ($tabsMeta as $tabKey => $meta): ?>
  <?php
    $page     = $legalPages[$tabKey] ?? [];
    $sections = array_values((array)($page['sections'] ?? []));
  ?>
  <div class="legal-tab-panel <?= $activeTab === $tabKey ? 'is-active' : '' ?>" data-legal-panel="<?= e($tabKey) ?>">
    <form method="POST" action="<?= url('/admin/legal/update') ?>" class="flex flex-col gap-6">
      <input type="hidden" name="page_key" value="<?= e($tabKey) ?>">

      <!-- Top Bar -->
      <div class="admin-card flex flex-wrap items-center justify-between gap-4">
        <div>
          <h2 class="text-base font-bold text-navy m-0"><?= e($meta['label']) ?></h2>
          <p class="text-xs text-slate-500 m-0 mt-0.5">
            Public URL: <a href="<?= e($meta['url']) ?>" target="_blank" class="text-brand font-semibold hover:underline"><?= e($meta['url']) ?> ↗</a>
          </p>
        </div>
        <div class="flex items-center gap-3">
          <button type="submit" name="action" value="reset_defaults"
                  onclick="return confirm('Restore default <?= e($meta['label']) ?> content? Your current edits on this page will be replaced.');"
                  class="px-4 py-2 rounded-lg border border-slate-200 bg-white text-slate-600 text-xs font-bold hover:bg-slate-50 cursor-pointer">
            Restore Defaults
          </button>
          <button type="submit" class="btn h-10 px-6 text-xs font-bold border-0 cursor-pointer">
            Save <?= e($meta['label']) ?>
          </button>
        </div>
      </div>

      <!-- SEO & Header -->
      <div class="admin-card">
        <h3 class="text-sm font-bold text-navy m-0 mb-4">Page Header &amp; SEO Metadata</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="legal-field-label">Meta Title</label>
            <input type="text" name="meta_title" value="<?= e($page['meta_title'] ?? '') ?>" class="legal-input">
          </div>
          <div>
            <label class="legal-field-label">Last Updated Label</label>
            <input type="text" name="last_updated" value="<?= e($page['last_updated'] ?? '') ?>" placeholder="e.g., December 2026" class="legal-input">
          </div>
          <div class="md:col-span-2">
            <label class="legal-field-label">Meta Description</label>
            <textarea name="meta_description" rows="2" class="legal-textarea"><?= e($page['meta_description'] ?? '') ?></textarea>
          </div>
          <div>
            <label class="legal-field-label">Hero Badge</label>
            <input type="text" name="badge" value="<?= e($page['badge'] ?? '') ?>" class="legal-input">
          </div>
          <div>
            <label class="legal-field-label">Page Heading (H1)</label>
            <input type="text" name="title" value="<?= e($page['title'] ?? '') ?>" class="legal-input">
          </div>
          <div class="md:col-span-2">
            <label class="legal-field-label">Page Subtitle</label>
            <textarea name="subtitle" rows="2" class="legal-textarea"><?= e($page['subtitle'] ?? '') ?></textarea>
          </div>
        </div>
      </div>

      <!-- Policy / Terms Sections Repeater -->
      <div class="admin-card">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
          <div>
            <h3 class="text-sm font-bold text-navy m-0">Document Sections</h3>
            <p class="text-xs text-slate-500 m-0 mt-0.5">
              Separate paragraphs with a blank line. Start lines with <code>- </code> to render bullet points.
            </p>
          </div>
          <button type="button"
                  class="px-3.5 py-2 rounded-lg bg-sky-50 border border-sky-200 text-brand text-xs font-bold cursor-pointer"
                  data-add-section="sections-list-<?= e($tabKey) ?>">
            + Add Section
          </button>
        </div>

        <div id="sections-list-<?= e($tabKey) ?>" class="flex flex-col gap-4" data-next-index="<?= count($sections) ?>">
          <?php foreach ($sections as $idx => $sec): ?>
            <div class="legal-section-row flex flex-col gap-3">
              <div class="flex flex-wrap items-center justify-between gap-2">
                <span class="text-xs font-bold text-navy-500 section-badge">Section #<?= $idx + 1 ?></span>
                <div class="flex items-center gap-2">
                  <button type="button" class="btn-row-action btn-move-up" title="Move Up">↑ Up</button>
                  <button type="button" class="btn-row-action btn-move-down" title="Move Down">↓ Down</button>
                  <button type="button" class="btn-remove-row">Delete</button>
                </div>
              </div>
              <div>
                <label class="legal-field-label">Section Heading</label>
                <input type="text" name="sections[<?= $idx ?>][title]" value="<?= e($sec['title'] ?? '') ?>" class="legal-input" placeholder="e.g., 1. Information We Collect">
              </div>
              <div>
                <label class="legal-field-label">Section Content</label>
                <textarea name="sections[<?= $idx ?>][body]" rows="5" class="legal-textarea"><?= e($sec['body'] ?? '') ?></textarea>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Contact Callout -->
      <div class="admin-card">
        <h3 class="text-sm font-bold text-navy m-0 mb-4">Bottom Contact Callout</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="legal-field-label">Callout Heading</label>
            <input type="text" name="contact_heading" value="<?= e($page['contact_heading'] ?? '') ?>" class="legal-input">
          </div>
          <div>
            <label class="legal-field-label">Contact Email</label>
            <input type="email" name="contact_email" value="<?= e($page['contact_email'] ?? '') ?>" class="legal-input">
          </div>
          <div class="md:col-span-2">
            <label class="legal-field-label">Callout Note</label>
            <textarea name="contact_note" rows="2" class="legal-textarea"><?= e($page['contact_note'] ?? '') ?></textarea>
          </div>
        </div>
      </div>

      <div class="flex justify-end">
        <button type="submit" class="btn h-11 px-7 text-xs font-bold border-0 cursor-pointer">
          Save <?= e($meta['label']) ?>
        </button>
      </div>
    </form>
  </div>
<?php endforeach; ?>

<template id="tpl-legal-section">
  <div class="legal-section-row flex flex-col gap-3">
    <div class="flex flex-wrap items-center justify-between gap-2">
      <span class="text-xs font-bold text-navy-500 section-badge">New Section</span>
      <div class="flex items-center gap-2">
        <button type="button" class="btn-row-action btn-move-up" title="Move Up">↑ Up</button>
        <button type="button" class="btn-row-action btn-move-down" title="Move Down">↓ Down</button>
        <button type="button" class="btn-remove-row">Delete</button>
      </div>
    </div>
    <div>
      <label class="legal-field-label">Section Heading</label>
      <input type="text" name="sections[__IDX__][title]" class="legal-input" placeholder="e.g., 7. Additional Terms">
    </div>
    <div>
      <label class="legal-field-label">Section Content</label>
      <textarea name="sections[__IDX__][body]" rows="5" class="legal-textarea" placeholder="Write section paragraphs here..."></textarea>
    </div>
  </div>
</template>

<script>
document.addEventListener('DOMContentLoaded', () => {
  // Tabs
  const tabs = document.querySelectorAll('.legal-admin-tab[data-legal-tab]');
  const panels = document.querySelectorAll('.legal-tab-panel[data-legal-panel]');
  tabs.forEach((tab) => {
    tab.addEventListener('click', () => {
      const target = tab.dataset.legalTab;
      tabs.forEach((b) => b.classList.toggle('is-active', b === tab));
      panels.forEach((p) => p.classList.toggle('is-active', p.dataset.legalPanel === target));
      const url = new URL(window.location.href);
      url.searchParams.set('tab', target);
      window.history.replaceState({}, '', url.toString());
    });
  });

  const renumberList = (list) => {
    if (!list) return;
    list.querySelectorAll('.legal-section-row').forEach((row, i) => {
      const badge = row.querySelector('.section-badge');
      if (badge) badge.textContent = 'Section #' + (i + 1);
    });
  };

  // Add Section
  const tpl = document.getElementById('tpl-legal-section');
  document.querySelectorAll('[data-add-section]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const list = document.getElementById(btn.dataset.addSection);
      if (!list || !tpl) return;
      const idx = parseInt(list.dataset.nextIndex || '0', 10);
      list.dataset.nextIndex = String(idx + 1);
      const wrap = document.createElement('div');
      wrap.innerHTML = tpl.innerHTML.replace(/__IDX__/g, String(idx)).trim();
      if (wrap.firstElementChild) {
        list.appendChild(wrap.firstElementChild);
        renumberList(list);
      }
    });
  });

  // Delete & Reorder (delegated)
  document.addEventListener('click', (e) => {
    const removeBtn = e.target.closest('.btn-remove-row');
    if (removeBtn) {
      const row = removeBtn.closest('.legal-section-row');
      const list = row?.parentElement;
      if (row) {
        row.remove();
        renumberList(list);
      }
      return;
    }

    const upBtn = e.target.closest('.btn-move-up');
    if (upBtn) {
      const row = upBtn.closest('.legal-section-row');
      const prev = row?.previousElementSibling;
      if (row && prev) {
        row.parentElement.insertBefore(row, prev);
        renumberList(row.parentElement);
      }
      return;
    }

    const downBtn = e.target.closest('.btn-move-down');
    if (downBtn) {
      const row = downBtn.closest('.legal-section-row');
      const next = row?.nextElementSibling;
      if (row && next) {
        row.parentElement.insertBefore(next, row);
        renumberList(row.parentElement);
      }
    }
  });
});
</script>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/layout/base.php';
