<?php
/**
 * Roots & Leaves – Customer Account Registration with Server-Side Validation (UC01)
 * Unit 09: Web Design and Development (Task 3 – P6)
 * Student: M L Umaima (ID: col62825)
 *
 * Implements independent server-side validation (FR02), duplicate email detection (BR13),
 * password policy enforcement (BR12), and bcrypt hashing via password_hash() (FR03).
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    redirect('index.php');
}

$pdo = get_pdo();

$values = [
    'fullname' => '',
    'email'    => '',
    'phone'    => '',
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors['general'] = 'Your form session expired. Please submit the form again.';
    } else {
        $values['fullname'] = trim((string)($_POST['fullname'] ?? ''));
        $values['email']    = trim((string)($_POST['email'] ?? ''));
        $values['phone']    = trim((string)($_POST['phone'] ?? ''));
        $password           = (string)($_POST['password'] ?? '');
        $confirm            = (string)($_POST['confirm'] ?? '');

        // 1. Validate Full Name (UC01 A1)
        if ($values['fullname'] === '') {
            $errors['fullname'] = 'Please enter your full name';
        } elseif (mb_strlen($values['fullname']) < 2 || mb_strlen($values['fullname']) > 100) {
            $errors['fullname'] = 'Full name must be between 2 and 100 characters';
        } elseif (!preg_match("/^[A-Za-z][A-Za-z .'-]*$/", $values['fullname'])) {
            $errors['fullname'] = "Full name can only contain letters, spaces, . ' and -";
        }

        // 2. Validate Email Format & Uniqueness (UC01 A2, A6, BR13)
        if ($values['email'] === '') {
            $errors['email'] = 'Please enter your email address';
        } elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address, e.g. name@example.com';
        } else {
            $chk = $pdo->prepare('SELECT user_id FROM users WHERE LOWER(email) = LOWER(?) LIMIT 1');
            $chk->execute([$values['email']]);
            if ($chk->fetch()) {
                $errors['email'] = 'An account with this email already exists. Please log in instead.';
            }
        }

        // 3. Validate Sri Lankan 10-digit Phone Number (UC01 A5)
        if ($values['phone'] === '') {
            $errors['phone'] = 'Please enter your phone number';
        } elseif (!preg_match('/^0\d{9}$/', $values['phone'])) {
            $errors['phone'] = 'Enter a 10-digit phone number starting with 0, e.g. 0771234567';
        }

        // 4. Validate Password Rules (UC01 A3, BR12)
        if ($password === '') {
            $errors['password'] = 'Please enter a password';
        } else {
            $missingRules = validate_password_rules($password);
            if (!empty($missingRules)) {
                $errors['password'] = 'Password needs ' . implode(', ', $missingRules);
            }
        }

        // 5. Validate Password Confirmation Match (UC01 A4)
        if ($confirm === '') {
            $errors['confirm'] = 'Please confirm your password';
        } elseif ($password !== $confirm) {
            $errors['confirm'] = 'Passwords do not match';
        }

        // 6. Save customer account with bcrypt hash if all server-side checks pass (FR01, FR03)
        if (empty($errors)) {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $ins = $pdo->prepare(
                "INSERT INTO users (full_name, email, phone, password_hash, role)
                 VALUES (?, ?, ?, ?, 'customer')"
            );
            $ins->execute([
                $values['fullname'],
                strtolower($values['email']),
                $values['phone'],
                $hash,
            ]);

            set_flash('success', 'Your customer account has been created! Please log in below.');
            redirect('login.php');
        }
    }
}

$pageTitle = 'Create Customer Account';
$activePage = 'register';
require_once __DIR__ . '/includes/header.php';
?>

<div class="card form-card">
  <h1>Create your account</h1>
  <p class="muted">Register a customer account to place Cash on Delivery orders and track your order history.</p>

  <?php if (!empty($errors)): ?>
    <div id="error-summary" class="alert alert-error" role="alert">
      <strong>Please fix <?= count($errors) ?> problem<?= count($errors) > 1 ? 's' : '' ?> below:</strong>
      <?php if (isset($errors['general'])): ?>
        <div><?= e($errors['general']) ?></div>
      <?php endif; ?>
    </div>
  <?php endif; ?>

  <form id="register-form" action="register.php" method="post" novalidate>
    <?= csrf_field() ?>

    <div class="form-group">
      <label for="fullname">Full name <span class="req" aria-hidden="true">*</span></label>
      <input
        id="fullname"
        name="fullname"
        type="text"
        value="<?= e($values['fullname']) ?>"
        placeholder="e.g. Kamal Perera"
        autocomplete="name"
        aria-invalid="<?= isset($errors['fullname']) ? 'true' : 'false' ?>"
        aria-describedby="fullname-error"
        required
      >
      <?php if (isset($errors['fullname'])): ?>
        <p class="field-error" id="fullname-error" role="alert">⚠ <?= e($errors['fullname']) ?></p>
      <?php endif; ?>
    </div>

    <div class="form-group">
      <label for="email">Email address <span class="req" aria-hidden="true">*</span></label>
      <input
        id="email"
        name="email"
        type="email"
        value="<?= e($values['email']) ?>"
        placeholder="name@example.com"
        autocomplete="email"
        aria-invalid="<?= isset($errors['email']) ? 'true' : 'false' ?>"
        aria-describedby="email-error"
        required
      >
      <?php if (isset($errors['email'])): ?>
        <p class="field-error" id="email-error" role="alert">⚠ <?= e($errors['email']) ?></p>
      <?php endif; ?>
    </div>

    <div class="form-group">
      <label for="phone">Phone number <span class="req" aria-hidden="true">*</span></label>
      <input
        id="phone"
        name="phone"
        type="tel"
        value="<?= e($values['phone']) ?>"
        placeholder="0771234567"
        autocomplete="tel"
        aria-invalid="<?= isset($errors['phone']) ? 'true' : 'false' ?>"
        aria-describedby="phone-hint phone-error"
        required
      >
      <p class="hint" id="phone-hint">10 digits starting with 0</p>
      <?php if (isset($errors['phone'])): ?>
        <p class="field-error" id="phone-error" role="alert">⚠ <?= e($errors['phone']) ?></p>
      <?php endif; ?>
    </div>

    <div class="form-group">
      <label for="password">Password <span class="req" aria-hidden="true">*</span></label>
      <div class="password-wrap">
        <input
          id="password"
          name="password"
          type="password"
          autocomplete="new-password"
          aria-invalid="<?= isset($errors['password']) ? 'true' : 'false' ?>"
          aria-describedby="password-rules password-error"
          required
        >
        <button class="btn btn-outline btn-small" type="button" id="toggle-pw" aria-pressed="false">Show</button>
      </div>
      <ul class="rules" id="password-rules" aria-label="Password rules">
        <li data-rule="length"><span class="rule-icon">○</span> At least 8 characters</li>
        <li data-rule="letter"><span class="rule-icon">○</span> At least one letter</li>
        <li data-rule="number"><span class="rule-icon">○</span> At least one number</li>
      </ul>
      <?php if (isset($errors['password'])): ?>
        <p class="field-error" id="password-error" role="alert">⚠ <?= e($errors['password']) ?></p>
      <?php endif; ?>
    </div>

    <div class="form-group">
      <label for="confirm">Confirm password <span class="req" aria-hidden="true">*</span></label>
      <input
        id="confirm"
        name="confirm"
        type="password"
        autocomplete="new-password"
        aria-invalid="<?= isset($errors['confirm']) ? 'true' : 'false' ?>"
        aria-describedby="confirm-error"
        required
      >
      <?php if (isset($errors['confirm'])): ?>
        <p class="field-error" id="confirm-error" role="alert">⚠ <?= e($errors['confirm']) ?></p>
      <?php endif; ?>
    </div>

    <button class="btn" type="submit" style="width:100%">Create Customer Account</button>
  </form>

  <p style="margin-top:1rem">Already registered? <a href="login.php">Proceed to Login →</a></p>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
