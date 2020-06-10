<?php
/*Clear Cart*/
unset($_SESSION['cart']);
unset($_SESSION['cartcount']);

### OFFER DETAILS ###
$headingText = 'Month Supply';
$Sku = 'Gluco4X';
$ProdName = 'Gluco4X';
$ProdType = 'bottle';
$QtyBest = 4;
$QtyGood = 2;
$QtyReg = 1;
$ProdImgBest = '/images/gluco4x-4.png';
$ProdImgGood = '/images/gluco4x-2.png';
$ProdImgReg = '/images/gluco4x-1.png';
$PriceASBest = '44.96';
$PriceASGood = '53.96';
$PriceASReg = '62.96';
$PriceBest = '49.95';
$PriceGood = '59.95';
$PriceReg = '69.95';
$SaveASBest = 36;
$SaveASGood = 23;
$SaveASReg = 10;
$SaveBest = 29;
$SaveGood = 14;
$SaveReg = 0;
$SubBest = 30;
$SubGood = 29;
$SubReg = 28;
$Shipping = 1;
$ShippingAS = 0;
?>

<?php if(!isset($_GET['nofade'])) { ?>
    <style>
        .salescopy .hideit		{ display:none}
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

<?php require_once (ROOT . '/includes/page_template_parts/upsell-progress.php') ?>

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
    <?php require_once (ROOT . '/includes/page_template_parts/grid-order-widget.php') ?>

    <div id="guarantee-box" class="row">
        <div class="col-md-3">
            <img class="d-block img-fluid" src="<?=CDN?>/images/money-back-seal.png"/>
        </div>
        <div class="col-md-9">
            <h3>And yes, of course this special offer is backed by our same 60-day no-questions asked money-back guarantee.</h3>
        </div>
    </div>

    <p id="NoThanksWrapper" style="font-size: 16px; text-align: center">
        No thanks text here. <a id="NoThanks" href="rotate_funnel">Please continue with my order.</a>
    </p>

</div>