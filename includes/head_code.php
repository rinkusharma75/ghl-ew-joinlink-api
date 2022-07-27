<?php
//@session_start();
if (session_status() == PHP_SESSION_NONE) {
    session_name(BRANDKEY);
    session_set_cookie_params(0, '/', '.' . PARENT);
    session_start();
    if(!$_SESSION['cartcount']){
        $_SESSION['cartcount']=0;
    }
}

### SET FUNNEL ID AND SESSION FUNNEL ID ###
if(isset($_GET['fid'])){
    $FunnelId = $_GET['fid'];
    $_SESSION['FunnelId'] = $FunnelId;
    setcookie('fid', $FunnelId, time() + (86400 * 30), '/',  PARENT);
}
elseif (isset($_COOKIE['fid'])) {
    $FunnelId = $_COOKIE['fid'];
    $_SESSION['FunnelId'] = $FunnelId;
}
else {
    $FunnelId = 99;
    $_SESSION['FunnelId'] = $FunnelId;
}

### MODIFY FUNNEL ID FOR SPLIT TESTING ###
//make sure we're on a front end offer page

if (!isset($_GET['o']) && (strpos($_SERVER['REQUEST_URI'], 'news/') !== false)) {

    //If funnel ID equals this we want to start a split test
    if($_GET['fid'] == '656'){

        //store the funnel ID we're splitting for use in the mod cookie
        $moddedFunnelId = 'moddedFunnelId' . $_GET['fid'];

        //check to see if this visitor has already entered this test
        if(!isset($_COOKIE[$moddedFunnelId])) {

            //generate a random number to choose the test path
            $randomNumber = rand(1, 656);

            //send 50% of visitors to 1327
            if ($randomNumber <= 50){
                $FunnelId = 658;
            }

            //store the new funnel ID in a cookie, we'll store the initial funnel ID if it wasn't changed by the random number
            setcookie($moddedFunnelId, $FunnelId, time() + (86400 * 30), '/',  PARENT);

            //set the session funnel ID to our newly selected funnel ID
            $_SESSION['FunnelId'] = $FunnelId;
        }

        //visitor is already a part of this test, send them on the same path
        else {
            $FunnelId = $_COOKIE[$moddedFunnelId];
            $_SESSION['FunnelId'] = $FunnelId;
        }
    }

    //Male Factor

    if($_GET['fid'] == '659'){

        //store the funnel ID we're splitting for use in the mod cookie
        $moddedFunnelId = 'moddedFunnelId' . $_GET['fid'];

        //check to see if this visitor has already entered this test
        if(!isset($_COOKIE[$moddedFunnelId])) {

            //generate a random number to choose the test path
            $randomNumber = rand(1, 659);

            //send 50% of visitors to 1327
            if ($randomNumber <= 50){
                $FunnelId = 664;
            }

            //store the new funnel ID in a cookie, we'll store the initial funnel ID if it wasn't changed by the random number
            setcookie($moddedFunnelId, $FunnelId, time() + (86400 * 30), '/',  PARENT);

            //set the session funnel ID to our newly selected funnel ID
            $_SESSION['FunnelId'] = $FunnelId;
        }

        //visitor is already a part of this test, send them on the same path
        else {
            $FunnelId = $_COOKIE[$moddedFunnelId];
            $_SESSION['FunnelId'] = $FunnelId;
        }
    }

    if($_GET['fid'] == '662'){

        //store the funnel ID we're splitting for use in the mod cookie
        $moddedFunnelId = 'moddedFunnelId' . $_GET['fid'];

        //check to see if this visitor has already entered this test
        if(!isset($_COOKIE[$moddedFunnelId])) {

            //generate a random number to choose the test path
            $randomNumber = rand(1, 662);

            //send 50% of visitors to 1327
            if ($randomNumber <= 50){
                $FunnelId = 665;
            }

            //store the new funnel ID in a cookie, we'll store the initial funnel ID if it wasn't changed by the random number
            setcookie($moddedFunnelId, $FunnelId, time() + (86400 * 30), '/',  PARENT);

            //set the session funnel ID to our newly selected funnel ID
            $_SESSION['FunnelId'] = $FunnelId;
        }

        //visitor is already a part of this test, send them on the same path
        else {
            $FunnelId = $_COOKIE[$moddedFunnelId];
            $_SESSION['FunnelId'] = $FunnelId;
        }
    }

    if($_GET['fid'] == '661'){

        //store the funnel ID we're splitting for use in the mod cookie
        $moddedFunnelId = 'moddedFunnelId' . $_GET['fid'];

        //check to see if this visitor has already entered this test
        if(!isset($_COOKIE[$moddedFunnelId])) {

            //generate a random number to choose the test path
            $randomNumber = rand(1, 661);

            //send 50% of visitors to 1327
            if ($randomNumber <= 50){
                $FunnelId = 666;
            }

            //store the new funnel ID in a cookie, we'll store the initial funnel ID if it wasn't changed by the random number
            setcookie($moddedFunnelId, $FunnelId, time() + (86400 * 30), '/',  PARENT);

            //set the session funnel ID to our newly selected funnel ID
            $_SESSION['FunnelId'] = $FunnelId;
        }

        //visitor is already a part of this test, send them on the same path
        else {
            $FunnelId = $_COOKIE[$moddedFunnelId];
            $_SESSION['FunnelId'] = $FunnelId;
        }
    }


    //Female Factor - V1

    if($_GET['fid'] == '669'){

        //store the funnel ID we're splitting for use in the mod cookie
        $moddedFunnelId = 'moddedFunnelId' . $_GET['fid'];

        //check to see if this visitor has already entered this test
        if(!isset($_COOKIE[$moddedFunnelId])) {

            //generate a random number to choose the test path
            $randomNumber = rand(1, 669);

            //send 50% of visitors to 1327
            if ($randomNumber <= 50){
                $FunnelId = 673;
            }

            //store the new funnel ID in a cookie, we'll store the initial funnel ID if it wasn't changed by the random number
            setcookie($moddedFunnelId, $FunnelId, time() + (86400 * 30), '/',  PARENT);

            //set the session funnel ID to our newly selected funnel ID
            $_SESSION['FunnelId'] = $FunnelId;
        }

        //visitor is already a part of this test, send them on the same path
        else {
            $FunnelId = $_COOKIE[$moddedFunnelId];
            $_SESSION['FunnelId'] = $FunnelId;
        }
    }

    //Female Factor - V2

    if($_GET['fid'] == '670'){

        //store the funnel ID we're splitting for use in the mod cookie
        $moddedFunnelId = 'moddedFunnelId' . $_GET['fid'];

        //check to see if this visitor has already entered this test
        if(!isset($_COOKIE[$moddedFunnelId])) {

            //generate a random number to choose the test path
            $randomNumber = rand(1, 670);

            //send 50% of visitors to 1327
            if ($randomNumber <= 50){
                $FunnelId = 674;
            }

            //store the new funnel ID in a cookie, we'll store the initial funnel ID if it wasn't changed by the random number
            setcookie($moddedFunnelId, $FunnelId, time() + (86400 * 30), '/',  PARENT);

            //set the session funnel ID to our newly selected funnel ID
            $_SESSION['FunnelId'] = $FunnelId;
        }

        //visitor is already a part of this test, send them on the same path
        else {
            $FunnelId = $_COOKIE[$moddedFunnelId];
            $_SESSION['FunnelId'] = $FunnelId;
        }
    }

    //Female Factor - V3

    if($_GET['fid'] == '671'){

        //store the funnel ID we're splitting for use in the mod cookie
        $moddedFunnelId = 'moddedFunnelId' . $_GET['fid'];

        //check to see if this visitor has already entered this test
        if(!isset($_COOKIE[$moddedFunnelId])) {

            //generate a random number to choose the test path
            $randomNumber = rand(1, 671);

            //send 50% of visitors to 1327
            if ($randomNumber <= 50){
                $FunnelId = 675;
            }

            //store the new funnel ID in a cookie, we'll store the initial funnel ID if it wasn't changed by the random number
            setcookie($moddedFunnelId, $FunnelId, time() + (86400 * 30), '/',  PARENT);

            //set the session funnel ID to our newly selected funnel ID
            $_SESSION['FunnelId'] = $FunnelId;
        }

        //visitor is already a part of this test, send them on the same path
        else {
            $FunnelId = $_COOKIE[$moddedFunnelId];
            $_SESSION['FunnelId'] = $FunnelId;
        }
    }


    //Female Factor - V4

    if($_GET['fid'] == '672'){

        //store the funnel ID we're splitting for use in the mod cookie
        $moddedFunnelId = 'moddedFunnelId' . $_GET['fid'];

        //check to see if this visitor has already entered this test
        if(!isset($_COOKIE[$moddedFunnelId])) {

            //generate a random number to choose the test path
            $randomNumber = rand(1, 672);

            //send 50% of visitors to 1327
            if ($randomNumber <= 50){
                $FunnelId = 676;
            }

            //store the new funnel ID in a cookie, we'll store the initial funnel ID if it wasn't changed by the random number
            setcookie($moddedFunnelId, $FunnelId, time() + (86400 * 30), '/',  PARENT);

            //set the session funnel ID to our newly selected funnel ID
            $_SESSION['FunnelId'] = $FunnelId;
        }

        //visitor is already a part of this test, send them on the same path
        else {
            $FunnelId = $_COOKIE[$moddedFunnelId];
            $_SESSION['FunnelId'] = $FunnelId;
        }
    }

}

### END MODIFY FUNNEL ID FOR SPLIT TESTING ###

# we store the cat and t_id for the leadsource
if(isset($_GET['tid'])){ 	$_SESSION['tid'] = $_GET['tid']; }
if(isset($_GET['t_id'])){ 	$_SESSION['tid'] = $_GET['t_id']; }
if(isset($_GET['cid'])){ 	$_SESSION['cid'] = $_GET['cid'];  }

# grab any ipaddress
$_SESSION['ip'] = ip2long($_SERVER['HTTP_X_FORWARDED_FOR']);


#print_r($_SESSION);
if(isset($_POST['rOrderId'])){
    # Newer formate with POST variables
    /*
    [rContactId] => 1
    [rOrderId] => 363876
    [rSku] => BPS-Basic
    [rTotal] => 59.21
    [rTax] => 2.22
    [rShipping] => 9.99
    */
    $_SESSION['OrderId'] = $_POST['rOrderId'];
    $_SESSION['ContactId'] = $_POST['rContactId'];
    $_SESSION['Sku'] = $_POST['rSku'];
    $_SESSION['Total'] = $_POST['rTotal'];
    $_SESSION['Tax'] = $_POST['rTax'];
    $_SESSION['Shipping'] = $_POST['rShipping'];
    $_SESSION['Items'] = $_POST['rItems'];

}

# TID COOKIE
# we need to do some cookie stuff for all affialite tids.
# we set this on the landing pages, buase the checkout page
# is on a different domain and cannot access the cookie
if(isset($_GET['tid'])){
    # If tid = default we want to make sure we dont overwrite an older cookie
    if($_GET['tid'] == BRANDKEY){
        if(isset($_COOKIE['tid'])) {
            # grab older cookie and ignore the default
            $_SESSION['tid'] = $_COOKIE['tid'];
            $_SESSION['cid'] = $_COOKIE['cid'];
            $tid = $_COOKIE['tid'];
            $cid = $_COOKIE['cid'];
        }
    } else {
        $_SESSION['tid'] = $_GET['tid'];
        $_SESSION['cid'] = $_GET['cid'];

        $tid = $_GET['tid'];
        $cid = $_GET['cid'];
        # not default so we set a 30 day cookie for this afflaite
        # kill old cookie
        setcookie('tid', $_GET['tid'], time()-10, "/");
        setcookie('cid', $_GET['cid'], time()-10, "/");
        # create a new cookie
        setcookie('tid', $_GET['tid'], time()+60*60*24*30, "/");
        setcookie('cid', $_GET['cid'], time()+60*60*24*30, "/");
    }
} else {
    # no tid was passed in, so we want to see if there is a cookie
    if(isset($_COOKIE['tid'])) {
        # grab the cookie and set tid.
        $_SESSION['tid'] = $_COOKIE['tid'];
        $_SESSION['cid'] = $_COOKIE['cid'];
        $tid = $_COOKIE['tid'];
        $cid = $_COOKIE['cid'];
    }
}

if(isset($_GET['Var1'])){  $_SESSION['Var1'] = $_GET['Var1'];  }
if(isset($_GET['Var2'])){  $_SESSION['Var2'] = $_GET['Var2'];  }
if(isset($_GET['Var3'])){  $_SESSION['Var3'] = $_GET['Var3'];  }


# need a way to make page for popup templates
$_SESSION['popupParent'] = $_SERVER['PHP_SELF'];
