<style>
  .inq-modal-backdrop {
    position: fixed;
    inset: 0;
    z-index: 9998;
    background: rgba(8, 18, 37, 0.65);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 1.25rem;
    overflow-y: auto;
  }
  .inq-modal-backdrop.is-open {
    display: flex;
    animation: inqFadeIn 0.2s ease-out;
  }
  @keyframes inqFadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
  }
  .inq-modal-card {
    width: 100%;
    max-width: 580px;
    background: #ffffff;
    border-radius: 22px;
    border: 1px solid rgba(15, 23, 42, 0.08);
    box-shadow: 0 28px 64px rgba(8, 18, 37, 0.28);
    overflow: hidden;
    position: relative;
    animation: inqSlideUp 0.25s cubic-bezier(0.22, 1, 0.36, 1);
  }
  @keyframes inqSlideUp {
    from { opacity: 0; transform: translateY(16px) scale(0.98); }
    to { opacity: 1; transform: translateY(0) scale(1); }
  }
  .inq-modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 1rem;
    padding: 1.35rem 1.5rem 1.15rem;
    background: linear-gradient(135deg, #061c3d 0%, #0b2c59 100%);
    color: #ffffff;
  }
  .inq-modal-title {
    margin: 0;
    font-size: 1.15rem;
    font-weight: 700;
    line-height: 1.3;
  }
  .inq-modal-sub {
    margin: 0.25rem 0 0;
    font-size: 0.8rem;
    color: rgba(226, 232, 240, 0.85);
  }
  .inq-close-btn {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    border: 1px solid rgba(255, 255, 255, 0.22);
    background: rgba(255, 255, 255, 0.1);
    color: #ffffff;
    font-size: 1.25rem;
    line-height: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    flex-shrink: 0;
    transition: background-color 0.18s ease;
  }
  .inq-close-btn:hover {
    background: rgba(255, 255, 255, 0.22);
  }
  .inq-product-strip {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 0.95rem 1.5rem;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
  }
  .inq-product-thumb {
    width: 68px;
    height: 54px;
    border-radius: 10px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0.3rem;
    flex-shrink: 0;
    overflow: hidden;
  }
  .inq-product-thumb img {
    max-width: 100%;
    max-height: 100%;
    width: auto;
    height: auto;
    object-fit: contain;
  }
  .inq-product-meta {
    min-width: 0;
  }
  .inq-product-brand {
    display: inline-block;
    font-size: 0.68rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #0a5cff;
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    padding: 0.15rem 0.55rem;
    border-radius: 999px;
    margin-bottom: 0.25rem;
  }
  .inq-product-name {
    margin: 0;
    font-size: 0.98rem;
    font-weight: 700;
    color: #0f172a;
    line-height: 1.3;
  }
  .inq-product-cat {
    margin: 0.1rem 0 0;
    font-size: 0.78rem;
    color: #64748b;
  }
  .inq-modal-body {
    padding: 1.35rem 1.5rem 1.5rem;
  }
  .inq-form-stack {
    display: flex;
    flex-direction: column;
    gap: 1rem;
  }
  .inq-grid-2 {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1rem;
  }
  .inq-label {
    display: block;
    font-size: 0.78rem;
    font-weight: 600;
    color: #334155;
    margin-bottom: 0.35rem;
  }
  .inq-input,
  .inq-textarea {
    width: 100%;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    background: #ffffff;
    color: #0f172a;
    font-family: inherit;
    font-size: 0.88rem;
    transition: border-color 0.18s ease, box-shadow 0.18s ease;
  }
  .inq-input {
    height: 42px;
    padding: 0 0.85rem;
  }
  .inq-textarea {
    padding: 0.75rem 0.85rem;
    resize: vertical;
    line-height: 1.5;
  }
  .inq-input:focus,
  .inq-textarea:focus {
    outline: none;
    border-color: #0a5cff;
    box-shadow: 0 0 0 3px rgba(10, 92, 255, 0.12);
  }
  .inq-alert {
    display: none;
    padding: 0.75rem 1rem;
    border-radius: 10px;
    font-size: 0.82rem;
    font-weight: 500;
    margin-bottom: 1rem;
  }
  .inq-alert.is-error {
    display: block;
    background: #fef2f2;
    color: #991b1b;
    border: 1px solid #fecaca;
  }
  .inq-success-box {
    display: none;
    text-align: center;
    padding: 1.5rem 1rem;
  }
  .inq-success-box.is-visible {
    display: block;
  }
  .inq-success-icon {
    width: 54px;
    height: 54px;
    border-radius: 50%;
    background: #ecfdf5;
    color: #059669;
    border: 1px solid #a7f3d0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 0.85rem;
  }
  @media (max-width: 600px) {
    .inq-grid-2 {
      grid-template-columns: 1fr;
    }
  }
</style>

<div id="product-inquiry-modal" class="inq-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="inq-modal-title" hidden>
  <div class="inq-modal-card">
    <div class="inq-modal-header">
      <div>
        <h2 id="inq-modal-title" class="inq-modal-title">Product Inquiry</h2>
        <p class="inq-modal-sub">Request pricing, availability, or technical consultation</p>
      </div>
      <button type="button" class="inq-close-btn" id="inq-close-btn" aria-label="Close inquiry modal">&times;</button>
    </div>

    <div class="inq-product-strip">
      <div class="inq-product-thumb">
        <img id="inq-prod-img" src="" alt="">
      </div>
      <div class="inq-product-meta">
        <span class="inq-product-brand" id="inq-prod-brand">BRAND</span>
        <h3 class="inq-product-name" id="inq-prod-name">Product Model</h3>
        <p class="inq-product-cat" id="inq-prod-cat">Category</p>
      </div>
    </div>

    <div class="inq-modal-body">
      <div id="inq-alert" class="inq-alert"></div>

      <form id="inq-form" class="inq-form-stack" method="POST" action="<?= url('/contact') ?>">
        <input type="hidden" name="reason" value="sales">
        <input type="hidden" name="product_name" id="inq-input-product" value="">
        <input type="hidden" name="source_page" id="inq-input-source" value="/products">

        <div class="inq-grid-2">
          <div>
            <label class="inq-label" for="inq-name">Name <span style="color:#0a5cff;">*</span></label>
            <input class="inq-input" type="text" id="inq-name" name="name" required placeholder="John Doe">
          </div>
          <div>
            <label class="inq-label" for="inq-phone">Phone</label>
            <input class="inq-input" type="tel" id="inq-phone" name="phone" placeholder="077 123 4567">
          </div>
        </div>

        <div class="inq-grid-2">
          <div>
            <label class="inq-label" for="inq-email">Work E-mail <span style="color:#0a5cff;">*</span></label>
            <input class="inq-input" type="email" id="inq-email" name="email" required placeholder="you@company.com">
          </div>
          <div>
            <label class="inq-label" for="inq-company">Company <span style="color:#94a3b8;font-weight:400;">(Optional)</span></label>
            <input class="inq-input" type="text" id="inq-company" name="company" placeholder="Company Name">
          </div>
        </div>

        <div>
          <label class="inq-label" for="inq-message">Inquiry Details</label>
          <textarea class="inq-textarea" id="inq-message" name="message" rows="3" placeholder="Share required quantity, deployment details, or questions..."></textarea>
        </div>

        <button type="submit" id="inq-submit-btn" class="btn w-full justify-center h-[46px] text-sm font-bold cursor-pointer border-0 gap-2">
          <span>Submit Product Inquiry</span>
          <?= icon('arrow') ?>
        </button>
      </form>

      <div id="inq-success-box" class="inq-success-box">
        <div class="inq-success-icon" aria-hidden="true">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/>
          </svg>
        </div>
        <h3 style="margin:0 0 0.4rem;font-size:1.1rem;font-weight:700;color:#0f172a;">Inquiry Sent Successfully</h3>
        <p id="inq-success-msg" style="margin:0 0 1.25rem;font-size:0.86rem;color:#475569;line-height:1.5;">
          Thank you! Our team will get back to you shortly.
        </p>
        <button type="button" id="inq-done-btn" class="btn h-10 px-6 text-xs font-semibold cursor-pointer border-0">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const modal = document.getElementById('product-inquiry-modal');
  const form = document.getElementById('inq-form');
  const alertBox = document.getElementById('inq-alert');
  const successBox = document.getElementById('inq-success-box');
  const successMsg = document.getElementById('inq-success-msg');
  const submitBtn = document.getElementById('inq-submit-btn');

  const prodImg = document.getElementById('inq-prod-img');
  const prodBrand = document.getElementById('inq-prod-brand');
  const prodName = document.getElementById('inq-prod-name');
  const prodCat = document.getElementById('inq-prod-cat');
  const inputProduct = document.getElementById('inq-input-product');
  const inputSource = document.getElementById('inq-input-source');
  const msgInput = document.getElementById('inq-message');

  if (!modal || !form) return;

  const openModal = (btn) => {
    const brand = btn.getAttribute('data-brand') || '';
    const model = btn.getAttribute('data-product') || 'Product';
    const cat = btn.getAttribute('data-category') || '';
    const img = btn.getAttribute('data-image') || '';
    const source = btn.getAttribute('data-source') || window.location.pathname;

    const fullProduct = (brand && !model.toLowerCase().startsWith(brand.toLowerCase()))
      ? brand + ' ' + model
      : model;

    prodBrand.textContent = (brand || 'PRODUCT').toUpperCase();
    prodName.textContent = model;
    prodCat.textContent = cat;
    prodImg.src = img;
    prodImg.alt = fullProduct;
    inputProduct.value = fullProduct;
    inputSource.value = source;
    msgInput.placeholder = 'Tell us your requirements or quantity for ' + fullProduct + '...';

    alertBox.className = 'inq-alert';
    alertBox.textContent = '';
    form.style.display = 'flex';
    successBox.classList.remove('is-visible');

    modal.hidden = false;
    modal.classList.add('is-open');
    document.body.style.overflow = 'hidden';
    setTimeout(() => document.getElementById('inq-name')?.focus(), 50);
  };

  const closeModal = () => {
    modal.classList.remove('is-open');
    modal.hidden = true;
    document.body.style.overflow = '';
  };

  document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-inquire-btn]');
    if (btn) {
      e.preventDefault();
      openModal(btn);
    }
  });

  document.getElementById('inq-close-btn')?.addEventListener('click', closeModal);
  document.getElementById('inq-done-btn')?.addEventListener('click', closeModal);
  modal.addEventListener('click', (e) => {
    if (e.target === modal) closeModal();
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && modal.classList.contains('is-open')) closeModal();
  });

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    alertBox.className = 'inq-alert';
    alertBox.textContent = '';

    const originalHtml = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span>Sending Inquiry...</span>';

    try {
      const payload = Object.fromEntries(new FormData(form).entries());
      const res = await fetch(form.action, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify(payload),
      });
      const data = await res.json();

      if (res.ok && data.status === 'success') {
        form.reset();
        form.style.display = 'none';
        successMsg.textContent = data.message || 'Thank you! Our technology consultants will connect with you shortly.';
        successBox.classList.add('is-visible');
      } else {
        const errList = data.errors ? Object.values(data.errors).join(' ') : '';
        alertBox.className = 'inq-alert is-error';
        alertBox.textContent = errList || data.message || 'Please check your input and try again.';
      }
    } catch (err) {
      alertBox.className = 'inq-alert is-error';
      alertBox.textContent = 'Network error occurred. Please try again.';
    } finally {
      submitBtn.disabled = false;
      submitBtn.innerHTML = originalHtml;
    }
  });
});
</script>
