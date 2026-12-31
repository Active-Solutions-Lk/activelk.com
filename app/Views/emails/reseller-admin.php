<?php
$companyName = $decode($data['company_name'] ?? '');
$contactName = $decode($data['contact_name'] ?? '');
$email       = $decode($data['email'] ?? '');
$phone       = $decode($data['phone'] ?? '');
$website     = $decode($data['website'] ?? '');
$message     = $decode($data['message'] ?? '');
$submitted   = $data['submitted_at'] ?? date('Y-m-d H:i:s');

$plainText = implode("\n", array_filter([
    "New Re-Seller Application: {$companyName}",
    str_repeat('=', 40),
    "Company Name: {$companyName}",
    "Contact Person: {$contactName}",
    "Work Email: {$email}",
    "Phone: {$phone}",
    $website !== '' ? "Website: {$website}" : null,
    "Submitted: {$submitted}",
    "",
    "Brands & Partnership Notes:",
    $message !== '' ? $message : '(No notes provided)',
]));
?>
<p style="margin:0 0 16px;font-size:14px;color:#334155;line-height:1.5;">
  A new partner has applied to become an <strong>Authorized Re-Seller</strong> on <strong>activelk.com</strong>.
</p>

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;margin-bottom:20px;font-size:13px;">
  <tr>
    <td style="padding:9px 12px;border-bottom:1px solid #e2e8f0;color:#64748b;width:140px;font-weight:600;">Company Name</td>
    <td style="padding:9px 12px;border-bottom:1px solid #e2e8f0;color:#0f172a;font-weight:700;"><?= $esc($companyName) ?></td>
  </tr>
  <tr>
    <td style="padding:9px 12px;border-bottom:1px solid #e2e8f0;color:#64748b;font-weight:600;">Contact Person</td>
    <td style="padding:9px 12px;border-bottom:1px solid #e2e8f0;color:#0f172a;font-weight:600;"><?= $esc($contactName) ?></td>
  </tr>
  <tr>
    <td style="padding:9px 12px;border-bottom:1px solid #e2e8f0;color:#64748b;font-weight:600;">Work Email</td>
    <td style="padding:9px 12px;border-bottom:1px solid #e2e8f0;"><a href="mailto:<?= $esc($email) ?>" style="color:#0a5cff;text-decoration:none;"><?= $esc($email) ?></a></td>
  </tr>
  <tr>
    <td style="padding:9px 12px;border-bottom:1px solid #e2e8f0;color:#64748b;font-weight:600;">Phone</td>
    <td style="padding:9px 12px;border-bottom:1px solid #e2e8f0;color:#0f172a;"><?= $esc($phone) ?></td>
  </tr>
  <?php if ($website !== ''): ?>
  <tr>
    <td style="padding:9px 12px;border-bottom:1px solid #e2e8f0;color:#64748b;font-weight:600;">Website</td>
    <td style="padding:9px 12px;border-bottom:1px solid #e2e8f0;"><a href="<?= $esc($website) ?>" style="color:#0a5cff;text-decoration:none;"><?= $esc($website) ?></a></td>
  </tr>
  <?php endif; ?>
  <tr>
    <td style="padding:9px 12px;border-bottom:1px solid #e2e8f0;color:#64748b;font-weight:600;">Submitted At</td>
    <td style="padding:9px 12px;border-bottom:1px solid #e2e8f0;color:#475569;"><?= $esc($submitted) ?></td>
  </tr>
</table>

<div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:14px 16px;">
  <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.6px;color:#64748b;margin-bottom:6px;">Brands &amp; Partnership Notes</div>
  <div style="font-size:14px;color:#0f172a;line-height:1.6;white-space:pre-line;"><?= $message !== '' ? nl2br($esc($message)) : '<em style="color:#94a3b8;">No notes provided.</em>' ?></div>
</div>
