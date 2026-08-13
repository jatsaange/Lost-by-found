<?php require_once __DIR__.'/includes/functions.php';
require_role(['admin','moderator']);
$page_title='Moderation';
if($_SERVER['REQUEST_METHOD']==='POST')
    {
        verify_csrf();
$id=(int)$_POST['id'];
$status=in_array($_POST['status'],['published','rejected'],true)?$_POST['status']:'rejected';
$s=$pdo->prepare('UPDATE items SET status=? WHERE id=? AND status=\'pending\'');
$s->execute([$status,$id]);
if($s->rowCount()){$x=$pdo->prepare('SELECT user_id,title FROM items WHERE id=?');
$x->execute([$id]);
$it=$x->fetch();
if($it['user_id']){$pdo->prepare('INSERT INTO notifications(user_id,item_id,title,message) VALUES(?,?,?,?)')->execute([$it['user_id'],$id,'Report review','Your item “'.$it['title'].'” was reviewed and marked '.$status.'.']);
}}flash('success','Moderation action saved.');redirect('admin.php');
}
$items=$pdo->query("SELECT i.*,u.name FROM items i LEFT JOIN users u ON u.id=i.user_id WHERE i.status='pending' ORDER BY i.created_at ASC")->fetchAll();
require __DIR__.'/includes/header.php';
?><div class="page-head"><div><span class="eyebrow">MODERATION</span><h1>Pending reports</h1><p>Review reports before they become public.</p></div></div><div class="moderation-list"><?php foreach($items as $it):?><article class="moderation-card"><div><span class="pill"><?=e($it['type'])?> · <?=e($it['category'])?></span><h3><?=e($it['title'])?></h3><p><?=e($it['description_public'])?></p><small>Submitted by <?=e($it['name']??'Unknown')?> · <?=e($it['location_name'])?></small></div><form method="post"><?=csrf_field()?><input type="hidden" name="id" value="<?=$it['id']?>"><button name="status" value="published" class="btn">Approve</button><button name="status" value="rejected" class="btn danger">Reject</button></form></article><?php endforeach;
    ?><?php if(!$items):?><div class="empty"><h3>No pending reports</h3></div><?php endif;
?></div><?php require __DIR__.'/includes/footer.php';
?>
