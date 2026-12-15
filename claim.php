<?php
require_once __DIR__.'/../includes/config.php';require_login();$pageTitle='Submit claim';
$id=(int)($_GET['id']??0);$item=null;if($pdo){$stmt=$pdo->prepare("SELECT i.*,c.name category FROM items i JOIN categories c ON c.id=i.category_id WHERE i.id=?");$stmt->execute([$id]);$item=$stmt->fetch();}
$errors=[];$success='';
if($_SERVER['REQUEST_METHOD']==='POST'&&$item){csrf_validate();$ownership=trim($_POST['ownership_description']??'');$proof=trim($_POST['proof_details']??'');if(strlen($ownership)<20)$errors[]='Describe your ownership privately with at least 20 characters.';
 $dup=$pdo->prepare("SELECT id FROM claims WHERE item_id=? AND claimant_id=? AND status IN ('Pending','Accepted')");$dup->execute([$item['id'],$_SESSION['user_id']]);if($dup->fetch())$errors[]='You already have an active claim for this item.';
 if(!$errors){$cid=generate_report_id('CLM');$stmt=$pdo->prepare('INSERT INTO claims(claim_id,item_id,claimant_id,ownership_description,proof_details) VALUES(?,?,?,?,?)');$stmt->execute([$cid,$item['id'],$_SESSION['user_id'],$ownership,$proof]);notify($pdo,(int)$item['user_id'],'New claim request','A student submitted a private claim request.', '/student/received-claims.php');flash('success','Your private claim request was submitted.');header('Location: '.SITE_URL.'/student/claims.php');exit;}
}
require_once __DIR__.'/../includes/header.php';
?>
<main class="section"><div class="container" style="max-width:760px"><?php if(!$item):?><div class="empty-state"><h1>Item unavailable</h1></div><?php else:?><span class="eyebrow" style="color:#817789">Private verification</span><h1>Claim <?=e($item['name'])?></h1><?php foreach($errors as $error):?><div class="alert alert-error"><?=e($error)?></div><?php endforeach;?><form class="form-card" method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><div class="field"><label>Private Ownership Description *</label><textarea name="ownership_description" required><?=e($_POST['ownership_description']??'')?></textarea></div><div class="field" style="margin-top:18px"><label>Additional Proof Details</label><textarea name="proof_details"><?=e($_POST['proof_details']??'')?></textarea></div><button class="btn btn-primary" style="margin-top:18px">Submit Claim</button></form><?php endif;?></div></main>
<?php require_once __DIR__.'/../includes/footer.php'; ?>
