<?php
define('ROOT', $_SERVER['DOCUMENT_ROOT']);
require_once (ROOT.'/includes/configs.php');

$email = $_GET['email'];
$firstName = $_GET['firstName'];
$phone = $_GET['phone'];
$listId = $_GET['listId'];
$noticeText = $_GET['noticeText'];


if($noticeText == ''){ $noticeText = 'Your information has been validated!'; }

if($email == ''){ $email = $_POST['email']; }
$email=trim($email);
if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $reponse = contactAdd($email, $firstName, '', $phone);
    $reponse = json_decode($reponse, true);
    $ContactId = $reponse['value'];


    if($listId != ''){
        # new code to add to maropost
        $response = maropostAdd($ContactId, $listId);
    }

    echo $noticeText;

}
else {
    echo 'Please enter a valid email.';
}
