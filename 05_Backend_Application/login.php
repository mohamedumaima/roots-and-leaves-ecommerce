<?php
/**
 * Roots & Leaves – User Login & Session Establishment (UC02)
 * Unit 09: Web Design and Development (Task 3 – P6)
 * Student: M L Umaima (ID: col62825)
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    redirect(is_admin() ? 'admin/dashboard.php' : 'index.php');
}

$pdo = get_pdo();
$email = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Your login session expired. Please try again.';
    } else {
        $email    = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            // UC02 A1: Empty fields
            $error = 'Please enter your email and password.';
        } else {
            $stmt = $pdo->prepare(
                "SELECT user_id, full_name, email, phone, password_hash, role
                 FROM users
                 WHERE LOWER(email) = LOWER(?)
                 LIMIT 1"
            );
            $stmt->execute([$email]);
            $account = $stmt->fetch();

            // Verify password hash; use identical generic message on failure (UC02 A2, NFR03)
            if (!$account || !password_verify($password, $account['password_hash'])) {
                $error = 'Email or password is incorrect.';
            } else {
                // Regenerate session ID upon authentication to prevent session fixation (NFR03)
                // Note: $_SESSION['rl_cart'] is preserved automatically (BR04)
                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'user_id'   => (int)$account['user_id'],
                    'full_name' => $account['full_name'],
                    'email'     => $account['email'],
                    'phone'     => $account['phone'],
                    'role'      => $account['role'],
                ];

                set_flash('success', 'Welcome back, ' . $account['full_name'] . '!');

                // Role-based routing (FR05, UC02 Step 6)
                if ($account['role'] === 'admin') {
                    unset($_SESSION['return_after_login']);
                    redirect('admin/dashboard.php');
                }

                $returnTo = $_SESSION['return_after_login'] ?? '';
                unset($_SESSION['return_after_login']);
                if ($returnTo !== '' && !str_contains($returnTo, '://') && !str_starts_with($returnTo, '//')) {
                    redirect($returnTo);
                }
                redirect('index.php');
            }
        }
    }
}

$pageTitle = 'Log In';
$activePage = 'login';
require_once __DIR__ . '/includes/header.php';
?>

<div class="card form-card">
  <h1>Log in</h1>
  <p class="muted">Log in with your customer account to place Cash on Delivery orders, or sign in as a store administrator.</p>

  <div class="alert alert-info">
    <strong>Demo accounts (seeded in SQL):</strong><br>
    • Customer: <code>customer@demo.lk</code> / <code>Demo1234</code><br>
    • Administrator: <code>admin@demo.lk</code> / <code>Admin1234</code>
  </div>

  <?php if ($error !== ''): ?>
    <div id="login-error" class="alert alert-error" role="alert">
      ⚠ <?= e($error) ?>
    </div>
  <?php endif; ?>

  <form id="login-form" action="login.php" method="post" novalidate>
    <?= csrf_field() ?>
    <div class="form-group">
      <label for="email">Email address <span class="req" aria-hidden="true">*</span></label>
      <input
        id="email"
        name="email"
        type="email"
        value="<?= e($email) ?>"
        autocomplete="email"
        aria-invalid="<?= $error !== '' ? 'true' : 'false' ?>"
        required
      >
    </div>
    <div class="form-group">
      <label for="password">Password <span class="req" aria-hidden="true">*</span></label>
      <input
        id="password"
        name="password"
        type="password"
        autocomplete="current-password"
        aria-invalid="<?= $error !== '' ? 'true' : 'false' ?>"
        required
      >
    </div>
    <button class="btn" type="submit" style="width:100%">Log In to Roots &amp; Leaves</button>
  </form>

  <p style="margin-top:1rem">New here? <a href="register.php">Create a customer account →</a></p>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
