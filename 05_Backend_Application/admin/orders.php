<?php
/**
 * Roots & Leaves – Administrator Orders & Status Lifecycle Management (UC10, FR20, FR21, BR08, BR09)
 * Unit 09: Web Design and Development (Task 3 – P6)
 * Student: M L Umaima (ID: col62825)
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_admin();

$pdo = get_pdo();
$allStatuses = ['Pending', 'Processing', 'Dispatched', 'Delivered', 'Cancelled'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        set_flash('error', 'Your session expired. Please repeat the action.');
        redirect('orders.php');
    }

    $orderId   = isset($_POST['order_id']) && is_numeric($_POST['order_id']) ? (int)$_POST['order_id'] : 0;
    $newStatus = trim((string)($_POST['new_status'] ?? ''));

    if ($orderId <= 0 || !in_array($newStatus, $allStatuses, true)) {
        set_flash('error', 'Invalid order or status selection.');
        redirect('orders.php');
    }

    $stmt = $pdo->prepare('SELECT order_id, order_ref, order_status FROM orders WHERE order_id = ?');
    $stmt->execute([$orderId]);
    $order = $stmt->fetch();

    if (!$order) {
        // UC10 A4: Order not found
        set_flash('error', 'Order not found.');
        redirect('orders.php');
    }

    $currentStatus = (string)$order['order_status'];
    if ($currentStatus === $newStatus) {
        set_flash('info', 'Order ' . $order['order_ref'] . ' is already set to ' . $currentStatus . '.');
        redirect('orders.php?view=' . $orderId);
    }

    // UC10 A1 / BR09: Enforce allowed lifecycle transitions
    // Pending -> Processing -> Dispatched -> Delivered; Cancelled allowed ONLY from Pending or Processing
    if (!can_transition_order($currentStatus, $newStatus)) {
        set_flash(
            'error',
            'Status transition from "' . $currentStatus . '" to "' . $newStatus . '" is not permitted under BR09. '
            . 'Orders follow Pending → Processing → Dispatched → Delivered, and can only be Cancelled while Pending or Processing.'
        );
        redirect('orders.php?view=' . $orderId);
    }

    try {
        $pdo->beginTransaction();

        $upd = $pdo->prepare('UPDATE orders SET order_status = ? WHERE order_id = ?');
        $upd->execute([$newStatus, $orderId]);

        // UC10 A2 / BR08: If cancelled from Pending or Processing, restore ordered quantities to product stock
        if ($newStatus === 'Cancelled') {
            $itemsStmt = $pdo->prepare('SELECT product_id, quantity FROM order_items WHERE order_id = ?');
            $itemsStmt->execute([$orderId]);
            $restockStmt = $pdo->prepare('UPDATE products SET stock_qty = stock_qty + ? WHERE product_id = ?');

            foreach ($itemsStmt->fetchAll() as $it) {
                $restockStmt->execute([(int)$it['quantity'], (int)$it['product_id']]);
            }
        }

        $pdo->commit();
        $msg = 'Order ' . $order['order_ref'] . ' status updated from ' . $currentStatus . ' to ' . $newStatus . '.';
        if ($newStatus === 'Cancelled') {
            $msg .= ' Ordered item quantities have been added back to stock (BR08).';
        }
        set_flash('success', $msg);
    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Order status update failed: ' . $ex->getMessage());
        set_flash('error', 'Could not update order status. Please try again.');
    }

    redirect('orders.php?view=' . $orderId);
}

$statusFilter = isset($_GET['status']) && in_array($_GET['status'], $allStatuses, true) ? $_GET['status'] : '';
$viewId       = isset($_GET['view']) && is_numeric($_GET['view']) ? (int)$_GET['view'] : 0;

$viewOrder = null;
$viewItems = [];
$viewOrderMissing = false;
if ($viewId > 0) {
    $vStmt = $pdo->prepare(
        "SELECT o.*, u.full_name AS account_name, u.email AS account_email
         FROM orders o
         INNER JOIN users u ON u.user_id = o.user_id
         WHERE o.order_id = ?"
    );
    $vStmt->execute([$viewId]);
    $viewOrder = $vStmt->fetch() ?: null;

    if (!$viewOrder) {
        $viewOrderMissing = true;
    } else {
        $iStmt = $pdo->prepare(
            "SELECT oi.*, p.product_name, p.icon_emoji
             FROM order_items oi
             INNER JOIN products p ON p.product_id = oi.product_id
             WHERE oi.order_id = ?
             ORDER BY oi.order_item_id ASC"
        );
        $iStmt->execute([$viewId]);
        $viewItems = $iStmt->fetchAll();
    }
}

$sql = "SELECT o.*, u.full_name AS account_name,
               GROUP_CONCAT(CONCAT(p.product_name, ' x', oi.quantity) SEPARATOR ', ') AS item_summary
        FROM orders o
        INNER JOIN users u ON u.user_id = o.user_id
        LEFT JOIN order_items oi ON oi.order_id = o.order_id
        LEFT JOIN products p ON p.product_id = oi.product_id";
$params = [];
if ($statusFilter !== '') {
    $sql .= " WHERE o.order_status = ?";
    $params[] = $statusFilter;
}
$sql .= " GROUP BY o.order_id ORDER BY o.created_at DESC, o.order_id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();

$pageTitle = 'Orders & Status Management';
$adminPage = 'orders';
require_once __DIR__ . '/../includes/admin_header.php';
?>

<h1>Orders &amp; Status</h1>
<p class="muted">
  Lifecycle rule (BR09): <strong>Pending → Processing → Dispatched → Delivered</strong>.
  An order can be set to <strong>Cancelled</strong> only while <em>Pending</em> or <em>Processing</em> (which automatically restores stock under BR08).
</p>

<?php if ($viewOrderMissing): ?>
  <!-- UC10 A4: Order not found -->
  <div class="alert alert-error" role="alert">Order not found.</div>
<?php endif; ?>

<?php if ($viewOrder): ?>
  <section class="card" style="margin-bottom:1.75rem" aria-labelledby="ord-detail-heading">
    <div class="flex-between">
      <h2 id="ord-detail-heading" style="margin:0">
        Order Details: <?= e($viewOrder['order_ref']) ?>
        <span class="badge status-<?= e($viewOrder['order_status']) ?>"><?= e($viewOrder['order_status']) ?></span>
      </h2>
      <a class="btn btn-outline btn-small" href="orders.php<?= $statusFilter !== '' ? '?status=' . e($statusFilter) : '' ?>">Close Details</a>
    </div>

    <div class="two-col" style="margin-top:1rem">
      <div>
        <p>
          <strong>Customer Account:</strong> <?= e($viewOrder['account_name']) ?> (<?= e($viewOrder['account_email']) ?>)<br>
          <strong>Recipient &amp; Phone:</strong> <?= e($viewOrder['recipient_name']) ?> · <?= e($viewOrder['delivery_phone']) ?><br>
          <strong>Delivery Address:</strong> <?= e($viewOrder['delivery_address']) ?>, <?= e($viewOrder['delivery_city']) ?><br>
          <?php if (!empty($viewOrder['delivery_notes'])): ?>
            <strong>Delivery Notes:</strong> <?= e($viewOrder['delivery_notes']) ?><br>
          <?php endif; ?>
          <strong>Placed On:</strong> <?= e(date('d M Y, H:i', strtotime((string)$viewOrder['created_at']))) ?>
        </p>

        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Product</th>
                <th>Unit Price</th>
                <th>Qty</th>
                <th>Line Total</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($viewItems as $it): ?>
                <tr>
                  <td><?= e($it['icon_emoji']) ?> <?= e($it['product_name']) ?></td>
                  <td><?= e(format_lkr($it['unit_price'])) ?></td>
                  <td><?= (int)$it['quantity'] ?></td>
                  <td><strong><?= e(format_lkr($it['line_total'])) ?></strong></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      <aside class="card-surface">
        <h3>Payment &amp; Status Update</h3>
        <div class="summary-row"><span>Subtotal</span><span><?= e(format_lkr($viewOrder['subtotal'])) ?></span></div>
        <div class="summary-row"><span>Delivery Fee</span><span><?= e(format_lkr($viewOrder['delivery_fee'])) ?></span></div>
        <div class="summary-row summary-total"><span>Total COD</span><span><?= e(format_lkr($viewOrder['grand_total'])) ?></span></div>

        <form action="orders.php?view=<?= (int)$viewOrder['order_id'] ?>" method="post" style="margin-top:1rem">
          <?= csrf_field() ?>
          <input type="hidden" name="order_id" value="<?= (int)$viewOrder['order_id'] ?>">
          <div class="form-group">
            <label for="detail-status">Change Order Status</label>
            <select id="detail-status" name="new_status">
              <?php foreach ($allStatuses as $st): ?>
                <option value="<?= e($st) ?>" <?= $viewOrder['order_status'] === $st ? 'selected' : '' ?>>
                  <?= e($st) ?><?= !can_transition_order((string)$viewOrder['order_status'], $st) ? ' (restricted by BR09)' : '' ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <button class="btn" type="submit" style="width:100%">Update Order Status</button>
        </form>
      </aside>
    </div>
  </section>
<?php endif; ?>

<div class="filter-pills" role="navigation" aria-label="Filter orders by status">
  <a class="filter-pill <?= $statusFilter === '' ? 'active' : '' ?>" href="orders.php">All Orders</a>
  <?php foreach ($allStatuses as $st): ?>
    <a class="filter-pill <?= $statusFilter === $st ? 'active' : '' ?>" href="orders.php?status=<?= e($st) ?>"><?= e($st) ?></a>
  <?php endforeach; ?>
</div>

<div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>Order Ref</th>
        <th>Customer / Recipient</th>
        <th>Date</th>
        <th>Items</th>
        <th>Total (COD)</th>
        <th>Current Status</th>
        <th>Update Status</th>
        <th>Details</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($orders)): ?>
        <!-- UC10 A3: No orders or no matches for filter -->
        <tr>
          <td colspan="8" class="muted">
            <?= $statusFilter !== '' ? 'No orders with status ' . e($statusFilter) . '.' : 'There are no orders yet.' ?>
          </td>
        </tr>
      <?php else: ?>
        <?php foreach ($orders as $o): ?>
          <?php $oid = (int)$o['order_id']; ?>
          <tr>
            <td><strong><?= e($o['order_ref']) ?></strong></td>
            <td>
              <strong><?= e($o['recipient_name']) ?></strong>
              <div class="muted" style="font-size:.8rem"><?= e($o['delivery_city']) ?> · <?= e($o['delivery_phone']) ?></div>
            </td>
            <td><?= e(date('d M Y', strtotime((string)$o['created_at']))) ?></td>
            <td><?= e($o['item_summary'] ?? '') ?></td>
            <td><strong><?= e(format_lkr($o['grand_total'])) ?></strong></td>
            <td><span class="badge status-<?= e($o['order_status']) ?>"><?= e($o['order_status']) ?></span></td>
            <td>
              <form class="inline-form" action="orders.php" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="order_id" value="<?= $oid ?>">
                <label class="visually-hidden" for="st<?= $oid ?>">Status for <?= e($o['order_ref']) ?></label>
                <select id="st<?= $oid ?>" name="new_status" style="width:135px;padding:.3rem .4rem">
                  <?php foreach ($allStatuses as $st): ?>
                    <option value="<?= e($st) ?>" <?= $o['order_status'] === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                  <?php endforeach; ?>
                </select>
                <button class="btn btn-small" type="submit">Update</button>
              </form>
            </td>
            <td><a class="btn btn-outline btn-small" href="orders.php?view=<?= $oid ?>">View</a></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
