<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Feedback & Ratings'; $active = 'feedback';
require __DIR__ . '/includes/header.php';

/* ---- summary statistics (all users) ---- */
$stat = db()->query('SELECT COUNT(*) c, COALESCE(AVG(rating),0) a FROM feedback')->fetch();
$dist = array_fill(1, 5, 0);
foreach (db()->query('SELECT rating, COUNT(*) c FROM feedback GROUP BY rating') as $r) $dist[(int)$r['rating']] = (int)$r['c'];

/* ---- filter + list ---- */
$f = (int)($_GET['rating'] ?? 0);
$sql = 'SELECT f.rating, f.comment, f.created_at, u.username, u.college FROM feedback f JOIN users u ON u.id = f.user_id';
$params = [];
if ($f >= 1 && $f <= 5) { $sql .= ' WHERE f.rating = ?'; $params[] = $f; }
$sql .= ' ORDER BY f.created_at DESC, f.id DESC LIMIT 50';
$q = db()->prepare($sql); $q->execute($params); $rows = $q->fetchAll();
?>
<h1 class="section-title" style="margin-top:0">Feedback &amp; Ratings</h1>
<p class="section-sub">What our community thinks. Every rating and comment below was saved by a registered user in the database.</p>

<section class="card">
  <div class="rating-summary">
    <div class="big-score"><b><?= number_format((float)$stat['a'], 1) ?></b><?= stars((int)round($stat['a'])) ?><div class="fb-meta"><?= (int)$stat['c'] ?> review<?= $stat['c'] == 1 ? '' : 's' ?></div></div>
    <div>
      <?php for ($i = 5; $i >= 1; $i--): $pct = $stat['c'] ? round(100 * $dist[$i] / $stat['c']) : 0; ?>
        <div class="bar-row"><span><?= $i ?> ★</span><div class="bar"><i style="width:<?= $pct ?>%"></i></div><span><?= $dist[$i] ?></span></div>
      <?php endfor; ?>
    </div>
  </div>
</section>

<div class="filters" style="margin-top:22px">
  <a class="btn btn-sm <?= $f ? 'btn-light' : 'btn-primary' ?>" href="feedback.php">All</a>
  <?php for ($i = 5; $i >= 1; $i--): ?><a class="btn btn-sm <?= $f === $i ? 'btn-primary' : 'btn-light' ?>" href="feedback.php?rating=<?= $i ?>"><?= $i ?> ★</a><?php endfor; ?>
</div>

<section class="card">
  <?php if (!$rows): ?>
    <p>No feedback yet. <?= current_user() ? '<a href="survey.php">Be the first to submit the survey!</a>' : '<a href="register.php">Register</a> and share your thoughts.' ?></p>
  <?php endif; ?>
  <?php foreach ($rows as $r): ?>
    <article class="fb-item">
      <?= stars((int)$r['rating']) ?> <strong>@<?= e($r['username']) ?></strong>
      <div class="fb-meta"><?= e($r['college']) ?> · <?= e(date('d M Y, H:i', strtotime($r['created_at']))) ?></div>
      <p style="margin:6px 0 0"><?= nl2br(e($r['comment'])) ?></p>
    </article>
  <?php endforeach; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
