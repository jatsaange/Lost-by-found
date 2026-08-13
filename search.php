<?php require_once __DIR__.'/includes/functions.php';
 $page_title='Find items';
  $q=trim($_GET['q']??'');
  $cat=trim($_GET['category']??'');
  $sql="SELECT * FROM items WHERE status='published' AND type='found'";
  $args=[];if($q!==''){$sql.=' AND (title LIKE ? OR category LIKE ? OR location_name LIKE ?)';
  $args=["%$q%","%$q%","%$q%"];
  }
  if($cat!==''){
    $sql.=' AND category=?';
    $args[]=$cat;
    }
    $sql.=' ORDER BY created_at DESC LIMIT 60';
    $s=$pdo->prepare($sql);
    $s->execute($args);
    $items=$s->fetchAll();
    require __DIR__.'/includes/header.php';
    ?>
<div class="page-head"><div><span class="eyebrow">SAFE SEARCH</span><h1>Found items</h1><p>Public details are intentionally limited. Open an item to see its safe location and route tools.</p></div><a class="btn" href="<?=url('report.php')?>">Report found item</a></div><form class="searchbar"><input name="q" value="<?=e($q)?>" placeholder="Search by item, category or area…"><select name="category"><option value="">All categories</option><?php foreach(['Phone','Wallet','Keys','Bag','Documents','Electronics','Clothing','Other'] as $c): ?><option <?=$cat===$c?'selected':''?>><?=$c?></option><?php endforeach;?></select><button class="btn">Search</button></form><div class="cards three item-grid"><?php foreach($items as $item): ?><a class="item-card" href="<?=url('item.php?id='.$item['id'])?>"><?php if($item['image_path']): ?><img src="<?=url($item['image_path'])?>" alt="Found item image"><?php else: ?><div class="placeholder">🔎</div><?php endif; ?><div class="item-body"><span class="pill">FOUND · <?=e($item['category'])?></span><h3><?=e($item['title'])?></h3><p><?=e($item['description_public'])?></p><small>📍 <?=e($item['location_name'])?> · <?=date('M j, Y',strtotime($item['created_at']))?></small></div></a><?php endforeach; ?><?php if(!$items): ?><div class="empty"><h3>No published found items yet</h3><p>Try another search or check again later.</p></div><?php endif;
 ?></div>
<?php require __DIR__.'/includes/footer.php';
 ?>
