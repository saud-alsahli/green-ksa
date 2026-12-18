<?php
$pageTitle = 'Home'; $active = 'home';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <span class="tag">🇸🇦 Saudi Vision 2030</span>
  <h1>A greener Kingdom for a vibrant, thriving and ambitious nation</h1>
  <p>Discover how sustainability, tourism, heritage and digital innovation come together to build a better quality of life in Saudi Arabia – and share your voice.</p>
  <div class="actions">
    <a class="btn btn-gold" href="green.php">Explore Green Initiatives</a>
    <?php if (!$user): ?><a class="btn btn-ghost" href="register.php">Join the community</a>
    <?php else: ?><a class="btn btn-ghost" href="survey.php">Take the survey</a><?php endif; ?>
  </div>
</section>

<section class="stats" aria-label="Key targets">
  <div class="stat"><b data-count="10" data-suffix=" bn">0</b><span>trees to be planted in the Kingdom</span></div>
  <div class="stat"><b data-count="50" data-suffix="%">0</b><span>renewable electricity target by 2030</span></div>
  <div class="stat"><b data-count="30" data-suffix="%">0</b><span>of land &amp; sea to be protected by 2030</span></div>
  <div class="stat"><b data-count="2060">0</b><span>net-zero emissions target year</span></div>
</section>

<h2 class="section-title">Vision 2030 pillars we support</h2>
<p class="section-sub">Five goals guide this project. Each one connects people, places and the environment.</p>
<div class="grid">
  <article class="card pillar reveal"><div class="icon">🏝️</div><h3>Tourism Growth</h3><p>Nature, beaches and desert destinations that welcome visitors while protecting the environment.</p></article>
  <article class="card pillar reveal"><div class="icon">🏛️</div><h3>Culture &amp; Heritage</h3><p>Diriyah, AlUla and Historic Jeddah keep Saudi traditions alive for future generations.</p></article>
  <article class="card pillar reveal"><div class="icon">🌿</div><h3>Quality of Life</h3><p>Parks, clean air and green cities that make everyday life healthier and more enjoyable.</p></article>
  <article class="card pillar reveal"><div class="icon">🏗️</div><h3>Smart Destinations</h3><p>Clean-energy, connected places such as NEOM designed around people and nature.</p></article>
  <article class="card pillar reveal"><div class="icon">💻</div><h3>Digital Transformation</h3><p>E-services, data and AI that save time, paper and energy.</p></article>
</div>

<section class="banner reveal">
  <h2 style="margin-top:0;color:var(--green-d)">What you can do on Green KSA</h2>
  <p>Create an account, answer the <a href="survey.php">Environmental Awareness Survey</a>, rate the site, read what other users think on the <a href="feedback.php">Feedback page</a>, or ask <strong>Najm</strong>, our <a href="assistant.php">AI assistant</a>, for personal green recommendations.</p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
