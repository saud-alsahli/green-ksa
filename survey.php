<?php
require_once __DIR__ . '/includes/functions.php';
$user = require_login();

$topics    = ['Climate change','Recycling','Water conservation','Renewable energy','Wildlife protection'];
$practices = ['Reducing plastic','Saving electricity','Public transport / carpooling','Composting','Reusable bottles & bags'];
$errors = []; $done = false; $recs = [];
$old = ['topic'=>[], 'practice'=>[], 'recycle'=>'', 'awareness'=>'', 'more'=>'', 'rating'=>'', 'comment'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['topic']    = array_values(array_intersect($topics, (array)($_POST['topic'] ?? [])));
    $old['practice'] = array_values(array_intersect($practices, (array)($_POST['practice'] ?? [])));
    $old['recycle']  = $_POST['recycle'] ?? '';
    $old['awareness']= $_POST['awareness'] ?? '';
    $old['more']     = $_POST['more'] ?? '';
    $old['rating']   = $_POST['rating'] ?? '';
    $old['comment']  = trim($_POST['comment'] ?? '');

    if (!csrf_ok($_POST['csrf'] ?? null)) $errors['form'] = 'Security token expired. Please try again.';
    if (!$old['topic'] && !$old['practice']) $errors['selection'] = 'Select at least one environmental topic or sustainable practice.';
    if (!in_array($old['recycle'], ['Always','Sometimes','Rarely','Never'], true)) $errors['recycle'] = 'This question is required.';
    if (!in_array($old['awareness'], ['1','2','3','4','5'], true)) $errors['awareness'] = 'Please choose a rating.';
    if (!in_array($old['more'], ['Yes','No','Not sure'], true)) $errors['more'] = 'This question is required.';
    if (!in_array($old['rating'], ['1','2','3','4','5'], true)) $errors['rating'] = 'Please rate the website from 1 to 5 stars.';
    if ($old['comment'] === '') $errors['comment'] = 'Feedback cannot be empty.';
    elseif (mb_strlen($old['comment']) > 500) $errors['comment'] = 'Feedback is limited to 500 characters.';

    if (!$errors) {
        $pdo = db(); $pdo->beginTransaction();
        try {
            $pdo->prepare('INSERT INTO survey_responses (user_id, topics, practices, recycle_frequency, awareness_level, university_should_do_more) VALUES (?,?,?,?,?,?)')
                ->execute([$user['id'], implode(', ', $old['topic']), implode(', ', $old['practice']), $old['recycle'], (int)$old['awareness'], $old['more']]);
            $sid = (int)$pdo->lastInsertId();
            $pdo->prepare('INSERT INTO feedback (user_id, survey_id, rating, comment) VALUES (?,?,?,?)')
                ->execute([$user['id'], $sid, (int)$old['rating'], $old['comment']]);
            $pdo->commit();
            $done = true;
            $recs = recommend_for_user((int)$user['id'], 3);
        } catch (Throwable $t) { $pdo->rollBack(); $errors['form'] = 'Could not save your answers. Please try again.'; }
    }
}
function serr($k) { global $errors; return isset($errors[$k]) ? e($errors[$k]) : ''; }
$pageTitle = 'Environmental Awareness Survey'; $active = 'survey'; $scripts = ['survey.js'];
require __DIR__ . '/includes/header.php';
?>
<?php if ($done): ?>
<section class="form-card">
  <h1>🌱 Thank you, <?= e($user['full_name']) ?>!</h1>
  <p class="intro">Your survey answers, rating and comments were saved. Thank you for taking part in the Environmental Awareness Survey – your voice helps build a greener campus.</p>
  <div class="alert alert-success">Saved: <?= str_repeat('★', (int)$old['rating']) ?> (<?= (int)$old['rating'] ?>/5) and your comment.</div>
  <?php if ($recs): ?>
    <h2 class="section-title" style="font-size:1.25rem">🤖 Recommended for you</h2>
    <?php foreach ($recs as $r): ?>
      <div class="card rec"><span class="match"><?= (int)$r['match'] ?>% match</span><strong><?= e($r['icon'] . ' ' . $r['title']) ?></strong><p><?= e($r['summary']) ?></p></div>
    <?php endforeach; ?>
  <?php endif; ?>
  <p style="margin-top:18px"><a class="btn btn-primary" href="feedback.php">See all feedback</a> <a class="btn btn-light" href="survey.php">Submit another response</a></p>
</section>
<?php else: ?>
<section class="form-card">
  <h1>Environmental Awareness Survey</h1>
  <p class="intro">Hello <strong><?= e($user['full_name']) ?></strong>! Tell us what matters to you. Questions marked <span class="req">*</span> are required.</p>
  <?php if (isset($errors['form'])): ?><div class="alert alert-error"><?= serr('form') ?></div><?php endif; ?>
  <form id="surveyForm" method="post" action="survey.php" novalidate>
    <?= csrf_field() ?>
    <fieldset><legend class="group-title">1. Environmental topics you care about <span class="req">*</span></legend>
      <div class="options"><?php foreach ($topics as $t): ?><label><input type="checkbox" name="topic[]" value="<?= e($t) ?>" <?= in_array($t,$old['topic'],true)?'checked':'' ?>> <?= e($t) ?></label><?php endforeach; ?></div></fieldset>
    <fieldset><legend class="group-title">2. Sustainable practices you follow <span class="req">*</span></legend>
      <div class="options"><?php foreach ($practices as $t): ?><label><input type="checkbox" name="practice[]" value="<?= e($t) ?>" <?= in_array($t,$old['practice'],true)?'checked':'' ?>> <?= e($t) ?></label><?php endforeach; ?></div>
      <div class="summary" id="selectionSummary">Nothing selected yet.</div>
      <span class="msg" id="selection-msg"><?= serr('selection') ?></span></fieldset>

    <fieldset><legend class="group-title">3. How often do you recycle? <span class="req">*</span></legend>
      <div class="options"><?php foreach (['Always','Sometimes','Rarely','Never'] as $o): ?><label><input type="radio" name="recycle" value="<?= $o ?>" <?= $old['recycle']===$o?'checked':'' ?>> <?= $o ?></label><?php endforeach; ?></div>
      <span class="msg" id="recycle-msg"><?= serr('recycle') ?></span></fieldset>

    <div class="field"><label for="awareness" class="group-title">4. Rate your environmental awareness <span class="req">*</span></label>
      <select id="awareness" name="awareness"><option value="">-- Select a rating --</option>
        <?php foreach (['1'=>'1 – Very low','2'=>'2 – Low','3'=>'3 – Medium','4'=>'4 – High','5'=>'5 – Very high'] as $v=>$l): ?><option value="<?= $v ?>" <?= $old['awareness']===(string)$v?'selected':'' ?>><?= $l ?></option><?php endforeach; ?></select>
      <span class="msg" id="awareness-msg"><?= serr('awareness') ?></span></div>

    <fieldset><legend class="group-title">5. Should the university do more for the environment? <span class="req">*</span></legend>
      <div class="options"><?php foreach (['Yes','No','Not sure'] as $o): ?><label><input type="radio" name="more" value="<?= $o ?>" <?= $old['more']===$o?'checked':'' ?>> <?= $o ?></label><?php endforeach; ?></div>
      <span class="msg" id="more-msg"><?= serr('more') ?></span></fieldset>

    <fieldset><legend class="group-title">6. Rate this website <span class="req">*</span></legend>
      <div class="star-input" id="starInput">
        <?php for ($i = 5; $i >= 1; $i--): ?>
          <input type="radio" id="star<?= $i ?>" name="rating" value="<?= $i ?>" <?= $old['rating']===(string)$i?'checked':'' ?>><label for="star<?= $i ?>" title="<?= $i ?> star<?= $i>1?'s':'' ?>">★</label>
        <?php endfor; ?>
      </div>
      <span class="msg" id="rating-msg"><?= serr('rating') ?></span></fieldset>

    <div class="field"><label for="comment" class="group-title">7. Your comments / feedback <span class="req">*</span></label>
      <textarea id="comment" name="comment" rows="4" maxlength="500" placeholder="Share your ideas for a greener campus…"><?= e($old['comment']) ?></textarea>
      <div class="counter" id="commentCounter"><?= mb_strlen($old['comment']) ?> / 500 characters</div>
      <span class="msg" id="comment-msg"><?= serr('comment') ?></span></div>

    <button type="submit" class="btn btn-primary btn-block" id="submitBtn">Submit Survey</button>
    <div class="alert alert-error" id="formStatus" style="display:none"></div>
  </form>
</section>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
