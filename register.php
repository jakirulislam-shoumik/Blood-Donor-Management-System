<?php
require_once __DIR__ . '/includes/helpers.php';

if (current_user()) {
    redirect('dashboard.php');
}

$errors = [];
$name   = '';
$email  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    $name     = trim((string) ($_POST['name'] ?? ''));
    $email    = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');
    $confirm  = (string) ($_POST['password_confirm'] ?? '');

    $len = mb_strlen($name);
    if ($len < 2 || $len > 100) {
        $errors[] = 'Name must be between 2 and 100 characters.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters long.';
    } elseif (strlen($password) > 72) {
        $errors[] = 'Password must be at most 72 characters long.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if (!$errors) {
        $st = db()->prepare('SELECT id FROM users WHERE email = ?');
        $st->execute([$email]);
        if ($st->fetch()) {
            $errors[] = 'An account with this email already exists.';
        }
    }

    if (!$errors) {
        try {
            // পাসওয়ার্ড কখনোই plain text-এ সেভ হয় না; bcrypt হ্যাশ সেভ হয়
            $st = db()->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)');
            $st->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), 'user']);

            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) db()->lastInsertId();
            flash('success', 'Welcome to ' . config()['app_name'] . '! Your account has been created.');
            redirect('dashboard.php');
        } catch (PDOException $ex) {
            if ((string) $ex->getCode() === '23000') {   // একই সময়ে একই ইমেইল (UNIQUE violation)
                $errors[] = 'An account with this email already exists.';
            } else {
                throw $ex;
            }
        }
    }
}

$pageTitle = 'Create account';
require __DIR__ . '/includes/header.php';
?>

<section class="card narrow form-card">
  <h1>Create your account</h1>
  <p class="muted">Register to add and manage donor records.</p>

  <?php if ($errors): ?>
    <div class="alert error" role="alert">
      <ul><?php foreach ($errors as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul>
    </div>
  <?php endif; ?>

  <form method="post" action="register.php" class="stack">
    <?= csrf_field() ?>

    <div class="field">
      <label for="name">Full name</label>
      <input type="text" id="name" name="name" required minlength="2" maxlength="100" autocomplete="name" value="<?= e($name) ?>">
    </div>

    <div class="field">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" required maxlength="150" autocomplete="email" value="<?= e($email) ?>">
    </div>

    <div class="field">
      <label for="password">Password <span class="optional">(min. 8 characters)</span></label>
      <div class="input-group">
        <input type="password" id="password" name="password" required minlength="8" maxlength="72" autocomplete="new-password">
        <button type="button" class="btn btn-outline btn-sm" data-toggle-password="password">Show</button>
      </div>
    </div>

    <div class="field">
      <label for="password_confirm">Confirm password</label>
      <input type="password" id="password_confirm" name="password_confirm" required minlength="8" maxlength="72" autocomplete="new-password">
    </div>

    <button class="btn block" type="submit">Create account</button>
  </form>

  <p class="switch">Already registered? <a href="login.php">Log in</a></p>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
