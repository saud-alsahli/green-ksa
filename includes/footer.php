</main>
<footer class="site-footer">
  <div class="container footer-grid">
    <div>
      <div class="brand brand-foot"><img src="assets/img/logo.svg" alt="" width="36" height="36"><strong><?= e(SITE_NAME) ?></strong></div>
      <p>A student web application supporting Saudi Vision 2030 goals for a sustainable, vibrant and digital Kingdom.</p>
    </div>
    <div>
      <h4>Explore</h4>
      <a href="green.php">Green Initiatives</a><a href="survey.php">Survey</a><a href="feedback.php">Feedback</a><a href="assistant.php">AI Assistant</a>
    </div>
    <div>
      <h4>Project</h4>
      <span>IS337 – App Development</span><span>IMSIU, College of Computer and Information Sciences</span><span>Semester 1, 2026-27</span>
    </div>
  </div>
  <div class="copyright">© <?= date('Y') ?> <?= e(SITE_NAME) ?>. All rights reserved. Built with PHP, MySQL, JavaScript, HTML5 &amp; CSS3.</div>
</footer>
<script src="assets/js/main.js"></script>
<?php foreach (($scripts ?? []) as $s): ?><script src="assets/js/<?= e($s) ?>"></script><?php endforeach; ?>
</body>
</html>
