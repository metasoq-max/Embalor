<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

migrateDatabase();
$user = requireAuth(['designer']);

$stmt = db()->prepare("SELECT o.*, c.full_name AS client_name FROM orders o JOIN users c ON c.id = o.client_id WHERE (o.assigned_to = ? OR o.assigned_to IS NULL) AND o.status IN ('new','in_design') ORDER BY o.id DESC");
$stmt->execute([$user['id']]);
$orders = $stmt->fetchAll();

renderHeader('لوحة المصممين', $user);
?>
<section class="card">
  <h2>طلبات التصميم</h2>
  <ul class="list">
    <?php foreach ($orders as $o): ?>
      <li>
        <strong>#<?= (int)$o['id'] ?></strong> - <?= htmlspecialchars($o['client_name']) ?>
        <span><?= $o['request_type'] === 'convert_design' ? 'تحويل تصميم إلى 3D' : 'تصميم كامل بواسطة الفريق' ?></span>
        <?php if (!empty($o['design_file'])): ?>
          <a href="<?= htmlspecialchars($o['design_file']) ?>" target="_blank">ملف التصميم</a>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ul>
</section>
<?php renderFooter(); ?>
