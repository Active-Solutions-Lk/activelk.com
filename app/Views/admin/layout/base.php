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
          <?php else: ?>
            <a href="<?= url('/admin/products/create') ?>" class="btn h-9 px-4 text-xs font-semibold">
              <span>+ Add Product</span>
            </a>
          <?php endif; ?>
        </div>
      </header>

      <main class="admin-main">
        <?php if (!empty($_SESSION['flash_success'])): ?>
          <div class="mb-5 p-3.5 bg-emerald-50 text-emerald-800 border border-emerald-200 rounded-xl text-xs font-medium">
            <?= e($_SESSION['flash_success']) ?>
          </div>
          <?php unset($_SESSION['flash_success']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['flash_error'])): ?>
          <div class="mb-5 p-3.5 bg-red-50 text-red-800 border border-red-200 rounded-xl text-xs font-medium">
            <?= e($_SESSION['flash_error']) ?>
          </div>
          <?php unset($_SESSION['flash_error']); ?>
        <?php endif; ?>

        <?= $content ?? '' ?>
      </main>
    </div>
  </div>
</body>
</html>
