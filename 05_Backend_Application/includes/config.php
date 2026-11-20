<?php
/**
 * Roots & Leaves – Application Configuration
 * Unit 09: Web Design and Development (Task 3 – P5/P6)
 * Student: M L Umaima (ID: col62825)
 *
 * NOTE: Keep real production passwords out of version control and report screenshots.
 * For free-hosting deployment (Task 4 – P8), see config.hosting.example.php.
 */

declare(strict_types=1);

// Database connection settings (Local XAMPP defaults)
define('DB_HOST', getenv('RL_DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('RL_DB_PORT') ?: '3306');
define('DB_FALLBACK_PORT', '3307'); // Automatic fallback if Windows MySQL84 occupies 3306
define('DB_NAME', getenv('RL_DB_NAME') ?: 'roots_and_leaves');
define('DB_USER', getenv('RL_DB_USER') ?: 'root');
define('DB_PASS', getenv('RL_DB_PASS') !== false ? getenv('RL_DB_PASS') : '');
define('DB_CHARSET', 'utf8mb4');

// Business rule constants (from DECISIONS.md & P1_Use_Case_Specifications.md)
define('SITE_NAME', 'Roots & Leaves');
define('DELIVERY_FEE_LKR', 350.00);          // BR06 / D-13: Flat islandwide COD delivery charge
define('LOW_STOCK_THRESHOLD', 5);            // BR14: Stock 1..5 = Low stock, >5 = In stock, 0 = Out of stock
define('MAX_UPLOAD_BYTES', 2 * 1024 * 1024); // UC08 A2: 2 MB image upload limit
define('ALLOWED_IMAGE_MIMES', [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
]);
