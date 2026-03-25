<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

migrateDatabase();
if (currentUser()) {
    header('Location: client.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['full_name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || $email === '' || strlen($password) < 8) {
        flash('error', 'تحقق من البيانات: الاسم والبريد وكلمة المرور (8 أحرف على الأقل).');
        header('Location: register.php');
        exit;
    }

    try {
        $stmt = db()->prepare('INSERT INTO users(full_name, email, password_hash, phone, role) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $phone, 'client']);
        flash('success', 'تم إنشاء الحساب. يمكنك تسجيل الدخول الآن.');
        header('Location: login.php');
        exit;
    } catch (Throwable $e) {
        flash('error', 'البريد مستخدم بالفعل أو حدث خطأ.');
        header('Location: register.php');
        exit;
    }
}

renderHeader('إنشاء حساب');
?>
<section class="card form-wrap">
  <h2>تسجيل عميل جديد</h2>
  <form method="post" class="form-grid">
    <input name="full_name" placeholder="الاسم الكامل" required>
    <input name="email" type="email" placeholder="البريد الإلكتروني" required>
    <input name="phone" placeholder="رقم الهاتف" required>
    <input name="password" type="password" placeholder="كلمة المرور" minlength="8" required>
    <button class="btn" type="submit">إنشاء الحساب</button>
  </form>
</section>
<?php renderFooter(); ?>
