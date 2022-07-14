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
.bannerinr {
    margin-top: 70px;
}
	.promoted-products-box {
    display: none !important;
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
	.rev h1{text-align:center;line-height: 48px;}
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
    line-height: 46px;
    font-size: 30px;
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
    margin: 80px 20px 10px 20px;
}
.sec-text h2 {
    color: #fff;
font-size: 34px;
line-height: 43px;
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
    font-size: 20px;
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
	min-height: 365px;
	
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
	.rev{width:100%;
	float:left;
	padding:50px 0;}
.third-box h5 {
    margin: 10px 0 10px 0px;
    font-weight: 600;
    font-family: 'Montserrat';
    font-size: 18px;
	line-height: 28px;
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
	padding:140px 0;
	background-repeat: no-repeat;
background-size: cover;
}
.sixt-sec1 h2 {
    text-align: center;
    margin: 0px 0px 25px 0;
    font-size: 40px;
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
	height:245px !important;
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
@media only screen and (min-width: 320px) and (max-width: 940px) {
	.product-img{display:none;}
.product-imgmob{display:block;}
.product-imgmob img{width:100%;}
	.hero-background {
    background: url(/images/mobos.png);
		background-size: cover;
	}
	.rev h1 {
    font-size: 16px;
    line-height: 26px;
    font-weight: bold;
}
.hero-background li:last-child {
  display: none;
}
.sec-text h2 {
  color: #fff;
  font-size: 25px;
  line-height: 36px;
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
	.hero-background ul {
  float: left;

}
.hero-background li {
       float: left;
    font-size: 9px;
	margin-right: 10px;
	}
	.bannerinr {
  margin-top: 15px;
}
.product-imgmob img {
  margin-top: 15px;
}
.hero-text {
    margin: 8px 0px 0 0px;
    text-align: center;
}
.hero-text h2 {
  line-height: 32px;
font-size: 20px;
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

<?php

    /*Clear Cart*/
    unset($_SESSION['cart']);
    unset($_SESSION['cartcount']);


$productnames=array('IGNITE PM Free Trial');
$sku=array('IGNPM-FREE-TRIAL');
$price=array(0);
$qty=array(1);
$shipping=array(4.99);
$subscription=array(12);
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
   <img src="/images/Single_Bottle_ignite-pm2.webp">
   </div>
    </div>

   
   <div class="col-md-7">
   <div class="hero-text">
     <h2>
	    
LIMITED TIME ONLY: Get a FREE Bottle of Our Game Changing, #1-Selling Nighttime Weight Loss Formula Known For Its Ability To Accelerate Fat Loss While You Sleep - Allowing You To Wake Up Leaner! 
 </h2>
 <div class="product-imgmob"> 
 <a href="#forms" class="hidden-lg hidden-sm hidden-xl hidden-md">Claim Free Bottle</a>
 <p>Use IGNITE PM for more:</p>
<h5>Nighttime Fat Loss // Better Sleep // Boundless Energy
</h5>

   <img src="/images/Single_Bottle_ignite-pm2.webp">
   </div>
	   <a href="#forms" class="hidden-xs">Claim Free Bottle</a>
	 <!--button type="button" id="formbtn" onclick="addItem('jsondata1', 1); openModal('vsl_optin_ns.php')"> Click Here To Claim a Sample</button-->

<br/>
<div class="btm hidden-xs">
	

<p>Use IGNITE PM for more:</p>
<h5>Nighttime Fat Loss // Better Sleep // Boundless Energy
</h5>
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
   <h2>Why Great Sleep Is Key To Accelerated Weight Loss
</h2>
   <div class="geybg"><p>Finding It Hard To Sleep?</p>
<p>Are You Gaining Weight And Don’t Know Why?</p>
<p>Do You Wake Up Feeling Exhausted?</p>
</div>
   <h4>Fact: You’ll Never Lose Weight If You Don’t Sleep Well
</h4>
   <p>Deep sleep is essential to health and it optimizes our ability to burn fat. In fact, research shows that we actually lose most of our excess weight while we sleep. It’s when our primary fat burning organ is most active. Unfortunately, the majority of people aren't getting the sleep they need. 
</p>
<p>But it’s not your fault — just trying to keep up with home life, work life, family and social responsibilities causes stress to pile up and it hits you from all sides.
</p>
<p>Meanwhile, your mind races at night. Thinking of everything you need to get done and worrying that you’ll never have time to do it all. So instead of waking up feeling refreshed and ready to tackle the day...you wake up tired and ready to go back to bed. To make matters worse, a lack of sleep destroys your metabolism, making it almost impossible to lose weight.
 </p><p>
And when it comes to finding solutions -  something that not only helps you get the sleep you need but also helps you optimize your metabolism — you quickly discover that nothing really works. And it’s all because everything out there has one or more of these 3 fatal flaws.

	   </p>
   </div>
   </div>
   
   <div class="col-md-5">
   <div class="sec-img">
   <img src="/images/sarah-bg-img.png">
   </div>
   </div>
   </div>
   </div>

   
   
   

    <div class="third-sec">
	<div class="container">
     <h3>3 Fatal Flaws With Nighttime Weight Loss Formulas:</h3>
	 
    
   <div class="col-md-4">
    <div class="third-box">
	<img src="/images/iconfreeff2.svg">
	<h5>A Lack of Research and Scientific Proof 
</h5>
	<p>Far too many night time weight loss supplements out there use ingredients that lack the backing of real science and peer reviewed studies. Which means they may make you drowsy but they aren’t really helping you get deep sleep. Which means they really don’t work at all.
</p>
   </div>
   </div>
   
   <div class="col-md-4">
    <div class="third-box">
	<img src="/images/iconfreeff.svg">
	<h5>Ineffective Dosages
</h5>
 <p>A lot of supplements out there fail to use what’s known as the clinically effective dose of their active ingredients. What this means is that  they use less than what the studies have shown to be effective. And without proven dosages, it’s doubtful you’ll get the results you’re looking for.
</p>
   </div>
   </div>
   <div class="col-md-4">
    <div class="third-box">
	<img src="/images/iconff3.png">
	<h5>Added Fillers And Stimulants

</h5>
 <p>Too many companies out there add unnecessary and sometimes harmful fillers to their supplements and these fillers and additives can act like stimulants which is the last thing you need when trying to sleep. 

</p>
   </div>
   </div>
  

   </div>
   </div>
  
   
   
   <div class="forth-sec">
   <div class="container">
   <div class="col-md-8">
   <div class="forth-text">
   <h3>So… What Would The “Perfect” Night Time Weight Loss Formula Look Like? </h3>
   
   <p>
 A few short years ago, we launched a revolutionary weight loss supplement that focused on helping people improve the quality and quantity of their sleep. Our formula was an instant success. 
</p><p>
Since then, IGNITE PM has gone on to become one of the best selling night time weight loss  health supplements on the market and our #1 best selling night time formula 2 years in a row.
</p><p>
Countless men and women from all over the world have used IGNITE PM to restore their ability to sleep while optimizing their ability to burn fat.
</p><p>
But at LIFERENU, our goal isn’t just to help people sleep better, wake up  feeling more refreshed,  regain their energy  and reclaim their day... We want to help people transform and optimize their metabolisms while they sleep and wake up leaner and healthier than ever before. So when it came to designing the new IGNITE PM formula, our mission was clear.	
</p>
 <p> Create a stronger, bolder, more biologically active formula designed using the latest science. Not the old science and outdated way of looking at sleep aids, but the newer more cutting edge science that turns the tables on everything we thought we knew about the relationship between sleep and weight loss.</p>
 <p>
We painstakingly fortified and upgraded key components of our original formula by scouring the medical research and finding breakthrough science that made our formula better.	 
 </p> 
 <p>
We added even more ingredients backed by the most recent and most rigorous double-blind, placebo-controlled clinical studies. 
 </p>
 <p>
	 And re-confirmed our dosages to match what scientists say is NOW the most clinically effective dose. That way, you know exactly what you’re getting and the scientifically proven reason why.
 </p>
 <p>
You are guaranteed to get better sleep — without waking up feeling groggy — by using ingredients specifically designed to enhance your natural sleep cycle and support your primary fat burning organ so that you consistently wake up leaner. 
	    </p> 
 <p>
 We also included more of the best herbal and plant extracts available in the world, shown to help you achieve deeper,  more restful sleep and optimize the fat burning process for unbeatable results.
  </p>	    
 <p>Our goal was to create a high-quality, results driven supplement anyone looking to sleep better and lose weight faster could use to maximize their metabolism. And we did just that.</p>	    

   
   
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
	<h1>IGNITE PM</h1>
		    <h2>The Most-Advanced Night Time Sleep Optimizer And Metabolism  Booster On The Planet</h2>
		 <div class="col-md-6">
     <div class="fifth-img">
      <img src="/images/Single_Bottle_ignite-pm2.webp">  
</div>
</div>
<div class="col-md-6">
     <div class="fifth-text">
		
	   
   <p>Welcome to a new era in weight loss. This is the most advanced science-backed nighttime sleep formula designed to safely restore healthy levels of deep sleep while optimizing  your metabolism. Resulting in you waking up feeling refreshed and ready to tackle the day and a faster and more efficient metabolism — at any age.
</p>
   <p>
Why night time? Because when it comes to losing weight, new research suggests that your fat burning metabolism is most active when you’re in a state of deep and restful sleep. 
	   </p>
  
 		   <ul>
		   <li>Recharge your battery and start everyday with more drive, endurance and motivation. Look and feel younger, reverse the aging process and reclaim your metabolism. 
</li>
		   <li>Enhance your body’s ability to burn fat more efficiently and wake up feeling more refreshed, renewed and revitalized.  

</li>
		   <li>Enjoy the confidence of knowing we’ve left no stone unturned and our process adheres to the most rigorous and highest quality standards.

</li>
		   
		   </ul>
		   <h4>Be part of the movement towards a better night’s sleep and a faster, more efficient metabolism.  
</h4> 
   	<button type="button"  onclick="addItem('jsondata1', 1); openModal('vsl_optin_ns.php')">Claim Free Bottle</button>
   
</div>
</div>
</div>
</div>
 
	 <div class="sixt-sec">
	  <div class="container">
	 <div class="sixt-sec1">
	<h2>Unmatched Quality And Scientifically Validated Key Ingredients
</h2>
	 <p>We spent years selecting only the most scientifically proven ingredients at the right potency and dosage for a unique blend designed to improve your sleep and supercharge your metabolism. 
		 
 </div>
<div class="sixt-list">
	<ul>
	<li><strong>Valerian Root - </strong>Valerian Root helps to ease the stresses of the day and gently lulls you into sleep. It supports all key sleep stages including the most important - deep sleep.

</li>
	<li><strong>Griffonia Extract (5HTP) - </strong>Griffonia seed comes from the Griffonia Simplicifolia plant. You’ll find Griffonia in west and central Africa. And you may hear it referred to as 5-HTP. .

</li>
	<li><strong>Ashwagandha - </strong>Ashwagandha is by far the most proven of the adaptogenic plants. And adaptogens are natural substances that help your body adapt to stress. Research shows that an increase in stress hormones like cortisol can suppress testosterone production. Ashwagandha lowers cortisol.
</li>
	<li><strong>Velvet Seed Extract (Mucuna Pruriens) - </strong>Mucuna Pruriens increases something known as L-dopa, a growth hormone precursor. </li>
	<li><strong>Acetyl-L-Carnitine - </strong>Acetyl-L-Carnitine also known as ALC helps improve nervous system function which allows for improved performance. It also helps transport fatty acids to the mitochondria where they’re burned for energy.

</li>
<li><strong>L-Tyrosine - </strong>L-Tyrosine is essential when you’re under stress and as I mentioned earlier. Stress and cortisol are the enemies of both weight loss and deep sleep. 

</li>
<li><strong>Guggulsterones - </strong>Guggul is a fragrant resin produced by the Mukul myrrh tree and it’s found in India, Central Asia, and North Africa. One of its many benefits is its ability to trigger your fat burning metabolism 

</li>
</li>
	</ul>
	
	</div>
	<div class="alone-text">
	<p>IGNITE PM also contains
	</p>
	</div>
	<div class="col-md-12">
	<div class="four-box">
	<div class="col-md-2">
	
	</div>
	
	<div class="col-md-4">
	<div class="two-box">
	<h5>Na5t (Melatonin)</h5>
	<p>And Na5t is the “GO-TO” sleep aid for millions of people all over the world.Your body naturally produces Na5t in the part of your brain called the Pineal Gland.
</p>
	</div>
	</div>
	
	<div class="col-md-4">
	<div class="two-box">
	<h5>Chamomile</h5>
	<p>Chamomile is great at melting away any remaining nervousness you may have before trying to sleep.</p>
	</div>
	</div>
	<div class="col-md-2">
	
	</div>
	
	</div>
	</div>
	
	<div class="lasttext-part">
	<h4>IGNITE PM Provides The “Key”
To a Restful Night’s Sleep And An Optimized Fat Burning Metabolism
</h4>
	<p>"What woman over 40 hasn’t secretly wished for the metabolism of her youth? I know I have. 
 A time when you were thinner, tighter, more toned and fit. When you had more energy and the drive and motivation to use it. I used to think that living an active healthy lifestyle and achieving the best shape of my life was impossible once I reached 40. I was wrong!”
</p>
	<p>- Sarah Fawcett</p>
	</div>
	</div>
	</div>

   
   
   
  
	 <div class="seven-sec">
	   <div class="container">
   
	  <div class="col-md-6">
	 <h2>Reinvent Your Body While You Sleep!</h2>
	 <p>IGNITE PM is scientifically optimized to naturally relax your body and your mind so that you can drift off into a state of deep  and restful sleep. While optimizing your primary fat burning organ and rebooting your metabolism. 
</p>
	 <p>Packed with 8 highly effective  key ingredients — this is more than “just a sleep supplement.” IGNITE PM redefines what good sleep is and fully optimizes your fat burning metabolism in the process.

</p>
	 <p></p>
	 <ul>
	 <li>✓ IGNITE PM Is The Answer To A Fully Optimized Sleep
</li>
	 <li>✓ Recharge your battery and wake up feeling refreshed and reinvigorated. 
</li>
	 <li>✓ Maximize your body’s natural ability to lose weight 
</li>
	 <li>✓ Shed unwanted belly fat while you sleep 
</li>
	 <li>✓ Turn back  the clock on aging 
</li>
	 <li>✓ Unmatched quality, potency and purity
</li>
	 
	 
	 </ul>

	 
	  </div>
   
   </div>
	</div>

	
	
		 <div class="eight-sec">
	  <div class="container">
	 <h2>Everyone deserves to lose weight while they sleep and wake up leaner

And with IGNITE PM now you can!</h2>
	 <p>We are so confident in the science driven results behind IGNITE PM, we want you to experience its life-changing benefits for the next 14 days without obligation.</p>
	 <p><strong>Ready to live your best life yet?
</strong></p>
	 
	 <div class="lastform">
	  <div class="col-md-6">
	  <div class="boximages">
	<img src="/images/Single_Bottle_ignite-pm2.webp">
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
<div class="rev">
	<h1>
Here's What Real People, Just Like You, <br/> Have To Say About IGNITE PM
</h1>
	 <div class="container">

            <script type="text/javascript">
                (function e() {
                    var e = document.createElement("script");
                    e.type = "text/javascript", e.async = !0, e.src = "//staticw2.yotpo.com/RiL5vwxuvAE66lCEudsgI9HWzVOKXkCuZoqxkf3z/widget.js";
                    var t = document.getElementsByTagName("script")[0];
                    t.parentNode.insertBefore(e, t)
                })();

            </script>
            <!--<div id='yotpo-testimonials-custom-tab'></div>-->

            <div class="yotpo yotpo-main-widget" data-product-id="4664221925422" data-price="Product Price" data-currency="Price Currency" data-name="Product Title" data-url="The url of your product page" data-image-url="The product image url">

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

var fulls = 'type=igpmftlead&firstName='+fnames+'&emails='+emails+'&'+utls;
 //alert('Data Saved!');
 addItemform('jsondata1', fulls );  openModal('vsl_optin_ns.php');
}
 //alert('SAVED DATA: '+document.cookie);
</script>
<?php 


$abc = "<script>document.getElementById('fname').value</script>";
$ccc = "<script>document.getElementById('email').value</script>";
$_SESSION['secureUrl'] = 'https://secure.liferenu.com/igpm-ft-co-v1';

?>
<script type="text/javascript">
// dynamically change the page title IGNITE PM');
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
                    <p>Copyright © 2020 LifeRenu - All Rights Reserved</p>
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
  
