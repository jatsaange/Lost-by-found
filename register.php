<?php require_once __DIR__.'/includes/functions.php';
 if(is_logged_in()) redirect('index.php'); $page_title='Create account';
if($_SERVER['REQUEST_METHOD']==='POST'){ verify_csrf();
 $name=trim($_POST['name']??''); 
 $email=strtolower(trim($_POST['email']??'')); 
 $pass=$_POST['password']??''; 
 if(strlen($name)<2||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($pass)<8){flash('error','Use a valid name, email and password of at least 8 characters.');
 } else {try{$s=$pdo->prepare('INSERT INTO users(name,email,password_hash) VALUES(?,?,?)');
 $s->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT)]);
 flash('success','Account created. You can now log in.');redirect('login.php');
 }catch(PDOException $e){flash('error','That email is already registered.');
 }}} 
 require __DIR__.'/includes/header.php'; 
 ?>
<div class="auth-wrap"><form class="form-card" method="post"><?=csrf_field()?><span class="eyebrow">GET STARTED</span><h1>Create your account</h1><p class="muted">An account is required before submitting an item report.</p><label>Name<input name="name" required maxlength="100"></label><label>Email<input name="email" type="email" required maxlength="190"></label><label>Password<input name="password" type="password" required minlength="8"></label><div class="notice">Never publish phone numbers, passwords, ID numbers or secret identifying details in a public description.</div><button class="btn full">Create account</button><p class="center">Already registered? <a href="<?=url('login.php')?>">Log in</a></p></form></div>
<?php require __DIR__.'/includes/footer.php';
 ?>
