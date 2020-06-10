<?php
define('ROOT', $_SERVER['DOCUMENT_ROOT']);
require_once (ROOT.'/includes/configs.php');

$url = CDN10X . '/footer_pages/contact.php';
$fields = array(
    'email' => urlencode(SUPPORT_EMAIL),
    'phone' => urlencode(PHONE),
    'company' => urlencode(COMPANY),
    'address' => urlencode(ADDRESS_2LINE),
    'brand' => urlencode(BRAND)
);
$data = sendCurl($url, $fields);
?>

<style>
    .modal-body{
        font-family: 'Lato', sans-serif;
        padding:0 40px 40px 40px;
    }
    .mTitle{
        font-weight:bold;
        color:#444444;
        margin-bottom: 20px;
        font-size:25px;
    }
    p.mDesc{
        text-transform:uppercase;
        font-weight:bold;
        font-size:18px;
        color:#444444;

    }
    ul.mList{
        padding:0;
        list-style: none;
    }
    ul.mList li{
        background: url("<?=CDN?>/images/check.png") no-repeat 0 14px;
        padding-left: 26px;
        font-size: 18px;
        line-height: 38px;
    }
    .modal-header{
        border-bottom:none;
    }
    .close{
        color:#d20000;
        font-weight:bold;
        opacity: 1;
        font-size: 30px;
    }
    .modal-content{
        border-radius:0;
        border:5px solid #aaaaaa;
    }
    .modal-dialog{
        max-width:535px;
    }
</style>

<div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <h2 class="mTitle">Save Time and Money with AutoRefill!</h2>
            <p class="mDesc">Member Benefits:</p>
            <ul class="mList">
                <li>Additional 10% savings on continued orders</li>
                <li>FREE shipping forever!</li>
                <li>Locked-in pricing</li>
                <li>Never risk running out. Receive your product on YOUR schedule</li>
                <li>No commitments or enrollment fees - easy to pause, modify, or cancel</li>
            </ul>
        </div>
    </div>
</div>
