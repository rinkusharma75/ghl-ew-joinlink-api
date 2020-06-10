<?php
if (session_status() == PHP_SESSION_NONE) {
    session_name(BRANDKEY);
    session_set_cookie_params(0, '/', '.' . PARENT);
    session_start();
    if(!$_SESSION['cartcount']){
        $_SESSION['cartcount']=0;
    }
}
//Get encrypted post data
$jsondata = $_POST['jsondata'];
if(!$jsondata){ die('invalid'); }
$action = $_POST['action'];
if(!$action){ die('invalid'); }
$decodedata=openssl_decrypt($jsondata, 'aes128', JSONKEY);
$decodedata = rtrim($decodedata, "\0");
$decodedata=json_decode($decodedata, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    die('invalid');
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
function add_product($productname, $sku, $price, $qty, $shipping, $subscription, $monthly, $override=false){
    /* if override is true we do not want to add the qty we want to use what is supplied */
    if($override==true){
        $max=count($_SESSION['cart']);
        $existingsku="no";
        /* This checks to see if sku is already in the cart and if so overrides the qty and price */
        if($max>0){
            for($i=0;$i<$max;$i++){
                if($sku==$_SESSION['cart'][$i]['sku']){                
                    $_SESSION['cart'][$i]['qty']=$qty;
                    $_SESSION['cart'][$i]['price']=$price;
                    $existingsku="yes";
                    break;
                }
            }
            
        }
        /* If the sku doesn't exist we want to add it new */
        if($existingsku=="no"){
            $cartcount=$_SESSION['cartcount'];
            $_SESSION['cart'][$cartcount]['productname']=$productname;
            $_SESSION['cart'][$cartcount]['sku']=$sku;
            $_SESSION['cart'][$cartcount]['price']=$price;
            $_SESSION['cart'][$cartcount]['qty']=$qty;
            $_SESSION['cart'][$cartcount]['shipping']=$shipping;
            $_SESSION['cart'][$cartcount]['subscription']=$subscription;
            $_SESSION['cart'][$cartcount]['monthly']=$monthly;            
            $_SESSION['cartcount']=$_SESSION['cartcount']+1;
        }                 
    }else{
        /* No override so let's add the QTY */
        $max=count($_SESSION['cart']);
        $existingsku="no";
        if($max>0){
            /* This increases the qty of an existing sku in the cart */
            for($i=0;$i<$max;$i++){
                if($sku==$_SESSION['cart'][$i]['sku']){                
                    $_SESSION['cart'][$i]['qty']=$_SESSION['cart'][$i]['qty']+$qty;
                    $existingsku="yes";
                    break;
                }
            }
            
        }
        /* This creates a new sku in the cart if it doesn't exist */
        if($existingsku=="no"){
            $cartcount=$_SESSION['cartcount'];
            $_SESSION['cart'][$cartcount]['productname']=$productname;
            $_SESSION['cart'][$cartcount]['sku']=$sku;
            $_SESSION['cart'][$cartcount]['price']=$price;
            $_SESSION['cart'][$cartcount]['qty']=$qty;
            $_SESSION['cart'][$cartcount]['shipping']=$shipping;
            $_SESSION['cart'][$cartcount]['subscription']=$subscription;
            $_SESSION['cart'][$cartcount]['monthly']=$monthly;
            $_SESSION['cart'][$cartcount]['coupon']=$coupon;
            $_SESSION['cartcount']=$_SESSION['cartcount']+1;
        } 
    }
}
/* This will remove the sku from the cart */
function remove_product($sku){
    $max=count($_SESSION['cart']);
    for($i=0;$i<$max;$i++){
        if($sku==$_SESSION['cart'][$i]['sku']){
            unset($_SESSION['cart'][$i]);
            $_SESSION['cartcount']=$_SESSION['cartcount']-1;
            break;
        }
    }
    $_SESSION['cart']=array_values($_SESSION['cart']);
}