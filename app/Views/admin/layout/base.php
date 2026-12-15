<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$adminName = $_SESSION['admin_name'] ?? 'Administrator';
$adminUser = $_SESSION['admin_username'] ?? 'admin';
$currentUri = (new \Src\Request())->path();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'Dashboard') ?> | Active Solutions Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset('assets/css/app.css') ?>">
  <style>
    body {
      background: #f8fafc;
      font-family: 'Montserrat', sans-serif;
      color: #0f172a;
      margin: 0;
    }
    .admin-layout {
      display: grid;
      grid-template-columns: 260px 1fr;
      min-height: 100vh;
    }
    .admin-sidebar {
      background: #081225;
      color: #fff;
      display: flex;
      flex-direction: column;
      border-right: 1px solid rgba(255, 255, 255, 0.08);
      position: sticky;
      top: 0;
      height: 100vh;
      overflow-y: auto;
    }
    .admin-sidebar-header {
      padding: 1.5rem;
      border-bottom: 1px solid rgba(255, 255, 255, 0.08);
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }
    .admin-sidebar-header img {
      height: 30px;
      width: auto;
    }
    .admin-nav {
      padding: 1.25rem 0.85rem;
      display: flex;
      flex-direction: column;
      gap: 0.35rem;
      flex-grow: 1;
    }
    .admin-nav-item {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      padding: 0.75rem 1rem;
      border-radius: 12px;
      color: rgba(255, 255, 255, 0.75);
      text-decoration: none;
      font-size: 0.88rem;
      font-weight: 600;
      transition: all 0.2s ease;
    }
    .admin-nav-item:hover {
      color: #fff;
      background: rgba(255, 255, 255, 0.08);
    }
    .admin-nav-item.is-active {
      color: #fff;
      background: linear-gradient(135deg, #2a8bff, #0a5cff);
      box-shadow: 0 4px 16px rgba(10, 92, 255, 0.35);
    }
    .admin-topbar {
      background: #fff;
      border-bottom: 1px solid #e2e8f0;
      padding: 1rem 2rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: sticky;
      top: 0;
      z-index: 20;
    }
    .admin-main {
      padding: 2rem;
      max-width: 1400px;
    }
    .admin-card {
      background: #fff;
      border: 1px solid #e2e8f0;
      border-radius: 16px;
      padding: 1.5rem;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
    }
    @media (max-width: 900px) {
      .admin-layout {
        grid-template-columns: 1fr;
      }
      .admin-sidebar {
        height: auto;
        position: static;
      }
    }

    /* Bottom-Right Toast Notifications */
    .admin-toast-stack {
      position: fixed;
      right: 1.5rem;
      bottom: 1.5rem;
      z-index: 9999;
      display: flex;
      flex-direction: column;
      gap: 0.75rem;
      max-width: 380px;
      width: calc(100vw - 2rem);
      pointer-events: none;
    }
    .admin-toast {
      pointer-events: auto;
      position: relative;
      overflow: hidden;
      display: flex;
      align-items: flex-start;
      gap: 0.85rem;
      padding: 0.95rem 1rem 1.1rem;
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 14px;
      box-shadow: 0 18px 40px -10px rgba(15, 23, 42, 0.2), 0 4px 12px rgba(15, 23, 42, 0.06);
      transform: translateY(16px);
      opacity: 0;
      transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.25s ease;
    }
    .admin-toast.is-visible {
      transform: translateY(0);
      opacity: 1;
    }
    .admin-toast.is-leaving {
      transform: translateX(24px);
      opacity: 0;
    }
    .admin-toast-icon {
      width: 34px;
      height: 34px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    .admin-toast-icon svg {
      width: 18px;
      height: 18px;
    }
    .admin-toast--success .admin-toast-icon {
      background: #ecfdf5;
      color: #059669;
      border: 1px solid #a7f3d0;
    }
    .admin-toast--error .admin-toast-icon {
      background: #fef2f2;
      color: #dc2626;
      border: 1px solid #fecaca;
    }
    .admin-toast-body {
      flex: 1;
      min-width: 0;
    }
    .admin-toast-title {
      font-size: 0.78rem;
      font-weight: 700;
      color: #0f172a;
      margin: 0 0 0.15rem;
    }
    .admin-toast-msg {
      font-size: 0.78rem;
      font-weight: 500;
      color: #475569;
      line-height: 1.45;
      margin: 0;
      word-break: break-word;
    }
    .admin-toast-close {
      background: transparent;
      border: 0;
      color: #94a3b8;
      cursor: pointer;
      padding: 0.2rem;
      line-height: 1;
      font-size: 1.1rem;
      border-radius: 6px;
      transition: color 0.15s ease, background-color 0.15s ease;
    }
    .admin-toast-close:hover {
      color: #0f172a;
      background: #f1f5f9;
    }
    .admin-toast-progress {
      position: absolute;
      left: 0;
      right: 0;
      bottom: 0;
      height: 3px;
      transform-origin: left center;
      animation: adminToastBar 4.5s linear forwards;
    }
    .admin-toast--success .admin-toast-progress {
      background: #10b981;
    }
    .admin-toast--error .admin-toast-progress {
      background: #ef4444;
    }
    .admin-toast:hover .admin-toast-progress {
      animation-play-state: paused;
    }
    @keyframes adminToastBar {
      from { transform: scaleX(1); }
      to { transform: scaleX(0); }
    }
    @media (max-width: 640px) {
      .admin-toast-stack {
        right: 1rem;
        left: 1rem;
        bottom: 1rem;
        width: auto;
        max-width: none;
      }
    }
  </style>
</head>
<body>
  <div class="admin-layout">
    <!-- Sidebar -->
    <aside class="admin-sidebar">
      <div class="admin-sidebar-header">
        <img src="<?= asset('assets/img/logo.png') ?>" alt="Active Solutions">
        <span class="text-xs font-bold uppercase tracking-wider text-brand-light">ADMIN</span>
      </div>

      <nav class="admin-nav">
        <a href="<?= url('/admin') ?>" class="admin-nav-item <?= $currentUri === '/admin' ? 'is-active' : '' ?>">
          <?= icon('sparkle') ?>
          <span>Dashboard</span>
        </a>
        <a href="<?= url('/admin/products') ?>" class="admin-nav-item <?= str_starts_with($currentUri, '/admin/products') ? 'is-active' : '' ?>">
          <?= icon('shield') ?>
          <span>Products</span>
        </a>
        <a href="<?= url('/admin/leads') ?>" class="admin-nav-item <?= str_starts_with($currentUri, '/admin/leads') ? 'is-active' : '' ?>">
          <?= icon('mail') ?>
          <span>Leads &amp; Inquiries</span>
        </a>
        <a href="<?= url('/admin/about') ?>" class="admin-nav-item <?= str_starts_with($currentUri, '/admin/about') ? 'is-active' : '' ?>">
          <?= icon('bulb') ?>
          <span>About Page</span>
        </a>
        <a href="<?= url('/admin/services') ?>" class="admin-nav-item <?= str_starts_with($currentUri, '/admin/services') ? 'is-active' : '' ?>">
          <?= icon('sparkle') ?>
          <span>Services Page</span>
        </a>
        <a href="<?= url('/admin/careers') ?>" class="admin-nav-item <?= str_starts_with($currentUri, '/admin/careers') ? 'is-active' : '' ?>">
          <?= icon('bulb') ?>
          <span>Careers</span>
        </a>
        <a href="<?= url('/admin/legal') ?>" class="admin-nav-item <?= str_starts_with($currentUri, '/admin/legal') ? 'is-active' : '' ?>">
          <?= icon('shield') ?>
          <span>Legal Pages</span>
        </a>
        <a href="<?= url('/admin/settings') ?>" class="admin-nav-item <?= str_starts_with($currentUri, '/admin/settings') ? 'is-active' : '' ?>">
          <?= icon('headset') ?>
          <span>Site Settings</span>
        </a>

        <div class="mt-auto pt-4 border-t border-white/10">
          <a href="<?= url('/products') ?>" target="_blank" class="admin-nav-item text-xs text-white/60">
            <?= icon('arrow') ?>
            <span>View Public Site ↗</span>
          </a>
        </div>
      </nav>

      <div class="p-4 border-t border-white/10 flex items-center justify-between text-xs">
        <div>
          <div class="font-bold text-white"><?= e($adminName) ?></div>
          <div class="text-white/50">@<?= e($adminUser) ?></div>
        </div>
        <form method="POST" action="<?= url('/admin/logout') ?>">
          <button type="submit" class="text-red-400 hover:text-red-300 font-semibold cursor-pointer bg-transparent border-0 p-1">
            Logout
          </button>
        </form>
      </div>
    </aside>

    <!-- Content Workspace -->
    <div class="flex flex-col min-w-0">
      <header class="admin-topbar">
        <div>
          <h1 class="text-lg font-bold text-navy m-0"><?= e($pageHeading ?? 'Administration') ?></h1>
          <?php if (!empty($pageSubtitle)): ?>
            <p class="text-xs text-navy-400 mt-0.5 m-0"><?= e($pageSubtitle) ?></p>
          <?php endif; ?>
        </div>
        <div class="flex items-center gap-3">
          <?php if ($currentUri === '/admin/products/create' || preg_match('#^/admin/products/\d+/edit$#', $currentUri)): ?>
            <a href="<?= url('/admin/products') ?>" class="btn h-9 px-4 text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200">
              <span>← Back to Products</span>
            </a>
          <?php elseif ($currentUri === '/admin/careers/create' || preg_match('#^/admin/careers/\d+/edit$#', $currentUri)): ?>
            <a href="<?= url('/admin/careers') ?>" class="btn h-9 px-4 text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200">
              <span>← Back to Careers</span>
            </a>
          <?php elseif (str_starts_with($currentUri, '/admin/careers')): ?>
            <a href="<?= url('/admin/careers/create') ?>" class="btn h-9 px-4 text-xs font-semibold">
              <span>+ Post Career</span>
            </a>
          <?php else: ?>
            <a href="<?= url('/admin/products/create') ?>" class="btn h-9 px-4 text-xs font-semibold">
              <span>+ Add Product</span>
            </a>
          <?php endif; ?>
        </div>
      </header>

      <main class="admin-main">
        <?= $content ?? '' ?>
      </main>
    </div>
  </div>

  <?php
    $toasts = [];
    if (!empty($_SESSION['flash_success'])) {
        $toasts[] = ['type' => 'success', 'title' => 'Success', 'message' => (string)$_SESSION['flash_success']];
        unset($_SESSION['flash_success']);
    }
    if (!empty($_SESSION['flash_error'])) {
        $toasts[] = ['type' => 'error', 'title' => 'Error', 'message' => (string)$_SESSION['flash_error']];
        unset($_SESSION['flash_error']);
    }
  ?>
  <?php if (!empty($toasts)): ?>
    <div id="admin-toast-stack" class="admin-toast-stack" role="status" aria-live="polite">
      <?php foreach ($toasts as $t): ?>
        <div class="admin-toast admin-toast--<?= e($t['type']) ?>">
          <div class="admin-toast-icon" aria-hidden="true">
            <?php if ($t['type'] === 'success'): ?>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
            <?php else: ?>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
            <?php endif; ?>
          </div>
          <div class="admin-toast-body">
            <p class="admin-toast-title"><?= e($t['title']) ?></p>
            <p class="admin-toast-msg"><?= e($t['message']) ?></p>
          </div>
          <button type="button" class="admin-toast-close" aria-label="Close notification">&times;</button>
          <div class="admin-toast-progress"></div>
        </div>
      <?php endforeach; ?>
    </div>
    <script>
      document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('#admin-toast-stack .admin-toast').forEach((toast, idx) => {
          requestAnimationFrame(() => {
            setTimeout(() => toast.classList.add('is-visible'), idx * 80);
          });

          let remaining = 4500;
          let startedAt = Date.now();
          const dismiss = () => {
            if (toast.classList.contains('is-leaving')) return;
            toast.classList.add('is-leaving');
            setTimeout(() => toast.remove(), 260);
          };

          let timer = setTimeout(dismiss, remaining);

          toast.addEventListener('mouseenter', () => {
            clearTimeout(timer);
            remaining = Math.max(400, remaining - (Date.now() - startedAt));
          });
          toast.addEventListener('mouseleave', () => {
            startedAt = Date.now();
            timer = setTimeout(dismiss, remaining);
          });
          toast.querySelector('.admin-toast-close')?.addEventListener('click', () => {
            clearTimeout(timer);
            dismiss();
          });
        });
      });
    </script>
  <?php endif; ?>
</body>
</html>
