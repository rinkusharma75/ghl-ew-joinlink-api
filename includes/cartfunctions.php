<?php
define('ROOT', $_SERVER['DOCUMENT_ROOT']);
require_once (ROOT.'/includes/configs.php');
if (session_status() == PHP_SESSION_NONE) {
    session_name(BRANDKEY);
    session_set_cookie_params(0, '/', '.' . PARENT);
    session_start();
    if(!$_SESSION['cartcount']){
        $_SESSION['cartcount']=0;
    }
}
//Get encrypted post data
$jsondata = isset($_POST['jsondata']) ? $_POST['jsondata'] : $_GET['jsondata'];
if(!$jsondata){ die('invalid1'); }
$action = isset($_POST['action']) ? $_POST['action'] : $_GET['action'];
if(!$action){ die('invalid2'); }
$decodedata=openssl_decrypt($jsondata, 'aes128', JSONKEY);
$decodedata = rtrim($decodedata, "\0");
$decodedata=json_decode($decodedata, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    die('invalid3');
}
print_r($decodedata);
/* Add item to cart */
if($action=="add"){
    //Make sure it is multiple items
    if(is_array($decodedata['items'])){
        foreach($decodedata['items'] as $key=>$value){
            //echo $key." - ".$value."<br>";
            $pname=$decodedata['products'][$key];
            $psku=$decodedata['items'][$key];
            if(!$psku){ die('invalid'); }
            $pprice=$decodedata['prices'][$key];
            $pqty=$decodedata['quantities'][$key];
            $pship=$decodedata['shipping'][$key];
            $psub=$decodedata['subscriptions'][$key];
            $psubamnt=$decodedata['subamounts'][$key];
            $poverride=$decodedata['override'][$key];
            /* echo "Product Name: ".$pname;
            echo "\n SKU: ".$psku;
            echo "\n Price: ".$pprice;
            echo "\n QTY: ".$pqty;
            echo "\n Shipping: ".$pship;
            echo "\n Subscription: ".$psub;
            echo "\n Sub Amount: ".$psubamnt."\n \n";*/
            add_product($pname, $psku, $pprice, $pqty, $pship, $psub, $psubamnt, $poverride);
            echo 'Array '.$pname.' success';
        }
        //Not multiple items add single
    }else{
        $pname=$decodedata['products'][0];
        $psku=$decodedata['items'][0];
        $psku=$decodedata['items'][0];
        if(!$psku){ die('invalid'); }
        $pprice=$decodedata['prices'][0];
        $pqty=$decodedata['quantities'][0];
        $pship=$decodedata['shipping'][0];
        $psub=$decodedata['subscriptions'][0];
        $psubamnt=$decodedata['subamounts'][0];
        $poverride=$decodedata['override'][0];
        add_product($pname, $psku, $pprice, $pqty, $pship, $psub, $psubamnt, $poverride);
        echo 'Non-Array '.$pname.' success';
    }
    /* Remove Item */
}elseif($action=="remove"){
    if(is_array($decodedata['items'])){
        foreach($decodedata['items'] as $key=>$value){
            $psku=$decodedata['items'][$key];
            if(!$psku){ die('invalid'); }
            remove_product($psku);
            echo 'success';
        }
    }else{
        $psku=$decodedata['items'][0];
        if(!$psku){ die('invalid'); }
        remove_product($psku);
        echo 'success';
    }
}