<?php require_once __DIR__.'/includes/functions.php';
$id=(int)($_GET['item']??0);
$s=$pdo->prepare("SELECT * FROM items WHERE id=? AND status IN ('published','claimed')");
$s->execute([$id]);$item=$s->fetch();
if(!$item){http_response_code(404);
exit('Item not found.');
}
$page_title='GPS Route';
require __DIR__.'/includes/header.php';
?>
<div class="page-head"><div><span class="eyebrow">GPS NAVIGATION</span><h1>Plan your route</h1><p>Allow location access to use your current position, or choose your starting point on the map.</p></div></div><div class="route-toolbar"><button class="btn" id="use-location">Use my current position</button><button class="btn ghost" id="clear-route">Clear route</button><span id="gps-status" class="muted">Waiting for your position…</span></div><div id="map" class="map" data-lat="<?=e((string)$item['latitude'])?>" data-lng="<?=e((string)$item['longitude'])?>"></div><div class="notice">🚩 Destination: <strong><?=e($item['location_name'])?></strong>. The map service may send route requests to its public routing service. Do not use this page while driving.</div>
<?php require __DIR__.'/includes/footer.php';
 ?>
