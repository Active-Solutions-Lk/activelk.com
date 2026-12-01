<?php
$title = "About Page Manager";
$hero         = $about['hero'] ?? [];
$milestones   = $about['milestones'] ?? [];
$distribution = $about['distribution'] ?? [];
$brands       = $distribution['brands'] ?? [];
$perceive     = $about['perceive'] ?? [];
$segments     = $perceive['segments'] ?? [];
$accordion    = $perceive['accordion'] ?? [];
$values       = $about['values'] ?? [];
$valueItems   = $values['items'] ?? [];
$cta          = $about['cta'] ?? [];
ob_start();
?>
<style>
  .about-admin-tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-bottom: 1.5rem;
  }
  .about-admin-tab {
    padding: 0.6rem 1.05rem;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
    background: #fff;
    color: #475569;
    font-size: 0.78rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
  }
  .about-admin-tab:hover {
    border-color: #94a3b8;
    color: #0f172a;
  }
  .about-admin-tab.is-active {
    background: #0a5cff;
    border-color: #0a5cff;
    color: #fff;
    box-shadow: 0 4px 12px rgba(10, 92, 255, 0.24);
  }
  .about-tab-panel {
    display: none;
  }
  .about-tab-panel.is-active {
    display: block;
  }
  .about-field-label {
    display: block;
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #475569;
    margin-bottom: 0.4rem;
  }
  .about-input,
  .about-select,
  .about-textarea {
    width: 100%;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 0.6rem 0.8rem;
    font-size: 0.82rem;
    font-family: inherit;
    color: #0f172a;
    background: #fff;
    box-sizing: border-box;
  }
  .about-textarea {
    resize: vertical;
    line-height: 1.55;
  }
  .repeater-row {
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 1.15rem;
    background: #f8fafc;
    position: relative;
  }
  .btn-remove-row {
    background: #fee2e2;
    color: #b91c1c;
    border: 1px solid #fecaca;
    border-radius: 8px;
    padding: 0.35rem 0.7rem;
    font-size: 0.72rem;
    font-weight: 700;
    cursor: pointer;
  }
  .btn-remove-row:hover {
    background: #fecaca;
  }
  .btn-add-row {
    background: #eff6ff;
    color: #0a5cff;
    border: 1px dashed #93c5fd;
    border-radius: 10px;
    padding: 0.6rem 1rem;
    font-size: 0.78rem;
    font-weight: 700;
    cursor: pointer;
  }
  .btn-add-row:hover {
    background: #dbeafe;
  }
</style>

<div class="max-w-5xl mx-auto">
  <!-- Header Actions -->
  <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <div class="about-admin-tabs m-0" id="about-admin-tabs">
      <button type="button" class="about-admin-tab is-active" data-tab="hero">1. Hero &amp; Vision</button>
      <button type="button" class="about-admin-tab" data-tab="milestones">2. Milestones</button>
      <button type="button" class="about-admin-tab" data-tab="distribution">3. Distribution &amp; Brands</button>
      <button type="button" class="about-admin-tab" data-tab="perceive">4. What We Perceive</button>
      <button type="button" class="about-admin-tab" data-tab="values">5. Values &amp; CTA</button>
    </div>

    <div class="flex items-center gap-2">
      <a href="<?= url('/about') ?>" target="_blank" class="about-admin-tab no-underline">View Live About ↗</a>
      <form method="POST" action="<?= url('/admin/about/update') ?>" onsubmit="return confirm('Restore all About Page sections to their original defaults?');">
        <input type="hidden" name="action" value="reset_defaults">
        <button type="submit" class="about-admin-tab text-red-600 border-red-200 hover:border-red-400">Restore Defaults</button>
      </form>
    </div>
  </div>

  <form method="POST" action="<?= url('/admin/about/update') ?>" enctype="multipart/form-data" id="about-admin-form">
    <!-- TAB 1: HERO, VISION/MISSION & VIDEO -->
    <div class="about-tab-panel is-active" data-panel="hero">
      <div class="admin-card flex flex-col gap-5">
        <h2 class="text-base font-bold text-navy m-0 border-b border-slate-100 pb-3">Page Meta &amp; Hero Header</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="about-field-label">Page Meta Title</label>
            <input type="text" name="hero[meta_title]" value="<?= e($hero['meta_title'] ?? '') ?>" class="about-input" required>
          </div>
          <div>
            <label class="about-field-label">Hero Badge</label>
            <input type="text" name="hero[badge]" value="<?= e($hero['badge'] ?? '') ?>" class="about-input">
          </div>
        </div>
        <div>
          <label class="about-field-label">Page Meta Description</label>
          <textarea name="hero[meta_description]" rows="2" class="about-textarea"><?= e($hero['meta_description'] ?? '') ?></textarea>
        </div>
        <div>
          <label class="about-field-label">Hero Headline</label>
          <input type="text" name="hero[title]" value="<?= e($hero['title'] ?? '') ?>" class="about-input" required>
        </div>
        <div>
          <label class="about-field-label">Hero Subtitle</label>
          <textarea name="hero[subtitle]" rows="2" class="about-textarea"><?= e($hero['subtitle'] ?? '') ?></textarea>
        </div>

        <h2 class="text-base font-bold text-navy m-0 border-b border-slate-100 pb-3 pt-2">Vision &amp; Mission Cards</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div class="repeater-row flex flex-col gap-3">
            <div>
              <label class="about-field-label">Vision Title</label>
              <input type="text" name="hero[vision_title]" value="<?= e($hero['vision_title'] ?? '') ?>" class="about-input">
            </div>
            <div>
              <label class="about-field-label">Vision Description</label>
              <textarea name="hero[vision_desc]" rows="3" class="about-textarea"><?= e($hero['vision_desc'] ?? '') ?></textarea>
            </div>
          </div>
          <div class="repeater-row flex flex-col gap-3">
            <div>
              <label class="about-field-label">Mission Title</label>
              <input type="text" name="hero[mission_title]" value="<?= e($hero['mission_title'] ?? '') ?>" class="about-input">
            </div>
            <div>
              <label class="about-field-label">Mission Description</label>
              <textarea name="hero[mission_desc]" rows="3" class="about-textarea"><?= e($hero['mission_desc'] ?? '') ?></textarea>
            </div>
          </div>
        </div>

        <h2 class="text-base font-bold text-navy m-0 border-b border-slate-100 pb-3 pt-2">Video Showcase</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label class="about-field-label">Video Caption</label>
            <input type="text" name="hero[video_caption]" value="<?= e($hero['video_caption'] ?? '') ?>" class="about-input">
          </div>
          <div>
            <label class="about-field-label">Poster Image Path</label>
            <input type="text" name="hero[video_poster]" value="<?= e($hero['video_poster'] ?? '') ?>" class="about-input mb-2">
            <input type="file" name="video_poster_file" accept=".png,.jpg,.jpeg,.webp" class="text-xs">
          </div>
          <div>
            <label class="about-field-label">Video File Path (MP4/WebM)</label>
            <input type="text" name="hero[video_src]" value="<?= e($hero['video_src'] ?? '') ?>" class="about-input mb-2">
            <input type="file" name="video_src_file" accept=".mp4,.webm" class="text-xs">
          </div>
        </div>
      </div>
    </div>

    <!-- TAB 2: MILESTONES -->
    <div class="about-tab-panel" data-panel="milestones">
      <div class="admin-card flex flex-col gap-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
          <div>
            <h2 class="text-base font-bold text-navy m-0">Company Milestones</h2>
            <p class="text-xs text-navy-400 m-0 mt-0.5">Add, edit, or delete milestone highlight cards.</p>
          </div>
          <button type="button" class="btn-add-row" data-add-target="milestones-list" data-template="tpl-milestone">+ Add Milestone</button>
        </div>

        <div id="milestones-list" class="flex flex-col gap-3" data-next-index="<?= count($milestones) ?>">
          <?php foreach ($milestones as $i => $m): ?>
            <div class="repeater-row">
              <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold text-navy-500">Milestone Card</span>
                <button type="button" class="btn-remove-row">Delete</button>
              </div>
              <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-3">
                <div>
                  <label class="about-field-label">Badge Text</label>
                  <input type="text" name="milestones[<?= $i ?>][badge]" value="<?= e($m['badge'] ?? '') ?>" class="about-input">
                </div>
                <div>
                  <label class="about-field-label">Badge Color</label>
                  <select name="milestones[<?= $i ?>][badge_tone]" class="about-select">
                    <option value="is-red" <?= ($m['badge_tone'] ?? '') === 'is-red' ? 'selected' : '' ?>>Red (History)</option>
                    <option value="is-navy" <?= ($m['badge_tone'] ?? '') === 'is-navy' ? 'selected' : '' ?>>Navy (Success)</option>
                    <option value="is-brand" <?= ($m['badge_tone'] ?? '') === 'is-brand' ? 'selected' : '' ?>>Brand Blue (Objective)</option>
                  </select>
                </div>
                <div>
                  <label class="about-field-label">Stat / Headline</label>
                  <input type="text" name="milestones[<?= $i ?>][stat]" value="<?= e($m['stat'] ?? '') ?>" class="about-input">
                </div>
              </div>
              <div>
                <label class="about-field-label">Description</label>
                <textarea name="milestones[<?= $i ?>][description]" rows="2" class="about-textarea"><?= e($m['description'] ?? '') ?></textarea>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- TAB 3: DISTRIBUTION BANNER & BRAND LOGOS -->
    <div class="about-tab-panel" data-panel="distribution">
      <div class="admin-card flex flex-col gap-5">
        <h2 class="text-base font-bold text-navy m-0 border-b border-slate-100 pb-3">Value-Added Distribution Banner</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label class="about-field-label">Banner Badge</label>
            <input type="text" name="distribution[badge]" value="<?= e($distribution['badge'] ?? '') ?>" class="about-input">
          </div>
          <div class="md:col-span-2">
            <label class="about-field-label">Banner Headline</label>
            <input type="text" name="distribution[title]" value="<?= e($distribution['title'] ?? '') ?>" class="about-input">
          </div>
        </div>
        <div>
          <label class="about-field-label">Banner Description</label>
          <textarea name="distribution[description]" rows="3" class="about-textarea"><?= e($distribution['description'] ?? '') ?></textarea>
        </div>

        <div class="flex items-center justify-between border-b border-slate-100 pb-3 pt-2">
          <div>
            <h2 class="text-base font-bold text-navy m-0">Partner Brand Logos Strip</h2>
            <p class="text-xs text-navy-400 m-0 mt-0.5">Logos scroll automatically in the distribution banner.</p>
          </div>
          <button type="button" class="btn-add-row" data-add-target="brands-list" data-template="tpl-brand">+ Add Brand</button>
        </div>

        <div id="brands-list" class="grid grid-cols-1 md:grid-cols-2 gap-3" data-next-index="<?= count($brands) ?>">
          <?php foreach ($brands as $i => $b): ?>
            <div class="repeater-row flex flex-col gap-3">
              <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                  <?php if (!empty($b['logo'])): ?>
                    <img src="<?= asset($b['logo']) ?>" alt="<?= e($b['name'] ?? '') ?>" class="h-6 w-auto object-contain bg-white px-2 py-0.5 rounded border border-slate-200">
                  <?php endif; ?>
                  <span class="text-xs font-bold text-navy-500">Brand Item</span>
                </div>
                <button type="button" class="btn-remove-row">Delete</button>
              </div>
              <div>
                <label class="about-field-label">Brand Name</label>
                <input type="text" name="distribution[brands][<?= $i ?>][name]" value="<?= e($b['name'] ?? '') ?>" class="about-input">
              </div>
              <div>
                <label class="about-field-label">Logo Path (or upload new)</label>
                <input type="text" name="distribution[brands][<?= $i ?>][logo]" value="<?= e($b['logo'] ?? '') ?>" class="about-input mb-2">
                <input type="file" name="brand_logo_files[<?= $i ?>]" accept=".png,.jpg,.jpeg,.webp,.svg" class="text-xs">
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- TAB 4: WHAT WE PERCEIVE (DONUT CHART & ACCORDION) -->
    <div class="about-tab-panel" data-panel="perceive">
      <div class="admin-card flex flex-col gap-5">
        <h2 class="text-base font-bold text-navy m-0 border-b border-slate-100 pb-3">What We Perceive Header</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label class="about-field-label">Section Badge</label>
            <input type="text" name="perceive[badge]" value="<?= e($perceive['badge'] ?? '') ?>" class="about-input">
          </div>
          <div>
            <label class="about-field-label">Section Title</label>
            <input type="text" name="perceive[title]" value="<?= e($perceive['title'] ?? '') ?>" class="about-input">
          </div>
          <div class="grid grid-cols-2 gap-2">
            <div>
              <label class="about-field-label">Chart Center Value</label>
              <input type="text" name="perceive[chart_center_val]" value="<?= e($perceive['chart_center_val'] ?? '100%') ?>" class="about-input">
            </div>
            <div>
              <label class="about-field-label">Chart Center Label</label>
              <input type="text" name="perceive[chart_center_lbl]" value="<?= e($perceive['chart_center_lbl'] ?? 'Core Focus') ?>" class="about-input">
            </div>
          </div>
        </div>
        <div>
          <label class="about-field-label">Intro Paragraph</label>
          <textarea name="perceive[intro]" rows="2" class="about-textarea"><?= e($perceive['intro'] ?? '') ?></textarea>
        </div>

        <div class="flex items-center justify-between border-b border-slate-100 pb-3 pt-2">
          <div>
            <h2 class="text-base font-bold text-navy m-0">Donut Chart Segments</h2>
            <p class="text-xs text-navy-400 m-0 mt-0.5">Percentages ideally sum to 100%. Total: <strong id="donut-total-pct">100%</strong></p>
          </div>
          <button type="button" class="btn-add-row" data-add-target="segments-list" data-template="tpl-segment">+ Add Segment</button>
        </div>

        <div id="segments-list" class="flex flex-col gap-3" data-next-index="<?= count($segments) ?>">
          <?php foreach ($segments as $i => $seg): ?>
            <div class="repeater-row">
              <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-navy-500">Chart Segment</span>
                <button type="button" class="btn-remove-row">Delete</button>
              </div>
              <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                <div>
                  <label class="about-field-label">Hover Center Label</label>
                  <input type="text" name="perceive[segments][<?= $i ?>][label]" value="<?= e($seg['label'] ?? '') ?>" class="about-input">
                </div>
                <div>
                  <label class="about-field-label">Legend Label</label>
                  <input type="text" name="perceive[segments][<?= $i ?>][legend_label]" value="<?= e($seg['legend_label'] ?? '') ?>" class="about-input">
                </div>
                <div>
                  <label class="about-field-label">Percentage (%)</label>
                  <input type="number" step="0.1" min="0" max="100" name="perceive[segments][<?= $i ?>][percent]" value="<?= e((string)($seg['percent'] ?? 0)) ?>" class="about-input segment-pct-input">
                </div>
                <div>
                  <label class="about-field-label">Color</label>
                  <input type="color" name="perceive[segments][<?= $i ?>][color]" value="<?= e($seg['color'] ?? '#3b82f6') ?>" class="w-full h-9 p-1 rounded-lg border border-slate-200 cursor-pointer">
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="flex items-center justify-between border-b border-slate-100 pb-3 pt-2">
          <div>
            <h2 class="text-base font-bold text-navy m-0">Accordion Items</h2>
            <p class="text-xs text-navy-400 m-0 mt-0.5">Expandable items shown beside the chart.</p>
          </div>
          <button type="button" class="btn-add-row" data-add-target="accordion-list" data-template="tpl-accordion">+ Add Accordion Item</button>
        </div>

        <div id="accordion-list" class="flex flex-col gap-3" data-next-index="<?= count($accordion) ?>">
          <?php foreach ($accordion as $i => $acc): ?>
            <div class="repeater-row flex flex-col gap-3">
              <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-navy-500">Accordion Item</span>
                <button type="button" class="btn-remove-row">Delete</button>
              </div>
              <div>
                <label class="about-field-label">Heading</label>
                <input type="text" name="perceive[accordion][<?= $i ?>][title]" value="<?= e($acc['title'] ?? '') ?>" class="about-input">
              </div>
              <div>
                <label class="about-field-label">Body Text</label>
                <textarea name="perceive[accordion][<?= $i ?>][body]" rows="2" class="about-textarea"><?= e($acc['body'] ?? '') ?></textarea>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- TAB 5: CORPORATE VALUES & OPTIONAL CTA -->
    <div class="about-tab-panel" data-panel="values">
      <div class="admin-card flex flex-col gap-5">
        <h2 class="text-base font-bold text-navy m-0 border-b border-slate-100 pb-3">Corporate Values Banner</h2>
        <div>
          <label class="about-field-label">Banner Quote</label>
          <textarea name="values[banner_quote]" rows="2" class="about-textarea"><?= e($values['banner_quote'] ?? '') ?></textarea>
        </div>

        <div class="flex items-center justify-between border-b border-slate-100 pb-3 pt-2">
          <div>
            <h2 class="text-base font-bold text-navy m-0">Corporate Value Cards</h2>
            <p class="text-xs text-navy-400 m-0 mt-0.5">Add, edit, or delete corporate value cards.</p>
          </div>
          <button type="button" class="btn-add-row" data-add-target="values-list" data-template="tpl-value">+ Add Value Card</button>
        </div>

        <div id="values-list" class="grid grid-cols-1 md:grid-cols-2 gap-3" data-next-index="<?= count($valueItems) ?>">
          <?php foreach ($valueItems as $i => $v): ?>
            <div class="repeater-row flex flex-col gap-3">
              <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-navy-500">Value Card</span>
                <button type="button" class="btn-remove-row">Delete</button>
              </div>
              <div>
                <label class="about-field-label">Title</label>
                <input type="text" name="values[items][<?= $i ?>][title]" value="<?= e($v['title'] ?? '') ?>" class="about-input">
              </div>
              <div>
                <label class="about-field-label">Description</label>
                <textarea name="values[items][<?= $i ?>][description]" rows="2" class="about-textarea"><?= e($v['description'] ?? '') ?></textarea>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <h2 class="text-base font-bold text-navy m-0 border-b border-slate-100 pb-3 pt-2">Bottom Call-to-Action Section (Optional)</h2>
        <label class="inline-flex items-center gap-2 text-xs font-bold text-navy cursor-pointer">
          <input type="checkbox" name="cta[enabled]" value="1" <?= !empty($cta['enabled']) ? 'checked' : '' ?>>
          Show Bottom CTA Section on About Page
        </label>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="about-field-label">CTA Headline</label>
            <input type="text" name="cta[title]" value="<?= e($cta['title'] ?? '') ?>" class="about-input">
          </div>
          <div>
            <label class="about-field-label">CTA Description</label>
            <input type="text" name="cta[description]" value="<?= e($cta['description'] ?? '') ?>" class="about-input">
          </div>
          <div>
            <label class="about-field-label">Primary Button Label &amp; Link</label>
            <div class="grid grid-cols-2 gap-2">
              <input type="text" name="cta[primary_label]" value="<?= e($cta['primary_label'] ?? '') ?>" class="about-input" placeholder="Label">
              <input type="text" name="cta[primary_href]" value="<?= e($cta['primary_href'] ?? '/contact') ?>" class="about-input" placeholder="/contact">
            </div>
          </div>
          <div>
            <label class="about-field-label">Secondary Button Label &amp; Link</label>
            <div class="grid grid-cols-2 gap-2">
              <input type="text" name="cta[secondary_label]" value="<?= e($cta['secondary_label'] ?? '') ?>" class="about-input" placeholder="Label">
              <input type="text" name="cta[secondary_href]" value="<?= e($cta['secondary_href'] ?? '/reseller-register') ?>" class="about-input" placeholder="/reseller-register">
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="flex justify-end mt-6">
      <button type="submit" class="btn h-11 px-8 text-xs font-bold cursor-pointer border-0">
        Save All About Page Changes
      </button>
    </div>
  </form>
</div>

<!-- Repeater Templates -->
<template id="tpl-milestone">
  <div class="repeater-row">
    <div class="flex items-center justify-between mb-3">
      <span class="text-xs font-bold text-navy-500">New Milestone Card</span>
      <button type="button" class="btn-remove-row">Delete</button>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-3">
      <div>
        <label class="about-field-label">Badge Text</label>
        <input type="text" name="milestones[__IDX__][badge]" class="about-input">
      </div>
      <div>
        <label class="about-field-label">Badge Color</label>
        <select name="milestones[__IDX__][badge_tone]" class="about-select">
          <option value="is-red">Red (History)</option>
          <option value="is-navy">Navy (Success)</option>
          <option value="is-brand" selected>Brand Blue (Objective)</option>
        </select>
      </div>
      <div>
        <label class="about-field-label">Stat / Headline</label>
        <input type="text" name="milestones[__IDX__][stat]" class="about-input">
      </div>
    </div>
    <div>
      <label class="about-field-label">Description</label>
      <textarea name="milestones[__IDX__][description]" rows="2" class="about-textarea"></textarea>
    </div>
  </div>
</template>

<template id="tpl-brand">
  <div class="repeater-row flex flex-col gap-3">
    <div class="flex items-center justify-between">
      <span class="text-xs font-bold text-navy-500">New Brand Item</span>
      <button type="button" class="btn-remove-row">Delete</button>
    </div>
    <div>
      <label class="about-field-label">Brand Name</label>
      <input type="text" name="distribution[brands][__IDX__][name]" class="about-input">
    </div>
    <div>
      <label class="about-field-label">Logo Path (or upload new)</label>
      <input type="text" name="distribution[brands][__IDX__][logo]" class="about-input mb-2" placeholder="assets/img/brands/...">
      <input type="file" name="brand_logo_files[__IDX__]" accept=".png,.jpg,.jpeg,.webp,.svg" class="text-xs">
    </div>
  </div>
</template>

<template id="tpl-segment">
  <div class="repeater-row">
    <div class="flex items-center justify-between mb-2">
      <span class="text-xs font-bold text-navy-500">New Chart Segment</span>
      <button type="button" class="btn-remove-row">Delete</button>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
      <div>
        <label class="about-field-label">Hover Center Label</label>
        <input type="text" name="perceive[segments][__IDX__][label]" class="about-input">
      </div>
      <div>
        <label class="about-field-label">Legend Label</label>
        <input type="text" name="perceive[segments][__IDX__][legend_label]" class="about-input">
      </div>
      <div>
        <label class="about-field-label">Percentage (%)</label>
        <input type="number" step="0.1" min="0" max="100" name="perceive[segments][__IDX__][percent]" value="0" class="about-input segment-pct-input">
      </div>
      <div>
        <label class="about-field-label">Color</label>
        <input type="color" name="perceive[segments][__IDX__][color]" value="#3b82f6" class="w-full h-9 p-1 rounded-lg border border-slate-200 cursor-pointer">
      </div>
    </div>
  </div>
</template>

<template id="tpl-accordion">
  <div class="repeater-row flex flex-col gap-3">
    <div class="flex items-center justify-between">
      <span class="text-xs font-bold text-navy-500">New Accordion Item</span>
      <button type="button" class="btn-remove-row">Delete</button>
    </div>
    <div>
      <label class="about-field-label">Heading</label>
      <input type="text" name="perceive[accordion][__IDX__][title]" class="about-input">
    </div>
    <div>
      <label class="about-field-label">Body Text</label>
      <textarea name="perceive[accordion][__IDX__][body]" rows="2" class="about-textarea"></textarea>
    </div>
  </div>
</template>

<template id="tpl-value">
  <div class="repeater-row flex flex-col gap-3">
    <div class="flex items-center justify-between">
      <span class="text-xs font-bold text-navy-500">New Value Card</span>
      <button type="button" class="btn-remove-row">Delete</button>
    </div>
    <div>
      <label class="about-field-label">Title</label>
      <input type="text" name="values[items][__IDX__][title]" class="about-input">
    </div>
    <div>
      <label class="about-field-label">Description</label>
      <textarea name="values[items][__IDX__][description]" rows="2" class="about-textarea"></textarea>
    </div>
  </div>
</template>

<script>
document.addEventListener('DOMContentLoaded', () => {
  // Tabs
  const tabs = document.querySelectorAll('.about-admin-tab[data-tab]');
  const panels = document.querySelectorAll('.about-tab-panel');
  tabs.forEach((t) => {
    t.addEventListener('click', () => {
      const target = t.dataset.tab;
      tabs.forEach((b) => b.classList.toggle('is-active', b === t));
      panels.forEach((p) => p.classList.toggle('is-active', p.dataset.panel === target));
    });
  });

  // Add Repeater Row
  document.querySelectorAll('[data-add-target]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const list = document.getElementById(btn.dataset.addTarget);
      const tpl = document.getElementById(btn.dataset.template);
      if (!list || !tpl) return;
      const idx = parseInt(list.dataset.nextIndex || '0', 10);
      list.dataset.nextIndex = String(idx + 1);
      const html = tpl.innerHTML.replace(/__IDX__/g, String(idx));
      const wrap = document.createElement('div');
      wrap.innerHTML = html.trim();
      if (wrap.firstElementChild) {
        list.appendChild(wrap.firstElementChild);
        updateDonutTotal();
      }
    });
  });

  // Remove Repeater Row (delegated)
  document.addEventListener('click', (e) => {
    const removeBtn = e.target.closest('.btn-remove-row');
    if (!removeBtn) return;
    const row = removeBtn.closest('.repeater-row');
    if (row) {
      row.remove();
      updateDonutTotal();
    }
  });

  // Live Donut Percentage Sum
  const totalEl = document.getElementById('donut-total-pct');
  const updateDonutTotal = () => {
    if (!totalEl) return;
    let sum = 0;
    document.querySelectorAll('.segment-pct-input').forEach((inp) => {
      sum += parseFloat(inp.value || '0') || 0;
    });
    totalEl.textContent = sum.toFixed(sum % 1 === 0 ? 0 : 1) + '%';
    totalEl.style.color = Math.abs(sum - 100) < 0.01 ? '#059669' : '#d97706';
  };
  document.addEventListener('input', (e) => {
    if (e.target.classList.contains('segment-pct-input')) updateDonutTotal();
  });
  updateDonutTotal();
});
</script>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/layout/base.php';
