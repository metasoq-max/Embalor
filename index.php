<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

migrateDatabase();
$user = currentUser();
renderHeader('منصة Embalor', $user);
?>
<section class="hero">
  <div>
    <span class="pill">منصة عربية متكاملة</span>
    <h1>طلب إنشاء أومبلاج احترافي في خطوتين</h1>
    <p>اختر بين تحويل تصميمك إلى أومبلاج 3D قابل للمعاينة والتعديل، أو دع فريق Embalor يصمم الحل الكامل لعلامتك.</p>
    <div class="actions">
      <?php if ($user): ?>
        <a class="btn" href="order_create.php">ابدأ طلب جديد</a>
      <?php else: ?>
        <a class="btn" href="register.php">أنشئ حسابًا</a>
        <a class="btn btn-light" href="login.php">تسجيل الدخول</a>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="grid cols-2">
  <article class="card">
    <h3>الخيار الأول: تحويل تصميم إلى نموذج 3D</h3>
    <ul>
      <li>رفع التصميم والصيغة المناسبة.</li>
      <li>اختيار شكل الأومبلاج (صندوق، كيس، أسطوانة...).</li>
      <li>معاينة وتعديل قبل إرسال طلب التنفيذ.</li>
    </ul>
  </article>
  <article class="card">
    <h3>الخيار الثاني: فريقنا يصمم لك بالكامل</h3>
    <ul>
      <li>ترسل مواصفات المنتج والفئة المستهدفة.</li>
      <li>فريق المصممين يجهز اقتراحات احترافية.</li>
      <li>التنفيذ والمتابعة عبر لوحة الطلبات.</li>
    </ul>
  </article>
</section>
<?php renderFooter(); ?>
