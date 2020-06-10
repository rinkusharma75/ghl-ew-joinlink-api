<?php
/*Clear Cart*/
unset($_SESSION['cart']);
unset($_SESSION['cartcount']);

### OFFER DETAILS ###
$productnames=array('Smart Blood Sugar');
$sku=array('SBS-Book');
$price=array(27);
$qty=array(1);
$shipping=array(1);
$subscription=array(0);
$monthly=array(0);
$override=array(1);
$_SESSION['coupon']=0;
?>

<?php if(!isset($_GET['nofade'])) { ?>
    <style>
        .hideit		{ display:none}
    </style>
<?php } ?>

<style>
    .widget-product-image-reg {
        width: 117px;
    }
    .widget-product-image-good {
        width: 214px;
    }
</style>

<?php
#############################
### Video Autostart       ###
#############################
if(isset($_GET['ap'])){
    $ap = $_GET['ap'];

    if($ap == '000'){
        $autoStart = "false";
    }elseif($ap == '001'){
        $autoStart = "true";
    }
} else {
    if($mobile){
        $autoStart = "false";
    } else {
        $autoStart = "true";
    }

}
#############################
### MOBILE controls       ###
#############################
if($mobile){
    $playerControls = "true";
    $startimgurl = CDN.'/ts/ani-player.gif';
} else {
    $playerControls = "false";
}
$videoid="5604353486001";
$controls=$playerControls;
$autoplay=$autoStart;
$startimgurl = CDN.'/images/4-worst-drugs-47-v3-w:intro-start.png';
$endimg=CDN.'/images/4-worst-drugs-47-v3-w-intro-end.png';
$cookiename="BPS-4drugs-STK-VSL-";
$btndrop="1175";
$btndroprtn="500";
require_once(ROOT . "/includes/video_player_brightcove.php");
?>
<!-- done with player -->

<div class="replayLink" onclick="seekTo('0')"><span>(Start Video From The Beginning)</span></div>

<div class="hideit">
    <img src="<?=CDN?>/images/bps-buybtn-test.jpg" class="d-block mx-auto" style="cursor:pointer; width: 100%; max-width:437px" onclick="addItem('jsondata', 0); openModal('vsl_optin_ns.php')"  />
</div>