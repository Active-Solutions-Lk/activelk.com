<?php
$name       = $decode($data['name'] ?? '');
$email      = $decode($data['email'] ?? '');
$phone      = $decode($data['phone'] ?? '');
$company    = $decode($data['company'] ?? '');
$product    = $decode($data['product_name'] ?? $data['interest'] ?? 'Product');
$sourcePage = $decode($data['source_page'] ?? '/products');
$message    = $decode($data['message'] ?? '');
$submitted  = $data['submitted_at'] ?? date('Y-m-d H:i:s');

$plainText = implode("\n", array_filter([
    "New Product Inquiry: {$product}",
    str_repeat('=', 40),
    "Product: {$product}",
    "Name: {$name}",
    "Email: {$email}",
    $phone !== '' ? "Phone: {$phone}" : null,
    $company !== '' ? "Company: {$company}" : null,
    "Source Page: {$sourcePage}",
    "Submitted: {$submitted}",
    "",
    "Inquiry Details:",
    $message !== '' ? $message : '(No additional details provided)',
]));
?>
<div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:10px;padding:14px 16px;margin-bottom:18px;">
  <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:#0a5cff;margin-bottom:4px;">Inquired Product</div>
  <div style="font-size:17px;font-weight:700;color:#061c3d;"><?= $esc($product) ?></div>
</div>

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;margin-bottom:20px;font-size:13px;">
  <tr>
    <td style="padding:9px 12px;border-bottom:1px solid #e2e8f0;color:#64748b;width:130px;font-weight:600;">Name</td>
    <td style="padding:9px 12px;border-bottom:1px solid #e2e8f0;color:#0f172a;font-weight:600;"><?= $esc($name) ?></td>
  </tr>
  <tr>
    <td style="padding:9px 12px;border-bottom:1px solid #e2e8f0;color:#64748b;font-weight:600;">Work Email</td>
    <td style="padding:9px 12px;border-bottom:1px solid #e2e8f0;"><a href="mailto:<?= $esc($email) ?>" style="color:#0a5cff;text-decoration:none;"><?= $esc($email) ?></a></td>
  </tr>
  <?php if ($phone !== ''): ?>
  <tr>
    <td style="padding:9px 12px;border-bottom:1px solid #e2e8f0;color:#64748b;font-weight:600;">Phone</td>
    <td style="padding:9px 12px;border-bottom:1px solid #e2e8f0;color:#0f172a;"><?= $esc($phone) ?></td>
  </tr>
  <?php endif; ?>
  <?php if ($company !== ''): ?>
  <tr>
    <td style="padding:9px 12px;border-bottom:1px solid #e2e8f0;color:#64748b;font-weight:600;">Company</td>
    <td style="padding:9px 12px;border-bottom:1px solid #e2e8f0;color:#0f172a;"><?= $esc($company) ?></td>
  </tr>
  <?php endif; ?>
  <tr>
    <td style="padding:9px 12px;border-bottom:1px solid #e2e8f0;color:#64748b;font-weight:600;">Source Page</td>
    <td style="padding:9px 12px;border-bottom:1px solid #e2e8f0;color:#475569;"><?= $esc($sourcePage) ?></td>
  </tr>
  <tr>
    <td style="padding:9px 12px;border-bottom:1px solid #e2e8f0;color:#64748b;font-weight:600;">Submitted At</td>
    <td style="padding:9px 12px;border-bottom:1px solid #e2e8f0;color:#475569;"><?= $esc($submitted) ?></td>
  </tr>
</table>

<div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:14px 16px;">
  <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.6px;color:#64748b;margin-bottom:6px;">Inquiry Details</div>
  <div style="font-size:14px;color:#0f172a;line-height:1.6;white-space:pre-line;"><?= $message !== '' ? nl2br($esc($message)) : '<em style="color:#94a3b8;">No additional details provided.</em>' ?></div>
</div>
