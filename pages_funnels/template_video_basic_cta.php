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
$video = 'https://gluco4x.s3.us-east-2.amazonaws.com/FE+VSL+V1+-+1A.mp4';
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
    <img src="<?=CDN?>/images/bps-buybtn-test.jpg" class="d-block mx-auto" style="cursor:pointer; width: 100%; max-width:437px" onclick="addItem('jsondata', 0); openModal('vsl_optin_ns.php')"  />
</div>