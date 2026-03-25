<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

migrateDatabase();
$user = requireAuth(['client']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $requestType = $_POST['request_type'] ?? 'convert_design';
    $packageShape = trim($_POST['package_shape'] ?? '');
    $productName = trim($_POST['product_name'] ?? '');
    $dimensions = trim($_POST['dimensions'] ?? '');
    $color = trim($_POST['color_code'] ?? '');
    $notes = trim($_POST['notes'] ?? '');
    $contactOnly = isset($_POST['contact_only']) ? 1 : 0;
    $filePath = null;

    if (isset($_FILES['design_file']) && $_FILES['design_file']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['design_file']['name'], PATHINFO_EXTENSION);
        $allowed = ['png', 'jpg', 'jpeg', 'pdf'];

        if (in_array(strtolower($ext), $allowed, true)) {
            if (!is_dir(UPLOAD_DIR)) {
                mkdir(UPLOAD_DIR, 0775, true);
            }

            $safeName = uniqid('design_', true) . '.' . $ext;
            $dest = UPLOAD_DIR . '/' . $safeName;
            move_uploaded_file($_FILES['design_file']['tmp_name'], $dest);
            $filePath = 'uploads/' . $safeName;
        }
    }

    $stmt = db()->prepare('INSERT INTO orders (client_id, request_type, package_shape, product_name, dimensions, color_code, notes, design_file, contact_only) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([$user['id'], $requestType, $packageShape, $productName, $dimensions, $color, $notes, $filePath, $contactOnly]);

    flash('success', 'تم إنشاء الطلب بنجاح.');
    header('Location: client.php');
    exit;
}

renderHeader('طلب جديد', $user);
?>
<section class="card form-wrap">
  <h2>إنشاء طلب أومبلاج جديد</h2>
  <form method="post" enctype="multipart/form-data" class="form-grid">
    <label>نوع الطلب
      <select name="request_type" required>
        <option value="convert_design">لدي تصميم وأريده 3D</option>
        <option value="team_design">أريد الفريق يصمم لي</option>
      </select>
    </label>

    <input name="product_name" placeholder="اسم المنتج" required>
    <label>شكل الأومبلاج
      <select name="package_shape" required>
        <option>صندوق</option>
        <option>كيس</option>
        <option>أسطوانة</option>
        <option>علبة فاخرة</option>
      </select>
    </label>

    <input name="dimensions" placeholder="المقاسات (مثال: 20x10x8 سم)">
    <input name="color_code" type="color" value="#0f766e">
    <input type="file" name="design_file" accept=".png,.jpg,.jpeg,.pdf">
    <textarea name="notes" placeholder="تفاصيل إضافية: الخامة، الطباعة، السوق المستهدف..."></textarea>

    <label class="checkbox"><input type="checkbox" name="contact_only"> أريد فقط تواصل بدون تنفيذ مباشر</label>

    <button class="btn" type="submit">إرسال الطلب</button>
  </form>
</section>
<?php renderFooter(); ?>
