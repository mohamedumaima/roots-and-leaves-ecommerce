<?php
/**
 * Roots & Leaves – Hosted Configuration (InfinityFree Shared Hosting)
 * Unit 09: Web Design and Development (Task 4 – Criterion P8)
 * Student: M L Umaima (ID: col62825)
 * Live URL: https://rootsandleaves.infinityfree.me
 */

declare(strict_types=1);

define('DB_HOST', 'sql308.infinityfree.com');
define('DB_PORT', '3306');
define('DB_FALLBACK_PORT', '3306');
define('DB_NAME', 'if0_43500062_roots');
define('DB_USER', 'if0_43500062');
define('DB_PASS', '********REDACTED********'); // Set on host only; redacted in evidence
define('DB_CHARSET', 'utf8mb4');

define('SITE_NAME', 'Roots & Leaves');
define('DELIVERY_FEE_LKR', 350.00);
define('LOW_STOCK_THRESHOLD', 5);
define('MAX_UPLOAD_BYTES', 2 * 1024 * 1024);
define('ALLOWED_IMAGE_MIMES', [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
]);
