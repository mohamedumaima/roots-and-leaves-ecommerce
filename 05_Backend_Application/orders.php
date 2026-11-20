<?php
/**
 * Roots & Leaves – Customer Order History (UC07, FR16, BR15)
 * Unit 09: Web Design and Development (Task 3 – P6)
 * Student: M L Umaima (ID: col62825)
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

// UC07 A3 / BR02: Customer must be logged in
require_login('orders.php');

$pdo = get_pdo();
$user = current_user();

// BR15: Only query orders belonging to the authenticated customer
$stmt = $pdo->prepare(
    "SELECT o.*,
            COUNT(oi.order_item_id) AS distinct_items,
            COALESCE(SUM(oi.quantity), 0) AS total_units,
            GROUP_CONCAT(CONCAT(p.product_name, ' x', oi.quantity) SEPARATOR ', ') AS item_summary
     FROM orders o
     LEFT JOIN order_items oi ON oi.order_id = o.order_id
     LEFT JOIN products p ON p.product_id = oi.product_id
     WHERE o.user_id = ?
     GROUP BY o.order_id
     ORDER BY o.created_at DESC, o.order_id DESC"
);
$stmt->execute([(int)$user['user_id']]);
$orders = $stmt->fetchAll();

$pageTitle = 'My Orders';
$activePage = 'orders';
require_once __DIR__ . '/includes/header.php';
?>

<div class="breadcrumb"><a href="index.php">Home</a> › My Orders</div>
<h1>My Orders</h1>
<p class="muted">Track your past Cash on Delivery orders and check real-time delivery status updates.</p>

<?php if (empty($orders)): ?>
  <!-- UC07 A1: Customer has no orders yet -->
  <div class="card empty-state">
    <div class="icon" aria-hidden="true">📦</div>
    <h2>You have not placed any orders yet</h2>
    <p>Once you place an order, your order reference, item breakdown and status updates will appear here.</p>
    <p><a class="btn" href="catalogue.php">Start shopping</a></p>
  </div>
<?php else: ?>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Order Ref</th>
          <th>Date Placed</th>
          <th>Items Ordered</th>
          <th>Grand Total (COD)</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($orders as $o): ?>
          <tr>
            <td><strong><?= e($o['order_ref']) ?></strong></td>
            <td><?= e(date('d M Y, H:i', strtotime((string)$o['created_at']))) ?></td>
            <td>
              <?= e($o['item_summary'] ?? '') ?>
              <div class="muted" style="font-size:.8rem"><?= (int)$o['total_units'] ?> unit(s) across <?= (int)$o['distinct_items'] ?> product(s)</div>
            </td>
            <td><strong><?= e(format_lkr($o['grand_total'])) ?></strong></td>
            <td><span class="badge status-<?= e($o['order_status']) ?>"><?= e($o['order_status']) ?></span></td>
            <td><a class="btn btn-outline btn-small" href="order-details.php?id=<?= (int)$o['order_id'] ?>">View Details</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
