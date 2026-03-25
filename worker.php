<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

migrateDatabase();
$user = requireAuth(['worker']);

$stmt = db()->prepare('SELECT o.*, c.full_name AS client_name FROM orders o JOIN users c ON c.id = o.client_id WHERE o.assigned_to = ? OR o.assigned_to IS NULL ORDER BY o.id DESC');
$stmt->execute([$user['id']]);
$orders = $stmt->fetchAll();

renderHeader('لوحة العمال', $user);
?>
<section class="card">
  <h2>طلبات الإنتاج والمتابعة</h2>
  <ul class="list">
    <?php foreach ($orders as $o): ?>
      <li>
        <strong>#<?= (int)$o['id'] ?></strong> - <?= htmlspecialchars($o['client_name']) ?>
        <span><?= htmlspecialchars((string)$o['product_name']) ?> | الحالة: <?= htmlspecialchars($o['status']) ?></span>
      </li>
    <?php endforeach; ?>
  </ul>
</section>
<?php renderFooter(); ?>
