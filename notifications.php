<?php require_once __DIR__.'/includes/functions.php';
require_login();
$page_title='Notifications';
$pdo->prepare('UPDATE notifications SET is_read=1 WHERE user_id=?')->execute([$_SESSION['user_id']]);
$s=$pdo->prepare('SELECT n.*,i.title item_title FROM notifications n LEFT JOIN items i ON i.id=n.item_id WHERE n.user_id=? ORDER BY n.created_at DESC LIMIT 50');
$s->execute([$_SESSION['user_id']]);
$rows=$s->fetchAll();require __DIR__.'/includes/header.php';
?><div class="page-head"><div><span class="eyebrow">UPDATES</span><h1>Notifications</h1><p>Alerts about moderation, item status and other platform activity.</p></div></div><div class="notification-list"><?php foreach($rows as $n):?><article class="notification"><div class="icon">🔔</div><div><h3><?=e($n['title'])?></h3><p><?=e($n['message'])?></p><small><?=e($n['created_at'])?></small></div></article><?php endforeach;
?><?php if(!$rows):?><div class="empty"><h3>No notifications</h3><p>You're all caught up.</p></div><?php endif;
?></div><?php require __DIR__.'/includes/footer.php';
?>
