<?php
/**
 * Roots & Leaves – Order Confirmation Receipt (UC06)
 * Unit 09: Web Design and Development (Task 3 – P6)
 * Student: M L Umaima (ID: col62825)
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

require_login('orders.php');

$pdo = get_pdo();
$user = current_user();
$orderId = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : 0;

// BR15: Strictly scope query to the logged-in customer's user_id
$stmt = $pdo->prepare('SELECT * FROM orders WHERE order_id = ? AND user_id = ?');
$stmt->execute([$orderId, (int)$user['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    redirect('orders.php');
}

$itemStmt = $pdo->prepare(
    "SELECT oi.*, p.product_name, p.icon_emoji
     FROM order_items oi
     INNER JOIN products p ON p.product_id = oi.product_id
     WHERE oi.order_id = ?
     ORDER BY oi.order_item_id ASC"
);
$itemStmt->execute([$orderId]);
$items = $itemStmt->fetchAll();

$pageTitle = 'Order Confirmed ' . $order['order_ref'];
$activePage = 'orders';
require_once __DIR__ . '/includes/header.php';
?>

<div class="card confirm-box">
  <div class="tick" aria-hidden="true">✔</div>
  <h1>Thank you! Your order has been placed</h1>
  <p>
    Order Reference: <strong><?= e($order['order_ref']) ?></strong> ·
    Status: <span class="badge status-<?= e($order['order_status']) ?>"><?= e($order['order_status']) ?></span>
  </p>
  <p>
    Please keep <strong><?= e(format_lkr($order['grand_total'])) ?></strong> ready in cash for the delivery driver
    (<strong><?= e($order['payment_method']) ?></strong>).
  </p>
  <p class="muted">
    Delivering to: <strong><?= e($order['recipient_name']) ?></strong> (<?= e($order['delivery_phone']) ?>),
    <?= e($order['delivery_address']) ?>, <?= e($order['delivery_city']) ?>
  </p>

  <div class="table-wrap" style="margin:1.25rem 0;text-align:left">
    <table>
      <thead>
        <tr>
          <th>Product</th>
          <th>Unit price</th>
          <th>Qty</th>
          <th>Line total</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($items as $it): ?>
          <tr>
            <td><?= e($it['icon_emoji']) ?> <?= e($it['product_name']) ?></td>
            <td><?= e(format_lkr($it['unit_price'])) ?></td>
            <td><?= (int)$it['quantity'] ?></td>
            <td><?= e(format_lkr($it['line_total'])) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <p>
    <a class="btn" href="order-details.php?id=<?= (int)$order['order_id'] ?>">View Order Details</a>
    <a class="btn btn-outline" href="orders.php" style="margin-left:.4rem">View All My Orders</a>
    <a class="btn btn-outline" href="catalogue.php" style="margin-left:.4rem">Continue Shopping</a>
  </p>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
