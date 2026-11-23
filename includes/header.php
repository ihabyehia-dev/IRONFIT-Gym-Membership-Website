<?php
require_once __DIR__ . '/functions.php';
$page_title = $page_title ?? 'Train hard. Live strong.';
$active_page = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="IRONFIT gym and fitness club demo: memberships, personal trainers and class bookings.">
  <meta name="theme-color" content="#0b0d0e">
  <title><?= h($page_title) ?> | IRONFIT Gym &amp; Fitness Club</title>
  <link rel="icon" href="assets/img/logo.svg" type="image/svg+xml">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/premium.css">
  <script src="assets/js/main.js" defer></script>
</head>
<body class="premium-site">
<a class="skip-link" href="#main">Skip to main content</a>
<header class="site-header">
  <div class="container nav-bar">
    <a class="brand brand-premium" href="index.php" aria-label="IRONFIT gym home">
      <svg class="brand-weight" viewBox="0 0 60 45" fill="none" aria-hidden="true"><rect x="5" y="17" width="5" height="13" rx="2" fill="currentColor"/><rect x="12" y="9" width="8" height="29" rx="2" fill="currentColor"/><rect x="23" y="16" width="14" height="13" rx="2" fill="currentColor"/><rect x="40" y="9" width="8" height="29" rx="2" fill="currentColor"/><rect x="51" y="17" width="5" height="13" rx="2" fill="currentColor"/></svg>
      <span class="brand-wordmark"><span class="brand-main">IRON<strong>FIT</strong></span><small>GYM &amp; FITNESS CLUB</small></span>
    </a>
    <button class="nav-toggle" type="button" aria-controls="nav-links" aria-expanded="false" aria-label="Toggle navigation">☰</button>
    <nav class="nav-links" id="nav-links" aria-label="Main navigation">
      <a class="<?= $active_page === 'index.php' ? 'active' : '' ?>" href="index.php">Home</a>
      <a class="<?= in_array($active_page, ['classes.php', 'class.php']) ? 'active' : '' ?>" href="classes.php">Classes</a>
      <a class="<?= $active_page === 'plans.php' ? 'active' : '' ?>" href="plans.php">Memberships</a>
      <a class="<?= $active_page === 'trainers.php' ? 'active' : '' ?>" href="trainers.php">Trainers</a>
      <a class="<?= $active_page === 'about.php' ? 'active' : '' ?>" href="about.php">About</a>
      <a class="<?= $active_page === 'contact.php' ? 'active' : '' ?>" href="contact.php">Contact</a>
      <?php if (is_admin()): ?><a href="admin/index.php">Admin</a><?php endif; ?>
      <?php if (logged_in()): ?>
        <a class="nav-signin" href="dashboard.php">My Account</a>
        <form class="inline-form" method="post" action="logout.php"><?= csrf_field() ?><button class="nav-logout" type="submit">Log out</button></form>
      <?php else: ?>
        <a class="nav-signin" href="login.php">Log in</a>
        <a class="btn btn-gold nav-join" href="register.php">Sign up <span aria-hidden="true">↗</span></a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<?php foreach (flashes() as $message): ?>
<div class="flash <?= h($message['type']) ?>" role="status"><div class="container"><?= h($message['message']) ?></div></div>
<?php endforeach; ?>
<main id="main">
