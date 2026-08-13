<?php require_once __DIR__.'/includes/functions.php';
require_login();
$page_title='Report item';
$user=current_user();
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();
try{$type=$_POST['type']==='lost'?'lost':'found';
$title=trim($_POST['title']??'');
$category=trim($_POST['category']??'');
$desc=trim($_POST['description_public']??'');
$secret=trim($_POST['secret_detail']??'');
$loc=trim($_POST['location_name']??'');
$lat=(float)($_POST['latitude']??0);
$lng=(float)($_POST['longitude']??0);
if(strlen($title)<3||strlen($desc)<10||strlen($loc)<2||$lat<-90||$lat>90||$lng<-180||$lng>180)throw new RuntimeException('Complete the title, safe description and map location.');
$img=upload_image('image');
$s=$pdo->prepare('INSERT INTO items(user_id,type,title,category,description_public,secret_detail,location_name,latitude,longitude,image_path,status) VALUES(?,?,?,?,?,?,?,?,?,?,\'pending\')');
$s->execute([$user['id'],$type,$title,$category,$desc,$secret,$loc,$lat,$lng,$img]);
flash('success','Your report was submitted for security review. It will appear publicly only after approval.');
redirect('index.php');
}catch(Throwable $e){flash('error',$e->getMessage());
}}
require __DIR__.'/includes/header.php';
?>
<div class="page-head"><div><span class="eyebrow">SECURE REPORTING</span><h1>Report a lost or found item</h1><p>Before publishing, your report is checked. Never put private contact details or secret ownership information in the public fields.</p></div></div><form class="report-layout" method="post" enctype="multipart/form-data"><?=csrf_field()?><section class="form-card"><h2>1. Item information</h2><div class="two-col"><label>Report type<select name="type"><option value="found">I found an item</option><option value="lost">I lost an item</option></select></label><label>Category<select name="category"><?php foreach(['Phone','Wallet','Keys','Bag','Documents','Electronics','Clothing','Other'] as $c):?><option><?=$c?></option><?php endforeach;
?></select></label></div><label>Short title<input name="title" maxlength="120" required placeholder="Example: Black backpack"></label><label>Public description<textarea name="description_public" maxlength="500" required placeholder="Describe only safe, non-secret features."></textarea></label><label>Private verification detail <span class="muted">(hidden from public)</span><input name="secret_detail" maxlength="255" placeholder="A detail only the real owner should know"></label><label>Photo <span class="muted">(optional, JPG/PNG/WEBP, max 4 MB)</span><input type="file" name="image" accept="image/jpeg,image/png,image/webp"></label><div class="notice">🛡️ Security check: photos are validated as real images and reports are moderated before public publication.</div></section><section class="form-card"><h2>2. Location</h2><label>General location name<input name="location_name" id="location-name" required placeholder="Example: Central Market"></label><input type="hidden" name="latitude" id="latitude" value="3.8480"><input type="hidden" name="longitude" id="longitude" value="11.5021"><div id="report-map" class="map small-map"></div><div class="route-toolbar"><button type="button" class="btn ghost" id="report-gps">Use my GPS</button><span class="muted" id="report-map-status">Click the map to place the location.</span></div><button class="btn full">Submit for security review</button></section></form>
<?php require __DIR__.'/includes/footer.php';
 ?>
