<?php
$pageTitle = 'About Us'; $active = 'about';
$devs = require __DIR__ . '/includes/developers.php';
$scripts = ['slideshow.js'];
require __DIR__ . '/includes/header.php';

/* Build 2 slides per developer: (1) profile & education, (2) interests & skills */
$slides = [];
foreach ($devs as $d) {
    $slides[] = ['dev' => $d, 'type' => 'profile'];
    $slides[] = ['dev' => $d, 'type' => 'interests'];
}
$total = count($slides);
?>
<h1 class="section-title" style="margin-top:0;text-align:center">About Us – Meet the Developers</h1>
<p class="section-sub" style="text-align:center;margin-inline:auto">A short CV of each team member, presented as a slideshow. Use the arrows, dots or your keyboard.</p>

<div class="slideshow" id="slideshow" tabindex="0">
  <?php foreach ($slides as $i => $s): $d = $s['dev']; ?>
    <div class="mySlides">
      <div class="numbertext"><?= $i + 1 ?> / <?= $total ?></div>
      <div class="slide-head">
        <div class="avatar"><?= e($d['initials']) ?></div>
        <div><h2><?= e($d['name']) ?></h2><p><?= e($d['role']) ?></p><p>Student ID: <?= e($d['id']) ?> · <?= e($d['city']) ?></p></div>
      </div>
      <div class="slide-body">
        <?php if ($s['type'] === 'profile'): ?>
          <h3>🎓 Degree &amp; Education</h3>
          <ul>
            <li><strong><?= e($d['degree']) ?></strong></li>
            <li><?= e($d['university']) ?></li>
          </ul>
        <?php else: ?>
          <h3>💡 Interests</h3>
          <div class="chips"><?php foreach ($d['interests'] as $x): ?><span><?= e($x) ?></span><?php endforeach; ?></div>
          <h3>🛠️ Technical skills used in this project</h3>
          <div class="chips"><?php foreach ($d['skills'] as $x): ?><span><?= e($x) ?></span><?php endforeach; ?></div>
        <?php endif; ?>
      </div>
      <div class="slide-caption" style="padding-bottom:14px"><?= e($d['name']) ?> – <?= $s['type'] === 'profile' ? 'Profile' : 'Interests &amp; Skills' ?></div>
    </div>
  <?php endforeach; ?>
  <button class="prev" id="prevBtn" aria-label="Previous slide">&#10094;</button>
  <button class="next" id="nextBtn" aria-label="Next slide">&#10095;</button>
  <div class="dots">
    <?php for ($i = 0; $i < $total; $i++): ?><button class="dot" data-slide="<?= $i ?>" aria-label="Go to slide <?= $i + 1 ?>"></button><?php endfor; ?>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
