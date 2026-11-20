<?php
/**
 * Roots & Leaves – PDO Database Connection Manager
 * Unit 09: Web Design and Development (Task 3 – P5/P6)
 * Student: M L Umaima (ID: col62825)
 *
 * Uses PDO with native prepared statements (ATTR_EMULATE_PREPARES = false)
 * to prevent SQL injection across all queries (NFR03).
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

function get_pdo(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    $portsToTry = array_values(array_unique([DB_PORT, DB_FALLBACK_PORT]));
    $lastException = null;

    foreach ($portsToTry as $port) {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            DB_HOST,
            $port,
            DB_NAME,
            DB_CHARSET
        );
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
            return $pdo;
        } catch (PDOException $e) {
            $lastException = $e;
        }
    }

    // Do not leak credentials or raw stack traces to end users (NFR03)
    http_response_code(503);
    error_log('Database connection failed: ' . ($lastException ? $lastException->getMessage() : 'Unknown error'));
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Database Unavailable – Roots &amp; Leaves</title>';
    echo '<style>body{font-family:Arial,sans-serif;background:#FAF7F0;color:#1F2A22;padding:2rem;max-width:680px;margin:2rem auto}';
    echo '.box{background:#fff;border-left:6px solid #B3261E;padding:1.5rem;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,.1)}code{background:#eee;padding:2px 5px;border-radius:4px}</style></head><body>';
    echo '<div class="box"><h1>Database Connection Unavailable</h1>';
    echo '<p>The application could not connect to the <code>' . htmlspecialchars(DB_NAME, ENT_QUOTES, 'UTF-8') . '</code> database.</p>';
    echo '<p><strong>Local XAMPP Checklist:</strong></p><ol>';
    echo '<li>Start <strong>MySQL</strong> in the XAMPP Control Panel (port <code>3306</code> or <code>3307</code>).</li>';
    echo '<li>Import <code>06_Database/roots_and_leaves.sql</code> via phpMyAdmin or the MySQL CLI.</li>';
    echo '</ol></div></body></html>';
    exit;
}
