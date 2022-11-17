<?php
/*Clear Cart*/
unset($_SESSION['cart']);
unset($_SESSION['cartcount']);

$headingText = 'Month Supply';
$Sku = 'MALE-VIP-BUNDLE';
$Sku1 = 'FEMALE-VIP-BUNDLE';
$ProdName = 'Liferenu Male VIP Bundle';
$ProdName1 = 'Liferenu Female VIP Bundle';
$ProdType = 'bottle';
$QtyBest = 1;
$QtyGood = 1;
$QtyReg = 1;
$ProdImgBest = CDN . '/img/m-fact-multi-bottle.webp';
$ProdImgGood = CDN . '/img/m-fact-multi-bottle.webp';
$ProdImgReg = CDN . '/img/m-fact-multi-bottle.webp';
$PriceASBest = '0';
$PriceASGood = '0';
$PriceASReg = '129.00';
$PriceBest = '0';
$PriceGood = '0';
$PriceReg = '129.00';
$SaveASBest = 0;
$SaveASGood = 0;
$SaveASReg = 0;
$SaveBest = 0;
$SaveGood = 0;
$SaveReg = 0;
$SubBest = 0;
$SubGood = 0;
$SubReg = 27;
$SubReg1 = 20;
$Shipping = 0;
$ShippingAS = 0;
?>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet" >
<style>
   @import url('https://fonts.googleapis.com/css2?family=Montserrat:&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Special+Elite&display=swap');

body {
    font-size: 16px;
    width: 100%;
    font-family: 'Montserrat', sans-serif;
}

h1, h2 {
    font-family: 'Montserrat', sans-serif;
}

h3 {
    font-family: 'Montserrat', sans-serif;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

a {
    text-decoration: none;
}

    a:hover {
        color: #f9eeee;
    }
	a:focus
	{
    color: snow;
    text-decoration: none;
}
.logo img{
    width: 290px;
}

.mvip {
  background-color: #51A122;
}

.fvip {
  background-color: #C91B7B;
}

.mainstepbox
{
    display: flex;
    justify-content: center;
}
.stp
{
    margin: 5px 25px;
    padding: 5px 20px;
    border-radius: 5px;
}
.stp p{
    font-size: 16px;
    font-weight: 700;
    margin: 0;
}
.stp i{
    color: rgb(54, 108, 204);
}
.stepbox-1
{
    background-color: rgb(249, 249, 246);
    color: rgb(0, 0, 0);
}
.stepbox-2
{
    background-color: rgb(228, 59, 44);
    color: #fff;
}
.stepbox-3
{
    background-color: rgb(136, 136, 136);
  
    color: rgb(96, 96, 96);
}
.title-area h1
{
    font-size: 38px;
    color: rgb(255, 255, 255);
    font-weight: 700;
}
.title-area p
{
    font-size: 23px;
    color: rgb(255, 255, 255);
  
}
	.highlgt-txt
	{
		color: rgb(204, 0, 0);
	}
	
.video-sec p{
    display: none;
}

.hero-sec
{
background-color: rgb(0, 0, 0);
}
.sec-2
{
    background-color: rgb(242, 242, 242);
    padding-bottom: 90px;
}
/*.text-center.mt-2 {
  margin-bottom: 60px;
} */
.title-info h2
{
    color: rgb(228, 59, 44);
    font-size: 38px;
    font-weight: 700;
}
.title-info p
{
    font-size: 23px;
    font-weight: 700;
    color: #000;
}
.video-sec .text-rightt {
    padding: 0 0 0 580px;
}
.content-sec
{
    padding: 50px;
    margin: 40px auto 0px;
    background-color: rgb(255, 255, 255);
    outline: none;
    max-width: 100%;
    box-shadow: 0 1px 5px rgb(0 0 0 / 10%);
     border-radius: 5px;
}
.content-sec p{
    font-size: 18px;
    color: rgb(0, 0, 0);
}
.content-sec h3{
    font-size: 28px;
    color: rgb(228, 59, 44);
    font-weight: 700;
    font-family: "Special Elite", Helvetica, sans-serif !important;
}
.btn-cls
{
    color: rgb(255, 255, 255);
    border: 1px solid rgba(0,0,0,0.2);
    box-shadow: inset 0 1px 0 rgb(255 255 255 / 20%);
    display: inline-block;
    width: 100%;
    padding: 10px;
}
.btn-cls:hover {
    box-shadow: inset 0 2px 2px 0 rgb(255 255 255 / 22%), 0 233px 233px 0 rgb(255 255 255 / 12%) inset;
     text-decoration: none;
}
.btn-cls .elButtonMain
{
    font-size: 16px;
    font-weight: 600;
}
.btn-cls .elButtonSub
{
    opacity: 0.7;
    font-weight: normal;
    font-size: 14px;
}
.no-thanks-link
{
    color: rgb(204, 54, 54);
    font-size: 16px;
    display: inline-block;
}
.no-thanks-link:hover{
    color: rgb(204, 54, 54);
    text-decoration: underline;
}
.red-text
{
    background-color: rgb(204, 0, 0);
    padding: 13px;
    
}
.red-text p{
    font-size: 28px;
    color:#fff ;
    font-family: "Special Elite", Helvetica, sans-serif !important;
    margin: 0;
    line-height: 35px;
    font-weight: 900;
}
.yellow-box
{
    background-color: rgb(255, 228, 149);
}
.yellow-box p{
    margin: 0;
    font-size: 17px;
    margin-left: 15px;
}
.btn-div-btm
{
    background-color: rgb(255, 255, 255);
    padding: 25px;
    box-shadow: 0 1px 5px rgb(0 0 0 / 10%);
   border-radius: 5px;
}
.white-bdr-top
{
    border-top: 5px solid #fff;
    width: 120px;
    margin: auto;
}
.main-footer
{
    padding: 50px 0;
  margin:0;
    background-color: rgb(0, 0, 0)
}
.foot-list 
{
    margin: 0;
    padding: 0;
    list-style: none;
}

.rotate {
  animation: rotation 10s infinite linear;
}

@keyframes rotation {
  from {
    transform: rotate(0deg);
  }
  to {
    transform: rotate(359deg);
  }
}

.foot-list li span
{
    color: rgb(255, 255, 255);
    font-size: 20px;
    font-weight: 700;
}
.copyright
{
    color: rgba(255, 255, 255, 0.42);
    font-size: 16px;
    margin-bottom: 0;
}
.red-txt
{
    color: rgb(255, 20, 0);
    font-weight: 700;
    font-size: 22px;
    text-align: right;
}
	
	.deskt
{
    display: block;
}

.mt-5 {
  margin-top: -2rem !important;
}

.mobss
{
    display: none;
}
	.oto-box {
    box-shadow: 0 4px 7px #ccc;
    padding: 5px;
    border-radius: 5px;
		margin-top:20px;
}
	
	.vundle-txt
	{
		text-align:center;
	}
	
	.vundle-txt .vhead
	{
		font-size:35px;
		color:#000;
	}
	.vundle-txt .vhead .ml
	{
		color:#C91B7B;
	}
	.vundle-txt .vhead .fml
	{
		color:#51A122;
	}
	.vundle-txt .p-1
	{
		font-size:22px;
		margin-bottom:0;
	}
	.vundle-txt .p-2
	{
		font-size:18px;
		color:red;
	}
@media only screen and (min-width: 320px) and (max-width: 940px) {
    .mainstepbox
    
{
    display: block;
}
	.btn-cls .elButtonSub {
    opacity: 0.7;
    font-weight: normal;
    font-size: 10px;
}
	.btn-cls .elButtonMain {
    font-size: 12px;
    font-weight: 600;
}
.title-area p
{
    font-size: 18px;
}
.title-area h1
{
    font-size: 28px;
    margin-bottom: 15px;
}
.content-sec
{
    padding: 40px 20px;
}
	.deskt
{
    display: none;
}
.mobss
{
    display: block;
}
.no-thanks-link
{
    padding: 0 20px;
}
.red-txt {
    color: rgb(255, 20, 0)!important;
    font-weight: 700!important;
    font-size: 16px!important;
    text-align: center!important;
}
.video-sec .text-rightt {
    padding: 0;
}
.video-sec iframe
{
    height: auto;
}
.row>* {
    flex-shrink: 0;
    width: 100%;
    max-width: 100%;
   
    
        }
    }

	
	.vid-sec-pd
	{
		padding:0 210px;
	}
</style>


<?php if(!isset($_GET['nofade'])) { ?>
    <style>
        .salescopy .hideit		{ display:none}
    </style>
<?php } ?>


<?php /*require_once (ROOT . '/includes/page_template_parts/upsell-progress.php') */?>

<!-------------- HERO SECTION-------------------->
   <section class="hero-sec pb-5">
<div class="container">
    <div class="row">
        <div class="col-md-12">
        <div class="logo text-center pt-3 pb-3">
            <img src="/img/m-fact-Logo.webp" alt="logo">
        </div>
    </div>
    </div>
    <div class="row justify-content-center mt-2">
        <div class="col-md-12">
         <div class="mainstepbox">
            <div class="stepbox-1 stp">
                <p><i class="fa fa-check-square-o"></i> Step 1: eBook</p>
                </div>
                <div class="stepbox-2 stp">
                    <p> 2: Customize</p>
                    </div>
                    <div class="stepbox-3 stp">
                        <p> 3: Customize</p>
                        </div>
                        <div class="stepbox-3 stp">
                            <p>  4: Order Complete</p>
                            </div>
            </div>
            <div class="title-area text-center mt-3 mb-4">
                <h1>Welcome To The M-Factor</h1>
                <p>Please Watch This Short Video In Full While
                    <br>
                    Your M-Factor Account Is Created
                </p>
            </div>
            <div class="video-sec text-center">
                <div class="text-rightt"><span class="red-txt" >Click To Turn On The Sound</span></div>
		    <div class="deskt vid-sec-pd">
              <div id="vidalytics_embed_EQ_zl1VODjYk98E0" style="width: 100%; position:relative; padding-top: 56.25%;"></div>
<script type="text/javascript">
(function (v, i, d, a, l, y, t, c, s) {
    y='_'+d.toLowerCase();c=d+'L';if(!v[d]){v[d]={};}if(!v[c]){v[c]={};}if(!v[y]){v[y]={};}var vl='Loader',vli=v[y][vl],vsl=v[c][vl + 'Script'],vlf=v[c][vl + 'Loaded'],ve='Embed';
    if (!vsl){vsl=function(u,cb){
        if(t){cb();return;}s=i.createElement("script");s.type="text/javascript";s.async=1;s.src=u;
        if(s.readyState){s.onreadystatechange=function(){if(s.readyState==="loaded"||s.readyState=="complete"){s.onreadystatechange=null;vlf=1;cb();}};}else{s.onload=function(){vlf=1;cb();};}
        i.getElementsByTagName("head")[0].appendChild(s);
    };}
    vsl(l+'loader.min.js',function(){if(!vli){var vlc=v[c][vl];vli=new vlc();}vli.loadScript(l+'player.min.js',function(){var vec=v[d][ve];t=new vec();t.run(a);});});
})(window, document, 'Vidalytics', 'vidalytics_embed_EQ_zl1VODjYk98E0', 'https://quick.vidalytics.com/embeds/t4218U2g/EQ_zl1VODjYk98E0/');
</script>

			    </div> 
		    
		    <div class="mobss">
			<div id="rofqmnqafvztpD41" style="width: 100%; position:relative; padding-top: 175%;"></div>
<script type="text/javascript">
    (function (v, i, d, a, l, y, t, c, s) {
        y='_'+d.toLowerCase();if(!v[y]){v[y]={}}if(!v[y].embeds){v[y].embeds={}}
        t=function(){if(v[d]&&v[d].Embed){var ve=v[d].Embed;c=new ve();c.run(a);c.loadCss();}else{setTimeout(t,1000)}};s=new XMLHttpRequest();s.open("GET",l+'?ac='+(new Date()).getTime(),true);
        s.onreadystatechange=function(){if(s.readyState==4){if((s.status==200||s.status==304)){var sd=JSON.parse(s.responseText);v[y].embeds[a]={type:"video",options: sd};t();}}};s.send();
    })(window, document, 'Vidalytics', 'rofqmnqafvztpD41', 'https://quick.vidalytics.com/embeds/t4218U2g/rofqmnqafvztpD41/player.settings.json');
</script>

		    </div>
		    
		    
            </div>
        </div>
    </div>
</div>
   </section>
    <!-------------- //HERO SECTION------------------>

    <!---------------- SECTION : 2------------------->
    <section class="sec-2 pt-5">
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="title-info text-center">
                <h2>Special VIP Offer</h2>
                <p>The Fastest And Easiest Way To Activate The M-Factor</p>
            </div>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="content-sec">
<p>Dear New M-Factor Owner
    <br>From: The laptop of DC Fawcett<br>
    Re: Welcome to The M-Factor
</p>
<p>You just made the best decision of your life by picking up your very own copy of the M-Factor. Now, If you touch your mouse or exit out of this page, that can cause errors in your order. So don’t do that. Instead, read this page all the way to the very end.</p>
<p>Look, you came in a prisoner of an unoptimized and broken metabolism. You came in tired and frustrated, and now you’re just seconds away from using the <b>M-Factor </b>to take back control of your most crucial fat-burning and muscle-building hormones.</p>
<p>You were starving yourself, battling your cravings, and spending way too much time doing cardio. You knew you needed to lose weight and get into shape. You were even willing to admit that what you were doing wasn’t working. You knew it was unfair, and today you decided to do something about it. </p>
<p>And now here you are, right where you belong. So you didn't just buy a book, you actually saved your life. And I mean that with all sincerity.</p>
<p>There isn't a single aspect of your life that won't get better when you look and feel your best. Your energy levels will explode, and your confidence will soar, making everything in your life so much easier to handle. </p>
<p>The stress in your shoulders, back, and neck will melt away as you begin to feel all the fantastic health benefits that the M-Factor supplies. It’s going to be awesome.</p>
<p>How do I know? Because that’s precisely what everyone here at our gym has experienced with the M-Factor.</p>

<h3 class="mt-4 mb-4 text-center">How To Make Your M-Factor Journey As Easy As Possible</h3>

<p>In the book, you’ll read all about the five steps associated with the M-Factor. Each step corresponds to a specific hormone. And the M-Factor is fully achieved when all five hormones are perfectly balanced.</p>
<p>Inside I show you exactly how to do that step by step. I also give you various options, including what we’ve found to be the fastest and easiest way to activate the M-Factor, turning your metabolism into a 24/7 fat-burning machine.</p>
<p>Now, these hormones include Testosterone…and YES, that goes for both men and women. Thyroid Hormones, Insulin, Leptin, and Human Growth Hormone.</p>
<p>I don’t want to bore you with all the science here in this video, you can read all about these hormones and how they work in the M-Factor book itself.</p>
<p>However, what I do want to do is to show you something we call our VIP Metabolic Bundle. See, after discovering the power of the M-Factor, we had a team of health and medical experts create a natural formula for each of the five M-Factor hormones.</p>

<h3 class="mt-4 mb-4 text-center">Testosterone</h3>

<p>The first two formulas are called Male Factor and Female Factor, and they’re designed to optimize both male and female testosterone levels and speed up your metabolism. People swear by it. </p>
<h3 class="mt-4 mb-4 text-center">Thyroid Hormone</h3>
<p>This next formula is Thyrozine, our proprietary thyroid supplement designed to optimize both T3 and your T4 thyroid hormones while improving your body’s sensitivity to them. When your thyroid works properly, your fat-burning capabilities are amplified, and your energy levels soar.</p>

<h3 class="mt-4 mb-4 text-center">Insulin</h3>

<p>Next, we have a potent insulin regulator created called Glucozine. That’s because, fluctuations in blood sugar and insulin are what’s behind your most intense cravings. And balancing both your insulin and blood sugar levels keeps you feeling satisfied longer and eliminates those cravings. Healthy insulin sensitivity also prevents your body from converting the carbohydrates you eat into body fat. It also helps improve your body’s ability to release and burn off stored body fat for energy.</p>

<h3 class="mt-4 mb-4 text-center">Leptin</h3>

<p>This next one here is called Ignite, and it’s our best-selling thermogenic fat burner. Ignite works by activating what’s called the UCP1 protein, and that does two things.</p>
<p>First, it activates what’s known as brown fat, a metabolically active type of fat that generates heat and burns the fat that accumulates on your belly, butt, hips, and thighs, known as white fat. I explain how it all works in the book.</p>
<p>The second thing UCP1 does is it helps to regulate the hormone leptin. Leptin is your hunger hormone and tells your brain when you’re full. In other words, it stops you from feeling hungry. When leptin is too low, you’re hungry all the time. Taking IGNITE can help keep leptin optimized.</p>

<h3 class="mt-4 mb-4 text-center">Growth Hormone</h3>

<p>Finally, we had our team of experts formulate a nighttime fat burner that helps you fall asleep faster and stay asleep longer. It also helps you sleep deeper too. And that does two things.</p>
<p>It increases growth hormone production, which helps you burn fat while you sleep, and, number two, it balances your cortisol levels, a hormone commonly associated with fat storage and weight gain.</p>

<p>Together these five proprietary blends activate the M-Factor. Which means you lose weight faster and you reach your fitness goals sooner.</p>
<p>Sold separately, each formula costs $89 for a one-month supply, but right now, on this page only, you can get all five M-Factor formulas for just $25.80 each when you subscribe to what we call the monthly VIP Metabolic Bundle.</p>
<p>That’s all five formulas for over 70% off! And that price is locked in as long as you stay a subscriber. And you can cancel anytime. </p>
<p>You can effortlessly activate the M-Factor month after month for a fraction of what you’d usually pay. Transforming your body and your life. That’s less than one session with a top personal trainer or a night out on the town. But this offer is only available on this page.</p>
<p>When you say yes to the VIP Metabolic Bundle, you’ll receive all five M-Factor formulas delivered right to your door each month for 70% off the individual bottle price. And the results are going to blow your mind.</p>

		    
<div class="red-text text-center">
    <p>In fact, I’m so confident that the VIP Metabolic bundle will work wonders for you that you can try it today risk-free for the next 60 days. </p>
</div>
<div class="yellow-box mt-2">
    <div class="row align-items-center">
   <div class="col-md-3">
    <img src="/img/m-fact-guarantee.webp" alt="" class="img-fluid rotate">
   </div>
   <div class="col-md-9">
    <p>That gives you two whole months to put the VIP Metabolic Bundle and the M-Factor to the test. If after two months you don’t look and feel better than you have in years, leaner, healthier, and full of energy. Simply contact our customer service center for a full refund, no questions.
     
    </p>
    <p class="pt-3"> It couldn’t be more simple. Click the button below, grab your VIP Metabolic Bundle now, and get your M-Factor transformation started today.</p>
</div>
   </div>
</div>

<br>
		    <div class="row">
			    <div class="col-md-12">
				    <div class="vundle-txt">
					    <h3 class="vhead">Select the <span class="ml"> MALE </span> or <span class="fml"> FEMALE </span> VIP Bundle Below</h3>
					    <p class="p-1">This is the Best Deal You Will Ever See on Our Life Changing Supplements.</p>
					    <p class="p-2">If You Leave this Page Without Purchasing It, This Offer Will be Gone Forever.</p>
					    
					     <h2>REGULAR PRICE: $445.00 </h3>
			    <h2>Today’s Special: Today’s Special: $129  (71% DISCOUNT)</h3>
			 
				    </div>
			    </div>
		    </div>
		    
<div class="row">
	<div class="col-md-6">
		<div class="oto-box">
<img src="/img/f-vip-bundle.png" class="img-fluid mb-5 mt-3" alt="">
<div class="btn-div mt-5">
    <a  class="btn-cls fvip text-center" href="javascript:;" onclick="ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName1?> (<?=$QtyReg?>-<?=$ProdType?>s)', '<?=$Sku1?>', <?=$PriceASReg?>, <?=$ShippingAS?>, <?=$QtyReg?>, <?=$SubReg1?>, <?=$PriceASReg?>);" id="tmp_button-66320">
        <div>
        <span class="elButtonMain">YES, Add FEMALE VIP Bundle to My ORDER</span><br>
        <span class="elButtonSub">Clicking this will add $129/mo to your purchase</span>
    </div>
    </a>
    
	</div>
		</div>
		</div> <!--col-md-6 end -->
	<div class="col-md-6">	
			<div class="oto-box">
            <img src="/img/m-vip-bundle.png" alt="" class="img-fluid mb-3 mt-3">
                <a  class="btn-cls mvip text-center" href="javascript:;" onclick="ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyReg?>-<?=$ProdType?>s)', '<?=$Sku?>', <?=$PriceASReg?>, <?=$ShippingAS?>, <?=$QtyReg?>, <?=$SubReg?>, <?=$PriceASReg?>);" id="tmp_button-66321">
                    <div>
                    <span class="elButtonMain">YES, Add MALE VIP Bundle to My ORDER</span><br>
                    <span class="elButtonSub">Clicking this will add $129/mo to your purchase</span>
                </div>
                </a>
           
           
	</div>
	</div>
	<div class="col-md-12">
	 <div class="text-center mt-4">
                <a href="https://funnels.liferenu.com/news/681/mfct-ig-ds1-v1" class="no-thanks-link">No thanks, I'm not interested in making my M-Factor journey easier</a>
		</div>
	</div>
	
	</div> <!-- Row End -->
	
	
</div>
</div>

    </div>
</div>

    </section>

    <footer class="main-footer">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-12">
                    <div class="white-bdr-top"></div>
                    <ul class="foot-list mt-3">
                        <li><span> TERMS | PRIVACY</span></li>
                    </ul>
                    <p class="copyright mt-4">All rights reserved 2020.</p>
                </div>
            </div>
        </div>
    </footer>
  
    <!---------------- //SECTION : 2----------------->

 <script>
   localStorage.removeItem('mfoffer');
   var x = document.cookie; 
	 
  var amount = <?php echo $_SESSION['Total'];?>;
  //alert(x);
//var amount = Cookies.get('my_order_value3');
//var amount1 = parseFloat(amount)
//amount = amount.replace("$","");
//alert(amount);
   //var g = getCookie("my_order_value2"); 
   //var amount = d.substring(4, 7);

  //$('input[name=custom_type]').val(amount1);
  console.log(amount);
 //console.log(sto);
</script>

<script>
 window.dataLayer = window.dataLayer || [];
 window.dataLayer.push({
 'event': 'mfctmLCoreOffer',
 'firstorder': amount
 });  
 </script>

<script>
  $('#tmp_button-66320').click(function(){
localStorage.setItem('vipboto1' , "129.00" );
});
  </script>

<script>
  $('#tmp_button-66321').click(function(){
   localStorage.setItem('vipboto1' , "129.00" );
  });
  </script>



 <script>
			var TIME_TO_SHOW_THINGS = 510; // in seconds
			var HIDDEN_CONTENT_ID = 'rght';
					var EMBED_CODE_ID = 'vidalytics_embed_7WyRJg9qfIALFtG_';
			var EMBED_CODE_RETURNING_KEY = EMBED_CODE_ID + '_returning'

			function checkVideoTime() {
				var embeds = (_vidalytics || {}).embeds || {};
				if (embeds[EMBED_CODE_ID]) {
					var player = embeds[EMBED_CODE_ID].player || {};
					if (player.getCurrentVideoTime) {
						var currentTime = player.getCurrentVideoTime();
						if (currentTime >= TIME_TO_SHOW_THINGS) {
							showHiddenItem();
							return;
						}
					}
				}
				setTimeout(checkVideoTime, 1000);
			}
			checkVideoTime();

			function showHiddenItem() {
					document.getElementById(HIDDEN_CONTENT_ID).style.display = 'block';
                           //$('#manframs').addClass('expand');
			}
		</script>


 <script>
			var TIME_TO_SHOW_THINGS1 = 510; // in seconds
          var HIDDEN_CONTENT_ID1 = 'rght';
		  	var HIDDEN_CONTENT_ID4 = 'headeer';
			var HIDDEN_CONTENT_ID5= 'mny';
			var EMBED_CODE_ID1 = '1qB1SF1NtpEnHbAa';
			var EMBED_CODE_RETURNING_KEY = EMBED_CODE_ID1 + '_returning'

			function checkVideoTime1() {
				var embeds = (_vidalytics || {}).embeds || {};
				if (embeds[EMBED_CODE_ID1]) {
					var player1 = embeds[EMBED_CODE_ID1].player || {};
					if (player1.getCurrentVideoTime) {
						var currentTime1 = player1.getCurrentVideoTime();
						if (currentTime1 >= TIME_TO_SHOW_THINGS1) {
							showHiddenItem1();
							return;
						}
					}
				}
				setTimeout(checkVideoTime1, 1000);
			}
			checkVideoTime1();

			function showHiddenItem1() {
                            document.getElementById(HIDDEN_CONTENT_ID1).style.display = 'block';
						 $('#manframs').addClass('expand');
			}
		</script>
  
<?php
# Just add this php code to create the buy button
# Shipping and everything after is not required, unless you want to change default values
# ButtonUpsale(NextUrl, ProductName, Sku, Price, Shipping, $Qty, $Subscription, $Monthly);
ButtonUpsale('rotate_funnel', $ProdName . ' (' . $QtyReg . '-' . $ProdType . ')', $Sku, $PriceReg, 1, 1, 0, 0);
?>

<script type="text/javascript">
    //show and hide pricing grid options
    jQuery('.widget-product-radio-standard').click(function(){
        jQuery(this).addClass('widget-product-radio-selected');
        jQuery(this).parent().prev('.widget-product-radio-wrapper').children('.widget-product-radio-autorefill').removeClass('widget-product-radio-selected');
        jQuery(this).parent().siblings('.widget-product-radio-wrapper .widget-product-radio-autorefill').removeClass('widget-product-radio-selected');
        jQuery(this).parent().parent().siblings('.widget-product-autorefill-wrapper').hide();
        jQuery(this).parent().parent().siblings('.widget-product-standard-wrapper').show();
        jQuery(this).parent().parent().siblings('.widget-product-modal-link').css('visibility', 'hidden');
    });
    jQuery('.widget-product-radio-autorefill').click(function(){
        jQuery(this).addClass('widget-product-radio-selected');
        jQuery(this).parent().next('.widget-product-radio-wrapper').children('.widget-product-radio-standard').removeClass('widget-product-radio-selected');
        jQuery(this).parent().parent().siblings('.widget-product-standard-wrapper').hide();
        jQuery(this).parent().parent().siblings('.widget-product-autorefill-wrapper').show();
        jQuery(this).parent().parent().siblings('.widget-product-modal-link').css('visibility', 'visible');
    });

    //mobile options
    jQuery('#mobile-offer-autoship').click(function() {
        jQuery('.mobile-order-option-standard, .mobile-offer-stdsave, .buy-standard').hide();
        jQuery('.mobile-order-option-autoship, .buy-autoship').show();
        <?php if($showGridSaveTotals && $SaveTotalReg == '') { ?>
        //reposition the qty 1 radio option because we have no third line
        jQuery('#mobile-one-container').addClass('mobile-qty-option-save-totals');
        <?php } ?>
    });
    jQuery('#mobile-offer-standard').click(function() {
        jQuery('.mobile-order-option-autoship, .buy-autoship').hide();
        jQuery('.mobile-order-option-standard, .buy-standard').show();
        jQuery('.mobile-offer-stdsave').css('display', 'inline-block');
        <?php if($showGridSaveTotals && $SaveTotalReg == '') { ?>
        //reposition the qty 1 radio option because we have no third line
        jQuery('#mobile-one-container').removeClass('mobile-qty-option-save-totals');
        <?php } ?>
    });
    jQuery('.mobile-qty-option, .mobile-qty-option-total-price').change(function() {
        jQuery('.mobile-order-option-qty').removeClass('mobile-option-active');
        jQuery(this).parent().addClass('mobile-option-active');
    });
    jQuery('.mobile-offer-ship-option').change(function() {
        jQuery('.mobile-order-option-ship').removeClass('mobile-option-active');
        jQuery(this).parent().addClass('mobile-option-active');
    });
    jQuery('.buymobile').click(function() {
        let orderQty = jQuery('input[name="mobile-quantity"]:checked').val();
        orderQty = parseInt(orderQty);
        let orderShip = jQuery('input[name="mobile-shipping"]:checked').val();
        if (orderShip == 1) {
            buySubscribe(orderQty);
        }
        else {
            buyStandard(orderQty);
        }
    });

    function buyStandard(amount) {
        let offerType = '<?=isset($OfferType) ? $OfferType : "upsell"?>';
        let skipEmailModal = <?=isset($skipEmailModal) ? $skipEmailModal : 1?>;
        switch(amount) {
            case <?=$QtyReg?>:
                // Regular count
                if(offerType == 'front') {
                    //FE Order
                    addItem('jsondata<?=$QtyReg?>', skipEmailModal);
                    if(!skipEmailModal) {
                        openModal('vsl_optin_ns.php')
                    }
                }
                else {
                    //Upsell Order
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyReg?>-<?=$ProdType?>)', '<?=$Sku?>', <?=$PriceReg?>, <?=$Shipping?>, <?=$QtyReg?>, 0, 0);
                }

                break;
            case <?=$QtyGood?>:
                // Good count
                if(offerType == 'front') {
                    //FE Order
                    addItem('jsondata<?=$QtyGood?>', skipEmailModal);
                    if(!skipEmailModal) {
                        openModal('vsl_optin_ns.php')
                    }
                }
                else {
                    //Upsell Order
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyGood?>-<?=$ProdType?>s)', '<?=$Sku?>', <?=$PriceGood?>, <?=$Shipping?>, <?=$QtyGood?>, 0, 0);
                }
                break;
            case <?=$QtyBest?>:
                // Best count
                if(offerType == 'front') {
                    //FE Order
                    addItem('jsondata<?=$QtyBest?>', skipEmailModal);
                    if(!skipEmailModal) {
                        openModal('vsl_optin_ns.php')
                    }
                }
                else {
                    //Upsell Order
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyBest?>-<?=$ProdType?>s)', '<?=$Sku?>', <?=$PriceBest?>, <?=$Shipping?>, <?=$QtyBest?>, 0, 0);
                }
                break;
        }
    }

    function buySubscribe(amount) {
        let offerType = '<?=isset($OfferType) ? $OfferType : "upsell"?>';
        let skipEmailModal = <?=isset($skipEmailModal) ? $skipEmailModal : 1?>;
        switch(amount) {
            case <?=$QtyReg?>:
                // Regular count, subscription
                if(offerType == 'front') {
                    //FE Order
                    addItem('jsondataAS<?=$QtyReg?>', skipEmailModal);
                    if(!skipEmailModal) {
                        openModal('vsl_optin_ns.php')
                    }
                }
                else {
                    //Upsell Order
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyReg?>-<?=$ProdType?>)', '<?=$Sku?>', <?=$PriceASReg?>, <?=$ShippingAS?>, <?=$QtyReg?>, <?=$SubReg?>, <?=$PriceASReg?>);
                }
                break;
            case <?=$QtyGood?>:
                // Good count, subscription
                if(offerType == 'front') {
                    //FE Order
                    addItem('jsondataAS<?=$QtyGood?>', skipEmailModal);
                    if(!skipEmailModal) {
                        openModal('vsl_optin_ns.php')
                    }
                }
                else {
                    //Upsell Order
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyGood?>-<?=$ProdType?>s)', '<?=$Sku?>', <?=$PriceASGood?>, <?=$ShippingAS?>, <?=$QtyGood?>, <?=$SubGood?>, <?=$PriceASGood?>);
                }
                break;
            case <?=$QtyBest?>:
                // Best count, subscription
                if(offerType == 'front') {
                    //FE Order
                    addItem('jsondataAS<?=$QtyBest?>', skipEmailModal);
                    if(!skipEmailModal) {
                        openModal('vsl_optin_ns.php')
                    }
                }
                else {
                    //Upsell Order
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyBest?>-<?=$ProdType?>s)', '<?=$Sku?>', <?=$PriceASBest?>, <?=$ShippingAS?>, <?=$QtyBest?>, <?=$SubBest?>, <?=$PriceASBest?>);
                }
                break;
        }
    }
</script>

