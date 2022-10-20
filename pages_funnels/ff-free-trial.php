<?php 
$uturl = $_SERVER['REQUEST_URI'];

$utmvarurl = substr($uturl, strrpos($uturl, '?' )+1)."\n";


if(strpos($uturl, '?') !== false){
 $utmvar = $utmvarurl;
} else{
    $utmvar = '1';
}?>
<style>
	@import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@300&display=swap');
body{font-family: 'Montserrat', sans-serif;margin-top: -16px;font-weight:300;}
	p{font-size:20px;}
.hero-background li {
    color: #fff;
    float: left;
    font-size: 14px;
    list-style: none;
    margin-right: 28px;
}
	.promoted-products-box {
    display: none !important;
}
	.sectionvid {
    clear: left;
    padding-top: 65px;
    margin-top: 71px;
    text-align: center;
    padding-bottom: 27px;
}
	.yotpors {
    padding-top: 40px;
    float: left;
    width: 100%;
    padding-bottom: 20px;
}
.bannerinr {
    margin-top: 70px;
}
	button {
    border: 0px solid;
    padding: 10px 50px 10px 50px;
    background: #57c457;
    margin: 0px 0 0px 3px;
    width: 87%;
    float: left;
    color: #fff;
    text-align: center;
    font-weight: bold;
    font-size: 18px;
    text-decoration: none;
}
.heroinr li {
    float: right;
}
.hero-background {
    float: left;
    background: url(/images/hero-bgfreeff.png);
    padding: 40px 0 30px 0;
    margin: 0px 0 0 0;
	width:100%;
	background-repeat: no-repeat;
background-size: cover;
}
.third-sec {
    float: left;
    width: 100%;
    padding: 40px 0;
}
.product-img img {
    width: 100%;
}
.product-img {
    text-align: center;
}
.hero-img img {
    width: 45%;
    margin: 0px 0 6px 30px;
}
.btm {
    width: 89%;
    float: left;
}
.hero-text {
    margin: 8px 40px 0 40px;
}
.hero-text h2 strong {
    font-weight: 800;
}
.hero-text h2 {
 color: #fff;
    font-style: italic;
    font-family: 'Montserrat';
    margin: 0 0 25px 0;
    line-height: 53px;
    font-size: 35px;
}
.hero-text a {
    border: 0px solid;
    padding: 10px 50px 10px 50px;
    background: #57c457;
    margin: 0px 0 0px 3px;
    width: 87%;
    float: left;
    color: #fff;
    text-align: center;
    font-weight: bold;
    font-size: 18px;
	text-decoration:none;
}
.hero-text p {
    text-align: center;
    color: #fff;
    margin: 20px 0 0 0;
    font-family: 'Montserrat';
}
.hero-text h5 {
    text-align: center;
    font-family: 'Montserrat';
    color: #fff;
    font-size: 16px;
}

/* second */
.sixt-list li:last-child:after{display:none;}
.second-sec {
    background: gray;
    float: left;
    width: 100%;
    padding: 0 0px 0 0;
}
.sec-text {
    margin: 40px 20px 10px 20px;
}
.sec-text h2 {
    color: #fff;
    font-size: 34px;
}
.geybg {
    background: #000;
    opacity: 0.5;
    width: 100%;
    padding: 14px 0 14px 18px;
    color: #fff;
    line-height: 26px;
    border-radius: 5px;
	    margin-top: 20PX;
}
.sec-text h4 {
    font-family: 'Montserrat';
    color: #b6b6ff;
    margin: 20px 0 17px 0;
    font-size: 25px;
    font-weight: 800;
}
.sec-text p {
  font-family: 'Montserrat';
    color: #fff;
    line-height: 26px;
}
.third-box {
    border: 0px solid;
    background: #f7f8fd;
    box-shadow: 0px 0px 25px 18px #f5f5f5;
    margin: 35px 0 0 0;
	border-radius: 10px;
	padding: 15px;
}
.third-sec h2 {
    font-family: 'Montserrat';
    text-align: center;
    font-style: italic;
    font-weight: 800;
    font-size: 40px;
}
.third-sec h3 {
    text-align: center;
    margin: 0px 0 0 0;
    font-family: 'Montserrat';
    font-size: 40px;
}
.third-box img {
   
    width: 20%;
}
.third-box h5 {
    margin: 10px 0 10px 0px;
    font-weight: 600;
    font-family: 'Montserrat';
    font-size: 18px;
}
.third-box p {
    
    font-family: 'Montserrat';
}
.forth-text h3 {
    font-size: 35px;
    line-height: 49px;
    margin-bottom: 35px;
}

.forth-sec {
    background: url(/images/sarah-imgfreeff.png);
    float: left;
    background-size: cover;
	margin: 60px 0 0 0;
	    width: 100%;
		background-repeat: no-repeat;
background-size: cover;
}
.forth-text {
    padding: 40px 0 20px 25px;
    color: #fff;
    font-family: 'Montserrat';
}
.two-box {
    border: 0px solid;
    height: 184px;
    width: 100%;
    background: #f5f5f5;
    border-radius: 10px;
}
.two-box h5 {
    font-family: 'Montserrat';
    font-weight: 600;
    padding: 15px 0 0 0;
    font-size: 18px;
}
.two-box {
    text-align: center;
}

.fifth-text ul {
    margin-top: 26px;
	 margin-left: 18px;
}
li {
    font-size: 19px;
    line-height: 33px;
}
.sec-img img {
    width: 560px;
}
.fifth-sec {
    padding: 40px 0 40px 0;
    float: left;
    width: 100%;
}
.fifth-sec h4 {
    font-weight: 700;
    font-family: 'Montserrat';
    margin: 0 0 30px 0;
    line-height: 30px;
}
.link-text a {
  border: 0px solid;
    padding: 12px 50px 12px 50px;
    background: #57c457;
    margin: 0px 0 0px 3px;
   
    color: #fff;
    text-align: center;
    font-weight: bold;
    font-size: 18px;
    text-decoration: none;
	
}
.link-text {
    text-align: center;
}
.fifth-sec h1 {
    margin: 25px 0 0 135px;
    font-size: 50px;
    font-weight: 700;
    font-family: 'Montserrat';
}
.fifth-sec h2 {
    margin: 10px 0 20px 135px;
    font-style: italic;
    font-family: 'Montserrat';
}




.sixt-sec {
    background: url(/images/chemical-bgfreeff.png);
    float: left;
	width:100%;
	padding:40px 0;
	background-repeat: no-repeat;
background-size: cover;
}
.sixt-sec1 h2 {
    text-align: center;
    margin: 0px 0px 25px 0;
    font-size: 50px;
    font-family: 'Montserrat';
    color: #fff;
}
.sixt-sec1 p {
    text-align: center;
    font-size: 18px;
    color: #fff;
    font-family: 'Montserrat';
}
.sixt-list li:after {
    width: 100%;
    background: #a9a;
    content: "";
    position: absolute;
    height: 1px;
    left: 18px;
    bottom: 7px;
}
.sixt-list ul {
    list-style: none;
}
.sixt-list li {
    padding: 10px 12px 23px 31px;
	position:relative;
}
.sixt-list {
    list-style: none;
    background: #f5f5f5;
    width: 75%;
    margin: 45px auto;
    padding: 20px 33px 10px 0;
    border-radius: 5px;
}



.seven-sec {
    background: url(/images/sarah-under-40-img.png);
    float: left;
    background-size: cover;
    padding: 40px 0 26px 0;
    width: 100%;
background-repeat: no-repeat;
background-size: cover;
	}
.seven-sec h2 {
    font-family: 'Montserrat';
    margin: 50px 0 0 0px;
    font-weight: 600;
    font-size: 40px;
}
.seven-sec p {
    margin: 20px 0 15px 0px;
}
.seven-sec ul {
    list-style: none;
    margin: 0 0 0 11px;
    font-family: 'Montserrat';
}
.seven-sec li {
    padding: 0px 0 10px 0;
}

.eight-sec {
    float: left;
    background: #f5f5f5;
	width: 100%;
	padding: 40px 0;
}
.eight-sec h2 {
        text-align: center;
    font-family: 'Montserrat';
    padding: 0px 0 0 0;
    font-weight: 600;
    margin-bottom: 27px;
}
.eight-sec p {
    text-align: center;
    font-family: 'Montserrat';
}

.lastform {
    width: 82%;
    margin: 0 auto;
}

.form-group {
    width: 100%;
	
    margin: 0 0 20px 0px;
}
.form-group input {
    height: 55px;
    margin-bottom: 18px;
    border-radius: 4px;
}
.formff {
    border-radius: 4px;
    background: #fff;
    width: 100%;
    margin: 50px 0 0 0;
    padding: 20px 20px 35px 20px;
}
input.btn {
    margin: 10px 0 0px 0px;
    padding: 10px 10px 10px 10px;
    background: #56c14e;
    width: 100%;
    color: #fff;
    height: 50px;
    font-weight: bold;
}
.formff p {
    text-align: left;
    font-family: 'Montserrat';
    margin: 14px 0 10px 0px;
}
.formff h5 {
    margin: 0 0 0 0px;
    font-weight: 700;
    font-family: 'Montserrat';
    font-size: 19px;
}
input#text {
    background: #f5f5f5;
}
input#email {
    background: #f5f5f5;
}
.boximages {
    text-align: right;
    margin: 53px 0 0 0px;
}
.boximages img {
    width: 100%;
}
.lasttext-part {
    float: left;
    margin-top: 25px;
}

.alone-text {
    text-align: center;
    font-size: 20px;
    color: #fff;
    font-family: 'Montserrat';
    font-weight: 600;
    margin-bottom: 30px;
}
.lasttext-part p {
    padding: 5px 50px 5px 70px;
    color: #fff;
    font-family: 'Montserrat';
}
.two-box {
    margin: 0px 0 35px 0px;
    padding: 10px 15px 10px 15px;
	height:182px !important;
}
.lasttext-part h4 {
    color: #fff;
    margin: 0 0 10px 70px;
    font-family: 'Montserrat';
    font-weight: bold;
}
footer {
    background-color: #292929;
padding: 35px 18px 30px;
float: left;
width: 100%;
margin-top: 0;
}
.footer-logo {
 text-align: center;
margin-bottom: 23px;
width: 100%;
}
.copyright {
    font-size: 92%;
}
.copyright {
    width: 100%;
}
.copyright p {
    text-align: center;
    color: rgba(255, 255, 255, 0.42);
    font-size: 16px;
}
.terms-list {
    text-align: center;
}
.terms-list {
    width: 100%;
}
.terms-list ul li {
    display: inline-block;
    padding: 0px 10px;
}
.terms-list ul li a {
    color: #fff;
    font-size: 15px;
}
.product-img{display:block;}
.product-imgmob{display:none;}
	.sectionvidmob{display:none;}
	.sectionvid{display:block;}
@media only screen and (min-width: 320px) and (max-width: 940px) {
	.sectionvidmob{display:block;
	clear: left;
    padding-top: 65px;
    margin-top: 71px;
    text-align: center;
    padding-bottom: 27px;
	}
	.heroinr li:last-child {
  display: none;
}
	.sectionvid{display:none;}
	.product-img{display:none;}
.product-imgmob{display:block;}
.product-imgmob img{width:100%;}
	.hero-background {
    background: url(/images/mobos.png);
		background-size: cover;
	}
	.hero-text a {
   font-size: 15px;
    width: 100%;
	}
	
	.link-text a {
        font-size: 15px;
	}
	.heroinr .col-xs-3 {
    padding: 0;
}
.heroinr li {
    float: left;
}
	.hero-img img {
		width: 100%;
	}
.hero-background li {
    margin-right: 0;
    float: left;
    font-size: 11px;
	}
	.bannerinr {
  margin-top: 40px;
}
.hero-text {
    margin: 8px 0px 0 0px;
    text-align: center;
}
.hero-text h2 {
    line-height: 40px;
    font-size: 25px;
}
button {
    width: 100%;
    font-size: 16px;
}
.btm {
    width: 100%;
    float: left;
}
.sec-text {
    margin: 40px 0 10px 0;
}
.sec-img img {
    width: 100%;
}
.third-sec h3 {
    font-size: 30px;
}
.third-sec h2 {
    font-size: 30px;
}
.forth-sec{margin:0;}

.forth-text {
    padding: 40px 0 20px 0;
}
.fifth-sec h1 {
    margin: 15px 0 0 0;
    font-size: 40px;
}
.fifth-sec h2 {
    margin: 10px 0 20px 0;
}
.fifth-img img {
    width: 100%;
}
.fifth-text ul {
    margin-left: 0;
}
.sixt-sec1 h2 {
    font-size: 30px;
}
.sixt-list {
    width: 100%;
}
.sixt-list li {
    padding: 10px 5px 23px 1px;
}
.sixt-list ul {
   padding-left: 16px;
}
.sixt-list li::after {
    left: 0;
}
.two-box {
height: auto !important;}
.lasttext-part h4 {
    margin: 0 0 10px 0px;
    line-height: 26px;
}
.lasttext-part p {
    padding: 5px 0px 5px 0px;
}
	.seven-sec {
    background: url(/images/sarah-mobile.png);
		background-size:cover;
    color: #fff;
    margin-top: -7px;
	}
.seven-sec h2 {
    margin: 0px 0 0 0px;
}
.seven-sec ul {
    padding-left: 0;
}
.lastform {
    width: 100%;
}
}
</style>
<script type="text/javascript">(function e(){var e=document.createElement("script");e.type="text/javascript",e.async=true,e.src="//staticw2.yotpo.com/OpW0C7UxWDYRk1ZnK1OhrFzzhlVSYFUIM1ashMdf/widget.js";var t=document.getElementsByTagName("script")[0];t.parentNode.insertBefore(e,t)})();</script>
	
<?php

    /*Clear Cart*/
    unset($_SESSION['cart']);
    unset($_SESSION['cartcount']);


$productnames=array('Female Factor Free Trial');
$sku=array('FEMALE-FACTOR-FREE-TRIAL');
$price=array(0);
$qty=array(1);
$shipping=array(4.99);
$subscription=array(10);
$monthly=array(49);
$override=array(0);
$ProdImg = CDN . '/images/sg8.png';
$ProdImg1 = CDN . '/images/sg8.png';


    require_once(ROOT . '/includes/page_template_parts/multi-json-order-logic-front.php');
    ?>
   <div class="full">
   
 
   <div class="hero-background">
   <div class="container">
   <div class="heroinr">
    <div class="row">
	<div class="col-md-5 col-xs-4">
	<div class="hero-img">
    <img src="/images/logofree.svg">
	  </div>
	</div>
    <div class="col-md-7 col-xs-8">
	<ul>
	
	<li><img src="/images/customer-serviceff.png"> Customer Care: 1-855-714-3234</li>
	<li><img src="/images/8-ingridientsff.png"> 8 Key Ingredients</li>
	</ul>
	</div>
   </div>
   <div class="row">
   <div class="bannerinr">
   <div class="col-md-5">
   
	 <div class="product-img"> 
   <img src="/images/productfreeff.png">
   </div>
    </div>

   
   <div class="col-md-7">
   <div class="hero-text">
     <h2>We Took Our Revolutionary,<br/> #1-Selling Women’s Health Formula That Provides Faster Fat Loss, Enhanced Energy And Builds Sexy Muscle — <strong>And Made It
	     Even Better!</strong>
</h2>
<div class="product-imgmob"> 
  <a href="#forms" class="hidden-lg hidden-md- hidden-sm">Claim Free Bottle</a>
<div class="btm hidden-lg hidden-md- hidden-sm">
<p>Use Female Factor for more:</p>
<h5>Fat Loss // Youthful Energy // Drive</h5>
</div>

   <img src="/images/productfreeff.png">
   </div>
	   <a href="#forms" class="hidden-xs">Claim Free Bottle</a>
	 <!--button type="button" id="formbtn" onclick="addItem('jsondata1', 1); openModal('vsl_optin_ns.php')"> Claim Free Bottle</button-->

<br/>
<div class="btm hidden-xs">
<p>Use Female Factor for more:</p>
<h5>Fat Loss // Youthful Energy // Drive</h5>
</div>
   </div>
   </div> 
   </div>
   </div>
   </div>
   
    </div>
    
   </div>
  
   
   

   <div class="second-sec">
   <div class="container">
   <div class="col-md-7">
   <div class="sec-text">
   <h2>Why Women Lose Their Body
</h2>
   <div class="geybg"><p>Slowing Down And Finding It Hard To Catch Up?</p>
<p>Energy Lagging And Struggling To Get Through The Day?</p>
<p>Feel Like You’re Losing The Battle For Your Body</p>
</div>
   <h4>After 40, Things Change Pretty Fast.
</h4>
   <p>But it’s not your fault — after decades of just trying to keep up with home life, work life, family and social responsibilities, stress piles up and it hits you from all sides.
</p>
<p>Meanwhile, your hormones take a beating, leaving you feeling less and less like the woman you once were or the woman you’d like to be. (That’s why every woman over 40 says: “I just can’t seem to get my body back, no matter how hard I try!)

</p>
<p>And when it comes to finding solutions -  something to restore your youth and vitality — you quickly discover that nothing works. And it’s all because everything out there has one or more of these 3 fatal flaws.
</p>
   </div>
   </div>
   
   <div class="col-md-5">
   <div class="sec-img">
   <img src="/images/sarahfreeff.png">
   </div>
   </div>
   </div>
   </div>

   <div class="sectionvid">
	   <div class="container">
	 <div id="vidalytics_embed_HB73yZ6jXFdJjdQy" style="width: 100%; position:relative; padding-top: 56.25%;"></div>
<script type="text/javascript">
(function (v, i, d, a, l, y, t, c, s) {
y='_'+d.toLowerCase();c=d+'L';if(!v[d]){v[d]={};}if(!v[c]){v[c]={};}if(!v[y]){v[y]={};}var vl='Loader',vli=v[y][vl],vsl=v[c][vl + 'Script'],vlf=v[c][vl + 'Loaded'],ve='Embed';
if (!vsl){vsl=function(u,cb){
if(t){cb();return;}s=i.createElement("script");s.type="text/javascript";s.async=1;s.src=u;
if(s.readyState){s.onreadystatechange=function(){if(s.readyState==="loaded"||s.readyState=="complete"){s.onreadystatechange=null;vlf=1;cb();}};}else{s.onload=function(){vlf=1;cb();};}
i.getElementsByTagName("head")[0].appendChild(s);
};}
vsl(l+'loader.min.js',function(){if(!vli){var vlc=v[c][vl];vli=new vlc();}vli.loadScript(l+'player.min.js',function(){var vec=v[d][ve];t=new vec();t.run(a);});});
})(window, document, 'Vidalytics', 'vidalytics_embed_HB73yZ6jXFdJjdQy', 'https://quick.vidalytics.com/embeds/t4218U2g/HB73yZ6jXFdJjdQy/');
</script>
	   </div>
	   </div>
   
   <div class="sectionvidmob">
	   <div class="container">
	  <div id="vidalytics_embed_HB73yZ6jXFdJjdQy" style="width: 100%; position:relative; padding-top: 56.25%;"></div>
<script type="text/javascript">
(function (v, i, d, a, l, y, t, c, s) {
y='_'+d.toLowerCase();c=d+'L';if(!v[d]){v[d]={};}if(!v[c]){v[c]={};}if(!v[y]){v[y]={};}var vl='Loader',vli=v[y][vl],vsl=v[c][vl + 'Script'],vlf=v[c][vl + 'Loaded'],ve='Embed';
if (!vsl){vsl=function(u,cb){
if(t){cb();return;}s=i.createElement("script");s.type="text/javascript";s.async=1;s.src=u;
if(s.readyState){s.onreadystatechange=function(){if(s.readyState==="loaded"||s.readyState=="complete"){s.onreadystatechange=null;vlf=1;cb();}};}else{s.onload=function(){vlf=1;cb();};}
i.getElementsByTagName("head")[0].appendChild(s);
};}
vsl(l+'loader.min.js',function(){if(!vli){var vlc=v[c][vl];vli=new vlc();}vli.loadScript(l+'player.min.js',function(){var vec=v[d][ve];t=new vec();t.run(a);});});
})(window, document, 'Vidalytics', 'vidalytics_embed_HB73yZ6jXFdJjdQy', 'https://quick.vidalytics.com/embeds/t4218U2g/HB73yZ6jXFdJjdQy/');
</script>
	   </div>
	   </div>

    <div class="third-sec">
	<div class="container">
     <h3>3 Fatal Flaws With Female Health Formulas:</h3>
	 <h2>You Can't Ignore</h2>
   
   
   <div class="col-md-4">
    <div class="third-box">
	<img src="/images/iconfreeff.svg">
	<h5>A Lack of Research and Scientific Proof 
</h5>
	<p>Far too many supplements out there use ingredients that lack the backing of real science and peer reviewed studies. Which means you have no idea of knowing if they’ll.
</p>
   </div>
   </div>
   
    
   <div class="col-md-4">
    <div class="third-box">
	<img src="/images/iconfreeff2.svg">
	<h5>Ineffective Dosages
</h5>
	<p>A lot of supplements out there fail to use what’s known as the clinically effective dose of their active ingredients. What this means is that they use less than what the studies have shown to be effective.
</p>
   </div>
   </div>
   
    
   <div class="col-md-4">
    <div class="third-box">
	<img src="/images/iconff3.png">
	<h5>Added Fillers And Stimulants
</h5>
	<p>Too many companies out there add unnecessary and sometimes harmful fillers to their supplements as well as stimulants designed to make you feel like it’s
		working when it’s really not.
</p>
   </div>
   </div>
   </div>
   </div>
  
   
   
   <div class="forth-sec">
   <div class="container">
   <div class="col-md-8">
   <div class="forth-text">
   <h3>So… What Would The “Perfect” Female Formula Look Like?
</h3>
   <p>A few short years ago, we launched a revolutionary new female focused health supplement that sent shock waves through the entire women’s health category.
</p>
   <p>Since then, Female Factor has gone on to become one of the best selling female health supplements on the market and our #1 best seller 3 years in a row.
</p>
   <p>Countless women from all over the world have used Female Factor to recharge, reinvigorate and reinvent themselves...

</p>
   <p>But at LIFERENU, our goal isn’t just to help women lose weight, regain their energy, restore their drive and reclaim their youth. We want to help women transform and make their years after 40 their best years yet. So when it came to designing the new Female Factor, our mission was clear.

</p>
   <p> Create a stronger, bolder, more biologically active formula designed using the latest science. Not the old science and outdated way of looking at female hormones, but the newer more cutting edge science that turns the tables on everything we thought we knew. 
</p>
   <p>We painstakingly fortified and upgraded key components of our original formula by scouring the medical research and finding breakthrough science that made our formula better.
</p>
   <p>We added even more ingredients backed by the most recent and most rigorous double-blind, placebo-controlled clinical studies. 
</p>
   <p>And re-confirmed our dosages to match what scientists say is NOW the most clinically effective dose. That way, you know exactly what you’re getting and the scientifically proven reason why.
</p>
   <p>It’s guaranteed to give you longer lasting energy — without stimulants— by using ingredients specifically designed to activate key molecules involved in the body’s primary energy pathways.
</p>
   <p>And has more of the best herbal and plant extracts available in the world, shown to boost a woman’s health and optimize her hormones for unbeatable results.
</p>
   <p>Our goal was to create a high-quality, results driven supplement any woman approaching 40 could use to maximize her metabolism and reclaim her body. And we did just that.
</p>
   
   
    </div>
    </div>
	<div class="col-md-4">
   <div class="forth-text">
   
   
    </div>
    </div>
	</div>
    </div>
	
   
   
   
   
  

   <div class="fifth-sec">
    <div class="container">
    <h1>Female Factor
</h1>
   <h2>The Most-Advanced Female Hormone <br>Optimizer On The Planet
</h2>

       <div class="col-md-6">
     <div class="fifth-img">
      <img src="/images/productfreeff.png">  
</div>
</div>
<div class="col-md-6">
     <div class="fifth-text">
           <p>Welcome to a new era in women’s health. This is the most advanced science-backed female specific formula designed to safely restore a woman's natural testosterone production while reigniting her metabolism. Resulting in faster and more efficient fat loss, enhanced muscle tone, healthier and more youthful looking skin and more energy — at any age.
</p>
		   <p>Why testosterone? Because just like in men, testosterone drives a woman's ability to burn fat and gain muscle. It reactivates your metabolism and reboots your entire hormonal system.
</p>
		   <ul>
		   <li>Recharge your battery and live everyday with more drive, endurance and motivation. Look and feel younger, reverse the aging process and reclaim your youthful glow. 
</li>
		   <li>Build lean, sexy, feminine muscle and get the most out of every aspect of your healthy lifestyle. 
</li>
		   <li>Enhance your body’s ability to make and use testosterone naturally and balance your female hormones for a more efficient fat burning and body sculpting experience.

</li>
		   <li>Enjoy the confidence of knowing we’ve left no stone unturned and our process adheres to the most rigorous and highest quality standards.

</li>
		   
		   </ul>
		   <p>This groundbreaking formula was specifically designed for women who still want to look and feel sexy, healthy and vibrant and who still want to take charge of their life --- and who feel like the best is still yet to come. Female Factor is our flagship formula and a testament to our determination and desire to build the world's best and most effective female supplement. 
</p>
		   <h4>Be part of the movement towards restoring women's health, vitality and youth</h4>
</div>
</div>
           <div class="link-text">
		   <a href="#forms">Claim Free Bottle</a>
           
		<!--button type="button"  onclick="addItem('jsondata1', 1); openModal('vsl_optin_ns.php')">Reserve your 14 day sample of Female Factor Today.</button-->

			 </div>

</div>
</div>



 
	 <div class="sixt-sec">
	  <div class="container">
	 <div class="sixt-sec1">
	<h2>Unmatched Quality And Scientifically Validated Key Ingredients</h2>
	<p>We spent years selecting only the most scientifically proven ingredients at the right<br> potency and dosage for a unique blend designed to empower the female metabolism.
</p>
</div>
<div class="sixt-list">
	<ul>
	<li><strong>Fenugreek - </strong>Research suggests that Fenugreek naturally boosts testosterone by reducing the enzymes that convert testosterone into estrogen.
</li>
	<li><strong>Tribulus Terrestris - </strong>Unlike MOST of the ingredients you’ll find in many of the so-called “testosterone boosting” supplements...Tribulus Terrestris really DOES work to naturally boost your testosterone levels...It even has the research to back it up.
</li>
	<li><strong>Ashwagandha - </strong>Ashwagandha is by far the most proven of the adaptogenic plants. And adaptogens are natural substances that help your body adapt to stress. Research shows that an increase in stress hormones like cortisol can suppress testosterone production. Ashwagandha lowers cortisol.
</li>
	<li><strong>Panax Ginseng - </strong>Like Ashwagandha, Panax Ginseng is another adaptogenic herb that lowers cortisol. And it does it by nourishing your adrenal glands which produce cortisol.
</li>
	<li><strong>Cissus Quadrangularis - </strong>Studies have shown Cissus Quadrangularis to be extremely effective at boosting testosterone levels. But it also helps by improving the metabolism of fat. And that’s important because studies show a direct correlation between increased belly fat and higher cortisol levels. And  Cissus Quadrangularis is a natural cortisol inhibitor.
</li>
	

	</ul>
	
	</div>
	<div class="alone-text"
	<p>Female Factor Also Contains</p>
	</div>
	<div class="col-md-12">
	<div class="four-box">
	<div class="col-md-2">
	
	</div>
	
	<div class="col-md-4">
	<div class="two-box">
	<h5>Magnesium inhibits ACTH</h5>
	<p>a hormone that drives your adrenal glands to release cortisol.</p>
	</div>
	</div>
	
	<div class="col-md-4">
	<div class="two-box">
	<h5>Zinc</h5>
	<p>Zinc and testosterone have a close association and healthy zinc levels are associated with healthy levels of testosterone.</p>
	</div>
	</div>
	<div class="col-md-2">
	
	</div>
	
	</div>
	</div>
	
	<div class="lasttext-part">
	<h4>Female Factor Provides The “Key”
 To The Optimized Female Metabolism
</h4>
	<p>"What woman over 40 hasn’t secretly wished for the metabolism of her youth? I know I have. 
 A time when you were thinner, tighter, more toned and fit. When you had more energy and the drive and motivation to use it. I used to think that living an active healthy lifestyle and achieving the best shape of my life was impossible once I reached 40. I was wrong!”
</p>
	<p>- Sarah Fawcet</p>
	</div>
	</div>
	</div>

   
   
   
  
	 <div class="seven-sec">
	   <div class="container">
   
	  <div class="col-md-6">
	 <h2>Women Over 40: Reinvent Your Body</h2>
	 <p>Female Factor is scientifically optimized to reignite a wide range of factors within the female metabolism, fight against aging, and transform your body and your mind.
</p>
	 <p>Packed with 7 core ingredients — this is more than “just a female supplement.” Female Factor IS the female supplement and redefines what it means to be a woman while revolutionizing the female health industry.
</p>
	 <p></p>
	 <ul>
	 <li>✓ Female Factor Is The Answer To A Fully Optimized Metabolism 
</li>
	 <li>✓ Recharge your battery and reignite your life by fueling your passion, energy and drive  
</li>
	 <li>✓ Turn back the clock and flood your body with youthful energy  
</li>
	 <li>✓ Shed unwanted belly, hip and thigh fat 
</li>
	 <li>✓ Transcend your age and reclaim your body 
</li>
	 <li>✓ Unmatched quality, potency and purity - 
</li>
	 
	 
	 </ul>
	 
	 
	 
	 <p>Look, every woman could use a little boost in her metabolism. Especially those over 40.
</p>
	 <p>
And with Female Factor you can too!
</p>
	 
	 
	  </div>
   
   </div>
	</div>

	
	
		 <div class="eight-sec">
	  <div class="container">
	 <h2>Reserve Your Sample of Female Factor Today</h2>
	 <p>We are so confident in the science driven results behind Female Factor, we want you to experience its<br> life-changing benefits for the next 14 days without obligation.
</p>
	 <p><strong>Ready to live your best life yet?
</strong></p>
	 
	 <div class="lastform">
	  <div class="col-md-6">
	  <div class="boximages">
	<img src="/images/productfreeff.png">
	</div>
	</div>
   
    <div class="col-md-6">
	<div class="formff" id="forms">
	<p><strong>Enter Your Details Below</strong></p>
	<form id="subscription_order_form" method="get" action="javascript:saveData();">
   
    <div class="form-group">
      <input type="text" class="form-control" id="fname" placeholder="First Name" name="name" required>
         <input type="email" class="form-control" id="email" placeholder="Enter email" name="email" required>
    </div>
<!--button type="button" id="formbtn" onclick=" saveData(); addItemform('jsondata', formdata); openModal('vsl_optin_ns.php')"> Click Here To Claim a Sample</button-->
    <input type="submit" class="btn" value="Claim Free Bottle">
  </form>
  <p>Get Your 14 Day Sample Today!</p>
   <h5>EXCLUSIVE OFFER FOR TODAY ONLY!
</h5>
  
	</div>
	 </div>
	 </div>
   </div>
	</div>
	</div>
  
		<div class="container">
<div class="yotpors">
          

<div class="yotpo yotpo-main-widget"
data-product-id="4392765063214"
data-price="Product Price"
data-currency="Price Currency"
data-name="Female Factor"
data-url="https://store.liferenu.com/products/female-factor"
data-image-url="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/Section-6_bottle.png"> 

</div>
  </div>

        </div>
		

<script>
 function saveData() {
 
 var date = new Date();
    date.setTime(date.getTime()+(1*24*60*60*1000));
  document.cookie="fname="+document.getElementById('fname').value+"; expires=" + date;
  document.cookie="email="+document.getElementById('email').value+"; expires=" + date;
var fnames = document.getElementById('fname').value;
var emails = document.getElementById('email').value;
var utls = '<?= urlencode($utmvar)?>';
var fulls = 'type=ffftlead&firstName='+fnames+'&emails='+emails+'&'+utls;
 //alert('Data Saved!');
 addItemform('jsondata1', fulls );  openModal('vsl_optin_ns.php');
}
 //alert('SAVED DATA: '+document.cookie);
</script>
<?php 


$abc = "<script>document.getElementById('fname').value</script>";
$ccc = "<script>document.getElementById('email').value</script>";
$_SESSION['secureUrl'] = 'https://secure.liferenu.com/ff-ft-co-v1';

?>
<script type="text/javascript">
// dynamically change the page title.
jQuery(document).prop('title', 'LIFERENU FEMALE FACTOR');
</script>
<script>
$(document).ready(function(){
  // Add smooth scrolling to all links
  $("a").on('click', function(event) {

    // Make sure this.hash has a value before overriding default behavior
    if (this.hash !== "") {
      // Prevent default anchor click behavior
      event.preventDefault();

      // Store hash
      var hash = this.hash;

      // Using jQuery's animate() method to add smooth page scroll
      // The optional number (800) specifies the number of milliseconds it takes to scroll to the specified area
      $('html, body').animate({
        scrollTop: $(hash).offset().top
      }, 800, function(){
   
        // Add hash (#) to URL when done scrolling (default click behavior)
        window.location.hash = hash;
      });
    } // End if
  });
});
</script>
<footer>
        <div class="container">
            <div class="row">
                <div class="footer-logo">
                    <img src="/images/footerlogo.png">
                </div>
                <div class="copyright">
                    <p>Copyright © 2021 LifeRenu - All Rights Reserved</p>
                </div>
                <div class="terms-list">
                    <ul>
<li><a href="https://store.liferenu.com/pages/terms-of-service">Terms and conditions</a></li>|
                            <li><a href="https://store.liferenu.com/pages/privacy-policy">Privacy Policy</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>
  
