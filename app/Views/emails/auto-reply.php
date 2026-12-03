<?php
$recipientName = $decode($data['name'] ?? 'Valued Customer');
$summaryTitle  = $decode($data['summary_title'] ?? 'your inquiry');
$summaryNote   = $decode($data['summary_note'] ?? 'Our team has received your submission and will connect with you shortly.');

$plainText = implode("\n\n", [
    "Hello {$recipientName},",
    "Thank you for contacting Active Solutions regarding {$summaryTitle}.",
    $summaryNote,
    "For urgent assistance, call our hot-line on 011 2 818 691 or email sales@activelk.com.",
    "Best regards,\nActive Solutions Team",
]);
?>
<p style="margin:0 0 14px;font-size:15px;color:#0f172a;line-height:1.6;">
  Hello <strong><?= $esc($recipientName) ?></strong>,
</p>
<p style="margin:0 0 14px;font-size:14px;color:#334155;line-height:1.6;">
  Thank you for reaching out to <strong>Active Solutions</strong> regarding <strong><?= $esc($summaryTitle) ?></strong>.
</p>
<p style="margin:0 0 18px;font-size:14px;color:#334155;line-height:1.6;">
  <?= $esc($summaryNote) ?>
</p>
<div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:14px 16px;font-size:13px;color:#475569;line-height:1.5;">
  Need immediate assistance? Call our hot-line at <strong>011 2 818 691</strong> or reply to <a href="mailto:sales@activelk.com" style="color:#0a5cff;text-decoration:none;">sales@activelk.com</a>.
</div>
