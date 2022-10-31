<?php
/*Clear Cart*/
unset($_SESSION['cart']);
unset($_SESSION['cartcount']);

$headingText = 'Month Supply';
$Sku = 'PROLEAN-ChocolatePeanutButter';
$Sku1 = 'PROLEAN-Chocolate';
$Sku2 = 'PROLEAN-FruityCereal';
$Sku3 = 'PROLEAN-Vanilla';
$ProdName = 'Chocolate Peanut Butter';
$ProdName1 = 'Double Chocolate';
$ProdName2 = 'Fruity Cereal';
$ProdName3 = 'Vanilla';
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
$SubReg = 17;
$SubReg1 = 16;
$SubReg2 = 18;
$SubReg3 = 19;
$Shipping = 1;
$ShippingAS = 4.95;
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
	text-decoration:none;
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
	
	/*--------------dropdown css start here-------------*/
	.err-msg {
    color: white;
    font-family: montserrat;
    font-size: 17px;
    background: rgb(204, 0, 0);
    padding: 5px;
    box-shadow: 1px 1px 6px 1px grey;
    width: 230px;
    margin: auto;
    text-align: center;
    margin-bottom: 18px;
}
	.err-msgg {
    color: white;
    font-family: montserrat;
    font-size: 17px;
    background: rgb(204, 0, 0);
    padding: 5px;
    box-shadow: 1px 1px 6px 1px grey;
    width: 230px;
    margin: auto;
    text-align: center;
    margin-bottom: 18px;
}

.err-message {
    background-color: red;
}
    .err {
    border: 4px solid red;
    border-radius: 9px;
}

    .main-btn a {
    color: white;
    padding: 20px;
    font-family: montserrat;
    font-size: 16px;
    text-decoration: none;
}

    .select-block {
          width: 450px;
    margin: auto;
    position: relative;
    margin-bottom: 20px;
    }
    .select-list-cls {
      width: 100%;
      height: 50px;
      font-size: 100%;
      font-weight: bold;
      cursor: pointer;
      border-radius: 0;
      background-color: #191919;
      border: none;
      font-size:14px;
      border-radius: 4px;
      color: white;
      appearance: none;
      padding: 8px 38px 10px 18px;
      -webkit-appearance: none;
      -moz-appearance: none;
      transition: color 0.3s ease, background-color 0.3s ease, border-bottom-color 0.3s ease;
	    outline:none;
    }
    /* For IE <= 11 */
    select::-ms-expand {
      display: none;
    }
    .selectIcon {
      top: 7px;
      right: 15px;
      width: 30px;
      height: 36px;
      padding-left: 5px;
      pointer-events: none;
      position: absolute;
      transition: background-color 0.3s ease, border-color 0.3s ease;
    }
    .selectIcon svg.icon {
      transition: fill 0.3s ease;
      fill: white;
    }
     .select-list-cls:hover,
     .select-list-cls:focus {
      color: #fff;
      background-color: #000;
    }
    
	
	.product-image-div
	{
	    text-align: center;
		   
	}
	.product-image-div img
	{
	   
		    width: 350px;
	}
	
	.flaour-dropd
	{
		display: flex;
    align-items: center;
    background: #191919;
    color: #d5d5d5;
    font-size: 1.1rem;
    position: relative;
    font-weight: 900;
    text-transform: uppercase;
    justify-content: center;
    margin-bottom: 20px;
    user-select: none;
    padding-left: 15px;
	}
	
	.flaour-dropd::before {
    content: "";
    position: absolute;
    left: 0;
    top: 0;
    width: 0;
    height: 0;
    border-top: 2.5rem solid transparent;
    border-bottom: 2.5rem solid transparent;
    border-left: 1rem solid #fff;
}
	
	.flaour-dropd::after {
    content: "";
    position: absolute;
    right: 0;
    top: 0;
    width: 0;
    height: 0;
    border-top: 2.5rem solid transparent;
    border-bottom: 2.5rem solid transparent;
    border-right: 1rem solid #fff;
}
	.dd-label
	{
	font-size: 20px;
    width: 370px;
    padding-left: 18px;
    margin: 0;
	}
	.dd-arrow-icon
	{
position: absolute;
right: -220px;
top: -100px;
	}
	
	.dd-arrow-icon img
	{
		width:65%;
	}
	
	/*--------------dropdown css end here-------------*/
	
@media screen and (max-width: 768px) {
.red-txt {
    color: rgb(255, 20, 0)!important;
    font-weight: 700!important;
    font-size: 16px!important;
    text-align: center!important;
}	
	
.title-area h1 {
    font-size: 22px;
  
    margin-bottom: 0;

}
	
	.dd-arrow-icon
	{
		display:none;
	}
	.select-block
	{
		width: 100%;
	}
	.dd-label {
    font-size: 14px;
		width: auto;
	}
	
	
.deskt
{
    display: none;
}
.mobss
{
    display: block;
}
.video-sec iframe
{
    height: auto;
}
.content-sec {
    padding: 40px 20px;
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
<h1>Try Our Premium Protein For Free... </h1>
</div>
<div class="video-sec text-center">
<div class="text-rightt"><span class="red-txt" >Click To Turn On The Sound</span></div>
	
	<div class="deskt vid-sec-pd">
		<div id="vidalytics_embed_rSrdYYOhAQhcM4qa" style="width: 100%; position:relative; padding-top: 56.25%;"></div>
<script type="text/javascript">
(function (v, i, d, a, l, y, t, c, s) {
    y='_'+d.toLowerCase();c=d+'L';if(!v[d]){v[d]={};}if(!v[c]){v[c]={};}if(!v[y]){v[y]={};}var vl='Loader',vli=v[y][vl],vsl=v[c][vl + 'Script'],vlf=v[c][vl + 'Loaded'],ve='Embed';
    if (!vsl){vsl=function(u,cb){
        if(t){cb();return;}s=i.createElement("script");s.type="text/javascript";s.async=1;s.src=u;
        if(s.readyState){s.onreadystatechange=function(){if(s.readyState==="loaded"||s.readyState=="complete"){s.onreadystatechange=null;vlf=1;cb();}};}else{s.onload=function(){vlf=1;cb();};}
        i.getElementsByTagName("head")[0].appendChild(s);
    };}
    vsl(l+'loader.min.js',function(){if(!vli){var vlc=v[c][vl];vli=new vlc();}vli.loadScript(l+'player.min.js',function(){var vec=v[d][ve];t=new vec();t.run(a);});});
})(window, document, 'Vidalytics', 'vidalytics_embed_rSrdYYOhAQhcM4qa', 'https://quick.vidalytics.com/embeds/t4218U2g/rSrdYYOhAQhcM4qa/');
</script>

	</div>
	<div class="mobss">
		<div id="X8I1fbE0CRzP4CLt" style="width: 100%; position:relative; padding-top: 175%;"></div>
<script type="text/javascript">
    (function (v, i, d, a, l, y, t, c, s) {
        y='_'+d.toLowerCase();if(!v[y]){v[y]={}}if(!v[y].embeds){v[y].embeds={}}
        t=function(){if(v[d]&&v[d].Embed){var ve=v[d].Embed;c=new ve();c.run(a);c.loadCss();}else{setTimeout(t,1000)}};s=new XMLHttpRequest();s.open("GET",l+'?ac='+(new Date()).getTime(),true);
        s.onreadystatechange=function(){if(s.readyState==4){if((s.status==200||s.status==304)){var sd=JSON.parse(s.responseText);v[y].embeds[a]={type:"video",options: sd};t();}}};s.send();
    })(window, document, 'Vidalytics', 'X8I1fbE0CRzP4CLt', 'https://quick.vidalytics.com/embeds/t4218U2g/X8I1fbE0CRzP4CLt/player.settings.json');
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
                <div class="deskt">
                <h2>Here's Your Chance To Try Our Premium Protein <br>Absolutely Free...</h2>
            </div>
            <div class="mobss">
                <h2>Here's Your Chance To Try Our Premium Protein Absolutely Free...</h2>
            </div>
            </div>
        </div>
    </div>
<div class="row justify-content-center">
<div class="col-md-9">
<div class="content-sec">
<p>Dear M-Factor Book Owner<br>
From: The laptop of DC Fawcett<br>
Re: Welcome to The M-Factor</p>
<p>it looks like you’re not looking to use any kind of protein or amino acids on your M-Factor journey. But, I have to tell you, I think you’re making a big mistake. </p>
<p>And here’s why…research shows that eating high-quality protein has a MAJOR influence on several of your hunger hormones. Especially one called ghrelin. Ghrelin is a hormone that makes you hungry. The higher it is, the hungrier you get. Protein lowers ghrelin levels while at the same time raising other hormones that make you feel full.</p>
<p>It really is the perfect weight loss food. And as I mentioned, PROLEAN is the perfect source of protein. Each serving delivers 25 grams of high-quality protein. And it’s absolutely delicious. </p>

<h3 class="mt-4 mb-4 text-center">Burn More Calories At Rest</h3>
<p>Another huge benefit of adding PROLEAN to your diet is something called the thermic effect of food. That measures how many calories your body burns during digestion. Protein has a 30% thermic effect, carbs have less than 10%, and fat is around 3%, what that means is that for every 100 calories of protein you eat, you only end up with 70 usable calories. The more protein you eat, the more calories you burn. 
</p>
<p>So adding a high-quality protein source like PROLEAN to your diet is a super simple and super smart way to increase weight loss. Plus, high-quality protein helps you build muscle, enhances recovery between workouts, eliminates cravings, and keeps you feeling full longer.</p>
<p>That’s why today, I want to offer you the ability to test drive PROLEAN, absolutely free. After the trial period, every month, we’ll send you a new container of PROLEAN so you can continue to keep your metabolism revved up with a delicious, high-quality protein source without any interruption. The monthly subscription is just $49 plus $4.95 shipping and handling. If you’re not happy with PROLEAN for any reason, simply email us or call us to cancel your subscription within 14 days from today, and your subscription and charges will be canceled immediately. </p>
<p>Just click the button below, and our warehouse will immediately send your FREE trial container of PROLEAN. I can’t wait for you to try it. Its so Delicious, You’re going to love it!</p>


	
	<div class="btn-div mt-5">
	<div class="product-image-div">
		<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/products/chocklate-penut_1024x1024@2x.jpg?v=1635156514" />
	</div>
	 <div class="select-block flaour-dropd">
		 <div class="dd-arrow-icon">
		 <img src="https://funnels.liferenu.com/img/flavour-select.svg" />
		      </div>
			 
		 <label for="SingleOptionSelector-0" class="dd-label"> Select Flavor    </label>                        
        <select name="Fruit" id="sel-opt" class="select-list-cls">
          <option value="" disabled selected>Choose flavour</option>
          <option value="Chocolate Peanut Butter">Chocolate Peanut Butter</option>
          <option value="Double Chocolate">Double Chocolate</option>
          <option value="Fruity Cereal">Fruity Cereal</option>
          <option value="Vanilla">Vanilla</option>
        </select>
        <div class="selectIcon">
          <svg focusable="false" viewBox="0 0 104 128" width="25" height="35" class="icon">
            <path d="m2e1 95a9 9 0 0 1 -9 9 9 9 0 0 1 -9 -9 9 9 0 0 1 9 -9 9 9 0 0 1 9 9zm0-3e1a9 9 0 0 1 -9 9 9 9 0 0 1 -9 -9 9 9 0 0 1 9 -9 9 9 0 0 1 9 9zm0-3e1a9 9 0 0 1 -9 9 9 9 0 0 1 -9 -9 9 9 0 0 1 9 -9 9 9 0 0 1 9 9zm14 55h68v1e1h-68zm0-3e1h68v1e1h-68zm0-3e1h68v1e1h-68z"></path>
          </svg>
        </div>
      </div>
	 <div class="err-msg">Please select the flavour</div>
	
	 <div class= "main-btn btn-0"> 
    <a class="btn-cls text-center" id="tmp_button-66319" href="javascript:;">     
    <div>
        <span class="elButtonMain">Select Your Flavour</span>
       
    </div>
    </a>
	</div>
	
	<div class= "main-btn btn-1">
	 <a id="tmp_button-66320" href="javascript:;" onclick="ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyReg?>-<?=$ProdType?>s)', '<?=$Sku?>', <?=$PriceASReg?>, <?=$ShippingAS?>, <?=$QtyReg?>, <?=$SubReg?>, <?=$PriceASReg?>);" class="btn-cls text-center">     
   <div>
        <span class="elButtonMain">Yes, please add this to my order</span><br>
        <span class="elButtonSub">Clicking this will add $4.95 to your order</span>
    </div>
    </a>
	</div>
	
	 <div class= "main-btn btn-2">
	 <a id="tmp_button-66321" href="javascript:;" onclick="ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName1?> (<?=$QtyReg?>-<?=$ProdType?>s)', '<?=$Sku1?>', <?=$PriceASReg?>, <?=$ShippingAS?>, <?=$QtyReg?>, <?=$SubReg1?>, <?=$PriceASReg?>);" class="btn-cls text-center">     
    <div>
        <span class="elButtonMain">Yes, please add this to my order</span><br>
        <span class="elButtonSub">Clicking this will add $4.95 to your order</span>
    </div>
    </a>
		 </div>
	
	 <div class= "main-btn btn-3">
	 <a id="tmp_button-66322" href="javascript:;" onclick="ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName2?> (<?=$QtyReg?>-<?=$ProdType?>s)', '<?=$Sku2?>', <?=$PriceASReg?>, <?=$ShippingAS?>, <?=$QtyReg?>, <?=$SubReg2?>, <?=$PriceASReg?>);" class="btn-cls text-center">     
   <div>
        <span class="elButtonMain">Yes, please add this to my order</span><br>
        <span class="elButtonSub">Clicking this will add $4.95 to your order</span>
    </div>
    </a>
		 </div>
	
	<div class= "main-btn btn-4">
	 <a id="tmp_button-66323" href="javascript:;" onclick="ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName3?> (<?=$QtyReg?>-<?=$ProdType?>s)', '<?=$Sku3?>', <?=$PriceASReg?>, <?=$ShippingAS?>, <?=$QtyReg?>, <?=$SubReg3?>, <?=$PriceASReg?>);" class="btn-cls text-center">     
    <div>
        <span class="elButtonMain">Yes, please add this to my order</span><br>
        <span class="elButtonSub">Clicking this will add $4.95 to your order</span>
    </div>
    </a>
		 </div>
		
	<div class="text-center mt-2">
        <a href="https://funnels.liferenu.com/news/681/mfct-oc-v1" class="no-thanks-link">No thanks, I'm not interested in making my M-Factor journey easier</a>
    </div>
<div class=" pt-5">
<h3 class="text-center">You'll Save On Ignite Month After Month</h3>
<p>The monthly subscription is just $49 plus $4.95 shipping and handling. </p>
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
<p class="">If you’re not happy with PROLEAN for any reason, simply email us or call us to cancel your subscription within 14 days from today, and your subscription and charges will be canceled immediately. Just click the button below this and our warehouse will send your free container of PROLEAN right away. Just tell me where to send it. </p>

</div>
   </div>
</div>

</div>

	<!---
<div class="container">
    <div class="row">
        <div class="col-md-12 p-0">
           <div class="btn-div-btm mt-5">
	<div class="product-image-div">
		<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/products/chocklate-penut_1024x1024@2x.jpg?v=1635156514" />
	</div>
	 <div class="select-block flaour-dropd">
		 <div class="dd-arrow-icon">
		 <img src="https://funnels.liferenu.com/img/flavour-select.svg" />
		      </div>
			 
		 <label for="SingleOptionSelector-0" class="dd-label"> Select Flavor    </label>                        
        <select name="Fruit" id="sel-opt-2" class="select-list-cls">
          <option value="" disabled selected>Choose flavour</option>
          <option value="Chocolate Peanut Butter">Chocolate Peanut Butter</option>
          <option value="Double Chocolate">Double Chocolate</option>
          <option value="Fruity Cereal">Fruity Cereal</option>
          <option value="Vanilla">Vanilla</option>
        </select>
        <div class="selectIcon">
          <svg focusable="false" viewBox="0 0 104 128" width="25" height="35" class="icon">
            <path d="m2e1 95a9 9 0 0 1 -9 9 9 9 0 0 1 -9 -9 9 9 0 0 1 9 -9 9 9 0 0 1 9 9zm0-3e1a9 9 0 0 1 -9 9 9 9 0 0 1 -9 -9 9 9 0 0 1 9 -9 9 9 0 0 1 9 9zm0-3e1a9 9 0 0 1 -9 9 9 9 0 0 1 -9 -9 9 9 0 0 1 9 -9 9 9 0 0 1 9 9zm14 55h68v1e1h-68zm0-3e1h68v1e1h-68zm0-3e1h68v1e1h-68z"></path>
          </svg>
        </div>
      </div>
	 <div class="err-msgg">Please select the flavour</div>
	
	 <div class= "main-btn btn-5"> 
    <a class="btn-cls text-center" id="tmp_button-66324" href="javascript:;">     
    <div>
        <span class="elButtonMain">Select Your Flavour</span>
       
    </div>
    </a>
	</div>
	
	<div class= "main-btn btn-6">
	 <a id="tmp_button-66325" href="javascript:;" onclick="ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyReg?>-<?=$ProdType?>)', '<?=$Sku?>', <?=$PriceASReg?>, <?=$ShippingAS?>, <?=$QtyReg?>, <?=$SubReg?>, <?=$PriceASReg?>);" class="btn-cls text-center">     
   <div>
        <span class="elButtonMain">Yes, please add this to my order</span><br>
        <span class="elButtonSub">Clicking this will add $4.95 to your order</span>
    </div>
    </a>
	</div>
	
	 <div class= "main-btn btn-7">
	 <a id="tmp_button-66326" href="javascript:;" onclick="ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyReg?>-<?=$ProdType?>)', '<?=$Sku?>', <?=$PriceASReg?>, <?=$ShippingAS?>, <?=$QtyReg?>, <?=$SubReg?>, <?=$PriceASReg?>);" class="btn-cls text-center">     
    <div>
        <span class="elButtonMain">Yes, please add this to my order</span><br>
        <span class="elButtonSub">Clicking this will add $4.95 to your order</span>
    </div>
    </a>
		 </div>
	
	 <div class= "main-btn btn-8">
	 <a id="tmp_button-66327" href="javascript:;" onclick="ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyReg?>-<?=$ProdType?>)', '<?=$Sku?>', <?=$PriceASReg?>, <?=$ShippingAS?>, <?=$QtyReg?>, <?=$SubReg?>, <?=$PriceASReg?>);" class="btn-cls text-center">     
   <div>
        <span class="elButtonMain">Yes, please add this to my order</span><br>
        <span class="elButtonSub">Clicking this will add $4.95 to your order</span>
    </div>
    </a>
		 </div>
	
	<div class= "main-btn btn-9">
	 <a id="tmp_button-66328" href="javascript:;" onclick="ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyReg?>-<?=$ProdType?>)', '<?=$Sku?>', <?=$PriceASReg?>, <?=$ShippingAS?>, <?=$QtyReg?>, <?=$SubReg?>, <?=$PriceASReg?>);" class="btn-cls text-center">     
    <div>
        <span class="elButtonMain">Yes, please add this to my order</span><br>
        <span class="elButtonSub">Clicking this will add $4.95 to your order</span>
    </div>
    </a>
		 </div>
		
              <div class="text-center mt-2">
        <a href="https://funnels.liferenu.com/news/681/mfct-oc-v1" class="no-thanks-link">No thanks, I'm not interested in making my M-Factor journey easier</a>
    </div>
            </div>
        </div>
    </div>
</div>-->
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
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName1?> (<?=$QtyReg?>-<?=$ProdType?>s)', '<?=$Sku1?>', <?=$PriceASReg?>, <?=$ShippingAS?>, <?=$QtyReg?>, <?=$SubReg1?>, <?=$PriceASReg?>);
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
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName2?> (<?=$QtyReg?>-<?=$ProdType?>s)', '<?=$Sku2?>', <?=$PriceASReg?>, <?=$ShippingAS?>, <?=$QtyReg?>, <?=$SubReg2?>, <?=$PriceASReg?>);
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
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName3?> (<?=$QtyReg?>-<?=$ProdType?>s)', '<?=$Sku3?>', <?=$PriceASReg?>, <?=$ShippingAS?>, <?=$QtyBest?>, <?=$SubReg3?>, <?=$PriceASBest?>);
                }
                break;
        }
    }
</script>
<script>

    $('#headline').hide();
    $('#headline').delay(2000);
    $('#headline').show();
    $('#headline').slideUp();

    $('.btn-1').hide();
    $('.btn-2').hide();
    $('.btn-3').hide();
    $('.btn-4').hide();
  

    $('.err-msg').hide();

$('.btn-0').click(function () {

    $('.err-msg').fadeIn().delay(3000).fadeOut(1000);
    
});

$('.btn-0').click(function () {

  $('.main-btn btn-0').addClass("err-message");

});


$('#sel-opt').on('change', function()
{
    value = this.value;
    if(value=="Chocolate Peanut Butter")
      {
        $('.btn-0, .btn-1, .btn-3, .btn-4').hide();
        $('.btn-2').fadeIn(1000);
        $('.select-block').removeClass("err");
        $('.err-msg').hide();
      }
    else if(value=="Double Chocolate")
      {
        
        $('.btn-0, .btn-2, .btn-3, .btn-4').hide();
        $('.btn-1').fadeIn(1000);
        $('.select-block').removeClass("err");
        $('.err-msg').hide();
      }
      else if(value=="Fruity Cereal")
      {
       $('.btn-0, .btn-1, .btn-2, .btn-4').hide();
        $('.select-block').removeClass("err");
        $('.btn-3').fadeIn(1000);
        $('.err-msg').hide();
      }
      else if(value=="Vanilla")
      {
        $('.btn-0, .btn-1, .btn-2, .btn-3').hide();
        $('.btn-4').fadeIn(1000);
        $('.select-block').removeClass("err");
        $('.err-msg').hide();
      }
     else
      {
        false; 
      }
  });
	
	
	//SECOND DROPDOWN
	
	 $('.btn-6').hide();
    $('.btn-7').hide();
    $('.btn-8').hide();
    $('.btn-9').hide();
   

    $('.err-msgg').hide();

$('.btn-5').click(function () {

    $('.err-msgg').fadeIn().delay(3000).fadeOut(1000);
    
});

$('.btn-5').click(function () {

  $('.main-btn btn-5').addClass("err-message");

});


$('#sel-opt-2').on('change', function()
{
    value = this.value;
    if(value=="Chocolate Peanut Butter")
      {
        $('.btn-5, .btn-7, .btn-8, .btn-9').hide();
        $('.btn-6').fadeIn(1000);
        $('.select-block').removeClass("err");
        $('.err-msgg').hide();
      }
    else if(value=="Double Chocolate")
      {
        
       $('.btn-5, .btn-6, .btn-8, .btn-9').hide();
        $('.btn-7').fadeIn(1000);
        $('.select-block').removeClass("err");
        $('.err-msgg').hide();
      }
      else if(value=="Fruity Cereal")
      {
        $('.btn-5, .btn-6, .btn-7, .btn-9').hide();
        $('.select-block').removeClass("err");
        $('.btn-8').fadeIn(1000);
        $('.err-msgg').hide();
      }
      else if(value=="Vanilla")
      {
        $('.btn-5, .btn-6, .btn-7, .btn-8').hide();
        $('.btn-9').fadeIn(1000);
        $('.select-block').removeClass("err");
        $('.err-msgg').hide();
      }
     else
      {
        false; 
      }
  });
      

</script>
