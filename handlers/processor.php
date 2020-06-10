<?php
define('ROOT', $_SERVER['DOCUMENT_ROOT']); 
require_once (ROOT.'/includes/configs.php');

//print_r($_POST);

if(isset($_GET['file'])){
	$url = 'http://' . CRM . '/IPN2/'.$_GET['file'].'?'.$_SERVER['QUERY_STRING'];
	
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_HEADER, 0); // no headers in the output
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); // output to variable
	curl_setopt($ch, CURLOPT_PROXYTYPE, 'HTTP');
	
	$raw = curl_exec($ch);
	$error = curl_error($ch);
	$info = curl_getinfo($ch);
	curl_close($ch);
	
	print_r($raw);
} else 
if(isset($_POST['file'])){
	
	$url = 'http://' . CRM . '/IPN2/'.$_POST['file'];
	$response = sendCurl($url, $_POST);
	
	print_r($response);
}


?>
