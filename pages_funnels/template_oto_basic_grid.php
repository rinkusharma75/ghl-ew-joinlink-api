<?php
/*Clear Cart*/
unset($_SESSION['cart']);
unset($_SESSION['cartcount']);

### OFFER DETAILS ###
$headingText = 'Month Supply';
$Sku = '10XProduct';
$ProdName = '10XProduct';
$ProdType = 'bottle';
$QtyBest = 4;
$QtyGood = 2;
$QtyReg = 1;
$ProdImgBest = CDN . '/images/10x-btl4.png';
$ProdImgGood = CDN . '/images/10x-btl2.png';
$ProdImgReg = CDN . '/images/10x-btl1.png';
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
        width: 88px;
    }
    .widget-product-image-good {
        width: 177px;
    }
</style>

<?php require_once (ROOT . '/includes/page_template_parts/upsell-progress.php') ?>

<?php
$video = 'https://ph-video-backup.s3.amazonaws.com/113757669.mp4';
$controls = false;
$autoplay = false;
$startimg="https://cdn.primalhealthcrm.com/images/tub-version-one-start.png";
$endimg="https://cdn.primalhealthcrm.com/images/tub-version-one-end.png";
$cookiename="G4X-v1";
$btndrop="100";
?>
<div id="videoWrapper">
    <div id="videoStartImg" class="videoImg"><img src="<?=$startimg?>" alt=""/></div>
    <video id="mainVideo" <?=$controls ? 'controls' : ''?> <?=$autoplay ? 'autoplay' : ''?>>
        <source src="<?=$video?>" type="video/mp4">
    </video>
    <div id="playButton" class="videoControlButton"><i class="fa fa-play"></i></div>
    <div id="pauseButton" class="videoControlButton"><i class="fa fa-pause"></i></div>
    <div id="restartButton" class="videoControlButton"><i class="fa fa-undo-alt"></i></div>
    <div id="videoEndImg" class="videoImg"><img src="<?=$endimg?>" alt=""/></div>
</div>
<?php require_once(ROOT . '/includes/video_player_basic.php');?>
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