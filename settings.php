<?php require_once __DIR__.'/includes/functions.php';
require_login();
$page_title='Settings';
$u=current_user();
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();
$lang=in_array($_POST['language']??'en',['en','fr'],true)?$_POST['language']:'en';
$font=in_array($_POST['font_size']??'medium',['small','medium','large'],true)?$_POST['font_size']:'medium';
$theme=in_array($_POST['theme']??'light',['light','dark'],true)?$_POST['theme']:'light';
$pdo->prepare('UPDATE users SET language=?,font_size=? WHERE id=?')->execute([$lang,$font,$u['id']]);
flash('success','Settings updated.');
redirect('settings.php');
}
require __DIR__.'/includes/header.php';
$theme=$_COOKIE['theme']??'light';
?>
<div class="page-head"><div><span class="eyebrow">CONTROL CENTER</span><h1>Settings</h1><p>Customize the platform and review the security of your account.</p></div></div><div class="settings-grid"><form class="form-card" method="post"><?=csrf_field()?><h2>Appearance & language</h2><label>Language<select name="language"><option value="en" <?=$u['language']==='en'?'selected':''?>>English</option><option value="fr" <?=$u['language']==='fr'?'selected':''?>>Français</option></select></label><label>Font size<select name="font_size"><option value="small" <?=$u['font_size']==='small'?'selected':''?>>Small</option><option value="medium" <?=$u['font_size']==='medium'?'selected':''?>>Medium</option><option value="large" <?=$u['font_size']==='large'?'selected':''?>>Large</option></select></label><label>Theme<select name="theme" id="themeSelect"><option value="light">Light Mode</option><option value="dark">Dark Mode</option></select></label><button class="btn">Save settings</button></form><div class="form-card"><h2>Security</h2><a class="setting-link" href="<?=url('security.php')?>">🛡️ Security panel <span>→</span></a><a class="setting-link" href="<?=url('history.php')?>">🕘 Connection history <span>→</span></a><a class="setting-link" href="<?=url('notifications.php')?>">🔔 Notifications <span>→</span></a><a class="setting-link" href="<?=url('share.php')?>">🔗 Share the platform / QR <span>→</span></a></div></div>
<script>
(function() {
    const html = document.documentElement;
    const themeSelect = document.getElementById('themeSelect');
    
    // Get current theme
    function getCurrentTheme() {
        return localStorage.getItem('theme') || 'light';
    }
    
    // Set theme
    function setTheme(theme) {
        html.setAttribute('data-theme', theme);
        localStorage.setItem('theme', theme);
    }
    
    // Initialize dropdown with current theme
    themeSelect.value = getCurrentTheme();
    
    // Listen for changes
    themeSelect.addEventListener('change', (e) => {
        setTheme(e.target.value);
    });
})();
</script>
<?php require __DIR__.'/includes/footer.php'; 
?>
