<?php
/**
 * Roots & Leaves – Administrator Store Operations Dashboard (FR22, UC08, UC10)
 * Unit 09: Web Design and Development (Task 3 – P6)
 * Student: M L Umaima (ID: col62825)
 */

declare(strict_types=1);

$pageTitle = 'Store Operations Dashboard';
$adminPage = 'dashboard';
require_once __DIR__ . '/../includes/admin_header.php';

$pdo = get_pdo();

// Key Performance Indicators (FR22)
$totalProducts   = (int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$activeProducts  = (int)$pdo->query('SELECT COUNT(*) FROM products WHERE is_active = 1')->fetchColumn();
$lowStockCount   = (int)$pdo->query('SELECT COUNT(*) FROM products WHERE is_active = 1 AND stock_qty <= ' . (int)LOW_STOCK_THRESHOLD)->fetchColumn();
$pendingOrders   = (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE order_status = 'Pending'")->fetchColumn();
$totalOrders     = (int)$pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();

// Low-stock products list (stock <= 5)
$lowStockProducts = $pdo->query(
    "SELECT p.product_id, p.product_name, p.icon_emoji, p.stock_qty, c.category_name
     FROM products p
     INNER JOIN categories c ON c.category_id = p.category_id
     WHERE p.is_active = 1 AND p.stock_qty <= " . (int)LOW_STOCK_THRESHOLD . "
     ORDER BY p.stock_qty ASC, p.product_name ASC"
)->fetchAll();

// Latest 5 orders
$latestOrders = $pdo->query(
    "SELECT o.order_id, o.order_ref, o.recipient_name, o.grand_total, o.order_status, o.created_at, u.full_name AS account_name
     FROM orders o
     INNER JOIN users u ON u.user_id = o.user_id
     ORDER BY o.created_at DESC, o.order_id DESC
     LIMIT 5"
)->fetchAll();
?>

<h1>Store Operations Dashboard</h1>
<p class="muted">Real-time overview of nursery inventory, low-stock alerts and customer Cash on Delivery orders.</p>

<div class="grid grid-4" style="margin-bottom:1.5rem">
  <div class="card metric">
    <span class="num"><?= $activeProducts ?> <small class="muted" style="font-size:1rem">/ <?= $totalProducts ?></small></span>
    Active / Total products
  </div>
  <div class="card metric">
    <span class="num" style="color:var(--error)"><?= $lowStockCount ?></span>
    Low-stock alerts (≤<?= (int)LOW_STOCK_THRESHOLD ?>)
  </div>
  <div class="card metric">
    <span class="num"><?= $pendingOrders ?></span>
    Pending orders (COD)
  </div>
  <div class="card metric">
    <span class="num"><?= $totalOrders ?></span>
    Total customer orders
  </div>
</div>

<div class="flex-between">
  <h2 style="margin:0">Low-stock &amp; out-of-stock products</h2>
  <a class="btn btn-outline btn-small" href="products.php">Manage All Products →</a>
</div>
<div class="table-wrap" style="margin-bottom:1.75rem">
  <table>
    <thead>
      <tr>
        <th>Product</th>
        <th>Category</th>
        <th>Current Stock</th>
        <th>Availability</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($lowStockProducts)): ?>
        <tr><td colspan="5" class="muted">All active products are well stocked (above <?= (int)LOW_STOCK_THRESHOLD ?> units).</td></tr>
      <?php else: ?>
        <?php foreach ($lowStockProducts as $lp): ?>
          <?php $b = stock_badge((int)$lp['stock_qty']); ?>
          <tr>
            <td><?= e($lp['icon_emoji']) ?> <strong><?= e($lp['product_name']) ?></strong></td>
            <td><?= e($lp['category_name']) ?></td>
            <td><?= (int)$lp['stock_qty'] ?> left</td>
            <td><span class="badge <?= e($b['class']) ?>"><?= e($b['label']) ?></span></td>
            <td><a class="btn btn-small" href="products.php?edit=<?= (int)$lp['product_id'] ?>">Restock / Edit</a></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<div class="flex-between">
  <h2 style="margin:0">Latest customer orders</h2>
  <a class="btn btn-outline btn-small" href="orders.php">Manage All Orders →</a>
</div>
<div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>Order Ref</th>
        <th>Customer</th>
        <th>Date</th>
        <th>Grand Total (COD)</th>
        <th>Status</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($latestOrders)): ?>
        <tr><td colspan="6" class="muted">There are no orders yet.</td></tr>
      <?php else: ?>
        <?php foreach ($latestOrders as $lo): ?>
          <tr>
            <td><strong><?= e($lo['order_ref']) ?></strong></td>
            <td><?= e($lo['recipient_name']) ?> <span class="muted">(<?= e($lo['account_name']) ?>)</span></td>
            <td><?= e(date('d M Y, H:i', strtotime((string)$lo['created_at']))) ?></td>
            <td><strong><?= e(format_lkr($lo['grand_total'])) ?></strong></td>
            <td><span class="badge status-<?= e($lo['order_status']) ?>"><?= e($lo['order_status']) ?></span></td>
            <td><a class="btn btn-outline btn-small" href="orders.php?view=<?= (int)$lo['order_id'] ?>">View / Update</a></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
