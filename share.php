<?php require_once __DIR__.'/includes/functions.php';
require_login();
$page_title='Share platform';
require __DIR__.'/includes/header.php';
$share=url('index.php');
?>
<div style="display: flex; justify-content: center; align-items: center; padding: 40px 0;">
    <div class="loader">
        <div class="ground">
            <div></div>
        </div>
        <div class="box box0"><div></div></div>
        <div class="box box1"><div></div></div>
        <div class="box box2"><div></div></div>
        <div class="box box3"><div></div></div>
        <div class="box box4"><div></div></div>
        <div class="box box5"><div></div></div>
        <div class="box box6"><div></div></div>
        <div class="box box7"><div></div></div>
    </div>
</div>
<div class="form-container">
    <div class="title">Share Find Lost Items</div>
    <div class="form">
        <p style="text-align: center; color: #66758a; margin: 0 0 20px 0;">Invite your community</p>
        <p style="text-align: center; color: #747474; font-size: 14px; margin: 0 0 20px 0;">Share the platform link or let someone scan this QR code.</p>
        <div id="platform-qr" style="text-align: center; margin: 20px 0;"></div>
    </div>
    <div class="buttons-container">
        <button class="form-btn" data-share-url="<?=e($share)?>">Share platform</button>
        <p class="sign-up-label" style="text-align: center;"><?=e($share)?></p>
    </div>
</div>
<?php require __DIR__.'/includes/footer.php';
?>
