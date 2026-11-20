<?php
/**
 * Roots & Leaves – Shopping Cart Management (UC05)
 * Unit 09: Web Design and Development (Task 3 – P6)
 * Student: M L Umaima (ID: col62825)
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$pdo = get_pdo();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        set_flash('error', 'Your session expired. Please try your cart action again.');
        redirect('cart.php');
    }

    $action    = (string)($_POST['action'] ?? '');
    $productId = isset($_POST['product_id']) && is_numeric($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    $rawQty    = trim((string)($_POST['quantity'] ?? '1'));
    $cart      = get_cart();

    if ($action === 'clear') {
        clear_cart();
        set_flash('info', 'Your shopping cart has been emptied.');
        redirect('cart.php');
    }

    if ($action === 'remove' && $productId > 0) {
        unset($cart[$productId]);
        save_cart($cart);
        set_flash('info', 'Item removed from your cart.');
        redirect('cart.php');
    }

    if (($action === 'add' || $action === 'update') && $productId > 0) {
        // UC05 A3: Validate positive integer quantity
        if (!preg_match('/^\d+$/', $rawQty) || (int)$rawQty < 1) {
            set_flash('error', 'Please enter a whole number of 1 or more. To delete an item, use Remove.');
            redirect('cart.php');
        }
        $requestedQty = (int)$rawQty;

        // Fetch live product record from database
        $stmt = $pdo->prepare('SELECT product_id, product_name, stock_qty, is_active FROM products WHERE product_id = ?');
        $stmt->execute([$productId]);
        $product = $stmt->fetch();

        if (!$product || (int)$product['is_active'] !== 1) {
            set_flash('error', 'Sorry, this product is not available.');
            redirect('catalogue.php');
        }

        $availableStock = (int)$product['stock_qty'];
        if ($availableStock <= 0) {
            set_flash('error', 'Sorry, ' . $product['product_name'] . ' is currently out of stock.');
            redirect('cart.php');
        }

        $newQty = ($action === 'add')
            ? (($cart[$productId] ?? 0) + $requestedQty)
            : $requestedQty;

        // UC05 A2 / BR07: Quantity cannot exceed available stock
        if ($newQty > $availableStock) {
            $cart[$productId] = $availableStock;
            save_cart($cart);
            set_flash('warning', 'Only ' . $availableStock . ' available for ' . $product['product_name'] . '. Quantity set to ' . $availableStock . '.');
            redirect('cart.php');
        }

        $cart[$productId] = $newQty;
        save_cart($cart);
        set_flash('success', ($action === 'add')
            ? $product['product_name'] . ' added to your cart.'
            : 'Quantity updated for ' . $product['product_name'] . '.');
        redirect('cart.php');
    }
}

$cartData = load_cart_details($pdo);
$items = $cartData['items'];

$pageTitle = 'Shopping Cart';
$activePage = 'cart';
require_once __DIR__ . '/includes/header.php';
?>

<div class="breadcrumb"><a href="index.php">Home</a> › Shopping Cart</div>
<h1>Your Shopping Cart</h1>

<?php if (empty($items)): ?>
  <!-- UC05 A1: Empty cart state (checkout button unavailable) -->
  <div class="card empty-state">
    <div class="icon" aria-hidden="true">🛒</div>
    <h2>Your cart is empty</h2>
    <p>Browse our nursery plants, seedlings and gardening tools to add items to your cart.</p>
    <p><a class="btn" href="catalogue.php">Continue shopping</a></p>
  </div>
<?php else: ?>
  <?php if ($cartData['has_issues']): ?>
    <!-- UC05 A4: Stock or active status changed since item was added -->
    <div class="alert alert-warning" role="alert">
      <strong>Please review your cart before checkout:</strong>
      <ul style="margin:.4rem 0 0 1.2rem">
        <?php foreach ($cartData['issue_notes'] as $note): ?>
          <li><?= e($note) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <div class="two-col">
    <div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Product</th>
              <th>Unit price</th>
              <th>Quantity</th>
              <th>Line total</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($items as $item): ?>
              <tr>
                <td>
                  <div class="cart-item-cell">
                    <?php if (!empty($item['image_path'])): ?>
                      <img class="cart-thumb" src="<?= e($item['image_path']) ?>" alt="<?= e($item['product_name']) ?>">
                    <?php else: ?>
                      <span aria-hidden="true"><?= e($item['icon_emoji']) ?></span>
                    <?php endif; ?>
                    <div>
                      <a href="product.php?id=<?= (int)$item['product_id'] ?>"><strong><?= e($item['product_name']) ?></strong></a>
                      <div class="muted" style="font-size:.8rem"><?= e($item['category_name']) ?> (<?= (int)$item['stock_qty'] ?> in stock)</div>
                      <?php if ($item['issue'] !== ''): ?>
                        <div class="field-error" role="alert">⚠ <?= e($item['issue']) ?></div>
                      <?php endif; ?>
                    </div>
                  </div>
                </td>
                <td><?= e(format_lkr($item['unit_price'])) ?></td>
                <td>
                  <form class="inline-form" action="cart.php" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="product_id" value="<?= (int)$item['product_id'] ?>">
                    <label class="visually-hidden" for="q<?= (int)$item['product_id'] ?>">Quantity for <?= e($item['product_name']) ?></label>
                    <input
                      class="inline-input"
                      id="q<?= (int)$item['product_id'] ?>"
                      name="quantity"
                      type="number"
                      min="1"
                      max="<?= max(1, (int)$item['stock_qty']) ?>"
                      value="<?= (int)$item['quantity'] ?>"
                    >
                    <button class="btn btn-outline btn-small" type="submit">Update</button>
                  </form>
                </td>
                <td><strong><?= e(format_lkr($item['line_total'])) ?></strong></td>
                <td>
                  <form action="cart.php" method="post" style="display:inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="remove">
                    <input type="hidden" name="product_id" value="<?= (int)$item['product_id'] ?>">
                    <button class="btn btn-danger btn-small" type="submit">Remove</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <div class="flex-between" style="margin-top:1rem">
        <a class="btn btn-outline" href="catalogue.php">← Continue Shopping</a>
        <form action="cart.php" method="post">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="clear">
          <button class="btn btn-outline btn-small" type="submit" data-confirm="Remove all items from your cart?">Empty Cart</button>
        </form>
      </div>
    </div>

    <aside class="card-surface" aria-label="Order summary">
      <h2>Order summary</h2>
      <div class="summary-row">
        <span>Items subtotal</span>
        <span><?= e(format_lkr($cartData['subtotal'])) ?></span>
      </div>
      <div class="summary-row">
        <span>Islandwide delivery (flat)</span>
        <span><?= e(format_lkr($cartData['delivery_fee'])) ?></span>
      </div>
      <div class="summary-row summary-total">
        <span>Grand total</span>
        <span><?= e(format_lkr($cartData['grand_total'])) ?></span>
      </div>
      <p class="hint">Payment method: <strong>Cash on Delivery (COD)</strong> only (BR05).</p>
      <?php if ($cartData['has_issues']): ?>
        <button class="btn" type="button" disabled style="width:100%">Fix Cart Warnings to Proceed</button>
      <?php else: ?>
        <a class="btn" href="checkout.php" style="display:block;width:100%">Proceed to Checkout →</a>
      <?php endif; ?>
    </aside>
  </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
