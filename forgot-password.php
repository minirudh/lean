<?php
$pageTitle='Reset password';require_once __DIR__.'/includes/header.php';
?>
<main class="auth-page"><aside class="auth-aside"><h1>Reset access.</h1><p>For secure local setup, password reset can be configured with SMTP.</p></aside><section class="auth-main"><div class="auth-card"><span class="eyebrow" style="color:#817789">Password recovery</span><h1>Forgot password</h1><form class="form-card" method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><div class="field"><label>Email address</label><input type="email" name="email" required></div><button class="btn btn-primary" style="width:100%;margin-top:18px">Request reset link</button></form><p style="color:var(--secondary)">SMTP reset delivery is optional and can be enabled in deployment configuration.</p></div></section></main>
<?php require_once __DIR__.'/includes/footer.php'; ?>
