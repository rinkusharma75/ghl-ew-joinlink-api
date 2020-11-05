<?php
/*Clear Cart*/

$OfferType = 'front';
$skipEmailModal = 1;
$headingText = 'Month Supply';
$Sku = 'FATLOSSSTACK';
$ProdName = 'FATLOSSSTACK';
$ProdType = 'bottle';
$QtyBest = 4;
$QtyGood = 2;
$QtyReg = 1;
$ProdImgBest = CDN . '/images/10x-btl4.png';
$ProdImgGood = CDN . '/images/10x-btl2.png';
$ProdImgReg = 'https://images.clickfunnels.com/b6/54628dd5944196a6308726f378dc69/image-1.png';
$PriceASBest = '44.96';
$PriceASGood = '53.96';
$PriceASReg = '62.96';
$PriceBest = '49.95';
$PriceGood = '59.95';
$PriceReg = '67.00';
$SaveASBest = 36;
$SaveASGood = 23;
$SaveASReg = 10;
$SaveBest = 29;
$SaveGood = 14;
$SaveReg = 0;
$SubBest = 30;
$SubGood = 29;
$SubReg = 2;
$Shipping = 0;
$ShippingAS = 0;

$productnamesAS1=array($ProdName . ' (' . $QtyReg . '-' . $ProdType . ', Autoship)');
$skuAS1=array($Sku);
$priceAS1=array($PriceASReg);
$qtyAS1=array($QtyReg);
$shippingAS1=array($ShippingAS);
$subscriptionAS1=array($SubReg);
$monthlyAS1=array($PriceASReg);
?>
	<link href='https://fonts.googleapis.com/css?family=Oswald' rel='stylesheet'>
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
		.section-oto {
    background: url(https://images.clickfunnels.com/a8/3a816816d246b9872df568c6efc8e1/video_bg.png);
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
 
    padding-bottom: 80px;
    outline: none;
    background-color: rgb(244, 244, 244);
}
.ignite {
    color: #6cc654;
    font-size: 28px;
    font-family: Oswald;
    font-weight: 700;
    margin-bottom: 25px;
    margin-top: 25px;
}
.when-you {
    color: #4c4c4b;
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 18px;
}
.weight {
    color: rgb(215, 19, 138);
    font-size: 36px;
    font-family: Oswald;
    font-weight: 700;
    margin-bottom: 25px;
	margin-top:20px;
}
.you-save img {
    width: 54%;
}
.specail-time.clearfix {
    text-align: center;
    padding: 24px;
}
.get-dis {
    color: rgb(215, 19, 138);
    font-size: 40px;
    font-family: Oswald;
    font-weight: 700;
}
.regularly {
    text-align: center;
    font-size: 36px;
    color: rgb(109, 109, 109);
    font-family: Oswald;
    font-weight: 700;
    text-decoration: line-through;
}
.today {
    text-align: center;
    font-size: 46px;
    color: rgb(228, 59, 44);
    font-family: Oswald;
    font-weight: 700;
}
.get-days {
    text-align: center;
    font-size: 22px;
    font-weight: 600;
    padding: 0 0 25px;
}
.vedio-watch {
   
    margin: 0px;
    outline: none;
    width: 100%;
}

.click-play p {
    font-size: 32px;
    color: #fff;
    text-align: center;
    font-family:  'Lato', sans-serif;
    font-weight: 600;
}

footer {
    background-color: #000000;
    padding: 35px 18px 30px;
	margin:0;
	border:0;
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
    color: #fff;
    text-align: center;
    font-family:  'Lato', sans-serif;
    font-style: italic;
    font-weight: 300;
}
.specail-time {
    border: 10px solid #5cae2799;
    background-color: #fff;
    padding: 0 0 4% 0;
}
.bottle-for img {
    width: 80%;
}
.specail-off {
    width: 100%;
    background:rgb(92, 174, 39);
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
    width: 54%;
}

.my-carts a {
    font-weight: 600;
    background:rgb(92, 174, 39);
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
    width: 90%;
    margin: 0 auto;
}

.my-carts a:hover {
    box-shadow: inset 0 2px 2px 0 rgba(255,255,255,0.22), 0 233px 233px 0 rgba(255,255,255,0.12) inset;
    transform: translateY(-10px);
}

.three-get p {
    color: #5cae2799;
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
.ignite {
    color: #6cc654;
    font-size: 28px;
    font-family: Oswald;
    font-weight: 700;
    margin-bottom: 25px;
    margin-top: 25px;
}
.when-you {
    color: #4c4c4b;
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 18px;
}
.get-dis {
    color: rgb(215, 19, 138);
    font-size: 40px;
    font-family: Oswald;
    font-weight: 700;
}
.regularly {
    text-align: center;
    font-size: 36px;
    color: rgb(109, 109, 109);
    font-family: Oswald;
    font-weight: 700;
    text-decoration: line-through;
}
.today {
    text-align: center;
    font-size: 46px;
    color: rgb(228, 59, 44);
    font-family: Oswald;
    font-weight: 700;
}
.get-days {
    text-align: center;
    font-size: 22px;
    font-weight: 600;
    padding: 0 0 25px;
}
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
       		        
        <div class="viedo-offer clearfix">
            <div class="col-sm-12" id="manframs">
                <div class="man-video clearfix">
<div id="vidalytics_embed_iTZHYuRoOUyC1unr" style="width: 100%; position:relative; padding-top: 56.25%;"></div>
<script type="text/javascript">
(function (v, i, d, a, l, y, t, c, s) {
    y='_'+d.toLowerCase();c=d+'L';if(!v[d]){v[d]={};}if(!v[c]){v[c]={};}if(!v[y]){v[y]={};}var vl='Loader',vli=v[y][vl],vsl=v[c][vl + 'Script'],vlf=v[c][vl + 'Loaded'],ve='Embed';
    if (!vsl){vsl=function(u,cb){
        if(t){cb();return;}s=i.createElement("script");s.type="text/javascript";s.async=1;s.src=u;
        if(s.readyState){s.onreadystatechange=function(){if(s.readyState==="loaded"||s.readyState=="complete"){s.onreadystatechange=null;vlf=1;cb();}};}else{s.onload=function(){vlf=1;cb();};}
        i.getElementsByTagName("head")[0].appendChild(s);
    };}
    vsl(l+'loader.min.js',function(){if(!vli){var vlc=v[c][vl];vli=new vlc();}vli.loadScript(l+'player.min.js',function(){var vec=v[d][ve];t=new vec();t.run(a);});});
})(window, document, 'Vidalytics', 'vidalytics_embed_iTZHYuRoOUyC1unr', 'https://quick.vidalytics.com/embeds/t4218U2g/iTZHYuRoOUyC1unr/');
</script>


                </div>
				
				
				<div class="mob">

<div id="vidalytics_embed_u0fmpWm80KpGeJix" style="width: 100%; position:relative; padding-top: 175%;"></div>
<script type="text/javascript">
    (function (v, i, d, a, l, y, t, c, s) {
        y='_'+d.toLowerCase();if(!v[y]){v[y]={}}if(!v[y].embeds){v[y].embeds={}}
        t=function(){if(v[d]&&v[d].Embed){var ve=v[d].Embed;c=new ve();c.run(a);c.loadCss();}else{setTimeout(t,1000)}};s=new XMLHttpRequest();s.open("GET",l+'?ac='+(new Date()).getTime(),true);
        s.onreadystatechange=function(){if(s.readyState==4){if((s.status==200||s.status==304)){var sd=JSON.parse(s.responseText);v[y].embeds[a]={type:"video",options: sd};t();}}};s.send();
    })(window, document, 'Vidalytics', 'vidalytics_embed_u0fmpWm80KpGeJix', 'https://quick.vidalytics.com/embeds/t4218U2g/u0fmpWm80KpGeJix/player.settings.json');
</script>




</div>				
            </div>
          
            
            <div class="col-sm-5 downsell" id="rght">
                    <div class="specail-time clearfix">
                    <div class="specail-off">
                        <p>SPECIAL ONE TIME OFFER</p>
                    </div>
					<div class="weight">WEIGHT LOSS STACK </div>
          <div class="you-save">
                        <img src="https://images.clickfunnels.com/a6/c9011a8f4a4778bb73053cfa42b76e/IGNITE-PM-BOTTLE-.png">
                    </div>
					<div class="ignite">IGNITE and IGNITE PM</div>
					<div class="when-you">When you enroll in our monthly convenience program </div>
					<div class="get-dis">GET 50 % Discount</div>
					<div class="regularly">Regularly: $138.00</div>
					<div class="today">TODAY ONLY: $69/mo</div>
					<div class="get-days">Get your monthly supply of weight loss stack in every 30 days </div>
                    <div class="my-carts">
										<a href="javascript:;" onclick="orderProcessUpsale(<?=$QtyReg?>)">  YES! add to My order for $69/mo  </a>
											
                    </div>
                  
                    <div class="donts-need">
                        <a href="https://funnels.liferenu.com/news/559/fs-ds">No I don't Need this!</a>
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
  $(document).ready(function(){

setTimeout(function(){
 $('#manframs').addClass('expand');
  },30000); 
 
  setTimeout(function(){
	  document.getElementById("rght").style.display = "block"; 
	 }, 30000); 
});
  </script>
  
<?php
# Just add this php code to create the buy button
# Shipping and everything after is not required, unless you want to change default values
# ButtonUpsale(NextUrl, ProductName, Sku, Price, Shipping, $Qty, $Subscription, $Monthly);
ButtonUpsale('rotate_funnel', $ProdName . ' (' . $QtyReg . '-' . $ProdType . ')', $Sku, $PriceReg, 1, 1, 0, 0);
?>
