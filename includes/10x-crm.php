<?php
/*
	10-21-14 - change js to use local processor for IE8 issues
	9-22-14 - add tracking vars [Var1, Var2, Var3]
	8-20-14 - added function for getting all purchases
	6-22-14 - stripe double button click check. 
	1-19-16 - added Var1 thru Var3. 
	3-10-16 - added Last Page. 
	5-23-16 - added 3 step for thisPage on buy button function
*/

############################
###	   CART FUNCTIONS    ###
############################
function add_product($productname, $sku, $price, $qty, $shipping, $subscription, $monthly, $override=true){
    /* if override is true we do not want to add the qty we want to use what is supplied */
    if($override==true){
        $max=count($_SESSION['cart']);
        $existingsku="no";
        /* This checks to see if sku is already in the cart and if so overrides the qty and price */
        if($max>0){
            for($i=0;$i<$max;$i++){
                if($sku==$_SESSION['cart'][$i]['sku'] && $price==$_SESSION['cart'][$i]['price']){
                    $_SESSION['cart'][$i]['productname']=$productname;
                    $_SESSION['cart'][$i]['sku']=$sku;
                    $_SESSION['cart'][$i]['price']=$price;
                    $_SESSION['cart'][$i]['qty']=$qty;
                    $_SESSION['cart'][$i]['shipping']=$shipping;
                    $_SESSION['cart'][$i]['subscription']=$subscription;
                    $_SESSION['cart'][$i]['monthly']=$monthly;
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
                if($sku==$_SESSION['cart'][$i]['sku'] && $price==$_SESSION['cart'][$i]['price']){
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

function ButtonUpsale($NextUrl, $ProductName, $Sku, $Price, $Shipping=1, $Qty=1, $Subscription=0, $Monthly=0){
    $FunnelId = $_SESSION['FunnelId'];

    $PageData = explode('?', $_SERVER['REQUEST_URI']);
    $Page = $PageData[0];

    echo '
		<!-- check out code -->
		<!-- check out code must be in each file one time and only one time -->
		<!-- add onclick="processUpsale();" to an image, or href  -->
		<form name="upsale" id="upsale">
		<input type="hidden" name="file" id="file" value="order_process_upsale.php" />
		<input type="hidden" name="domain" id="domain" value="'.$_SERVER['SERVER_NAME'].'" />
		<input type="hidden" name="pageUrl" id="pageUrl" value="'.$Page.'" /> 
		<input type="hidden" name="orderId" id="orderId" value="'.$_SESSION['OrderId'].'" />
		<input type="hidden" name="contactId" id="contactId" value="'.$_SESSION['ContactId'].'" />
		
		<input type="hidden" name="productName" id="productName" value="'.$ProductName.'" />
		<input type="hidden" name="sku" id="sku" value="'.$Sku.'" />
		<input type="hidden" name="price" id="price" value="'.$Price.'" /> 
		<input type="hidden" name="qty" id="qty" value="'.$Qty.'" />
		<input type="hidden" name="shipping" id="shipping" value="'.$Shipping.'" />  		
		
		<input type="hidden" name="subscription" id="subscription" value="'.$Subscription.'" />
		<input type="hidden" name="monthly" id="monthly" value="'.$Monthly.'" />  
		
		<input type="hidden" name="nextUrl" id="nextUrl" value="'.$NextUrl.'" />
		<input type="hidden" name="funnelId" id="funnelId" value="'.$FunnelId.'" />  
		</form>
		<!-- Close checkout code --> 
	';
}

#########################
# ph-monitor.com for internal tracking
function PHtrackVisits($Ip, $BrowserAgent, $Domain, $Page, $Vars=''){
    $url = 'http://ph-monitor.com/ipns/visit_track.php';
    $fields = array(
        'Ip' => urlencode($Ip),
        'BrowserAgent' => urlencode($BrowserAgent),
        'Domain' => urlencode($Domain),
        'Page' => urlencode($Page),
        'Vars' => urlencode($Vars)
    );

    //url-ify the data for the POST
    foreach($fields as $key=>$value) { $fields_string .= $key.'='.$value.'&'; }
    rtrim($fields_string, '&');

    //open connection
    $ch = curl_init();

    //set the url, number of POST vars, POST data
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_HEADER, 0); // no headers in the output
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 0); // output to variable
    curl_setopt($ch, CURLOPT_POST, count($fields));
    curl_setopt($ch, CURLOPT_POSTFIELDS, $fields_string);

    //execute post
    $result = curl_exec($ch);
    //close connection
    curl_close($ch);
}

function getUserIP()
{
    // Get real visitor IP behind CloudFlare network
    if (isset($_SERVER["HTTP_CF_CONNECTING_IP"])) {
        $_SERVER['REMOTE_ADDR'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
        $_SERVER['HTTP_CLIENT_IP'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
    }
    $client = @$_SERVER['HTTP_CLIENT_IP'];
    $forward = @$_SERVER['HTTP_X_FORWARDED_FOR'];
    $remote = $_SERVER['REMOTE_ADDR'];

    if (filter_var($client, FILTER_VALIDATE_IP)) {
        $ip = $client;
    } elseif (filter_var($forward, FILTER_VALIDATE_IP)) {
        $ip = $forward;
    } else {
        $ip = $remote;
    }

    return $ip;
}

# need to look for mobile
function detect_mobile(){
    if(preg_match('/(alcatel|amoi|android|avantgo|blackberry|benq|cell|cricket|docomo|elaine|htc|iemobile|iphone|ipad|ipaq|ipod|j2me|java|midp|mini|mmp|mobi|motorola|nec-|nokia|palm|panasonic|philips|phone|sagem|sharp|sie-|smartphone|sony|symbian|t-mobile|telus|up\.browser|up\.link|vodafone|wap|webos|wireless|xda|xoom|zte)/i', $_SERVER['HTTP_USER_AGENT']))
        return true;
    else
        return false;
}


# Page Rotations
function redirect($url) {
    if (!headers_sent()) {
        header('Location: '.$url);
        exit;
    } else {
        //If headers are sent... do javascript redirect...
        //if javascript disabled, do html redirect.
        echo '<script>';
        echo 'window.location ="'.$url.'";';
        echo '</script>';
        echo '<noscript>';
        echo '<meta http-equiv="refresh" content="0;url='.$url.'" />';
        echo '</noscript>';
        exit;
    }
}

############################
###		CONTACTS		###
############################


/* Create/Add new contact
*
* Email is required
* Password is only added for new contacts
* it is not updated...
* $reponse = contactAdd($Email);
* $reponse = json_decode($reponse, true);
* $success = $reponse['success'];
* $ContactId = $reponse['value'];
*/
function contactAdd($Email, $FirstName='', $LastName='', $Phone='', $Password = 'changeme', $frustration=''){

    $url = 'http://' . CRM . '/IPN2/contact_add.php';
    $fields = array(
        'Email' => urlencode($Email),
        'FirstName' => urlencode($FirstName),
        'LastName' => urlencode($LastName),
        'Phone' => urlencode($Phone),
        'frustration' => urlencode($frustration),
        'Password' => urlencode($Password)
    );
    return sendCurl($url, $fields);
}

/* Define or Update Address
*
* Must define Type as Shipping or Billing
*
* $reponse = addressUpdate($ContactId, $Type, $Street1, $Street2, $City, $State, $Zip, $Country);
* $reponse = json_decode($reponse, true);
* $success = $reponse['success'];
*/
function addressUpdate($ContactId, $Type, $Street1, $Street2, $City, $State, $Zip, $Country){
    $url = 'http://' . CRM . '/IPN2/address_update.php';
    $fields = array(
        'ContactId' => urlencode($ContactId),
        'Type' => urlencode($Type),
        'Street1' => urlencode($Street1),
        'Street2' => urlencode($Street2),
        'City' => urlencode($City),
        'State' => urlencode($State),
        'Zip' => urlencode($Zip),
        'Country' => urlencode($Country)
    );
    return sendCurl($url, $fields);
}


/* Update Contact
*
* ContactId is required
* This will overwrite all feild, do not send in a blank
* name unless you want a blank name
*
* $reponse = contactUpdate($ContactId, $Email, $FirstName, $LastName, $Phone, $Password);
* $reponse = json_decode($reponse, true);
* $success = $reponse['success'];
*/
function contactUpdate($ContactId, $Email, $FirstName, $LastName, $Phone, $Password){
    $url = 'http://' . CRM . '/IPN2/contact_update.php';
    $fields = array(
        'ContactId' => urlencode($ContactId),
        'Email' => urlencode($Email),
        'FirstName' => urlencode($FirstName),
        'LastName' => urlencode($LastName),
        'Phone' => urlencode($Phone),
        'Password' => urlencode($Password)
    );
    return sendCurl($url, $fields);
}


/* Get all contact data
*
* Email Or ContactId is required
* When using Email set ContactId = 'NA'
*
* $reponse = getProfile('NA', 'contactemail@gmail.com');
* $reponse = json_decode($reponse, true);
* $success = $reponse['success'];
* $profile = $reponse['value'];
*/
function getProfile($ContactId, $Email=''){
    $url = 'http://' . CRM . '/IPN2/contact_get.php';
    $fields = array(
        'ContactId' => urlencode($ContactId),
        'Email' => urlencode($Email)
    );
    return sendCurl($url, $fields);
}


/* Get all of a contacts Purchases
* Will return an array off all tag ids
*
* $reponse = contactGetpurchases(1);
* $reponse = json_decode($reponse, true);
* $success = $reponse['success'];
* if($success){
* 		print_r( $reponse['value'] );
* }
*/
function contactGetPurchases($ContactId){
    $url = 'http://' . CRM . '/IPN2/contact_get_purchases.php';
    $fields = array(
        'ContactId' => urlencode($ContactId)
    );
    return sendCurl($url, $fields);
}

//Generate alphanumeric password between 8-12 characters
function contactGeneratePassword() {
    $passwordCharacters = '2345678923456789abcdefghijkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ';
    $contactPassword = '';
    $passwordLength = rand(8, 12);
    $max = strlen($passwordCharacters) - 1;
    for ($i = 0; $i < $passwordLength; ++$i) {
        $contactPassword .= $passwordCharacters[mt_rand(0, $max)];
    }
    return $contactPassword;
}

############################
###			ORDERS		 ###
############################

/* Get everything in an order
* .
* $response = orderGet($OrderId);
* $response = json_decode($reponse, true);
* $success = $response['success'];
*/
function orderGet($OrderId, $ContactId){

    $url = 'http://' . CRM . '/IPN2/order.php';
    $fields = array(
        'Action' => 'Details',
        'OrderId' => urlencode($OrderId),
        'ContactId' => urlencode($ContactId)
    );
    return sendCurl($url, $fields);
}


/* Create/Add new order
* .
* $reponse = orderAdd($ContactId);
* $reponse = json_decode($reponse, true);
* $success = $reponse['success'];
* $OrderId = $reponse['value'];
*/
function orderAdd($ContactId, $BrandId, $Domain, $Gateway, $Ip, $funnelId='NA', $cid='NA', $tid='NA', $Var1='NA' , $Var2='NA' , $Var3='NA'  ){

    $url = 'http://' . CRM . '/IPN2/order_add.php';
    $fields = array(
        'ContactId' => urlencode($ContactId),
        'BrandId' => urlencode($BrandId),
        'Domain' => urlencode($Domain),
        'Gateway' => urlencode($Gateway),
        'Ip' => urlencode($Ip),
        'funnelId' => urlencode($funnelId),
        'cid' => urlencode($cid),
        'tid' => urlencode($tid),
        'Var1' => urlencode($Var1),
        'Var2' => urlencode($Var2),
        'Var3' => urlencode($Var3)
    );
    return sendCurl($url, $fields);
}


/* Add Item to order
* .
* $reponse = orderItemAdd($OrderId, $Sku, $ItemTitle, $Domain, $PageUrl, $Amount);
* $reponse = json_decode($reponse, true);
* $success = $reponse['success'];
*/
function orderItemAdd($OrderId, $Sku, $ItemTitle, $Domain, $PageUrl, $Amount){
    $url = 'http://' . CRM . '/IPN2/order_item_add.php';
    $fields = array(
        'OrderId' => urlencode($OrderId),
        'Sku' => urlencode($Sku),
        'ItemTitle' => urlencode($ItemTitle),
        'Domain' => urlencode($Domain),
        'PageUrl' => urlencode($PageUrl),
        'Amount' => urlencode($Amount)
    );
    return sendCurl($url, $fields);
}


/* Charge Order
*
* Charge a new credit card, there is a different function for charging card on file
*
* $reponse = orderCharge($OrderId, $Amount, $cardNumber, $expMonth, $expYear, $cvCode);
* $reponse = json_decode($reponse, true);
* $success = $reponse['success'];
*/
function orderCharge($OrderId, $Amount, $cardNumber, $expMonth, $expYear, $cvCode ){
    $url = 'http://' . CRM . '/IPN2/order_charge.php';
    $fields = array(
        'OrderId' => urlencode($OrderId),
        'Amount' => urlencode($Amount),
        'cardNumber' => urlencode($cardNumber),
        'expMonth' => urlencode($expMonth),
        'expYear' => urlencode($expYear),
        'cvCode' => urlencode($cvCode),
    );
    return sendCurl($url, $fields);
}


/* Charge Order to Card On File
*
* This will charge the credit card on file.
* The OrderId tells us what Gateway to use.
*
* $reponse = orderChargeVault($OrderId, $ContactId, $Amount);
* $reponse = json_decode($reponse, true);
* $success = $reponse['success'];
*/
function orderChargeVault($OrderId, $ContactId, $Amount){
    $url = 'http://' . CRM . '/IPN2/order_charge_vault.php';
    $fields = array(
        'OrderId' => urlencode($OrderId),
        'ContactId' => urlencode($ContactId),
        'Amount' => urlencode($Amount)
    );
    return sendCurl($url, $fields);
}


/* Add Subscription.
*
* This will add them to a subscription plan. They will not be charged till first cycle
* to charge immediatly make an order at the same time
* Shipping will be set to zero if the product is digital
*
* $reponse = subscriptionAdd($ContactId, $SubId, $Price, $Gateway );
* $reponse = json_decode($reponse, true);
* $success = $reponse['success'];
*/
function subscriptionAdd($ContactId, $SubPlanId, $Price, $Gateway, $Tax=0, $Shipping=0, $funnelId='NA', $cid='NA', $tid='NA' ){
    $url = 'http://' . CRM . '/IPN2/subscription_add.php';
    $fields = array(
        'ContactId' => urlencode($ContactId),
        'SubPlanId' => urlencode($SubPlanId),
        'Price' => urlencode($Price),
        'Gateway' => urlencode($Gateway),
        'Tax' => urlencode($Tax),
        'Shipping' => urlencode($Shipping),
        'funnelId' => urlencode($funnelId),
        'cid' => urlencode($cid),
        'tid' => urlencode($tid)
    );
    return sendCurl($url, $fields);
}

/* Get real shipping cost
*
* $reponse = shippingCostGet('United States', 'Paleoburn-fbs2');
* $reponse = json_decode($reponse, true);
* $success = $reponse['success'];
* $cost = $reponse['message'];
*/
function shippingCostGet($Country, $Sku, $Qty=1){
    $url = 'http://' . CRM . '/IPN2/shipping_cost_get.php';
    $fields = array(
        'Country' => urlencode($Country),
        'Sku' => urlencode($Sku),
        'Qty' => urlencode($Qty)
    );
    return sendCurl($url, $fields);
}





############################
###			TAGS		###
############################


/* Add a Tag/Group to the contact
*
* $reponse = addTag(1, 303);
* $reponse = json_decode($reponse, true);
* $success = $reponse['success'];
*/
function addTag($ContactId, $TagId){
    $url = 'http://' . CRM . '/IPN2/tag_add.php';
    $fields = array(
        'TagId' => urlencode($TagId),
        'ContactId' => urlencode($ContactId)
    );
    return sendCurl($url, $fields);
}

/* Get all Tags/Groups assigned to a contact
* Will return an array off all tag ids
*
* $reponse = getTags(1);
* $reponse = json_decode($reponse, true);
* $success = $reponse['success'];
* if($success){
* 		print_r( $reponse['message'] );
* }
*/
function getTags($ContactId){
    $url = 'http://' . CRM . '/IPN2/tag_get.php';
    $fields = array(
        'ContactId' => urlencode($ContactId)
    );
    return sendCurl($url, $fields);
}


/* Remove a Tag/Group to the contact
*
* $reponse = removeTag(1, 303);
* $reponse = json_decode($reponse, true);
* $success = $reponse['success'];
*/
function removeTag($ContactId, $TagId){
    $url = 'http://' . CRM . '/IPN2/tag_remove.php';
    $fields = array(
        'TagId' => urlencode($TagId),
        'ContactId' => urlencode($ContactId)
    );
    return sendCurl($url, $fields);
}



/* Get all Skus in the system
* Will return an array off all skus
*
* $reponse = getSkus();
* $reponse = json_decode($reponse, true);
* $success = $reponse['success'];
* if($success){
* 		print_r( $reponse['message'] );
* }
*/
function getSkus(){
    $url = 'http://' . CRM . '/IPN2/sku_get.php';
    $fields = array(
        'null' => 1
    );
    return sendCurl($url, $fields);
}



############################
###					EMAILS						###
############################

/* Send email direct, no sequence
*
* $reponse = emailDirect(1, 5);
* $reponse = json_decode($reponse, true);
* $success = $reponse['success'];
*/
function emailDirect($ContactId, $MsgId){

    $url = 'http://' . CRM . '/IPN2/email_direct.php';
    $fields = array(
        'ContactId' => urlencode($ContactId),
        'MsgId' => urlencode($MsgId)
    );
    return sendCurl($url, $fields);
}


/* Add Contact to Sequence
*
* $reponse = sequenceAdd(1, 5);
* $reponse = json_decode($reponse, true);
* $success = $reponse['success'];
*/
function sequenceAdd($ContactId, $SeqId){
    $url = 'http://' . CRM . '/IPN2/sequence_add.php';
    $fields = array(
        'ContactId' => urlencode($ContactId),
        'SeqId' => urlencode($SeqId)
    );
    return sendCurl($url, $fields);
}


/* Remove Contact from Sequence
*
* $reponse = sequenceRemove(1, 5);
* $reponse = json_decode($reponse, true);
* $success = $reponse['success'];
*/
function sequenceRemove($ContactId, $SeqId){
    $url = 'http://' . CRM . '/IPN2/sequence_remove.php';
    $fields = array(
        'ContactId' => urlencode($ContactId),
        'SeqId' => urlencode($SeqId)
    );
    return sendCurl($url, $fields);
}



############################
###				PRODUCTS					###
############################

/* Get product Details
*
* Sku is required
*
* $reponse = getProduct($Sku);
* $reponse = json_decode($reponse, true);
* $success = $reponse['success'];
* $profile = $reponse['value'];
*/
function getProduct($Sku){
    $url = 'http://' . CRM . '/IPN2/product_get.php';
    $fields = array(
        'Sku' => urlencode($Sku)
    );
    return sendCurl($url, $fields);
}


function  digitalVersion($Sku){
    $reponse = getProduct($Sku);
    $reponse = json_decode($reponse, true);
    $product = $reponse['value'];

    if($product['DigitalVersion'] != ''){
        return $product['DigitalVersion'];
    } else {
        return 'NA';
    }
}


/* Get date of purchase
*
* Sku and contact id are required
*
* $reponse = purchaseDate($ContactId, $Sku)
* $reponse = json_decode($reponse, true);
* $success = $reponse['success'];
* $purchaseDate = $reponse['message'];
*/
function purchaseDate($ContactId, $Sku){
    $url = 'http://' . CRM . '/IPN2/purchases_verify.php';
    $fields = array(
        'Sku' => urlencode($Sku),
        'ContactId' => urlencode($ContactId)
    );
    return sendCurl($url, $fields);
}



###############################
###		Page Visits			###
###############################

function trackVisit($Page, $Domain, $FunnelId='NA'){

    $today = date('Y-m-d');

    $url = 'http://' . CRM . '/ipns/track_page_views.php';
    $fields = array(
        'page' => urlencode($Page),
        'domain' => urlencode($Domain),
        'groupId' => urlencode($FunnelId)
    );
    return sendCurl($url, $fields);
}

function trackAllVisit($Page, $BrowserAgent, $Ip, $Domain, $QueryString){


    $url = 'http://' . CRM . '/IPN2/visits_all.php';
    $fields = array(
        'Page' => urlencode($Page),
        'BrowserAgent' => urlencode($BrowserAgent),
        'Ip' => urlencode($Ip),
        'Domain' => urlencode($Domain),
        'QueryString' => urlencode($QueryString)
    );
    return sendCurl($url, $fields);
}



############################
###					IP Lookup					###
############################
function IpToNumber ($Ip){
    if ($Ip == "") {
        return 0;
    } else {
        $ips = split ("\.", "$Ip");
        return ($ips[3] + $ips[2] * 256 + $ips[1] * 256 * 256 + $ips[0] * 256 * 256 * 256);
    }
}


/* Get country based on ip
*
* $reponse = international($Ip);
* $reponse = true or false
*/
function international($Ip){

    $IpNum = IpToNumber ($Ip);

    $url = 'http://' . CRM . '/IPN2/ip_lookup.php';
    $fields = array(
        'IpNum' => urlencode($IpNum)
    );

    $reponse = sendCurl($url, $fields);
    $reponse = json_decode($reponse, true);
    $success = $reponse['success'];

    if($success){
        if($reponse['message'] != 'US'){
            return true;
        } else {
            return false;
        }
    } else {
        return false;
    }

}

############################
###		MAROPOST		 ###
############################

function maropostAdd($ContactId, $ListId){
    $url = 'http://' . CRM . '/IPN2/maropost_add.php';
    $fields = array(
        'ListId' => urlencode($ListId),
        'ContactId' => urlencode($ContactId)
    );
    return sendCurl($url, $fields);
}

function maropostAddRemoveTag($Email, $Tag, $Type='add'){
    $url = 'http://' . CRM . '/IPN2/maropost_add_remove_tag.php';
    $fields = array(
        'email' => urlencode($Email),
        'tag' => urlencode($Tag),
        'type' => urlencode($Type)
    );
    return sendCurl($url, $fields);
}

###########################
###	  ACTIVE CAMPAIGN   ###
###########################

function activeCampaignAdd($email, $listId='', $firstName='', $lastName='', $phone="", $billingZip="", $billingAddress1="", $billingCountry="", $billingState="", $billingCity="", $billingOrderid="", $billingOrderdate="", $billingCurrencyiso="", $billingExtsku="" ) {
    //Endpoint url
    $url = ACTIVECAMPAIGNURL . '/admin/api.php';
    //Data being sent
    $fields = array(
        'api_key' => ACTIVECAMPAIGNKEY,
        // syncs contact data, either creates or updates an existing contact
        'api_action' => 'contact_sync',
        // get json as the response
        'api_output' => 'json',
        //send customer info
        'email' => $email,
        'first_name' => $firstName,
        'last_name' => $lastName,
	    'phone' => $phone,
	    '$consent' => ['sms']
    );
    if($firstName != '') {
        $fields['first_name'] = $firstName;
    }
    if($lastName != '') {
        $fields['last_name'] = $lastName;
    }
    if($phone != '') {
        $fields['phone'] = $phone;
    }
    if($listId != '') {
        //add to list
        $fields['p[' . $listId . ']'] = $listId;
        //set to subscribed on list
        $fields['status[' . $listId . ']'] = 1;
    }
    //Start custom fields
    if($billingZip != '') {
        $fields['field[%ZIP%,0]'] = $billingZip;
    }
    if($billingAddress1 != '') {
        $fields['field[%STREET_ADDRESS%,0]'] = $billingAddress1;
    }
    if($billingCountry != '') {
        $fields['field[%COUNTRY%,0]'] = $billingCountry;
    }
    if($billingState != '') {
        $fields['field[%STATE%,0]'] = $billingState;
    }
    if($billingCity != '') {
        $fields['field[%CITY%,0]'] = $billingCity;
    }
	 if($billingOrderid != '') {
        $fields['field[%ORDER%,0]'] = $billingOrderid;
    }
	 if($billingOrderdate != '') {
        $fields['field[%ORDERDATE%,0]'] = $billingOrderdate;
    }
	 if($billingCurrencyiso != '') {
        $fields['field[%CURRENCY_ISO%,0]'] = $billingCurrencyiso;
    }
	if($billingExtsku != '') {
        $fields['field[%ORDERSKU%,0]'] = $billingExtsku;
    }

    return sendCurl($url, $fields);
}

function klaviyoFrontEndOrderListAdd($email, $listId, $first_name='', $last_name='', $phone_number="", $sms_consent="", $gender="", $order="", $product="", $salesurl="", $address="", $city="", $region="", $zip="", $country=""){
    //Endpoint url
    $url = 'https://a.klaviyo.com/api/v2/list/' . $listId . '/subscribe?api_key=' . KLAVIYOKEY;
    //Phone numbers cannot have special characters and need to start with a 1
    $phone_number = preg_replace("/[^0-9]/", "", $phone_number);
    if(strlen($phone_number) <= 10) {
        $phone_number = '1' . $phone_number;
    }
    //Data being sent
    $fields = array (
        'profiles' => array (
            array (
                'email' => $email,
                'first_name' => $first_name,
                'last_name' => $last_name,
                'phone_number' => $phone_number,
                'sms_consent' => $sms_consent,
                'gender' => $gender,
		'order' => $order,
                'product' => $product,
		'salesurl' => $salesurl,
                'address' => $address,
                'city' => $city,
                'region' => $region,
                'zip' => $zip,
                'country' => $country
            )
        )
    );
    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => json_encode($fields),
        CURLOPT_HTTPHEADER => [
            "Accept: application/json",
            "Content-Type: application/json"
        ],
    ]);

    $response = curl_exec($curl);
    $err = curl_error($curl);

    return $response;
}

function klaviyoListAdd($email, $listId){
    //Endpoint url
    $url = 'https://a.klaviyo.com/api/v2/list/' . $listId . '/subscribe?api_key=' . KLAVIYOKEY;
    //Data being sent
    $fields = array (
        'profiles' => array (
            array (
                'email' => $email
            )
        )
    );
    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => json_encode($fields),
        CURLOPT_HTTPHEADER => [
            "Accept: application/json",
            "Content-Type: application/json"
        ],
    ]);

    $response = curl_exec($curl);
    $err = curl_error($curl);

    return $response;
}

############################
###	 FB CONVERSION API   ###
############################

function fbConversion($pixelId, $accessToken) {

    $fbcContact = $_SESSION['ContactId'];
    $fbcOrder = $_SESSION['OrderId'];

    if($fbcContact !== '' && $fbcOrder !== '') {

        //Get order data
        $orderData = orderGet($fbcOrder, $fbcContact);
        $orderData = json_decode($orderData, true);

        //Get contact data
        $contactData = getProfile($fbcContact);
        $contactData = json_decode($contactData, true);

        //Remove all spaces in this data
        $fbcEmail = trimRemoveSpaces($contactData['value']['Email']);
        $fbcCity = trimRemoveSpaces($contactData['value']['BillingCity']);
        $fbcState = trimRemoveSpaces($contactData['value']['BillingState']);
        $fbcZip = trimRemoveSpaces($contactData['value']['BillingZip']);
        //First 5 digits of zip code only
        $fbcZip = substr($fbcZip, 0, 5);

        $fbcData = array(
            'data' => array(
                array(
                    'event_name' => 'Purchase',
                    'event_time' => strtotime($orderData['Order'][$fbcOrder]['DateCreated']),
                    'event_source_url' => $_SERVER['SERVER_NAME'],
                    'action_source' => 'website',
                    'user_data' => array(
                        'fbp' => $_COOKIE['_fbp'], //Created and stored by FB tracking pixel
                        'fbc' => $_COOKIE['_fbc'], //Created and stored by FB tracking pixel
                        'client_ip_address' => getUserIP(),
                        'external_id' => array(
                            $fbcContact
                        ),
                        'em' => array(
                            hash('sha256', strtolower($fbcEmail))
                        ),
                        'fn' => array(
                            hash('sha256', strtolower($contactData['value']['FirstName']))
                        ),
                        'ln' => array(
                            hash('sha256', strtolower($contactData['value']['LastName']))
                        ),
                        'ct' => array(
                            hash('sha256', strtolower($fbcCity))
                        ),
                        'st' => array(
                            hash('sha256', strtolower($fbcState))
                        ),
                        'zp' => array(
                            hash('sha256', strtolower($fbcZip))
                        )
                    ),
                    'custom_data' => array(
                        'currency' => 'USD',
                        'value' => number_format($_SESSION['Total'] + $_SESSION['Tax'] + $_SESSION['Shipping'], 2),
                        'order_id' => $fbcOrder
                    ),
                ),
            ),
            'access_token' => $accessToken
        );

        $fbcData = json_encode($fbcData);
        $ch = curl_init('https://graph.facebook.com/v12.0/' . $pixelId . '/events');
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($ch, CURLOPT_POSTFIELDS, $fbcData);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/json',
                'Content-Length: ' . strlen($fbcData))
        );
        $response = curl_exec($ch);
        curl_close($ch);
        return $response;
    }
}

############################
###	 Global function for all POST curl
function sendCurl($url, $fields){

    //url-ify the data for the POST
    foreach($fields as $key=>$value) { $fields_string .= $key.'='.$value.'&'; }
    rtrim($fields_string, '&');

    //open connection
    $ch = curl_init();

    //set the url, number of POST vars, POST data
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_HEADER, 0); // no headers in the output
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); // output to variable
    curl_setopt($ch, CURLOPT_POST, count($fields));
    curl_setopt($ch, CURLOPT_POSTFIELDS, $fields_string);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/4.0 (compatible; MSIE 6.0; Windows NT 5.1; SV1; .NET CLR 1.0.3705; .NET CLR 1.1.4322');

    $raw = curl_exec($ch);
    $error = curl_error($ch);
    $info = curl_getinfo($ch);
    curl_close($ch);

    return $raw;
}


function GetGateway($theSite){
    $url = 'http://' . CRM . '/IPN2/getgateway.php';
    $fields = array(
        'sitename' => urlencode($theSite)
    );
    return json_decode(sendCurl($url, $fields));
}

