<?php
/**
 * Roots & Leaves – Shared Customer / Public Page Header
 * Unit 09: Web Design and Development (Task 3 – P6)
 * Student: M L Umaima (ID: col62825)
 */

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

$prefix = base_prefix();
$user = current_user();
$cartCount = cart_total_items();
$activePage = $activePage ?? '';
$searchQuery = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
$flashes = get_flashes();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle ?? 'Roots & Leaves') ?> – <?= e(SITE_NAME) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&amp;family=Poppins:wght@600;700&amp;display=swap" rel="stylesheet">
  <link rel="icon" type="image/png" href="<?= e($prefix) ?>images/logo.png">
  <link rel="stylesheet" href="<?= e($prefix) ?>css/styles.css">
</head>
<body>
  <a class="skip-link" href="#main">Skip to main content</a>
  <header class="site-header">
    <div class="container header-top">
      <a class="logo" href="<?= e($prefix) ?>index.php" aria-label="Roots and Leaves home">
        <img class="logo-img" src="<?= e($prefix) ?>images/logo.png" alt="Roots &amp; Leaves logo">
        Roots <span>&amp;</span> Leaves
      </a>
      <form class="search-form" role="search" action="<?= e($prefix) ?>catalogue.php" method="get">
        <label class="visually-hidden" for="hdr-q">Search products</label>
        <input id="hdr-q" name="q" type="search" value="<?= e($searchQuery) ?>" placeholder="Search plants, seedlings, tools..." />
        <button type="submit">Go</button>
      </form>
      <div class="user-links">
        <?php if ($user): ?>
          <?php if (($user['role'] ?? '') === 'admin'): ?>
            <a href="<?= e($prefix) ?>admin/dashboard.php">Admin Dashboard</a>
          <?php else: ?>
            <a href="<?= e($prefix) ?>orders.php"<?= $activePage === 'orders' ? ' aria-current="page"' : '' ?>>My Orders</a>
          <?php endif; ?>
          <span class="user-greeting">Hi, <?= e($user['full_name']) ?></span>
          <a href="<?= e($prefix) ?>logout.php">Log out</a>
        <?php else: ?>
          <a href="<?= e($prefix) ?>login.php"<?= $activePage === 'login' ? ' aria-current="page"' : '' ?>>Login</a>
          <a href="<?= e($prefix) ?>register.php"<?= $activePage === 'register' ? ' aria-current="page"' : '' ?>>Register</a>
        <?php endif; ?>
        <a href="<?= e($prefix) ?>cart.php" class="cart-pill" aria-label="Shopping cart">
          🛒 Cart (<span><?= (int)$cartCount ?></span>)
        </a>
      </div>
    </div>
    <nav class="nav-bar" aria-label="Main navigation">
      <div class="container">
        <button class="menu-toggle" id="menu-toggle" type="button" aria-expanded="false" aria-controls="main-nav">☰ Menu</button>
        <ul id="main-nav">
          <li><a href="<?= e($prefix) ?>index.php"<?= $activePage === 'home' ? ' aria-current="page"' : '' ?>>Home</a></li>
          <li><a href="<?= e($prefix) ?>catalogue.php"<?= $activePage === 'catalogue' ? ' aria-current="page"' : '' ?>>Shop All</a></li>
          <li><a href="<?= e($prefix) ?>catalogue.php?category=indoor">Indoor Plants</a></li>
          <li><a href="<?= e($prefix) ?>catalogue.php?category=seedlings">Seedlings</a></li>
          <li><a href="<?= e($prefix) ?>catalogue.php?category=tools">Gardening Tools</a></li>
          <li><a href="<?= e($prefix) ?>catalogue.php?category=watering">Watering Kits</a></li>
          <li><a href="<?= e($prefix) ?>cart.php"<?= $activePage === 'cart' ? ' aria-current="page"' : '' ?>>Cart</a></li>
        </ul>
      </div>
    </nav>
  </header>
  <main id="main" class="container" tabindex="-1">
    <?php foreach ($flashes as $f): ?>
      <div class="alert alert-<?= e($f['type']) ?>" role="status">
        <?= e($f['message']) ?>
      </div>
    <?php endforeach; ?>
