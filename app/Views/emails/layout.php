<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars((string)($emailTitle ?? 'Active Solutions'), ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body style="margin:0;padding:0;background-color:#f1f5f9;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#0f172a;">
  <?php if (!empty($emailPreheader)): ?>
    <div style="display:none;max-height:0;overflow:hidden;opacity:0;color:transparent;">
      <?= htmlspecialchars((string)$emailPreheader, ENT_QUOTES, 'UTF-8') ?>
    </div>
  <?php endif; ?>

  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f1f5f9;padding:28px 14px;">
    <tr>
      <td align="center">
        <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background-color:#ffffff;border-radius:14px;overflow:hidden;border:1px solid #e2e8f0;">
          <!-- Header -->
          <tr>
            <td style="background:linear-gradient(135deg,#061c3d 0%,#0b2c59 100%);padding:22px 28px;color:#ffffff;">
              <div style="font-size:11px;font-weight:700;letter-spacing:1.4px;text-transform:uppercase;color:#60a5fa;margin-bottom:4px;">
                Active Solutions
              </div>
              <div style="font-size:20px;font-weight:700;line-height:1.3;color:#ffffff;">
                <?= htmlspecialchars((string)($emailTitle ?? 'Notification'), ENT_QUOTES, 'UTF-8') ?>
              </div>
            </td>
          </tr>

          <!-- Body -->
          <tr>
            <td style="padding:26px 28px;">
              <?= $bodyContent ?? '' ?>
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="background-color:#f8fafc;border-top:1px solid #e2e8f0;padding:16px 28px;font-size:12px;color:#64748b;line-height:1.5;">
              <div><strong>Active Solutions</strong> &bull; Value Added Distributor</div>
              <div>32/2-2/1, Nandimithra Place, Colombo 06, Sri Lanka &bull; <a href="https://activelk.com" style="color:#0a5cff;text-decoration:none;">activelk.com</a></div>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
