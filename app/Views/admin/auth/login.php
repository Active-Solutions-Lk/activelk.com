<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Login | Active Solutions</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset('assets/css/app.css') ?>">
  <style>
    body {
      background: #081225;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Montserrat', sans-serif;
      padding: 1.5rem;
    }
    .login-card {
      width: 100%;
      max-width: 420px;
      background: #fff;
      border-radius: 20px;
      padding: 2.5rem 2rem;
      box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
      position: relative;
      overflow: hidden;
    }
    .login-card::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, #2a8bff, #0a5cff);
    }
  </style>
</head>
<body>
  <div class="login-card">
    <div class="text-center mb-6">
      <img src="<?= asset('assets/img/logo.png') ?>" alt="Active Solutions" style="height: 38px; margin: 0 auto; display: block; filter: brightness(0.2);">
      <h1 class="text-xl font-bold mt-4 text-navy">Admin Portal</h1>
      <p class="text-xs text-navy-400 mt-1">Sign in to manage products, catalog &amp; leads</p>
    </div>

    <?php if (!empty($error)): ?>
      <div class="p-3 mb-5 text-xs text-red-700 bg-red-50 border border-red-200 rounded-lg">
        <?= e($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="<?= url('/admin/login') ?>" class="flex flex-col gap-4">
      <div>
        <label class="block text-xs font-semibold uppercase tracking-wider text-navy-600 mb-1.5" for="username">Username</label>
        <input type="text" id="username" name="username" required autofocus placeholder="admin"
               class="w-full h-11 px-3.5 rounded-lg border border-navy/15 text-sm focus:border-brand focus:ring-1 focus:ring-brand font-inherit">
      </div>

      <div>
        <label class="block text-xs font-semibold uppercase tracking-wider text-navy-600 mb-1.5" for="password">Password</label>
        <input type="password" id="password" name="password" required placeholder="••••••••••••"
               class="w-full h-11 px-3.5 rounded-lg border border-navy/15 text-sm focus:border-brand focus:ring-1 focus:ring-brand font-inherit">
      </div>

      <div class="p-3 bg-navy-50/50 rounded-lg border border-navy/5 text-[0.75rem] text-navy-500 leading-relaxed">
        <strong>Default Credentials:</strong><br>
        Username: <code class="bg-navy/10 px-1 rounded text-navy-700">admin</code><br>
        Password: <code class="bg-navy/10 px-1 rounded text-navy-700">Admin@Active2026</code>
      </div>

      <button type="submit" class="btn w-full justify-center h-11 text-sm font-semibold mt-2 cursor-pointer border-0">
        <span>Sign In to Dashboard</span>
        <?= icon('arrow') ?>
      </button>
    </form>
  </div>
</body>
</html>
