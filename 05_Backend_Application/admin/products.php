<?php
/**
 * Roots & Leaves – Administrator Product & Stock Management (UC08, FR17, FR18, BR10, BR14)
 * Unit 09: Web Design and Development (Task 3 – P6)
 * Student: M L Umaima (ID: col62825)
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_admin();

$pdo = get_pdo();
$categories = $pdo->query('SELECT category_id, category_name FROM categories ORDER BY category_name ASC')->fetchAll();

$formErrors = [];
$editingProduct = null;
$showForm = isset($_GET['action']) && $_GET['action'] === 'add';

if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $stmt = $pdo->prepare('SELECT * FROM products WHERE product_id = ?');
    $stmt->execute([$editId]);
    $editingProduct = $stmt->fetch() ?: null;
    if ($editingProduct) {
        $showForm = true;
    }
}

$formData = [
    'product_id'   => $editingProduct['product_id'] ?? '',
    'product_name' => $editingProduct['product_name'] ?? '',
    'category_id'  => $editingProduct['category_id'] ?? '',
    'price'        => $editingProduct['price'] ?? '',
    'stock_qty'    => $editingProduct['stock_qty'] ?? '0',
    'icon_emoji'   => $editingProduct['icon_emoji'] ?? '🌱',
    'description'  => $editingProduct['description'] ?? '',
    'care_guide'   => $editingProduct['care_guide'] ?? '',
    'is_active'    => isset($editingProduct['is_active']) ? (int)$editingProduct['is_active'] : 1,
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        set_flash('error', 'Your session expired. Please repeat the action.');
        redirect('products.php');
    }

    $postAction = (string)($_POST['post_action'] ?? '');

    // 1. Inline Stock Update (UC08 Step 5, FR18)
    if ($postAction === 'update_stock') {
        $pid = isset($_POST['product_id']) && is_numeric($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
        $rawStock = trim((string)($_POST['stock_qty'] ?? ''));

        // UC08 A1: Stock must be a whole number >= 0
        if ($pid <= 0 || !preg_match('/^\d+$/', $rawStock)) {
            set_flash('error', 'Stock must be a whole number of 0 or more.');
            redirect('products.php');
        }

        $newStock = (int)$rawStock;
        $upd = $pdo->prepare('UPDATE products SET stock_qty = ? WHERE product_id = ?');
        $upd->execute([$newStock, $pid]);

        set_flash('success', 'Stock updated to ' . $newStock . ' units.');
        redirect('products.php');
    }

    // 2. Toggle Active / Inactive Visibility (BR10)
    if ($postAction === 'toggle_active') {
        $pid = isset($_POST['product_id']) && is_numeric($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
        $newState = isset($_POST['new_state']) && $_POST['new_state'] === '1' ? 1 : 0;
        if ($pid > 0) {
            $upd = $pdo->prepare('UPDATE products SET is_active = ? WHERE product_id = ?');
            $upd->execute([$newState, $pid]);
            set_flash('success', $newState === 1 ? 'Product set to Active (visible in shop).' : 'Product set to Inactive (hidden from shop).');
        }
        redirect('products.php');
    }

    // 3. Delete Product with BR10 Referential Integrity Guard (UC08 Step 6, UC08 A3)
    if ($postAction === 'delete_product') {
        $pid = isset($_POST['product_id']) && is_numeric($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
        if ($pid > 0) {
            $chk = $pdo->prepare('SELECT COUNT(*) FROM order_items WHERE product_id = ?');
            $chk->execute([$pid]);
            $orderCount = (int)$chk->fetchColumn();

            if ($orderCount > 0) {
                // UC08 A3 / BR10: Ordered products cannot be deleted
                set_flash('error', 'This product is part of existing orders and cannot be deleted. Set it to Inactive to hide it from the shop.');
                redirect('products.php');
            }

            $del = $pdo->prepare('DELETE FROM products WHERE product_id = ?');
            $del->execute([$pid]);
            set_flash('success', 'Product deleted.');
        }
        redirect('products.php');
    }

    // 4. Add or Edit Product Form Submission (UC08 Steps 3-4, A1, A2)
    if ($postAction === 'save_product') {
        $showForm = true;
        $editId = isset($_POST['product_id']) && is_numeric($_POST['product_id']) ? (int)$_POST['product_id'] : 0;

        $formData = [
            'product_id'   => $editId > 0 ? $editId : '',
            'product_name' => trim((string)($_POST['product_name'] ?? '')),
            'category_id'  => isset($_POST['category_id']) && is_numeric($_POST['category_id']) ? (int)$_POST['category_id'] : 0,
            'price'        => trim((string)($_POST['price'] ?? '')),
            'stock_qty'    => trim((string)($_POST['stock_qty'] ?? '')),
            'icon_emoji'   => trim((string)($_POST['icon_emoji'] ?? '🌱')) ?: '🌱',
            'description'  => trim((string)($_POST['description'] ?? '')),
            'care_guide'   => trim((string)($_POST['care_guide'] ?? '')),
            'is_active'    => isset($_POST['is_active']) && $_POST['is_active'] === '0' ? 0 : 1,
        ];

        // UC08 A1: Validate product data
        if ($formData['product_name'] === '') {
            $formErrors['product_name'] = 'Please enter a product name';
        }
        if ((int)$formData['category_id'] <= 0) {
            $formErrors['category_id'] = 'Please select a valid category';
        }
        if ($formData['price'] === '' || !is_numeric($formData['price']) || (float)$formData['price'] <= 0) {
            $formErrors['price'] = 'Price must be a number greater than 0';
        }
        if ($formData['stock_qty'] === '' || !preg_match('/^\d+$/', (string)$formData['stock_qty'])) {
            $formErrors['stock_qty'] = 'Stock must be a whole number of 0 or more';
        }

        // UC08 A2: Validate optional image upload (JPG, PNG, WebP up to 2 MB)
        $uploadedImagePath = null;
        if ($editId > 0) {
            $prevStmt = $pdo->prepare('SELECT image_path FROM products WHERE product_id = ?');
            $prevStmt->execute([$editId]);
            $uploadedImagePath = $prevStmt->fetchColumn() ?: null;
        }

        if (isset($_FILES['product_image']) && ($_FILES['product_image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $file = $_FILES['product_image'];
            if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > MAX_UPLOAD_BYTES) {
                $formErrors['product_image'] = 'Please upload a JPG, PNG or WebP image up to 2 MB';
            } else {
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime  = (string)$finfo->file($file['tmp_name']);
                if (!isset(ALLOWED_IMAGE_MIMES[$mime])) {
                    $formErrors['product_image'] = 'Please upload a JPG, PNG or WebP image up to 2 MB';
                } else {
                    $ext = ALLOWED_IMAGE_MIMES[$mime];
                    $uploadDir = __DIR__ . '/../uploads/products';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }
                    $filename = 'prod_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                    $targetPath = $uploadDir . '/' . $filename;
                    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                        $uploadedImagePath = 'uploads/products/' . $filename;
                    } else {
                        $formErrors['product_image'] = 'Could not save uploaded image. Please check folder permissions.';
                    }
                }
            }
        }

        if (empty($formErrors)) {
            if ($editId > 0) {
                $upd = $pdo->prepare(
                    "UPDATE products
                     SET category_id = ?, product_name = ?, description = ?, care_guide = ?,
                         price = ?, stock_qty = ?, icon_emoji = ?, image_path = ?, is_active = ?
                     WHERE product_id = ?"
                );
                $upd->execute([
                    (int)$formData['category_id'],
                    $formData['product_name'],
                    $formData['description'] !== '' ? $formData['description'] : null,
                    $formData['care_guide'] !== '' ? $formData['care_guide'] : null,
                    round((float)$formData['price'], 2),
                    (int)$formData['stock_qty'],
                    $formData['icon_emoji'],
                    $uploadedImagePath,
                    (int)$formData['is_active'],
                    $editId,
                ]);
                set_flash('success', 'Product updated.');
            } else {
                $ins = $pdo->prepare(
                    "INSERT INTO products
                     (category_id, product_name, description, care_guide, price, stock_qty, icon_emoji, image_path, is_active)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
                );
                $ins->execute([
                    (int)$formData['category_id'],
                    $formData['product_name'],
                    $formData['description'] !== '' ? $formData['description'] : null,
                    $formData['care_guide'] !== '' ? $formData['care_guide'] : null,
                    round((float)$formData['price'], 2),
                    (int)$formData['stock_qty'],
                    $formData['icon_emoji'],
                    $uploadedImagePath,
                    (int)$formData['is_active'],
                ]);
                set_flash('success', 'Product added.');
            }
            redirect('products.php');
        }
    }
}

// Search filter for admin product table
$search = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
$sql = "SELECT p.*, c.category_name,
               (SELECT COUNT(*) FROM order_items oi WHERE oi.product_id = p.product_id) AS order_ref_count
        FROM products p
        INNER JOIN categories c ON c.category_id = p.category_id";
$params = [];
if ($search !== '') {
    $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search) . '%';
    $sql .= " WHERE p.product_name LIKE ? OR c.category_name LIKE ?";
    $params[] = $like;
    $params[] = $like;
}
$sql .= " ORDER BY p.product_id ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

$pageTitle = 'Products & Stock Management';
$adminPage = 'products';
require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="flex-between">
  <div>
    <h1 style="margin:0">Products &amp; Stock</h1>
    <p class="muted" style="margin:.25rem 0 0">Add, edit, restock or deactivate products. Products used in orders are deactivated rather than deleted (BR10).</p>
  </div>
  <?php if (!$showForm): ?>
    <a class="btn" href="products.php?action=add">+ Add New Product</a>
  <?php endif; ?>
</div>

<?php if ($showForm): ?>
  <section class="card" style="margin-bottom:1.75rem" aria-labelledby="form-heading">
    <div class="flex-between">
      <h2 id="form-heading" style="margin:0"><?= !empty($formData['product_id']) ? 'Edit Product #' . (int)$formData['product_id'] : 'Add New Product' ?></h2>
      <a class="btn btn-outline btn-small" href="products.php">Cancel</a>
    </div>

    <?php if (!empty($formErrors)): ?>
      <div class="alert alert-error" role="alert">
        <strong>Please correct the errors below before saving the product.</strong>
      </div>
    <?php endif; ?>

    <form action="products.php<?= !empty($formData['product_id']) ? '?edit=' . (int)$formData['product_id'] : '?action=add' ?>" method="post" enctype="multipart/form-data" novalidate>
      <?= csrf_field() ?>
      <input type="hidden" name="post_action" value="save_product">
      <input type="hidden" name="product_id" value="<?= e($formData['product_id']) ?>">

      <div class="form-row">
        <div class="form-group">
          <label for="product_name">Product name <span class="req">*</span></label>
          <input id="product_name" name="product_name" type="text" value="<?= e($formData['product_name']) ?>" aria-invalid="<?= isset($formErrors['product_name']) ? 'true' : 'false' ?>" required>
          <?php if (isset($formErrors['product_name'])): ?>
            <p class="field-error" role="alert">⚠ <?= e($formErrors['product_name']) ?></p>
          <?php endif; ?>
        </div>

        <div class="form-group">
          <label for="category_id">Category <span class="req">*</span></label>
          <select id="category_id" name="category_id" aria-invalid="<?= isset($formErrors['category_id']) ? 'true' : 'false' ?>" required>
            <option value="">-- Select category --</option>
            <?php foreach ($categories as $c): ?>
              <option value="<?= (int)$c['category_id'] ?>" <?= (int)$formData['category_id'] === (int)$c['category_id'] ? 'selected' : '' ?>>
                <?= e($c['category_name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <?php if (isset($formErrors['category_id'])): ?>
            <p class="field-error" role="alert">⚠ <?= e($formErrors['category_id']) ?></p>
          <?php endif; ?>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="price">Price (LKR) <span class="req">*</span></label>
          <input id="price" name="price" type="number" step="0.01" min="1" value="<?= e($formData['price']) ?>" aria-invalid="<?= isset($formErrors['price']) ? 'true' : 'false' ?>" required>
          <?php if (isset($formErrors['price'])): ?>
            <p class="field-error" role="alert">⚠ <?= e($formErrors['price']) ?></p>
          <?php endif; ?>
        </div>

        <div class="form-group">
          <label for="stock_qty">Stock quantity <span class="req">*</span></label>
          <input id="stock_qty" name="stock_qty" type="number" min="0" step="1" value="<?= e($formData['stock_qty']) ?>" aria-invalid="<?= isset($formErrors['stock_qty']) ? 'true' : 'false' ?>" required>
          <?php if (isset($formErrors['stock_qty'])): ?>
            <p class="field-error" role="alert">⚠ <?= e($formErrors['stock_qty']) ?></p>
          <?php endif; ?>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="icon_emoji">Icon emoji</label>
          <input id="icon_emoji" name="icon_emoji" type="text" value="<?= e($formData['icon_emoji']) ?>" placeholder="🌱">
        </div>

        <div class="form-group">
          <label for="is_active">Shop visibility status</label>
          <select id="is_active" name="is_active">
            <option value="1" <?= (int)$formData['is_active'] === 1 ? 'selected' : '' ?>>Active (Visible in public catalogue)</option>
            <option value="0" <?= (int)$formData['is_active'] === 0 ? 'selected' : '' ?>>Inactive (Hidden from public catalogue)</option>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label for="product_image">Product image (optional – JPG, PNG or WebP up to 2 MB)</label>
        <input id="product_image" name="product_image" type="file" accept="image/jpeg,image/png,image/webp">
        <?php if (isset($formErrors['product_image'])): ?>
          <p class="field-error" role="alert">⚠ <?= e($formErrors['product_image']) ?></p>
        <?php endif; ?>
      </div>

      <div class="form-group">
        <label for="description">Product description</label>
        <textarea id="description" name="description" rows="2"><?= e($formData['description']) ?></textarea>
      </div>

      <div class="form-group">
        <label for="care_guide">Care / maintenance guide</label>
        <textarea id="care_guide" name="care_guide" rows="2"><?= e($formData['care_guide']) ?></textarea>
      </div>

      <button class="btn" type="submit"><?= !empty($formData['product_id']) ? 'Save Changes' : 'Save New Product' ?></button>
      <a class="btn btn-outline" href="products.php" style="margin-left:.5rem">Cancel</a>
    </form>
  </section>
<?php endif; ?>

<form action="products.php" method="get" class="inline-form" style="margin-bottom:1rem">
  <label class="visually-hidden" for="adm-q">Filter products</label>
  <input id="adm-q" name="q" type="search" value="<?= e($search) ?>" placeholder="Search by product or category..." style="width:280px">
  <button class="btn btn-outline btn-small" type="submit">Filter</button>
  <?php if ($search !== ''): ?>
    <a class="btn btn-outline btn-small" href="products.php">Reset</a>
  <?php endif; ?>
</form>

<div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Product</th>
        <th>Category</th>
        <th>Price</th>
        <th>Quick Stock Update</th>
        <th>Shop Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($products as $p): ?>
        <?php
          $pid = (int)$p['product_id'];
          $stock = (int)$p['stock_qty'];
          $badge = stock_badge($stock);
          $isActive = (int)$p['is_active'] === 1;
          $hasOrders = (int)$p['order_ref_count'] > 0;
        ?>
        <tr>
          <td>#<?= $pid ?></td>
          <td>
            <div class="cart-item-cell">
              <?php if (!empty($p['image_path'])): ?>
                <img class="admin-thumb" src="../<?= e($p['image_path']) ?>" alt="<?= e($p['product_name']) ?>">
              <?php else: ?>
                <span><?= e($p['icon_emoji']) ?></span>
              <?php endif; ?>
              <div>
                <strong><?= e($p['product_name']) ?></strong>
                <div style="margin-top:.15rem">
                  <span class="badge <?= e($badge['class']) ?>"><?= e($badge['label']) ?></span>
                  <?php if ($hasOrders): ?>
                    <span class="muted" style="font-size:.78rem">· Used in <?= (int)$p['order_ref_count'] ?> order(s)</span>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </td>
          <td><?= e($p['category_name']) ?></td>
          <td><?= e(format_lkr($p['price'])) ?></td>
          <td>
            <form class="inline-form" action="products.php" method="post">
              <?= csrf_field() ?>
              <input type="hidden" name="post_action" value="update_stock">
              <input type="hidden" name="product_id" value="<?= $pid ?>">
              <label class="visually-hidden" for="s<?= $pid ?>">Stock for <?= e($p['product_name']) ?></label>
              <input class="inline-input" id="s<?= $pid ?>" name="stock_qty" type="number" min="0" value="<?= $stock ?>">
              <button class="btn btn-small" type="submit">Update stock</button>
            </form>
          </td>
          <td>
            <?php if ($isActive): ?>
              <span class="badge badge-in">Active</span>
            <?php else: ?>
              <span class="badge badge-inactive">Inactive</span>
            <?php endif; ?>
          </td>
          <td>
            <a class="btn btn-outline btn-small" href="products.php?edit=<?= $pid ?>">Edit</a>
            <form action="products.php" method="post" style="display:inline">
              <?= csrf_field() ?>
              <input type="hidden" name="post_action" value="toggle_active">
              <input type="hidden" name="product_id" value="<?= $pid ?>">
              <input type="hidden" name="new_state" value="<?= $isActive ? '0' : '1' ?>">
              <button class="btn btn-outline btn-small" type="submit">
                <?= $isActive ? 'Set Inactive' : 'Set Active' ?>
              </button>
            </form>
            <form action="products.php" method="post" style="display:inline">
              <?= csrf_field() ?>
              <input type="hidden" name="post_action" value="delete_product">
              <input type="hidden" name="product_id" value="<?= $pid ?>">
              <button
                class="btn btn-danger btn-small"
                type="submit"
                data-confirm="Delete <?= e($p['product_name']) ?>? (If it appears in past orders, BR10 will block deletion.)"
              >Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
