<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'AI Assistant'; $active = 'ai'; $scripts = ['chat.js'];
require __DIR__ . '/includes/header.php';
$recs = $user ? recommend_for_user((int)$user['id'], 4) : [];
?>
<h1 class="section-title" style="margin-top:0">🤖 AI Green Assistant</h1>
<p class="section-sub">Two AI features: <strong>Najm</strong>, a chatbot that understands your questions with TF-IDF text matching, and a <strong>personal recommendation engine</strong> that suggests initiatives based on your interests and survey answers.</p>

<div class="ai-layout">
  <section class="card chat" aria-label="Chatbot">
    <div class="chat-head">Najm – Green KSA assistant<small>Ask about Vision 2030, recycling, energy, water, wildlife…</small></div>
    <div class="chat-log" id="chatLog" aria-live="polite">
      <div class="bubble bot">Hello<?= $user ? ', ' . e(explode(' ', $user['full_name'])[0]) : '' ?>! I’m Najm 🌿 Ask me anything about a greener Saudi Arabia.</div>
    </div>
    <div class="suggest" id="suggest">
      <button type="button">What is the Saudi Green Initiative?</button>
      <button type="button">How can I recycle at home?</button>
      <button type="button">Tell me about renewable energy</button>
      <button type="button">How can I save water?</button>
    </div>
    <form class="chat-form" id="chatForm" autocomplete="off">
      <input type="text" id="chatInput" maxlength="300" placeholder="Type your question…" aria-label="Your question">
      <button class="btn btn-primary" type="submit">Send</button>
    </form>
  </section>

  <section>
    <h2 style="margin-top:0;color:var(--green-d)">✨ Recommended for you</h2>
    <?php if (!$user): ?>
      <div class="alert alert-info">Sign in to get personal recommendations. <a href="login.php">Sign in</a> or <a href="register.php">register</a>.</div>
    <?php elseif (!$recs): ?>
      <div class="alert alert-info">No matches yet – complete the <a href="survey.php">survey</a> to improve your recommendations.</div>
    <?php else: foreach ($recs as $r): ?>
      <div class="card rec"><span class="match"><?= (int)$r['match'] ?>% match</span>
        <strong><?= e($r['icon'] . ' ' . $r['title']) ?></strong><p><?= e($r['summary']) ?></p>
        <p style="margin-top:6px;font-size:.85rem">Because you like: <?= e(implode(', ', $r['why'])) ?></p></div>
    <?php endforeach; endif; ?>
  </section>
</div>
<input type="hidden" id="chatCsrf" value="<?= e(csrf_token()) ?>">
<?php require __DIR__ . '/includes/footer.php'; ?>
