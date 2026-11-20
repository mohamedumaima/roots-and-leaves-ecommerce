<?php
/**
 * Roots & Leaves – Product Details Page (UC04)
 * Unit 09: Web Design and Development (Task 3 – P6)
 * Student: M L Umaima (ID: col62825)
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$pdo = get_pdo();
$productId = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : 0;

$product = null;
if ($productId > 0) {
    $stmt = $pdo->prepare(
        "SELECT p.*, c.category_name, c.slug AS category_slug
         FROM products p
         INNER JOIN categories c ON c.category_id = p.category_id
         WHERE p.product_id = ? AND p.is_active = 1"
    );
    $stmt->execute([$productId]);
    $product = $stmt->fetch() ?: null;
}

if (!$product) {
    http_response_code(404);
    $pageTitle = 'Product Not Available';
} else {
    $pageTitle = $product['product_name'];
}

$activePage = 'catalogue';
require_once __DIR__ . '/includes/header.php';
?>

<?php if (!$product): ?>
  <!-- UC04 A2: Product not found or inactive -->
  <div class="card empty-state" role="alert">
    <div class="icon" aria-hidden="true">🥀</div>
    <h1>Sorry, this product is not available</h1>
    <p>The requested product does not exist or has been removed from the active catalogue.</p>
    <p><a class="btn" href="catalogue.php">Back to Product Catalogue</a></p>
  </div>
<?php else: ?>
  <?php
    $stock = (int)$product['stock_qty'];
    $badge = stock_badge($stock);
    // UC04 A3: Graceful fallback if description or care guide is missing
    $description = trim((string)($product['description'] ?? ''));
    if ($description === '') {
        $description = 'Description not available yet – please contact the store for details.';
    }
    $careGuide = trim((string)($product['care_guide'] ?? ''));
    if ($careGuide === '') {
        $careGuide = 'Standard nursery care applies. Contact our team for specific maintenance guidance.';
    }
  ?>
  <div class="breadcrumb">
    <a href="index.php">Home</a> ›
    <a href="catalogue.php">Shop</a> ›
    <a href="catalogue.php?category=<?= e($product['category_slug']) ?>"><?= e($product['category_name']) ?></a> ›
    <?= e($product['product_name']) ?>
  </div>

  <div class="details-layout">
    <div class="details-img" role="img" aria-label="Illustration of <?= e($product['product_name']) ?>">
      <?php if (!empty($product['image_path'])): ?>
        <img src="<?= e($product['image_path']) ?>" alt="<?= e($product['product_name']) ?>">
      <?php else: ?>
        <?= e($product['icon_emoji'] ?: '🌱') ?>
      <?php endif; ?>
    </div>

    <div>
      <p class="muted" style="margin-bottom:.25rem;font-weight:700;text-transform:uppercase;font-size:.85rem">
        <?= e($product['category_name']) ?>
      </p>
      <h1><?= e($product['product_name']) ?></h1>
      <p class="price" style="font-size:1.6rem;margin:.4rem 0"><?= e(format_lkr($product['price'])) ?></p>
      <p>
        <span class="badge <?= e($badge['class']) ?>"><?= e($badge['label']) ?></span>
        <?php if ($stock > 0): ?>
          <span class="muted"> (<?= $stock ?> units available in stock)</span>
        <?php endif; ?>
      </p>

      <p><?= e($description) ?></p>

      <h2>Care &amp; Usage Guide</h2>
      <p><?= e($careGuide) ?></p>

      <?php if ($stock > 0): ?>
        <form action="cart.php" method="post" style="margin-top:1.25rem">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="add">
          <input type="hidden" name="product_id" value="<?= (int)$product['product_id'] ?>">
          <div class="form-group">
            <label for="qty">Quantity (max <?= $stock ?>)</label>
            <div class="qty">
              <button type="button" id="q-minus" aria-label="Decrease quantity">−</button>
              <input id="qty" name="quantity" type="number" min="1" max="<?= $stock ?>" value="1" required>
              <button type="button" id="q-plus" aria-label="Increase quantity">+</button>
            </div>
          </div>
          <button class="btn" type="submit">🛒 Add to Shopping Cart</button>
          <a class="btn btn-outline" href="cart.php" style="margin-left:.4rem">View Cart</a>
        </form>
      <?php else: ?>
        <!-- UC04 A1: Out of stock disables ordering controls -->
        <div class="alert alert-error" role="status">
          This product is currently out of stock and cannot be added to your cart.
        </div>
        <button class="btn" type="button" disabled>Out of Stock</button>
        <a class="btn btn-outline" href="catalogue.php" style="margin-left:.4rem">Browse Similar Items</a>
      <?php endif; ?>
    </div>
  </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
