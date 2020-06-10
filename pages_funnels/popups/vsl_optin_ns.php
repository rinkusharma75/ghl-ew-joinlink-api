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
    $_SESSION['tagId'] = 1404;
}
if(!isset($_SESSION['listId'])) {
    $_SESSION['listId'] = 106676;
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
.greentop	{ background:#003d60; color:#FFF; padding:15px; text-align:center; font-weight:bold; font-size:130%; border-bottom:1px solid #919090;}
#email		{ width:80%; font-size:120%; padding:10px 4px; margin:auto; text-align:center; display:block; border: 1px solid #999; color: #999; }
.thisOrder	{ width:80%; padding:20px 4px; font-size:210%; margin:5px auto 10px }
.notice		{ margin:0 30px;}
.noticeFix 	{z-index: 1055;}
.modal {background:rgba(0,0,0,.5)};
</style>


<div class="modal-dialog" role="document">
        <div class="modal-content pop-container">
        	 <div class="modal-header greentop">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                Begin Order Process!
            </div>
           
          	<div class="modal-body">
                <div class="alert alert-warning email_notice"></div>
     			
                
                <!-- check out code -->
				<form method="post" id="checkout" action="<?=$_SESSION['secureUrl']?>" >
					<input type="text" name="email" id="email" placeholder="Enter Your BEST Email" class="textField roundedless">
				</form>
				<br />
                <!-- Close checkout code -->
						  
                
                <div class="thisOrder orangebtn roundedless text-center" onclick="signupCheckout('<?=$_SESSION['tagId']?>', '<?=$_SESSION['listId']?>')">Continue...</div>
                
          	</div>
            <div class="modal-footer" style="text-align:center;">
                
                <p style="color:#5aa4c2;">
                   	Valid email is required for purchase. <br>
					We hate SPAM and promise to keep your email address safe.
                </p>
            </div>
        </div>
      </div>