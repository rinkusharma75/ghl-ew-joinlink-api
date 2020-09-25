<?php
/*Clear Cart*/
unset($_SESSION['cart']);
unset($_SESSION['cartcount']);

$headingText = 'Month Supply';
$Sku = 'THYROZINE';
$ProdName = 'THYROZINE 6 Bottle';
$ProdType = 'bottle';
$QtyBest = 4;
$QtyGood = 2;
$QtyReg = 6;
$ProdImgBest = CDN . '/images/10x-btl4.png';
$ProdImgGood = CDN . '/images/10x-btl2.png';
$ProdImgReg = CDN . '/images/6-Bottles.png';
$PriceASBest = '44.96';
$PriceASGood = '53.96';
$PriceASReg = '24.50';
$PriceBest = '49.95';
$PriceGood = '59.95';
$PriceReg = '24.50';
$SaveASBest = 36;
$SaveASGood = 23;
$SaveASReg = 10;
$SaveBest = 29;
$SaveGood = 14;
$SaveReg = 0;
$SubBest = 30;
$SubGood = 29;
$SubReg = 28;
$Shipping = 1;
$ShippingAS = 0;
?>

	<style>
	  .header-oto {
    background-color: rgb(0, 0, 0);
    padding-top: 30px;
    padding-bottom: 25px;
}
.stop-text p b {
    color: rgb(237, 56, 51);
}
.oto-icons {
    text-align: center;
    margin-bottom: 40px;
} 
.oto-icons {
    width: 100%;
}
.stop-text{
    width: 100%;
}
.back-button {
    width: 100%;
}
p {
    font-family: 'Lato', sans-serif;
}
 .stop-text p {
   font-family: 'Oswald', sans-serif;
    font-size: 50px;
    color: #fff;
    text-align: center;
     margin-bottom: 0;
}   
.stop-text p i {
    color: rgb(237, 56, 51);
}
.back-button p {
    font-size: 30px;
    color: #fff;
    text-align: center;
}

.section-oto {
    padding-top: 40px;
    padding-bottom: 80px;
    outline: none;
    background-color: rgb(244, 244, 244);
}

.vedio-watch {
    padding: 34px;
    margin: 0px;
    outline: none;
    background-color: rgb(255, 255, 255);
    width: 100%;
}

.click-play p {
    font-size: 32px;
    color: #484848;
    text-align: center;
    font-family:  'Lato', sans-serif;
    font-weight: 600;
}

footer {
    background-color: #000000;
    padding: 35px 18px 30px;
}
.footer-logo {
    text-align: center;
    margin-bottom: 23px;
    width: 100%;
}
.copyright {
    font-size: 92%;
    width: 100%;
}
.terms-list {
    text-align: center;
    width: 100%;
}
.up-on p {
    font-size: 17px;
    color: #484848;
    text-align: center;
    font-family:  'Lato', sans-serif;
    font-style: italic;
    font-weight: 300;
}
.specail-time {
    border: 10px solid #E6118E;
    background-color: #fff;
    padding: 0 0 4% 0;
}
.bottle-for img {
    width: 96%;
}
.specail-off {
    width: 100%;
    background:#E6118E;
    margin: 0 auto;
    padding: 3px 0px;
}

.specail-off p {
    text-align: center;
    color: rgb(255, 255, 255);
    font-size: 30px;
    font-family: 'Oswald', sans-serif;
    font-weight: 600;
    margin-bottom: 0;
}

.bottle-for {
    text-align: center;
    margin-top: 30px;
}

.you-save {
    text-align: center;
    margin-top: 20px;
    margin-bottom: 30px;
}

.you-save img {
    width: 92%;
}

.my-carts a {
    font-weight: 600;
    background:linear-gradient(74.29deg, #E6118E 5.84%, rgba(245, 55, 167, 0.82) 50.9%, rgba(230, 17, 142, 0.85) 95.96%);
    font-size: 24px;
    text-align: center;
    display: block;
    color: rgb(255, 255, 255);
    border: 1px solid rgba(0,0,0,0.2);
    box-shadow: inset 0 1px 0 rgba(255,255,255,0.2);
    padding: 10px 0px;
    font-family:  'Lato', sans-serif;
    text-decoration: none;
    border-radius: 6px;
}


.my-carts {
    width: 70%;
    margin: 0 auto;
}

.my-carts a:hover {
    box-shadow: inset 0 2px 2px 0 rgba(255,255,255,0.22), 0 233px 233px 0 rgba(255,255,255,0.12) inset;
    transform: translateY(-10px);
}

.three-get p {
    color: #E6118E;
    font-size: 32px;
    font-family: 'Oswald', sans-serif;
    font-weight: 500;
    text-align: center;
    margin-top: 20px;
    margin-bottom: 0;
}
.three-get1 p {
    text-align: center;
    font-size: 24px;
    color: rgba(47, 47, 47, 0.88);
    font-family:  'Lato', sans-serif !important;
    font-weight: 600;
}
.timelines {
    border-color: rgb(191, 191, 191);
    border-top-width: 1px;
    border-top-style: solid;
    width: 90%;
    margin: 0 auto;
}

.retail-price p {
    text-align: center;
    font-size: 18px;
    font-style: italic;
    font-family: 'Lato', sans-serif;
    margin-top: 5px;
}

.regulard p {
    text-align: center;
    font-size: 36px;
    font-family: 'Oswald', sans-serif;
    color: #6d6d6d;
    text-decoration: line-through;
    margin-bottom: 0;
}

.today-only p {
    text-align: center;
    font-size: 46px;
    font-family: 'Oswald', sans-serif;
    color: rgb(228, 59, 44);
    font-weight: 700;
}

.will-naver p {
    font-family:  'Lato', sans-serif;
    text-align: center;
    font-style: italic;
    font-size: 22px;
    font-weight: 400;
}

.leav-whens p {
    font-family:  'Lato', sans-serif;
    text-align: center;
    font-style: italic;
    font-size: 16px;
    font-weight: 400;
}

.ask-moneys p {
    font-family:  'Lato', sans-serif;
    text-align: center;
    font-style: italic;
    font-size: 17px;
    font-weight: 700;
    margin-bottom: 15px;
}

.copyright p {
    font-size: 17px;
    text-align: center;
    color: #ffff;
}
.terms-list {
    text-align: center;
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
.choice-so p {
    font-family:  'Lato', sans-serif;
    text-align: center;
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 15px;
}
.man-video img {
    width: 100%;
}
.donts-need a {
    color: rgb(54,108,204);
    font-family: 'Open Sans', sans-serif;
    font-size: 18px;
}
.viedo-offer {
    margin-top: 50px;
}
.donts-need {
    text-align: center;
    margin-top: 15px;
}
.col-sm-6.downsell {
    float: right;
}
.expand {
    width: 50%;
    transition: all 0.5s ease;
}
div#manframs {
    margin-bottom: 30px;
}
.my-carts img {
    width: 39%;
    margin-top: 15px;
}
.donts-need img {
    width: 28%;
    margin-top: 15px;
}
.my-carts img {
    width: 39%;
    margin-top: 15px;
}
.my-carts {
    text-align: center;
}
.donts-need {
    text-align: center;
}
#rght{display:none;}

.man-video{display:block;}
.mob{display:none;}
.deskt{
display:block;
}
.mobss{
display:none;
}
@media only screen and (min-width: 320px) and (max-width: 940px) {
.deskt{
display:none;
}
.mobss{
display:block;
}
  .expand {
    width: 100%;
}  
.man-video{display:none;}
.mob{display:block;}
.header-oto {
    padding-left: 15px;
    padding-right: 15px;
}
.stop-text p {
    font-size: 26px;
    }
  .back-button p {
    font-size: 15px;
    margin-top: 10px;
}  
.click-play p {
    font-size: 19px;
    padding-left: 15px;
    padding-right: 15px;
}    
.click-play p br{
   display: none;
}     
 .up-on p {
    font-weight: 400;
    padding-left: 15px;
    padding-right: 15px;
}   
.viedo-offer {
    margin-top: 30px;
}
 .man-video {
    margin-bottom: 40px;
}   
.specail-off {
    width: 100%;
}    
 .specail-off p {
    font-size: 25px;
}   


.you-save img {
    width: 100%;
}    
.my-carts {
    width: 90%;
}    
.my-carts a {
    font-size: 16px;
}    
 .three-get1 p {
    font-size: 21px;
    font-weight: 700;
    margin-top: 10px;
}   
.three-get p {
    font-size: 35px;
    font-weight: 700;
}    
 .retail-price p {
    font-size: 16px;
}   
.regulard p {
    font-size: 16px;
}    
.today-only p {
    font-size: 39px;
}    
 .will-naver p {
    font-size: 14px;
}   
.will-naver p br{
   display: none;
}
.ask-moneys p {
    font-size: 15px;
}    
    .vedio-watch {
    padding: 0;
}
    
}
</style>
<?php if(!isset($_GET['nofade'])) { ?>
    <style>
        .salescopy .hideit		{ display:none}
    </style>
<?php } ?>

<style>
    .widget-product-image-reg {
        width: 88px;
    }
    .widget-product-image-good {
        width: 177px;
    }
</style>

<?php /*require_once (ROOT . '/includes/page_template_parts/upsell-progress.php') */?>

    <div class="header-oto">
        <div class="container">
            <div class="row">
                    <div class="oto-icons">
                        <img src="https://www.liferenu.co/hosted/images/83/235ec981c04aacb61ba1ceb821cd77/step2.png">
                    </div>
             
                    <div class="stop-text">
                        <p><i class="fa fa-hand-paper-o" aria-hidden="true"></i> <b>STOP!</b> YOUR ORDER IS NOT COMPLETE !</p>
                    </div>
                    <div class="back-button">
                        <p>**Do Not Hit the Back Button Or Exit This Page or<br>You Could Be Double Charged**</p>
                    </div>
              
            </div>
        </div>
    </div>

<div class="section-oto clearfix">
<div class="container">
    <div class="row">
            <div class="vedio-watch">
       			<div class="deskt">
        <div class="click-play">
            <p>Click Play To Watch Video Then Follow <br>the Instructions On The Right Side of the Video</p>
        </div>
        <div class="up-on">
            <p>(Instructions Will Pop Up On the Right Side of the Video When Complete)</p>
        </div>
		</div>
		<div class="mobss">
        <div class="click-play">
            <p>Click Play To Watch Video Then Follow <br>the Instructions Under of the Video</p>
        </div>
        <div class="up-on">
            <p>(Instructions Will Pop Up Under of the Video When Complete)</p>
        </div>
		</div>
        
        <div class="viedo-offer clearfix">
            <div class="col-sm-12" id="manframs">
                <div class="man-video clearfix">
  <div id="vidalytics_embed_yNCdqJ5uUG87p7Rc" style="width: 100%; position:relative; padding-top: 56.25%;"></div>
<script type="text/javascript">
(function (v, i, d, a, l, y, t, c, s) {
    y='_'+d.toLowerCase();c=d+'L';if(!v[d]){v[d]={};}if(!v[c]){v[c]={};}if(!v[y]){v[y]={};}var vl='Loader',vli=v[y][vl],vsl=v[c][vl + 'Script'],vlf=v[c][vl + 'Loaded'],ve='Embed';
    if (!vsl){vsl=function(u,cb){
        if(t){cb();return;}s=i.createElement("script");s.type="text/javascript";s.async=1;s.src=u;
        if(s.readyState){s.onreadystatechange=function(){if(s.readyState==="loaded"||s.readyState=="complete"){s.onreadystatechange=null;vlf=1;cb();}};}else{s.onload=function(){vlf=1;cb();};}
        i.getElementsByTagName("head")[0].appendChild(s);
    };}
    vsl(l+'loader.min.js',function(){if(!vli){var vlc=v[c][vl];vli=new vlc();}vli.loadScript(l+'player.min.js',function(){var vec=v[d][ve];t=new vec();t.run(a);});});
})(window, document, 'Vidalytics', 'vidalytics_embed_yNCdqJ5uUG87p7Rc', 'https://quick.vidalytics.com/embeds/t4218U2g/yNCdqJ5uUG87p7Rc/');
</script>


                </div>
				
				
				<div class="mob">

<div id="vidalytics_embed_C9vsao7GYTILBUxQ" style="width: 100%; position:relative; padding-top: 175%;"></div>
<script type="text/javascript">
    (function (v, i, d, a, l, y, t, c, s) {
        y='_'+d.toLowerCase();if(!v[y]){v[y]={}}if(!v[y].embeds){v[y].embeds={}}
        t=function(){if(v[d]&&v[d].Embed){var ve=v[d].Embed;c=new ve();c.run(a);c.loadCss();}else{setTimeout(t,1000)}};s=new XMLHttpRequest();s.open("GET",l+'?ac='+(new Date()).getTime(),true);
        s.onreadystatechange=function(){if(s.readyState==4){if((s.status==200||s.status==304)){var sd=JSON.parse(s.responseText);v[y].embeds[a]={type:"video",options: sd};t();}}};s.send();
    })(window, document, 'Vidalytics', 'vidalytics_embed_C9vsao7GYTILBUxQ', 'https://quick.vidalytics.com/embeds/t4218U2g/C9vsao7GYTILBUxQ/player.settings.json');
</script>




</div>				
            </div>
          
            
            <div class="col-sm-6 downsell" id="rght">
                    <div class="specail-time clearfix">
                    <div class="specail-off">
                        <p>SPECIAL ONE TIME OFFER</p>
                    </div>
                    <div class="bottle-for">
                        <img src="/images/OTO1-CTA-b.svg">
                    </div>
                    <div class="you-save">
                        <img src="/images/6-Bottles2.png">
                    </div>
                    <div class="my-carts">
										<a id="button-92757" href="javascript:;" onclick="buySubscribe(<?=$QtyReg?>)"> Yes, Add To My Cart Now </a>
											<img src="https://funnels.liferenu.com/images/grnt.png">
                    </div>
                    <div class="three-get">
                        <p>GET 3 BOTTLES FREE</p>
                    </div>
                    <div class="three-get1">
                        <p>Buy 3, Get 3 Free Special One Time Offer</p>
                    </div>
                    <div class="timelines"></div>
                    <div class="retail-price">
                        <p>(72% Off the Retail Price of $89 Each!)</p>
                    </div>
                    <div class="regulard">
                        <p>Regularly: $534.00</p>
                    </div>
                    <div class="today-only">
                        <p>TODAY ONLY: $147</p>
                    </div>
                    <div class="will-naver">
                        <p>You Will Never See This Offer Anywhere Other<br> Than This Page, Right Now!</p>
                    </div>
                    <div class="leav-whens">
                        <p>When You Leave This Page, <br>This Deal is Expired! </p>
                    </div>
                    <div class="ask-moneys">
                        <p>This Offer Is Covered by Our 60 Day No Questions Asked Money Back Guarantee. If It’s Not For You For Any Reason, Simply <br>Email or Call Us for a Full Refund</p>
                    </div>
                    <div class="choice-so">
                        <p>So the choice is yours...</p>
                    </div>
                    <div class="my-carts">
                       
										<a id="tmp_button-66320" href="javascript:;" onclick="buySubscribe(<?=$QtyReg?>)"> Yes, Add To My Cart Now </a>
											
                    </div>
                    <div class="donts-need">
                        <a href="https://funnels.liferenu.com/news/547/tz-vid-ds-3b-v1">No I don't Need this!</a>
						<br/>
						<img src="https://funnels.liferenu.com/images/grnt.png">
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</div>
</div>
<footer>
			<div class="container">
				<div class="row">
					<div class="footer-logo">
						<img src="https://funnels.liferenu.com/images/footerlogo.png">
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
 'event': 'TZORDERFORM',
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
			var TIME_TO_SHOW_THINGS = 420; // in seconds
			var HIDDEN_CONTENT_ID = 'rght';
					var EMBED_CODE_ID = 'vidalytics_embed_yNCdqJ5uUG87p7Rc';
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
                           $('#manframs').addClass('expand');
			}
		</script>


 <script>
			var TIME_TO_SHOW_THINGS1 = 420; // in seconds
          var HIDDEN_CONTENT_ID1 = 'rght';
		  	var HIDDEN_CONTENT_ID4 = 'headeer';
			var HIDDEN_CONTENT_ID5= 'mny';
			var EMBED_CODE_ID1 = 'vidalytics_embed_C9vsao7GYTILBUxQ';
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
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyReg?>-<?=$ProdType?>, )', '<?=$Sku?>', <?=$PriceASReg?>, <?=$ShippingAS?>, <?=$QtyReg?>, <?=$SubReg?>, <?=$PriceASReg?>);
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
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyBest?>-<?=$ProdType?>s, Autoship)', '<?=$Sku?>', <?=$PriceASBest?>, <?=$ShippingAS?>, <?=$QtyBest?>, <?=$SubBest?>, <?=$PriceASBest?>);
                }
                break;
        }
    }
</script>

<div class="hytPlayerWrapOuter"> <div class="hytPlayerWrap"> <iframe id="fancybox_vgl-frame" name="fancybox_vgl-frame1600867325257" hspace="0" scrolling="auto" src="https://www.youtube.com/embed/YhD3R9CA4MU?rel=0&amp;enablejsapi=1" allowfullscreen="" frameborder="0"></iframe> </div></div>



<script>"use strict"; document.addEventListener('DOMContentLoaded', function(){if (window.hideYTActivated) return; let onYouTubeIframeAPIReadyCallbacks=[]; for (let playerWrap of document.querySelectorAll(".hytPlayerWrap")){let playerFrame=playerWrap.querySelector("iframe"); let tag=document.createElement('script'); tag.src="https://www.youtube.com/iframe_api"; let firstScriptTag=document.getElementsByTagName('script')[0]; firstScriptTag.parentNode.insertBefore(tag, firstScriptTag); let onPlayerStateChange=function(event){if (event.data==YT.PlayerState.ENDED){playerWrap.classList.add("ended");}else if (event.data==YT.PlayerState.PAUSED){playerWrap.classList.add("paused");}else if (event.data==YT.PlayerState.PLAYING){playerWrap.classList.remove("ended"); playerWrap.classList.remove("paused");}}; let player; onYouTubeIframeAPIReadyCallbacks.push(function(){player=new YT.Player(playerFrame,{events:{'onStateChange': onPlayerStateChange}});}); playerWrap.addEventListener("click", function(){let playerState=player.getPlayerState(); if (playerState==YT.PlayerState.ENDED){player.seekTo(0);}else if (playerState==YT.PlayerState.PAUSED){player.playVideo();}});}window.onYouTubeIframeAPIReady=function(){for (let callback of onYouTubeIframeAPIReadyCallbacks){callback();}}; window.hideYTActivated=true;});</script> 


<?php
/*Clear Cart*/
unset($_SESSION['cart']);
unset($_SESSION['cartcount']);

$headingText = 'Month Supply';
$Sku = 'THYROZINE';
$ProdName = 'THYROZINE 6 Bottle';
$ProdType = 'bottle';
$QtyBest = 4;
$QtyGood = 2;
$QtyReg = 6;
$ProdImgBest = CDN . '/images/10x-btl4.png';
$ProdImgGood = CDN . '/images/10x-btl2.png';
$ProdImgReg = CDN . '/images/6-Bottles.png';
$PriceASBest = '44.96';
$PriceASGood = '53.96';
$PriceASReg = '24.50';
$PriceBest = '49.95';
$PriceGood = '59.95';
$PriceReg = '24.50';
$SaveASBest = 36;
$SaveASGood = 23;
$SaveASReg = 10;
$SaveBest = 29;
$SaveGood = 14;
$SaveReg = 0;
$SubBest = 30;
$SubGood = 29;
$SubReg = 28;
$Shipping = 1;
$ShippingAS = 0;
?>

	<style>
	  .header-oto {
    background-color: rgb(0, 0, 0);
    padding-top: 30px;
    padding-bottom: 25px;
}
.stop-text p b {
    color: rgb(237, 56, 51);
}
.oto-icons {
    text-align: center;
    margin-bottom: 40px;
} 
.oto-icons {
    width: 100%;
}
.stop-text{
    width: 100%;
}
.back-button {
    width: 100%;
}
p {
    font-family: 'Lato', sans-serif;
}
 .stop-text p {
   font-family: 'Oswald', sans-serif;
    font-size: 50px;
    color: #fff;
    text-align: center;
     margin-bottom: 0;
}   
.stop-text p i {
    color: rgb(237, 56, 51);
}
.back-button p {
    font-size: 30px;
    color: #fff;
    text-align: center;
}

.section-oto {
    padding-top: 40px;
    padding-bottom: 80px;
    outline: none;
    background-color: rgb(244, 244, 244);
}

.vedio-watch {
    padding: 34px;
    margin: 0px;
    outline: none;
    background-color: rgb(255, 255, 255);
    width: 100%;
}

.click-play p {
    font-size: 32px;
    color: #484848;
    text-align: center;
    font-family:  'Lato', sans-serif;
    font-weight: 600;
}

footer {
    background-color: #000000;
    padding: 35px 18px 30px;
}
.footer-logo {
    text-align: center;
    margin-bottom: 23px;
    width: 100%;
}
.copyright {
    font-size: 92%;
    width: 100%;
}
.terms-list {
    text-align: center;
    width: 100%;
}
.up-on p {
    font-size: 17px;
    color: #484848;
    text-align: center;
    font-family:  'Lato', sans-serif;
    font-style: italic;
    font-weight: 300;
}
.specail-time {
    border: 10px solid #E6118E;
    background-color: #fff;
    padding: 0 0 4% 0;
}
.bottle-for img {
    width: 96%;
}
.specail-off {
    width: 100%;
    background:#E6118E;
    margin: 0 auto;
    padding: 3px 0px;
}

.specail-off p {
    text-align: center;
    color: rgb(255, 255, 255);
    font-size: 30px;
    font-family: 'Oswald', sans-serif;
    font-weight: 600;
    margin-bottom: 0;
}

.bottle-for {
    text-align: center;
    margin-top: 30px;
}

.you-save {
    text-align: center;
    margin-top: 20px;
    margin-bottom: 30px;
}

.you-save img {
    width: 92%;
}

.my-carts a {
    font-weight: 600;
    background:linear-gradient(74.29deg, #E6118E 5.84%, rgba(245, 55, 167, 0.82) 50.9%, rgba(230, 17, 142, 0.85) 95.96%);
    font-size: 24px;
    text-align: center;
    display: block;
    color: rgb(255, 255, 255);
    border: 1px solid rgba(0,0,0,0.2);
    box-shadow: inset 0 1px 0 rgba(255,255,255,0.2);
    padding: 10px 0px;
    font-family:  'Lato', sans-serif;
    text-decoration: none;
    border-radius: 6px;
}


.my-carts {
    width: 70%;
    margin: 0 auto;
}

.my-carts a:hover {
    box-shadow: inset 0 2px 2px 0 rgba(255,255,255,0.22), 0 233px 233px 0 rgba(255,255,255,0.12) inset;
    transform: translateY(-10px);
}

.three-get p {
    color: #E6118E;
    font-size: 32px;
    font-family: 'Oswald', sans-serif;
    font-weight: 500;
    text-align: center;
    margin-top: 20px;
    margin-bottom: 0;
}
.three-get1 p {
    text-align: center;
    font-size: 24px;
    color: rgba(47, 47, 47, 0.88);
    font-family:  'Lato', sans-serif !important;
    font-weight: 600;
}
.timelines {
    border-color: rgb(191, 191, 191);
    border-top-width: 1px;
    border-top-style: solid;
    width: 90%;
    margin: 0 auto;
}

.retail-price p {
    text-align: center;
    font-size: 18px;
    font-style: italic;
    font-family: 'Lato', sans-serif;
    margin-top: 5px;
}

.regulard p {
    text-align: center;
    font-size: 36px;
    font-family: 'Oswald', sans-serif;
    color: #6d6d6d;
    text-decoration: line-through;
    margin-bottom: 0;
}

.today-only p {
    text-align: center;
    font-size: 46px;
    font-family: 'Oswald', sans-serif;
    color: rgb(228, 59, 44);
    font-weight: 700;
}

.will-naver p {
    font-family:  'Lato', sans-serif;
    text-align: center;
    font-style: italic;
    font-size: 22px;
    font-weight: 400;
}

.leav-whens p {
    font-family:  'Lato', sans-serif;
    text-align: center;
    font-style: italic;
    font-size: 16px;
    font-weight: 400;
}

.ask-moneys p {
    font-family:  'Lato', sans-serif;
    text-align: center;
    font-style: italic;
    font-size: 17px;
    font-weight: 700;
    margin-bottom: 15px;
}

.copyright p {
    font-size: 17px;
    text-align: center;
    color: #ffff;
}
.terms-list {
    text-align: center;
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
.choice-so p {
    font-family:  'Lato', sans-serif;
    text-align: center;
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 15px;
}
.man-video img {
    width: 100%;
}
.donts-need a {
    color: rgb(54,108,204);
    font-family: 'Open Sans', sans-serif;
    font-size: 18px;
}
.viedo-offer {
    margin-top: 50px;
}
.donts-need {
    text-align: center;
    margin-top: 15px;
}
.col-sm-6.downsell {
    float: right;
}
.expand {
    width: 50%;
    transition: all 0.5s ease;
}
div#manframs {
    margin-bottom: 30px;
}
.my-carts img {
    width: 39%;
    margin-top: 15px;
}
.donts-need img {
    width: 28%;
    margin-top: 15px;
}
.my-carts img {
    width: 39%;
    margin-top: 15px;
}
.my-carts {
    text-align: center;
}
.donts-need {
    text-align: center;
}
#rght{display:none;}

.man-video{display:block;}
.mob{display:none;}
.deskt{
display:block;
}
.mobss{
display:none;
}
@media only screen and (min-width: 320px) and (max-width: 940px) {
.deskt{
display:none;
}
.mobss{
display:block;
}
  .expand {
    width: 100%;
}  
.man-video{display:none;}
.mob{display:block;}
.header-oto {
    padding-left: 15px;
    padding-right: 15px;
}
.stop-text p {
    font-size: 26px;
    }
  .back-button p {
    font-size: 15px;
    margin-top: 10px;
}  
.click-play p {
    font-size: 19px;
    padding-left: 15px;
    padding-right: 15px;
}    
.click-play p br{
   display: none;
}     
 .up-on p {
    font-weight: 400;
    padding-left: 15px;
    padding-right: 15px;
}   
.viedo-offer {
    margin-top: 30px;
}
 .man-video {
    margin-bottom: 40px;
}   
.specail-off {
    width: 100%;
}    
 .specail-off p {
    font-size: 25px;
}   


.you-save img {
    width: 100%;
}    
.my-carts {
    width: 90%;
}    
.my-carts a {
    font-size: 16px;
}    
 .three-get1 p {
    font-size: 21px;
    font-weight: 700;
    margin-top: 10px;
}   
.three-get p {
    font-size: 35px;
    font-weight: 700;
}    
 .retail-price p {
    font-size: 16px;
}   
.regulard p {
    font-size: 16px;
}    
.today-only p {
    font-size: 39px;
}    
 .will-naver p {
    font-size: 14px;
}   
.will-naver p br{
   display: none;
}
.ask-moneys p {
    font-size: 15px;
}    
    .vedio-watch {
    padding: 0;
}
    
}
</style>
<?php if(!isset($_GET['nofade'])) { ?>
    <style>
        .salescopy .hideit		{ display:none}
    </style>
<?php } ?>

<style>
    .widget-product-image-reg {
        width: 88px;
    }
    .widget-product-image-good {
        width: 177px;
    }
</style>

<?php /*require_once (ROOT . '/includes/page_template_parts/upsell-progress.php') */?>

    <div class="header-oto">
        <div class="container">
            <div class="row">
                    <div class="oto-icons">
                        <img src="https://www.liferenu.co/hosted/images/83/235ec981c04aacb61ba1ceb821cd77/step2.png">
                    </div>
             
                    <div class="stop-text">
                        <p><i class="fa fa-hand-paper-o" aria-hidden="true"></i> <b>STOP!</b> YOUR ORDER IS NOT COMPLETE !</p>
                    </div>
                    <div class="back-button">
                        <p>**Do Not Hit the Back Button Or Exit This Page or<br>You Could Be Double Charged**</p>
                    </div>
              
            </div>
        </div>
    </div>

<div class="section-oto clearfix">
<div class="container">
    <div class="row">
            <div class="vedio-watch">
       			<div class="deskt">
        <div class="click-play">
            <p>Click Play To Watch Video Then Follow <br>the Instructions On The Right Side of the Video</p>
        </div>
        <div class="up-on">
            <p>(Instructions Will Pop Up On the Right Side of the Video When Complete)</p>
        </div>
		</div>
		<div class="mobss">
        <div class="click-play">
            <p>Click Play To Watch Video Then Follow <br>the Instructions Under of the Video</p>
        </div>
        <div class="up-on">
            <p>(Instructions Will Pop Up Under of the Video When Complete)</p>
        </div>
		</div>
        
        <div class="viedo-offer clearfix">
            <div class="col-sm-12" id="manframs">
                <div class="man-video clearfix">
  <div id="vidalytics_embed_yNCdqJ5uUG87p7Rc" style="width: 100%; position:relative; padding-top: 56.25%;"></div>
<script type="text/javascript">
(function (v, i, d, a, l, y, t, c, s) {
    y='_'+d.toLowerCase();c=d+'L';if(!v[d]){v[d]={};}if(!v[c]){v[c]={};}if(!v[y]){v[y]={};}var vl='Loader',vli=v[y][vl],vsl=v[c][vl + 'Script'],vlf=v[c][vl + 'Loaded'],ve='Embed';
    if (!vsl){vsl=function(u,cb){
        if(t){cb();return;}s=i.createElement("script");s.type="text/javascript";s.async=1;s.src=u;
        if(s.readyState){s.onreadystatechange=function(){if(s.readyState==="loaded"||s.readyState=="complete"){s.onreadystatechange=null;vlf=1;cb();}};}else{s.onload=function(){vlf=1;cb();};}
        i.getElementsByTagName("head")[0].appendChild(s);
    };}
    vsl(l+'loader.min.js',function(){if(!vli){var vlc=v[c][vl];vli=new vlc();}vli.loadScript(l+'player.min.js',function(){var vec=v[d][ve];t=new vec();t.run(a);});});
})(window, document, 'Vidalytics', 'vidalytics_embed_yNCdqJ5uUG87p7Rc', 'https://quick.vidalytics.com/embeds/t4218U2g/yNCdqJ5uUG87p7Rc/');
</script>


                </div>
				
				
				<div class="mob">

<div id="vidalytics_embed_C9vsao7GYTILBUxQ" style="width: 100%; position:relative; padding-top: 175%;"></div>
<script type="text/javascript">
    (function (v, i, d, a, l, y, t, c, s) {
        y='_'+d.toLowerCase();if(!v[y]){v[y]={}}if(!v[y].embeds){v[y].embeds={}}
        t=function(){if(v[d]&&v[d].Embed){var ve=v[d].Embed;c=new ve();c.run(a);c.loadCss();}else{setTimeout(t,1000)}};s=new XMLHttpRequest();s.open("GET",l+'?ac='+(new Date()).getTime(),true);
        s.onreadystatechange=function(){if(s.readyState==4){if((s.status==200||s.status==304)){var sd=JSON.parse(s.responseText);v[y].embeds[a]={type:"video",options: sd};t();}}};s.send();
    })(window, document, 'Vidalytics', 'vidalytics_embed_C9vsao7GYTILBUxQ', 'https://quick.vidalytics.com/embeds/t4218U2g/C9vsao7GYTILBUxQ/player.settings.json');
</script>




</div>				
            </div>
          
            
            <div class="col-sm-6 downsell" id="rght">
                    <div class="specail-time clearfix">
                    <div class="specail-off">
                        <p>SPECIAL ONE TIME OFFER</p>
                    </div>
                    <div class="bottle-for">
                        <img src="/images/OTO1-CTA-b.svg">
                    </div>
                    <div class="you-save">
                        <img src="/images/6-Bottles2.png">
                    </div>
                    <div class="my-carts">
										<a id="button-92757" href="javascript:;" onclick="buySubscribe(<?=$QtyReg?>)"> Yes, Add To My Cart Now </a>
											<img src="https://funnels.liferenu.com/images/grnt.png">
                    </div>
                    <div class="three-get">
                        <p>GET 3 BOTTLES FREE</p>
                    </div>
                    <div class="three-get1">
                        <p>Buy 3, Get 3 Free Special One Time Offer</p>
                    </div>
                    <div class="timelines"></div>
                    <div class="retail-price">
                        <p>(72% Off the Retail Price of $89 Each!)</p>
                    </div>
                    <div class="regulard">
                        <p>Regularly: $534.00</p>
                    </div>
                    <div class="today-only">
                        <p>TODAY ONLY: $147</p>
                    </div>
                    <div class="will-naver">
                        <p>You Will Never See This Offer Anywhere Other<br> Than This Page, Right Now!</p>
                    </div>
                    <div class="leav-whens">
                        <p>When You Leave This Page, <br>This Deal is Expired! </p>
                    </div>
                    <div class="ask-moneys">
                        <p>This Offer Is Covered by Our 60 Day No Questions Asked Money Back Guarantee. If It’s Not For You For Any Reason, Simply <br>Email or Call Us for a Full Refund</p>
                    </div>
                    <div class="choice-so">
                        <p>So the choice is yours...</p>
                    </div>
                    <div class="my-carts">
                       
										<a id="tmp_button-66320" href="javascript:;" onclick="buySubscribe(<?=$QtyReg?>)"> Yes, Add To My Cart Now </a>
											
                    </div>
                    <div class="donts-need">
                        <a href="https://funnels.liferenu.com/news/547/tz-vid-ds-3b-v1">No I don't Need this!</a>
						<br/>
						<img src="https://funnels.liferenu.com/images/grnt.png">
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</div>
</div>
<footer>
			<div class="container">
				<div class="row">
					<div class="footer-logo">
						<img src="https://funnels.liferenu.com/images/footerlogo.png">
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
 'event': 'TZORDERFORM',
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
			var TIME_TO_SHOW_THINGS = 420; // in seconds
			var HIDDEN_CONTENT_ID = 'rght';
					var EMBED_CODE_ID = 'vidalytics_embed_yNCdqJ5uUG87p7Rc';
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
                           $('#manframs').addClass('expand');
			}
		</script>


 <script>
			var TIME_TO_SHOW_THINGS1 = 420; // in seconds
          var HIDDEN_CONTENT_ID1 = 'rght';
		  	var HIDDEN_CONTENT_ID4 = 'headeer';
			var HIDDEN_CONTENT_ID5= 'mny';
			var EMBED_CODE_ID1 = 'vidalytics_embed_C9vsao7GYTILBUxQ';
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
