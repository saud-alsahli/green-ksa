<?php
require_once __DIR__ . '/functions.php';
$user  = current_user();
$flash = take_flash();
$pageTitle = $pageTitle ?? 'Home';
$active    = $active ?? '';
$nav = [
  'home'     => ['index.php',     'Home'],
  'green'    => ['green.php',     'Green Initiatives'],
  'about'    => ['about.php',     'About Us'],
  'survey'   => ['survey.php',    'Survey'],
  'feedback' => ['feedback.php',  'Feedback'],
  'ai'       => ['assistant.php', 'AI Assistant'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | <?= e(SITE_NAME) ?> – <?= e(SITE_TAGLINE) ?></title>
  <link rel="icon" href="assets/img/logo.svg" type="image/svg+xml">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="container header-row">
    <a class="brand" href="index.php" aria-label="<?= e(SITE_NAME) ?> home">
      <img src="assets/img/logo.svg" alt="" width="44" height="44">
      <span><strong><?= e(SITE_NAME) ?></strong><small><?= e(SITE_TAGLINE) ?></small></span>
    </a>
    <button class="nav-toggle" id="navToggle" aria-label="Toggle menu" aria-expanded="false">☰</button>
    <nav class="main-nav" id="mainNav" aria-label="Main">
      <?php foreach ($nav as $k => [$href, $label]): ?>
        <a href="<?= $href ?>" class="<?= $active === $k ? 'active' : '' ?>"><?= e($label) ?></a>
      <?php endforeach; ?>
      <?php if ($user): ?>
        <span class="nav-user">👤 <?= e($user['username']) ?></span>
        <a class="btn btn-gold btn-sm" href="logout.php">Logout</a>
      <?php else: ?>
        <a class="<?= $active === 'login' ? 'active' : '' ?>" href="login.php">Sign In</a>
        <a class="btn btn-gold btn-sm" href="register.php">Register</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<?php if ($flash): ?>
  <div class="container"><div class="alert alert-<?= e($flash['type']) ?>" role="alert"><?= e($flash['msg']) ?></div></div>
<?php endif; ?>
<main class="container page">
