<?php
$active = $active ?? '';
$base = SITE_URL . '/student';
?>
<aside class="dashboard-sidebar">
  <a class="brand" href="<?= e(SITE_URL) ?>/index.php"><span class="brand-mark"><span></span></span><span>FIND IT</span></a>
  <nav class="sidebar-nav" aria-label="Student dashboard">
    <a class="<?= $active==='overview'?'active':'' ?>" href="<?= e($base) ?>/index.php"><span>◫</span> Overview</a>
    <a class="<?= $active==='lost'?'active':'' ?>" href="<?= e($base) ?>/lost-items.php"><span>⌕</span> My Lost Items</a>
    <a class="<?= $active==='found'?'active':'' ?>" href="<?= e($base) ?>/found-items.php"><span>◇</span> My Found Items</a>
    <a class="<?= $active==='claims'?'active':'' ?>" href="<?= e($base) ?>/claims.php"><span>✓</span> Claim Requests</a>
    <a class="<?= $active==='received'?'active':'' ?>" href="<?= e($base) ?>/received-claims.php"><span>←</span> Received Claims</a>
    <a class="<?= $active==='matches'?'active':'' ?>" href="<?= e($base) ?>/matches.php"><span>↔</span> Matching Items</a>
    <a class="<?= $active==='notifications'?'active':'' ?>" href="<?= e($base) ?>/notifications.php"><span>○</span> Notifications</a>
    <a class="<?= $active==='messages'?'active':'' ?>" href="<?= e($base) ?>/messages.php"><span>□</span> Messages</a>
    <a class="<?= $active==='returned'?'active':'' ?>" href="<?= e($base) ?>/returned.php"><span>↩</span> Returned Items</a>
    <a class="<?= $active==='profile'?'active':'' ?>" href="<?= e($base) ?>/profile.php"><span>◯</span> My Profile</a>
  </nav>
  <a class="sidebar-logout" href="<?= e(SITE_URL) ?>/logout.php">Log out</a>
</aside>
