<!-- header -->
</head>
<body class="<?=$Body?>" role="document">

<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-NCX3H4L"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog"></div>

<div class="helpfull shadow rounded" style="display: none">
    <span class="helpfullContent"></span>
    <span class="helpfullClose" ><img src="<?=CDN10X?>/images/btn-close.png" alt="close popup" onclick="hideDiv('.helpfull')" /></span>
</div>

<div class="noticeFix">
    <div class="alert alert-warning notice shadow" style="display: none">
        <!--ajax--><img src="<?=CDN10X?>/images/ajax-loader-3.gif" alt="loading" />
        <small> <b>Please wait, validating...</b></small>
    </div>
    <div class="alert alert-danger error shadow cursor" onClick="hideDiv('.error')" style="display: none"></div>
    <div class="data" style="display:none"></div>
</div>

<header id="header" class="hideit">
    <div class="container">
        <div class="row">
            <div class="col-md-6 logowrapper">
                <img id="mainLogo" src="<?=LOGO?>"  class="img-responsive" alt="<?=COMPANY?>" />
            </div>
            <div class="text-right col-md-6 infowrapper">
                <span id="phone-header"><a href="tel:<?=TEL?>">Phone: <?=PHONE?></a></span>
                <span id="email-header"><a href="mailto:<?=SUPPORT_EMAIL?>">Email: <?=SUPPORT_EMAIL?></a></span>
            </div>
        </div>
    </div>
</header>

<div id="advertisement" style="display:none">Advertisement</div>

<?php
include CDN10X . '/global/php/params.php';
?>
