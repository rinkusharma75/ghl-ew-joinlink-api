<?php
define('ROOT', $_SERVER['DOCUMENT_ROOT']);
require_once (ROOT.'/includes/configs.php');

$email = $_GET['email'];
$firstName = $_GET['firstName'];
$phone = $_GET['phone'];
$sms = $_GET['sms'];
$listId = $_GET['listId'];
$nextUrl	= $_GET['nextUrl'];
$noticeText = $_GET['noticeText'];


if($noticeText == ''){ $noticeText = 'You have been opted in'; }

if($email == ''){ $email = $_POST['email']; }
$email=trim($email);
if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $reponse = contactAdd($email, $firstName, '', $phone);
    $reponse = json_decode($reponse, true);
    $ContactId = $reponse['value'];


    if($listId != ''){
        # new code to add to maropost
        $response = maropostAdd($ContactId, $listId, $sms);
    }

    if($nextUrl != ''){
        echo $noticeText;
        echo "
            <script>
                 setTimeout(function() {   window.location = '$nextUrl';  }, 2000);
            </script>";
    }

}
else {
    echo 'Please enter a valid email.';
}
