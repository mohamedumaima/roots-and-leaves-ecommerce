<?php
/**
 * Roots & Leaves – Home Page (UC03)
 * Unit 09: Web Design and Development (Task 3 – P6)
 * Student: M L Umaima (ID: col62825)
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$pdo = get_pdo();

// Fetch categories with counts of active products
$catStmt = $pdo->query(
    "SELECT c.category_id, c.category_name, c.slug, COUNT(p.product_id) AS product_count
     FROM categories c
     LEFT JOIN products p ON p.category_id = c.category_id AND p.is_active = 1
     GROUP BY c.category_id, c.category_name, c.slug
     ORDER BY c.category_id ASC
     LIMIT 5"
);
$categories = $catStmt->fetchAll();

$categoryIcons = [
    'indoor'      => '🪴',
    'seedlings'   => '🌱',
    'tools'       => '🧰',
    'watering'    => '🚿',
    'fertilizers' => '🧴',
    'planters'    => '🏺',
];

// Fetch 4 featured active products
$featStmt = $pdo->query(
    "SELECT p.*, c.category_name
     FROM products p
     INNER JOIN categories c ON c.category_id = p.category_id
     WHERE p.is_active = 1
     ORDER BY p.product_id ASC
     LIMIT 4"
);
$featuredProducts = $featStmt->fetchAll();

$pageTitle = 'Home – Nursery & Agro Equipment';
$activePage = 'home';
require_once __DIR__ . '/includes/header.php';
?>

<section class="hero">
  <h1>Grow Your Garden with Roots &amp; Leaves</h1>
  <p>Healthy potted plants, nursery seedlings, watering systems and durable gardening tools. Islandwide Cash on Delivery (flat <?= e(format_lkr(DELIVERY_FEE_LKR)) ?>).</p>
  <p style="margin-top:1rem">
    <a class="btn" href="catalogue.php">Shop Plant Catalogue</a>
    <a class="btn btn-outline" href="catalogue.php?category=tools" style="background:#fff;color:#1B3821;border-color:#fff;margin-left:.5rem">Browse Agro Tools</a>
  </p>
</section>

<section aria-labelledby="cat-heading" style="margin-bottom:2rem">
  <h2 id="cat-heading">Shop by Category</h2>
  <div class="grid grid-5">
    <?php foreach ($categories as $cat): ?>
      <?php $icon = $categoryIcons[$cat['slug']] ?? '🌿'; ?>
      <a class="cat-card" href="catalogue.php?category=<?= e($cat['slug']) ?>">
        <span class="icon" aria-hidden="true"><?= e($icon) ?></span>
        <?= e($cat['category_name']) ?>
        <div class="muted" style="font-size:.8rem;font-weight:400"><?= (int)$cat['product_count'] ?> active items</div>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<section aria-labelledby="feat-heading">
  <div class="flex-between">
    <h2 id="feat-heading" style="margin:0">Featured Plants &amp; Equipment</h2>
    <a href="catalogue.php"><strong>View All Products →</strong></a>
  </div>
  <div class="grid grid-4">
    <?php foreach ($featuredProducts as $p): ?>
      <?php $badge = stock_badge((int)$p['stock_qty']); ?>
      <article class="card product-card">
        <div class="product-img" aria-hidden="true">
          <?php if (!empty($p['image_path'])): ?>
            <img src="<?= e($p['image_path']) ?>" alt="<?= e($p['product_name']) ?>">
          <?php else: ?>
            <?= e($p['icon_emoji']) ?>
          <?php endif; ?>
        </div>
        <span class="cat"><?= e($p['category_name']) ?></span>
        <h3><a href="product.php?id=<?= (int)$p['product_id'] ?>"><?= e($p['product_name']) ?></a></h3>
        <span class="price"><?= e(format_lkr($p['price'])) ?></span>
        <div><span class="badge <?= e($badge['class']) ?>"><?= e($badge['label']) ?></span></div>
        <div class="card-actions">
          <?php if ((int)$p['stock_qty'] > 0): ?>
            <form action="cart.php" method="post">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="add">
              <input type="hidden" name="product_id" value="<?= (int)$p['product_id'] ?>">
              <input type="hidden" name="quantity" value="1">
              <button class="btn" type="submit" style="width:100%">+ Add to Cart</button>
            </form>
          <?php else: ?>
            <button class="btn" type="button" disabled style="width:100%">Out of stock</button>
          <?php endif; ?>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
