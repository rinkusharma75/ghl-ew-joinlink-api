<?php
if(isset($priceAS6)) {
    $jsondataAS6 = json_encode(array('products' => $productnamesAS6, 'items' => $skuAS6, 'prices' => $priceAS6, 'quantities' => $qtyAS6, 'shipping' => $shippingAS6, 'subscriptions' => $subscriptionAS6, 'subamounts' => $monthlyAS6, 'override' => $override));
    $jsondataAS6 = openssl_encrypt($jsondataAS6, 'aes128', JSONKEY);
}
if(isset($priceAS5)) {
    $jsondataAS5 = json_encode(array('products' => $productnamesAS5, 'items' => $skuAS5, 'prices' => $priceAS5, 'quantities' => $qtyAS5, 'shipping' => $shippingAS5, 'subscriptions' => $subscriptionAS5, 'subamounts' => $monthlyAS5, 'override' => $override));
    $jsondataAS5 = openssl_encrypt($jsondataAS5, 'aes128', JSONKEY);
}
if(isset($priceAS4)) {
    $jsondataAS4 = json_encode(array('products' => $productnamesAS4, 'items' => $skuAS4, 'prices' => $priceAS4, 'quantities' => $qtyAS4, 'shipping' => $shippingAS4, 'subscriptions' => $subscriptionAS4, 'subamounts' => $monthlyAS4, 'override' => $override));
    $jsondataAS4 = openssl_encrypt($jsondataAS4, 'aes128', JSONKEY);
}
if(isset($priceAS3)) {
    $jsondataAS3 = json_encode(array('products' => $productnamesAS3, 'items' => $skuAS3, 'prices' => $priceAS3, 'quantities' => $qtyAS3, 'shipping' => $shippingAS3, 'subscriptions' => $subscriptionAS3, 'subamounts' => $monthlyAS3, 'override' => $override));
    $jsondataAS3 = openssl_encrypt($jsondataAS3, 'aes128', JSONKEY);
}
if(isset($priceAS2)) {
    $jsondataAS2 = json_encode(array('products' => $productnamesAS2, 'items' => $skuAS2, 'prices' => $priceAS2, 'quantities' => $qtyAS2, 'shipping' => $shippingAS2, 'subscriptions' => $subscriptionAS2, 'subamounts' => $monthlyAS2, 'override' => $override));
    $jsondataAS2 = openssl_encrypt($jsondataAS2, 'aes128', JSONKEY);
}
if(isset($priceAS1)) {
    $jsondataAS1 = json_encode(array('products' => $productnamesAS1, 'items' => $skuAS1, 'prices' => $priceAS1, 'quantities' => $qtyAS1, 'shipping' => $shippingAS1, 'subscriptions' => $subscriptionAS1, 'subamounts' => $monthlyAS1, 'override' => $override));
    $jsondataAS1 = openssl_encrypt($jsondataAS1, 'aes128', JSONKEY);
}
if(isset($price6)) {
    $jsondata6 = json_encode(array('products' => $productnames6, 'items' => $sku6, 'prices' => $price6, 'quantities' => $qty6, 'shipping' => $shipping6, 'subscriptions' => $subscription6, 'subamounts' => $monthly6, 'override' => $override));
    $jsondata6 = openssl_encrypt($jsondata6, 'aes128', JSONKEY);
}
if(isset($price5)) {
    $jsondata5 = json_encode(array('products' => $productnames5, 'items' => $sku5, 'prices' => $price5, 'quantities' => $qty5, 'shipping' => $shipping5, 'subscriptions' => $subscription5, 'subamounts' => $monthly5, 'override' => $override));
    $jsondata5 = openssl_encrypt($jsondata5, 'aes128', JSONKEY);
}
if(isset($price4)) {
    $jsondata4 = json_encode(array('products' => $productnames4, 'items' => $sku4, 'prices' => $price4, 'quantities' => $qty4, 'shipping' => $shipping4, 'subscriptions' => $subscription4, 'subamounts' => $monthly4, 'override' => $override));
    $jsondata4 = openssl_encrypt($jsondata4, 'aes128', JSONKEY);
}
if(isset($price3)) {
    $jsondata3 = json_encode(array('products' => $productnames3, 'items' => $sku3, 'prices' => $price3, 'quantities' => $qty3, 'shipping' => $shipping3, 'subscriptions' => $subscription3, 'subamounts' => $monthly3, 'override' => $override));
    $jsondata3 = openssl_encrypt($jsondata3, 'aes128', JSONKEY);
}
if(isset($price2)) {
    $jsondata2 = json_encode(array('products' => $productnames2, 'items' => $sku2, 'prices' => $price2, 'quantities' => $qty2, 'shipping' => $shipping2, 'subscriptions' => $subscription2, 'subamounts' => $monthly2, 'override' => $override));
    $jsondata2 = openssl_encrypt($jsondata2, 'aes128', JSONKEY);
}
if(isset($price1)) {
    $jsondata1 = json_encode(array('products' => $productnames1, 'items' => $sku1, 'prices' => $price1, 'quantities' => $qty1, 'shipping' => $shipping1, 'subscriptions' => $subscription1, 'subamounts' => $monthly1, 'override' => $override));
    $jsondata1 = openssl_encrypt($jsondata1, 'aes128', JSONKEY);
}

//this is our fallback, use basic jsondata
if (strpos($_SESSION['secureUrl'], '?') !== false) {
    $url = $_SESSION['secureUrl'] . '&json=' . $jsondata1 . '&pageUrl=' . $_SESSION['pageUrl'] . '&domain=' . $_SESSION['domain'] . '&gateway=' . $_SESSION['gateway'] . '&nextUrl=' . $_SESSION['nextUrl'] . '&funnelid=' . $_SESSION['FunnelId'] . '&tid=' . $_SESSION['tid'] . '&cid=' . $_SESSION['cid'];
    $url = str_replace('?', '/setstorage.php?', $url);
} else {
    $url = $_SESSION['secureUrl'] . '/setstorage.php?json=' . $jsondata1 . '&pageUrl=' . $_SESSION['pageUrl'] . '&domain=' . $_SESSION['domain'] . '&gateway=' . $_SESSION['gateway'] . '&nextUrl=' . $_SESSION['nextUrl'] . '&funnelid=' . $_SESSION['FunnelId'] . '&tid=' . $_SESSION['tid'] . '&cid=' . $_SESSION['cid'];
}