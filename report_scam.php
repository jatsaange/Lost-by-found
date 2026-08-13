<?php require_once __DIR__.'/includes/functions.php';
require_login();
$id=(int)($_GET['item']??0);
$s=$pdo->prepare('SELECT id,title FROM items WHERE id=?');
$s->execute([$id]);$item=$s->fetch();if(!$item)exit('Item not found.');
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();
$reason=trim($_POST['reason']??'');
if(strlen($reason)<5){flash('error','Please describe the concern.');
}else{$pdo->prepare('INSERT INTO reports(reporter_id,item_id,reason) VALUES(?,?,?)')->execute([$_SESSION['user_id'],$id,$reason]);
flash('success','Thank you. The concern was sent for review.');
redirect('item.php?id='.$id);
}}
$page_title='Report concern';
require __DIR__.'/includes/header.php';
?><div class="auth-wrap"><form class="form-card" method="post"><?=csrf_field()?><span class="eyebrow">SAFETY REPORT</span><h1>Report a concern</h1><p>Listing: <strong><?=e($item['title'])?></strong></p><label>Reason<textarea name="reason" required maxlength="255" placeholder="Explain what looks unsafe, misleading or suspicious."></textarea></label><button class="btn full">Send safety report</button></form></div><?php require __DIR__.'/includes/footer.php';
?>
