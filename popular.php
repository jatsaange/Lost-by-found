<?php require_once __DIR__.'/includes/functions.php';
$page_title='Popular';
$s=$pdo->query("SELECT category,COUNT(*) total FROM items WHERE status='published' GROUP BY category ORDER BY total DESC LIMIT 10");
$cats=$s->fetchAll();
$items=$pdo->query("SELECT * FROM items WHERE type='found' AND status='published' ORDER BY created_at DESC LIMIT 12")->fetchAll();
require __DIR__.'/includes/header.php';
?><div class="page-head"><div><span class="eyebrow">DISCOVER</span><h1>Popular page</h1><p>See the categories currently attracting the most reports.</p></div></div><div class="popular-chips"><?php foreach($cats as $c):?><a href="<?=url('search.php?category='.rawurlencode($c['category']))?>"><strong><?=e($c['category'])?></strong><span><?=e((string)$c['total'])?> reports</span></a><?php endforeach;
?></div><h2 class="mt">Recent found items</h2><div class="cards three item-grid"><?php foreach($items as $item):?><a class="item-card" href="<?=url('item.php?id='.$item['id'])?>"><div class="placeholder">🔎</div><div class="item-body"><span class="pill">FOUND · <?=e($item['category'])?></span><h3><?=e($item['title'])?></h3><p><?=e($item['description_public'])?></p></div></a><?php endforeach;
?></div><?php require __DIR__.'/includes/footer.php';
?>
