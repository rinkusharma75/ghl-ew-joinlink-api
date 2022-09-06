<!-- footer -->
<!--footer class="hideit">
    <div class="container text-center">

      use css to turn pages off .terms { display:none} 
        <div class="footerNav">
            <a class="home" href="/">Home</a>
            <a class="terms" onclick="openModal('footer/terms.php')">Terms &amp; Conditions</a>
            <a class="policy" onclick="openModal('footer/privacy.php')">Privacy Policy</a>
            <a class="shipping" onclick="openModal('footer/about.php')">About Us</a>
           <a class="shipping" onclick="openModal('footer/shipping.php')">Shipping</a> 
          <a class="contact" onclick="openModal('footer/contact.php')">Contact Us</a>
        </div>

        <div class="copyright text-center">All Content &copy; <?php echo date('Y'); ?> <?php echo COMPANY ?> - All Rights Reserved</div>
        <div class="copyright text-center"><address><?php echo COMPANY ?> &bull; <?php echo ADDRESS ?></address></div>

        by default medical disclamer is turned off .medicalDisclamer { display:block}	 
        <div class="medicalDisclamer">
            <p>These statements have not been evaluated by the Food and Drug Administration.
                These products are not intended to diagnose, treat, cure, or prevent any disease.</p>
            <p>The information provided on this site is for informational purposes only and is not intended as a substitute for advice from your physician or other health care professional or any information contained on or in any product label or packaging. You should not use the information on this site for diagnosis or treatment of any health problem or for prescription of any medication or other treatment. You should consult with a healthcare professional before starting any diet, exercise or supplementation program, before taking any medication, or if you have or suspect you might have a health problem. You should not stop taking any medication without first consulting your physician.</p>
        </div>

    </div>
</footer-->



<script>
    <?php if($Ouibounce) { ?>
    //ouibounce modal
    // if you want to use the 'fire' or 'disable' fn,
    // you need to save OuiBounce to an object
    var _ouibounce = ouibounce(false, {
        aggressive: true,
        callback: function() {
            jQuery('#ouibounce-modal').toggle();
            heap.track('Viewed Popup', {'Where': '<?=$ThePage?>'});
        }
    });

    jQuery('body, .ob-close-button').on('click', function() {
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
$mypixels=sendCurl('https://liferenu.10x-crm.com/pixelframe.php?did='.DOMAINID.'&ptype=t&otype=f&oid='.$_SESSION['OrderId'].'&amnt='.$_SESSION['Total'].'&cid='.$_SESSION['cid'].'&tid='.$_SESSION['tid'], $fields);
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
    <img src="https://liferenu.10x-crm.com/IPN2/visits_pixel.php?tid=<?=$_GET['tid']?>&cid=<?=$_GET['cid']?>&ip=<?=ip2long($_SERVER['REMOTE_ADDR'])?>&domain=<?=DOMAINID?>" width="1" height="1" />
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
   /* ga('require', 'ecommerce');*/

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
   /* ga('send', 'pageview', {
        'page': '<?=$gPage?>',
        'title': '<?=$Sku?>',
        'metric1': '<?=str_replace('.','',$Total)?>',
        'dimension1': '<?=$_SESSION['FunnelId']?>',
        'dimension2': '<?=$_SESSION['ContactId']?>'
    });*/

    <!-- ID user -->
    <?php if(isset($_SESSION['ContactId'])) { ?>
    heap.identify('<?=$_SESSION['ContactId']?>');
    <?php } ?>

   /* ga('send', 'event', 'purchase', '<?=$gType?>', '<?=$Sku?>','<?=str_replace('.','',$Total)?>');*/


    <!-- We add a transaction to GA -->

  /*  ga('ecommerce:addTransaction', {
        'id': '<?=$_SESSION['OrderId']?>',         // Transaction ID. Required.
        'affiliation': '<?=BRAND?>',   			// Affiliation or store name.
        'revenue': '<?=$Total?>',              	// Grand Total.
        'shipping': '<?=$Shipping?>',           	// Shipping.
        'tax': '<?=$Tax?>'                     	// Tax.
    });
    ga('ecommerce:send');*/

    <!-- On front end order we us the array of items -->
    <?php if(!isset($_GET['u'])){ //start fe order data?>
    <!-- loop through all of the items -->
    <?php $Items = json_decode(stripslashes($_SESSION['Items'])); ?>
    <?php if(is_array($Items)) {?>
    <?php foreach($Items as $i){ ?>
  /*  ga('ecommerce:addItem', {
        'id': '<?=$_SESSION['OrderId']?>',       // Transaction ID. Required.
        'name': '<?=$i->ProductName?>',    		// Product name. Required.
        'sku': '<?=$i->Sku?>',                	// SKU/code.
        'category': '',         					// Category or variation.
        'price': '<?=$i->Price?>',          		// Unit price.
        'quantity': '<?=$i->Qty?>'          		// Quantity.
    });*/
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
   /* ga('ecommerce:addItem', {
        'id': '<?=$_SESSION['OrderId']?>',       // Transaction ID. Required.
        'name': '<?=$_GET['Sku']?>',    			// Product name. Required.
        'sku': '<?=$_GET['Sku']?>',              // SKU/code.
        'category': '',         					// Category or variation.
        'price': '<?=$_GET['Total']?>',          // Unit price.
        'quantity': '<?=$_GET['Qty']?>'          // Quantity.
    });*/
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
