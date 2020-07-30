<?php
/*Clear Cart*/
unset($_SESSION['cart']);
unset($_SESSION['cartcount']);

### OFFER DETAILS ###
$OfferType = 'front';
$skipEmailModal = 1;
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

//4-Count AS
$productnamesAS4=array($ProdName . ' (' . $QtyBest . '-' . $ProdType . 's, Autoship)');
$skuAS4=array($Sku);
$priceAS4=array($PriceBest);
$qtyAS4=array($QtyBest);
$shippingAS4=array($ShippingAS);
$subscriptionAS4=array($SubBest);
$monthlyAS4=array($PriceASBest);

//2-Count AS
$productnamesAS2=array($ProdName . ' (' . $QtyGood . '-' . $ProdType . 's, Autoship)');
$skuAS2=array($Sku);
$priceAS2=array($PriceASGood);
$qtyAS2=array($QtyGood);
$shippingAS2=array($ShippingAS);
$subscriptionAS2=array($SubGood);
$monthlyAS2=array($PriceASGood);

//1-Count AS
$productnamesAS1=array($ProdName . ' (' . $QtyReg . '-' . $ProdType . ', Autoship)');
$skuAS1=array($Sku);
$priceAS1=array($PriceASReg);
$qtyAS1=array($QtyReg);
$shippingAS1=array($ShippingAS);
$subscriptionAS1=array($SubReg);
$monthlyAS1=array($PriceASReg);

//4-Count
$productnames4=array($ProdName . ' (' . $QtyBest . '-' . $ProdType . 's)');
$sku4=array($Sku);
$price4=array($PriceBest);
$qty4=array($QtyBest);
$shipping4=array($Shipping);
$subscription4=array(0);
$monthly4=array(0);

//2-Count AS
$productnames2=array($ProdName . ' (' . $QtyGood . '-' . $ProdType . 's)');
$sku2=array($Sku);
$price2=array($PriceGood);
$qty2=array($QtyGood);
$shipping2=array($Shipping);
$subscription2=array(0);
$monthly2=array(0);

//1-Count AS
$productnames1=array($ProdName . ' (' . $QtyReg . '-' . $ProdType . ')');
$sku1=array($Sku);
$price1=array($PriceReg);
$qty1=array($QtyReg);
$shipping1=array($Shipping);
$subscription1=array(0);
$monthly1=array(0);

$override=array(1);

require_once(ROOT . '/includes/page_template_parts/multi-json-order-logic-front.php');
?>

<?php if(!isset($_GET['nofade'])) { ?>
    <style>
        .hideit		{ display:none}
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

<?php
$video = 'https://ph-video-backup.s3.amazonaws.com/113757669.mp4';
$controls = false;
$autoplay = false;
$startimg="https://cdn.primalhealthcrm.com/images/tub-version-one-start.png";
$endimg="https://cdn.primalhealthcrm.com/images/tub-version-one-end.png";
$cookiename="G4X-v1";
$btndrop="100";
?>
<div id="videoWrapper" class="video">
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
</div>
