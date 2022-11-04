<?php
/*Clear Cart*/
unset($_SESSION['cart']);
unset($_SESSION['cartcount']);

$headingText = 'Month Supply';
$Sku = 'IGN+IGNPM-BUNDLE';
$ProdName = 'IGNITE AND IGNITE PM';
$ProdType = 'bottle';
$QtyBest = 1;
$QtyGood = 2;
$QtyReg = 1;
$ProdImgBest = CDN . '/images/10x-btl4.png';
$ProdImgGood = CDN . '/images/10x-btl2.png';
$ProdImgReg = CDN . '/images/6-Bottles.png';
$PriceASBest = '0';
$PriceASGood = '0';
$PriceASReg = '49.00';
$PriceBest = '0';
$PriceGood = '0';
$PriceReg = '49.00';
$SaveASBest = 0;
$SaveASGood = 0;
$SaveASReg = 0;
$SaveBest = 0;
$SaveGood = 0;
$SaveReg = 0;
$SubBest = 0;
$SubGood = 0;
$SubReg = 47;
$Shipping = 1;
$ShippingAS = 0;
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet" >
<style>
  @charset "utf-8";
@import url('https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap');
@import url("https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css");
@import url('https://fonts.googleapis.com/css2?family=Special+Elite&display=swap');
* {
	font-family: 'Roboto', sans-serif;
}

a {
    text-decoration: none;
}

a:hover {
	color: #f9eeee;
}

.logo img{
    width: 290px;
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
.video-sec p{
    display: none;
}

.video-sec .text-rightt {
	padding: 0 0 0 580px;
}

.hero-sec
{
background-color: rgb(96, 96, 96);
}
.sec-2
{
    background-color: rgb(242, 242, 242);
    padding-bottom: 90px;
}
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

.content-sec {
	font-weight: 400;
	outline: none;
    max-width: 100%;
    background-color: rgb(255, 255, 255);
	box-shadow: 0 1px 5px rgb(0 0 0 / 10%);
	padding: 50px;
    margin: 40px auto 0px;
    border-radius: 5px;
}
.content-sec p{
    font-size: 18px;
	font-weight: 400;
    color: rgb(0, 0, 0);
}
.content-sec h3{
    font-size: 28px;
    color: rgb(228, 59, 44);
    font-weight: 700;
    font-family: 'Special Elite', cursive!important;
}
.btn-cls
{
    color: rgb(255, 255, 255);
    font-weight: 600;
    background-color: rgb(1, 116, 199);
    font-size: 20px;
    box-shadow: inset 0 1px 0 rgb(255 255 255 / 20%);
    display: inline-block;
    width: 100%;
    padding: 10px;
    border: 1px solid rgba(0,0,0,0.2);
}
.btn-cls:hover {
    box-shadow: inset 0 2px 2px 0 rgb(255 255 255 / 22%), 0 233px 233px 0 rgb(255 255 255 / 12%) inset;
	    text-decoration: none;
}
.btn-cls .elButtonMain
{
    font-size: 20px;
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
    font-family: 'Special Elite', cursive!important;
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
  
    background-color: rgb(0, 0, 0)
}
.foot-list 
{
    margin: 0;
    padding: 0;
    list-style: none;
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
.mobss
{
    display: none;
}
	.igg-image
	{
		width:350px;
	}
	
	.benefits-box {
    width: 96%;
    box-shadow: 0 4px 7px #ccc;
    margin-bottom: 40px;
    float: right;
    margin-right: 1%;
}
	.benefits-box img {
    width: 100%;
}
	.benefits-box h3 {
    padding: 15px;
    margin: 0;
    font-size: 22px;
    color: #599039;
		text-align: center;
		    font-weight: bold;
}
	.benefits-box p {
    margin: 0;
    padding: 0 18px 18px;
    text-align: center;
    font-size: 18px;
}
	
	
	
@media screen and (max-width: 768px) {
.red-txt {
    color: rgb(255, 20, 0)!important;
    font-weight: 700!important;
    font-size: 16px!important;
    text-align: center!important;
}	
.deskt
{
    display: none;
}
.mobss
{
    display: block;
}
.title-area h1 {
    font-size: 22px;
  
    margin-bottom: 0;
}
.btn-cls .elButtonMain
{
    font-size: 15px;
}
.btn-cls .elButtonSub
{
    font-size: 10px;
}
.mainstepbox {
    display: block;
}

	
.title-area p {
    font-size: 18px;
}

.video-sec .text-rightt {
	padding: 0;
}
.video-sec iframe
{
    height: auto;
}
.content-sec {
    padding: 40px 20px;
}

}

.no-thanks-link
{
    padding: 0 20px;
}
	.vid-sec-pd
	{
		padding:0 225px;
	}
</style>

<?php if(!isset($_GET['nofade'])) { ?>
    <style>
        .salescopy .hideit		{ display:none}
    </style>
<?php } ?>


<?php /*require_once (ROOT . '/includes/page_template_parts/upsell-progress.php') */?>

<section class="hero-sec pt-3 pb-5">
<div class="container">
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
<h1>I Don't Want A Few Bucks Get In The<br>Way Of Your Success - So How<br>About Two Of Our Most Popular<br>M-Factor Supplements For The<br>Price Of One? </h1>
</div>
<div class="video-sec text-center">
<div class="text-rightt"><span class="red-txt" >Click To Turn On The Sound</span></div>

	<div class="deskt vid-sec-pd">
		<div id="vidalytics_embed_qdth1DmfMt4BLZAB" style="width: 100%; position:relative; padding-top: 56.25%;"></div>
<script type="text/javascript">
(function (v, i, d, a, l, y, t, c, s) {
    y='_'+d.toLowerCase();c=d+'L';if(!v[d]){v[d]={};}if(!v[c]){v[c]={};}if(!v[y]){v[y]={};}var vl='Loader',vli=v[y][vl],vsl=v[c][vl + 'Script'],vlf=v[c][vl + 'Loaded'],ve='Embed';
    if (!vsl){vsl=function(u,cb){
        if(t){cb();return;}s=i.createElement("script");s.type="text/javascript";s.async=1;s.src=u;
        if(s.readyState){s.onreadystatechange=function(){if(s.readyState==="loaded"||s.readyState=="complete"){s.onreadystatechange=null;vlf=1;cb();}};}else{s.onload=function(){vlf=1;cb();};}
        i.getElementsByTagName("head")[0].appendChild(s);
    };}
    vsl(l+'loader.min.js',function(){if(!vli){var vlc=v[c][vl];vli=new vlc();}vli.loadScript(l+'player.min.js',function(){var vec=v[d][ve];t=new vec();t.run(a);});});
})(window, document, 'Vidalytics', 'vidalytics_embed_qdth1DmfMt4BLZAB', 'https://quick.vidalytics.com/embeds/t4218U2g/qdth1DmfMt4BLZAB/');
</script>

	</div>
	<div class="mobss">
		<div id="N2Qvh9P6WqzZhUYT" style="width: 100%; position:relative; padding-top: 175%;"></div>
<script type="text/javascript">
    (function (v, i, d, a, l, y, t, c, s) {
        y='_'+d.toLowerCase();if(!v[y]){v[y]={}}if(!v[y].embeds){v[y].embeds={}}
        t=function(){if(v[d]&&v[d].Embed){var ve=v[d].Embed;c=new ve();c.run(a);c.loadCss();}else{setTimeout(t,1000)}};s=new XMLHttpRequest();s.open("GET",l+'?ac='+(new Date()).getTime(),true);
        s.onreadystatechange=function(){if(s.readyState==4){if((s.status==200||s.status==304)){var sd=JSON.parse(s.responseText);v[y].embeds[a]={type:"video",options: sd};t();}}};s.send();
    })(window, document, 'Vidalytics', 'N2Qvh9P6WqzZhUYT', 'https://quick.vidalytics.com/embeds/t4218U2g/N2Qvh9P6WqzZhUYT/player.settings.json');
</script>

	</div>

	
</div>
</div>
</div>
</div>
</section>

<section class="sec-2 pt-5">
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="title-info text-center">
                <h2>I'm Going To Give You The Chance To Try Two Of<br>Our Premium Formulas For The Price Of One!</h2>
            </div>
        </div>
    </div>
<div class="row justify-content-center">
<div class="col-md-9">
<div class="content-sec">
<p>Dear M-Factor Book Owner <br>
From: The laptop of DC Fawcett<br>
Re: Welcome to The M-Factor</p>
<p>It looks like you passed on the VIP Metabolic Bundle. </p>
<p>No worries, I understand. Maybe you just want to read the book first and better understand how everything works. And that’s totally ok.</p>
<p>Now before you download your book and all of the bonus materials, I did want to share something else with you.</p>
<p>As I mentioned previously, each formula I described works to optimize a specific hormone.</p>
<p>That being said, if losing weight is your primary focus, then I highly suggest you try both:</p>
	
	<div class="row mt-5">
		<div class="col-md-6">
						<div class="benefits-box">
							<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/2_2fa917c0-70a6-4fcd-973b-83bf01911ec8.png?v=1608205999">
							<h3>Carrie-Ann F </h3>
							<p>"Hands down the best product for nite time rest! <strong>I’m down with this product 8 pounds !!!</strong>
								This company is amazing !!! If you have been waiting for “ that product “ to get you going ,the wait is over !!!
								Order up and SEE results !!!<strong> I love all this company</strong> 👏 The customer services is fantastic! 
								<strong>The products actually WORK! </strong>Recommend 5 Stars ⭐️ plus !!"
							</p>
						</div>
						<div class="benefits-box">
							<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/3_b9cf252e-e53a-4d61-bdf9-2b8035380ece.png?v=1608206002">
							<h3> Teri H</h3>
							<p>"I have a long history of intermittent insomnia. This worsened after menopause and
								again after chemo. After trying ignite pm for 3 days, I had better sleep.
								My sleep scores improved greatly.<strong> I allowed myself  to run out and again my
								night sweats and troublesome sleep returned. I will not be without again.</strong>” </p>
						</div>
					</div>
		
		<div class="col-sm-6">
			<div class="benefits-box">
							<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/1_a9c3f0b2-6ce6-42c4-9369-bfecec027165.png?v=1608205999">
							<h3>Zania F</h3>
							<p>"This works! Loving this product. <strong> I’m already down 16lbs in three weeks </strong> , and I sleep soo much better at night , 
								and feel completely refreshed in the morning Shipping was super fast too"
							</p>
						</div>
			
						
						<div class="benefits-box box-paddign">
							<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/4_8b44bb18-f084-4963-89e8-c921fc9db9b2.png?v=1608206002">
							<h3>Linda W </h3>
							<p>
								“So glad I did it! You will be too.<strong> The naturopathy practitioner recommended the IGNITE PM </strong>and I had immediate improvement with sleep issues. I no longer take hours to fall Sleep. AND,
								in 3 weeks without dieting, I have a 3.5 pound weight loss. Both of the benefits are helping with my diabetes aic.”
							</p>
						</div>
					</div>
	</div>
	
<h3 class="mt-4 mb-4 text-center">IGNITE and IGNITE PM</h3>
	<div class="text-center">
<img src="/img/mf-ig-ig-pm.png" alt="ignite" class="img-fluid mt-0 mb-4 igg-image">
	</div>
	
<p>This daytime and nighttime stack is designed to accelerate your metabolism by optimizing the UCP1 protein causing an increase in brown fat and a thermogenic or heat-producing fat-burning response. </p>
<p>The nighttime formula helps you sleep longer and deeper and helps to regulate Growth Hormone and Cortisol. Two critical hormones for weight loss.</p>
<p>Right now, as an M-Factor book owner, you’re eligible for a special buy one get one free deal on IGNITE and IGNITE PM. </p>
<p>Just click the button below and grab both of these fat-burning formulas for the price of just one.</p>
<div class="btn-div mt-5">
    <a  class="btn-cls text-center" href="javascript:;" onclick="buySubscribe(<?=$QtyReg?>)">
        <div>
        <span class="elButtonMain">Yes, please add this to my order</span><br>
        <span class="elButtonSub">Clicking this will add $49 to your order</span>
    </div>
    </a>
	 <div class="text-center mt-2">
        <a href="https://funnels.liferenu.com/news/681/mfct-igt-nds1-v1" class="no-thanks-link">No thanks, I'm not interested in making my M-Factor journey easier</a>
    </div>
<div class="text-center pt-5">
<h3>72% Off The Retail Price</h3>
</div>
<div class="pt-4">
<p>Not only that, but you won’t even pay full price for the 1st bottle.</p>
<p>Remember, each bottle retails for $89 Each, so…</p>
<p>Instead of $178, you’ll pay just $49 for both.</p>
<p>That’s just $24.50 per bottle. That's a 72% Discount. </p>	
	
	
	<div class="row mt-5">
		<div class="col-md-6">
						<div class="benefits-box">
							<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/2_2fa917c0-70a6-4fcd-973b-83bf01911ec8.png?v=1608205999">
							<h3>Carrie-Ann F </h3>
							<p>"Hands down the best product for nite time rest! <strong>I’m down with this product 8 pounds !!!</strong>
								This company is amazing !!! If you have been waiting for “ that product “ to get you going ,the wait is over !!!
								Order up and SEE results !!!<strong> I love all this company</strong> 👏 The customer services is fantastic! 
								<strong>The products actually WORK! </strong>Recommend 5 Stars ⭐️ plus !!"
							</p>
						</div>
						<div class="benefits-box">
							<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/3_b9cf252e-e53a-4d61-bdf9-2b8035380ece.png?v=1608206002">
							<h3> Teri H</h3>
							<p>"I have a long history of intermittent insomnia. This worsened after menopause and
								again after chemo. After trying ignite pm for 3 days, I had better sleep.
								My sleep scores improved greatly.<strong> I allowed myself  to run out and again my
								night sweats and troublesome sleep returned. I will not be without again.</strong>” </p>
						</div>
					</div>
		
		<div class="col-sm-6">
			<div class="benefits-box">
							<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/1_a9c3f0b2-6ce6-42c4-9369-bfecec027165.png?v=1608205999">
							<h3>Zania F</h3>
							<p>"This works! Loving this product. <strong> I’m already down 16lbs in three weeks </strong> , and I sleep soo much better at night , 
								and feel completely refreshed in the morning Shipping was super fast too"
							</p>
						</div>
			
						
						<div class="benefits-box box-paddign">
							<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/4_8b44bb18-f084-4963-89e8-c921fc9db9b2.png?v=1608206002">
							<h3>Linda W </h3>
							<p>
								“So glad I did it! You will be too.<strong> The naturopathy practitioner recommended the IGNITE PM </strong>and I had immediate improvement with sleep issues. I no longer take hours to fall Sleep. AND,
								in 3 weeks without dieting, I have a 3.5 pound weight loss. Both of the benefits are helping with my diabetes aic.”
							</p>
						</div>
					</div>
	</div>
	
	
</div>
</div>
<div class="red-text text-center">
<p>And you’re still protected by our 60-day money-back guarantee.</p>
</div>
<div class="yellow-box mt-2">
    <div class="row align-items-center">
   <div class="col-md-3">
    <img src="/img/m-fact-guarantee.webp" alt="" class="img-fluid">
   </div>
   <div class="col-md-9">
    <p class="pb-3">So take advantage of this deal while you still can. </p>
    <p class="pb-3">Two of our most popular fat-burning supplements for the price of one. </p>
   <p class="pb-3">Click the button below now, and I’ll see you on the other side.</p>
</div>
   </div>
</div>

</div>

<div class="container">
    <div class="row">
        <div class="col-md-12 p-0">
            <div class="btn-div-btm mt-4">
                <a  class="btn-cls text-center" href="javascript:;" onclick="buySubscribe(<?=$QtyReg?>)">
                    <div>
                    <span class="elButtonMain">Yes, please add this to my order</span><br>
                    <span class="elButtonSub">Clicking this will add $49 to your order</span>
                </div>
                </a>
               <div class="text-center mt-2">
        <a href="https://funnels.liferenu.com/news/681/mfct-igt-nds1-v1" class="no-thanks-link">No thanks, I'm not interested in making my M-Factor journey easier</a>
    </div>
            </div>
        </div>
    </div>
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
                    <p class="copyright mt-4">All rights reserved</p>
                </div>
            </div>
        </div>
    </footer>
  
    <!---------------- //SECTION : 2----------------->

<script>
    localStorage.removeItem('otodown');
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

</script>

<script>
 window.dataLayer = window.dataLayer || [];
 window.dataLayer.push({
 'event': 'mfmLCoreOffer',
 'firstorder': amount
 });  
 </script>

<script>
  $('#tmp_button-66320').click(function(){
localStorage.setItem('tzoto1' , "147.00" );
});
  </script>

<script>
  $('#button-92757').click(function(){
localStorage.setItem('tzoto1' , "147.00" );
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

