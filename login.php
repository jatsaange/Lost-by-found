<?php require_once __DIR__.'/includes/functions.php'; 
if(is_logged_in()) redirect('index.php');
 $page_title='Login';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();
$email=strtolower(trim($_POST['email']??''));
$pass=$_POST['password']??'';
$s=$pdo->prepare('SELECT * FROM users WHERE email=?');
$s->execute([$email]);$u=$s->fetch();
if($u&&password_verify($pass,$u['password_hash'])){session_regenerate_id(true);
$_SESSION['user_id']=$u['id'];
record_login((int)$u['id']);
$pdo->prepare('UPDATE users SET last_login_at=NOW() WHERE id=?')->execute([$u['id']]);redirect('index.php');}flash('error','Incorrect email or password.');
}
require __DIR__.'/includes/header.php';
?>
<div class="auth-wrap"><form class="form-card" method="post"><?=csrf_field()?><span class="eyebrow">WELCOME BACK</span><h1>Log in</h1><label>Email<input name="email" type="email" required></label><label>Password<input name="password" type="password" required></label><button class="btn full">Log in securely</button><p class="center">No account? <a href="<?=url('register.php')?>">Create one</a></p></form></div>
<?php require __DIR__.'/includes/footer.php'; 
?>
