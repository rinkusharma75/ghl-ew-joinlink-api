<?php
define('ROOT', $_SERVER['DOCUMENT_ROOT']);
require_once (ROOT.'/includes/configs.php');

$ContactId = $_SESSION['ContactId'];
$TagId = $_GET['tag'];

echo $ContactId;
echo $TagId;

if($ContactId && $ContactId != '') {
    if($_GET['add'] && ($TagId && $TagId != '')) {
        addTag($ContactId, $TagId);
    }
    if($_GET['remove'] && ($TagId && $TagId != '')) {
        removeTag($ContactId, $TagId);
    }
}