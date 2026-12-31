<?php
use App\Models\Setting;

$footerEmail   = Setting::get('contact_email', 'sales@activelk.com');
$footerPhone   = Setting::get('contact_phone', '011 2 818 691');
$footerAddress = Setting::get('head_office_address', "32/2-2/1, Nandimithra Place,\nColombo 06, Sri Lanka");
$footerPhoneClean = preg_replace('/[^0-9+]/', '', (string) $footerPhone);

$socialLinks = social_links();

$footerDefaults = footer_default_links();
$decodeFooterLinks = static function (string $key, array $fallback): array {
    $raw = Setting::get($key, '');
    if (is_string($raw) && trim($raw) !== '') {
        $parsed = json_decode($raw, true);
        if (is_array($parsed)) {
            return $parsed;
        }
    }
    return $fallback;
};

$footerCompanyLinks   = $decodeFooterLinks('footer_company_links', $footerDefaults['company']);
$footerSolutionsLinks = $decodeFooterLinks('footer_solutions_links', $footerDefaults['solutions']);

$ctaPrimaryLabel   = trim((string) Setting::get('footer_cta_primary_label', 'Get In Touch'));
$ctaPrimaryHref    = trim((string) Setting::get('footer_cta_primary_href', '/contact'));
$ctaSecondaryLabel = trim((string) Setting::get('footer_cta_secondary_label', 'Browse Solutions'));
$ctaSecondaryHref  = trim((string) Setting::get('footer_cta_secondary_href', '/products'));
$partnerCtaLabel   = trim((string) Setting::get('footer_partner_cta_label', 'Become a Partner'));
$partnerCtaHref    = trim((string) Setting::get('footer_partner_cta_href', '/reseller-register'));
$supportLinkLabel  = trim((string) Setting::get('footer_support_label', 'Support'));
$supportLinkHref   = trim((string) Setting::get('footer_support_href', '/contact'));
$privacyLinkLabel  = trim((string) Setting::get('footer_privacy_label', 'Privacy Policy'));
$privacyLinkHref   = trim((string) Setting::get('footer_privacy_href', '/privacy-policy'));
$termsLinkLabel    = trim((string) Setting::get('footer_terms_label', 'Terms of Use'));
$termsLinkHref     = trim((string) Setting::get('footer_terms_href', '/terms-of-use'));
?>
<footer id="contact" class="footer">
  <!-- Top Pre-Footer CTA -->
  <div class="footer-cta">
    <div class="footer-cta-inner">
      <h2>Let’s talk about your next infrastructure project</h2>
      <p>Empowering businesses with enterprise storage, high-density switching, and robust routing.</p>
      <div class="footer-cta-actions">
        <?php if ($ctaPrimaryLabel !== ''): ?>
          <a class="btn" href="<?= e(footer_link_href($ctaPrimaryHref)) ?>"><?= e($ctaPrimaryLabel) ?></a>
        <?php endif; ?>
        <?php if ($ctaSecondaryLabel !== ''): ?>
          <a class="footer-cta-secondary" href="<?= e(footer_link_href($ctaSecondaryHref)) ?>"><?= e($ctaSecondaryLabel) ?></a>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Main Dark Enterprise Footer -->
  <div class="footer-main">
    <div class="footer-container">
      <div class="footer-grid">
        <!-- Column 1: Brand & Socials -->
        <div>
          <a class="footer-logo" href="<?= url('/') ?>" aria-label="Active Solutions – Home">
            <img src="<?= asset('assets/img/logo.png') ?>" alt="Active Solutions">
          </a>
          <p class="footer-brand-desc">
            Your trusted IT Value-Added Distributor in Sri Lanka — delivering enterprise storage, high-density switching, routing, and cyber protection.
          </p>
          <div class="footer-socials" aria-label="Social Media Links">
            <?php foreach ($socialLinks as $soc): ?>
              <?php if (trim((string) $soc['href']) === '') continue; ?>
              <a class="footer-social-link"
                 href="<?= e($soc['href']) ?>"
                 target="_blank"
                 rel="noopener noreferrer"
                 aria-label="Active Solutions on <?= e($soc['label']) ?>"
                 title="<?= e($soc['label']) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <?= $soc['svg'] ?>
                </svg>
              </a>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Column 2: All Pages -->
        <div>
          <h3 class="footer-col-title">Company</h3>
          <ul class="footer-links">
            <?php foreach ($footerCompanyLinks as $link): ?>
              <li>
                <a href="<?= e(footer_link_href((string)($link['href'] ?? '#'))) ?>"<?= !empty($link['external']) ? ' target="_blank" rel="noopener noreferrer"' : '' ?>>
                  <?= e($link['label'] ?? '') ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <!-- Column 3: Solutions & Brands -->
        <div>
          <h3 class="footer-col-title">Solutions</h3>
          <ul class="footer-links">
            <?php foreach ($footerSolutionsLinks as $link): ?>
              <li>
                <a href="<?= e(footer_link_href((string)($link['href'] ?? '#'))) ?>"<?= !empty($link['external']) ? ' target="_blank" rel="noopener noreferrer"' : '' ?>>
                  <?= e($link['label'] ?? '') ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <!-- Column 4: Head Office & Direct Contact -->
        <div>
          <h3 class="footer-col-title">Head Office</h3>
          <ul class="footer-contact-list">
            <li class="footer-contact-item">
              <span class="footer-contact-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>
                </svg>
              </span>
              <span><?= nl2br(e($footerAddress)) ?></span>
            </li>
            <li class="footer-contact-item">
              <span class="footer-contact-icon" aria-hidden="true">
                <?= icon('headset') ?>
              </span>
              <a href="tel:<?= e($footerPhoneClean) ?>"><?= e($footerPhone) ?></a>
            </li>
            <li class="footer-contact-item">
              <span class="footer-contact-icon" aria-hidden="true">
                <?= icon('mail') ?>
              </span>
              <a href="mailto:<?= e($footerEmail) ?>"><?= e($footerEmail) ?></a>
            </li>
          </ul>

          <?php if ($partnerCtaLabel !== ''): ?>
            <a class="footer-partner-cta" href="<?= e(footer_link_href($partnerCtaHref)) ?>">
              <span><?= e($partnerCtaLabel) ?></span>
              <?= icon('arrow') ?>
            </a>
          <?php endif; ?>
        </div>
      </div>

      <!-- Bottom Copyright Bar -->
      <div class="footer-bottom">
        <p class="m-0 text-slate-400">© <?= date('Y') ?> Active Solutions. All rights reserved.</p>
        <div class="footer-bottom-links">
          <span>Value Added Distributor · Sri Lanka</span>
          <?php if ($privacyLinkLabel !== ''): ?>
            <a href="<?= e(footer_link_href($privacyLinkHref)) ?>"><?= e($privacyLinkLabel) ?></a>
          <?php endif; ?>
          <?php if ($termsLinkLabel !== ''): ?>
            <a href="<?= e(footer_link_href($termsLinkHref)) ?>"><?= e($termsLinkLabel) ?></a>
          <?php endif; ?>
          <?php if ($supportLinkLabel !== ''): ?>
            <a href="<?= e(footer_link_href($supportLinkHref)) ?>"><?= e($supportLinkLabel) ?></a>
          <?php endif; ?>
          <button type="button" class="footer-top-btn" onclick="window.scrollTo({ top: 0, behavior: 'smooth' })">
            Back to top ↑
          </button>
        </div>
      </div>
    </div>
  </div>
</footer>
