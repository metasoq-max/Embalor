<?php

declare(strict_types=1);

require_once __DIR__ . '/auth.php';

function renderHeader(string $title, ?array $user = null): void
{
    $flash = getFlash();
    ?>
    <!doctype html>
    <html lang="ar" dir="rtl">
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title><?= htmlspecialchars($title) ?> | <?= APP_NAME ?></title>
      <link rel="stylesheet" href="assets/styles.css">
      <script defer src="assets/script.js"></script>
    </head>
    <body>
      <header class="topbar">
        <div class="container topbar-inner">
          <a class="brand" href="index.php">Embalor</a>
          <nav>
            <a href="index.php">الرئيسية</a>
            <?php if ($user): ?>
              <a href="<?= htmlspecialchars(roleDashboard($user['role'])) ?>">لوحة التحكم</a>
              <a href="logout.php">تسجيل الخروج</a>
            <?php else: ?>
              <a href="login.php">دخول</a>
              <a href="register.php">حساب جديد</a>
            <?php endif; ?>
          </nav>
        </div>
      </header>
      <main class="container">
      <?php if ($flash): ?>
        <div class="alert alert-<?= htmlspecialchars($flash['type']) ?>"><?= htmlspecialchars($flash['message']) ?></div>
      <?php endif; ?>
    <?php
}

function renderFooter(): void
{
    ?>
      </main>
      <footer class="footer">© <?= date('Y') ?> Embalor - منصة عربية لتصميم الأومبلاج</footer>
    </body>
    </html>
    <?php
}
