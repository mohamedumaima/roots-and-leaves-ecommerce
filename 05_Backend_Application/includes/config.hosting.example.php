<?php
/**
 * Roots & Leaves – Free-Hosting Configuration Template (InfinityFree / Shared Hosting)
 * Unit 09: Web Design and Development (Task 4 – Criterion P8)
 * Student: M L Umaima (ID: col62825)
 *
 * DEPLOYMENT INSTRUCTIONS:
 * 1. Copy this file to includes/config.php on the hosted server (/htdocs/includes/config.php).
 * 2. Replace the placeholder values below with the MySQL details from your InfinityFree Control Panel.
 * 3. NEVER include your real hosting password in screenshots or submitted code archives.
 */

declare(strict_types=1);

define('DB_HOST', 'sqlXXX.infinityfree.com');      // Replace XXX with host panel value
define('DB_PORT', '3306');
define('DB_FALLBACK_PORT', '3306');
define('DB_NAME', 'if0_XXXXXXXX_roots');           // Replace with panel database name
define('DB_USER', 'if0_XXXXXXXX');                 // Replace with panel MySQL username
define('DB_PASS', 'REDACTED_SET_ON_HOST_ONLY');    // Set on server only; redact in evidence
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
