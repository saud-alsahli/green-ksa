<?php
require_once __DIR__ . '/includes/functions.php';
if (current_user()) redirect('survey.php');

$levels   = ['Level 1','Level 2','Level 3','Level 4','Level 5','Level 6','Level 7','Level 8','Postgraduate'];
$colleges = ['Computer and Information Sciences','Engineering','Sciences','Economics and Administrative Sciences','Sharia','Languages and Translation','Other'];
$interestList = db()->query('SELECT id, name FROM interests ORDER BY id')->fetchAll();
$old = ['full_name'=>'','username'=>'','email'=>'','dob'=>'','gender'=>'','level'=>'','college'=>'','city'=>'','interests'=>[]];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    /* ---- read input ---- */
    $old['full_name'] = trim($_POST['full_name'] ?? '');
    $old['username']  = trim($_POST['username'] ?? '');
    $old['email']     = trim($_POST['email'] ?? '');
    $old['dob']       = $_POST['dob'] ?? '';
    $old['gender']    = $_POST['gender'] ?? '';
    $old['level']     = $_POST['level'] ?? '';
    $old['college']   = $_POST['college'] ?? '';
    $old['city']      = trim($_POST['city'] ?? '');
    $old['interests'] = array_map('intval', $_POST['interests'] ?? []);
    $pw  = $_POST['password'] ?? '';
    $pw2 = $_POST['confirm_password'] ?? '';
    $cap = trim($_POST['captcha'] ?? '');

    /* ---- server-side validation: all mandatory fields ---- */
    if (!csrf_ok($_POST['csrf'] ?? null)) $errors['form'] = 'Security token expired. Please try again.';
    if (!preg_match('/^[\p{L}][\p{L}\s\'.-]{2,99}$/u', $old['full_name'])) $errors['full_name'] = 'Enter a valid full name (letters only, at least 3 characters).';
    if (!preg_match('/^[A-Za-z0-9_]{4,30}$/', $old['username'])) $errors['username'] = 'Username must be 4–30 letters, numbers or underscore.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid e-mail address.';
    $d = DateTime::createFromFormat('Y-m-d', $old['dob']);
    if (!$d || $d->format('Y-m-d') !== $old['dob']) $errors['dob'] = 'Date of birth is required.';
    elseif ($d > new DateTime()) $errors['dob'] = 'Date of birth cannot be in the future.';
    elseif ($d->diff(new DateTime())->y < 16) $errors['dob'] = 'You must be at least 16 years old.';
    if (!in_array($old['gender'], ['Male','Female'], true)) $errors['gender'] = 'Please select your gender.';
    if (!in_array($old['level'], $levels, true)) $errors['level'] = 'Please select your academic level.';
    if (!in_array($old['college'], $colleges, true)) $errors['college'] = 'Please select your college.';
    if (!preg_match('/^[\p{L}][\p{L}\s\'.-]+$/u', $old['city'])) $errors['city'] = 'Home city is required (letters only).';
    $validIds = array_column($interestList, 'id');
    $old['interests'] = array_values(array_intersect($old['interests'], $validIds));
    if (!$old['interests']) $errors['interests'] = 'Select at least one environmental interest.';
    if ($e1 = valid_password($pw)) $errors['password'] = $e1;
    if ($pw !== $pw2) $errors['confirm_password'] = 'Passwords do not match.';
    if (!isset($_SESSION['captcha']) || $cap !== $_SESSION['captcha']) $errors['captcha'] = 'CAPTCHA does not match. Try the new code.';

    /* ---- uniqueness ---- */
    if (!isset($errors['username'])) {
        $s = db()->prepare('SELECT 1 FROM users WHERE username = ?'); $s->execute([$old['username']]);
        if ($s->fetch()) $errors['username'] = 'This username is already taken.';
    }
    if (!isset($errors['email'])) {
        $s = db()->prepare('SELECT 1 FROM users WHERE email = ?'); $s->execute([$old['email']]);
        if ($s->fetch()) $errors['email'] = 'This e-mail is already registered. Please sign in.';
    }

    /* ---- save everything in the database ---- */
    if (!$errors) {
        $pdo = db(); $pdo->beginTransaction();
        try {
            $ins = $pdo->prepare('INSERT INTO users (full_name, username, email, date_of_birth, gender, academic_level, college, home_city, password_hash) VALUES (?,?,?,?,?,?,?,?,?)');
            $ins->execute([$old['full_name'], $old['username'], $old['email'], $old['dob'], $old['gender'], $old['level'], $old['college'], $old['city'], password_hash($pw, PASSWORD_DEFAULT)]);
            $uid = (int)$pdo->lastInsertId();
            $li = $pdo->prepare('INSERT INTO user_interests (user_id, interest_id) VALUES (?,?)');
            foreach ($old['interests'] as $iid) $li->execute([$uid, $iid]);
            $pdo->commit();
            unset($_SESSION['captcha']);
            flash('success', 'Registration successful! Your account has been saved. Please sign in.');
            redirect('login.php');
        } catch (Throwable $t) {
            $pdo->rollBack();
            $errors['form'] = 'Could not save your account. Please try again.';
        }
    }
}
$captcha = new_captcha();       // fresh random CAPTCHA on every page load
$pageTitle = 'Register'; $active = 'register'; $scripts = ['register.js'];
require __DIR__ . '/includes/header.php';
function err($k) { global $errors; return isset($errors[$k]) ? e($errors[$k]) : ''; }
function bad($k) { global $errors; return isset($errors[$k]) ? ' invalid' : ''; }
?>
<section class="form-card">
  <h1>Create your account</h1>
  <p class="intro">Join the community working for a greener Kingdom. Fields marked <span class="req">*</span> are required.</p>
  <?php if (isset($errors['form'])): ?><div class="alert alert-error"><?= err('form') ?></div><?php endif; ?>

  <form id="registerForm" method="post" action="register.php" novalidate>
    <?= csrf_field() ?>
    <div class="field"><label for="full_name">Name <span class="req">*</span></label>
      <input type="text" id="full_name" name="full_name" value="<?= e($old['full_name']) ?>" class="<?= bad('full_name') ?>" placeholder="Full name">
      <span class="msg" id="full_name-msg"><?= err('full_name') ?></span></div>

    <div class="two">
      <div class="field"><label for="username">Username <span class="req">*</span></label>
        <input type="text" id="username" name="username" value="<?= e($old['username']) ?>" class="<?= bad('username') ?>" autocomplete="username" placeholder="e.g. saud_445">
        <span class="msg" id="username-msg"><?= err('username') ?></span></div>
      <div class="field"><label for="email">E-mail <span class="req">*</span></label>
        <input type="email" id="email" name="email" value="<?= e($old['email']) ?>" class="<?= bad('email') ?>" placeholder="name@example.com">
        <span class="msg" id="email-msg"><?= err('email') ?></span></div>
    </div>

    <div class="two">
      <div class="field"><label for="dob">Date of Birth <span class="req">*</span></label>
        <input type="date" id="dob" name="dob" value="<?= e($old['dob']) ?>" class="<?= bad('dob') ?>">
        <span class="msg" id="dob-msg"><?= err('dob') ?></span></div>
      <fieldset class="field"><legend>Gender <span class="req">*</span></legend>
        <div class="options">
          <label><input type="radio" name="gender" value="Male" <?= $old['gender']==='Male'?'checked':'' ?>> Male</label>
          <label><input type="radio" name="gender" value="Female" <?= $old['gender']==='Female'?'checked':'' ?>> Female</label>
        </div><span class="msg" id="gender-msg"><?= err('gender') ?></span></fieldset>
    </div>

    <div class="two">
      <div class="field"><label for="level">Academic Level <span class="req">*</span></label>
        <select id="level" name="level" class="<?= bad('level') ?>"><option value="">-- Select level --</option>
          <?php foreach ($levels as $l): ?><option <?= $old['level']===$l?'selected':'' ?>><?= e($l) ?></option><?php endforeach; ?></select>
        <span class="msg" id="level-msg"><?= err('level') ?></span></div>
      <div class="field"><label for="college">College <span class="req">*</span></label>
        <select id="college" name="college" class="<?= bad('college') ?>"><option value="">-- Select college --</option>
          <?php foreach ($colleges as $c): ?><option <?= $old['college']===$c?'selected':'' ?>><?= e($c) ?></option><?php endforeach; ?></select>
        <span class="msg" id="college-msg"><?= err('college') ?></span></div>
    </div>

    <div class="field"><label for="city">Home City <span class="req">*</span></label>
      <input type="text" id="city" name="city" value="<?= e($old['city']) ?>" class="<?= bad('city') ?>" placeholder="e.g. Riyadh">
      <span class="msg" id="city-msg"><?= err('city') ?></span></div>

    <fieldset class="field"><legend>Environmental Interests (choose at least one) <span class="req">*</span></legend>
      <div class="options">
        <?php foreach ($interestList as $it): ?>
          <label><input type="checkbox" name="interests[]" value="<?= (int)$it['id'] ?>" <?= in_array((int)$it['id'], $old['interests'], true)?'checked':'' ?>> <?= e($it['name']) ?></label>
        <?php endforeach; ?>
      </div><span class="msg" id="interests-msg"><?= err('interests') ?></span></fieldset>

    <div class="field"><label for="password">Password <span class="req">*</span></label>
      <input type="password" id="password" name="password" autocomplete="new-password" class="<?= bad('password') ?>">
      <ul class="rules"><li id="rule-len">At least 8 characters</li><li id="rule-num">At least one number</li><li id="rule-upper">At least one uppercase letter</li></ul>
      <span class="msg" id="password-msg"><?= err('password') ?></span></div>

    <div class="field"><label for="confirm_password">Re-enter Password <span class="req">*</span></label>
      <input type="password" id="confirm_password" name="confirm_password" autocomplete="new-password" class="<?= bad('confirm_password') ?>">
      <span class="msg" id="confirm_password-msg"><?= err('confirm_password') ?></span></div>

    <div class="field"><label for="captcha">CAPTCHA <span class="req">*</span></label>
      <div class="captcha-row"><div class="captcha-box" id="captchaBox" data-code="<?= e($captcha) ?>"><?= e($captcha) ?></div>
        <a class="btn btn-light btn-sm" href="register.php">↻ New code</a></div>
      <input type="text" id="captcha" name="captcha" autocomplete="off" placeholder="Type the code shown above" class="<?= bad('captcha') ?>">
      <span class="msg" id="captcha-msg"><?= err('captcha') ?></span></div>

    <button type="submit" class="btn btn-primary btn-block" id="registerBtn">Register</button>
    <div class="alert alert-error" id="formStatus" style="display:none"></div>
  </form>
  <p class="form-foot">Already registered? <a href="login.php">Sign in</a></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
