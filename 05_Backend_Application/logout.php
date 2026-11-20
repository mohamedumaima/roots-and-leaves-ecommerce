<?php
/**
 * Roots & Leaves – User Logout (UC02)
 * Unit 09: Web Design and Development (Task 3 – P6)
 * Student: M L Umaima (ID: col62825)
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

// Remove user authentication data and regenerate session ID (UC02 Log out steps 2-3)
unset($_SESSION['user'], $_SESSION['return_after_login']);
session_regenerate_id(true);

set_flash('info', 'You have been logged out.');
redirect('index.php');
