<?php
$title = "Enterprise Products & Hardware Solutions | Active Solutions";
$description = "Browse our enterprise product catalog including Synology NAS, BDCOM switches, DrayTek routers, and Acronis cyber protection.";
ob_start();
?>
<style>
  /* ===== Products Catalog Layout ===== */
  .products-header-banner {
    background: linear-gradient(135deg, #0b1f3a, #081225);
    border-radius: 24px;
    padding: clamp(2.5rem, 5vw, 4rem) 2rem;
    color: #fff;
    text-align: center;
    position: relative;
    overflow: hidden;
    margin-bottom: 2.5rem;
    box-shadow: 0 16px 40px rgba(8, 18, 37, 0.18);
  }
  .products-header-banner::before {
    content: "";
    position: absolute;
    top: -50%;
    left: -20%;
    width: 140%;
    height: 200%;
    background: radial-gradient(circle at 50% 30%, rgba(42, 139, 255, 0.18), transparent 60%);
    pointer-events: none;
  }

  /* Brand Top Tabs Bar */
  .brand-filter-bar {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 0.85rem;
    margin-bottom: 2.5rem;
  }
  .brand-tab-btn {
    appearance: none;
    border: 1px solid rgba(15, 23, 42, 0.12);
    background: #fff;
    color: #334155;
    padding: 0.75rem 1.75rem;
    border-radius: 9999px;
    font-family: inherit;
    font-size: 0.92rem;
    font-weight: 700;
    letter-spacing: 0.05em;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(0,0,0,0.03);
    transition: all 0.25s cubic-bezier(0.2, 0.8, 0.2, 1);
  }
  .brand-tab-btn:hover {
    border-color: rgba(10, 92, 255, 0.4);
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(10, 92, 255, 0.12);
  }
  .brand-tab-btn.is-active {
    background: linear-gradient(135deg, #2a8bff, #0a5cff);
    color: #fff;
    border-color: transparent;
    box-shadow: 0 8px 24px rgba(10, 92, 255, 0.32);
    transform: scale(1.03);
  }

  /* Catalog Grid Container */
  .catalog-layout {
    display: grid;
    grid-template-columns: 260px 1fr;
    gap: 2rem;
    align-items: start;
  }

  /* Sidebar Filters Drawer */
  .filter-sidebar {
    background: #fff;
    border: 1px solid rgba(15, 23, 42, 0.08);
    border-radius: 18px;
    padding: 1.5rem;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
    position: sticky;
    top: 100px;
    max-height: calc(100vh - 120px);
    overflow-y: auto;
    overscroll-behavior: contain;
    scrollbar-width: thin;
    scrollbar-color: rgba(10, 92, 255, 0.3) transparent;
  }
  .filter-sidebar::-webkit-scrollbar {
    width: 6px;
  }
  .filter-sidebar::-webkit-scrollbar-track {
    background: transparent;
  }
  .filter-sidebar::-webkit-scrollbar-thumb {
    background: rgba(10, 92, 255, 0.25);
    border-radius: 999px;
  }
  .filter-sidebar::-webkit-scrollbar-thumb:hover {
    background: rgba(10, 92, 255, 0.45);
  }
  .filter-header {
    border-bottom: 1px solid rgba(15, 23, 42, 0.08);
    padding-bottom: 1rem;
    margin-bottom: 1.25rem;
  }
  .filter-brand-section {
    margin-bottom: 1.5rem;
  }
  .filter-brand-title {
    font-size: 0.85rem;
    font-weight: 800;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: #0b2c59;
    margin-bottom: 0.75rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .filter-checkbox-list {
    display: flex;
    flex-direction: column;
    gap: 0.45rem;
  }
  .filter-checkbox-label {
    display: flex;
    align-items: center;
    gap: 0.55rem;
    font-size: 0.88rem;
    color: #475569;
    cursor: pointer;
    user-select: none;
    transition: color 0.15s ease;
  }
  .filter-checkbox-label:hover {
    color: #0a5cff;
  }
  .filter-checkbox-label input[type="checkbox"] {
    width: 16px;
    height: 16px;
    border-radius: 4px;
    border: 1.5px solid #cbd5e1;
    accent-color: #0a5cff;
    cursor: pointer;
  }

  /* Product Matrix Grid */
  .products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 1.5rem;
  }

  /* Modern Product Card */
  .product-card {
    background: #fff;
    border: 1px solid rgba(15, 23, 42, 0.08);
    border-radius: 18px;
    padding: 1.5rem;
    display: flex;
    flex-direction: column;
    position: relative;
    box-shadow: 0 4px 18px rgba(0, 0, 0, 0.03);
    transition: transform 0.3s cubic-bezier(0.2, 0.8, 0.2, 1), box-shadow 0.3s ease, border-color 0.3s ease;
    overflow: hidden;
  }
  .product-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #2a8bff, #0a5cff);
    opacity: 0;
    transition: opacity 0.3s ease;
  }
  .product-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 36px rgba(10, 92, 255, 0.12);
    border-color: rgba(42, 139, 255, 0.35);
  }
  .product-card:hover::before {
    opacity: 1;
  }

  .product-img-box {
    height: 180px;
    background: #ffffff;
    border: 1px solid #f1f5f9;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0;
    margin-bottom: 1.25rem;
    position: relative;
    overflow: hidden;
  }
  .product-img-box img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
    transition: transform 0.4s ease;
  }
  .product-card:hover .product-img-box img {
    transform: scale(1.08);
  }

  .product-model-row {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: 0.5rem;
    border-bottom: 1.5px solid #0b2c59;
    padding-bottom: 0.5rem;
    margin-bottom: 1rem;
  }
  .product-model-name {
    font-size: 1.25rem;
    font-weight: 800;
    color: #0b2c59;
    margin: 0;
    letter-spacing: -0.01em;
  }
  .product-subtitle {
    font-size: 0.78rem;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.04em;
  }

  .product-features-list {
    list-style: none;
    padding: 0;
    margin: 0 0 1.5rem 0;
    display: flex;
    flex-direction: column;
    gap: 0.55rem;
    flex-grow: 1;
  }
  .product-features-list li {
    font-size: 0.88rem;
    line-height: 1.45;
    color: #475569;
    position: relative;
    padding-left: 1.15rem;
  }
  .product-features-list li::before {
    content: "•";
    position: absolute;
    left: 0.15rem;
    color: #0a5cff;
    font-size: 1.15rem;
    line-height: 1;
    top: -0.05rem;
  }

  .product-card-footer {
    display: flex;
    gap: 0.75rem;
    margin-top: auto;
  }
  .product-inquire-btn {
    flex: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.45rem;
    height: 42px;
    border-radius: 9999px;
    background: #0284c7;
    color: #fff;
    text-decoration: none;
    font-size: 0.84rem;
    font-weight: 600;
    transition: background 0.2s ease, transform 0.2s ease;
  }
  .product-inquire-btn:hover {
    background: #0369a1;
    transform: translateY(-1px);
  }
  .product-details-btn {
    flex: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.4rem;
    height: 42px;
    border-radius: 9999px;
    background: #f8fafc;
    color: #0b2c59;
    border: 1px solid #cbd5e1;
    text-decoration: none;
    font-size: 0.84rem;
    font-weight: 600;
    transition: border-color 0.2s ease, color 0.2s ease, background 0.2s ease, transform 0.2s ease;
  }
  .product-details-btn:hover {
    border-color: #0a5cff;
    color: #0a5cff;
    background: #eff6ff;
    transform: translateY(-1px);
  }

  /* No Products Placeholder */
  .no-products-msg {
    display: none;
    text-align: center;
    padding: 4rem 2rem;
    background: #fff;
    border-radius: 18px;
    border: 1px dashed #cbd5e1;
    grid-column: 1 / -1;
  }

  /* Show More Pagination */
  .products-load-more-wrap {
    display: none;
    flex-direction: column;
    align-items: center;
    gap: 0.75rem;
    margin-top: 2.25rem;
  }
  .products-load-more-count {
    font-size: 0.85rem;
    font-weight: 600;
    color: #64748b;
    margin: 0;
  }
  .products-load-more-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    height: 44px;
    padding: 0 1.75rem;
    border: none;
    border-radius: 9999px;
    background: linear-gradient(135deg, #2a8bff, #0a5cff);
    color: #fff;
    font-family: inherit;
    font-size: 0.88rem;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 8px 20px rgba(10, 92, 255, 0.25);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }
  .products-load-more-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 26px rgba(10, 92, 255, 0.34);
  }

  /* Responsive Adjustments */
  @media (max-width: 900px) {
    .catalog-layout {
      grid-template-columns: 1fr;
    }
    .filter-sidebar {
      position: static;
      max-height: none;
      overflow-y: visible;
      margin-bottom: 1.5rem;
    }
  }
</style>

<div class="page-container">
  <!-- Header Banner -->
  <div class="products-header-banner">
    <span class="badge inline-block mb-3" style="border-color:rgba(255,255,255,0.3);background:rgba(255,255,255,0.1);color:#fff;">
      Hardware &amp; Enterprise Solutions
    </span>
    <h1 class="text-[clamp(2.1rem,4vw,3.2rem)] font-bold mb-4 tracking-[-0.02em] leading-tight">
      Enterprise Product Catalog
    </h1>
    <p class="text-white/80 text-lg leading-relaxed max-w-[700px] mx-auto">
      Explore high-density switching, scalable multi-petabyte storage, secure branch routing, and unified cyber protection solutions.
    </p>
  </div>

  <!-- Top Brand Filter Bar -->
  <div class="brand-filter-bar" id="brand-filter-bar">
    <button type="button" class="brand-tab-btn <?= ($selectedBrand ?? 'synology') === 'synology' ? 'is-active' : '' ?>" data-brand="synology">SYNOLOGY</button>
    <button type="button" class="brand-tab-btn <?= ($selectedBrand ?? '') === 'bdcom' ? 'is-active' : '' ?>" data-brand="bdcom">BDCOM</button>
    <button type="button" class="brand-tab-btn <?= ($selectedBrand ?? '') === 'draytek' ? 'is-active' : '' ?>" data-brand="draytek">DRAYTEK</button>
    <button type="button" class="brand-tab-btn <?= ($selectedBrand ?? '') === 'acronis' ? 'is-active' : '' ?>" data-brand="acronis">ACRONIS</button>
    <button type="button" class="brand-tab-btn <?= ($selectedBrand ?? '') === 'synalyze' ? 'is-active' : '' ?>" data-brand="synalyze">SYNALYZE</button>
    <button type="button" class="brand-tab-btn <?= ($selectedBrand ?? '') === 'vaultnx' ? 'is-active' : '' ?>" data-brand="vaultnx">VAULTNX</button>
  </div>

  <!-- Catalog Layout: Filters Sidebar + Grid -->
  <div class="catalog-layout">
    <!-- Filters Sidebar -->
    <aside class="filter-sidebar" data-lenis-prevent>
      <div class="filter-header">
        <h2 class="text-lg font-bold text-navy m-0">FILTERS</h2>
        <p class="text-xs text-navy-400 mt-1 m-0">Adjust filters to match your preferences</p>
        <button type="button" id="reset-filters" class="text-xs text-brand font-semibold mt-2 hover:underline cursor-pointer bg-transparent border-0 p-0">Clear all filters</button>
      </div>

      <!-- Synology Section -->
      <div class="filter-brand-section" data-filter-group="synology">
        <div class="filter-brand-title">SYNOLOGY</div>
        <div class="filter-checkbox-list">
          <label class="filter-checkbox-label"><input type="checkbox" value="2 Bay"> 2 Bay</label>
          <label class="filter-checkbox-label"><input type="checkbox" value="4 Bay"> 4 Bay</label>
          <label class="filter-checkbox-label"><input type="checkbox" value="5 Bay"> 5 Bay</label>
          <label class="filter-checkbox-label"><input type="checkbox" value="8 Bay"> 8 Bay</label>
          <label class="filter-checkbox-label"><input type="checkbox" value="12 Bay"> 12 Bay</label>
          <label class="filter-checkbox-label"><input type="checkbox" value="16 Bay"> 16 Bay</label>
          <label class="filter-checkbox-label"><input type="checkbox" value="24 Bay"> 24 Bay</label>
          <label class="filter-checkbox-label"><input type="checkbox" value="Desktop"> Desktop</label>
          <label class="filter-checkbox-label"><input type="checkbox" value="Rack Mount"> Rack Mount</label>
        </div>
      </div>

      <!-- BDCOM Section -->
      <div class="filter-brand-section" data-filter-group="bdcom">
        <div class="filter-brand-title">BDCOM</div>
        <div class="filter-checkbox-list">
          <label class="filter-checkbox-label"><input type="checkbox" value="10/100"> 10/100</label>
          <label class="filter-checkbox-label"><input type="checkbox" value="1G"> 1 G</label>
          <label class="filter-checkbox-label"><input type="checkbox" value="2.5G"> 2.5 G</label>
          <label class="filter-checkbox-label"><input type="checkbox" value="10G"> 10 G</label>
          <label class="filter-checkbox-label"><input type="checkbox" value="25G"> 25 G</label>
          <label class="filter-checkbox-label"><input type="checkbox" value="Switch"> Switch</label>
          <label class="filter-checkbox-label"><input type="checkbox" value="PoE"> POE</label>
          <label class="filter-checkbox-label"><input type="checkbox" value="Non-PoE"> Non - POE</label>
          <label class="filter-checkbox-label"><input type="checkbox" value="Manageable"> Manageable</label>
          <label class="filter-checkbox-label"><input type="checkbox" value="Un-Manageable"> Un - Manageable</label>
        </div>
      </div>

      <!-- DrayTek Section -->
      <div class="filter-brand-section" data-filter-group="draytek">
        <div class="filter-brand-title">DRAYTEK</div>
        <div class="filter-checkbox-list">
          <label class="filter-checkbox-label"><input type="checkbox" value="1G"> 1 G</label>
          <label class="filter-checkbox-label"><input type="checkbox" value="2.5G"> 2.5 G</label>
          <label class="filter-checkbox-label"><input type="checkbox" value="10G"> 10 G</label>
          <label class="filter-checkbox-label"><input type="checkbox" value="Router / File wall"> Router / Firewall</label>
          <label class="filter-checkbox-label"><input type="checkbox" value="Manageable"> Manageable</label>
        </div>
      </div>
    </aside>

    <!-- Product Grid -->
    <main>
      <div class="products-grid" id="products-grid">
        <?php foreach (($products ?? []) as $p): ?>
          <article class="product-card as-3d-card"
                   data-brand="<?= e($p['brand_slug']) ?>"
                   data-tags='<?= json_encode($p['filter_tags'] ?? []) ?>'>
            
            <?php $detailUrl = url('/products/' . e($p['slug'])); ?>
            <a class="product-img-box block" href="<?= $detailUrl ?>">
              <img src="<?= asset($p['image']) ?>" alt="<?= e($p['model_name']) ?>" loading="lazy">
            </a>

            <div class="product-model-row">
              <h3 class="product-model-name">
                <a href="<?= $detailUrl ?>" class="text-inherit no-underline hover:text-brand"><?= e($p['model_name']) ?></a>
              </h3>
              <span class="product-subtitle"><?= e($p['subtitle'] ?? '') ?></span>
            </div>

            <ul class="product-features-list">
              <?php foreach (($p['features'] ?? []) as $feat): ?>
                <li><?= e($feat) ?></li>
              <?php endforeach; ?>
            </ul>

            <div class="product-card-footer">
              <a class="product-details-btn" href="<?= $detailUrl ?>">
                <span>View Details</span>
              </a>
              <button type="button"
                      class="product-inquire-btn border-0 cursor-pointer font-inherit"
                      data-inquire-btn
                      data-product="<?= e($p['model_name']) ?>"
                      data-brand="<?= e($p['brand_name'] ?? strtoupper((string)$p['brand_slug'])) ?>"
                      data-category="<?= e($p['category'] ?? ($p['subtitle'] ?? '')) ?>"
                      data-image="<?= asset($p['image']) ?>"
                      data-source="/products/<?= e($p['slug']) ?>">
                <span>Inquire</span>
                <?= icon('arrow') ?>
              </button>
            </div>
          </article>
        <?php endforeach; ?>

        <div class="no-products-msg" id="no-products-msg">
          <h3 class="text-lg font-bold text-navy mb-1">No products match your criteria</h3>
          <p class="text-sm text-navy-500 mb-4">Try clearing some of the selected filters or selecting a different brand.</p>
          <button type="button" class="btn" id="clear-filters-btn">View All Products</button>
        </div>
      </div>

      <div class="products-load-more-wrap" id="products-load-more-wrap">
        <p class="products-load-more-count" id="products-load-more-count"></p>
        <button type="button" class="products-load-more-btn" id="show-more-btn">
          <span id="show-more-label">Show More</span>
          <?= icon('down') ?>
        </button>
      </div>
    </main>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const brandTabs = document.querySelectorAll('.brand-tab-btn');
  const filterSections = document.querySelectorAll('.filter-brand-section');
  const checkboxes = document.querySelectorAll('.filter-checkbox-label input[type="checkbox"]');
  const productCards = document.querySelectorAll('.product-card');
  const noProductsMsg = document.getElementById('no-products-msg');
  const resetBtn = document.getElementById('reset-filters');
  const clearBtn = document.getElementById('clear-filters-btn');
  const loadMoreWrap = document.getElementById('products-load-more-wrap');
  const loadMoreCount = document.getElementById('products-load-more-count');
  const showMoreBtn = document.getElementById('show-more-btn');
  const showMoreLabel = document.getElementById('show-more-label');

  const PAGE_SIZE = 10;
  let visibleLimit = PAGE_SIZE;
  let currentBrand = '<?= e($selectedBrand ?? "synology") ?>';

  const applyFilters = () => {
    const selectedTags = Array.from(checkboxes)
      .filter(cb => cb.checked)
      .map(cb => cb.value.toLowerCase());

    const matchedCards = [];

    productCards.forEach(card => {
      const cardBrand = card.getAttribute('data-brand') || '';
      let cardTags = [];
      try {
        cardTags = JSON.parse(card.getAttribute('data-tags') || '[]').map(t => t.toLowerCase());
      } catch (e) {
        cardTags = [];
      }

      // 1. Check brand match
      const brandMatch = (currentBrand === 'all' || cardBrand === currentBrand);

      // 2. Check tag match (if any filters selected, card must match ALL selected filters)
      let tagsMatch = true;
      if (selectedTags.length > 0) {
        tagsMatch = selectedTags.every(tag => cardTags.includes(tag));
      }

      if (brandMatch && tagsMatch) {
        matchedCards.push(card);
      } else {
        card.style.display = 'none';
      }
    });

    const totalMatched = matchedCards.length;
    const shownCount = Math.min(totalMatched, visibleLimit);

    matchedCards.forEach((card, idx) => {
      card.style.display = idx < visibleLimit ? 'flex' : 'none';
    });

    if (noProductsMsg) {
      noProductsMsg.style.display = totalMatched === 0 ? 'block' : 'none';
    }

    if (loadMoreWrap && loadMoreCount && showMoreBtn && showMoreLabel) {
      if (totalMatched > 0) {
        loadMoreWrap.style.display = 'flex';
        loadMoreCount.textContent = `Showing ${shownCount} of ${totalMatched} product${totalMatched === 1 ? '' : 's'}`;
        const remaining = totalMatched - shownCount;
        if (remaining > 0) {
          showMoreBtn.style.display = 'inline-flex';
          const nextBatch = Math.min(PAGE_SIZE, remaining);
          showMoreLabel.textContent = `Show More (${nextBatch} more)`;
        } else {
          showMoreBtn.style.display = 'none';
        }
      } else {
        loadMoreWrap.style.display = 'none';
      }
    }

    // Dynamic Filter Sidebar: highlight relevant group or show all if "all" selected
    filterSections.forEach(sec => {
      const group = sec.getAttribute('data-filter-group');
      if (currentBrand === 'all' || currentBrand === group) {
        sec.style.display = 'block';
      } else {
        sec.style.display = 'none';
      }
    });

    return matchedCards;
  };

  // Brand Tab Switch
  brandTabs.forEach(tab => {
    tab.addEventListener('click', () => {
      brandTabs.forEach(t => t.classList.remove('is-active'));
      tab.classList.add('is-active');
      currentBrand = tab.getAttribute('data-brand') || 'synology';
      checkboxes.forEach(cb => cb.checked = false);
      visibleLimit = PAGE_SIZE;

      // Update URL query state without page reload
      const newUrl = new URL(window.location);
      newUrl.searchParams.set('brand', currentBrand);
      window.history.replaceState({}, '', newUrl);

      applyFilters();

      // Trigger GSAP entrance animation on newly visible cards
      if (typeof gsap !== 'undefined') {
        gsap.fromTo('.product-card:not([style*="display: none"])', 
          { opacity: 0, y: 15 }, 
          { opacity: 1, y: 0, duration: 0.35, stagger: 0.04, ease: 'power2.out' }
        );
      }
    });
  });

  // Checkbox state change
  checkboxes.forEach(cb => {
    cb.addEventListener('change', () => {
      visibleLimit = PAGE_SIZE;
      applyFilters();
    });
  });

  // Show More Products click
  showMoreBtn?.addEventListener('click', () => {
    const prevLimit = visibleLimit;
    visibleLimit += PAGE_SIZE;
    const matchedCards = applyFilters();
    const newlyRevealed = matchedCards.slice(prevLimit, visibleLimit);

    if (typeof gsap !== 'undefined' && newlyRevealed.length > 0) {
      gsap.fromTo(newlyRevealed,
        { opacity: 0, y: 16 },
        { opacity: 1, y: 0, duration: 0.35, stagger: 0.04, ease: 'power2.out', clearProps: 'transform,opacity' }
      );
    }
  });

  // Reset Filters
  const resetAll = () => {
    checkboxes.forEach(cb => cb.checked = false);
    visibleLimit = PAGE_SIZE;
    applyFilters();
  };

  resetBtn?.addEventListener('click', resetAll);
  clearBtn?.addEventListener('click', resetAll);

  // Initial Filter Pass
  applyFilters();

  // Entrance Reveal Animation with GSAP
  if (typeof gsap !== 'undefined') {
    gsap.from('.product-card:not([style*="display: none"])', {
      opacity: 0,
      y: 20,
      duration: 0.5,
      stagger: 0.05,
      ease: 'power3.out',
      clearProps: 'transform,opacity'
    });
  }
});
</script>
<?php
component('inquiry-modal');
$content = ob_get_clean();
require dirname(__DIR__) . '/layout/base.php';
