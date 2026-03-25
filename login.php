<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

migrateDatabase();
if (currentUser()) {
    header('Location: client.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if (loginUser($email, $password)) {
        $user = currentUser();
        flash('success', 'مرحبًا بك في Embalor.');
        header('Location: ' . roleDashboard($user['role']));
        exit;
    }

    flash('error', 'بيانات الدخول غير صحيحة.');
    header('Location: login.php');
    exit;
}

renderHeader('تسجيل الدخول');
?>
<section class="card form-wrap">
  <h2>تسجيل الدخول</h2>
  <form method="post" class="form-grid">
    <input name="email" type="email" placeholder="البريد الإلكتروني" required>
    <input name="password" type="password" placeholder="كلمة المرور" required>
    <button class="btn" type="submit">دخول</button>
  </form>
  <small>حسابات تجريبية بعد تشغيل init_db.php: admin@embalor.com / Admin@123</small>
</section>
<?php renderFooter(); ?>
