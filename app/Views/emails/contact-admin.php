<?php
$name       = $decode($data['name'] ?? '');
$email      = $decode($data['email'] ?? '');
$phone      = $decode($data['phone'] ?? '');
$company    = $decode($data['company'] ?? '');
$reason     = ucfirst($decode($data['reason'] ?? 'sales'));
$interest   = $decode($data['interest'] ?? 'general');
$sourcePage = $decode($data['source_page'] ?? '/contact');
$message    = $decode($data['message'] ?? '');
$submitted  = $data['submitted_at'] ?? date('Y-m-d H:i:s');

$plainText = implode("\n", array_filter([
    "New Contact Message ({$reason})",
    str_repeat('=', 40),
    "Name: {$name}",
    "Email: {$email}",
    $phone !== '' ? "Phone: {$phone}" : null,
    $company !== '' ? "Company: {$company}" : null,
    "Reason: {$reason}",
    "Interest: {$interest}",
    "Source: {$sourcePage}",
    "Submitted: {$submitted}",
    "",
    "Message:",
    $message !== '' ? $message : '(No message provided)',
]));
?>
<p style="margin:0 0 16px;font-size:14px;color:#334155;line-height:1.5;">
  A new contact message was submitted on <strong>activelk.com</strong>. Click <strong>Reply</strong> to respond directly to the sender.
</p>

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;margin-bottom:20px;font-size:13px;">
  <tr>
    <td style="padding:9px 12px;border-bottom:1px solid #e2e8f0;color:#64748b;width:130px;font-weight:600;">Name</td>
    <td style="padding:9px 12px;border-bottom:1px solid #e2e8f0;color:#0f172a;font-weight:600;"><?= $esc($name) ?></td>
  </tr>
  <tr>
    <td style="padding:9px 12px;border-bottom:1px solid #e2e8f0;color:#64748b;font-weight:600;">Email</td>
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
    <td style="padding:9px 12px;border-bottom:1px solid #e2e8f0;color:#64748b;font-weight:600;">Reason</td>
    <td style="padding:9px 12px;border-bottom:1px solid #e2e8f0;">
      <span style="display:inline-block;padding:2px 10px;border-radius:999px;background:#eff6ff;color:#0a5cff;font-weight:700;font-size:11px;text-transform:uppercase;"><?= $esc($reason) ?></span>
    </td>
  </tr>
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
  <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.6px;color:#64748b;margin-bottom:6px;">Message</div>
  <div style="font-size:14px;color:#0f172a;line-height:1.6;white-space:pre-line;"><?= $message !== '' ? nl2br($esc($message)) : '<em style="color:#94a3b8;">No message provided.</em>' ?></div>
</div>
