<?php
require_once __DIR__ . '/includes/helpers.php';

const MAX_ATTEMPTS = 5;     // ভুল পাসওয়ার্ডের সর্বোচ্চ চেষ্টা
const LOCK_SECONDS = 60;    // এরপর কতক্ষণ লক থাকবে
// ইউজার না পেলেও password_verify চালানো হয়, যাতে রেসপন্স টাইম দেখে ইমেইল আছে কি না বোঝা না যায়
const DUMMY_HASH = '$2y$10$AD6OK1KbB0oVYXIYEtUSg.6931hpWtsGdl6B2/6BNZzl4hqLzol7a';

if (current_user()) {
    redirect('dashboard.php');
}

$next   = (string) ($_POST['next'] ?? $_GET['next'] ?? '');
$errors = [];
$email  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    $email    = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');
    $lockLeft = max(0, (int) ($_SESSION['login_lock_until'] ?? 0) - time());

    if ($lockLeft > 0) {
        $errors[] = "Too many failed attempts. Please try again in {$lockLeft} seconds.";
    } else {
        $st = db()->prepare('SELECT id, password_hash FROM users WHERE email = ?');
        $st->execute([$email]);
        $row = $st->fetch();

        $ok = password_verify($password, $row['password_hash'] ?? DUMMY_HASH) && $row;

        if ($ok) {
            session_regenerate_id(true);       // session fixation প্রতিরোধ
            unset($_SESSION['login_fails'], $_SESSION['login_lock_until']);
            $_SESSION['user_id'] = (int) $row['id'];

            if (password_needs_rehash($row['password_hash'], PASSWORD_DEFAULT)) {
                $up = db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
                $up->execute([password_hash($password, PASSWORD_DEFAULT), $row['id']]);
            }
            flash('success', 'You are now logged in.');
            redirect(safe_next($next));
        }

        $_SESSION['login_fails'] = (int) ($_SESSION['login_fails'] ?? 0) + 1;
        if ($_SESSION['login_fails'] >= MAX_ATTEMPTS) {
            $_SESSION['login_lock_until'] = time() + LOCK_SECONDS;
            $_SESSION['login_fails']      = 0;
        }
        $errors[] = 'Invalid email or password.';
    }
}

$pageTitle = 'Log in';
require __DIR__ . '/includes/header.php';
?>

<section class="card narrow form-card">
  <h1>Welcome back</h1>
  <p class="muted">Log in to manage donor records.</p>

  <?php if ($errors): ?>
    <div class="alert error" role="alert">
      <ul><?php foreach ($errors as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul>
    </div>
  <?php endif; ?>

  <form method="post" action="login.php" class="stack">
    <?= csrf_field() ?>
    <input type="hidden" name="next" value="<?= e($next) ?>">

    <div class="field">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" required autocomplete="email" value="<?= e($email) ?>">
    </div>

    <div class="field">
      <label for="password">Password</label>
      <div class="input-group">
        <input type="password" id="password" name="password" required autocomplete="current-password">
        <button type="button" class="btn btn-outline btn-sm" data-toggle-password="password">Show</button>
      </div>
    </div>

    <button class="btn block" type="submit">Log in</button>
  </form>

  <p class="switch">New here? <a href="register.php">Create an account</a></p>

  <details class="demo">
    <summary>Demo accounts</summary>
    <p><strong>Admin:</strong> admin@example.com / admin123<br>
       <strong>User:</strong> demo@example.com / demo1234</p>
  </details>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
