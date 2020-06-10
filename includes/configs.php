<?php

# Company and domain related
define('DOMAIN', $_SERVER['SERVER_NAME']);
define('PARENT', 'funnels.10x-crm.com');
define('PARENTSTAGE', 'stage.funnels.10x-crm.com');
define('SECURE', 'https://secure.' . PARENT);
define('STAGESECURE', 'https://stagesecure.' . PARENT);
define('BRAND', '10X');
define('COMPANY', '10X');
define('PHONE', '888-888-8888');
define('TEL', '18888888888');
define('SUPPORT_EMAIL', 'support@10X.com');
define('SUPPORT_HOURS', 'Monday - Friday from 8am to 5pm CT');
define('ADDRESS', '3100 Technology Drive Plano, TX 75074');
define('ADDRESS_2LINE', '3100 Technology Drive <br/> Plano, TX 75074');
define('CDN10X', 'https://cdn.10x-crm.com');
define('CRM', 'primalhealthcrm.com');
define('CDN', 'https://cdn.' . CRM);
define('HEAP', '');
define('HOTJAR', '');
define('GA', '');
define('LOGO', 'https://10x-crm.com/images/10X_logo.png');
define('ERROR_PAGE', '');
# need a domain id for page tracking
define('DOMAINID', '1');
define('GATEWAY', '');
//Used to encrypt json data - 20 random characters
define('JSONKEY','hPexkcthovprf7zOJda5');
//Used to name session and should be the default tid
define('BRANDKEY', '10X');
#Set a default them and define it as a variable if it hasnt been over ridden
define('THEME', 'default');

# get the page template
if(isset($_GET['page'])){
	$File = $_GET['page'];
	$Page = $_GET['page'];
	$FunnelId = $_GET['fid'];
	
	$getVariables = $_SERVER['QUERY_STRING'];
	$getVariables = str_replace("fid=$FunnelId&page=$Page&", '', $getVariables);
	$getVariables = str_replace("fid=$FunnelId&page=$Page", '', $getVariables);
	
	if(!file_exists(ROOT."/pages_funnels/$File.php") && !file_exists(ROOT."/pages_presells/$File.php")){
		header("Location:/404?p=$File&fid=$FunnelId");
	} 
}


if (!function_exists("disp"))
{
  function disp($data, $die = true)
  {
    echo "<pre>";
    var_dump($data);
    echo "</pre>";
    if ($die == true)
    {
    	exit("An error has occured. Please <a href='javascript:location.reload();'>click here</a> to try again!");
    }
  }
}

# need all the function from CRm, this file gets replaced on updates.
require_once('10x-crm.php');
require_once('head_code.php');

# get the base url
$ThePage = explode('?',$_SERVER['REQUEST_URI']);
$ThePage = $ThePage[0];

# track all page visits
trackAllVisit($ThePage, $_SERVER['HTTP_USER_AGENT'], $_SERVER['HTTP_X_FORWARDED_FOR'], DOMAINID, addslashes($_SERVER['QUERY_STRING']));

# want to see each page the visitor goes to
# we are going to use this inside of popops to change the page in the buy button\
if(!isset($_SESSION['Flow'])){
	
	$Flow = array();
	$Flow[] = $_SERVER['HTTP_REFERER'];
	$Flow[] = $ThePage;
	$_SESSION['Flow'] = $Flow;
	
	$ThisPage = $ThePage;
	$LastPage = $_SERVER['HTTP_REFERER'];
	
} else {
	$TotalPages = count($_SESSION['Flow']);
	$ThisPage = $_SESSION['Flow'][$TotalPages - 1];
	$LastPage = $_SESSION['Flow'][$TotalPages - 2];
	
	# dont count page reloads
	if($ThePage != $ThisPage){
		$Flow = $_SESSION['Flow'];
		$Flow[] = $ThePage;
		$_SESSION['Flow'] = $Flow;
	}
}

?>
