<?php
define('ROOT', $_SERVER['DOCUMENT_ROOT']); 
require_once (ROOT.'/includes/configs.php');

$Title = 'Page Not Found';
$Body = 'funnel upsell';
require_once(ROOT.'/themes/'.THEME.'/head.php');
require_once(ROOT.'/themes/'.THEME.'/header.php');
?>

<div class="container white">
	<div class="salescopy" style="text-align: center">
            <h3>Ahhhh! This page does not exist.</h3>
            <p>Not to worry. You can either head back to our <a href="/">homepage</a>, or check out the links below<br>
                to see if you can find what you are looking for</p>

            <p style="padding:0px 7%">If you are seeing this page directly after a purchase, there has been a website error, please contact our support staff.</p>

            <img src="<?=CDN10X?>/images/404.jpg" style="display:block; margin: auto">
        
        <div style="list-style:none; font-size:150%; line-height:150%; text-align:center">
            <?php if(ERROR_PAGE != '') {
                echo '<a href="/news/' . $FunnelId . '/' . ERROR_PAGE . '" style="cursor:pointer">Order Now!</a> &nbsp; | &nbsp;';
            } ?>
            <a onclick="openModal('footer/contact.php')">Contact Support</a> &nbsp; | &nbsp;
            <a href="/news/99/thankyou">Thank You Page</a>
        </div>   
       
	</div><!-- close salescopy -->
    <script>heap.track('404 Page', {'Requested Page': '<?=$_GET['p']?>'});</script>
</div>
        
    <!-- always get the global footer, we can change the way it looks with
    css and php variables. It it needed on all files -->
    <?php require_once(ROOT.'/themes/'.THEME.'/footer.php'); ?>
	

</body>
</html>


