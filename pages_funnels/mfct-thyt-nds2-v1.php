<?php
/*Clear Cart*/
unset($_SESSION['cart']);
unset($_SESSION['cartcount']);

$headingText = 'Month Supply';
$Sku = 'THRYOZINE-FREE-TRIAL';
$ProdName = 'THRYOZINE FREE TRIAL';
$ProdType = 'bottle';
$QtyBest = 1;
$QtyGood = 2;
$QtyReg = 1;
$ProdImgBest = CDN . '/images/10x-btl4.png';
$ProdImgGood = CDN . '/images/10x-btl2.png';
$ProdImgReg = CDN . '/images/6-Bottles.png';
$PriceASBest = '0';
$PriceASGood = '0';
$PriceASReg = '0.00';
$PriceBest = '0';
$PriceGood = '0';
$PriceReg = '0.00';
$SaveASBest = 0;
$SaveASGood = 0;
$SaveASReg = 0;
$SaveBest = 0;
$SaveGood = 0;
$SaveReg = 0;
$SubBest = 0;
$SubGood = 0;
$SubReg = 22;
$Shipping = 0;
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
a:focus
	{
    color: snow;
    text-decoration: none;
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
.highlgt-txt
	{
		color: rgb(0 161 34);
        text-decoration: underline;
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
    padding: 50px;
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
.igg-image {
    width: 250px;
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

.btn-div-btm.mt-4 h2 {
    font-size: 50px;
    text-align: center;
}

.btn-div-btm.mt-4 h3 {
    font-size: 42px;
    padding: 20px 80px;
    text-align: center;
}

.btn-div-btm.mt-4 h4 {
    text-align: center;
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


.btn-div-btm.mt-4 h2 {
    font-size: 43px;
}

.btn-div-btm.mt-4 h3 {
    font-size: 26px;
    text-align: center;
    padding: 0;
    margin-top: 21px;
    margin-bottom: 21px;
}

.mobss
{
    display: block;
}
	
	.btn-div-btm
	{
		padding:25px;
	}
.btn-cls .elButtonMain {
    font-size: 15px;
   
}
	
.title-area h1 {
    font-size: 20px;
 
    margin-bottom: 0;
}
	
.mainstepbox {
    display: block;
}
	
.title-area p {
    font-size: 18px;
}
.video-sec iframe
{
    height: auto;
}
.content-sec {
    padding: 40px 20px;

}

.video-sec .text-rightt {
	padding: 0;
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
<h1>Try Our Best Selling Thyroid<br>Optimizer For Free...</h1>
</div>
<div class="video-sec text-center">
<div class="text-rightt"><span class="red-txt" >Click To Turn On The Sound</span></div>
	
	<div class="deskt vid-sec-pd">
	<div id="vidalytics_embed_hSFE47N1HRGw89of" style="width: 100%; position:relative; padding-top: 56.25%;"></div>
<script type="text/javascript">
(function (v, i, d, a, l, y, t, c, s) {
    y='_'+d.toLowerCase();c=d+'L';if(!v[d]){v[d]={};}if(!v[c]){v[c]={};}if(!v[y]){v[y]={};}var vl='Loader',vli=v[y][vl],vsl=v[c][vl + 'Script'],vlf=v[c][vl + 'Loaded'],ve='Embed';
    if (!vsl){vsl=function(u,cb){
        if(t){cb();return;}s=i.createElement("script");s.type="text/javascript";s.async=1;s.src=u;
        if(s.readyState){s.onreadystatechange=function(){if(s.readyState==="loaded"||s.readyState=="complete"){s.onreadystatechange=null;vlf=1;cb();}};}else{s.onload=function(){vlf=1;cb();};}
        i.getElementsByTagName("head")[0].appendChild(s);
    };}
    vsl(l+'loader.min.js',function(){if(!vli){var vlc=v[c][vl];vli=new vlc();}vli.loadScript(l+'player.min.js',function(){var vec=v[d][ve];t=new vec();t.run(a);});});
})(window, document, 'Vidalytics', 'vidalytics_embed_hSFE47N1HRGw89of', 'https://quick.vidalytics.com/embeds/t4218U2g/hSFE47N1HRGw89of/');
</script>


	</div>
	<div class="mobss">
		<div id="LrHf0hFJJ6EwMy7s" style="width: 100%; position:relative; padding-top: 175%;"></div>
<script type="text/javascript">
    (function (v, i, d, a, l, y, t, c, s) {
        y='_'+d.toLowerCase();if(!v[y]){v[y]={}}if(!v[y].embeds){v[y].embeds={}}
        t=function(){if(v[d]&&v[d].Embed){var ve=v[d].Embed;c=new ve();c.run(a);c.loadCss();}else{setTimeout(t,1000)}};s=new XMLHttpRequest();s.open("GET",l+'?ac='+(new Date()).getTime(),true);
        s.onreadystatechange=function(){if(s.readyState==4){if((s.status==200||s.status==304)){var sd=JSON.parse(s.responseText);v[y].embeds[a]={type:"video",options: sd};t();}}};s.send();
    })(window, document, 'Vidalytics', 'LrHf0hFJJ6EwMy7s', 'https://quick.vidalytics.com/embeds/t4218U2g/LrHf0hFJJ6EwMy7s/player.settings.json');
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
                <h2>Here's Your Chance To Boost Your Metabolism By<br>Optimizing Your Metabolism For Free...</h2>
            </div>
        </div>
    </div>
<div class="row justify-content-center">
<div class="col-md-9">
<div class="content-sec">
<p>Dear M-Factor Book Owner <br>
From: The laptop of DC Fawcett <br>
Re: Welcome to The M-Factor</p>

<p>It looks like you’re dead set on reading the M-Factor book before making any more decisions. </p>
<p>I can’t say I blame you, you’ve probably been burnt before, and it’s all good. I know that once you crack open the M-Factor book, you will be amazed at what you find.</p>
<p>You’re also going to be excited to get started.</p>
<p>Now, as I mentioned before, the M-Factor corresponds to specific hormones necessary to take a slow metabolism and turn it into a metabolism on rocket fuel. It’s so cool.</p>
<p>Anyway…before I let you go, there is one last thing I’d like to offer you, and it’s my way of saying thank you for buying the M-Factor I really think it will help you start the whole M-Factor process on the right foot. You see, all of the hormones are important when it comes to maximizing your metabolism. </p>
<p>But Thyroid hormones are probably some of the most important.</p>
<h3 class="mt-4 mb-4 text-center">The Captain Of Your Metabolism</h3>
<p>A healthy thyroid gland is like the captain of your metabolism and helps to steer the ship. Without healthy thyroid function, it’s pretty much impossible to lose weight. </p>
<p>You’re also tired all the time because the thyroid hormones are the part of your metabolism responsible for energy production. When they aren’t working correctly, you feel tired and sluggish and gain weight.</p>
<p>So today, I want to offer you the ability to test drive THYROZINE, our best-selling thyroid supplement, absolutely free.</p>
<p>Optimizing your thyroid function is one of the best ways to jump-start your weight loss.</p>
<p>And nothing does it better than THYROZINE.</p>
	 <h2>REGULAR PRICE: $89.00 </h3>
			    <h2>Today’s Special: <span class="highlgt-txt"> 1st Bottle 100% Free </span> Then Only <span class="highlgt-txt">$49/mo plus $4.95 S&H </span> </h3>
			    <h2>(You cancel anytime no questions asked.) </h2>
	
	<div class="text-center">
<img src="/img/Single-Bottle-thyt-nds2.png" alt="ignite" class="img-fluid mt-4  igg-image">
	</div>
<div class="btn-div mt-5">
    <a  class="btn-cls text-center" href="javascript:;" onclick="buySubscribe(<?=$QtyReg?>)" id="tmp_button-66320">
        <div>
        <span class="elButtonMain">Yes, I Want in on the THYROZINE Free Trial</span><br>
        <span class="elButtonSub">Clicking this will add $0.00 to your order</span>
    </div>
    </a>
	 <div class="text-center mt-2">
        <a href="https://funnels.liferenu.com/news/681/mfct-oc-v1" class="no-thanks-link">No thanks, I'm not interested in making my M-Factor journey easier</a>
    </div>
<div class=" pt-5">
<h3 class="text-center">You'll Save On Thyrozine Month After Month</h3>
<p class="text-left">After the trial period, every month, we’ll send you a new bottle of THYROZINE so you can continue to keep your metabolism revved up without any interruption. The monthly subscription is just $49 plus $0.00 shipping and handling.</p>

	<div class="row mt-5">
		<div class="col-md-6">
						<div class="benefits-box">
							<img src="/img/testi-doona.png">
							<h3>Donna I </h3>
							<p>"I love the LIFE RENU Thyrozine it's help curb my appetite and <strong> I've lost 8 pounds so far</strong> using it.
								Love y'all's products! My new favorite is Thyrozine it's help me shed  inches and pounds" 
							</p>
						</div>
			<div class="benefits-box box-paddign">
							<img src="/img/testi-lisa.png">
							<h3>Lisa T</h3>
							<p>
								“<strong>I am now on the 3rd bottle and have lost 15 pounds</strong>. I do exercise and follow a diet. In 2018, my doctor did some blood work and found a high level of thyroid antibodies.
								My weight was steadily going up. I am so excited to be losing weight.”
							</p>
						</div>
						
					</div>
		
		<div class="col-sm-6">
			<div class="benefits-box">
							<img src="/img/testi-jana.png">
							<h3> Jana M</h3>
							<p><strong> "Seriously. This Company!!!</strong> I've become a real skeptic, but I still try things. I originally tried Female Factor and loved it. 
								I finally decided to try their Thyrozine and I cannot say enough good things about it.
								The extra pounds are melting away.
								<br><strong>A week into this, my mood began to change and I was myself again</strong>. Obviously their ingredient blend is spot on to support my thyroid medication. 
								I'm only close to a month into it and I just LOVE IT."
							</p>
						</div>
			<div class="benefits-box">
							<img src="/img/testi-Meredith.png">
							<h3> Meredith S</h3>
							<p>
"Loving this!!! I added it to my morning routine with Female Factor and I feel it already making a difference towards my fitness goals, <strong> I’m leaner now at 44 then in my early 30s</strong> 
								. Thank you Life Renu for creating such amazing products! Love this company and there products!"  </p>
						</div>
						
						
					</div>
	</div>
	
	
	
	</div>
</div>
<div class="red-text text-center">
<p>60-day money-back guarantee.</p>
</div>
<div class="yellow-box mt-2">
    <div class="row align-items-center">
   <div class="col-md-3">
    <img src="/img/m-fact-guarantee.webp" alt="" class="img-fluid">
   </div>
   <div class="col-md-9">
	   <p>If you’re not happy with THYROZINE for any reason, simply email us or call us to cancel your subscription within 14 days from today, and your subscription and charges will be canceled immediately. </p>


<p class="pt-2">Just click the button below, and our warehouse will send your FREE trial bottle of THYROZINE immediately. See you on the next page.</p>
</div>
   </div>
</div>

</div>

<div class="container">
    <div class="row">
        <div class="col-md-12 p-0">
            <div class="btn-div-btm mt-4">
		     <h2>REGULAR PRICE: $89.00 </h3>
			    <h3>Today’s Special: <span class="highlgt-txt"> 1st Bottle 100% Free </span> Then Only $49/mo plus $4.95 S&H </h3>
			    <h4>(You cancel anytime no questions asked.) </h4>
		    <div class="text-center">
			   

<img src="/img/Single-Bottle-thyt-nds2.png" alt="ignite" class="img-fluid mt-3 mb-4  igg-image">
	</div>
                <a  class="btn-cls text-center" href="javascript:;" onclick="buySubscribe(<?=$QtyReg?>)" id="tmp_button-66321">
                    <div>
                   <span class="elButtonMain">Yes, I Want in on the THYROZINE Free Trial</span><br>
                   <span class="elButtonSub">Clicking this will add $0.00 to your order</span>
                </div>
                </a>
               <div class="text-center mt-2">
        <a href="https://funnels.liferenu.com/news/681/mfct-oc-v1" class="no-thanks-link">No thanks, I'm not interested in making my M-Factor journey easier</a>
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
  
<!---------------- ***** START - CONVERSION TRACKING SCRIPT ***** ----------------->

<script>
  $('#tmp_button-66320').click(function(){
localStorage.setItem('tznds2' , "0.00" );
});
  </script>

<script>
  $('#tmp_button-66321').click(function(){
localStorage.setItem('tznds2' , "0.00" );
});
  </script>

<!---------------- ***** END - CONVERSION TRACKING SCRIPT ***** ----------------->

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

