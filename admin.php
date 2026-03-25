<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

migrateDatabase();
$user = requireAuth(['admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderId = (int) ($_POST['order_id'] ?? 0);
    $status = $_POST['status'] ?? 'new';
    $assigned = $_POST['assigned_to'] !== '' ? (int)$_POST['assigned_to'] : null;

    $stmt = db()->prepare('UPDATE orders SET status = ?, assigned_to = ? WHERE id = ?');
    $stmt->execute([$status, $assigned, $orderId]);
    flash('success', 'تم تحديث الطلب.');
    header('Location: admin.php');
    exit;
}

$orders = db()->query('SELECT o.*, c.full_name AS client_name, a.full_name AS assignee_name FROM orders o JOIN users c ON c.id = o.client_id LEFT JOIN users a ON a.id = o.assigned_to ORDER BY o.id DESC')->fetchAll();
$staff = db()->query("SELECT id, full_name, role FROM users WHERE role IN ('worker','designer') ORDER BY role, full_name")->fetchAll();
$clientsCount = db()->query("SELECT COUNT(*) AS c FROM users WHERE role='client'")->fetch()['c'];

renderHeader('لوحة الأدمن', $user);
?>
<section class="grid cols-3">
  <div class="card"><strong><?= (int)$clientsCount ?></strong><p>عملاء مسجلون</p></div>
  <div class="card"><strong><?= count($orders) ?></strong><p>إجمالي الطلبات</p></div>
  <div class="card"><strong><?= count(array_filter($orders, fn($o) => $o['status'] !== 'completed')) ?></strong><p>طلبات قيد العمل</p></div>
</section>

<section class="card">
  <h3>إدارة الطلبات</h3>
  <?php foreach ($orders as $order): ?>
    <form method="post" class="order-line">
      <input type="hidden" name="order_id" value="<?= (int)$order['id'] ?>">
      <div>
        <strong>#<?= (int)$order['id'] ?></strong> - <?= htmlspecialchars($order['client_name']) ?>
        <small><?= htmlspecialchars((string)$order['product_name']) ?> | <?= htmlspecialchars((string)$order['package_shape']) ?></small>
      </div>
      <select name="status">
        <?php foreach (['new','in_design','in_production','completed'] as $st): ?>
          <option value="<?= $st ?>" <?= $order['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
        <?php endforeach; ?>
      </select>
      <select name="assigned_to">
        <option value="">بدون تعيين</option>
        <?php foreach ($staff as $s): ?>
          <option value="<?= (int)$s['id'] ?>" <?= (int)$order['assigned_to'] === (int)$s['id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($s['full_name']) ?> (<?= htmlspecialchars($s['role']) ?>)
          </option>
        <?php endforeach; ?>
      </select>
      <button class="btn" type="submit">حفظ</button>
    </form>
  <?php endforeach; ?>
</section>
<?php renderFooter(); ?>
