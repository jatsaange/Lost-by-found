<?php require_once __DIR__.'/functions.php';
 $user=current_user(); 
 $font=$user['font_size']??'medium';
  ?>
<!doctype html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e($page_title??APP_NAME)?> · <?=APP_NAME?></title>
<link rel="icon" href="<?=url('assets/img/logo.png')?>">
<link rel="preconnect" href="https://unpkg.com"><link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
<link rel="stylesheet" href="<?=url('assets/css/style.css')?>">
</head><body class="font-<?=$font?>">
<header class="topbar"><a class="brand" href="<?=url('index.php')?>"><img src="<?=url('assets/img/logo.png')?>" alt="Find Lost Items logo"><span>Find Lost Items</span></a><button class="menu-btn" aria-label="Menu">☰</button>
<nav class="nav"><a href="<?=url('index.php')?>">Home</a><a href="<?=url('search.php')?>">Find items</a><a href="<?=url('popular.php')?>">Popular</a><?php if($user): ?><a href="<?=url('report.php')?>">Report item</a><a href="<?=url('notifications.php')?>">Notifications <b class="badge"><?=unread_count()?></b></a><a href="<?=url('settings.php')?>">Settings</a><a class="btn small" href="<?=url('logout.php')?>">Logout</a><?php else: ?><a href="<?=url('login.php')?>">Login</a><a class="btn small" href="<?=url('register.php')?>">Create account</a><?php endif; 
?></nav></header>
<script>
// Load theme from localStorage on page load
(function() {
    const html = document.documentElement;
    const saved = localStorage.getItem('theme');
    const theme = saved || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    html.setAttribute('data-theme', theme);
}());
</script>
<main class="container">
<?php foreach(get_flashes() as [$type,$msg]): ?><div class="flash <?=$type?>"><?=e($msg)?></div><?php endforeach;
 ?>
