<?php

/*Clear Cart*/
unset($_SESSION['cart']);
unset($_SESSION['cartcount']);

### OFFER DETAILS ###
$productnames=array('Natural Health Connections 12-Month Subscription');
$sku=array('NL-NHC');
$price=array(37);
$qty=array(1);
$shipping=array(0);
$subscription=array(144);
$monthly=array(47);
$override=array(1);
$_SESSION['coupon']=0;

echo "<style>body	{ display:none; } </style>";

# Just add this php code to create the buy button
# Shipping and everything after is not required, unless you want to change default values
# ButtonVSL($ShowEmail, NextUrl, ProductName, Sku, Price, Shipping, $Qty, $Subscription, $Monthly); 
//ButtonVSL(false, 'rotate_funnel', 'Blood Pressure Solution', 'BPS-Basic', '47.00');

?>

<script>
    jQuery( document ).ready(function() {
        addItem('jsondata1', 1);
	   //setTimeout(document.location.href='<?php echo $_SESSION['secureUrl']; ?>', 5000);
    });
</script>