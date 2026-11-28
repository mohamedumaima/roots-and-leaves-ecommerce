<?php
/**
 * Roots & Leaves – Shared Administrator Portal Header & Role Guard
 * Unit 09: Web Design and Development (Task 3 – P6)
 * Student: M L Umaima (ID: col62825)
 */

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

// Enforce server-side administrator authorisation on every admin page (BR03, FR06)
require_admin();

$user = current_user();
$adminPage = $adminPage ?? '';
$flashes = get_flashes();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle ?? 'Admin Portal') ?> – Admin – <?= e(SITE_NAME) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&amp;family=Poppins:wght@600;700&amp;display=swap" rel="stylesheet">
  <link rel="icon" type="image/png" href="../images/logo.png">
  <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
  <a class="skip-link" href="#main">Skip to main content</a>
  <div class="admin-layout">
    <nav class="admin-sidebar" aria-label="Administrator navigation">
      <a class="brand" href="dashboard.php">
        <img class="brand-logo" src="../images/logo.png" alt="Roots &amp; Leaves logo">
        <span>Roots &amp; Leaves<br><small>ADMIN PORTAL</small></span>
      </a>
      <a class="nav-item" href="dashboard.php"<?= $adminPage === 'dashboard' ? ' aria-current="page"' : '' ?>>Dashboard</a>
      <a class="nav-item" href="products.php"<?= $adminPage === 'products' ? ' aria-current="page"' : '' ?>>Products &amp; Stock</a>
      <a class="nav-item" href="categories.php"<?= $adminPage === 'categories' ? ' aria-current="page"' : '' ?>>Categories</a>
      <a class="nav-item" href="orders.php"<?= $adminPage === 'orders' ? ' aria-current="page"' : '' ?>>Orders &amp; Status</a>
      <a class="nav-item" href="../index.php">View Public Shop ↗</a>
      <div class="admin-user-box">
        <small>Signed in as:</small><br>
        <strong><?= e($user['full_name'] ?? 'Admin') ?></strong>
        <div style="margin-top:.6rem">
          <a class="btn btn-outline btn-small" href="../logout.php" style="width:100%">Log out</a>
        </div>
      </div>
    </nav>
    <main class="admin-main" id="main" tabindex="-1">
      <?php foreach ($flashes as $f): ?>
        <div class="alert alert-<?= e($f['type']) ?>" role="status">
          <?= e($f['message']) ?>
        </div>
      <?php endforeach; ?>
