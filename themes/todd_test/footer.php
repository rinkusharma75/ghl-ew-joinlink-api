<!-- footer -->
<footer class="hideit">
    <div class="container text-center">

        <!-- use css to turn pages off .terms { display:none} -->
        <div class="footerNav">
            <a class="home" href="/">Home</a>
            <a class="terms" onclick="openModal('footer/terms.php')">Terms &amp; Conditions</a>
            <a class="policy" onclick="openModal('footer/privacy.php')">Privacy Policy</a>
            <a class="shipping" onclick="openModal('footer/about.php')">About Us</a>
            <!-- <a class="shipping" onclick="openModal('footer/shipping.php')">Shipping</a> -->
            <!-- <a class="contact" onclick="openModal('footer/contact.php')">Contact Us</a> -->
        </div>

        <div class="copyright text-center">All Content &copy; <?php echo date('Y'); ?> <?php echo COMPANY ?> - All Rights Reserved</div>
        <div class="copyright text-center"><address><?php echo COMPANY ?> &bull; <?php echo ADDRESS ?></address></div>

        <!-- by default medical disclamer is turned off .medicalDisclamer { display:block}	 -->
        <div class="medicalDisclamer">
            <p>These statements have not been evaluated by the Food and Drug Administration.
                These products are not intended to diagnose, treat, cure, or prevent any disease.</p>
            <p>The information provided on this site is for informational purposes only and is not intended as a substitute for advice from your physician or other health care professional or any information contained on or in any product label or packaging. You should not use the information on this site for diagnosis or treatment of any health problem or for prescription of any medication or other treatment. You should consult with a healthcare professional before starting any diet, exercise or supplementation program, before taking any medication, or if you have or suspect you might have a health problem. You should not stop taking any medication without first consulting your physician.</p>
        </div>

    </div>
</footer>

<?php

//build the cart items if we didn't do something custom on the offer page
if (!isset($jsondata) && isset($productnames)) {
    $jsondata = json_encode(array('products' => $productnames, 'items' => $sku, 'prices' => $price, 'quantities' => $qty, 'shipping' => $shipping, 'subscriptions' => $subscription, 'subamounts' => $monthly, 'override' => $override));
    $jsondata = openssl_encrypt($jsondata, 'aes128', JSONKEY);
}
?>

<script type="text/javascript">
    let jsondata = '<?=isset($jsondata) ? $jsondata : $jsondata1?>';
    let jsondata1 = '<?=isset($jsondata) ? $jsondata : $jsondata1?>';
    let jsondata2 = '<?=$jsondata2?>';
    let jsondata3 = '<?=$jsondata3?>';
    let jsondata4 = '<?=$jsondata4?>';
    let jsondata5 = '<?=$jsondata5?>';
    let jsondata6 = '<?=$jsondata6?>';
    let jsondataAS = '<?=isset($jsondataAS) ? $jsondataAS : $jsondataAS1?>';
    let jsondataAS1 = '<?=isset($jsondataAS) ? $jsondataAS : $jsondataAS1?>';
    let jsondataAS2 = '<?=$jsondataAS2?>';
    let jsondataAS3 = '<?=$jsondataAS3?>';
    let jsondataAS4 = '<?=$jsondataAS4?>';
    let jsondataAS5 = '<?=$jsondataAS5?>';
    let jsondataAS6 = '<?=$jsondataAS6?>';

    function addItem(selectedOffer, postAction) {
        let offerData = '';
        let offerOption = '';
        //If we're passing in a reference to the offer, use this
        if (selectedOffer.includes('jsondata')) {
            offerData = eval(selectedOffer);
            offerOption = selectedOffer.split('jsondata')[1];
        }
        //Else we've passed in the data directly
        else {
            offerData = selectedOffer;
            offerOption = 'Dynamic';
        }
        //heap.track('Add To Cart', {'Page': '<?=$ThePage?>', 'Offer': offerOption});
        //make sure we're emptying the cart in cases where someone has made a selection already
        if (postAction !== 'reloadcart') {
            jQuery.ajax({
                url: '/handlers/clear_cart.php',
                cache: false,
                headers: {
                    "cache-control": "no-cache"
                },
                success: function () {
                    updateCart(offerData, 'add', postAction);
                },
                error: function () {
                    //heap.track('Add To Cart Error');
                    alert('There was a problem adding this item. If this problem persists please refresh the page or call us at <?=PHONE?>');
                }
            })
        } else {
            updateCart(offerData, 'add', postAction);
        }
    }

    function removeItem(selectedOffer, postAction) {
        let offerData = eval(selectedOffer);
        let offerOption = selectedOffer.split('jsondata')[1];
        //heap.track('Remove From Cart', {'Page': '<?=$ThePage?>', 'Offer': offerOption});
        updateCart(offerData, 'remove', postAction);
    }

    function updateCart(jsondata, action, postAction) {
        //Create backup session data
        localStorage.setItem('jsondata', jsondata);
        localStorage.setItem('pageurl', '<?=$ThePage?>');
        localStorage.setItem('domain', '<?=$_SESSION['domain']?>');
        localStorage.setItem('nexturl', '<?=$_SESSION['nextUrl']?>');
        localStorage.setItem('funnelid', '<?=$FunnelId?>');
        localStorage.setItem('tid', '<?=$tid?>');
        localStorage.setItem('cid', '<?=$cid?>');
        //Create cart
        jQuery.ajax({
            type: 'POST',
            url: '/includes/cartfunctions.php',
            data: {jsondata: jsondata, action: action},
            cache: false,
            headers: {
                "cache-control": "no-cache"
            },
            success: function (msg, status) {
                console.log("function() ajaxPost : " + status);
                if (postAction) {
                    if (postAction === 1) {
                        jQuery(location).attr('href', '<?=$_SESSION['secureUrl']?>');
                    } else if (postAction === 'reloadcart' || postAction === 'rebuildcart') {
                        reloadCart();
                    } else {
                        jQuery(location).attr('href', postAction);
                    }
                }
            },
            error: function (XMLHttpRequest, textStatus, errorThrown) {
                console.log("error" + textStatus + " - " + errorThrown);
            }
        })
    }
</script>


<script>
    <?php if($Ouibounce) { ?>
    //ouibounce modal
    // if you want to use the 'fire' or 'disable' fn,
    // you need to save OuiBounce to an object
    var _ouibounce = ouibounce(false, {
        aggressive: true,
        callback: function() {
            jQuery('#ouibounce-modal').show();
            heap.track('Viewed Popup', {'Where': '<?=$ThePage?>'});
        }
    });

    jQuery('body, .ob-close-button, .ob-video, .ob-video-link').on('click', function() {
        jQuery('#ouibounce-modal').hide();
        jQuery('.modal-backdrop').hide();
    });

    jQuery('#ouibounce-modal .ouibounce-modal-footer').on('click', function() {
        jQuery('#ouibounce-modal').hide();
        jQuery('.modal-backdrop').hide();
    });

    jQuery('#ouibounce-modal .ouibounce-modal').on('click', function(e) {
        e.stopPropagation();
    });
    <?php } ?>

    jQuery('.progress_step').click(function() {
        jQuery('.progress_tip').show();
        setTimeout(function(){ jQuery('.progress_tip').fadeOut(1000); }, 5000);
    });
    jQuery('.progress_tip').click(function() {
        jQuery(this).hide();
    });

    //prevent second clicks on rotate_funnel links so we don't skip in the funnel
    var noThanksClicked = false;
    jQuery('a[href*="rotate_funnel"]').on('click', function(e) {
        if (!noThanksClicked) {
            noThanksClicked = true;
        }
        else {
            e.preventDefault();
            heap.track('No Thanks Multi Click', {'Where': window.location.pathname.split('/').pop()});
        }
    });

    (function() {
        let faCss = document.createElement('link');
        faCss.href = 'https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css';
        faCss.rel = 'stylesheet';
        faCss.type = 'text/css';
        document.getElementsByTagName('head')[0].appendChild(faCss);
    })();
</script>

<script src="https://ajax.googleapis.com/ajax/libs/webfont/1.5.18/webfont.js"></script>
<script>
    WebFont.load({
        google: {
            families: ['Open Sans:400,400i,700,700i,900,900i']
        }
    });
</script>

<?php
$fields = array('test' => urlencode('something'));
$mypixels=sendCurl('http://' . CRM . '/pixelframe.php?did='.DOMAINID.'&ptype=t&otype=f&oid='.$_SESSION['OrderId'].'&amnt='.$_SESSION['Total'].'&cid='.$_SESSION['cid'].'&tid='.$_SESSION['tid'], $fields);
echo $mypixels;
?>
<!-- Core JavaScript
================================================== -->
<!-- Placed at the end of the document so the pages load faster -->
<script src="<?=CDN10X?>/global/js/bootstrap.min.js"></script>
<!-- IE10 viewport hack for Surface/desktop Windows 8 bug -->
<script src="<?=CDN10X?>/global/js/ie10-viewport-bug-workaround.js"></script>

<!-- publisher tracking pixel for publisher area -->
<?php if(isset($_GET['tid']) && $_SESSION['allow']==true){ ?>
    <img src="https://<?=CRM?>/IPN2/visits_pixel.php?tid=<?=$_GET['tid']?>&cid=<?=$_GET['cid']?>&ip=<?=ip2long($_SERVER['REMOTE_ADDR'])?>&domain=<?=DOMAINID?>" width="1" height="1" />
<?php } ?>
<!-- end publisher pixel -->

<?php if(isset($_GET['o'])) { if(!isset($_GET['u'])){ require_once (ROOT."/includes/pixels_blocked.php"); } } ?>

<?php
if (!isset($_SESSION['purchasedUpsells'])) {
    $_SESSION['purchasedUpsells'] = array();
}?>

<!-- Start Order tracking -->
<script>
    <?php if(isset($_GET['o'])){
    $response = getProfile($_SESSION['ContactId']);
    $response = json_decode($response, true);
    ?>

    //Load Ecommerce Plugin For GA
    ga('require', 'ecommerce');

    <?php if(isset($_GET['u'])){ ?>
    <!-- there has been a sale and its an upsell -->
    <?php $gPage = '/purchase-upsale'; ?>
    <?php $gType = '/upsale'; ?>
    <?php $Sku = $_GET['Sku']; ?>
    <?php $Total = $_GET['Total']; ?>
    <?php $Shipping = $_GET['Shipping']; ?>
    <?php $Tax = $_GET['Tax']; ?>
    <?php $Qty = $_GET['Qty']; ?>
    <?php } else {?>
    <!-- there has been a sale and its front end -->
    <?php $gPage = '/purchase-front-end'; ?>
    <?php $gType = '/front-end-sale'; ?>
    <?php $Sku = $_SESSION['Sku']; ?>
    <?php $Total = $_SESSION['Total']; ?>
    <?php $Shipping = $_SESSION['Shipping']; ?>
    <?php $Tax = $_SESSION['Tax']; ?>
    <?php $Qty = $_SESSION['Qty']; ?>
    <?php } ?>
    <!-- Dynamic page view for a front end or upsell -->
    ga('send', 'pageview', {
        'page': '<?=$gPage?>',
        'title': '<?=$Sku?>',
        'metric1': '<?=str_replace('.','',$Total)?>',
        'dimension1': '<?=$_SESSION['FunnelId']?>',
        'dimension2': '<?=$_SESSION['ContactId']?>'
    });

    <!-- ID user -->
    <?php if(isset($_SESSION['ContactId'])) { ?>
    heap.identify('<?=$_SESSION['ContactId']?>');
    <?php } ?>

    ga('send', 'event', 'purchase', '<?=$gType?>', '<?=$Sku?>','<?=str_replace('.','',$Total)?>');


    <!-- We add a transaction to GA -->

    ga('ecommerce:addTransaction', {
        'id': '<?=$_SESSION['OrderId']?>',         // Transaction ID. Required.
        'affiliation': '<?=BRAND?>',   			// Affiliation or store name.
        'revenue': '<?=$Total?>',              	// Grand Total.
        'shipping': '<?=$Shipping?>',           	// Shipping.
        'tax': '<?=$Tax?>'                     	// Tax.
    });
    ga('ecommerce:send');

    <!-- On front end order we us the array of items -->
    <?php if(!isset($_GET['u'])){ //start fe order data?>
    <!-- loop through all of the items -->
    <?php $Items = json_decode(stripslashes($_SESSION['Items'])); ?>
    <?php if(is_array($Items)) {?>
    <?php foreach($Items as $i){ ?>
    ga('ecommerce:addItem', {
        'id': '<?=$_SESSION['OrderId']?>',       // Transaction ID. Required.
        'name': '<?=$i->ProductName?>',    		// Product name. Required.
        'sku': '<?=$i->Sku?>',                	// SKU/code.
        'category': '',         					// Category or variation.
        'price': '<?=$i->Price?>',          		// Unit price.
        'quantity': '<?=$i->Qty?>'          		// Quantity.
    });
    heap.track('Purchase - FE', {'OrderId': '<?=$_SESSION['OrderId']?>', 'SKU': '<?=$i->Sku?>', 'Price': '<?=$i->Price?>'});
    var metadata = {
        Amount: '<?=$i->Price?>'
    };
    <?php } ?>
    <?php } ?>
    <?php } //close fe order data
    else { //start upsell order data
    //get the sku just purchased
    $upsellSku = $_GET['Sku'];
    //make sure this isn't a refresh or repeat visit
    if (!in_array($upsellSku, $_SESSION['purchasedUpsells'])) {
    //track purchase
    $upsellTotal = $_GET['Total'] + $_GET['Shipping'] + $_GET['Tax'];
    array_push($_SESSION['purchasedUpsells'], $upsellSku);
    ?>
    // upsells are passed via get
    ga('ecommerce:addItem', {
        'id': '<?=$_SESSION['OrderId']?>',       // Transaction ID. Required.
        'name': '<?=$_GET['Sku']?>',    			// Product name. Required.
        'sku': '<?=$_GET['Sku']?>',              // SKU/code.
        'category': '',         					// Category or variation.
        'price': '<?=$_GET['Total']?>',          // Unit price.
        'quantity': '<?=$_GET['Qty']?>'          // Quantity.
    });
    var metadata = {
        Amount: '<?=$_GET['Total']?>'
    };

    heap.track('Purchase - Upsell', {'OrderId': '<?=$_SESSION['OrderId']?>', 'SKU': '<?=$upsellSku?>', 'Price': '<?=$upsellTotal?>', 'Qty': '<?=$_GET['Qty']?>'});
    <?php
            require_once (ROOT . '/includes/upsell_conversion_logic.php');
    }
    ?>

    <?php } //close upsell order data ?>

    <?php } //close order tracking?>

    <?php if (strpos($_SERVER['PHP_SELF'],'thankyou') !== false) { ?>
    ga('send', 'pageview', {
        'page': '/thankyou',
        'title': '<?=$ThePage?>',
    });
    <?php } ?>
</script>
<?php //echo 'http://' . CRM . '/pixelframe.php?did='.DOMAINID.'&ptype=t&otype=f&oid='.$_SESSION['OrderId'].'&amnt='.$_SESSION['Total'].'&cid='.$_SESSION['cid'].'&tid='.$_SESSION['tid'];