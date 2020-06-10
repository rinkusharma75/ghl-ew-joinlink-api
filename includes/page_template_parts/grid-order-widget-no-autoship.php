<style type="text/css">
    /*Overrides default widget styles*/
    .widget-product-standard-wrapper {
        display: block !important;
    }
    .widget-no-save-price {
        margin-bottom: 48px;
    }
    .mobile-order-option-standard {
        display: block !important;
    }
</style>
<?php if(isset($OfferType)) {
    if($OfferType == 'front') {
        $standardButton = CDN . '/images/order-now-60days.png';
    }
    else {
        $standardButton = CDN . '/images/add-order-60dayslg.png';
    }
} else {
    $standardButton = CDN . '/images/add-order-60dayslg.png';
}
?>
<!-- Mobile Offer Grid -->
<div class="mobile-order-section">
    <div class="row mobile-order-widget">
        <!--6 Month Supply Widget-->
        <div class="col-md-12 mobile-order-option mobile-order-option-qty mobile-option-best mobile-option-active">
            <input type="radio" class="mobile-qty-option<?=$showGridTotals ? '-total-price' : ''?>" id="mobile-six-container" name="mobile-quantity" value="6" checked="checked">
            <label class="mobile-six-container" for="mobile-six-container">
                <span class="mobile-qty-heading">6-Month Supply</span><br />
                <span class="mobile-order-option-standard">
                        <span class="mobile-qty-price">$<?=$Price6?> each</span> <span class="mobile-qty-saves">(saves <?=$Save6?>%)</span>
                    <?php if($showGridTotals) { ?>
                        <br /><span class="mobile-qty-total-price">$<?=number_format($Price6 * 6, 2)?> Total</span>
                    <?php } ?>
                    </span>
            </label>
            <br />
            <div class="mobile-option-popular">Most Popular &amp; Biggest Savings</div>
        </div>
        <!--3 Month Supply Widget-->
        <div class="col-md-12 mobile-order-option mobile-order-option-qty">
            <input type="radio" class="mobile-qty-option<?=$showGridTotals ? '-total-price' : ''?>" id="mobile-three-container" name="mobile-quantity" value="3">
            <label class="mobile-three-container" for="mobile-three-container">
                <span class="mobile-qty-heading">3-Month Supply</span><br />
                <span class="mobile-order-option-standard">
                        <span class="mobile-qty-price">$<?=$Price3?> each</span> <span class="mobile-qty-saves">(saves <?=$Save3?>%)</span>
                    <?php if($showGridTotals) { ?>
                        <br /><span class="mobile-qty-total-price">$<?=number_format($Price3 * 3, 2)?> Total</span>
                    <?php } ?>
                    </span>
            </label>
        </div>
        <!--1 Month Supply Widget-->
        <div class="col-md-12 mobile-order-option mobile-order-option-qty">
            <input type="radio" class="mobile-qty-option" id="mobile-one-container" name="mobile-quantity" value="1">
            <label class="mobile-one-container" for="mobile-one-container">
                <span class="mobile-qty-heading">1-Month Supply</span><br />
                <span class="mobile-order-option-standard">
                        <span class="mobile-qty-price">$<?=$Price1?></span> <?=$Save1 > 0 ? '<span class="mobile-qty-saves">(saves <' . $Save1 . '%)</span>' : '' ?>
                    </span>
            </label>
        </div>
    </div>
    <img class="mobile-widget-product-cart buymobile buy-standard" src="<?=$standardButton?>">
</div>

<!-- Standard Offer Grid -->
<div class="row widget-product-grid-wrapper">
    <!--1 Month Supply Widget-->
    <div class="col-md-4 widget-product">
        <div class="widget-product-grid widget-product-margin-top">
            <h3 class="widget-product-title">1 Month Supply</h3>
            <img class="widget-product-image widget-product-image-1" src="<?=$ProdImg1?>">
            <div class="widget-product-standard-wrapper">
                <p class="widget-product-price widget-no-save-price <?=$showGridTotals ? 'widget-product-full-price-spacer' : ''?>">$<?=$Price1?> per <?=$ProdType?></p>
                <?=$Save1 > 0 ? '<p class="widget-product-save">Save ' . $Save1 . '%</p>' : '';?>
                <img class="widget-product-cart" src="<?=$standardButton?>" onclick="buyStandard(1)">
            </div>
        </div>
    </div>
    <!--3 Month Supply Widget-->
    <div class="col-md-4 widget-product">
        <div class="widget-product-popular widget-product-shadow">MOST POPULAR!</div>
        <div class="widget-product-grid widget-product-shadow">
            <h3 class="widget-product-title">3 Month Supply</h3>
            <img class="widget-product-image widget-product-image-3" src="<?=$ProdImg3?>">
            <div class="widget-product-standard-wrapper">
                <p class="widget-product-popular-price">$<?=$Price3?> per <?=$ProdType?></p>
                <?php if($showGridTotals) { ?>
                    <p class="widget-product-full-price">$<?=number_format($Price3 * 3, 2)?> Total</p>
                <?php } ?>
                <p class="widget-product-save">Save <?=$Save3?>%</p>
                <img class="widget-product-cart" src="<?=$standardButton?>" onclick="buyStandard(3)">
            </div>
        </div>
    </div>
    <!--6 Month Supply Widget-->
    <div class="col-md-4 widget-product">
        <div class="widget-product-grid widget-product-margin-top">
            <h3 class="widget-product-title">6 Month Supply</h3>
            <img class="widget-product-image widget-product-image-6" src="<?=$ProdImg6?>">
            <div class="widget-product-standard-wrapper">
                <p class="widget-product-price">$<?=$Price6?> per <?=$ProdType?></p>
                <?php if($showGridTotals) { ?>
                    <p class="widget-product-full-price">$<?=number_format($Price6 * 6, 2)?> Total</p>
                <?php } ?>
                <p class="widget-product-save">Save <?=$Save6?>%</p>
                <img class="widget-product-cart" src="<?=$standardButton?>" onclick="buyStandard(6)">
            </div>
        </div>
    </div>
</div>

<?php
# Just add this php code to create the buy button
# Shipping and everything after is not required, unless you want to change default values
# ButtonUpsale(NextUrl, ProductName, Sku, Price, Shipping, $Qty, $Subscription, $Monthly);
ButtonUpsale('rotate_funnel', $ProdName . ' (1-count)', $Sku, $Price1, 1, 1, 0, 0);
?>

<script type="text/javascript">
    //mobile options
    jQuery('.mobile-qty-option').change(function() {
        jQuery('.mobile-order-option-qty').removeClass('mobile-option-active');
        jQuery(this).parent().addClass('mobile-option-active');
    });
    jQuery('.buymobile').click(function() {
        let orderQty = jQuery('input[name="mobile-quantity"]:checked').val();
        orderQty = parseInt(orderQty);
        buyStandard(orderQty);
    });

    function buyStandard(amount) {
        let offerType = '<?=isset($OfferType) ? $OfferType : "upsell"?>';
        let skipEmailModal = <?=isset($skipEmailModal) ? $skipEmailModal : 1?>;
        switch(amount) {
            case 1:
                // 1 count
                if(offerType == 'front') {
                    //FE Order
                    addItem('jsondata', skipEmailModal);
                }
                else {
                    //Upsell Order
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (1-Count)', '<?=$Sku?>', <?=$Price1?>, 1, 1, 0, 0);
                }

                break;
            case 3:
                // 3 count
                if(offerType == 'front') {
                    //FE Order
                    addItem('jsondata3', skipEmailModal);
                }
                else {
                    //Upsell Order
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (3-Count)', '<?=$Sku?>', <?=$Price3?>, 1, 3, 0, 0);
                }
                break;
            case 6:
                // 6 count
                if(offerType == 'front') {
                    //FE Order
                    addItem('jsondata6', skipEmailModal);
                }
                else {
                    //Upsell Order
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (6-Count)', '<?=$Sku?>', <?=$Price6?>, 1, 6, 0, 0);
                }
                break;
        }
    }
</script>