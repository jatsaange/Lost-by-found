<?php require_once __DIR__.'/includes/functions.php';
require_login();
$page_title='Connection history';
$s=$pdo->prepare('SELECT ip_address,user_agent,connected_at FROM connection_history WHERE user_id=? ORDER BY connected_at DESC LIMIT 50');
$s->execute([$_SESSION['user_id']]);
$rows=$s->fetchAll();require __DIR__.'/includes/header.php';
?><div class="page-head"><div><span class="eyebrow">ACCOUNT ACTIVITY</span><h1>Connection history</h1><p>Review recent sign-ins recorded by the platform.</p></div></div><div class="table-card"><table><thead><tr><th>Date</th><th>IP address</th><th>Browser/device</th></tr></thead><tbody><?php foreach($rows as $r):?><tr><td><?=e($r['connected_at'])?></td><td><?=e($r['ip_address'])?></td><td><?=e($r['user_agent'])?></td></tr><?php endforeach;
?></tbody></table></div><?php require __DIR__.'/includes/footer.php';
?>
