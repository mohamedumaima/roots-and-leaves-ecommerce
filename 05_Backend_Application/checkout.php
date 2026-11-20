<?php
/**
 * Roots & Leaves – Cash on Delivery Checkout & Transactional Order Placement (UC06)
 * Unit 09: Web Design and Development (Task 3 – P6)
 * Student: M L Umaima (ID: col62825)
 *
 * Enforces authenticated customer check (BR02), server-side delivery validation (UC06 A3),
 * transactional stock re-verification & deduction (FR14, FR15, BR07, BR08), and COD order creation.
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

// UC06 A1 / BR02: Require login before checkout; guest cart is preserved across login (BR04)
require_login('checkout.php');

$pdo = get_pdo();
$user = current_user();
$cartData = load_cart_details($pdo);

// UC06 A2: Redirect back to cart if empty
if (empty($cartData['items'])) {
    set_flash('warning', 'Your cart is empty.');
    redirect('cart.php');
}

// UC06 A4: If stock changed before visiting checkout, send back to cart to adjust
if ($cartData['has_issues']) {
    set_flash('warning', 'Some items in your cart exceed current stock. Please review and adjust your cart.');
    redirect('cart.php');
}

// Pre-fill recipient name and phone from the authenticated customer account (UC06 Step 2)
$values = [
    'recipient_name'   => (string)($user['full_name'] ?? ''),
    'delivery_phone'   => (string)($user['phone'] ?? ''),
    'delivery_address' => '',
    'delivery_city'    => '',
    'delivery_notes'   => '',
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors['general'] = 'Your checkout session expired. Please submit the form again.';
    } else {
        $values['recipient_name']   = trim((string)($_POST['recipient_name'] ?? ''));
        $values['delivery_phone']   = trim((string)($_POST['delivery_phone'] ?? ''));
        $values['delivery_address'] = trim((string)($_POST['delivery_address'] ?? ''));
        $values['delivery_city']    = trim((string)($_POST['delivery_city'] ?? ''));
        $values['delivery_notes']   = trim((string)($_POST['delivery_notes'] ?? ''));

        // UC06 A3: Validate delivery form fields on the server
        if ($values['recipient_name'] === '' || mb_strlen($values['recipient_name']) < 2) {
            $errors['recipient_name'] = 'Please enter the recipient name';
        }
        if ($values['delivery_phone'] === '' || !preg_match('/^0\d{9}$/', $values['delivery_phone'])) {
            $errors['delivery_phone'] = 'Enter a 10-digit phone number starting with 0, e.g. 0771234567';
        }
        if ($values['delivery_address'] === '' || mb_strlen($values['delivery_address']) < 5) {
            $errors['delivery_address'] = 'Please enter your delivery street address';
        }
        if ($values['delivery_city'] === '' || mb_strlen($values['delivery_city']) < 2) {
            $errors['delivery_city'] = 'Please enter your city or town';
        }
        if (mb_strlen($values['delivery_notes']) > 255) {
            $errors['delivery_notes'] = 'Delivery notes must be 255 characters or fewer';
        }

        if (empty($errors)) {
            $rawCart = get_cart();
            try {
                // FR14, FR15, UC06 Step 6: Execute order placement inside an atomic ACID transaction
                $pdo->beginTransaction();

                $lockStmt = $pdo->prepare(
                    "SELECT product_id, product_name, price, stock_qty, is_active
                     FROM products
                     WHERE product_id = ?
                     FOR UPDATE"
                );

                $verifiedItems = [];
                $serverSubtotal = 0.0;

                foreach ($rawCart as $pid => $qty) {
                    $pid = (int)$pid;
                    $qty = (int)$qty;
                    $lockStmt->execute([$pid]);
                    $prod = $lockStmt->fetch();

                    if (!$prod || (int)$prod['is_active'] !== 1) {
                        $pdo->rollBack();
                        set_flash('error', 'Sorry, one of the products in your cart is no longer available.');
                        redirect('cart.php');
                    }

                    $liveStock = (int)$prod['stock_qty'];
                    if ($qty > $liveStock) {
                        // UC06 A4: Concurrent stock depletion detected
                        $pdo->rollBack();
                        set_flash('error', 'Sorry, only ' . $liveStock . ' unit(s) of ' . $prod['product_name'] . ' remain in stock. Please adjust your cart.');
                        redirect('cart.php');
                    }

                    $unitPrice = (float)$prod['price'];
                    $lineTotal = round($unitPrice * $qty, 2);
                    $serverSubtotal = round($serverSubtotal + $lineTotal, 2);

                    $verifiedItems[] = [
                        'product_id' => $pid,
                        'unit_price' => $unitPrice,
                        'quantity'   => $qty,
                        'line_total' => $lineTotal,
                    ];
                }

                $deliveryFee = DELIVERY_FEE_LKR;
                $grandTotal  = round($serverSubtotal + $deliveryFee, 2);
                $tempRef     = '#RL-TMP-' . bin2hex(random_bytes(4));

                $orderIns = $pdo->prepare(
                    "INSERT INTO orders
                     (order_ref, user_id, recipient_name, delivery_phone, delivery_address, delivery_city, delivery_notes, payment_method, subtotal, delivery_fee, grand_total, order_status)
                     VALUES (?, ?, ?, ?, ?, ?, ?, 'Cash on Delivery', ?, ?, ?, 'Pending')"
                );
                $orderIns->execute([
                    $tempRef,
                    (int)$user['user_id'],
                    $values['recipient_name'],
                    $values['delivery_phone'],
                    $values['delivery_address'],
                    $values['delivery_city'],
                    $values['delivery_notes'] !== '' ? $values['delivery_notes'] : null,
                    $serverSubtotal,
                    $deliveryFee,
                    $grandTotal,
                ]);

                $orderId = (int)$pdo->lastInsertId();
                $finalRef = sprintf('#RL-%06d', 120 + $orderId);

                $refUpd = $pdo->prepare('UPDATE orders SET order_ref = ? WHERE order_id = ?');
                $refUpd->execute([$finalRef, $orderId]);

                $itemIns = $pdo->prepare(
                    "INSERT INTO order_items (order_id, product_id, unit_price, quantity, line_total)
                     VALUES (?, ?, ?, ?, ?)"
                );
                $stockUpd = $pdo->prepare(
                    "UPDATE products SET stock_qty = stock_qty - ? WHERE product_id = ?"
                );

                foreach ($verifiedItems as $vi) {
                    $itemIns->execute([
                        $orderId,
                        $vi['product_id'],
                        $vi['unit_price'],
                        $vi['quantity'],
                        $vi['line_total'],
                    ]);
                    // BR08: Reduce product stock atomically upon order placement
                    $stockUpd->execute([$vi['quantity'], $vi['product_id']]);
                }

                $pdo->commit();
                clear_cart();

                redirect('order-confirmation.php?id=' . $orderId);
            } catch (Throwable $ex) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                error_log('Order placement failed: ' . $ex->getMessage());
                // UC06 A5: System error while saving leaves database & stock unchanged
                $errors['general'] = 'Sorry, we could not place your order. Please try again.';
            }
        }
    }
}

$pageTitle = 'Checkout (Cash on Delivery)';
$activePage = 'cart';
require_once __DIR__ . '/includes/header.php';
?>

<div class="breadcrumb"><a href="index.php">Home</a> › <a href="cart.php">Shopping Cart</a> › Checkout</div>
<h1>Checkout</h1>

<?php if (!empty($errors)): ?>
  <div class="alert alert-error" role="alert">
    <strong>Please fix the highlighted delivery details below:</strong>
    <?php if (isset($errors['general'])): ?>
      <div><?= e($errors['general']) ?></div>
    <?php endif; ?>
  </div>
<?php endif; ?>

<form id="checkout-form" action="checkout.php" method="post" novalidate>
  <?= csrf_field() ?>
  <div class="two-col">
    <section class="card" aria-labelledby="del-heading">
      <h2 id="del-heading">Delivery details</h2>

      <div class="form-group">
        <label for="co-name">Recipient name <span class="req" aria-hidden="true">*</span></label>
        <input
          id="co-name"
          name="recipient_name"
          type="text"
          value="<?= e($values['recipient_name']) ?>"
          aria-invalid="<?= isset($errors['recipient_name']) ? 'true' : 'false' ?>"
          required
        >
        <?php if (isset($errors['recipient_name'])): ?>
          <p class="field-error" role="alert">⚠ <?= e($errors['recipient_name']) ?></p>
        <?php endif; ?>
      </div>

      <div class="form-group">
        <label for="co-phone">Phone number <span class="req" aria-hidden="true">*</span></label>
        <input
          id="co-phone"
          name="delivery_phone"
          type="tel"
          value="<?= e($values['delivery_phone']) ?>"
          placeholder="0771234567"
          aria-invalid="<?= isset($errors['delivery_phone']) ? 'true' : 'false' ?>"
          required
        >
        <?php if (isset($errors['delivery_phone'])): ?>
          <p class="field-error" role="alert">⚠ <?= e($errors['delivery_phone']) ?></p>
        <?php endif; ?>
      </div>

      <div class="form-group">
        <label for="co-address">Delivery address <span class="req" aria-hidden="true">*</span></label>
        <input
          id="co-address"
          name="delivery_address"
          type="text"
          value="<?= e($values['delivery_address']) ?>"
          placeholder="House no., street name, area"
          aria-invalid="<?= isset($errors['delivery_address']) ? 'true' : 'false' ?>"
          required
        >
        <?php if (isset($errors['delivery_address'])): ?>
          <p class="field-error" role="alert">⚠ <?= e($errors['delivery_address']) ?></p>
        <?php endif; ?>
      </div>

      <div class="form-group">
        <label for="co-city">City / Town <span class="req" aria-hidden="true">*</span></label>
        <input
          id="co-city"
          name="delivery_city"
          type="text"
          value="<?= e($values['delivery_city']) ?>"
          placeholder="e.g. Kandy, Colombo, Galle"
          aria-invalid="<?= isset($errors['delivery_city']) ? 'true' : 'false' ?>"
          required
        >
        <?php if (isset($errors['delivery_city'])): ?>
          <p class="field-error" role="alert">⚠ <?= e($errors['delivery_city']) ?></p>
        <?php endif; ?>
      </div>

      <div class="form-group">
        <label for="co-notes">Delivery notes (optional)</label>
        <textarea id="co-notes" name="delivery_notes" rows="2" placeholder="Landmark or delivery instructions"><?= e($values['delivery_notes']) ?></textarea>
        <?php if (isset($errors['delivery_notes'])): ?>
          <p class="field-error" role="alert">⚠ <?= e($errors['delivery_notes']) ?></p>
        <?php endif; ?>
      </div>

      <div class="card-surface">
        <strong>Payment method:</strong> Cash on Delivery (COD) only (BR05). Please prepare the exact amount on arrival.
      </div>
    </section>

    <aside class="card-surface" aria-label="Order summary">
      <h2>Order summary</h2>
      <?php foreach ($cartData['items'] as $item): ?>
        <div class="summary-row" style="font-size:.9rem">
          <span><?= e($item['product_name']) ?> × <?= (int)$item['quantity'] ?></span>
          <span><?= e(format_lkr($item['line_total'])) ?></span>
        </div>
      <?php endforeach; ?>
      <hr style="border:0;border-top:1px solid var(--border);margin:.5rem 0">
      <div class="summary-row">
        <span>Subtotal</span>
        <span><?= e(format_lkr($cartData['subtotal'])) ?></span>
      </div>
      <div class="summary-row">
        <span>Delivery (flat)</span>
        <span><?= e(format_lkr($cartData['delivery_fee'])) ?></span>
      </div>
      <div class="summary-row summary-total">
        <span>Grand total</span>
        <span><?= e(format_lkr($cartData['grand_total'])) ?></span>
      </div>
      <button class="btn" type="submit" style="width:100%;margin-top:1rem">
        Confirm &amp; Place Order (<?= e(format_lkr($cartData['grand_total'])) ?>)
      </button>
      <p style="text-align:center;margin:.75rem 0 0"><a href="cart.php">← Back to Cart</a></p>
    </aside>
  </div>
</form>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
