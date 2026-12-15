<?php
$pageTitle='Log in'; require_once __DIR__.'/includes/header.php';
$errors=[];
if(is_logged_in()){header('Location: '.SITE_URL.'/student/index.php');exit;}
if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_validate();$email=strtolower(trim($_POST['email']??''));$password=$_POST['password']??'';
  if($pdo){$stmt=$pdo->prepare('SELECT * FROM users WHERE email=?');$stmt->execute([$email]);$user=$stmt->fetch();
    if($user&&password_verify($password,$user['password_hash'])){session_regenerate_id(true);$_SESSION['user_id']=$user['id'];$_SESSION['full_name']=$user['full_name'];$_SESSION['role']=$user['role'];$_SESSION['email']=$user['email'];header('Location: '.SITE_URL.'/'.($user['role']==='admin'?'admin/index.php':'student/index.php'));exit;}
  }
  $errors[]='Invalid email or password.';
}
$message=flash('success');
?>
<main class="auth-page"><aside class="auth-aside"><a class="brand" href="<?= e(SITE_URL) ?>/index.php"><span class="brand-mark"><span></span></span><span>FIND IT</span></a><h1>Welcome back.</h1><p>Continue tracking reports, claims and campus returns.</p></aside><section class="auth-main"><div class="auth-card"><span class="eyebrow" style="color:#817789">Secure access</span><h1>Log in to FIND IT</h1><?php if($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?><?php foreach($errors as $error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endforeach; ?><form class="form-card" method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><div class="field"><label>Email address</label><input type="email" name="email" required value="<?= e($_POST['email']??'') ?>"></div><div class="field" style="margin-top:18px"><label>Password</label><input type="password" name="password" required></div><button class="btn btn-primary" style="width:100%;margin-top:18px">Log in</button></form><p style="text-align:center;color:var(--secondary)">New here? <a href="<?= e(SITE_URL) ?>/register.php"><strong>Create account</strong></a></p></div></section></main>
<?php require_once __DIR__.'/includes/footer.php'; ?>
