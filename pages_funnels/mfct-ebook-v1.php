<?php 
$uturl = $_SERVER['REQUEST_URI'];

$utmvarurl = substr($uturl, strrpos($uturl, '?' )+1)."\n";

if(strpos($uturl, '?') !== false){
 $utmvar = $utmvarurl;
} else{
    $utmvar = '1';
}?>


<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css">

<style>
	
	html {
  scroll-behavior: smooth;
}
	body
	{
		
    font-size: initial;

	}
	
	* {
	font-family: 'Roboto', sans-serif;
}
	a:focus, a:hover {
 
    text-decoration: none;
}
	p
	{
		font-size:20px;
	}
	
	.content p
	{
		font-size:20px;
	}
	.stpp-para .fa-check
	{
		color:rgb(66, 185, 85);
		margin-right:8px;
	}
	
	.font-20txt
	{
		font-size:20px;
	}
	.font-32txt
	{
		font-size:32px;
	}

.nav-link {
	color: #fff;
	text-decoration: none;
}
	.fa-question-circle
	{
font-size: 24px;
    margin-right: 10px;
	}
	
	.lead {
    font-size: 20px;
    font-weight: normal;
    color: #000;
}
	.sticky {
  position: sticky;
  top: 0;
  width: 100%;
}
	.incl-heading-bon h5
	{
		font-size:20px;
		
	}
	.incl-heading-bon p 
	{
		font-size:14px !important;
	}
	.testi-text h4
	{
		    font-size: 22px;
    font-weight: 700;
	}
	.grn-checks
	{
		    color: rgb(66, 185, 85);
	}
	.incl-heading h5
	{
		font-size:20px;
	}
	.chk-pp
	{
		   font-size: 20px;
    text-transform: capitalize;
    font-weight: 700;
	}
	.chk-pp i
	{
		margin-right:10px;
		color:rgb(66, 185, 85);
	}
	
	.faq-right-cls
	{
		    display: flex;
    align-items: center;
    font-size: 24px;
	}

.grey {
	background-color: rgb(23, 23, 23);
	padding: 40px;
	margin: 0;
}
	.go-to-cls
	{
		width:20px;
		height:20px;
	}
.content {
    padding: initial;
    border-radius: initial;
    box-shadow: none;
    background: initial;
    position: unset;
    z-index: unset;
}
	.visa-form-cls
	{
		width:200px;
	}
	.rgt-double-arrows
	{
		color: rgb(66, 185, 159);
    margin-right: 5px;
    font-size: 20px;
    font-weight: 800;
	}
	
.width {
	font-size: 22px;
	margin: 0 240px;
}

.font-style {
	font-style: italic;
	text-decoration: underline;
}
	.line-w-cls
	{
		width:150px;
		height:20px;
	}
	.arrow-width-cls
	{
		width:20px;
	}

.yellow {
	font-weight: 600;
	color: rgb(255, 211, 0);
}
	.stpp-para
	{
		    font-size: 20px;
		    font-weight: 700;
	}

.video-js {
	width: 100%;
	height: 100%;
}

.bg-dangers {
	text-align: center;
    font-size: 26px;
    color: rgb(29, 104, 191);
    border-color: rgb(44, 151, 228);
    background-color: rgb(216, 28, 28);
}

.bg-dangerss {
	text-align: center;
    font-size: 16px;
    color: rgb(255, 255, 255);
    background-color: rgb(204, 0, 0);
    border-color: rgb(45, 45, 45);
}

.text-dangersss {
	color: rgb(204, 0, 0);
}

.bg-dangerss:hover {
	text-align: center;
    font-size: 16px;
    color: rgb(255, 255, 255);
    background-color: rgb(204, 0, 0);
    border-color: rgb(45, 45, 45);
}
	.frm-btn-cls
	{
	color: rgb(0, 40, 63);
    background: rgb(255, 169, 0);
    font-size: 22px;
		padding:10px 0;
	}

.instant {
	font-size: 18px;
	color: rgb(53, 146, 64);
}

.fa-arrow-down {
	font-size: 60px;
    color: rgb(228, 59, 44);
    padding-bottom: 20px;
}

.elInputIUser.elInputIColor {
    background-image: url("https://funnels.liferenu.com/img/mfact-user.png");
    background-repeat: no-repeat;
}

.elInput.elInputBR5 {
  border-radius: 5px !important;
    font-size: 15px;
    padding: 10px;
    height: 50px;
}

.elInputIRight {
    background-position: 97%;
}

.elInputIEmail.elInputIColor {
    background-image: url("https://funnels.liferenu.com/img/mfactemail.png");
    background-repeat: no-repeat;
}
	
	.elInputIPhone.elInputIColor {
    background-image: url("https://funnels.liferenu.com/img/mafact-call.png");
    background-repeat: no-repeat;
}

.fa-angle-right:before {
    content: "\f105";
}

.image {
	width: 350px;
	height: 350px;
}

.elButton .fa_prepended {
    margin-right: 10px;
}

.elButtonTxtColor3 {
    text-shadow: -1px -1px 0px rgb(255 255 255 / 10%);
}

.elButtonFull {
    display: block;
    text-align: center;
    width: 100%;
}
.elButtonSize1 {
    font-size: 18px;
}
.elButton {
    margin-right: auto;
    margin-left: auto;
    color: #FFF;
    font-weight: bold;
    display: inline-block;
    -ms-transform: all .2s ease-in-out;
    -webkit-transform: all .2s ease-in-out;
    transform: all .2s ease-in-out;
    text-align: center !important;
    text-decoration: none !important;
}
	.here-w-img
	{
		width:60%;
	}

.elBtnHP_25 {
    padding-left: 25px !important;
    padding-right: 25px !important;
}

.elBtnVP_10 {
    padding-top: 10px !important;
    padding-bottom: 10px !important;
}

.elButtonRounded {
    border: 1px solid rgba(0,0,0,0.13);
    border-bottom: 4px solid rgba(0,0,0,0.13);
    box-shadow: inset 0 1px 1px 0 rgb(255 255 255 / 22%);
    border-radius: 6px;
}

.elButtonTxtColor3 {
    text-shadow: -1px -1px 0px rgb(255 255 255 / 10%);
}

.elButtonSize1 {
    font-size: 18px;
}
	.just-rel-txt
	{
		    font-size: 40px;
	}

.elButton {
    margin-right: auto;
    margin-left: auto;
    color: #FFF;
    font-weight: bold;
    display: inline-block;
    -ms-transform: all .2s ease-in-out;
    -webkit-transform: all .2s ease-in-out;
    transform: all .2s ease-in-out;
    text-align: center !important;
    text-decoration: none !important;
}

.elButtonSub, .elButtonSub1, .elButtonSub2 {
    display: block;
    opacity: 0.7;
    font-weight: normal;
}
	.value-txtt strong {
	
	font-size: 50px;
    font-weight: 900;
    font-family: "Fjalla One", Helvetica, sans-serif !important;
    color: rgb(45, 45, 45);
}

.values-txtt strong {
	
	font-size: 28px;
    font-weight: 800;
    color: rgb(45, 45, 45);
}

.elButtonFull {
    display: block;
    text-align: center;
    width: 100%;
}

.yellows {
	color: rgb(255, 186, 0);
}

.h3, h3 {
    font-family: fantasy;
    font-size: 3rem;
}

.bg-yellow {
	background-color: rgb(255, 211, 0);
}

.text-left {
	text-align: left;
}

.read {
	width: 44%;
}
	.few-txtt
	{
		    font-size: 28px;
    color: rgb(0, 0, 0);
	}

.dreams {
    font-size: 28px;
    font-weight: 900;
    color: #cc0000 !important;
    font-family: "Fjalla One", Helvetica, sans-serif !important;
	    margin: 25px 0;
}

.font-styles {
	font-style: italic;
}
	.faqs-head-cls
	{
		font-size: 24px  !important;
    font-weight: 700;
    align-items: center;
	}

.bg-yellows {
	font-size: 14px;
	background-color: rgb(255, 168, 3);
}
.hero-sec-video
	{
		width:100%;
		height:450px;
	}
.leads {
	font-size: 1.25rem;
    font-weight: 600;
}

.text-dangers {
	font-family: fantasy;
	color: rgb(204, 0, 0);
}
	.cross-icon-cls
	{
		color:rgb(204, 0, 0);
		font-size: 18px;
    margin-right: 7px;
	}

.look {
	width: 50%;
}

.bg-face {
	background-color: rgb(255, 228, 149);
}

.text-justify {
	text-align: justify;
}

.guarantee {
	width: 100%;
}

.title-area h2{
    font-size: 46px;
    color: #cc0000;
    font-weight: bold;
}
.peek-sec .title-area h2
{
    font-size: 40px;
    color: #000;
    font-weight:700;
}
.bonus-info img
{
    width: 120px;
    margin-right: 5px;
}
.bonus-info span{
    font-size: 24px;
    font-weight: 700;
}
.bounus-box{
    padding: 10px;
    background-color: rgb(85, 182, 248);
    border-color: rgb(255, 255, 255);
    background-image: url(https://funnels.liferenu.com/img/m-fact-wtxgdbg.webp);
    -webkit-box-shadow: 0 1px 5px rgb(0 0 0 / 20%);
    -moz-box-shadow: 0 1px 5px rgba(0,0,0,0.2);
    box-shadow: 0 1px 5px rgb(0 0 0 / 20%);
    margin:6px 0;
}
.bounus-head
{
    text-align: center;
    font-size: 14px;
    color: rgb(255, 255, 255);
    background-color: rgb(24, 123, 191);
}
.bonus-info p{
    font-size: 14px;
}
.elButtonMain
{
color: rgb(0, 40, 63);
   
    font-size: 25px;

    color: #000;
    font-weight: bold;
    display: inline-block;
    -ms-transform: all .2s ease-in-out;
    -webkit-transform: all .2s ease-in-out;
    transform: all .2s ease-in-out;
    text-align: center !important;
    text-decoration: none !important;
   
}
	.peek-sec
	{
    padding-top: 60px;
    padding-bottom: 30px;
	}
	
.elButtonSub
{
    font-size: 14px;
    opacity: 0.7;
    color: #000;
}
.download-btn-cls {
    background: rgb(255, 169, 0);
    display: inline-block;
    width: 100%;
    text-align: center;
    text-decoration: none;
    border: 1px solid rgba(0,0,0,0.13);
    border-bottom: 4px solid rgba(0,0,0,0.13);
    text-shadow: -1px -1px 0px rgb(255 255 255 / 10%);
    padding: 8px 0;
   
}
.ebook-p
{
    font-size: 20px;
    font-weight: 500;
}
.click-link-cls
{
    font-size: 16px;
    font-weight: 700;
    display: inline-block;
}
.ea-buttonRocking
{
    animation:rocking 2s infinite;
    animation-timing-function:cubic-bezier(0, 0, 0.58, 1);
    transition:.2s
}
    @keyframes rocking{
        0%{transform:rotate(0deg)
        }
        25%{transform:rotate(0deg)
        }50%{transform:rotate(2deg)
        }75%{transform:rotate(-2deg)}
        100%{transform:rotate(0deg)}
    }
    .ea-buttonRocking:hover{
        animation:none !important
    }
.getting-sec
{
    background-color: rgb(243, 243, 243);
}
.getting-sec .title-area h2
{
    font-size: 55px;
    color: rgb(45,45,45);
    font-weight:700;
	padding-top: 24px;
	margin: 0;
}
	
	
.bdr-line
{
    border-top: 8px solid rgb(45, 45, 45);
    width: 300px;
    margin: auto;
}
.book-box h3
{
    font-size: 40px;
    color: rgb(0, 0, 0);
}
.book-box p
{
    font-size: 20px;
    color: rgb(0, 0, 0);
}

.value {
	font-family: fantasy;
	font-size: 50px;
	font-weight: 600;
}

.values {
	font-family: fantasy;
	font-size: 30px;
	font-weight: 400;
}
	

.faqs {
	font-family: fantasy;
	font-size: 50px;
	font-weight: 400;
}

.half {
	border-top: 5px solid rgb(45, 45, 45);
	color: inherit;
    opacity: 1;
	width: 20%;
	margin: auto;
}

.footer-paragraph {
	font-size: 14px;
}

.footer-content p {
	font-size: 10px;
}

.main {
	width: 70%;
}

.footer-contents {
	font-size: 13px;
}
.mbook-side-image
	{
		width:75%;
	}
.desktop {display: block;}
.mobile {display: none;}
.book-mockup-img
	{
		width:50%;
		
	}
	.bonus-image-cls
	{
	width: 270px;
    margin: 15px 0px;
	}
	.side-ebook-image
	{
		width: 65px;
    border: 2px solid #000;
    border-radius: 10px;
	}
@media screen and (max-width: 768px) {

.desktop {display: none;}
.mobile {display: block;}
.mbook-side-image
	{
		width:100%;
	}
	.book-mockup-img
	{
		width:100%;
		margin-top:30px;
	}
}

.bg-yellows:hover {
    font-size: 14px;
    background-color: rgb(255, 168, 3);
}

.btns-primary {
	color: rgb(255, 255, 255);
    background: rgb(24, 123, 191);
    font-size: 20px;
	box-shadow: inset 0 0 0 2px rgb(255 255 255 / 20%);
    text-decoration: none !important;
	border: 1px solid rgba(0,0,0,0.13);
    border-bottom: 4px solid rgba(0,0,0,0.13);
}

.btns-primary:hover {
	color: rgb(255, 255, 255);
    background: rgb(24, 123, 191);
    font-size: 20px;
	box-shadow: inset 0 0 0 2px rgb(255 255 255 / 20%);
    text-decoration: none !important;
	border: 1px solid rgba(0,0,0,0.13);
    border-bottom: 4px solid rgba(0,0,0,0.13);
}

.ebooks {
	color: rgb(255, 255, 255);
    background: rgb(0, 0, 0);
    font-size: 20px;
	box-shadow: inset 0 1px 0 rgb(255 255 255 / 20%);
	border-radius: 0;
	border: 1px solid rgba(0,0,0,0.13);
    border-bottom: 4px solid rgba(0,0,0,0.13);
}

.ebooks:hover {
	color: rgb(255, 255, 255);
    background: rgb(0, 0, 0);
    font-size: 20px;
	box-shadow: inset 0 1px 0 rgb(255 255 255 / 20%);
	border-radius: 0;
	border: 1px solid rgba(0,0,0,0.13);
    border-bottom: 4px solid rgba(0,0,0,0.13);
}
.inner-image
	
	{
		width:450px;
	}
@media screen and (max-width: 768px) {

.width {
    font-size: 15px;
    margin: 0;
}
	.inner-image
	
	{
		width:100%;
	}

	
	.value-txtt strong {
	
	font-size: 30px;
    font-weight: 900;
    font-family: "Fjalla One", Helvetica, sans-serif !important;
    color: rgb(45, 45, 45);
}

.values-txtt strong {
	
	font-size: 20px;
    font-weight: 800;
    color: rgb(45, 45, 45);
}
	
.image {
	width: 300px;
	height: 300px;
}
	
.grey {
    background-color: rgb(23, 23, 23);
    padding: 40px 0;
    margin: 0;
}
	
.content p {
	font-size: 18px;
	
}
	p
	{
		font-size:18px;
	}
	
.yellows {
    color: rgb(255, 186, 0);
    font-size: 30px;
}
	
.yellows h3 {
	font-size: 24px;
}
	
.h5, h5 {
    font-size: 0.8rem;
}
	
.content h2 {
	font-size: 22px;
    margin: 20px 0;
}
	
.contents h3 {
	font-size: 22px;
}
	
.read {
    width: 100%;
}
	
.py-5 {
    padding-top: 2rem!important;
    padding-bottom: 2rem!important;
}

.px-5 {
    padding-right: 2rem!important;
    padding-left: 2rem!important;
}
	
.dreams {
    font-family: fantasy;
  font-size: 22px;
    margin-top: 25px !important;
    margin-bottom: 25px !important;
}
	
.look {
    width: 100%;
}
	
.h3, h3 {
    font-family: fantasy;
    font-size: 2rem;
}
	
.leads {
    font-size: 0.9rem;
    font-weight: 600;
}
	
a {
    color: var(--bs-link-color);
    text-decoration: underline;
	font-size: 14px;
}
	
.bonus-info span {
    font-size: 24px;
    font-weight: 700;
}
	
.bonus-info p {
    font-size: 16px;
}
	
.elButtonMain {
    font-size: 17px;
    color: #000;
    font-weight: bold;
    display: inline-block;
    -ms-transform: all .2s ease-in-out;
    -webkit-transform: all .2s ease-in-out;
    transform: all .2s ease-in-out;
    text-align: center !important;
    text-decoration: none !important;
}
	
.elButtonSub {
    font-size: 10px;
    opacity: 0.7;
    color: #000;
}

.ebook-p {
    font-size: 18px;
    font-weight: 500;
}
	
.peek-sec .title-area h2 {
    font-size: 22px;
    color: #000;
    font-weight: 700;
}
	
.getting-sec .title-area h2 {
    font-size: 24px;
    color: rgb(45,45,45);
    font-weight: 700;
    padding-top: 50px;
    margin: 0;
}
	
.bdr-line {
    border-top: 3px solid rgb(45, 45, 45);
    width: 260px;
    margin: auto;
}
	
.elButtonSize1 .elButtonSub, .elButtonSize1 .elButtonSub1, .elButtonSize1 .elButtonSub2 {
    font-size: 10px;
}

.mfs_22 {
    font-size: 16px !important;
}
	
.value {
	font-family: fantasy;
	font-size: 20px;
	font-weight: 600;
}

.values {
	font-family: fantasy;
	font-size: 17px;
	font-weight: 400;
}
	
	

.faqs {
	font-family: fantasy;
	font-size: 30px;
	font-weight: 400;
}

.half {
	border-top: 3px solid #000;
	color: inherit;
    opacity: 1;
	width: 20%;
	margin: auto;
}

.footer-paragraph {
	font-size: 14px;
}

.footer-content p {
	font-size: 10px;
}
	
.footer-contents {
    font-size: 9px;
}
	.hero-sec-video
	{
		width:100%;
		height:250px;
	}
	.just-rel-txt {
    font-size: 30px;
}
}
	
/* Created By Deepanshu Joshi (25th/october/2022) */
	
.sidebar {
    position: sticky;
    top: 0;
    float: left;
}
	
/* End Created By Deepanshu Joshi */
	
</style>
<script type="text/javascript">(function e(){var e=document.createElement("script");e.type="text/javascript",e.async=true,e.src="//staticw2.yotpo.com/OpW0C7UxWDYRk1ZnK1OhrFzzhlVSYFUIM1ashMdf/widget.js";var t=document.getElementsByTagName("script")[0];t.parentNode.insertBefore(e,t)})();</script>
</head>
<body>
	
	<?php

    /*Clear Cart*/
    unset($_SESSION['cart']);
    unset($_SESSION['cartcount']);


$productnames=array('M-Factor eBook');
$sku=array('M-FACTOR-EBOOK');
$price=array(5);
$qty=array(1);
$shipping=array(0);
$subscription=array(0);
$monthly=array(0);
$override=array(0);
$ProdImg = CDN . '/img/m-factor-main-cover.png';
$ProdImg1 = CDN . '/img/m-factor-main-cover.png';


    require_once(ROOT . '/includes/page_template_parts/multi-json-order-logic-front.php');
    ?>
	
	
<section class="bg-black">
<div class="container">
<ul class="bg-black nav justify-content-end py-2">
<li class="nav-item">
<a class="nav-link active" aria-current="page" href="mailto:help@LIFERENU.com"><b>Need Help?</b> Email Me HERE</a>
</li>
</ul>	
</div>	
</section>
	
<section class="grey">
<div class="container">
<div class="width bg-black text-white text-center py-2">
For Anyone Looking To <b class="font-style">Lose Weight, Feel Great, And Look Younger</b>	
</div>	
<div class="contentt">
	<div class="desktop ">
<p class="text-center text-white display-6 pt-3 just-rel-txt">"Just Released Book Reveals The <b class="yellow">New Science Backed <br> Way</b> To Burn Fat By Optimizing Your Metabolism <b class="yellow text-decoration-underline">Without <br> Harsh, OR Hard To Stick To Diets Or Exhaustive Exercise.</b>"</p>
	</div>
	<div class="mobile">
<p class="text-center text-white display-6 pt-3 just-rel-txt">"Just Released Book Reveals The <b class="yellow">New Science Backed Way</b> To Burn Fat By Optimizing Your Metabolism <b class="yellow text-decoration-underline">Without Harsh, OR Hard To Stick To Diets Or Exhaustive Exercise.</b>"</p>
	</div>
	
	<p class="text-center text-white lead">And This New Way of Fat Loss And Getting Into Shape Has NOTHING To Do With Keto, Paleo, Atkins Or Any Other Fad Diets.  It's Not<br>About Working Out Any More Than You Already Are Or Even How Old You Are... </p>
<p class="text-center text-white lead">The Best Part Is That You Don't Have To Give Up Your Favorite Foods, Sacrifice Your Social Life Or Do Even One<br>More Minute Of Cardio...</p>
<p class="text-center text-white lead">As Long As You Follow The 5 Simple Rules That I Call The M-Factor You'll Soon Have The Body Of Your Dreams.</p>	
</div>
<div class="row" id="scroll-order">
<div class="col-md-8">
<div class="mt-3">
	<div class="desktop"> 
		<div id="vidalytics_embed_yyoKMYndrSepDFoL" style="width: 100%; position:relative; padding-top: 56.25%;"></div>
<script type="text/javascript">
(function (v, i, d, a, l, y, t, c, s) {
    y='_'+d.toLowerCase();c=d+'L';if(!v[d]){v[d]={};}if(!v[c]){v[c]={};}if(!v[y]){v[y]={};}var vl='Loader',vli=v[y][vl],vsl=v[c][vl + 'Script'],vlf=v[c][vl + 'Loaded'],ve='Embed';
    if (!vsl){vsl=function(u,cb){
        if(t){cb();return;}s=i.createElement("script");s.type="text/javascript";s.async=1;s.src=u;
        if(s.readyState){s.onreadystatechange=function(){if(s.readyState==="loaded"||s.readyState=="complete"){s.onreadystatechange=null;vlf=1;cb();}};}else{s.onload=function(){vlf=1;cb();};}
        i.getElementsByTagName("head")[0].appendChild(s);
    };}
    vsl(l+'loader.min.js',function(){if(!vli){var vlc=v[c][vl];vli=new vlc();}vli.loadScript(l+'player.min.js',function(){var vec=v[d][ve];t=new vec();t.run(a);});});
})(window, document, 'Vidalytics', 'vidalytics_embed_yyoKMYndrSepDFoL', 'https://quick.vidalytics.com/embeds/t4218U2g/yyoKMYndrSepDFoL/');
</script>

	</div>
	
	<div class="mobile">
	<div id="htSi8OUVoIR4rfeA" style="width: 100%; position:relative; padding-top: 175%;"></div>
<script type="text/javascript">
    (function (v, i, d, a, l, y, t, c, s) {
        y='_'+d.toLowerCase();if(!v[y]){v[y]={}}if(!v[y].embeds){v[y].embeds={}}
        t=function(){if(v[d]&&v[d].Embed){var ve=v[d].Embed;c=new ve();c.run(a);c.loadCss();}else{setTimeout(t,1000)}};s=new XMLHttpRequest();s.open("GET",l+'?ac='+(new Date()).getTime(),true);
        s.onreadystatechange=function(){if(s.readyState==4){if((s.status==200||s.status==304)){var sd=JSON.parse(s.responseText);v[y].embeds[a]={type:"video",options: sd};t();}}};s.send();
    })(window, document, 'Vidalytics', 'htSi8OUVoIR4rfeA', 'https://quick.vidalytics.com/embeds/t4218U2g/htSi8OUVoIR4rfeA/player.settings.json');
</script>

	</div>
<!--<iframe title="vimeo-player" src="https://player.vimeo.com/video/385145267?h=2ce85e028d"  class="hero-sec-video" frameborder="0" allowfullscreen></iframe>--->
</video>	
</div>
<p class="text-center text-white pt-3">Hit Play On The Video</p>
<h3 class="text-center yellows pb-3">What is the M-Factor?</h3>
<div class="content">
<p class="lead text-white"><b class="font-styles">The M - Factor is the counterintuitive approach to losing weight, gaining muscle, and exploding your energy all while reversing the signs of aging.</b> It allows you to eat whatever you want,  while living life on your terms and still achieve the body you've always dreamed of, without having to follow some sort of restrictive diet or spend hours at the gym.</p>

<p class="lead text-white">And it's all achieved by tapping into what I call the M-Factor. Once activated, the M-Factor converts your body from fat storage mode to 24/7 fat burning mode by working in harmony with your key metabolic hormones.</p>

<p class="lead text-white">As a result...you don't have to rely on will-power, constantly battle your cravings, or spend hours in the gym doing cardio. With the M-Factor you'll never struggle again.</p>	
</div>
</div>
<div class="col-md-4">
<div class="text-center bg-white px-3 py-3 mt-3">
<h4 class="few-txtt">Only A Few Days Left</h4>
<img src="https://funnels.liferenu.com/img/m-fact-line.webp" alt="Line" title="Line"  class="line-w-cls" />
<div class="w-100 bg-dangerss py-2 mt-3">This Offer Expires By NOV 20, 2022</div>
<img src="https://funnels.liferenu.com/img/m-factor-main-ebook-img.png" alt="Main Product" title="Main Product" class="img-fluid mt-3 mb-2">
</div>	
<div class="bg-white px-3">
<div class="text-danger h4">Only $5.00 Today</div>
<p>(Save $32.00 today)</p>	
<p>Download The eBook For <!-- $37--> Just $5.00! Delivered instantly. Start reading in the next 2 minutes.</p>
<h5 class="instant">Now Available For Instant Download</h5>
<button onclick="getformVal()">Try it</button>
<i class="fa fa-arrow-down"></i>
	<div class="formff" id="forms">
		<form id="subscription_order_form" method="get" action="javascript:saveData();">
<div class="mb-3">
<input type="text" id="fname" placeholder="First Name" name="name" required  class="form-control elInputIUser elInputIColor elInput elInputBR5 elInputIRight">
</div>
<div class="mb-3">
<input type="email"  class="form-control elInputIEmail elInputIColor elInput elInputBR5 elInputIRight" id="email" placeholder="Enter Email" name="email" required>	
</div>
<div class="mb-3">
<input type="phone"  class="form-control elInputIPhone elInputIColor elInput elInputBR5 elInputIRight" id="phone" placeholder="Enter Phone Number" name="phone" required>	
</div>

			<input type="submit" onclick="getformVal();" name="lead-submit" id="btn-submit-frm" class="elButton elButtonSize1 elButtonColor1 elButtonRounded elButtonPadding2 elBtnVP_10 elBtnHP_25 elButtonShadowN1 elButtonNoShadow elButtonFull elButtonTxtColor3 mfs_22 ea-buttonRocking elButtonCorner0 elBTN_b_0 frm-btn-cls" value="> Go To Step #2">

		<!--	<a href="#submit-form" class="elButton elButtonSize1 elButtonColor1 elButtonRounded elButtonPadding2 elBtnVP_10 elBtnHP_25 elButtonShadowN1 elButtonNoShadow elButtonFull elButtonTxtColor3 mfs_22 ea-buttonRocking elButtonCorner0 elBTN_b_0"  rel="noopener noreferrer" id="undefined-668-496-1044-498-892-160" data-previous-content="<span class=&quot;elButtonMain&quot;><i class=&quot;fa_prepended fa fa-angle-right&quot;></i>Go To Step #2 </span><span class=&quot;elButtonSub&quot; style=&quot;font-size: 14px;&quot;>Get Your eBook Now!</span>" data-href-original="#submit-form"><span class="elButtonMain"><img src="https://funnels.liferenu.com/img/m-fact-next.png" alt="NEXT" title="NEXT"  class="go-to-cls"> Go To Step #2 </span><span class="elButtonSub" style="font-size: 14px;">Get Your eBook Now!</span></a>-->
		</form>
			</div>
		
		
	<div class="text-center py-3">
<p>100% Secure 256-Bit Encrypted Checkout</p>
<img src="https://funnels.liferenu.com/img/icons-visa-form.webp" alt="Visa" title="Visa" class="visa-form-cls" >
<p class="pt-3">Backed by Our 100% <b>Money Back Guarantee.</b></p>
<img src="https://funnels.liferenu.com/img/icons-safe-form.jpg" alt="Safe" title="Safe" class="img-fluid">
</div>
</div>
</div>
</div>
</div>
</section>
	
<section class="bg-black pt-5 pb-5">
<div class="container">
<div class="row">
<div class="col-md-8">
<div class="yellows">
<h3>The M-Factor Is The Ultimate <b class="text-decoration-underline">Shortcut</b></h3>	
</div>	
<div class="content">
<p class="lead text-white"><b>Before I created the M-Factor -</b> I struggled with my weight for years. I tried everything to shed unwanted fat and was on the verge of giving up on ever achieving my fitness goals.</p>
<p class="lead text-white">I was working out 6 days per week, watched everything I ate and did anything and everything to trim down and build muscle.</p>   
<p class="lead text-white font-styles"><b>I tried personal training, hiring a nutritionist, meal services ...you name it.</b></p>
<p class="lead text-white">None of it worked, which led me to <span class="text-decoration-underline">question everything</span> and eventually turning the entire model upside down, breaking all the rules and freeing myself from the chains of old and outdated thinking.</p>
<p class="lead text-white">After several years of trial-and-error,  testing, experimenting and having to figure things out the hard way. Reading every scientific journal, every text book and consulting with top experts, I was finally able to lose weight, and build an incredible amount of muscle. In fact, I got into such great shape, for the first time in my life I was able to compete in and win physique competitions.</p>
<p class="lead text-white">And now, <span class="font-styles text-decoration-underline">you have the opportunity to duplicate my success</span> by simply downloading a $5.00 ebook called  The M-Factor.</p>
<p class="lead text-white text-decoration-underline">Here's how it works:</p>	
</div>
<div class="text-center">
<img src="https://funnels.liferenu.com/img/factor-shortcut.png" alt="Here's how it works" title="Here's how it works" class="img-fluid">
</div>
</div>
<div class="col-md-4">
<div class="bg-white pt-3 pb-5 incl-heading">
<div class="bg-black text-center text-white mx-3 pt-3 pb-1">
<h5>INCLUDED WITH YOUR ORDER</h5>	
</div>
<div class="row pt-3">
<div class="col-2">
<div class="text-center">
<img src="https://funnels.liferenu.com/img/m-fact-next.png" alt="Arrow" title="Arrow" class="arrow-width-cls">	
</div>	
</div>	
<div class="col-10">
<h5>The M-Factor E-Book</h5>
<p>130 page eBook where you learn the M-Factor of Fat Loss and how to see results from day 1.</p>
</div>
</div>
<div class="bg-black text-center text-white mx-3 pt-3 pb-1 px-3">
<h5><b>7 FREE</b> FAST ACTION BONUSES PLUS 6 COMPANION E-BOOKS</h5>	
</div>
<div class="row pt-3">
<div class="col-2">
<div class="text-center">
<img src="https://funnels.liferenu.com/img/m-fact-next.png" alt="Arrow" title="Arrow" class="arrow-width-cls">	
</div>
</div>	
<div class="col-10">
<h5>M-Factor Facebook Group</h5>
<p>Interactive FB Group Where You Can Ask Questions, Get Guidance And Hear From Other M-Factor Users.
</p>
</div>
</div>
<div class="row pt-3">
<div class="col-2">
<div class="text-center">
<img src="https://funnels.liferenu.com/img/m-fact-next.png" alt="Arrow" title="Arrow" class="arrow-width-cls">	
</div>
</div>	
<div class="col-10">
<h5>Bonus Chapter #1</h5>
<p>Amino Acids And Aging</p>
</div>
</div>
<div class="row pt-3">
<div class="col-2">
<div class="text-center">
<img src="https://funnels.liferenu.com/img/m-fact-next.png" alt="Arrow" title="Arrow" class="arrow-width-cls">	
</div>
</div>	
<div class="col-10">
<h5>Bonus Chapter #2</h5>
<p>Nutrition For A Faster Metabolism</p>
</div>
</div>
<div class="row pt-3">
<div class="col-2">
<div class="text-center">
<img src="https://funnels.liferenu.com/img/m-fact-next.png" alt="Arrow" title="Arrow" class="arrow-width-cls">	
</div>
</div>	
<div class="col-10">
<h5>Bonus Chapter #3</h5>
<p>Exercise And Weight Training</p>
</div>
</div>
<div class="row pt-3">
<div class="col-2">
<div class="text-center">
<img src="https://funnels.liferenu.com/img/m-fact-next.png" alt="Arrow" title="Arrow" class="arrow-width-cls">	
</div>
</div>	
<div class="col-10">
<h5>Bonus Chapter #4</h5>
<p>Optimizing Gut Health</p>
</div>
</div>
<div class="row pt-3">
<div class="col-2">
<div class="text-center">
<img src="https://funnels.liferenu.com/img/m-fact-next.png" alt="Arrow" title="Arrow" class="arrow-width-cls">	
</div>
</div>	
<div class="col-10">
<h5>Bonus Chapter #5</h5>
<p>Maximizing Brain Health</p>
</div>
</div>
<div class="row pt-3">
<div class="col-2">
<div class="text-center">
<img src="https://funnels.liferenu.com/img/m-fact-next.png" alt="Arrow" title="Arrow" class="arrow-width-cls">	
</div>
</div>	
<div class="col-10">
<h5>Bonus eBook #1</h5>
<p>Weight Loss Tips From Hollywood Chefs</p>
</div>
</div>
<div class="row pt-3">
<div class="col-2">
<div class="text-center">
<img src="https://funnels.liferenu.com/img/m-fact-next.png" alt="Arrow" title="Arrow" class="arrow-width-cls">	
</div>
</div>	
<div class="col-10">
<h5>Bonus eBook #2</h5>
<p>Ancient Superfoods</p>
</div>
</div>
<div class="row pt-3">
<div class="col-2">
<div class="text-center">
<img src="https://funnels.liferenu.com/img/m-fact-next.png" alt="Arrow" title="Arrow" class="arrow-width-cls">	
</div>
</div>	
<div class="col-10">
<h5>Bonus eBook #3</h5>
<p>21 Things To Do Before Breakfast So You Feel Happy All Day Long</p>
</div>
</div>
<div class="row pt-3">
<div class="col-2">
<div class="text-center">
<img src="https://funnels.liferenu.com/img/m-fact-next.png" alt="Arrow" title="Arrow" class="arrow-width-cls">	
</div>
</div>	
<div class="col-10">
<h5>Bonus eBook #4</h5>
<p>What Are You Really Eating? How To Read Nutrition Facts Food Label</p>
</div>
</div>
<div class="row pt-3">
<div class="col-2">
<div class="text-center">
<img src="https://funnels.liferenu.com/img/m-fact-next.png" alt="Arrow" title="Arrow" class="arrow-width-cls">	
</div>
</div>	
<div class="col-10">
<h5>Bonus eBook #5</h5>
<p>The Complete Guide To Chronic Inflammation</p>
</div>
</div>
<div class="row pt-3">
<div class="col-2">
<div class="text-center">
<img src="https://funnels.liferenu.com/img/m-fact-next.png" alt="Arrow" title="Arrow" class="arrow-width-cls">	
</div>
</div>	
<div class="col-10">
<h5>Bonus eBook #6</h5>
<p>The 5 Day Fitness Challenge</p>
</div>
</div>
	<!--
<div class="bg-black text-center text-white mx-3 pt-3 pb-1">
<h5>M-FACTOR USERS</h5>	
</div>
<div class="mt-3 mx-3">
<iframe title="vimeo-player" src="https://player.vimeo.com/video/385145267?h=2ce85e028d" width="100%" height="230px" frameborder="0" allowfullscreen></iframe>	
</div>
-->
</div>	
</div>
</div>	
</div>
</section>
	
<section class="bg-light pt-5 pb-5">
<div class="container">
<div class="text-center">
<h1 class="font-20txt">Just Look At These M-Factor Transformations</h1>	
</div>
<div class="row pt-5">
<div class="col-md-6">
<div class="text-center">
<img src="https://funnels.liferenu.com/img/m-fact-p-01.jpg" alt="Photo" title="Photo" class="image">	
</div>	
</div>
<div class="col-md-6">
<div class="text-center">
<img src="https://funnels.liferenu.com/img/m-fact-p-02.jpg" alt="Photo" title="Photo" class="image">	
</div>	
</div>
</div>
<div class="row pt-5">
<div class="col-md-6">
<div class="text-center">
<img src="https://funnels.liferenu.com/img/m-fact-p-03.webp" alt="Photo" title="Photo" class="image">	
</div>	
</div>
<div class="col-md-6">
<div class="text-center">
<img src="https://funnels.liferenu.com/img/m-fact-p-04.jpg" alt="Photo" title="Photo" class="image">	
</div>	
</div>
</div>
<div class="row pt-5">
<div class="col-md-6">
<div class="text-center">
<img src="https://funnels.liferenu.com/img/m-fact-p-05.webp" alt="Photo" title="Photo" class="image">	
</div>	
</div>
<div class="col-md-6">
<div class="text-center">
<img src="https://funnels.liferenu.com/img/m-fact-p-06.webp" alt="Photo" title="Photo" class="image">	
</div>	
</div>
</div>
</div>	
</section>

<section>
<div class="container">
<div class="content text-center pt-5 pb-5">
<h2 class="text-dangers font-32txt">Here's How I Went From Being Fat, Tired, And Struggling To Get Into Shape...<br>
To Competing In <b class="text-decoration-underline">And Winning</b> Physique Competitions After The Age Of 40<br>
By <b class="text-decoration-underline font-styles">Ignoring The Prevaling Wisdom, Breaking All The Rules</b>, And Turning The Traditional Weight Loss And Fitness Industry Upside Down</h2>
<p class="lead">This Is Something Completely New, Completely Different, Completely Unlike Anything You've<br>
Ever Seen Or Heard of Before - <b class="text-decoration-underline font-styles">Read The Story Below To Discover The M-Factor For Yourself</b></p>
</div>
<div class="row">
<div class="col-md-8">
	<div class="shadow px-5 py-5">
<p><b>Dear Future M-Factor Success Story</b></p>	
<p><b>From:</b> The laptop of DC Fawcett</p>	
<p><b>Re: Achieving The Body Of Your Dreams (and why it's NOT about diet or exercise)</b></p>	
<p>Would it surprise you to learn, that <b>I got into the best shape of my life after the age of 40 using the information revealed in a $5 dollar book?</b></p>	
<p>Skeptical?</p>	
<p class="text-decoration-underline">You should be.</p>	
<p>After all, you can’t believe everything you read on the internet :-)</p>	
<div class="text-center text-dangers">
<h3>So Let Me Prove It To You</h3>
<img src="https://funnels.liferenu.com/img/m-fact-line.webp" alt="Line" title="Line"  class="line-w-cls">
<h5 class="read bg-yellow text-black text-left px-3 py-2 mt-5">But first, read this disclaimer:</h5>
</div>
<div class="pt-3">
<p class="lead">I have the benefit of experiencing first hand just how powerful the M-Factor is. I'm also the one who developed it.</p>
<p class="lead">The average person who buys any “how to” weight loss information gets little to no results. I’m using these references for example purposes only.</p>
<p class="lead">You must follow the steps outlined in the book for this to work. If you don't <b class="text-decoration-underline">implement them all</b>, it will not work.</p>
<p class="lead">However, I will promise you this - you will still be able to eat most if not all of the foods you love and STILL slim down, add lean healthy muscle, reverse the outward signs of aging and feel better than you have in years.</p>
<p class="lead">And of course you should always check with your primary health care provider before trying any weight loss or fitness routine. Especially if you're currently taking any sort of medication. (especially for hormone related conditions) <b>If you're not willing to accept these terms please DO NOT GET THIS eBOOK.</b></p>
<p class="lead">With that said … let me jump right in and show you how this all works...</p>	
</div>
<h3 class="dreams text-center text-dangers">The Completely Counterintuitive Method To Losing Weight, Building Muscle And Achieving The Body Of Your Dreams At Any Age...</h3>
<div class="content">
<p class="lead">This same M-Factor method that works wonders for both men and women is being used all over the world by athletes, celebrities, models and the wealthy elite. And now you can use it to lose massive amounts of weight, build lean healthy muscle, all while looking and feeling younger, no matter how old or out of shape you are or what you've tried before. </p>
<p class="lead">In turn...</p>
<p class="lead">...Achieve your dream body faster than you ever thought possible.</p>
<p class="lead">...All while continuing to enjoy all of your favorite foods.</p>
<p class="lead font-styles">...And do it without guilt, worry, shame or anxiety that you'll gain all of your weight back.</p>
<p class="lead font-styles">Still skeptical?</p>	
</div>
<h3 class="dreams text-center text-dangers">Look At Wisty Dawnielle, She Used The M-Factor To Go From 245lbs Down To 118!</h3>
<img src="https://funnels.liferenu.com/img/m-fact-02.webp" alt="Image" title="Image" class="img-fluid">
<div class="content">
<p class="lead"><b>And even though she lost <span class="text-decoration-underline">ALL THAT WEIGHT</span> that's not even the best part...</b></p>
<p class="lead">The best part is that she feels amazing!</p>
<p class="lead">Just look at how much younger and healthier she looks. It's like she's a completely different person. </p>
<p class="lead font-styles"><b>And Wisty isn’t the only one either…</b></p>	
</div>
<h5 class="read bg-yellow text-black text-left px-3 py-2 mt-5 mb-5">...Incredible Right?</h5>
<img src="https://funnels.liferenu.com/img/m-fact-03.webp" alt="Image" title="Image" class="img-fluid">
<div class="pt-3">
<p class="lead pt-4">He looks SO much better, healthier and so younger too!!!</p>
<p class="lead font-styles">Here’s another M-Factor user who started using these strategies…</p>	
</div>
<h3 class="dreams text-center text-dangers">Meet Jackie Pascal Who Got Into Such Great Shape She Is Now Competing In Physique Competitions!</h3>
<h5 class="read bg-yellow text-black text-left px-3 py-2 mt-3">...How great does she look?</h5>	
<img src="https://funnels.liferenu.com/img/m-fact-04.webp" alt="Image" title="Image" class="img-fluid mt-3">
<h3 class="dreams text-center text-dangers mt-3">Wisty, Dan And Jackie Are A Group Of Over 1,000 New M-Factor Owners Who Are Doing Things Differently…</h3>
<div class="pt-3">
<p>And you can BET...</p>
<p>This M-Factor model is unlike any method you heard of before…</p>
<p>…This is something completely different, because…</p>
<p class="stpp-para"><i class="fa fa-check" class="stp-checks" aria-hidden="true"></i> We don’t focus on hard to stick to diets that challenge your willpower</p>
<p class="stpp-para"><i class="fa fa-check" class="stp-checks" aria-hidden="true"></i>  We don’t focus on intense or grueling workouts</p>
<p class="stpp-para"><i class="fa fa-check" class="stp-checks" aria-hidden="true"></i>  We don’t focus on doing hours of boring cardio</p>
<p class="stpp-para"><i class="fa fa-check" class="stp-checks" aria-hidden="true"></i>  We don’t focus on carbs, calories or fat intake</p>
<p class="stpp-para"><i class="fa fa-check" class="stp-checks" aria-hidden="true"></i>  We don't make you give up foods you love</p>
<p class="stpp-para pt-4 pb-4">In fact: we rarely (if ever) tell anyone to give up any of their favorite foods at all.</p>	
</div>
<h3 class="dreams text-center text-danger mt-3">Instead We Tap Into The M-Factor Hidden Deep Inside Your Metabolism That Let's You Eat Any Type Of Food You Want, And Still Burn Loads Of Fat...</h3>
<div class="pt-3">
<p class="lead pt-4 pb-4">Like I said…</p>
<p class="lead bg-yellow text-black font-styles px-3 py-2 mt-3"><b>This is something completely different and it has the power to change everything for you…</b></p>
<p class="lead">…and I know that’s true…</p>
<p class="lead">Because it changed everything for me.</p>
<p class="lead font-styles">The M-Factor <b class="text-decoration-underline">model allowed me to get rid of 99% of all the BS</b> that I hated when it comes to losing weight, building muscle and getting healthy…</p>
<p><i class="fa fa-times-circle cross-icon-cls"></i> Like having to starve and deprive yourself of your favorite foods</p>
<p><i class="fa fa-times-circle cross-icon-cls"></i> Being constantly hungry as you fight of insatiable cravings</p>
<p><i class="fa fa-times-circle cross-icon-cls"></i> Having to deal with mood swings (being hangry) </p>
<p><i class="fa fa-times-circle cross-icon-cls"></i> Sacrificing your social life to avoid temptation</p>
<p><i class="fa fa-times-circle cross-icon-cls"></i> Falling off the wagon and having to start all over again</p>	
</div>
<h3 class="dreams text-center text-dangers mt-3">The M-Factor Freed Me From All That And <b class="text-decoration-underline">Allowed Me To</b> Get Into The Best Shape Of My Life After 40!</h3>
<div class="pt-3">
<p><b class="text-decoration-underline">Here’s what my life used to look like and if you've ever tried to lose weight and get into shape, then I’m sure you can relate)…</b></p>
<p>I call this the “Treadmill Of Doom”:</p>
<p><i class="fa fa-times-circle cross-icon-cls"></i> <b>Step 1</b> - You catch a glimpse of yourself in the mirror or in a recent picture someone took. You're horrified so you decide to go on a diet.</p>
<p><i class="fa fa-times-circle cross-icon-cls"></i> <b>Step 2</b> - You do a little research and decide to give one of these "new" fad diets a try.</p>
<p><i class="fa fa-times-circle cross-icon-cls"></i> <b>Step 3</b> - Full of confidence and excitement you go all in. You go to the grocery store and buy all of your "special" food.</p>
<p><i class="fa fa-times-circle cross-icon-cls"></i> <b>Step 4</b> - You get up earlier and hit the gym before work and then do cardio in the evening.</p>
<p><i class="fa fa-times-circle cross-icon-cls"></i> <b>Step 5</b> - For the first few days you feel pretty good. And the scale seems to be moving in the right direction. </p>
<p><i class="fa fa-times-circle cross-icon-cls"></i> <b>Step 6</b> - You're resisting the cravings and staying the course.</p>
<p><i class="fa fa-times-circle cross-icon-cls"></i> <b>Step 7</b> - The mornings come way to fast but you force yourself into the gym and while you missed a few evening cardio sessions you still feel like you're making progress.</p>
<p><i class="fa fa-times-circle cross-icon-cls"></i> <b>Step 8</b> - Soon you start to get sick of eating the same things over and over again. </p>
<p><i class="fa fa-times-circle cross-icon-cls"></i> <b>Step 9</b> - You hold out as long as you can, but now your cravings are really kicking in. </p>
<p><i class="fa fa-times-circle cross-icon-cls"></i> <b>Step 10</b> - Your cheat meal, turns into a cheat day, then a cheat week. </p>
<p><i class="fa fa-times-circle cross-icon-cls"></i> <b>Step 11</b> - Then you give up on the diet altogether and soon the morning workouts are replaced by the snooze button. </p>
<p><i class="fa fa-times-circle cross-icon-cls"></i> <b>Step 12</b> - You feel embarrassed and ashamed of another failed weight loss attempt.</p>
<p><i class="fa fa-times-circle cross-icon-cls"></i> <b>Step 13</b> - A few months later. The vicious cycle repeats.</p>
<p><b>The Treadmill of Doom not only sucked</b>, but kept me stuck for years - forcing me to struggle with my weight and keeping me from building muscle while working my ass off.</p>
<p>To be honest…</p>
<p>I almost gave up on this whole idea of ever achieving my fitness goals.</p>
<p>But before I did...</p>
<p>I wanted to try something different. </p>
<p>Something that - if it worked, would change everything.</p>
<p>And as you're about to find out, what I tried...</p>
<p>...DID work...</p>
<p>And I spent years turning it into a system that anyone can use.</p>	
</div>
<div class="text-center">
<img src="/img/m-fact-05-pro-image.png" alt="Image" title="Image" class="img-fluid mt-5 mb-5 inner-image">
	</div>
	
<h3 class="dreams text-center text-dangers mt-3">I Put This Entire System In A 130 Page Book Called The “M-Factor” And You Can Start Reading It In Just A Few Moments From Now…</h3>
<p>But before you grab your copy.</p>
<p>Let me first introduce myself and tell you about how all this came to be.</p>
<p class="font-styles"><b>My name’s DC Fawcett…</b></p>
<p>You probably haven’t heard that name before. That’s by design.</p>
<p>See, I'm no self described fitness guru or wanna be influencer.</p>
<p>I'm just a regular guy who had a goal to get into incredible shape.</p>
<p>My life’s pretty good…</p>
<p>I’m a husband, Father of 2 amazing children and 3 goofy fur babies. </p>
<p>I also own a gym where I live in Tampa, FL and I’m very proud of the life changing transformations we make happen there every day.</p> 
<p>I’m a 40+ masters physique competitor but you don’t need to be a fitness competitor to get into the best shape of your life even if you are over 40 like me.</p> 
<p>In fact, my wife Sarah and I along with our team help both women and men all over the world lose fat, build healthy muscle and achieve lean, and fit physique they can be proud of.</p>
<p>And we help them do it at any age...</p>	
<p class="look bg-yellow px-2 py-1 mt-5 mb-5"><b>Here's a look at me before...</b></p>
<img src="https://funnels.liferenu.com/img/m-fact-06.webp" alt="Image" title="Image" class="img-fluid">
<p class="look bg-yellow px-2 py-1 mt-5 mb-5"><b>And things couldn't be better...</b></p>
<img src="https://funnels.liferenu.com/img/m-fact-07.webp" alt="Image" title="Image" class="img-fluid mb-3">
<img src="https://funnels.liferenu.com/img/m-fact-08.jpg" alt="Image" title="Image" class="img-fluid">
<p class="look bg-yellow px-2 py-1 mt-5 mb-5"><b>And my results just keep getting better.</b></p>
<img src="https://funnels.liferenu.com/img/m-fact-09.jpg" alt="Image" title="Image" class="img-fluid">
<h3 class="dreams text-center text-dangers mt-3">As We Get To Know Each Other… You’ll Quickly Realize That I’m The Luckiest Person On Earth - So Let’s Talk About Where I Was Just A Few Short Years Ago And Where I Am Today.</h3>
<div class="content">
<p>I was in my 30's running a successful real estate business, but putting in way too many hours.</p>
<p>I had a drive to be successful and I was, but it took a major toll on my health.</p>
<p>I was gaining weight, losing muscle, I had low levels of testosterone due to all of the stress.</p>
<p>I couldn't sleep, I was constantly getting injured during my workouts...</p>
<p>... and I just couldn't seem to get into the kind of shape I wanted to.</p>
<p>I had this dream to compete in mens physique competitions, but at the rate I was going it was nothing more than a pipe dream.</p>	
<p><b>There’s a stupid myth out there..that the harder you work the more rewards will come your way.</b></p>
<p class="font-styles">… Well sometimes it doesn’t work like that.</p>
<p>And if you want to finally achieve the kind of body where people stop dead in their tracks just to look at you, flood you with compliments and then ask you for your secret...</p>
<p>Working harder is almost never the answer...</p>
<p>I know, because I tried.</p>
<p>I gave it everything I had.</p>
<p>I gave it my BEST shot.</p>
<p>And it didn’t work.</p>
<p>I did everything I was told needed to be done. </p>
<p>I did everything right and everything by the book.</p>
<p>But...</p>
</div>
<h3 class="dreams text-center text-dangers mt-3">I Ended Up Gaining Weight, Losing Muscle And Completely Draining My Energy And I Hated It…</h3>
<div class="content">
<p>I hated it because I was always the guy who went above and beyond.</p>
<p>I had goals, dreams and aspirations...I wanted more out of life...</p>
<p>...and from all outwards appearances I was the epitome of success...but inside I felt like a complete failure and I knew something had to change because what I was doing wasn't going to work. </p>
<p>So I did what everyone else out there does in this situation.</p>
<p>I started looking for answers.</p>
<p>I looked everywhere and tried everything.</p>
<p>And just a few months later I found what I was looking for.</p>
<p>A friend I hadn't seen in years stopped by the gym and he looked amazing. He'd lost a ton of weight, add slabs of muscle and he looked younger than I remembered. He shared, his secrets and gave the name a forum he belonged to where guys and gals talked about being "Metabolically Optimized" and how it helped them get the kind of results that others only dreamed of.</p>
<p>This was a cool concept to me, and as I researched more and more I found that most of them were just like me.</p>
<p>They also had once struggled by doing all of the things that we're told we need to do in order to get results.</p>
<p>The only difference was they had optimized their metabolisms to the point that it tool much less work, much less effort and a lot less will-power to achieve incredible results. The only problems was that these people where on prescriptions drugs, and that was not the route I wanted to go, nor is it the route I recommend. I explain why, inside the M-Factor book.</p>
<p>Regardless, I still dove deep into the research they referenced, reached out to doctors and fitness experts I knew and asked questions like is there any way to do this naturally? I showed them the studies, got their interpretation, and their insights.</p> 
<p>And little by little, the pieces of the puzzle slowly started fitting into place.</p>	
</div>
<h3 class="dreams text-center text-dangers mt-3">The M-Factor Is One Of The <span class="text-decoration-underline">Most Legitimate</span> And <span class="text-decoration-underline">Easy-To-Use Ways I Know Of To Effortlessly Transform Your Body Into A Work Of Art...</span></h3>
<div class="content">
<p>Just think about it: </p>
<p><i class="fa fa-angle-double-right rgt-double-arrows"></i> <b>Why is it that some people can eat what they want and never gain weight?</b> The answer is they have a faster metabolism.</p>
<p><i class="fa fa-angle-double-right rgt-double-arrows"></i> <b>Why is there a new diet out every month?</b> Because if diets worked, you'd follow one and get results. </p>
<p><i class="fa fa-angle-double-right rgt-double-arrows"></i> <b>Why does the weight always come back?</b> Because starving yourself only leads to rebound weight gain, by altering your most important fat burning hormones.</p>
<p><i class="fa fa-angle-double-right rgt-double-arrows"></i> <b>Why doesn't doing more cardio work?</b> Because, your body was not made to exercise for long periods. It was made to survive so extra cardio can make your body hold onto fat by forcing it into survival mode.</p>
<p>Understanding and applying the M-Factor was the perfect thing for me and I know it will be the perfect thing for you.</p>	
</div>
<p class="bg-yellow px-3 py-2"><b>And the best part that attracted me to doing it this way?</b></p>
<h3 class="dreams text-center text-dangers mt-3">You Don’t Even Have To Give Up Your Favorite Foods Or Exercise Any More Than You Already Are And In Most Cases You Can Exercise A Lot Less...</h3>
<div class="content">
<p>Which means you can lose weight, trim down, add muscle, increase your energy, look and feel younger and finally achieve the body of your dreams while still eating all of the things you love...</p>
<p><b>All you have to do is optimize a few key metabolic and fat burning hormones. And then let the M-Factor do the rest.</b></p>	
</div>
<h3 class="dreams text-center text-dangers mt-3">And That Was The Birth Of<br>
My Fitness Transformation</h3>
<div class="content">
<p>After doing my research - I started asking the right questions and when I did, I started to see a whole new way to lose weight, gain muscle and reclaim my health.</p>
<p>I had no idea how to easy it could be. </p>
<p>It was like overnight my body shifted from fat storing mode to fat burning mode. </p>
<p>From struggling to add muscle, to getting bigger and stronger than I'd ever been. </p>
<p>From constantly nursing my injuries to becoming almost indestructible. </p>
<p>And from dragging myself through the day to having almost endless amounts of energy.</p>
<p>All I knew how to do was work hard and now I was working smart and the results were like night and day.</p>
<p>And even though I had access to some of the smartest people in the heath industry.</p>
<p class="text-decoration-underline"><b>I still had to make sense of their advice.</b></p>
<p>Looking back, that was probably the hardest part. I mean, if you've been around the fitness and weight loss industry for any length of time then you're well aware that most of these so called "experts" don't exactly see eye to eye. So, trying to figure out truth from opinion was hard at times.</p>
<p>They all have their own way of doing things, and their way doesn't exactly work for everyone.  So I knew that the answer couldn't be about the workouts or the diet.</p>
<p>I knew there was something else going on. Something that was more universal, something that worked for the majority of people and could be individually fine tuned.</p>
<p>Then came the...</p>
<p>Late nights.</p>
<p>Hard work.</p>
<p>And all the stress.</p>
<p>I was hell bent on discovering the secret to rapid fat loss, lean muscle growth, recovery, energy and anti-aging. </p>
<p class="font-styles"><b>I dove in deep like I always do...and I almost quit.</b></p>
<p class="font-styles"><b>But thankfully, I didn't...</b></p>	
</div>
<h3 class="dreams text-center text-dangers mt-3">That Was 3 Years Ago, And <span class="text-decoration-underline">Fast Forward</span> To Today And It Almost Seems Like A Bad Dream</h3>
<div class="content">
<p>I proved the idea of “<span class="text-decoration-underline">following the traditional weight loss path</span>” to be all wrong…</p>
<p>Instead of jumping from diet to diet, driving myself deeper and deeper into the ground, nursing injuries and never making sustainable progress...</p>
<p class="font-styles">I'm now in the best shape of my life, I own a gym along with my wife Sarah and another partner. We're helping men and women every day achieve the kind of results they had once only dreamed of and we're just getting started.</p>	
</div>
<div class="text-center">
<img src="https://funnels.liferenu.com/img/m-fact-10.png" alt="Image" title="Image" class="img-fluid">
<caption>My life has never been better, and now I want to help you achieve your dream body</caption>	
</div>
<div class="content pt-4">
<p>I have more energy than ever before, I feel better, look better and perform better in every way.</p>
<p>Unlike so many fitness and weight loss gurus out there who don't have the science to back up their claims. We've spent years gathering data, testing it on ourselves and the members at our gym. We've fine tuned and tweaked things along the way and then ultimately found a formula for success.</p>
<p>You see when it comes to losing weight and creating incredible physical health, there is nothing more important than your hormones. </p>
<p>I wasted so much time and effort because I didn't know this.</p>
<p>It drove me to the point where I was literally working against my goals.</p>
<p>Instead of me getting lean and muscular I was getting fat, soft and flabby.</p>	
</div>
<h3 class="dreams text-center text-dangers mt-3">Wanna Know What The Main Difference Between The M-Factor Model And The “Old Way” ?</h3>
<p class="bg-yellow px-3 py-2">The Old Way Focuses On Diet And Exercise And Other External Factors While The M-Factor Focuses On Changing Things Internally.</p>
<p class="content">Rather than doing all those things I mentioned above in an effort to lose weight and get into shape...here’s what it looks like now...</p>
<div class="border text-center">
<img src="https://funnels.liferenu.com/img/factor-shortcut.png" alt="Image" title="Image" class="img-fluid">	
</div>
<h3 class="dreams text-center text-dangers mt-5 mb-5">And The Result Of Using This New Way?</h3>
<div class="text-center">
<img src="https://funnels.liferenu.com/img/m-fact-10.jpg" alt="Image" title="Image" class="img-fluid">	
<p class="pt-4">Well, I Think They Speaks For Themselves</p>
<h3 class="dreams text-center text-dangers mt-3">Which Naturally Leads To...</h3>
</div>
<div class="content">
<p>How does it work?</p>
<p>I get asked all the time how both my wife Sarah have made such MAJOR transformations in such a short amount of time. They also want to know if our method works for people who just want to lose weight, tone up a bit and get healthier. </p>
<p>The answer is the M-Factor is for everyone. </p>
<p>And the best part is that not only does it make your body more efficient in every way...from burning fat to building muscle to exploding your energy and looking younger...but it does it with almost zero effort.</p>
<p>What the M-Factor does is it makes your body more receptive to whatever you do. </p>
<p>If you want to lose weight and you do things that support that, you'll lose weight faster than ever before. </p>
<p>If you want to build muscle and get stronger, your body will become more receptive to your strength training routines.</p>
<p>If you want more energy, to look younger and to improve your health then the M-Factor can make all of that and more come true.</p>
<p>It simply makes your body work better.</p>	
</div>
<div class="text-center">
<img src="https://funnels.liferenu.com/img/m-fact-09.png" alt="Image" title="Image" class="img-fluid">
<p class="pt-4">The results speak for themselves</p>
</div>
<div class="content">
<p>The really cool thing is that…</p>
<p>If you follow every single step that I teach, you end up with a rocket ship for a metabolism...</p>
<p>But it’s much more than that..</p>	
</div>
<h3 class="dreams text-center text-dangers mt-3">It’s Actually The First Step Towards Having The Body OF Your Dreams And The Energy To Enjoy It..</h3>
<div class="content">
<p><b>How many diet and exercise programs have you seen come and go through the years?</b></p>
<p><i class="fa fa-times-circle cross-icon-cls"></i> <b>The Keto Diet  - Sure it works at first, but that's only if you make it through the first week of the Keto flu. Then what happens when you go out to dinner, over to a friends house or heaven forbid have a cheat meal?</b></p>
<p><i class="fa fa-times-circle cross-icon-cls"></i> <b>Or Paleo - This is certainly easier to follow than the Keto Diet, but it's still a pain. There are all sorts of restrictions and unless the whole family is doing Paleo, you're cooking for one ...</b></p>
<p><i class="fa fa-times-circle cross-icon-cls"></i> <b>Or Atkins, Whole 30, The Zone And Even The South Beach Diet - All of these approaches just aren't sustainable. Losing weight shouldn't have to be about always making sure you're getting the right amount of carbs, protein and fat or sticking to a certain calorie count or counting your steps...</b></p>
<p class="font-styles">My ability to lose weight, stay lean and gain muscle have stayed consistent for the past 3 years. And that is regardless of what I eat.</p>
<p>Now, speaking of the method...</p>
<p>I’m going to share something that may be a little bit disturbing to you.</p>
<p>Here it goes:</p>
<p>I am going to make you feel so frustrated, upset and frankly pissed off by showing you this.</p>
<p>And the other gurus out there charging thousands of dollars for personal training, meal plans and bootcamps are teaching the opposite of what I teach (except it doesn't work).</p>
<p class="font-styles">Ready for it?</p>	
</div>
<h3 class="dreams text-center text-dangers mt-3">The <span class="text-decoration-underline">#1 Mistake Everyone Else Makes</span> When Trying To Lose Weight And Get Into Shape Is Thinking That They Have To Starve Themselves.</h3>
<div class="content">
<p class="text-decoration-underline"><b>Here’s why:</b></p>
<p>You see, when it comes to losing weight it's not about how much or how little you eat, instead it's about how fast and efficient your metabolism is.</p>
<p>When your metabolism is slow and inefficient no matter how strictly you diet or how much you exercise you simply can't and won't lose weight.</p>
<p>And what makes this approach even more dangerous is the fact that the stricter you are and the more you deprive yourself from eating the things you love, the slower your metabolism becomes. </p>
<p>When I first started trying to lose weight and get into shape - I was SUPER strict. I calculated everything and I even weighed my food.</p>        
<p>All of the so-called weight-loss experts out there are always trying to tell you that the best way to lose weight is to follow some sort of diet while exercising more.</p>
<p>Their strategy is to try to try to burn more calories than you take in.</p>
<p>And by following this strategy - you are actually sabotaging your efforts by:</p>	
</div>
<div class="content">
<p><i class="fa fa-times-circle cross-icon-cls"></i> <b>Resisting your cravings - Did you know that by resisting your cravings you're actually sabotaging your hunger hormones?</b></p>
<p><i class="fa fa-times-circle cross-icon-cls"></i> <b>Limiting your calories - The human body was designed to survive and any threat to its existence is met with resistance.</b></p>
<p><i class="fa fa-times-circle cross-icon-cls"></i> <b>Assuming that dieting is a long term solution - Diets can work in the short term. However, long-term they always fail.</b></p>
<p><i class="fa fa-times-circle cross-icon-cls"></i> <b>Increasing both the frequency and the duration of your workouts -  This is a recipe for disaster, working out longer and harder almost always leads to burnout, injuries and causes your body to resist.</b></p>	
</div>
<div class="content">
<p>This sort of approach requires a lot of time and a lot of energy.</p>
<p>And while on paper it makes sense. The truth is that's NOT how your metabolism works and by following this approach you'll never lose weight. And if you do, it won't last.</p>
<p>And that's what happened to me before I figured out the model.</p>
<p class="text-decoration-underline"><b>The solution?</b></p>	
</div>
<h3 class="dreams text-center text-dangers mt-3">Supercharge Your Metabolism By Dialing In Your Hormones...</h3>
<div class="content">
<p>That's right...</p>
<p>I said it, we don't worry so much about what we eat or how much we exercise and instead focus on turning our metabolism into a super efficient fat burning machine.</p>
<p><b>...Because I'd rather get get lean, build muscle, enjoy healthy energy and feel amazing while eating what I want instead of always feeling hungry, exhausted, irritable and not getting the results I'm looking for.</b></p>
<p class="font-styles text-decoration-underline">No thanks. I did that before and it sucks.</p>
<p>So here's the deal...</p>
<p>...I explain everything in the "M-Factor" it's a <b>X Page</b> book that shows you everything you need to know.</p>	
</div>
<h3 class="dreams text-center text-dangers mt-3">So Here's The Big Idea Behind The M-FACTOR Model</h3>
<div class="content">
<p class="font-styles">Right now, as you're reading this very page...</p>
<p class="font-styles">There's a lot of activity happening in the world of weight-loss.</p>
<p class="font-styles"><b>New science is coming out almost daily and it's flipping the old way of doing things right on its head.</b></p>
<p>This has created a lot of frustration and confusion for people looking for advice and its leaving health experts scratching their heads.</p>
<p>Now, most people looking to lose weight are looking for a new solution, they know first hand that the old way of doing things just doesn't work.</p>
<p>And as you may have guessed it - we have it.</p>
<p>And what's really cool is that it's a long term solution, because instead of depriving yourself for short-term results you're actually fixing your metabolism. </p>	
</div>
<h3 class="dreams text-center text-dangers mt-3">That's Right - Given A Choice Wouldn't You Rather Keep Eating What You Want, While Still Losing Weight?</h3>
<div class="content">
<p class="font-styles">Of course...</p>
<p class="font-styles">And that's where the M-Factor comes in...</p>
<p>It does this beautifully in 5 easy steps...</p>	
</div>
<div class="text-center">
<img src="/img/m-fact-side-image.png" alt="Image" title="Image" class="img-fluid">	
</div>
<div class="content">
<p class="text-decoration-underline"><b>And that’s the difference here.</b></p>
<p>When you approach losing weight using this model the results are amplified and sustainable.</p>
<p>On the contrary, constantly starving yourself, spending hours at the gym and fighting off cravings isn't just hard, it actually works against you.</p>
<p class="font-styles">I’m not saying having discipline and a solid work ethic is a bad thing.</p>
<p>What I am saying is that if your goals are to lose weight, build lean muscle, improve your health, reverse aging, while exploding your energy and your drive then your outdated approach might actually be the thing that’s holding you back from ever achieving them!</p>
<p>The old model of weight loss requires tremendous willpower and self discipline. It can also damage your metabolism.</p>
<p>The "NEW" way just requires that you follow a unique strategy to maximize your metabolic hormones in a way that works with your body, not against it.</p>
<p>And that's why this is different.</p>	
</div>
<h3 class="dreams text-center text-dangers mt-3">And You Know What? I'll Stake My Entire Reputation On This One Promise</h3>
<p class="bg-yellow font-styles text-decoration-underline px-3 py-2"><b>You can lose weight, build muscle and explode your energy, while looking and feeling years younger without having to struggle through hard to stick to diets or endure exhaustive exercise.</b></p>
<div class="content">
<p>And once you start using this M-Factor model...</p>
<p class="font-styles">Losing weight and getting into the best shape of your life isn’t something you ever need to worry about again - or even think about.</p>
<p class="font-styles">It’s something that just happens naturally, when your metabolism is fully and completely optimized.</p>
<p><b>Here’s what I want you to do RIGHT now: set your calendar right now - set it to 14 days from today.</b></p>
<p>Because If you implement everything I’m going to share with you in the M-Factor book.</p>
<p>That’s when you’ll begin to visibly see your body changing, even though the process will have started immediately you'll look and feel significantly different both in the mirror and to others around you.</p>
<p class="text-decoration-underline font-styles">That’s how easy this is.</p>
<p>I know how ridiculous that sounds…</p>	
</div>
<h3 class="dreams text-center text-dangers mt-3">And Just A Few Years Ago… I’d Tell You That You’re Crazy If You’d Ever Believe Such Model Existed…</h3>
<div class="content">
<p>…But, today I know better.</p>
<p>Listen:</p>
<p class="font-styles">I don’t care how many times you’ve tried to lose weight, gain muscle or just get into better shape…</p>
<p><b>But I promise you this…</b></p>
<p>Anyone can get into the best shape of their life with the right model (more on this below)..</p>
<p>Ultimately I want you to know one thing..</p>	
</div>
<h3 class="dreams text-center text-dangers mt-3">If I Can Do This, So Can You!</h3>
<p>Because thousands of people just like you are doing it right now with The M-Factor...</p>
<p class="text-decoration-underline">Here are a few of our most recent transformations:</p>
<div class="text-center">
<img src="https://funnels.liferenu.com/img/m-fact-11.webp" alt="Image" title="Image" class="img-fluid">
<p class="mt-4 mb-4">Doesn't she look AMAZING?</p>
</div>
<div class="text-center">
<img src="https://funnels.liferenu.com/img/m-fact-12.webp" alt="Image" title="Image" class="img-fluid">
<p>Wow, what a difference!</p>
</div>
<h3 class="dreams text-center text-dangers mt-3">And Here's Another Reason<br>
You Can Do This Too...</h3>
<div class="content">
<p><b>It took me six years to "figure this out"...</b></p>
<p><b>...and another year plus to perfect it.</b></p>
<p>Which is why it's safe to say that there isn't anything left for you to figure out.</p>
<p>I already did all of the hard work for you.</p>
<p>I figured it all out.</p>
<p>Which means...there’s <span class="text-decoration-underline">nothing</span> for you to “figure out”.</p>
<p>You just need to download this book and most important of all - implement it!</p>
<p>That’s it…</p>	
</div>
<h3 class="dreams text-center text-dangers mt-3">Here’s The Exact FIVE Step System Revealed In The M-Factor Book For Optimizing Your Metabolism, Losing Weight And Achieving The Body Of Your Dreams...</h3>
<div class="content">
<p><i class="fa fa-check grn-checks" aria-hidden="true"></i> <b>Step 1 - Reactivate Your BioThermal Switch</b> - The BioThermal Switch is your innate ability to burn fight through what's called thermoregulation. Have you ever seen butter melt in a hot pan? Well, that's what activating the BioThermal Switch does to those stubborn pockets of fat all around your body. Inside the M-Factor you'll discover a simple way to turn yours on and turn it up.</p>
<p><i class="fa fa-check grn-checks" aria-hidden="true"></i> <b>Step 2 - Optimize Your Testosterone</b> - Most people don't realize it, but the key driver behind optimal metabolic health for both men and women is testosterone. Each requires a little different approach and I explain all of that inside the M-Factor.</p>
<p><i class="fa fa-check grn-checks" aria-hidden="true"></i> <b>Step 3 - Accelerate Nighttime Fat Loss</b> - One of my biggest Aha moments came when I discovered that most of our fat loss occurs at night through a process called fatty acid oxidation. Maximizing this process at night is the key to waking up lean. The M-Factor shows you how.</p>
<p><i class="fa fa-check grn-checks" aria-hidden="true"></i> <b>Step 4 - Reset Your Thyroid Hormones</b> - You probably already know that thyroid hormones are key to a fast and efficient metabolism. The problem is even when thyroid hormones are abundant converting the inactive thyroid hormones into the active forms can be a bit challenging. There's also something called thyroid resistance that can sabotage all of your efforts. I explain what it is and how to fix it inside the M-Factor.</p>
<p><i class="fa fa-check grn-checks" aria-hidden="true"></i> <b>Step 5 - Turn On Your Metabolic Master Switch</b> - Much like the BioThermal Switch the Metabolic Master Switch plays a major role in weight loss. But instead of burning fat by generating heat, the Metabolic Master Switch facilitates the release of fat so that it can then be burned for energy. The M-Factor accelerates this process.</p>
<p class="font-styles"><b>Those are the FIVE steps to optimizing your ability to burn fat, build muscle and reverse the aging process.</b></p>
<p>And they're all revealed inside the pages of the M-Factor ebook in step-by-step detail.</p>
<p>Making it a counterintuitive approach to losing weight, gaining muscle, exploding your energy, increasing your stamina and aging in reverse for the person that seeks to have the body of their dreams at any age.</p>
<p class="text-decoration-underline"><b>And that's not all, because...</b></p>
</div>
<h3 class="dreams text-center text-dangers mt-3">Here's What Else You're Going To Discover In The M-Factor</h3>
<div class="content">
<p><i class="fa fa-check grn-checks" aria-hidden="true"></i> <b>How To Put Your Metabolism On Auto-Pilot</b> So That You'll Never Again Struggle With Your Weight.</p>

<p><i class="fa fa-check grn-checks" aria-hidden="true"></i> <b>The Secret To Melting Away Belly Fat</b> So That You Can Finally Reveal That Lean And Chiseled Mid-Section You've Been Working So Hard On.</p>

<p><i class="fa fa-check grn-checks" aria-hidden="true"></i> <b>How Adding One Simple Thing To Your Bedtime Routine</b> Can Triple Your Nighttime Fat Loss Allowing You To Wake Up Each Morning Thinner.</p>

<p><i class="fa fa-check grn-checks" aria-hidden="true"></i> <b>The Step-By-Step Process To Reset Your Metabolism After Splurging</b> Going On Vacation Or To A Special Function No Problem Enjoy, This Simple Trick Get's You Back On Track Fast.</p>

<p><i class="fa fa-check grn-checks" aria-hidden="true"></i> <b>The Little Known Loophole To Marathon Cardio</b> How To Burn More Fat In Less Time With This Little Known Trick.</p>

<p>We’ll also show you how to consistently make progress towards all of your health and fitness goals regardless of what's going on in your life, how much time you're spending on exercise or what you're eating.</p>
<p>If the best body you've ever had is what you seek, this is the ultimate guide on how to get it.</p>	
</div>
<h3 class="dreams text-center text-dangers mt-3">Plus I'm Going To Give You 5 Additional Bonus Chapters...</h3>
		
<div class="text-center">
<p class="font-weight-bold">Chapter 7 - Amino Acids And Aging</p>
<p>You'll Discover The Importance Of Certain Amino Acids How They Slow Aging And Why They're Critical For An Active Lifestyle</p>
</div>
<div class="text-center mt-5">

<p class="font-weight-bold">Chapter 8 - Nutrition For A Faster Metabolism</p>
<p>In This Bonus Chapter You'll Discover A Simple Way To Use Food As A Tool To Speed Up Your Metabolism.</p>
</div>
<div class="text-center mt-5">

<p class="font-weight-bold">Chapter 9 - Exercise And Weight Training</p>
<p>In This Chapter We Uncover The Secret To Working Out Smarter Not Harder...Minimizing Your Time In The Gym While Maximizing Your Results</p>
</div>
<div class="text-center mt-5">
	
<p class="font-weight-bold">Chapter 10 - Optimizing Gut Health</p>
<p>At The End Of The Day You Are Only As Healthy As Your Gut. In This Chapter We Reveal A Simple Way To Keep Your Gut In Tip Top Shape</p>
</div>
<div class="text-center mt-5">
	
<p class="font-weight-bold">Chapter 11 - Maximizing Brain Health</p>
<p>What Good Is Looking Incredible And Not Being Mentally Fit Enough To Enjoy It. Good Brain Health Is The Key To Longevity And In This Chapter We'll Give You All Of Our Best Strategies For Excellent Brain Health</p>
</div>
<h3 class="dreams text-center text-dangers mt-3">And Before You Download The M-Factor EBook…<br>
<span class="text-decoration-underline">I Want You To Know That There's No Catch!</span></h3>
<div class="content">
<p>I realize this is very inexpensive and that I’m practically giving it away…</p>
<p>And you’re probably wondering:</p>
<p>“If you’re doing so well with this, why would you give it away for next to nothing?”…</p>
<p class="font-styles"><b>So there has to be a “catch”…</b></p>
<p>And I know there are some websites out there that offer you a great deal on something but then they stick you in some program that charges your card every month.</p>
<p>This isn't one of them. </p>
<p>There's NO hidden "continuity program" you have to try or anything even remotely like that.</p>
<p>I'm literally giving you this entire book, for $5.00, as a means of "putting my best foot forward" and demonstrating real value.</p>
<p>My hope is that you'll love it and this will be the start of a good business relationship for years to come.</p>
<p>But with all that said, there is ONE thing to keep in mind:</p>	
</div>
<h3 class="dreams text-center text-dangers mt-3">This Won’t Last Long</h3>
<div class="text-center">
<img src="/img/m-fact-line.webp" alt="Image" title="Image"  class="line-w-cls">	
</div>
<div class="content">
<p class="text-decoration-underline font-styles">The truth is...</p>
<p><b>I was planning on selling this book for $47</b>, but that meant I had to print copies of it, store them and ship them.</p>
<p>Which would eat up profits and also make it much more difficult to help more people.</p>
<p class="text-decoration-underline"><b>Then I sold the M-Factor book for $5 and over 5000 people downloaded it at that price....</b></p>
<p>...Which was was great, but then I realized hey - this is an eBook it doesn't cost me anything to sell other than a few bucks to advertise it.</p>	
</div>
<h3 class="dreams text-center text-dangers mt-3">By Lowering The Price To $5.00 It Allows Me To Impact More People And Help Them Finally Achieve The Body Of Their Dreams Without All The Hassle.</h3>
<div class="content">
<p><b>I consider that at true win/win...</b></p>
<p><b>Also in most cases, I take a loss when selling the book at this price.</b></p>
<p>It costs me just over $25.00 in advertising expense to sell one book.</p>
<p>So why would I do that?</p>
<p>Simple. I'm making this offer with the idea that you'll be very impressed with what I'm giving you today, and you'll want to do more business with me and my team here at Life Renu in the future.</p>
<p>I'm betting that you'll enjoy the book so much, you'll call and ask what else we have to offer, maybe you'll join our gym or even our one-on-one coaching programs.</p>
<p>Pretty straightforward.</p>
<p>Anyway - with all of that said, this is a limited offer.</p>	
</div>
<h3 class="dreams text-center text-dangers mt-3">You're Also Getting A Few Bonus Books Too...</h3>
<div class="content">
<p><b>Bonus #1 - Weight Loss Tips From Hollywood Chefs</b></p>
<p>Ever wondered how Hollywood actors and actresses get into such great shape for their movies? Well, we went behind the scenes and interviewed some of the top Hollywood Chefs and made them spill the beans. We then out it all into a downloadable eBOOK.</p>
<p>And there's no charge for it. I want you to have this as my gift for checking out the book.</p>
<p>Plus I’m also including these amazing bonuses valued at $27 Each.</p>
<p><b>Bonus #2 - Ancient Superfoods</b></p>
<p>While experts often disagree when it comes to diet and exercise, most agree that certain foods are extremely good for you. These "Superfoods" have remarkable healing powers. In this eBook we outline some of the most proven Superfoods and tell you where to get them.</p>
<p><b>Bonus #3 - 21 Things To Do Before Breakfast So You Feel Happy All Day Long</b></p>
<p>In this eBook, we outline 21 things you can add to your morning routine to help set the tone for the rest of your day. The M-Factor helps you achieve excellent physical health and incorporating any one of these 21 morning habits into your routine can help set you up for great mental health too.</p>
<p><b>Bonus #4 - What Are You Really Eating? How To Read Nutrition Facts Food Label</b></p>
<p>In this day and age of processed foods, preservatives and chemical additives it's important to understand what you're putting into your body. This eBook, breaks down exactly how to tell what's really in your food and empowers you to take control of what you're putting into your body.</p>
<p><b>Bonus #5 - The Complete Guide To Chronic Inflammation</b></p>
<p>Getting older is hard enough, but when you're riddled with inflammation it can make your joints and muscles scream. Understanding inflammation and what causes it can help protect you from wear and tear and help keep you active. This eBook gives you a crash course in what inflammation is and how to avoid it.</p>
<p><b>Bonus #6 - The 5 Day Fitness Challenge</b></p>
<p>This is a five-day fitness challenge designed to help you get moving, and get fit. Each day contains a short lesson followed by a specific, tangible exercise or activity.The goal is to keep it short and actionable so can build confidence with their weight loss and fitness routine.</p>
<p>Oh. And in case you're wondering ...</p>
<p>Yes.</p>
<p>Of course there's a money-back guarantee.</p>
<p>In fact, I think it's ...</p>
</div>
	
<div class="bg-dangers text-white text-center pt-4 pb-3">
<h2>The BEST Money-Back Guarantee<br>
In The World</h2>	
</div>
<div class="bg-face pt-4 pb-3 px-3">
<div class="row">
<div class="col-3">
<div class="text-center">
<img src="https://funnels.liferenu.com/img/m-fact-guarantee.webp" alt="Image" title="Image" class="guarantee">	
</div>	
</div>
<div class="col-9 px-3">
<h2 class="px-5">Here’s the world’s best guarantee.</h2>
<div class="text-justify px-5">
<p>I know that before I get into anything…</p>
<p>…I’d like to know what I’m buying and that it’s backed by a solid money-back guarantee.</p>
<p>And I want you to be comfortable with this buy.</p>
<p>And even though it’s only $5.00</p>
<p>Like my grandpa used to say “Test drive the car before you drive it off the lot”…</p>
<p>So here’s what I’ve arranged:</p>
<p>Download the eBook, read it out, but more importantly apply what you learn in there.</p>
<p>And if you’re not blown away by what you learn.</p>
<p>Then just shoot me an email and request a refund within 30 days.</p>
<p>We’ll refund you your $5.00 and let you keep the M-Factor book free of charge.</p>
<p>How’s that for the world’s best money back guarantee? I’d say pretty good!</p>	
</div>
</div>
</div>	
</div>
<div class="shadow pt-3 pb-3 px-3">
<p><b>And since you’ve made it this far, I’ll assume that you’re ready to order, so with that in mind...</b></p>	
</div>
<div class="bg-black text-white text-center pt-3 pb-3">
<h3>This Offer Expires On<br>
<?php echo date("F j, Y");?></h3>
</div>
<div class="pt-3 pb-3">
<div class="text-center">
<img src="/img/m-fact-05-pro-image.png" alt="Image" title="Image" class="img-fluid mt-5 mb-5 inner-image">
</div>
	
<div class="px-5">
<h4 class="text-dangersss">$5.00</h4>	
<p>(Save $32.00 today)</p>
<p>Download The eBook For <span class="text-decoration-line-through">$37</span> Just $5.00! Delivered instantly. Start reading in the next 2 minutes.</p>
<p class="text-success">Available For Instant Download</p>
<a href="#scroll-order" class="elButton elButtonSize1 elButtonColor1 elButtonRounded elButtonPadding2 elBtnVP_10 elBtnHP_25 elButtonShadowN1 elButtonNoShadow elButtonFull elButtonTxtColor3 mfs_22 ea-buttonRocking elButtonCorner0 elBTN_b_0" style="color: rgb(0, 40, 63); background: rgb(255, 169, 0); font-size: 22px;" rel="noopener noreferrer" id="undefined-668-496-1044-498-892-160" data-previous-content="<span class=&quot;elButtonMain&quot;><i class=&quot;fa_prepended fa fa-angle-right&quot;></i>Go To Step #2 </span><span class=&quot;elButtonSub&quot; style=&quot;font-size: 14px;&quot;>Get Your eBook Now!</span>" data-href-original="#submit-form"><span class="elButtonMain">Download eBook Now! &nbsp;<i class="fa fa-mouse-pointer" aria-hidden="true"></i></span><span class="elButtonSub" style="font-size: 14px;">Backed By Our 30 Day 100% Money Back Guarantee</span></a>
<div class="text-center pt-3">
<a href="#scroll-order">Click Here To Get Your eBook</a>	
</div>
<div class="content pt-3">
<p>My team and I are ready to help in our private FB Group that you’ll get instant access to as soon as you download your copy of the M-Factor.</p>
<p class="font-styles">Until then, to your success,</p>
<p class="font-styles">DC Fawcett</p>
<p><b>P.S. Remember, the M-Factor comes with The BEST Money-Back Guarantee In The World.</b></p>
<p>Download it, read it, implement it, get results. </p>
<p>And if you’re not happy for any reason (and I mean ANY reason) - just let me know and we’ll refund you your $5.00.</p>	
</div>
</div>
</div>
</div>
	</div>
<div class="col-md-4">
<div class="pb-3">
<p class="bg-black text-white text-center py-2"><b>Here's What's Included In The Book</b></p>	
<p class="chk-pp"><i class="fa fa-check" aria-hidden="true"></i> Discover The Hidden M-Factor Of Fat Loss And How You Can Use It To Transform Your Metabolism. I Used It To Lose 27 Pounds Of Fat And Get Into The Best Shape Of My Life (After The Age Of 40).</p>

<p class="chk-pp"><i class="fa fa-check" aria-hidden="true"></i>  The Exact Step-By-Step Process I Use That Allows Me And My Clients To Eat Our Favorite Foods Any Day Of The Week And Still Lose Weight (You'll Never Feel Like You're On A Diet Or That You're Being Deprived Of Anything).</p>

<p class="chk-pp"><i class="fa fa-check" aria-hidden="true"></i> How To Eat According To Your Own "Food Preferences" In Order To Burn More Fat (Without Having To Fight Off Your Cravings)</p>

<p  class="chk-pp"><i class="fa fa-check" aria-hidden="true"></i> Why Spending Hours On The Treadmill, Elliptical, Or Stair Master Is The Worst Way To Burn Fat And One Counterintuitive Trick That Will Turn Your Body Into A Fat Burning Furnace (Without Working Up A Single Bead Of Sweat)</p>

<p  class="chk-pp"><i class="fa fa-check" aria-hidden="true"></i> My System For Burning Fat 24/7 (That Allows Me To Hit All You Can Eat Buffets On The Weekend Without Gaining An Ounce Of Fat) </p>

<p  class="chk-pp"><i class="fa fa-check" aria-hidden="true"></i> Why Cutting Out Your Favorite Foods Is The #1 Mistake People Make When Trying To Lose Weight (It Will Actually Make You Fatter In The Long Run) - And How To Enjoy Them Without Gaining Any Extra Pounds.</p>

</div>
<div class="content">
	<p class="bg-black text-white text-center py-2"><b>Download The M-Factor</b></p>
	</div>
	<div class="text-center">
                <img src="/img/m-fact-05-pro-image.png" alt="Image" title="Image" class="img-fluid mt-1 mb-3 mbook-side-image">
                    </div>
	
<div class="content">
<h5 class="text-dangersss">$5.00</h5>	
<p>(Save $32.00 today)</p>
<p>Download The eBook For <span class="text-decoration-line-through">$37</span> Just $5.00! Delivered instantly. Start reading in the next 2 minutes.</p>
<p class="text-success">Available For Instant Download</p>
<a href="#scroll-order" class="elButton elButtonSize1 elButtonColor1 elButtonRounded elButtonPadding2 elBtnVP_10 elBtnHP_25 elButtonShadowN1 elButtonNoShadow elButtonFull elButtonTxtColor3 mfs_22 ea-buttonRocking elButtonCorner0 elBTN_b_0" style="color: rgb(0, 40, 63); background: rgb(255, 169, 0); font-size: 22px;" rel="noopener noreferrer" id="undefined-668-496-1044-498-892-160" data-previous-content="<span class=&quot;elButtonMain&quot;><i class=&quot;fa_prepended fa fa-angle-right&quot;></i>Go To Step #2 </span><span class=&quot;elButtonSub&quot; style=&quot;font-size: 14px;&quot;>Get Your eBook Now!</span>" data-href-original="#submit-form"><span class="elButtonMain">Download eBook Now! <i class="fa fa-mouse-pointer" aria-hidden="true"></i></span><span class="elButtonSub" style="font-size: 14px;">Backed By Our 30 Day 100% Money Back Guarantee</span></a>
<div class="text-center pt-3">
<a href="#scroll-order">Click Here To Get Your eBook</a>	
</div>
<hr>
	<div class="content">
	<p class="bg-black text-white text-center py-2"><b>Here's What Others Have To Say</b></p>
	</div>

<div class="pt-3 testi-text">
<h4>Jessica R., Charleston, SC</h4>
<p class="content"> <i> "The M-Factor Changed My Life! I can't believe losing weight could be so easy. I've lost 24 lbs n just 2 months. And I didn't change one thing about my diet." </i></p>

<h4>Terry L., Tampa, FL</h4>
<p class="content"> <i>" As a 47 year-old woman, I thought that my bikini days were over. Now, I can't wait to go shopping for next season! I've lost 37 lbs and I feel amazing. People can't believe I'm 47, they always guess early 30's.  I just smile and say, thank you!" </i></p>	
</div>
<hr>
	<div class="content">
	<p class="bg-black text-white text-center py-2"><b>Frequently Asked Questions</b></p>
	</div>

<div class="pt-3">
<h4 class="faq-right-cls"><i class="fa fa-question-circle" aria-hidden="true"></i> Who is this for?</h4>

<p class="content">The M-Factor is for anyone looking to lose weight, add muscle, increase their energy, boost their health and age slowly.</p>	
</div>
<div class="pt-3">
<h4 class="faq-right-cls"><i class="fa fa-question-circle" aria-hidden="true"></i> What is The M-Factor?</h4>
<p class="content">M-Factor stands for Metabolic Factor and it's when your most important fat burning hormones are in perfect balance. When optimized these hormones create an environment where less work equal greater results.</p>	
</div>
<div class="pt-3">
<h4 class="faq-right-cls"><i class="fa fa-question-circle" aria-hidden="true"></i> I want this, what exactly am I getting?</h4>
<p class="content">You're get the complete M-Factor eBook plus 5 bonus chapters. You're also getting 6 additional eBooks all designed to compliment the M-Factor.</p>	
</div>
<div class="pt-3">
<h4 class="faq-right-cls"><i class="fa fa-question-circle" aria-hidden="true"></i> How is this different than all the other stuff out there?</h4>
<p class="content">The M-Factor is not just another diet or exercise program. Instead, it's metabolic optimization. When fully engaged the M-Factor gives you lasting results regardless of what you're eating or how much you exercise.</p>	
</div>
<div class="pt-3">
<h4 class="faq-right-cls"><i class="fa fa-question-circle" aria-hidden="true"></i> Do you offer more in depth help?</h4>
<p class="content">We do! If you're impressed by what you find inside the M-Factor there are numerous ways we can work together to dial in your fitness and help achieve all of your goals even faster.</p>	
</div>
<div class="pt-3">
<h4 class="faq-right-cls"><i class="fa fa-question-circle" aria-hidden="true"></i>Is there a guarantee?</h4>
<p class="content">Absolutely! Read the M-Factor cover to cover and all the bonuses too. If you don't find it incredibly informative and life changing just let us know within 30 days. I'll even let you keep the book and all the bonuses.</p>	
</div>
<hr>
	<div class="content">
	<p class="bg-black text-white text-center py-2"><b>Download The M-Factor</b></p>
	</div>
<div class="text-center">
                <img src="/img/m-fact-05-pro-image.png" alt="Image" title="Image" class="img-fluid mt-1 mb-3 mbook-side-image">
                    </div>
	
<h4 class="text-dangersss">$5.00</h4>
<p class="content">(Save $32.00 today)</p>
<p class="content">Download The eBook For <!-- $37 -->Just $5.00! Delivered instantly. Start reading in the next 2 minutes.</p>
<p class="content text-success">Available For Instant Download</p>
<a href="#scroll-order" class="elButton elButtonSize1 elButtonColor1 elButtonRounded elButtonPadding2 elBtnVP_10 elBtnHP_25 elButtonShadowN1 elButtonNoShadow elButtonFull elButtonTxtColor3 mfs_22 ea-buttonRocking elButtonCorner0 elBTN_b_0" style="color: rgb(0, 40, 63); background: rgb(255, 169, 0); font-size: 22px;" rel="noopener noreferrer" id="undefined-668-496-1044-498-892-160" data-previous-content="<span class=&quot;elButtonMain&quot;><i class=&quot;fa_prepended fa fa-angle-right&quot;></i>Go To Step #2 </span><span class=&quot;elButtonSub&quot; style=&quot;font-size: 14px;&quot;>Get Your eBook Now!</span>" data-href-original="#submit-form"><span class="elButtonMain">Download eBook Now! <i class="fa fa-mouse-pointer" aria-hidden="true"></i></span><span class="elButtonSub" style="font-size: 14px;">Backed By Our 30 Day 100% Money Back Guarantee</span></a>
<div class="text-center pt-3">
<a href="#scroll-order">Click Here To Get Your eBook</a>	
</div>
	<div class="content mt-5">
	<p class="bg-black text-white text-center py-2"><b>Book Reviews</b></p>
	</div>
	
	<div class="text-center">
<img src="/img/m-fact-05-pro-image.png" alt="Image" title="Image" class="img-fluid mt-1  mbook-side-image">
	</div>
	
<div class="content mt-5">
	<p class="bg-black text-white text-center py-2"><b>Included Bonuses</b></p>
	</div>
	
	<div class="row pt-3 incl-heading-bon">
<div class="col-3">
<div class="text-center">
<img src="/img/Bonus-Chapter-1.jpg" alt="Arrow" title="Arrow" class="img-fluid side-ebook-image">
</div>
</div>	
<div class="col-9">
<h5>Bonus Chapter #1</h5>
<p>Amino Acids And Aging</p>
</div>
</div>
	
	<div class="row pt-3 incl-heading-bon">
<div class="col-3">
<div class="text-center">
<img src="/img/Bonus-Chapter-2.jpg" alt="Arrow" title="Arrow" class="img-fluid side-ebook-image">
</div>
</div>	

<div class="col-9">
<h5>Bonus Chapter #2</h5>
<p>Nutrition For A Faster Metabolism</p>
</div>
</div>
	
	<div class="row pt-3 incl-heading-bon">
<div class="col-3">
<div class="text-center">
<img src="/img/Bonus-Chapter-3.jpg" alt="Arrow" title="Arrow" class="img-fluid side-ebook-image">	
</div>
</div>	
<div class="col-9">
<h5>Bonus Chapter #3</h5>
<p>Exercise And Weight Training</p>
</div>
</div>
	<div class="row pt-3 incl-heading-bon">
<div class="col-3">
<div class="text-center">
<img src="/img/Bonus-Chapter-4.jpg" alt="Arrow" title="Arrow" class="img-fluid side-ebook-image">	
</div>
</div>	
<div class="col-9">
<h5>Bonus Chapter #4</h5>
<p>Optimizing Gut Health</p>
</div>
</div>
	
	<div class="row pt-3 incl-heading-bon">
<div class="col-3">
<div class="text-center">
<img src="/img/Bonus-Chapter-5.jpg" alt="Arrow" title="Arrow" class="img-fluid side-ebook-image">
</div>
</div>	
<div class="col-9">
<h5>Bonus Chapter #5</h5>
<p>Maximazing Brain Health</p>
</div>
</div>
	
	
	<div class="row pt-3 incl-heading-bon">
<div class="col-3">
<div class="text-center">
<img src="/img/BONUS-1.jpg" alt="Arrow" title="Arrow" class="img-fluid side-ebook-image">	
</div>
</div>	
<div class="col-9">
<h5>Bonus eBook #1</h5>
<p>Weight Loss Tips From Hollywood Chefs</p>
</div>
</div>
	<div class="row pt-3 incl-heading-bon">
<div class="col-3">
<div class="text-center">
<img src="/img/BONUS-2.jpg" alt="Arrow" title="Arrow" class="img-fluid side-ebook-image">	
</div>
</div>	
<div class="col-9">
<h5>Bonus eBook #2</h5>
<p>Ancient Superfoods</p>
</div>
</div>
	<div class="row pt-3 incl-heading-bon">
<div class="col-3">
<div class="text-center">
<img src="/img/BONUS-3.jpg" alt="Arrow" title="Arrow" class="img-fluid side-ebook-image">	
</div>
</div>	
<div class="col-9">
<h5>Bonus eBook #3</h5>
<p>21 Things To Do Before Breakfast So You Feel happy All Day Long </p>
</div>
</div>
	<div class="row pt-3 incl-heading-bon">
<div class="col-3">
<div class="text-center">
<img src="/img/BONUS-4.jpg" alt="Arrow" title="Arrow" class="img-fluid side-ebook-image">	
</div>
</div>	
<div class="col-9">
<h5>Bonus eBook #4</h5>
<p>What Are You Really Eating? How To Read Nutrition Facts Food Label</p>
</div>
</div>
	<div class="row pt-3 incl-heading-bon">
<div class="col-3">
<div class="text-center">
<img src="/img/BONUS-5.jpg" alt="Arrow" title="Arrow" class="img-fluid side-ebook-image">	
</div>
</div>	
<div class="col-9">
<h5>Bonus eBook #5</h5>
<p>The Complete Guide To Chronic Inflammation</p>
</div>
</div>
	<div class="row pt-3 incl-heading-bon">
<div class="col-3">
<div class="text-center">
<img src="/img/BONUS-6.jpg" alt="Arrow" title="Arrow" class="img-fluid side-ebook-image">	
</div>
</div>	
<div class="col-9">
<h5>Bonus eBook #6</h5>
<p>The 5  Day Fitness Challenge</p>
</div>
</div>
	
	<img src="https://funnels.liferenu.com/img/m-fact-side-girl.webp" alt="Image" title="Image" class="img-fluid mt-5 mb-5">
	
	
	<!--<div class="content mt-5">
	<p class="bg-black text-white text-center py-2"><b>Video Testimonials</b></p>
	</div>
	
	<div class="mt-3">
	<iframe title="vimeo-player" src="https://player.vimeo.com/video/385145267?h=2ce85e028d" width="100%" height="240" frameborder="0" allowfullscreen></iframe>
	</div>
	<div class="mt-3">
	<iframe title="vimeo-player" src="https://player.vimeo.com/video/385145267?h=2ce85e028d" width="100%" height="240" frameborder="0" allowfullscreen></iframe>
	</div>
	<div class="mt-3">
	<iframe title="vimeo-player" src="https://player.vimeo.com/video/385145267?h=2ce85e028d" width="100%" height="240" frameborder="0" allowfullscreen></iframe>
	</div>
	<div class="mt-3">
	<iframe title="vimeo-player" src="https://player.vimeo.com/video/385145267?h=2ce85e028d" width="100%" height="240" frameborder="0" allowfullscreen></iframe>
	</div>-->
	
	
	
	
	<div class="content mt-5">
	<p class="bg-black text-white text-center py-2"><b>5 Simple Steps To The Body Of Your Dreams</b></p>
	</div>
	<img src="/img/m-fact-side-image.png" alt="Image" title="Image" class="img-fluid mt-5 mb-5">
</div>
	
<!-- Created By Deepanshu Joshi (25th/october/2022) -->
	
<div class="sidebar">
<div class="main-div-sticy pt-3">
<div class="sticky-div">
<div class="content">
<p class="bg-black text-white text-center py-2"><b>Get The M-Factor</b></p>
</div>
	<div class="text-center">
<img src="/img/m-fact-05-pro-image.png" alt="Image" title="Image" class="img-fluid mt-1 mb-3 mbook-side-image">
	</div>
	
<h4 class="text-dangersss">$5.00</h4>
<p class="content">(Save $32.00 today)</p>
<p class="content">Download The eBook For <!-- $37 --> Just $5.00! Delivered instantly. Start reading in the next 2 minutes.</p>
<p class="content text-success">Available For Instant Download</p>
<a href="#scroll-order" class="elButton elButtonSize1 elButtonColor1 elButtonRounded elButtonPadding2 elBtnVP_10 elBtnHP_25 elButtonShadowN1 elButtonNoShadow elButtonFull elButtonTxtColor3 mfs_22 ea-buttonRocking elButtonCorner0 elBTN_b_0" style="color: rgb(0, 40, 63); background: rgb(255, 169, 0); font-size: 22px;" rel="noopener noreferrer" id="undefined-668-496-1044-498-892-160" data-previous-content="<span class=&quot;elButtonMain&quot;><i class=&quot;fa_prepended fa fa-angle-right&quot;></i>Go To Step #2 </span><span class=&quot;elButtonSub&quot; style=&quot;font-size: 14px;&quot;>Get Your eBook Now!</span>" data-href-original="#submit-form"><span class="elButtonMain">Download eBook Now! <i class="fa fa-mouse-pointer" aria-hidden="true"></i></span><span class="elButtonSub" style="font-size: 14px;">Backed By Our 30 Day 100% Money Back Guarantee</span></a>
<div class="text-center pt-3">
<a href="#scroll-order">Click Here To Get Your eBook</a>	
</div>
</div>
</div>
</div>	
	
<!-- End Created By Deepanshu Joshi (25th/october/2022) -->
	
</div>
</div>
</div>
</section>
	
<section class="mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
        <div class="content text-center title-area">
        <h2 class="">Here's Everything You're Getting <br>
            For Only $5.00 Today
       </h2>
       <div>
        <img src="/img/m-factor-main-ebook-img.png" class="img-fluid here-w-img" />
       </div>
       </div>
    </div>
    
</div>
	      <!--
<div class="row">
    <div class="col-md-4">
        <div class="bounus-box">
            <div class="bounus-head">
                <p class="pt-1 pb-1">INCLUDED WITH YOUR ORDER</p>
            </div>
            <div class="d-flex bonus-info">
                <div class=""><img src="https://images.clickfunnels.com/eb/1e9e2246554d489a7fcea9ad437290/Graphics---2D-Book-Mockup-Landscape.png" /> </div>
                <div><span>The M-Factor</span> <p>How To Achieve Your Dream Body By Working Smarter Not Harder.</p> </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="bounus-box">
            <div class="bounus-head">
                <p class="pt-1 pb-1">INCLUDED WITH YOUR ORDER</p>
            </div>
            <div class="d-flex bonus-info">
                <div class=""><img src="https://images.clickfunnels.com/97/b88eb8ebce4ad38f33c5e7bbedaa16/Graphics---Product-Stack---Singles.png" /> </div>
                <div><span>Bonus Chapter 1</span> <p>You'll Discover The Importance Of Certain Amino Acids How They Slow Aging And Why They're Critical For An Active Lifestyle</p> </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="bounus-box">
            <div class="bounus-head">
                <p class="pt-1 pb-1">INCLUDED WITH YOUR ORDER</p>
            </div>
            <div class="d-flex bonus-info">
                <div class=""><img src="https://images.clickfunnels.com/97/b88eb8ebce4ad38f33c5e7bbedaa16/Graphics---Product-Stack---Singles.png" /> </div>
                <div><span>Bonus Chapter 2</span> <p>In This Bonus Chapter You'll Discover A Simple Way To Use Food As A Tool To Speed Up Your Metabolism. </p> </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="bounus-box">
            <div class="bounus-head">
                <p class="pt-1 pb-1">INCLUDED WITH YOUR ORDER</p>
            </div>
            <div class="d-flex bonus-info">
                <div class=""><img src="https://images.clickfunnels.com/97/b88eb8ebce4ad38f33c5e7bbedaa16/Graphics---Product-Stack---Singles.png" /> </div>
                <div><span>Bonus Chapter 3</span> <p>In This Chapter We Uncover The Secret To Working Out Smarter Not Harder...Minimizing Your Time In The Gym While Maximizing Your Results </p> </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="bounus-box">
            <div class="bounus-head">
                <p class="pt-1 pb-1">INCLUDED WITH YOUR ORDER</p>
            </div>
            <div class="d-flex bonus-info">
                <div class=""><img src="https://images.clickfunnels.com/97/b88eb8ebce4ad38f33c5e7bbedaa16/Graphics---Product-Stack---Singles.png" /> </div>
                <div><span>Bonus Chapter 4</span> <p>At The End Of The Day You Are Only As Healthy As Your Gut. In This Chapter We Reveal A Simple Way To Keep Your Gut In Tip Top Shape</p> </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="bounus-box">
            <div class="bounus-head">
                <p class="pt-1 pb-1">INCLUDED WITH YOUR ORDER</p>
            </div>
            <div class="d-flex bonus-info">
                <div class=""><img src="https://images.clickfunnels.com/97/b88eb8ebce4ad38f33c5e7bbedaa16/Graphics---Product-Stack---Singles.png" /> </div>
                <div><span>Bonus Chapter 5</span> <p>Good Brain Health Is The Key To Longevity And In This Chapter We'll Give You All Of Our Best Strategies For Excellent Brain Health </p> </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="bounus-box">
            <div class="bounus-head">
                <p class="pt-1 pb-1">INCLUDED WITH YOUR ORDER</p>
            </div>
            <div class="d-flex bonus-info">
                <div class=""><img src="https://images.clickfunnels.com/97/b88eb8ebce4ad38f33c5e7bbedaa16/Graphics---Product-Stack---Singles.png" /> </div>
                <div><span>Free eBook 1 - Weight Loss Tips From Hollywood Chefs</span> <p>Ever wondered how Hollywood actors and actresses get into such great shape for their movies? Well, we went behind the scenes and interviewed some of the top Hollywood Chefs and made them spill the beans. </p> </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="bounus-box">
            <div class="bounus-head">
                <p class="pt-1 pb-1">INCLUDED WITH YOUR ORDER</p>
            </div>
            <div class="d-flex bonus-info">
                <div class=""><img src="https://images.clickfunnels.com/97/b88eb8ebce4ad38f33c5e7bbedaa16/Graphics---Product-Stack---Singles.png" /> </div>
                <div><span>Free eBook 2 - Ancient Superfoods</span> <p>While experts often disagree when it comes to diet and exercise, most agree that certain foods are extremely good for you. These "Superfoods" have remarkable healing powers.  We share our favorites in this eBook.</p> </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="bounus-box">
            <div class="bounus-head">
                <p class="pt-1 pb-1">INCLUDED WITH YOUR ORDER</p>
            </div>
            <div class="d-flex bonus-info">
                <div class=""><img src="https://images.clickfunnels.com/97/b88eb8ebce4ad38f33c5e7bbedaa16/Graphics---Product-Stack---Singles.png" /> </div>
                <div><span>Free eBook 3 - 21 Things To Do Before Breakfast So You Feel Happy All Day Long</span> <p>In this eBook, we outline 21 things you can add to your morning routine to help set the tone for the rest of your day.  </p> </div>
            </div>
        </div>
    </div>


    <div class="col-md-4">
        <div class="bounus-box">
            <div class="bounus-head">
                <p class="pt-1 pb-1">INCLUDED WITH YOUR ORDER</p>
            </div>
            <div class="d-flex bonus-info">
                <div class=""><img src="https://images.clickfunnels.com/97/b88eb8ebce4ad38f33c5e7bbedaa16/Graphics---Product-Stack---Singles.png" /> </div>
                <div><span>Free eBook 4 - What Are You Really Eating? How To Read Nutrition Facts Food Label</span> <p>In this day and age of processed foods, preservatives and chemical additives it's important to understand what you're putting into your body. This eBook, breaks down exactly how to tell what's really in your food and empowers you to take control of what you're putting into your body. </p> </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="bounus-box">
            <div class="bounus-head">
                <p class="pt-1 pb-1">INCLUDED WITH YOUR ORDER</p>
            </div>
            <div class="d-flex bonus-info">
                <div class=""><img src="https://images.clickfunnels.com/97/b88eb8ebce4ad38f33c5e7bbedaa16/Graphics---Product-Stack---Singles.png" /> </div>
                <div><span>Free eBook 5 - The Complete Guide To Chronic Inflammation</span> <p>Getting older is hard enough, but when you're riddled with inflammation it can make your joints and muscles scream. Understanding inflammation and what causes it can help protect you from wear and tear and help keep you active. This eBook gives you a crash course in what inflammation is and how to avoid it.</p> </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="bounus-box">
            <div class="bounus-head">
                <p class="pt-1 pb-1">INCLUDED WITH YOUR ORDER</p>
            </div>
            <div class="d-flex bonus-info">
                <div class=""><img src="https://images.clickfunnels.com/97/b88eb8ebce4ad38f33c5e7bbedaa16/Graphics---Product-Stack---Singles.png" /> </div>
                <div><span>Free eBook 6 - The 5 Day Fitness Challenge</span> <p>This is a five-day fitness challenge designed to help you get moving, and get fit. Each day contains a short lesson followed by a specific, tangible exercise or activity.The goal is to keep it short and actionable so can build confidence with their weight loss and fitness routine. </p> </div>
            </div>
        </div>
    </div>

</div> -->
<div class="row mt-4">
    <div class="col-md-12 text-center">
        <a href="#scroll-order" class="download-btn-cls ea-buttonRocking">
            <span class="elButtonMain">Download eBook Now! &ensp;<i class="fa fa-mouse-pointer"></i></span>
            <span class="elButtonSub">Backed by Our 30-Day 100% Money Back Guarantee</span>
        </a>
        <a href="#scroll-order" class="click-link-cls mt-2">Click Here To Get Your eBook</a>
        <p class="mt-3 ebook-p">Read the book directly on your computer, phone, or tablet and start implementing right away.</p>
    </div>
    
</div>

       </div>
</section>

<section class="peek-sec">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="text-center title-area">
                    <h2 class="">Here's A Sneak Peek Of What's <br>
                        Inside The Book
                   </h2>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12 text-center">
            <img src="/img/Book-mockup-lifefenu.png" alt="" class="img-fluid book-mockup-img" />
        </div>
    </div>
    </div>
</section>
	
<section class="getting-sec pt-5 pb-5">
<div class="container">
<div class="text-center title-area">
<h2>You're Also Getting...</h2>
<hr class="half mt-3 mb-3">
</div>
    <div class="row pt-5">
        <div class="col-md-4">
        <div class="book-box text-center">
         <h3>BONUS eBook #1</h3>
           <img src="/img/BONUS-1.jpg" class="img-fluid bonus-image-cls" alt="">
           <p>Weight Loss Tips From Hollywood Chefs</p>
        </div>
        </div>
        <div class="col-md-4">
            <div class="book-box text-center">
             <h3>BONUS eBook #2</h3>
              <img src="/img/BONUS-2.jpg" class="img-fluid bonus-image-cls" alt="">
               <p>Ancient Superfoods</p>
            </div>
            </div>
            <div class="col-md-4">
                <div class="book-box text-center">
                 <h3>BONUS eBook #3</h3>
                    <img src="/img/BONUS-3.jpg" class="img-fluid bonus-image-cls" alt="">
                   <p>21 Things To Do Before Breakfast So You Feel Happy All Day Long</p>
                </div>
                </div>

                <div class="col-md-4">
                    <div class="book-box text-center">
                     <h3>BONUS eBook #4</h3>
                    <img src="/img/BONUS-4.jpg" class="img-fluid bonus-image-cls" alt="">
                       <p>What Are You Really Eating? How To Read Nutrition Facts Food Label</p>
                    </div>
                    </div>
                    <div class="col-md-4">
                        <div class="book-box text-center">
                         <h3>BONUS eBook #5</h3>
                          <img src="/img/BONUS-5.jpg" class="img-fluid bonus-image-cls" alt="">
                           <p>The Complete Guide To Chronic Inflammation</p>
                        </div>
                        </div>
                        <div class="col-md-4">
                            <div class="book-box text-center">
                             <h3>BONUS eBook #6</h3>
                             <img src="/img/BONUS-6.jpg" class="img-fluid bonus-image-cls" alt="">
                               <p>The 5 Day Fitness Challenge</p>
                            </div>
                            </div>
    </div>
    </div>
</section>
	
<section class="pt-5 pb-5">
<div class="container">
<div class="text-center">
<h3 class="value-txtt"><strong> $194 <span class="text-decoration-underline">Of Actionable Value</span>!</strong></h3>
<p class="values-txtt"><strong>(Yours <span class="text-decoration-underline">For FREE</span> When You Get The M-Factor eBook)</strong></p>
	<hr class="half mt-5 mb-5">
<a href="#scroll-order" class="download-btn-cls ea-buttonRocking">
<span class="elButtonMain">Download eBook Now! &ensp;<i class="fa fa-mouse-pointer"></i></span>
<span class="elButtonSub">Backed by Our 30-Day 100% Money Back Guarantee</span>
</a>
<div class="mt-4">
<a href="#scroll-order">Click Here To Get Your eBook</a>	
</div>
</div>	
</div>	
</section>
	
<section class="bg-light pt-5 pb-5">
<div class="container">
<div class="text-center">
<h3 class="faqs">Frequently Asked Questions</h3>
<hr class="half mt-5">
</div>
<div class="row pt-5">
<div class="col-md-6">
<div class="content">
<p class="d-flex faqs-head-cls"><i class="fa fa-question-circle ques-mark-icon" aria-hidden="true"></i>I want this, what exactly am I getting?</p>	
<p>You're get the complete M-Factor eBook plus 5 bonus chapters. You're also getting 6 additional eBooks all designed to compliment what you'll discover inside the M-Factor.</p>
</div>	
<div class="content">
<p class="d-flex faqs-head-cls"><i class="fa fa-question-circle ques-mark-icon" aria-hidden="true" ></i> Do you offer more in depth help?</p>	
<p>We do! If you're impressed by what you find inside the M-Factor there are numerous ways we can work together to dial in your fitness and help achieve all of your goals even faster.</p>
</div>
<div class="content">
<p class="d-flex faqs-head-cls"><i class="fa fa-question-circle ques-mark-icon" aria-hidden="true" ></i> Who is this for?</p>	
<p>The M-Factor is for anyone looking to lose weight, add muscle, increase their energy, boost their health and age slowly. </p>
</div>
</div>
<div class="col-md-6">
<div class="content">
<p class="d-flex faqs-head-cls"><i class="fa fa-question-circle ques-mark-icon" aria-hidden="true" ></i> What is M-Factor?</p>	
<p>M-Factor stands for Metabolic Factor and it's when your most important fat burning hormones are in perfect balance. When optimized these hormones create an environment where less work equal greater results. </p>
</div>	
<div class="content">
<p class="d-flex faqs-head-cls"><i class="fa fa-question-circle ques-mark-icon" aria-hidden="true"></i> How is this different than all the other stuff out there?</p>	
<p>The M-Factor is not just another diet or exercise program. Instead, it's metabolic optimization. When fully engaged the M-Factor gives you lasting results regardless of what you're eating or how much you exercise.</p>
</div>	
<div class="content">
<p class="d-flex faqs-head-cls"><i class="fa fa-question-circle ques-mark-icon" aria-hidden="true" ></i> Is there a guarantee?</p>	
<p>Absolutely! Read the M-Factor cover to cover and all the bonuses too. If you don't find it incredibly informative and life changing just let us know within 30 days. I even let you keep the book and all the bonuses.</p>
</div>	
</div>
</div>
</div>	
</section>
	
<footer class="bg-black pt-4 pb-4">
<div class="container">
<div class="text-center text-white">
<hr>
<p class="footer-paragraph">This site is not a part of the Facebook website or Facebook Inc. Additionally, This site is NOT endorsed by Facebook in any way. FACEBOOK is a trademark of FACEBOOK, Inc.</p>	
<!--<a href="#scroll-order" class="btn btns-primary w-100 py-3"><b>MEMBERS LOGIN HERE</b></a>-->
</div>
<div class="row pt-5">
<div class="col-md-4">
<div class="text-center text-white">
<p>This product is brought to you and<br>copyrighted by LIFERENU.COM</p>	
</div>	
</div>
<div class="col-md-4">
<a href="#scroll-order" class="elButton elButtonSize1 elButtonColor1 elButtonRounded elButtonPadding2 elBtnVP_10 elBtnHP_25 elButtonShadowN1 elButtonNoShadow elButtonFull" style="color: rgb(0, 40, 63); background: rgb(255, 169, 0); font-size: 22px;" rel="noopener noreferrer" id="undefined-668-496-1044-498-892-160" data-previous-content="<span class=&quot;elButtonMain&quot;><i class=&quot;fa_prepended fa fa-angle-right&quot;></i>Go To Step #2 </span><span class=&quot;elButtonSub&quot; style=&quot;font-size: 14px;&quot;>Get Your eBook Now!</span>" data-href-original="#submit-form"><span class="elButtonMain">Download eBook Now! &ensp;<i class="fa fa-mouse-pointer" style="color:#000" aria-hidden="true"></i>  <span class="elButtonSub" style="font-size: 14px;">Backed By Our 30 Day 100% Money Back Guarantee</span></a>
<div class="text-center pt-3">
<a href="#scroll-order" class="text-white"><b>Click Here To Get Your eBook</b></a>	
</div>	
</div>
<div class="col-md-4">
<div class="footer-content text-white">
<p>We can not and do not make any guarantees about your ability to get results or lose weight with our ideas, information, tools, or strategies. What we can guarantee is your satisfaction with our information. We give you a 30-day 100% satisfaction guarantee on the products we sell, so if you are not happy for any reason with the quality of our training, just ask for your money back. You should know that all products and services by our company are for educational and informational purposes only. Nothing on this page, any of our websites, or any of our content or curriculum is a promise or guarantee of results or medical advice. Any results referenced here or on any of our sites are illustrative of concepts only and should not be considered typical. Use caution and always consult your doctor before acting on this or any information related to a lifestyle change, diet, or exercise. You alone are responsible and accountable for your decisions, actions, and results in life. By your registration here, you agree not to attempt to hold us liable for your decisions, actions, or results, at any time, under any circumstance.</p>	
</div>	
</div>
</div>
</div>	
</footer>
	
<section class="desktop sticky-bottom bg-yellows">
<div class="container">
<div class="row align-items-center">
<div class="col-md-4">
<div class="text-center mt-2">
<img src="https://funnels.liferenu.com/img/m-factor-main-ebook-img.png" alt="Image" title="Image" class="main">	
</div>	
</div>
<div class="col-md-4">
<div class="ebooks text-center px-5 py-2 mt-4 mb-4">
<a href="#scroll-order" class="text-white text-decoration-none"><b>Download eBook Now!</b> &ensp;<i class="fa fa-mouse-pointer" aria-hidden="true"></i><br> 30 Day Money Back Guarantee</a>	
</div>	
</div>
<div class="col-md-4">
<div class="bg-dangers text-white text-center mt-3">
<h4><b>Only <span class="text-decoration-line-through">$37</span> $5.00 Today</b></h4>	
</div>	
<p class="footer-contents pt-1"><b>(Save $32.00 today) Download The eBook For <!-- $37--> Just<br>$5.00! Delivered instantly. Start reading in the next 2 minutes.</b></p>
</div>
</div>	
</div>	
</section>
	
	<script>
 function saveData() {
 
 var date = new Date();
    date.setTime(date.getTime()+(1*24*60*60*1000));
  document.cookie="fname="+document.getElementById('fname').value+"; expires=" + date;
  document.cookie="email="+document.getElementById('email').value+"; expires=" + date;
document.cookie="phone="+document.getElementById('phone').value+"; expires=" + date;
var fnames = document.getElementById('fname').value;
var emails = document.getElementById('email').value;
var phones = document.getElementById('phone').value;
var utls = '<?= urlencode($utmvar)?>';
var fulls = 'type=ffftlead&firstName='+fnames+'&emails='+emails+'&phones='+phones+'&'+utls;
 //alert('Data Saved!');
     addLead(2, 'chad.nelson@befulfilledsystems.com', 'Chad', '3334445555');
 addItemform('jsondata1', fulls );  openModal('vsl_optin_ns.php');
}
 //alert('SAVED DATA: '+document.cookie);
</script>
<?php 


$abc = "<script>document.getElementById('fname').value</script>";
$ccc = "<script>document.getElementById('email').value</script>";
$ddd = "<script>document.getElementById('phone').value</script>";
$_SESSION['secureUrl'] = 'https://secure.liferenu.com/mfct-co-v1';
$_SESSION['nextUrl'] = 'https://funnels.liferenu.com/news/681/mfct-vipb-oto1-6b-v1';

?>

	
	<script>
window.onscroll = function() {myFunction()};

var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;

function myFunction() {
  if (window.pageYOffset >= sticky) {
    navbar.classList.add("sticky")
  } else {
    navbar.classList.remove("sticky");
  }
}
</script>
	
	<script>
$(document).ready(function() {
  var $window = $(window);  
  var $sidebar = $(".sidebar"); 
  var $sidebarHeight = $sidebar.innerHeight();   
  var $footerOffsetTop = $(".footers").offset().top; 
  var $sidebarOffset = $sidebar.offset();
  
  $window.scroll(function() {
    if($window.scrollTop() > $sidebarOffset.top) {
      $sidebar.addClass("fixed");   
    } else {
      $sidebar.removeClass("fixed");   
    }    
    if($window.scrollTop() + $sidebarHeight > $footerOffsetTop) {
      $sidebar.css({"top" : -($window.scrollTop() + $sidebarHeight - $footerOffsetTop)});        
    } else {
      $sidebar.css({"top": "0",});  
    }    
  });   

  
});	
</script>
	
	
<script>

function getformVal() {
  
    var fname = document.querySelector("#fname").value;
    var email = document.querySelector("#email").value;
    var phone = document.querySelector("#phone").value;
  
    // console.log (fname);
    // console.log (email);
    // console.log (phone);

    var x = addLead (2, email, fname, phone, '', '', '');
    console.log(x);

//     var x = document.getElementById("subscription_order_form");
//     var txt = "";
//     var i;
//     for (i = 0; i < x.length; i++) {
//     txt = txt + x.elements[i].value + "<br>";
//   }
}

</script>

<!-- <script>

function addLead(2, email, fname, phone);

console.log("Success");

</script> -->



<script>
 window.dataLayer = window.dataLayer || [];
 window.dataLayer.push({
 'event': 'mfctmLCoreOffer',
 'firstorder': amount
 });  
 </script>

<script>
  $('#btn-submit-frm').click(function(){
localStorage.setItem('mfoffer' , "5.00" );
});
 </script>







