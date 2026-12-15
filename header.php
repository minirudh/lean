<?php require_once __DIR__ . '/config.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle ?? 'FIND IT') ?> | FIND IT</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(SITE_URL) ?>/assets/css/style.css">
</head>
<body>
<header class="topbar">
  <div class="container nav-wrap">
    <a class="brand" href="<?= e(SITE_URL) ?>/index.php" aria-label="FIND IT home">
      <span class="brand-mark"><span></span></span>
      <span>FIND IT</span>
    </a>
    <button class="nav-toggle" type="button" aria-label="Open navigation" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>
    <nav class="main-nav" aria-label="Main navigation">
      <a href="<?= e(SITE_URL) ?>/index.php">Home</a>
      <a href="<?= e(SITE_URL) ?>/report-lost.php">Report Lost</a>
      <a href="<?= e(SITE_URL) ?>/report-found.php">Report Found</a>
      <a href="<?= e(SITE_URL) ?>/search.php">Search Items</a>
      <?php if (is_logged_in()): ?>
        <a href="<?= e(SITE_URL) ?>/student/index.php">Dashboard</a>
        <a class="nav-login" href="<?= e(SITE_URL) ?>/logout.php">Logout</a>
      <?php else: ?>
        <a class="nav-login" href="<?= e(SITE_URL) ?>/login.php">Log in</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
