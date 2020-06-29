<?php
define('ROOT', $_SERVER['DOCUMENT_ROOT']);
require_once (ROOT.'/includes/configs.php');

$email = $_GET['email'];
$tagId = $_GET['tagId'];
$listId = $_GET['listId'];
$nextUrl	= $_GET['nextUrl'];
$noticeText = $_GET['noticeText'];
$formId = $_GET['formId'];
if($noticeText == ''){ $noticeText = 'You have been opted in'; }

if($email == ''){ $email = $_POST['email']; }
$email=trim($email);
if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $reponse = contactAdd($email);
    $reponse = json_decode($reponse, true);
    $ContactId = $reponse['value'];

    if($listId != '' && ACTIVECAMPAIGNURL != '' && ACTIVECAMPAIGNKEY != ''){
        # add contact to active campaign
        $response = activeCampaignAdd($email, $listId);
    }


    if($tagId != ''){
        $data = addTag($ContactId, $tagId);
    }

    if($formId != ''){
        echo "<script>
            heap.identify('".$ContactId."');
            document.forms[\"".$formId."\"].submit();
            </script>";
    }


    if($nextUrl != ''){
        echo $noticeText;
        echo "
            <script>
                 setTimeout(function() {   window.location = '$nextUrl';  }, 2000);
            </script>";
    } else {
        echo $noticeText;
        echo "
            <script>
                setTimeout(function() { hideDiv('.popupFrame');  }, 2000);
            </script>";
    }

}
else {
    echo 'Please enter a valid email.';
}
