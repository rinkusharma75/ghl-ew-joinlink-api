<style type="text/css">
    .qty-saves-dollar {
        font-size: 15px;
        font-weight: bold;
        color: #328c0a;
        position: relative;
        top: -2px;
    }
    .mobile-qty-option-save-totals {
        top: -28px;
    }
    .widget-product-popular {
        border: 2px solid #328c0a !important;
        background: #328c0a;
    }
    .option-best-std {
        border: 2px dashed #328c0a !important;
        border-top: none !important;
        background: #f0f9e9;
    }
    <?php if(!$SaveReg || $SaveReg === 0) { ?>
    .widget-product-standard-text-no-save-full-price {
        margin: 52px 0;
    }
    <?php } else { ?>
    .widget-product-standard-text-no-save-full-price {
        margin: 21px 0;
    }
    <?php } ?>
</style>
<?php if(isset($OfferType)) {
    if($OfferType == 'front') {
        $standardButton = '/images/order-now-gold-1.png';
    }
    else {
        $standardButton = '/images/add-to-order-gold-1.png';
    }
} else {
    $standardButton = '/images/subscribe-now-gold-1.png';
}
$subButton = '/images/subscribe-now-gold-1.png';
?>
<!-- Mobile Offer Grid -->
<div class="mobile-order-section">
    <h5 class="mobile-order-section-header">Step 1: Choose Quantity Discount</h5>
    <div class="row mobile-order-widget">
        <!--Best Widget-->
        <div class="col-md-12 mobile-order-option mobile-order-option-qty mobile-option-best mobile-option-active">
            <input type="radio" class="mobile-qty-option<?=$showGridTotals ? '-total-price' : ''?>" id="mobile-best-container" name="mobile-quantity" value="6" checked="checked">
            <label class="mobile-best-container" for="mobile-best-container">
                <span class="mobile-qty-heading"><?=$QtyBest?>-<?=$headingText?></span><br />
                <span class="mobile-order-option-autoship">
                        <span class="mobile-qty-price">$<?=$PriceASBest?> each</span> <span class="mobile-qty-saves">(saves <?=$SaveASBest?>%)</span>
                    <?php if($showGridTotals) { ?>
                        <br /><span class="mobile-qty-total-price">$<?=number_format($PriceASBest * $QtyBest, 2)?> Total</span>
                    <?php } ?>
                    <?php if($showGridSaveTotals) { ?>
                        <span class="qty-saves-dollar">($<?=$SaveTotalASBest?> Savings!)</span>
                    <?php }?>
                    </span>
                <span class="mobile-order-option-standard">
                        <span class="mobile-qty-price">$<?=$PriceBest?> each</span> <span class="mobile-qty-saves">(saves <?=$SaveBest?>%)</span>
                    <?php if($showGridTotals) { ?>
                        <br /><span class="mobile-qty-total-price">$<?=number_format($PriceBest * $QtyBest, 2)?> Total</span>
                    <?php } ?>
                    <?php if($showGridSaveTotals) { ?>
                        <span class="qty-saves-dollar">($<?=$SaveTotalBest?> Savings!)</span>
                    <?php }?>
                    </span>
            </label>
            <br />
            <div class="mobile-option-popular">Most Popular &amp; Biggest Savings</div>
        </div>
        <!--Good Widget-->
        <div class="col-md-12 mobile-order-option mobile-order-option-qty">
            <input type="radio" class="mobile-qty-option<?=$showGridTotals ? '-total-price' : ''?>" id="mobile-good-container" name="mobile-quantity" value="3">
            <label class="mobile-good-container" for="mobile-good-container">
                <span class="mobile-qty-heading"><?=$QtyGood?>-<?=$headingText?></span><br />
                <span class="mobile-order-option-autoship">
                        <span class="mobile-qty-price">$<?=$PriceASGood?> each</span> <span class="mobile-qty-saves">(saves <?=$SaveASGood?>%)</span>
                    <?php if($showGridTotals) { ?>
                        <br /><span class="mobile-qty-total-price">$<?=number_format($PriceASGood * $QtyGood, 2)?> Total</span>
                    <?php } ?>
                    <?php if($showGridSaveTotals) { ?>
                        <span class="qty-saves-dollar">($<?=$SaveTotalASGood?> Savings!)</span>
                    <?php }?>
                    </span>
                <span class="mobile-order-option-standard">
                        <span class="mobile-qty-price">$<?=$PriceGood?> each</span> <span class="mobile-qty-saves">(saves <?=$SaveGood?>%)</span>
                    <?php if($showGridTotals) { ?>
                        <br /><span class="mobile-qty-total-price">$<?=number_format($PriceGood * $QtyGood, 2)?> Total</span>
                    <?php } ?>
                    <?php if($showGridSaveTotals) { ?>
                        <span class="qty-saves-dollar">($<?=$SaveTotalGood?> Savings!)</span>
                    <?php }?>
                    </span>
            </label>
        </div>
        <!--Regular Widget-->
        <div class="col-md-12 mobile-order-option mobile-order-option-qty">
            <input type="radio" class="mobile-qty-option <?=$showGridSaveTotals ? 'mobile-qty-option-save-totals' : ''?>" id="mobile-reg-container" name="mobile-quantity" value="1">
            <label class="mobile-reg-container" for="mobile-reg-container">
                <span class="mobile-qty-heading"><?=$QtyReg?>-<?=$headingText?></span><br />
                <span class="mobile-order-option-autoship">
                        <span class="mobile-qty-price">$<?=$PriceASReg?></span> <span class="mobile-qty-saves">(saves <?=$SaveASReg?>%)</span>
                    <?php if($showGridSaveTotals) { ?>
                        <span class="qty-saves-dollar"><br />($<?=$SaveTotalASReg?> Savings!)</span>
                    <?php }?>
                    </span>
                <span class="mobile-order-option-standard">
                        <span class="mobile-qty-price">$<?=$PriceReg?></span> <?=$SaveReg > 0 ? '<span class="mobile-qty-saves">(saves <' . $SaveReg . '%)</span>' : '' ?>
                    <?php if($showGridSaveTotals && $SaveTotalReg != '') { ?>
                        <span class="qty-saves-dollar"><br />($<?=$SaveTotalReg?> Savings!)</span>
                    <?php }?>
                    </span>
            </label>
        </div>
    </div>

    <h5 class="mobile-order-section-header">Step 2: Select Delivery Preference</h5>

    <div class="row mobile-order-widget">
        <div class="col-md-12 mobile-order-option mobile-order-option-ship mobile-option-active">
            <input type="radio" class="mobile-offer-ship-option" id="mobile-offer-autoship" name="mobile-shipping" value="1" checked="checked">
            <label for="mobile-offer-autoship"><span class="mobile-offer-qty-heading">Auto-refill Price</span><br /><span class="mobile-offer-qty-saves">Save 10% + Free Shipping</span></label><br />
            <div class="mobile-offer-ship-copy">Save 10% Extra Today and on Refills and Lock in Free Shipping for Life - <a name="mobile-offer-ar-modal" onclick="openModal('auto-refill.php')">Learn More</a></div>
        </div>
        <div class="col-md-12 mobile-order-option mobile-order-option-ship">
            <input type="radio" class="mobile-offer-ship-option" id="mobile-offer-standard" name="mobile-shipping" value="0">
            <label for="mobile-offer-standard"><span class="mobile-offer-qty-heading">One-time Purchase</span></label><br />
            <span class="mobile-offer-stdsave">Choose our Auto-refill option <br />for our LOWEST price</span>
        </div>
    </div>

    <img class="mobile-widget-product-cart buymobile buy-standard" src="<?=$standardButton?>" style="display: none;">
    <img class="mobile-widget-product-cart buymobile buy-autoship" src="<?=$subButton?>">
</div>

<!-- Standard Offer Grid -->
<div class="row widget-product-grid-wrapper">
    <!--Regular Widget-->
    <div class="col-md-4 widget-product">
        <div class="widget-product-grid widget-product-margin-top">
            <h3 class="widget-product-title"><?=$QtyReg?>-<?=$headingText?></h3>
            <a class="widget-product-modal-link" name="ar-modal" onclick="openModal('auto-refill.php')">with AutoRefill</a>
            <img class="widget-product-image widget-product-image-reg" src="<?=$ProdImgReg?>">
            <form class="widget-product-offer-select">
                <div class="widget-product-radio-wrapper">
                    <label class="widget-product-radio-autorefill widget-product-radio-selected"><input type="radio" name="chkradio" checked="checked"><span>AutoRefill Price - Best Value!</span></label>
                </div>
                <div class="widget-product-radio-wrapper">
                    <label class="widget-product-radio-standard"><input type="radio" name="chkradio"><span>One-time delivery price</span></label>
                </div>
            </form>
            <div class="widget-product-autorefill-wrapper">
                <p class="widget-product-price <?=$showGridTotals ? 'widget-product-full-price-spacer' : ''?>">$<?=$PriceASReg?> per <?=$ProdType?></p>
                <p class="widget-product-save">
                    Save <?=$SaveASReg?>% + Free Shipping!
                    <?php if($showGridSaveTotals) { echo '<br /> $' . $SaveTotalASReg . ' Savings!'; }?>
                </p>
                <p class="widget-product-autorefill-text">By clicking "Subscribe Now" I will be enrolled in <a name="ar-modal" onclick="openModal('auto-refill.php')">AutoRefill</a> and receive a new supply every month. I can easily cancel at anytime.</p>
                <img class="widget-product-cart" src="<?=$subButton?>" onclick="buySubscribe(<?=$QtyReg?>)">
            </div>
            <div class="widget-product-standard-wrapper">
                <p class="widget-product-price <?=$showGridTotals ? 'widget-product-full-price-spacer' : ''?>">$<?=$PriceReg?> per <?=$ProdType?></p>
                <?php if($SaveReg > 0) { ?>
                    <p class="widget-product-save">
                        Save <?=$SaveReg?>%
                        <?php if($showGridSaveTotals && $SaveTotalReg != '') { echo '<br /> $' . $SaveTotalReg . ' Savings!'; }?>
                    </p>
                <?php } ?>
                <p class="widget-product-standard-text-no-save<?=$showGridTotals ? '-full-price' : ''?>">Choose AutoRefill option for our LOWEST price</p>
                <img class="widget-product-cart" src="<?=$standardButton?>" onclick="buyStandard(<?=$QtyReg?>)">
            </div>
        </div>
    </div>
    <!--Best Widget-->
    <div class="col-md-4 widget-product">
        <div class="widget-product-popular widget-product-shadow">MOST POPULAR!</div>
        <div class="widget-product-grid widget-product-shadow option-best-std">
            <h3 class="widget-product-title"><?=$QtyBest?>-<?=$headingText?></h3>
            <a class="widget-product-modal-link" name="ar-modal" onclick="openModal('auto-refill.php')">with AutoRefill</a>
            <img class="widget-product-image widget-product-image-best" src="<?=$ProdImgBest?>">
            <form class="widget-product-offer-select">
                <div class="widget-product-radio-wrapper">
                    <label class="widget-product-radio-autorefill widget-product-radio-selected"><input type="radio" name="chkradio" checked="checked"><span>AutoRefill Price - Best Value!</span></label>
                </div>
                <div class="widget-product-radio-wrapper">
                    <label class="widget-product-radio-standard"><input type="radio" name="chkradio"><span>One-time delivery price</span></label>
                </div>
            </form>
            <div class="widget-product-autorefill-wrapper">
                <p class="widget-product-popular-price">$<?=$PriceASBest?> per <?=$ProdType?></p>
                <?php if($showGridTotals) { ?>
                    <p class="widget-product-full-price">$<?=number_format($PriceASBest * $QtyBest, 2)?> Total</p>
                <?php } ?>
                <p class="widget-product-save">
                    Save <?=$SaveASBest?>% + Free Shipping!
                    <?php if($showGridSaveTotals) { echo '<br /> $' . $SaveTotalASBest . ' Savings!'; }?>
                </p>
                <p class="widget-product-autorefill-text">By clicking "Subscribe Now" I will be enrolled in <a name="ar-modal" onclick="openModal('auto-refill.php')">AutoRefill</a> and receive a new supply every 6 months. I can easily cancel at anytime.</p>
                <img class="widget-product-cart" src="<?=$subButton?>" onclick="buySubscribe(<?=$QtyBest?>)">
            </div>
            <div class="widget-product-standard-wrapper">
                <p class="widget-product-popular-price">$<?=$PriceBest?> per <?=$ProdType?></p>
                <?php if($showGridTotals) { ?>
                    <p class="widget-product-full-price">$<?=number_format($PriceBest * $QtyBest, 2)?> Total</p>
                <?php } ?>
                <p class="widget-product-save">
                    Save <?=$SaveBest?>%
                    <?php if($showGridSaveTotals) { echo '<br /> $' . $SaveTotalBest . ' Savings!'; }?>
                </p>
                <p class="widget-product-standard-text">Choose AutoRefill option for our LOWEST price</p>
                <img class="widget-product-cart" src="<?=$standardButton?>" onclick="buyStandard(<?=$QtyBest?>)">
            </div>
        </div>
    </div>
    <!--Good Widget-->
    <div class="col-md-4 widget-product">
        <div class="widget-product-grid widget-product-margin-top">
            <h3 class="widget-product-title"><?=$QtyGood?>-<?=$headingText?></h3>
            <a class="widget-product-modal-link" name="ar-modal" onclick="openModal('auto-refill.php')">with AutoRefill</a>
            <img class="widget-product-image widget-product-image-good" src="<?=$ProdImgGood?>">
            <form class="widget-product-offer-select">
                <div class="widget-product-radio-wrapper">
                    <label class="widget-product-radio-autorefill widget-product-radio-selected"><input type="radio" name="chkradio" checked="checked"><span>AutoRefill Price - Best Value!</span></label>
                </div>
                <div class="widget-product-radio-wrapper">
                    <label class="widget-product-radio-standard"><input type="radio" name="chkradio"><span>One-time delivery price</span></label>
                </div>
            </form>
            <div class="widget-product-autorefill-wrapper">
                <p class="widget-product-price">$<?=$PriceASGood?> per <?=$ProdType?></p>
                <?php if($showGridTotals) { ?>
                    <p class="widget-product-full-price">$<?=number_format($PriceASGood * $QtyGood, 2)?> Total</p>
                <?php } ?>
                <p class="widget-product-save">
                    Save <?=$SaveASGood?>% + Free Shipping!
                    <?php if($showGridSaveTotals) { echo '<br /> $' . $SaveTotalASGood . ' Savings!'; }?>
                </p>
                <p class="widget-product-autorefill-text">By clicking "Subscribe Now" I will be enrolled in <a name="ar-modal" onclick="openModal('auto-refill.php')">AutoRefill</a> and receive a new supply every 3 months. I can easily cancel at anytime.</p>
                <img class="widget-product-cart" src="<?=$subButton?>" onclick="buySubscribe(<?=$QtyGood?>)">
            </div>
            <div class="widget-product-standard-wrapper">
                <p class="widget-product-price">$<?=$PriceGood?> per <?=$ProdType?></p>
                <?php if($showGridTotals) { ?>
                    <p class="widget-product-full-price">$<?=number_format($PriceGood * $QtyGood, 2)?> Total</p>
                <?php } ?>
                <p class="widget-product-save">
                    Save <?=$SaveGood?>%
                    <?php if($showGridSaveTotals) { echo '<br /> $' . $SaveTotalGood . ' Savings!'; }?>
                </p>
                <p class="widget-product-standard-text">Choose AutoRefill option for our LOWEST price</p>
                <img class="widget-product-cart" src="<?=$standardButton?>" onclick="buyStandard(<?=$QtyGood?>)">
            </div>
        </div>
    </div>
</div>

<?php
# Just add this php code to create the buy button
# Shipping and everything after is not required, unless you want to change default values
# ButtonUpsale(NextUrl, ProductName, Sku, Price, Shipping, $Qty, $Subscription, $Monthly);
ButtonUpsale('rotate_funnel', $ProdName . ' (' . $QtyReg . '-' . $ProdType . ')', $Sku, $PriceReg, 1, 1, 0, 0);
?>

<script type="text/javascript">
    //show and hide pricing grid options
    jQuery('.widget-product-radio-standard').click(function(){
        jQuery(this).addClass('widget-product-radio-selected');
        jQuery(this).parent().prev('.widget-product-radio-wrapper').children('.widget-product-radio-autorefill').removeClass('widget-product-radio-selected');
        jQuery(this).parent().siblings('.widget-product-radio-wrapper .widget-product-radio-autorefill').removeClass('widget-product-radio-selected');
        jQuery(this).parent().parent().siblings('.widget-product-autorefill-wrapper').hide();
        jQuery(this).parent().parent().siblings('.widget-product-standard-wrapper').show();
        jQuery(this).parent().parent().siblings('.widget-product-modal-link').css('visibility', 'hidden');
    });
    jQuery('.widget-product-radio-autorefill').click(function(){
        jQuery(this).addClass('widget-product-radio-selected');
        jQuery(this).parent().next('.widget-product-radio-wrapper').children('.widget-product-radio-standard').removeClass('widget-product-radio-selected');
        jQuery(this).parent().parent().siblings('.widget-product-standard-wrapper').hide();
        jQuery(this).parent().parent().siblings('.widget-product-autorefill-wrapper').show();
        jQuery(this).parent().parent().siblings('.widget-product-modal-link').css('visibility', 'visible');
    });

    //mobile options
    jQuery('#mobile-offer-autoship').click(function() {
        jQuery('.mobile-order-option-standard, .mobile-offer-stdsave, .buy-standard').hide();
        jQuery('.mobile-order-option-autoship, .buy-autoship').show();
        <?php if($showGridSaveTotals && $SaveTotalReg == '') { ?>
        //reposition the qty 1 radio option because we have no third line
        jQuery('#mobile-one-container').addClass('mobile-qty-option-save-totals');
        <?php } ?>
    });
    jQuery('#mobile-offer-standard').click(function() {
        jQuery('.mobile-order-option-autoship, .buy-autoship').hide();
        jQuery('.mobile-order-option-standard, .buy-standard').show();
        jQuery('.mobile-offer-stdsave').css('display', 'inline-block');
        <?php if($showGridSaveTotals && $SaveTotalReg == '') { ?>
        //reposition the qty 1 radio option because we have no third line
        jQuery('#mobile-one-container').removeClass('mobile-qty-option-save-totals');
        <?php } ?>
    });
    jQuery('.mobile-qty-option, .mobile-qty-option-total-price').change(function() {
        jQuery('.mobile-order-option-qty').removeClass('mobile-option-active');
        jQuery(this).parent().addClass('mobile-option-active');
    });
    jQuery('.mobile-offer-ship-option').change(function() {
        jQuery('.mobile-order-option-ship').removeClass('mobile-option-active');
        jQuery(this).parent().addClass('mobile-option-active');
    });
    jQuery('.buymobile').click(function() {
        let orderQty = jQuery('input[name="mobile-quantity"]:checked').val();
        orderQty = parseInt(orderQty);
        let orderShip = jQuery('input[name="mobile-shipping"]:checked').val();
        if (orderShip == 1) {
            buySubscribe(orderQty);
        }
        else {
            buyStandard(orderQty);
        }
    });

    function buyStandard(amount) {
        let offerType = '<?=isset($OfferType) ? $OfferType : "upsell"?>';
        let skipEmailModal = <?=isset($skipEmailModal) ? $skipEmailModal : 1?>;
        switch(amount) {
            case <?=$QtyReg?>:
                // Regular count
                if(offerType == 'front') {
                    //FE Order
                    addItem('jsondata<?=$QtyReg?>', skipEmailModal);
                    if(!skipEmailModal) {
                        openModal('vsl_optin_ns.php')
                    }
                }
                else {
                    //Upsell Order
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyReg?>-<?=$ProdType?>)', '<?=$Sku?>', <?=$PriceReg?>, <?=$Shipping?>, <?=$QtyReg?>, 0, 0);
                }

                break;
            case <?=$QtyGood?>:
                // Good count
                if(offerType == 'front') {
                    //FE Order
                    addItem('jsondata<?=$QtyGood?>', skipEmailModal);
                    if(!skipEmailModal) {
                        openModal('vsl_optin_ns.php')
                    }
                }
                else {
                    //Upsell Order
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyGood?>-<?=$ProdType?>s)', '<?=$Sku?>', <?=$PriceGood?>, <?=$Shipping?>, <?=$QtyGood?>, 0, 0);
                }
                break;
            case <?=$QtyBest?>:
                // Best count
                if(offerType == 'front') {
                    //FE Order
                    addItem('jsondata<?=$QtyBest?>', skipEmailModal);
                    if(!skipEmailModal) {
                        openModal('vsl_optin_ns.php')
                    }
                }
                else {
                    //Upsell Order
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyBest?>-<?=$ProdType?>s)', '<?=$Sku?>', <?=$PriceBest?>, <?=$Shipping?>, <?=$QtyBest?>, 0, 0);
                }
                break;
        }
    }

    function buySubscribe(amount) {
        let offerType = '<?=isset($OfferType) ? $OfferType : "upsell"?>';
        let skipEmailModal = <?=isset($skipEmailModal) ? $skipEmailModal : 1?>;
        switch(amount) {
            case <?=$QtyReg?>:
                // Regular count, subscription
                if(offerType == 'front') {
                    //FE Order
                    addItem('jsondataAS<?=$QtyReg?>', skipEmailModal);
                    if(!skipEmailModal) {
                        openModal('vsl_optin_ns.php')
                    }
                }
                else {
                    //Upsell Order
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyReg?>-<?=$ProdType?>, Autoship)', '<?=$Sku?>', <?=$PriceASReg?>, <?=$ShippingAS?>, <?=$QtyReg?>, <?=$SubReg?>, <?=$PriceASReg?>);
                }
                break;
            case <?=$QtyGood?>:
                // Good count, subscription
                if(offerType == 'front') {
                    //FE Order
                    addItem('jsondataAS<?=$QtyGood?>', skipEmailModal);
                    if(!skipEmailModal) {
                        openModal('vsl_optin_ns.php')
                    }
                }
                else {
                    //Upsell Order
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyGood?>-<?=$ProdType?>s, Autoship)', '<?=$Sku?>', <?=$PriceASGood?>, <?=$ShippingAS?>, <?=$QtyGood?>, <?=$SubGood?>, <?=$PriceASGood?>);
                }
                break;
            case <?=$QtyBest?>:
                // Best count, subscription
                if(offerType == 'front') {
                    //FE Order
                    addItem('jsondataAS<?=$QtyBest?>', skipEmailModal);
                    if(!skipEmailModal) {
                        openModal('vsl_optin_ns.php')
                    }
                }
                else {
                    //Upsell Order
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyBest?>-<?=$ProdType?>s, Autoship)', '<?=$Sku?>', <?=$PriceASBest?>, <?=$ShippingAS?>, <?=$QtyBest?>, <?=$SubBest?>, <?=$PriceASBest?>);
                }
                break;
        }
    }
</script>