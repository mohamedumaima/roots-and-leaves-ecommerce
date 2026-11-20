<?php
/**
 * Roots & Leaves – Customer Single Order Details & Ownership Guard (UC07, BR15)
 * Unit 09: Web Design and Development (Task 3 – P6)
 * Student: M L Umaima (ID: col62825)
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

require_login('orders.php');

$pdo = get_pdo();
$user = current_user();
$orderId = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : 0;

// UC07 A2 / BR15: Parameterised check that BOTH order_id AND user_id match the logged-in customer
$stmt = $pdo->prepare('SELECT * FROM orders WHERE order_id = ? AND user_id = ?');
$stmt->execute([$orderId, (int)$user['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    // Do not reveal whether the order ID exists for another customer (UC07 A2)
    http_response_code(404);
    $pageTitle = 'Order Not Found';
} else {
    $pageTitle = 'Order ' . $order['order_ref'];
}

$activePage = 'orders';
require_once __DIR__ . '/includes/header.php';
?>

<?php if (!$order): ?>
  <div class="card empty-state" role="alert">
    <div class="icon" aria-hidden="true">🔍</div>
    <h1>Order not found</h1>
    <p>The requested order could not be found in your account history (BR15).</p>
    <p><a class="btn" href="orders.php">Back to My Orders</a></p>
  </div>
<?php else: ?>
  <?php
    $itemStmt = $pdo->prepare(
        "SELECT oi.*, p.product_name, p.icon_emoji
         FROM order_items oi
         INNER JOIN products p ON p.product_id = oi.product_id
         WHERE oi.order_id = ?
         ORDER BY oi.order_item_id ASC"
    );
    $itemStmt->execute([$orderId]);
    $items = $itemStmt->fetchAll();
  ?>
  <div class="breadcrumb"><a href="index.php">Home</a> › <a href="orders.php">My Orders</a> › <?= e($order['order_ref']) ?></div>

  <div class="flex-between">
    <h1>Order <?= e($order['order_ref']) ?></h1>
    <span class="badge status-<?= e($order['order_status']) ?>" style="font-size:1rem;padding:.3rem .9rem">
      Status: <?= e($order['order_status']) ?>
    </span>
  </div>

  <div class="two-col">
    <div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Product</th>
              <th>Historical Unit Price</th>
              <th>Quantity</th>
              <th>Line Total</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($items as $it): ?>
              <tr>
                <td>
                  <span aria-hidden="true"><?= e($it['icon_emoji']) ?></span>
                  <a href="product.php?id=<?= (int)$it['product_id'] ?>"><strong><?= e($it['product_name']) ?></strong></a>
                </td>
                <td><?= e(format_lkr($it['unit_price'])) ?></td>
                <td><?= (int)$it['quantity'] ?></td>
                <td><strong><?= e(format_lkr($it['line_total'])) ?></strong></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <p style="margin-top:1rem"><a class="btn btn-outline" href="orders.php">← Back to My Orders</a></p>
    </div>

    <aside class="card-surface">
      <h2>Delivery &amp; Payment</h2>
      <p><strong>Placed on:</strong> <?= e(date('d M Y, H:i', strtotime((string)$order['created_at']))) ?></p>
      <p><strong>Recipient:</strong> <?= e($order['recipient_name']) ?></p>
      <p><strong>Phone:</strong> <?= e($order['delivery_phone']) ?></p>
      <p><strong>Address:</strong> <?= e($order['delivery_address']) ?>, <?= e($order['delivery_city']) ?></p>
      <?php if (!empty($order['delivery_notes'])): ?>
        <p><strong>Notes:</strong> <?= e($order['delivery_notes']) ?></p>
      <?php endif; ?>
      <p><strong>Payment Method:</strong> <?= e($order['payment_method']) ?></p>
      <hr style="border:0;border-top:1px solid var(--border);margin:.75rem 0">
      <div class="summary-row"><span>Subtotal</span><span><?= e(format_lkr($order['subtotal'])) ?></span></div>
      <div class="summary-row"><span>Delivery Fee</span><span><?= e(format_lkr($order['delivery_fee'])) ?></span></div>
      <div class="summary-row summary-total"><span>Total COD</span><span><?= e(format_lkr($order['grand_total'])) ?></span></div>
    </aside>
  </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
