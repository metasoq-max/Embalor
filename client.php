<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

migrateDatabase();
$user = requireAuth(['client']);

$stmt = db()->prepare('SELECT o.*, u.full_name AS assignee_name FROM orders o LEFT JOIN users u ON u.id = o.assigned_to WHERE o.client_id = ? ORDER BY o.id DESC');
$stmt->execute([$user['id']]);
$orders = $stmt->fetchAll();

renderHeader('لوحة العميل', $user);
?>
<section class="page-head">
  <h2>مرحبًا <?= htmlspecialchars($user['full_name']) ?></h2>
  <a class="btn" href="order_create.php">+ طلب جديد</a>
</section>

<section class="card">
  <h3>طلباتي</h3>
  <div class="table-wrap">
    <table>
      <thead><tr><th>#</th><th>النوع</th><th>الشكل</th><th>الحالة</th><th>المكلّف</th><th>تاريخ</th></tr></thead>
      <tbody>
      <?php foreach ($orders as $order): ?>
        <tr>
          <td><?= (int)$order['id'] ?></td>
          <td><?= $order['request_type'] === 'convert_design' ? 'تحويل تصميم' : 'تصميم الفريق' ?></td>
          <td><?= htmlspecialchars((string)$order['package_shape']) ?></td>
          <td><span class="status status-<?= htmlspecialchars($order['status']) ?>"><?= htmlspecialchars($order['status']) ?></span></td>
          <td><?= htmlspecialchars((string)($order['assignee_name'] ?? '-')) ?></td>
          <td><?= htmlspecialchars((string)$order['created_at']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php renderFooter(); ?>
