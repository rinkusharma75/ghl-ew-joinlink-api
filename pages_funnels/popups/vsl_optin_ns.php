<?php
define('ROOT', $_SERVER['DOCUMENT_ROOT']);
require_once (ROOT.'/includes/configs.php');
if (session_status() == PHP_SESSION_NONE) {
    session_name(BRANDKEY);
    session_set_cookie_params(0, '/', '.' . PARENT);
    session_start();
    if(!$_SESSION['cartcount']){
        $_SESSION['cartcount']=0;
    }
}

//define fallbacks
if(!isset($_SESSION['tagId'])) {
    $_SESSION['tagId'] = TAGDEFAULT;
}
if(!isset($_SESSION['listId'])) {
    $_SESSION['listId'] = LISTDEFAULT;
}
if(!isset($_SESSION['secureUrl'])) {
    $_SESSION['secureUrl'] = SECURE;
}
?>
<script>
    jQuery('input[type=text]').on('keydown', function(e) {
        if (e.which == 13)
        { e.preventDefault(); signupCheckout('<?=$_SESSION['tagId']?>', '<?=$_SESSION['listId']?>'); }
    });
</script>

<style>
    .order-modal-content {background: transparent;}
    .order-modal-body, .order-modal-footer {background: #fff; justify-content: center;}
    .order-modal-header	{ background:#003d60; color:#FFF; justify-content: center;}
    .order-modal-title {font-weight: bold; width: 100%; text-align: center;}
    .order-modal-footer p {text-align: center; color: #246c95}
    #email		{ width:80%; font-size:120%; padding:10px 4px; margin:auto; text-align:center; display:block; border: 1px solid #777; color: #777; }
    .thisOrder	{ width:80%; padding:20px 4px; font-size:210%; margin:5px auto 10px }
</style>

<div class="modal-dialog modal-lg" role="document">
    <div class="modal-content order-modal-content">
        <div class="modal-header order-modal-header">
            <h5 class="modal-title order-modal-title">Begin Order Process!</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body order-modal-body">
            <!-- check out code -->
            <form method="post" id="checkout" action="<?=$_SESSION['secureUrl']?>" >
                <input type="text" name="email" id="email" placeholder="Enter Your BEST Email" class="textField roundedless">
            </form>
            <br />
            <!-- Close checkout code -->
            <div class="thisOrder orangebtn roundedless text-center" onclick="signupCheckout('<?=$_SESSION['tagId']?>', '<?=$_SESSION['listId']?>')">Continue...</div>
        </div>
        <div class="modal-footer order-modal-footer">
            <p>We will use your email to contact you about your order.<br />
                Your information is safe and secure and is governed by the terms of our Privacy Policy.<br />
                <?php if($_SESSION['showDoNotSale']) {?>
                    <input type="checkbox" name="do_not_sale" id="do_not_sale" /> <span style="font-size: 14px; position: relative; top: 1px;">Do Not Share My Data With A 3rd Party</span>
                <?php } ?>
            </p>
        </div>
    </div>
</div>