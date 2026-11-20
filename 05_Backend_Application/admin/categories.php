<?php
/**
 * Roots & Leaves – Administrator Product Categories Management (UC09, FR19, BR11)
 * Unit 09: Web Design and Development (Task 3 – P6)
 * Student: M L Umaima (ID: col62825)
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_admin();

$pdo = get_pdo();
$catError = '';
$newName = '';
$newDesc = '';

function make_slug(string $text): string
{
    $slug = strtolower(trim($text));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?? '';
    return trim($slug, '-') ?: 'cat-' . bin2hex(random_bytes(2));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        set_flash('error', 'Your session expired. Please repeat the action.');
        redirect('categories.php');
    }

    $postAction = (string)($_POST['post_action'] ?? '');

    // 1. Add New Category (UC09 Step 3, A1, A2)
    if ($postAction === 'add_category') {
        $newName = trim((string)($_POST['category_name'] ?? ''));
        $newDesc = trim((string)($_POST['description'] ?? ''));

        if ($newName === '') {
            // UC09 A1: Empty name
            $catError = 'Please enter a category name.';
        } else {
            // UC09 A2: Duplicate name check
            $chk = $pdo->prepare('SELECT category_id FROM categories WHERE LOWER(category_name) = LOWER(?) LIMIT 1');
            $chk->execute([$newName]);
            if ($chk->fetch()) {
                $catError = 'A category with this name already exists.';
            } else {
                $slug = make_slug($newName);
                $ins = $pdo->prepare('INSERT INTO categories (category_name, slug, description) VALUES (?, ?, ?)');
                $ins->execute([$newName, $slug, $newDesc !== '' ? $newDesc : null]);
                set_flash('success', 'Category added.');
                redirect('categories.php');
            }
        }
    }

    // 2. Rename Category (UC09 Step 4, A1, A2)
    if ($postAction === 'rename_category') {
        $cid = isset($_POST['category_id']) && is_numeric($_POST['category_id']) ? (int)$_POST['category_id'] : 0;
        $updatedName = trim((string)($_POST['category_name'] ?? ''));

        if ($updatedName === '') {
            set_flash('error', 'Please enter a category name.');
            redirect('categories.php');
        }

        $chk = $pdo->prepare('SELECT category_id FROM categories WHERE LOWER(category_name) = LOWER(?) AND category_id <> ? LIMIT 1');
        $chk->execute([$updatedName, $cid]);
        if ($chk->fetch()) {
            set_flash('error', 'A category with this name already exists.');
            redirect('categories.php');
        }

        $upd = $pdo->prepare('UPDATE categories SET category_name = ?, slug = ? WHERE category_id = ?');
        $upd->execute([$updatedName, make_slug($updatedName), $cid]);
        set_flash('success', 'Category updated.');
        redirect('categories.php');
    }

    // 3. Delete Category with BR11 Guard (UC09 Step 5, UC09 A3)
    if ($postAction === 'delete_category') {
        $cid = isset($_POST['category_id']) && is_numeric($_POST['category_id']) ? (int)$_POST['category_id'] : 0;
        if ($cid > 0) {
            $cntStmt = $pdo->prepare('SELECT COUNT(*) FROM products WHERE category_id = ?');
            $cntStmt->execute([$cid]);
            $productCount = (int)$cntStmt->fetchColumn();

            if ($productCount > 0) {
                // UC09 A3 / BR11: Cannot delete a category that still contains products
                set_flash('error', 'Move or remove the ' . $productCount . ' products in this category before deleting it.');
                redirect('categories.php');
            }

            $del = $pdo->prepare('DELETE FROM categories WHERE category_id = ?');
            $del->execute([$cid]);
            set_flash('success', 'Category deleted.');
        }
        redirect('categories.php');
    }
}

$categories = $pdo->query(
    "SELECT c.*, COUNT(p.product_id) AS product_count
     FROM categories c
     LEFT JOIN products p ON p.category_id = c.category_id
     GROUP BY c.category_id
     ORDER BY c.category_id ASC"
)->fetchAll();

$pageTitle = 'Categories Management';
$adminPage = 'categories';
require_once __DIR__ . '/../includes/admin_header.php';
?>

<h1>Categories</h1>
<p class="muted">Organise products into groups for the customer catalogue filter (UC09).</p>

<form id="cat-form" class="card" action="categories.php" method="post" style="max-width:540px;margin-bottom:1.5rem" novalidate>
  <?= csrf_field() ?>
  <input type="hidden" name="post_action" value="add_category">
  <h2 style="margin-top:0">Add new category</h2>
  <div class="form-group">
    <label for="cat-name">Category name <span class="req">*</span></label>
    <input
      id="cat-name"
      name="category_name"
      type="text"
      value="<?= e($newName) ?>"
      placeholder="e.g. Organic Seeds"
      aria-invalid="<?= $catError !== '' ? 'true' : 'false' ?>"
      aria-describedby="cat-name-error"
      required
    >
    <?php if ($catError !== ''): ?>
      <p class="field-error" id="cat-name-error" role="alert">⚠ <?= e($catError) ?></p>
    <?php endif; ?>
  </div>
  <div class="form-group">
    <label for="cat-desc">Short description (optional)</label>
    <input id="cat-desc" name="description" type="text" value="<?= e($newDesc) ?>" placeholder="Brief summary of products in this category">
  </div>
  <button class="btn" type="submit">Add Category</button>
</form>

<div class="alert alert-info">
  <strong>Rule (BR11 / D-11):</strong> A category that still contains products cannot be deleted. Empty categories (0 products) can be deleted safely.
</div>

<div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Category Name (Inline Rename)</th>
        <th>Slug</th>
        <th>Products</th>
        <th>Delete Action</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($categories as $cat): ?>
        <?php
          $cid = (int)$cat['category_id'];
          $pCount = (int)$cat['product_count'];
        ?>
        <tr>
          <td>#<?= $cid ?></td>
          <td>
            <form class="inline-form" action="categories.php" method="post">
              <?= csrf_field() ?>
              <input type="hidden" name="post_action" value="rename_category">
              <input type="hidden" name="category_id" value="<?= $cid ?>">
              <label class="visually-hidden" for="cn<?= $cid ?>">Category name for #<?= $cid ?></label>
              <input id="cn<?= $cid ?>" name="category_name" type="text" value="<?= e($cat['category_name']) ?>" style="width:210px">
              <button class="btn btn-outline btn-small" type="submit">Save Name</button>
            </form>
          </td>
          <td><code><?= e($cat['slug']) ?></code></td>
          <td><strong><?= $pCount ?></strong> product(s)</td>
          <td>
            <form action="categories.php" method="post" style="display:inline">
              <?= csrf_field() ?>
              <input type="hidden" name="post_action" value="delete_category">
              <input type="hidden" name="category_id" value="<?= $cid ?>">
              <button
                class="btn btn-danger btn-small"
                type="submit"
                data-confirm="Delete category '<?= e($cat['category_name']) ?>'?"
              >Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
