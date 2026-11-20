<?php
/**
 * Roots & Leaves – Shared Server-Side Functions, Security & Business Rules
 * Unit 09: Web Design and Development (Task 3 – P6)
 * Student: M L Umaima (ID: col62825)
 */

declare(strict_types=1);

require_once __DIR__ . '/db.php';

// 1. Secure session initialisation (NFR03)
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/**
 * Safe HTML output escaping helper to prevent Cross-Site Scripting (XSS) (NFR03).
 */
function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Determine relative prefix ('../' when inside /admin/, '' when in root).
 */
function base_prefix(): string
{
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    return str_contains($script, '/admin/') ? '../' : '';
}

/**
 * Generate or return the current session CSRF token.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Render a hidden CSRF input field for POST forms.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/**
 * Verify the submitted CSRF token on POST requests.
 */
function verify_csrf(): bool
{
    $submitted = $_POST['csrf_token'] ?? '';
    return is_string($submitted) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $submitted);
}

/**
 * Store a one-time flash feedback message in the session (NFR04).
 */
function set_flash(string $type, string $message): void
{
    $_SESSION['flashes'][] = ['type' => $type, 'message' => $message];
}

/**
 * Retrieve and clear queued flash messages.
 */
function get_flashes(): array
{
    $flashes = $_SESSION['flashes'] ?? [];
    unset($_SESSION['flashes']);
    return $flashes;
}

/**
 * Redirect to a target URL and terminate script execution.
 */
function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

// ============================================================================
// 2. AUTHENTICATION & ROLE-BASED ACCESS CONTROL (UC02, FR04, FR05, FR06, BR02, BR03)
// ============================================================================

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return !empty($_SESSION['user']['user_id']);
}

function is_admin(): bool
{
    return is_logged_in() && ($_SESSION['user']['role'] ?? '') === 'admin';
}

/**
 * Require an authenticated user session (UC02 A3, BR02).
 * Preserves the guest cart across login (BR04) and returns the user to $returnUrl.
 */
function require_login(string $returnUrl = ''): void
{
    if (!is_logged_in()) {
        if ($returnUrl !== '') {
            $_SESSION['return_after_login'] = $returnUrl;
        }
        set_flash('warning', 'Please log in to continue.');
        redirect(base_prefix() . 'login.php');
    }
}

/**
 * Enforce administrator authorisation on all /admin/ pages (UC02 A4, FR06, BR03).
 * - Guests are redirected to login.php.
 * - Logged-in customers receive HTTP 403 Forbidden with an explicit permission error.
 */
function require_admin(): void
{
    if (!is_logged_in()) {
        $_SESSION['return_after_login'] = 'admin/dashboard.php';
        set_flash('warning', 'Please log in with an administrator account to continue.');
        redirect(base_prefix() . 'login.php');
    }
    if (!is_admin()) {
        http_response_code(403);
        $pageTitle = 'Access Denied';
        require_once __DIR__ . '/header.php';
        echo '<div class="card empty-state" role="alert">';
        echo '<div class="icon" aria-hidden="true">🔒</div>';
        echo '<h1>Access Denied (HTTP 403)</h1>';
        echo '<p><strong>You do not have permission to view this page.</strong> Administrator authorisation is required (BR03 / FR06).</p>';
        echo '<p><a class="btn" href="' . e(base_prefix() . 'index.php') . '">Return to Public Shop</a></p>';
        echo '</div>';
        require_once __DIR__ . '/footer.php';
        exit;
    }
}

// ============================================================================
// 3. FORMATTING & BUSINESS RULES (BR06, BR09, BR12, BR14)
// ============================================================================

function format_lkr(float|int|string $amount): string
{
    return 'LKR ' . number_format((float)$amount, 2);
}

/**
 * BR14 Stock availability classification:
 * - > 5: In stock
 * - 1..5: Low stock (n left)
 * - <= 0: Out of stock
 */
function stock_badge(int $stock): array
{
    if ($stock <= 0) {
        return ['label' => 'Out of stock', 'class' => 'badge-out'];
    }
    if ($stock <= LOW_STOCK_THRESHOLD) {
        return ['label' => 'Low stock (' . $stock . ' left)', 'class' => 'badge-low'];
    }
    return ['label' => 'In stock', 'class' => 'badge-in'];
}

/**
 * BR12 Server-Side Password Validation:
 * At least 8 characters, at least one letter, and at least one number.
 * Returns an array of missing requirements (empty array if valid).
 */
function validate_password_rules(string $password): array
{
    $missing = [];
    if (strlen($password) < 8) {
        $missing[] = 'at least 8 characters';
    }
    if (!preg_match('/[A-Za-z]/', $password)) {
        $missing[] = 'at least one letter';
    }
    if (!preg_match('/\d/', $password)) {
        $missing[] = 'at least one number';
    }
    return $missing;
}

/**
 * BR09 Order Status Lifecycle Rules:
 * Pending -> Processing -> Dispatched -> Delivered
 * Cancelled is permitted ONLY from Pending or Processing.
 */
function allowed_order_transitions(string $currentStatus): array
{
    return match ($currentStatus) {
        'Pending'    => ['Pending', 'Processing', 'Cancelled'],
        'Processing' => ['Processing', 'Dispatched', 'Cancelled'],
        'Dispatched' => ['Dispatched', 'Delivered'],
        'Delivered'  => ['Delivered'],
        'Cancelled'  => ['Cancelled'],
        default      => [$currentStatus],
    };
}

function can_transition_order(string $fromStatus, string $toStatus): bool
{
    return in_array($toStatus, allowed_order_transitions($fromStatus), true);
}

// ============================================================================
// 4. SESSION SHOPPING CART MANAGEMENT (UC05, BR04, BR06, BR07)
// ============================================================================

/**
 * Return raw cart map: [ product_id (int) => quantity (int) ]
 */
function get_cart(): array
{
    if (!isset($_SESSION['rl_cart']) || !is_array($_SESSION['rl_cart'])) {
        $_SESSION['rl_cart'] = [];
    }
    return $_SESSION['rl_cart'];
}

function save_cart(array $cart): void
{
    $clean = [];
    foreach ($cart as $pid => $qty) {
        $pid = (int)$pid;
        $qty = (int)$qty;
        if ($pid > 0 && $qty > 0) {
            $clean[$pid] = $qty;
        }
    }
    $_SESSION['rl_cart'] = $clean;
}

function clear_cart(): void
{
    $_SESSION['rl_cart'] = [];
}

function cart_total_items(): int
{
    return array_sum(get_cart());
}

/**
 * Load enriched cart items from the database and verify live stock & active status (UC05 A4, FR12).
 */
function load_cart_details(PDO $pdo): array
{
    $rawCart = get_cart();
    if (empty($rawCart)) {
        return [
            'items'        => [],
            'subtotal'     => 0.0,
            'delivery_fee' => 0.0,
            'grand_total'  => 0.0,
            'has_issues'   => false,
            'issue_notes'  => [],
        ];
    }

    $ids = array_keys($rawCart);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare(
        "SELECT p.*, c.category_name
         FROM products p
         INNER JOIN categories c ON c.category_id = p.category_id
         WHERE p.product_id IN ($placeholders)"
    );
    $stmt->execute($ids);
    $rowsById = [];
    foreach ($stmt->fetchAll() as $row) {
        $rowsById[(int)$row['product_id']] = $row;
    }

    $items = [];
    $subtotal = 0.0;
    $hasIssues = false;
    $issueNotes = [];

    foreach ($rawCart as $pid => $qty) {
        $pid = (int)$pid;
        $qty = (int)$qty;
        if (!isset($rowsById[$pid])) {
            $hasIssues = true;
            $issueNotes[] = "Product #$pid is no longer available and should be removed.";
            continue;
        }
        $p = $rowsById[$pid];
        $stock = (int)$p['stock_qty'];
        $active = (int)$p['is_active'] === 1;
        $unitPrice = (float)$p['price'];
        $lineTotal = $unitPrice * $qty;

        $itemIssue = '';
        if (!$active) {
            $hasIssues = true;
            $itemIssue = 'This product has been discontinued/deactivated. Please remove it before checkout.';
            $issueNotes[] = $p['product_name'] . ' is no longer active.';
        } elseif ($stock <= 0) {
            $hasIssues = true;
            $itemIssue = 'This product is now out of stock. Please remove it before checkout.';
            $issueNotes[] = $p['product_name'] . ' is out of stock.';
        } elseif ($qty > $stock) {
            $hasIssues = true;
            $itemIssue = 'Only ' . $stock . ' available in stock. Please reduce quantity to ' . $stock . '.';
            $issueNotes[] = 'Only ' . $stock . ' units of ' . $p['product_name'] . ' remain in stock.';
        }

        $subtotal += $lineTotal;
        $items[] = [
            'product_id'    => $pid,
            'product_name'  => $p['product_name'],
            'category_name' => $p['category_name'],
            'icon_emoji'    => $p['icon_emoji'],
            'image_path'    => $p['image_path'],
            'unit_price'    => $unitPrice,
            'quantity'      => $qty,
            'stock_qty'     => $stock,
            'is_active'     => $active,
            'line_total'    => $lineTotal,
            'issue'         => $itemIssue,
        ];
    }

    $deliveryFee = !empty($items) ? DELIVERY_FEE_LKR : 0.0;
    return [
        'items'        => $items,
        'subtotal'     => $subtotal,
        'delivery_fee' => $deliveryFee,
        'grand_total'  => $subtotal + $deliveryFee,
        'has_issues'   => $hasIssues,
        'issue_notes'  => $issueNotes,
    ];
}
