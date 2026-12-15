<?php
require_once __DIR__.'/../includes/config.php';require_login();$pageTitle='My claims';require_once __DIR__.'/../includes/header.php';
$uid=(int)$_SESSION['user_id'];$stmt=$pdo->prepare("SELECT c.*,i.name,item_id,i.report_id FROM claims c JOIN items i ON i.id=c.item_id WHERE c.claimant_id=? ORDER BY c.created_at DESC");$stmt->execute([$uid]);$claims=$stmt->fetchAll();
?>
<main class="dashboard-layout"><?php $active='claims';include __DIR__.'/../includes/sidebar.php';?><section class="dashboard-main"><h1>Claim Requests</h1><div class="table-card" style="margin-top:24px"><table class="data-table"><thead><tr><th>Claim</th><th>Item</th><th>Status</th><th>Submitted</th></tr></thead><tbody><?php foreach($claims as $c):?><tr><td><?=e($c['claim_id'])?></td><td><?=e($c['name'])?></td><td><span class="status <?=strtolower($c['status'])==='pending'?'pending':''?>"><?=e($c['status'])?></span></td><td><?=date('M j, Y',strtotime($c['created_at']))?></td></tr><?php endforeach;if(!$claims):?><tr><td colspan="4" class="empty-state">No claim requests.</td></tr><?php endif;?></tbody></table></div></section></main>
<?php require_once __DIR__.'/../includes/footer.php'; ?>
