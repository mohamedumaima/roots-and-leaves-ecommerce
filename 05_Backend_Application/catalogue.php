<?php
/**
 * Roots & Leaves – Product Catalogue, Search & Category Filtering (UC03)
 * Unit 09: Web Design and Development (Task 3 – P6)
 * Student: M L Umaima (ID: col62825)
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$pdo = get_pdo();

$q = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
$selectedCat = isset($_GET['category']) && is_string($_GET['category']) ? trim($_GET['category']) : 'all';
$inStockOnly = isset($_GET['in_stock']) && $_GET['in_stock'] === '1';

// Load all categories with counts of active products
$catRows = $pdo->query(
    "SELECT c.category_id, c.category_name, c.slug, COUNT(p.product_id) AS product_count
     FROM categories c
     LEFT JOIN products p ON p.category_id = c.category_id AND p.is_active = 1
     GROUP BY c.category_id, c.category_name, c.slug
     ORDER BY c.category_id ASC"
)->fetchAll();

$totalActiveCount = (int)$pdo->query("SELECT COUNT(*) FROM products WHERE is_active = 1")->fetchColumn();

// Build parameterised query for active products (UC03, FR07, FR08, FR09, NFR03)
$sql = "SELECT p.*, c.category_name, c.slug AS category_slug
        FROM products p
        INNER JOIN categories c ON c.category_id = p.category_id
        WHERE p.is_active = 1";
$params = [];

if ($q !== '') {
    // Escape SQL LIKE wildcards so special symbols like % or _ are treated as literal text (UC03 A3)
    $escapedLike = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q) . '%';
    $sql .= " AND (p.product_name LIKE ? OR p.description LIKE ?)";
    $params[] = $escapedLike;
    $params[] = $escapedLike;
}

if ($selectedCat !== '' && $selectedCat !== 'all') {
    $sql .= " AND c.slug = ?";
    $params[] = $selectedCat;
}

if ($inStockOnly) {
    $sql .= " AND p.stock_qty > 0";
}

$sql .= " ORDER BY p.product_id ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

$pageTitle = 'Product Catalogue';
$activePage = 'catalogue';
require_once __DIR__ . '/includes/header.php';
?>

<div class="breadcrumb"><a href="index.php">Home</a> › Shop All Products</div>
<h1>Product Catalogue</h1>

<div class="catalogue-layout">
  <aside class="card filters" aria-label="Filter products">
    <form id="filter-form" action="catalogue.php" method="get">
      <div class="form-group">
        <label for="side-q">Keyword search</label>
        <input id="side-q" name="q" type="search" value="<?= e($q) ?>" placeholder="e.g. rose, hose, compost">
      </div>
      <fieldset>
        <legend>Category</legend>
        <label>
          <input type="radio" name="category" value="all" <?= ($selectedCat === 'all' || $selectedCat === '') ? 'checked' : '' ?>>
          All Categories (<?= $totalActiveCount ?>)
        </label>
        <?php foreach ($catRows as $cat): ?>
          <label>
            <input type="radio" name="category" value="<?= e($cat['slug']) ?>" <?= $selectedCat === $cat['slug'] ? 'checked' : '' ?>>
            <?= e($cat['category_name']) ?> (<?= (int)$cat['product_count'] ?>)
          </label>
        <?php endforeach; ?>
      </fieldset>
      <fieldset>
        <legend>Availability</legend>
        <label>
          <input type="checkbox" name="in_stock" value="1" <?= $inStockOnly ? 'checked' : '' ?>>
          In stock only
        </label>
      </fieldset>
      <button class="btn" type="submit" style="width:100%;margin-bottom:.5rem">Apply Filters</button>
      <a class="btn btn-outline" href="catalogue.php" style="display:block">Clear all filters</a>
    </form>
  </aside>

  <section aria-label="Products">
    <div class="toolbar">
      <p class="muted" role="status" aria-live="polite">
        Showing <strong><?= count($products) ?></strong> of <strong><?= $totalActiveCount ?></strong> active products
        <?php if ($q !== ''): ?>
          for keyword <strong>“<?= e($q) ?>”</strong>
        <?php endif; ?>
        <?php if ($selectedCat !== '' && $selectedCat !== 'all'): ?>
          in selected category
        <?php endif; ?>
      </p>
    </div>

    <?php if (empty($products)): ?>
      <!-- UC03 A1 / FR09: Explicit No-Results Empty State -->
      <div class="card empty-state" id="no-results">
        <div class="icon" aria-hidden="true">🔍</div>
        <h2>No products found<?= $q !== '' ? ' for “' . e($q) . '”' : '' ?></h2>
        <p>We could not find any active products matching your search or filter criteria. Please check the spelling, try a broader keyword, or clear your active filters.</p>
        <p><a class="btn" href="catalogue.php">Clear search and filters</a></p>
      </div>
    <?php else: ?>
      <div class="grid grid-3">
        <?php foreach ($products as $p): ?>
          <?php $badge = stock_badge((int)$p['stock_qty']); ?>
          <article class="card product-card">
            <a class="product-img" href="product.php?id=<?= (int)$p['product_id'] ?>">
              <?php if (!empty($p['image_path'])): ?>
                <img src="<?= e($p['image_path']) ?>" alt="<?= e($p['product_name']) ?>" loading="lazy">
              <?php else: ?>
                <?= e($p['icon_emoji']) ?>
              <?php endif; ?>
            </a>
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
    <?php endif; ?>
  </section>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
