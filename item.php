<?php require_once __DIR__.'/includes/functions.php';
$id=(int)($_GET['id']??0);
$s=$pdo->prepare("SELECT i.* FROM items i WHERE i.id=? AND i.status IN ('published','claimed') AND i.type='found'");
$s->execute([$id]);$item=$s->fetch();
if(!$item){http_response_code(404);
exit('Item not found.');
}
$page_title=$item['title'];
require __DIR__.'/includes/header.php';
?>
<div class="item-detail"><div class="detail-main"><div class="detail-image"><?php if($item['image_path']):?><img src="<?=url($item['image_path'])?>" alt="Found item"> <?php else:?><span>🔎</span><?php endif;
?></div><span class="pill">FOUND ITEM · <?=e($item['category'])?></span><h1><?=e($item['title'])?></h1><p class="lead"><?=e($item['description_public'])?></p><div class="safe-details"><div><b>General area</b><span><?=e($item['location_name'])?></span></div><div><b>Reported</b><span><?=date('M j, Y',strtotime($item['created_at']))?></span></div><div><b>Public status</b><span><?=e(ucfirst($item['status']))?></span></div></div><div class="notice">🔐 Some identifying details are hidden. A legitimate claimant should be able to prove ownership through private verification.</div><div class="hero-actions"><a class="btn" href="<?=url('route.php?item='.$item['id'])?>">Plan GPS route</a><?php if(is_logged_in()):?><a class="btn ghost" href="<?=url('report_scam.php?item='.$item['id'])?>">Report concern</a><?php else:?><a class="btn ghost" href="<?=url('login.php')?>">Log in to report concern</a><?php endif;?></div></div><aside class="side-card"><span class="eyebrow">SHARE</span><h3>Share safely</h3><p>Share this listing without exposing private claimant information.</p><button class="btn full" data-share-url="<?=e(url('item.php?id='.$item['id']))?>">Share</button><div id="qrcode" class="qr"></div><small>Scan the QR code to open this item.</small></aside></div>
<?php require __DIR__.'/includes/footer.php'; 
?>
