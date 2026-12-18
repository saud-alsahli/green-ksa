<?php
require_once __DIR__ . '/includes/functions.php';
if (current_user()) redirect('survey.php');

$error = ''; $notRegistered = false; $username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!csrf_ok($_POST['csrf'] ?? null)) {
        $error = 'Security token expired. Please try again.';
    } elseif ($username === '' || $password === '') {
        $error = 'Username and password cannot be empty.';
    } else {
        $s = db()->prepare('SELECT id, full_name, password_hash FROM users WHERE username = ? OR email = ?');
        $s->execute([$username, $username]);
        $row = $s->fetch();
        if (!$row) {                                   // not in the database
            $notRegistered = true;
            $error = 'You are not registered yet. Please register first, then sign in again.';
        } elseif (!password_verify($password, $row['password_hash'])) {
            $error = 'Incorrect password. Please try again.';
        } else {                                       // registered user: welcome + survey page
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$row['id'];
            db()->prepare('UPDATE users SET last_login = NOW() WHERE id = ?')->execute([$row['id']]);
            flash('success', 'Welcome, ' . $row['full_name'] . '! You are signed in. Please take a moment to complete our survey.');
            redirect('survey.php');
        }
    }
}
$pageTitle = 'Sign In'; $active = 'login'; $scripts = ['login.js'];
require __DIR__ . '/includes/header.php';
?>
<section class="form-card" style="max-width:480px">
  <h1>Sign in</h1>
  <p class="intro">Welcome back! Enter your username and password.</p>
  <?php if ($error): ?>
    <div class="alert alert-error" role="alert"><?= e($error) ?>
      <?php if ($notRegistered): ?> <a href="register.php">Register now →</a><?php endif; ?></div>
  <?php endif; ?>
  <form id="loginForm" method="post" action="login.php" novalidate style="margin-top:16px">
    <?= csrf_field() ?>
    <div class="field"><label for="username">Username</label>
      <input type="text" id="username" name="username" value="<?= e($username) ?>" autocomplete="username">
      <span class="msg" id="username-msg"></span></div>
    <div class="field"><label for="password">Password</label>
      <input type="password" id="password" name="password" autocomplete="current-password">
      <span class="msg" id="password-msg"></span></div>
    <button type="submit" class="btn btn-primary btn-block" id="loginBtn">Sign In</button>
  </form>
  <p class="form-foot">New here? <a href="register.php">Create an account</a></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
