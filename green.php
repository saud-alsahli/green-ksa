<?php
$pageTitle = 'Sustainable Life & Green Initiatives'; $active = 'green';
require __DIR__ . '/includes/header.php';
$items = db()->query('SELECT * FROM initiatives ORDER BY id')->fetchAll();
$cats  = array_values(array_unique(array_column($items, 'vision_pillar')));
?>
<h1 class="section-title" style="margin-top:0">Sustainable Life &amp; Green Initiatives</h1>
<p class="section-sub">National programmes that protect nature, save resources and support Vision 2030. Filter by Vision 2030 pillar.</p>

<div class="filters" id="filters">
  <button class="on" data-filter="all">All</button>
  <?php foreach ($cats as $c): ?><button data-filter="<?= e($c) ?>"><?= e($c) ?></button><?php endforeach; ?>
</div>

<div class="grid" id="initGrid">
  <?php foreach ($items as $it): ?>
    <article class="card pillar" data-pillar="<?= e($it['vision_pillar']) ?>">
      <div class="icon"><?= e($it['icon']) ?></div>
      <h3><?= e($it['title']) ?></h3>
      <p><?= e($it['summary']) ?></p>
      <p style="margin-top:12px"><span class="badge"><?= e($it['category']) ?></span><span class="badge gold"><?= e($it['vision_pillar']) ?></span></p>
    </article>
  <?php endforeach; ?>
</div>

<h2 class="section-title">Small habits for sustainable life</h2>
<div class="grid">
  <div class="card"><div class="icon">💧</div><h3>Save water</h3><p>Fix leaks, shorten showers and reuse treated water for plants.</p></div>
  <div class="card"><div class="icon">⚡</div><h3>Save electricity</h3><p>Use LED lights, set the A/C moderately and unplug unused devices.</p></div>
  <div class="card"><div class="icon">♻️</div><h3>Reduce &amp; recycle</h3><p>Carry a reusable bottle and separate paper, plastic, glass and metal.</p></div>
  <div class="card"><div class="icon">🚌</div><h3>Share the ride</h3><p>Use the metro, buses or carpooling to cut traffic and emissions.</p></div>
</div>
<script>
document.querySelectorAll('#filters button').forEach(function (b) {
  b.addEventListener('click', function () {
    document.querySelectorAll('#filters button').forEach(function (x) { x.classList.remove('on'); });
    b.classList.add('on');
    document.querySelectorAll('#initGrid .card').forEach(function (c) {
      c.style.display = (b.dataset.filter === 'all' || c.dataset.pillar === b.dataset.filter) ? '' : 'none';
    });
  });
});
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
