<?php
$title = "Services Page Manager";
$hero          = $services['hero'] ?? [];
$pillars       = $services['pillars'] ?? [];
$pillarItems   = $pillars['items'] ?? [];
$domains       = $services['domains'] ?? [];
$domainItems   = $domains['items'] ?? [];
$partner       = $services['partner'] ?? [];
$perks         = $partner['perks'] ?? [];
$workflow      = $services['workflow'] ?? [];
$workflowItems = $workflow['items'] ?? [];
$kwsa          = $services['kwsa'] ?? [];
$kwsaItems     = $kwsa['items'] ?? [];
$iconOptions   = ['bulb' => 'Bulb / Idea', 'shield' => 'Shield / Security', 'headset' => 'Headset / Support', 'sparkle' => 'Sparkle / Availability', 'arrow' => 'Arrow'];
ob_start();
?>
<style>
  .svc-admin-tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 0.45rem;
  }
  .svc-admin-tab {
    padding: 0.55rem 0.95rem;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
    background: #fff;
    color: #475569;
    font-size: 0.76rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
  }
  .svc-admin-tab:hover {
    border-color: #94a3b8;
    color: #0f172a;
  }
  .svc-admin-tab.is-active {
    background: #0a5cff;
    border-color: #0a5cff;
    color: #fff;
    box-shadow: 0 4px 12px rgba(10, 92, 255, 0.24);
  }
  .svc-tab-panel {
    display: none;
  }
  .svc-tab-panel.is-active {
    display: block;
  }
  .svc-field-label {
    display: block;
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #475569;
    margin-bottom: 0.35rem;
  }
  .svc-input,
  .svc-select,
  .svc-textarea {
    width: 100%;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 0.58rem 0.78rem;
    font-size: 0.82rem;
    font-family: inherit;
    color: #0f172a;
    background: #fff;
    box-sizing: border-box;
  }
  .svc-textarea {
    resize: vertical;
    line-height: 1.55;
  }
  .repeater-row {
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 1.1rem;
    background: #f8fafc;
  }
  .btn-remove-row {
    background: #fee2e2;
    color: #b91c1c;
    border: 1px solid #fecaca;
    border-radius: 8px;
    padding: 0.32rem 0.68rem;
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
    padding: 0.55rem 0.95rem;
    font-size: 0.76rem;
    font-weight: 700;
    cursor: pointer;
  }
  .btn-add-row:hover {
    background: #dbeafe;
  }
  .workflow-fields-row {
    display: grid;
    grid-template-columns: 120px 1fr;
    gap: 0.75rem;
    align-items: end;
  }
  .kwsa-fields-row,
  .domain-fields-row {
    display: grid;
    grid-template-columns: 200px 1fr;
    gap: 0.75rem;
    align-items: end;
  }
  .two-col-cards,
  .admin-row-2 {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 0.85rem;
  }
  .pillar-meta-row,
  .admin-row-3 {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 0.75rem;
    align-items: end;
  }
  @media (max-width: 768px) {
    .two-col-cards,
    .admin-row-2,
    .pillar-meta-row,
    .admin-row-3,
    .kwsa-fields-row,
    .domain-fields-row {
      grid-template-columns: 1fr;
    }
  }
</style>

<div class="max-w-5xl mx-auto">
  <!-- Header Actions -->
  <div class="flex flex-wrap items-center justify-between gap-3" style="margin-bottom: 1.75rem;">
    <div class="svc-admin-tabs" id="svc-admin-tabs">
      <button type="button" class="svc-admin-tab is-active" data-tab="hero">1. Hero Banner</button>
      <button type="button" class="svc-admin-tab" data-tab="pillars">2. Core Pillars</button>
      <button type="button" class="svc-admin-tab" data-tab="domains">3. Tech Domains</button>
      <button type="button" class="svc-admin-tab" data-tab="partner">4. Partner Banner</button>
      <button type="button" class="svc-admin-tab" data-tab="workflow">5. Process &amp; KWSA</button>
    </div>

    <div class="flex items-center gap-2">
      <a href="<?= url('/services') ?>" target="_blank" class="svc-admin-tab no-underline">View Live Services ↗</a>
      <form method="POST" action="<?= url('/admin/services/update') ?>" onsubmit="return confirm('Restore all Services Page sections to their original defaults?');">
        <input type="hidden" name="action" value="reset_defaults">
        <button type="submit" class="svc-admin-tab text-red-600 border-red-200 hover:border-red-400">Restore Defaults</button>
      </form>
    </div>
  </div>

  <form method="POST" action="<?= url('/admin/services/update') ?>" id="svc-admin-form">
    <!-- TAB 1: HERO BANNER -->
    <div class="svc-tab-panel is-active" data-panel="hero">
      <div class="admin-card flex flex-col gap-5">
        <h2 class="text-base font-bold text-navy m-0 border-b border-slate-100 pb-3">Page Meta &amp; Hero Banner</h2>
        <div class="admin-row-2">
          <div>
            <label class="svc-field-label">Page Meta Title</label>
            <input type="text" name="hero[meta_title]" value="<?= e($hero['meta_title'] ?? '') ?>" class="svc-input" required>
          </div>
          <div>
            <label class="svc-field-label">Hero Badge</label>
            <input type="text" name="hero[badge]" value="<?= e($hero['badge'] ?? '') ?>" class="svc-input">
          </div>
        </div>
        <div>
          <label class="svc-field-label">Page Meta Description</label>
          <textarea name="hero[meta_description]" rows="2" class="svc-textarea"><?= e($hero['meta_description'] ?? '') ?></textarea>
        </div>
        <div>
          <label class="svc-field-label">Hero Headline</label>
          <input type="text" name="hero[title]" value="<?= e($hero['title'] ?? '') ?>" class="svc-input" required>
        </div>
        <div>
          <label class="svc-field-label">Hero Subtitle</label>
          <textarea name="hero[subtitle]" rows="3" class="svc-textarea"><?= e($hero['subtitle'] ?? '') ?></textarea>
        </div>
      </div>
    </div>

    <!-- TAB 2: CORE SERVICE PILLARS -->
    <div class="svc-tab-panel" data-panel="pillars">
      <div class="admin-card flex flex-col gap-5">
        <h2 class="text-base font-bold text-navy m-0 border-b border-slate-100 pb-3">Core Capabilities Header</h2>
        <div class="admin-row-2">
          <div>
            <label class="svc-field-label">Section Badge</label>
            <input type="text" name="pillars[badge]" value="<?= e($pillars['badge'] ?? '') ?>" class="svc-input">
          </div>
          <div>
            <label class="svc-field-label">Section Title</label>
            <input type="text" name="pillars[title]" value="<?= e($pillars['title'] ?? '') ?>" class="svc-input">
          </div>
        </div>
        <div>
          <label class="svc-field-label">Section Subtitle</label>
          <textarea name="pillars[subtitle]" rows="2" class="svc-textarea"><?= e($pillars['subtitle'] ?? '') ?></textarea>
        </div>

        <div class="flex items-center justify-between border-b border-slate-100 pb-3 pt-2">
          <div>
            <h2 class="text-base font-bold text-navy m-0">Service Pillar Cards</h2>
            <p class="text-xs text-navy-400 m-0 mt-0.5">Anchor IDs (e.g. consulting, installation, support) match the navbar dropdown links.</p>
          </div>
          <button type="button" class="btn-add-row" data-add-target="pillars-list" data-template="tpl-pillar">+ Add Pillar Card</button>
        </div>

        <div id="pillars-list" class="flex flex-col gap-3" data-next-index="<?= count($pillarItems) ?>">
          <?php foreach ($pillarItems as $i => $p): ?>
            <div class="repeater-row flex flex-col gap-3">
              <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-navy-500">Pillar Card</span>
                <button type="button" class="btn-remove-row">Delete</button>
              </div>
              <div class="pillar-meta-row">
                <div>
                  <label class="svc-field-label">Anchor ID</label>
                  <input type="text" name="pillars[items][<?= $i ?>][id]" value="<?= e($p['id'] ?? '') ?>" class="svc-input">
                </div>
                <div>
                  <label class="svc-field-label">Icon</label>
                  <select name="pillars[items][<?= $i ?>][icon]" class="svc-select">
                    <?php foreach ($iconOptions as $k => $lbl): ?>
                      <option value="<?= e($k) ?>" <?= ($p['icon'] ?? '') === $k ? 'selected' : '' ?>><?= e($lbl) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div>
                  <label class="svc-field-label">Step Tag</label>
                  <input type="text" name="pillars[items][<?= $i ?>][tag]" value="<?= e($p['tag'] ?? '') ?>" class="svc-input">
                </div>
              </div>
              <div>
                <label class="svc-field-label">Card Title</label>
                <input type="text" name="pillars[items][<?= $i ?>][title]" value="<?= e($p['title'] ?? '') ?>" class="svc-input">
              </div>
              <div>
                <label class="svc-field-label">Summary</label>
                <textarea name="pillars[items][<?= $i ?>][summary]" rows="2" class="svc-textarea"><?= e($p['summary'] ?? '') ?></textarea>
              </div>
              <div>
                <label class="svc-field-label">Bullet Points (one per line)</label>
                <textarea name="pillars[items][<?= $i ?>][points_text]" rows="4" class="svc-textarea"><?= e(implode("\n", $p['points'] ?? [])) ?></textarea>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- TAB 3: TECHNOLOGY DOMAINS -->
    <div class="svc-tab-panel" data-panel="domains">
      <div class="admin-card flex flex-col gap-5">
        <h2 class="text-base font-bold text-navy m-0 border-b border-slate-100 pb-3">Technology Domains Header</h2>
        <div class="admin-row-2">
          <div>
            <label class="svc-field-label">Section Badge</label>
            <input type="text" name="domains[badge]" value="<?= e($domains['badge'] ?? '') ?>" class="svc-input">
          </div>
          <div>
            <label class="svc-field-label">Section Title</label>
            <input type="text" name="domains[title]" value="<?= e($domains['title'] ?? '') ?>" class="svc-input">
          </div>
        </div>
        <div>
          <label class="svc-field-label">Section Subtitle</label>
          <textarea name="domains[subtitle]" rows="2" class="svc-textarea"><?= e($domains['subtitle'] ?? '') ?></textarea>
        </div>

        <div class="flex items-center justify-between border-b border-slate-100 pb-3 pt-2">
          <div>
            <h2 class="text-base font-bold text-navy m-0">Domain Cards</h2>
            <p class="text-xs text-navy-400 m-0 mt-0.5">Add, edit, or delete technology domain cards.</p>
          </div>
          <button type="button" class="btn-add-row" data-add-target="domains-list" data-template="tpl-domain">+ Add Domain Card</button>
        </div>

        <div id="domains-list" class="two-col-cards" data-next-index="<?= count($domainItems) ?>">
          <?php foreach ($domainItems as $i => $d): ?>
            <div class="repeater-row flex flex-col gap-3">
              <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-navy-500">Domain Card</span>
                <button type="button" class="btn-remove-row">Delete</button>
              </div>
              <div class="domain-fields-row">
                <div>
                  <label class="svc-field-label">Brand Badge</label>
                  <input type="text" name="domains[items][<?= $i ?>][badge]" value="<?= e($d['badge'] ?? '') ?>" class="svc-input">
                </div>
                <div>
                  <label class="svc-field-label">Card Title</label>
                  <input type="text" name="domains[items][<?= $i ?>][title]" value="<?= e($d['title'] ?? '') ?>" class="svc-input">
                </div>
              </div>
              <div>
                <label class="svc-field-label">Description</label>
                <textarea name="domains[items][<?= $i ?>][desc]" rows="2" class="svc-textarea"><?= e($d['desc'] ?? '') ?></textarea>
              </div>
              <div class="domain-fields-row">
                <div>
                  <label class="svc-field-label">Link Label</label>
                  <input type="text" name="domains[items][<?= $i ?>][linkText]" value="<?= e($d['linkText'] ?? 'Explore Products') ?>" placeholder="e.g. Explore Synology NAS" class="svc-input">
                </div>
                <div>
                  <label class="svc-field-label">Link URL / Path</label>
                  <input type="text" name="domains[items][<?= $i ?>][href]" value="<?= e($d['href'] ?? '/products') ?>" placeholder="e.g. /products?brand=synology or https://..." class="svc-input">
                </div>
              </div>
              <label style="display:inline-flex;align-items:center;gap:0.45rem;font-size:0.75rem;color:#475569;cursor:pointer;width:fit-content;">
                <input type="checkbox" name="domains[items][<?= $i ?>][external]" value="1" <?= !empty($d['external']) ? 'checked' : '' ?> style="accent-color:#0a5cff;">
                <span>Open link in new tab (External site)</span>
              </label>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- TAB 4: PARTNER & RESELLER BANNER -->
    <div class="svc-tab-panel" data-panel="partner">
      <div class="admin-card flex flex-col gap-5">
        <h2 class="text-base font-bold text-navy m-0 border-b border-slate-100 pb-3">Channel &amp; Reseller Ecosystem Banner</h2>
        <div class="admin-row-2">
          <div>
            <label class="svc-field-label">Banner Badge</label>
            <input type="text" name="partner[badge]" value="<?= e($partner['badge'] ?? '') ?>" class="svc-input">
          </div>
          <div>
            <label class="svc-field-label">Banner Headline</label>
            <input type="text" name="partner[title]" value="<?= e($partner['title'] ?? '') ?>" class="svc-input">
          </div>
        </div>
        <div>
          <label class="svc-field-label">Banner Description</label>
          <textarea name="partner[description]" rows="3" class="svc-textarea"><?= e($partner['description'] ?? '') ?></textarea>
        </div>

        <div class="flex items-center justify-between border-b border-slate-100 pb-3 pt-2">
          <h2 class="text-base font-bold text-navy m-0">Partner Perk Highlights</h2>
          <button type="button" class="btn-add-row" data-add-target="perks-list" data-template="tpl-perk">+ Add Perk</button>
        </div>

        <div id="perks-list" class="two-col-cards" data-next-index="<?= count($perks) ?>">
          <?php foreach ($perks as $i => $pk): ?>
            <div class="repeater-row flex flex-col gap-2">
              <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-navy-500">Perk Box</span>
                <button type="button" class="btn-remove-row">Delete</button>
              </div>
              <div>
                <label class="svc-field-label">Title</label>
                <input type="text" name="partner[perks][<?= $i ?>][title]" value="<?= e($pk['title'] ?? '') ?>" class="svc-input">
              </div>
              <div>
                <label class="svc-field-label">Description</label>
                <textarea name="partner[perks][<?= $i ?>][description]" rows="2" class="svc-textarea"><?= e($pk['description'] ?? '') ?></textarea>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- TAB 5: WORKFLOW & WHY CHOOSE US (KWSA) -->
    <div class="svc-tab-panel" data-panel="workflow">
      <div class="admin-card flex flex-col gap-5 mb-5">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
          <h2 class="text-base font-bold text-navy m-0">How We Deliver (Service Process)</h2>
          <button type="button" class="btn-add-row" data-add-target="workflow-list" data-template="tpl-workflow">+ Add Step</button>
        </div>
        <div class="admin-row-2">
          <div>
            <label class="svc-field-label">Section Badge</label>
            <input type="text" name="workflow[badge]" value="<?= e($workflow['badge'] ?? '') ?>" class="svc-input">
          </div>
          <div>
            <label class="svc-field-label">Section Title</label>
            <input type="text" name="workflow[title]" value="<?= e($workflow['title'] ?? '') ?>" class="svc-input">
          </div>
        </div>
        <div id="workflow-list" class="two-col-cards" data-next-index="<?= count($workflowItems) ?>">
          <?php foreach ($workflowItems as $i => $w): ?>
            <div class="repeater-row flex flex-col gap-2">
              <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-navy-500">Process Step</span>
                <button type="button" class="btn-remove-row">Delete</button>
              </div>
              <div class="workflow-fields-row">
                <div>
                  <label class="svc-field-label">Step #</label>
                  <input type="text" name="workflow[items][<?= $i ?>][step]" value="<?= e($w['step'] ?? '') ?>" class="svc-input">
                </div>
                <div class="col-span-2">
                  <label class="svc-field-label">Step Title</label>
                  <input type="text" name="workflow[items][<?= $i ?>][title]" value="<?= e($w['title'] ?? '') ?>" class="svc-input">
                </div>
              </div>
              <div>
                <label class="svc-field-label">Description</label>
                <textarea name="workflow[items][<?= $i ?>][desc]" rows="2" class="svc-textarea"><?= e($w['desc'] ?? '') ?></textarea>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="admin-card flex flex-col gap-5">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
          <h2 class="text-base font-bold text-navy m-0">Why Choose Us (KWSA Accordion)</h2>
          <button type="button" class="btn-add-row" data-add-target="kwsa-list" data-template="tpl-kwsa">+ Add KWSA Card</button>
        </div>
        <div class="admin-row-3">
          <div>
            <label class="svc-field-label">Watermark Text</label>
            <input type="text" name="kwsa[watermark]" value="<?= e($kwsa['watermark'] ?? '') ?>" class="svc-input">
          </div>
          <div>
            <label class="svc-field-label">Badge</label>
            <input type="text" name="kwsa[badge]" value="<?= e($kwsa['badge'] ?? '') ?>" class="svc-input">
          </div>
          <div>
            <label class="svc-field-label">Headline</label>
            <input type="text" name="kwsa[title]" value="<?= e($kwsa['title'] ?? '') ?>" class="svc-input">
          </div>
        </div>
        <div>
          <label class="svc-field-label">Intro Description</label>
          <textarea name="kwsa[description]" rows="2" class="svc-textarea"><?= e($kwsa['description'] ?? '') ?></textarea>
        </div>

        <div id="kwsa-list" class="two-col-cards" data-next-index="<?= count($kwsaItems) ?>">
          <?php foreach ($kwsaItems as $i => $k): ?>
            <div class="repeater-row flex flex-col gap-2">
              <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-navy-500">KWSA Card</span>
                <button type="button" class="btn-remove-row">Delete</button>
              </div>
              <div class="kwsa-fields-row">
                <div>
                  <label class="svc-field-label">Icon</label>
                  <select name="kwsa[items][<?= $i ?>][icon]" class="svc-select">
                    <?php foreach ($iconOptions as $ik => $lbl): ?>
                      <option value="<?= e($ik) ?>" <?= ($k['icon'] ?? '') === $ik ? 'selected' : '' ?>><?= e($lbl) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div>
                  <label class="svc-field-label">Title</label>
                  <input type="text" name="kwsa[items][<?= $i ?>][title]" value="<?= e($k['title'] ?? '') ?>" class="svc-input">
                </div>
              </div>
              <div>
                <label class="svc-field-label">Description</label>
                <textarea name="kwsa[items][<?= $i ?>][desc]" rows="3" class="svc-textarea"><?= e($k['desc'] ?? '') ?></textarea>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="flex justify-end mt-6">
      <button type="submit" class="btn h-11 px-8 text-xs font-bold cursor-pointer border-0">
        Save All Services Page Changes
      </button>
    </div>
  </form>
</div>

<!-- Repeater Templates -->
<template id="tpl-pillar">
  <div class="repeater-row flex flex-col gap-3">
    <div class="flex items-center justify-between">
      <span class="text-xs font-bold text-navy-500">New Pillar Card</span>
      <button type="button" class="btn-remove-row">Delete</button>
    </div>
    <div class="pillar-meta-row">
      <div><label class="svc-field-label">Anchor ID</label><input type="text" name="pillars[items][__IDX__][id]" class="svc-input"></div>
      <div><label class="svc-field-label">Icon</label><select name="pillars[items][__IDX__][icon]" class="svc-select"><?php foreach ($iconOptions as $k => $lbl): ?><option value="<?= e($k) ?>"><?= e($lbl) ?></option><?php endforeach; ?></select></div>
      <div><label class="svc-field-label">Step Tag</label><input type="text" name="pillars[items][__IDX__][tag]" class="svc-input"></div>
    </div>
    <div><label class="svc-field-label">Card Title</label><input type="text" name="pillars[items][__IDX__][title]" class="svc-input"></div>
    <div><label class="svc-field-label">Summary</label><textarea name="pillars[items][__IDX__][summary]" rows="2" class="svc-textarea"></textarea></div>
    <div><label class="svc-field-label">Bullet Points (one per line)</label><textarea name="pillars[items][__IDX__][points_text]" rows="3" class="svc-textarea"></textarea></div>
  </div>
</template>

<template id="tpl-domain">
  <div class="repeater-row flex flex-col gap-3">
    <div class="flex items-center justify-between">
      <span class="text-xs font-bold text-navy-500">New Domain Card</span>
      <button type="button" class="btn-remove-row">Delete</button>
    </div>
    <div class="domain-fields-row">
      <div><label class="svc-field-label">Brand Badge</label><input type="text" name="domains[items][__IDX__][badge]" class="svc-input"></div>
      <div><label class="svc-field-label">Card Title</label><input type="text" name="domains[items][__IDX__][title]" class="svc-input"></div>
    </div>
    <div><label class="svc-field-label">Description</label><textarea name="domains[items][__IDX__][desc]" rows="2" class="svc-textarea"></textarea></div>
    <div class="domain-fields-row">
      <div><label class="svc-field-label">Link Label</label><input type="text" name="domains[items][__IDX__][linkText]" value="Explore Products" placeholder="e.g. Explore Synology NAS" class="svc-input"></div>
      <div><label class="svc-field-label">Link URL / Path</label><input type="text" name="domains[items][__IDX__][href]" value="/products" placeholder="e.g. /products?brand=synology or https://..." class="svc-input"></div>
    </div>
    <label style="display:inline-flex;align-items:center;gap:0.45rem;font-size:0.75rem;color:#475569;cursor:pointer;width:fit-content;">
      <input type="checkbox" name="domains[items][__IDX__][external]" value="1" style="accent-color:#0a5cff;">
      <span>Open link in new tab (External site)</span>
    </label>
  </div>
</template>

<template id="tpl-perk">
  <div class="repeater-row flex flex-col gap-2">
    <div class="flex items-center justify-between">
      <span class="text-xs font-bold text-navy-500">New Perk Box</span>
      <button type="button" class="btn-remove-row">Delete</button>
    </div>
    <div><label class="svc-field-label">Title</label><input type="text" name="partner[perks][__IDX__][title]" class="svc-input"></div>
    <div><label class="svc-field-label">Description</label><textarea name="partner[perks][__IDX__][description]" rows="2" class="svc-textarea"></textarea></div>
  </div>
</template>

<template id="tpl-workflow">
  <div class="repeater-row flex flex-col gap-2">
    <div class="flex items-center justify-between">
      <span class="text-xs font-bold text-navy-500">New Process Step</span>
      <button type="button" class="btn-remove-row">Delete</button>
    </div>
    <div class="workflow-fields-row">
      <div><label class="svc-field-label">Step #</label><input type="text" name="workflow[items][__IDX__][step]" class="svc-input"></div>
      <div class="col-span-2"><label class="svc-field-label">Step Title</label><input type="text" name="workflow[items][__IDX__][title]" class="svc-input"></div>
    </div>
    <div><label class="svc-field-label">Description</label><textarea name="workflow[items][__IDX__][desc]" rows="2" class="svc-textarea"></textarea></div>
  </div>
</template>

<template id="tpl-kwsa">
  <div class="repeater-row flex flex-col gap-2">
    <div class="flex items-center justify-between">
      <span class="text-xs font-bold text-navy-500">New KWSA Card</span>
      <button type="button" class="btn-remove-row">Delete</button>
    </div>
    <div class="kwsa-fields-row">
      <div><label class="svc-field-label">Icon</label><select name="kwsa[items][__IDX__][icon]" class="svc-select"><?php foreach ($iconOptions as $ik => $lbl): ?><option value="<?= e($ik) ?>"><?= e($lbl) ?></option><?php endforeach; ?></select></div>
      <div><label class="svc-field-label">Title</label><input type="text" name="kwsa[items][__IDX__][title]" class="svc-input"></div>
    </div>
    <div><label class="svc-field-label">Description</label><textarea name="kwsa[items][__IDX__][desc]" rows="3" class="svc-textarea"></textarea></div>
  </div>
</template>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const tabs = document.querySelectorAll('.svc-admin-tab[data-tab]');
  const panels = document.querySelectorAll('.svc-tab-panel');
  tabs.forEach((t) => {
    t.addEventListener('click', () => {
      const target = t.dataset.tab;
      tabs.forEach((b) => b.classList.toggle('is-active', b === t));
      panels.forEach((p) => p.classList.toggle('is-active', p.dataset.panel === target));
    });
  });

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
      if (wrap.firstElementChild) list.appendChild(wrap.firstElementChild);
    });
  });

  document.addEventListener('click', (e) => {
    const removeBtn = e.target.closest('.btn-remove-row');
    if (!removeBtn) return;
    const row = removeBtn.closest('.repeater-row');
    if (row) row.remove();
  });
});
</script>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/layout/base.php';
