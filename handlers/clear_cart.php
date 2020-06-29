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

unset($_SESSION['cart'], $_SESSION['cartcount']);
