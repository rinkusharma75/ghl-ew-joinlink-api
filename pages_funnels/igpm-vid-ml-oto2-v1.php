<?php
/*Clear Cart*/
unset($_SESSION['cart']);
unset($_SESSION['cartcount']);

### OFFER DETAILS ###
$headingText = 'Month Supply';
$Sku = 'IGPM';
$ProdName = 'IGNITE PM';
$ProdType = 'bottle';
$QtyBest = 6;
$QtyGood = 3;
$QtyReg = 1;
$ProdImgBest = CDN . '/images/6_Bottle_ignite_pm.png';
$ProdImgGood = CDN . '/images/3_Bottles_pm.png';
$ProdImgReg = CDN . '/images/Single_Bottle_pm.png';
$PriceASBest = '29.99';
$PriceASGood = '34.99';
$PriceASReg = '49.99';
$PriceBest = '29.99';
$PriceGood = '34.99';
$PriceReg = '49.99';
$SaveASBest = 36;
$SaveASGood = 23;
$SaveASReg = 10;
$SaveBest = 29;
$SaveGood = 14;
$SaveReg = 0;
$SubBest = 30;
$SubGood = 29;
$SubReg = 28;
$Shipping = 0;
$ShippingAS = 0;
?>

<style>
    .header-oto {
    background-color: rgb(0, 0, 0);
    padding-top: 30px;
    padding-bottom: 25px;
}
.stop-text {
    margin-bottom: 10px;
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
.stop-text {
    width: 100%;
}
.back-button {
    width: 100%;
}
.vedio-watch {
    width: 100%;
}
.bottle1-img img {
    width: 50%;
}

.stop-text p {
    font-family: 'Oswald', sans-serif;
    font-size: 62px;
    line-height: 81px;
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
.pros {
    text-align: center;
    position: relative;
}
.pros p:first-child {
    color: #f00;
}
.cut-line {
    position: absolute;
    top: 16%;
    left: 23%;
    border: 2px solid #0c78dd;
    width: 58%;
    transform: rotate(-4deg);
    text-align: center;
}
.pros p {
    color: #51a123;
    font-size: 20px;
    font-weight: bold;
    text-align: center;
    margin-bottom: 0;
}
.pros h3 {
    font-size: 22px;
    font-weight: bold;
    margin-bottom: 20px;
}
.section-oto {
    padding-top: 40px;
    padding-bottom: 80px;
    outline: none;
    background-color: rgb(244, 244, 244);
}

.vedio-watch {
    margin: 0px;
    outline: none;
}
.click-play p {
    font-size: 32px;
    color: #2f2f2f;
    text-align: center;
    font-weight: 600;
}
.bottle-img {
    position: relative;
	margin-top: 40px;
}
.top-left {
    position: absolute;
    top: -20px;
    right: 37px;
}
.bottle1-img{
    position: relative;
	margin-top: 40px;
}
.bottle3-img {
    position: relative;
	margin-top: 40px;
}
span.undervideo {
    font-weight: 100;
}
.up-on p {
    font-size: 24px;
    color: #2f2f2f;
    text-align: center;
}
.specail-time {
    border: 10px solid #5cae2799;
    background-color: #fff;
    padding: 20px;
}
.table-inner {
width: 100%;
}
.fotter {
    padding-top: 45px;
    padding-bottom: 40px;
    outline: none;
    background-color: rgb(27, 30, 36);
}

.liferenu-logo {
    text-align: center;
    margin-bottom: 20px;
}

.copyright p {
    text-align: center;
    color: rgba(255, 255, 255, 0.42);
    font-size: 16px;
    font-family: 'Ubuntu', sans-serif;
}

.termslist ul li {
    list-style: none;
    display: inline-block;
}
.firstbottle .bottle1-img img {
width: 47% !important;
}

.termslist {
    text-align: center;
    color: rgb(255, 255, 255);
    margin-top: 13px;
}

.termslist ul li a {
    color: rgb(255, 255, 255);
    font-family: 'Ubuntu', sans-serif;
    font-size: 13px;
}

.termslist ul li a:hover {
    text-decoration: underline;
}


/****/
.parallax {
    background-attachment: fixed;
    background-repeat: repeat-y;
    background-position: center center;
}
.bg-image-2 {
    background: url(https://images.clickfunnels.com/32/60f3450c4b4240b7365e823099ea8d/32.png) no-repeat center fixed;
    -webkit-background-size: 100% auto;
    -moz-background-size: 100% auto;
    -o-background-size: 100% auto;
    background-size: 100% auto;
    -webkit-background-size: cover;
    -moz-background-size: cover;
    -o-background-size: cover;
    background-size: cover;
}
.sections {
    position: relative;
    padding: 40px 0 67px 0;
    display: block;
}


/****/
.bottle-img img {
    width: 100%;
}
.price-red h3 {
    color: #e43b2c;
    font-family: 'Oswald', sans-serif;
    font-weight: 600;
    text-align: center;
    font-size: 38px;
    margin-bottom: 5px;
    line-height: 49px;
    margin-top: 12px;
}
.table-box {
    box-shadow: 0 10px 15px 0 rgba(30,45,62,.04), 0 0 50px 0 rgba(31,44,60,.1), 0 0 0 1px rgba(31,44,60,.06);
    padding: 20px;
}
.firstbottle {
    margin-top: 30px;
}
.most-poplar h3 {
    font-size: 30px;
    line-height: 39px;
    background: #599039;
    font-family: 'Oswald', sans-serif;
    font-weight: 600;
    text-align: center;
    color: #fff;
    padding: 4px 0px;
    margin-bottom: 0;
    margin-top: 0;
}
.ignite-heading h3 {
    font-family: 'Oswald', sans-serif;
    font-weight: 600;
    text-align: center;
    font-size: 32px;
    margin-bottom: 5px;
    color: #599039;
    line-height: 42px;
}

.ignite-text p {
    color: #363636;
    font-size: 30px;
    font-family: Oxygen, Helvetica, sans-serif;
    text-align: center;
}

.price h3 {
    color: #599039;
    font-family: 'Oswald', sans-serif;
    font-weight: 600;
    text-align: center;
    font-size: 38px;
    margin-bottom: 5px;
    line-height: 49px;
}

.yes-add button {
    color: rgb(255, 255, 255);
    background: #599039;
    font-size: 25px;
    box-shadow: inset 0 1px 0 rgba(255,255,255,0.2);
    border-radius: 4px;
    border: 1px solid rgba(0,0,0,0.1);
    padding: 10px 35px;
    font-weight: 600;
}

.need-this a {
    color: rgb(66, 100, 130);
    font-size: 22px;
}

.need-this {
    text-align: center;
}

.bottle3-img img {
    width: 100%;
}
.sale_prices h2 {
   text-align: center;
font-size: 32px;
background-color: rgb(92, 174, 39);
color: #fff;
padding: 9px 0px;
font-weight: 600;
}

.sale_prices {
    margin-bottom: 35px;
}

.twored h3 {
    display: none;
}

.thired h3 {
    display: none;
}
.firstbottle .bottle1-img img {
    width: 100%;
}
.bottle3-img {
    text-align: center;
}
.table-box:hover {
    border: 1px solid #599039;
    transition: all .3s;
    transform: scale(1.04);
}
.table-boxs:hover {
    border: 1px solid #599039;
    transition: all .3s;
    transform: scale(1.04);
}
.table-boxs {
    box-shadow: 0 10px 15px 0 rgba(30,45,62,.04), 0 0 50px 0 rgba(31,44,60,.1), 0 0 0 1px rgba(31,44,60,.06);
    padding-bottom: 20px;
}
.bottle-img {
    padding: 0px 20px;
}
.bottle1-img {
    text-align: center;
}
.yes-add {
    text-align: center;
    margin-bottom: 18px;
    font-size: 20px;
}
.twored {
    margin-bottom: 43px;
}
.yes-add button:hover {
   background-color: #4c8229;
}
.thired {
    margin-bottom: 40px;
}

.oneprices {
    margin-bottom: 40px;
}
.table-section {
    background-color: #fff;
    padding-top: 40px;
    padding-bottom: 75px;
}
.mob{display:none;}
.vedio-section{
	display:block;
	width:85%;
	margin:0 auto;
}
.mobs {
    display: none;
}
.deskt{
display:block;
}
.mobss{
display:none;
}
@media only screen and (max-width: 600px) {
	.deskt{
display:none;
}
.mobs {
    display: block;
}
.mobss{
display:block;
}
.vedio-section{
	display:none;
}
.desk {
    display: none;
}
.mob{
	display:block;
width:100%;
}
.stop-text p {
    font-size: 30px;
    line-height: 40px;
}
.back-button p {
    font-size: 18px;
}
.click-play p {
    font-size: 21px;
}
.up-on p {
    font-size: 17px;
}
.sections {
    padding: 20px 0 20px 0;
}

}




</style>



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
                <p>**Do Not Hit the Back Button Or Exit This Page or You Could <br> Be Double Charged**</p>
            </div>

        </div>
    </div>
</div>


<section class="section-padding parallax bg-image-2 sections">
    <div class="container">
        <div class="row">
            <div class="vedio-watch">
                <div class="deskt">
                    <div class="click-play">
                        <p>Click Play To Watch Video Then Follow <br>the Instructions Below of the Video</p>
                    </div>
                    <div class="up-on">
                        <p>(Instructions Will Pop Up below of the Video When Complete)</p>
                    </div>
                </div>
                <div class="mobss">
                    <div class="click-play">
                        <p>Click Play To Watch Video Then Follow <br>the Instructions Under the Video</p>
                    </div>
                    <div class="up-on">
                        <p>(Instructions Will Pop Up Under the Video When Complete)</p>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="vedio-section">
<div id="vidalytics_embed_I7kGpjqX0MCHbUoz" style="width: 100%; position:relative; padding-top: 56.25%;"></div>
<script type="text/javascript">
(function (v, i, d, a, l, y, t, c, s) {
y='_'+d.toLowerCase();c=d+'L';if(!v[d]){v[d]={};}if(!v[c]){v[c]={};}if(!v[y]){v[y]={};}var vl='Loader',vli=v[y][vl],vsl=v[c][vl + 'Script'],vlf=v[c][vl + 'Loaded'],ve='Embed';
if (!vsl){vsl=function(u,cb){
if(t){cb();return;}s=i.createElement("script");s.type="text/javascript";s.async=1;s.src=u;
if(s.readyState){s.onreadystatechange=function(){if(s.readyState==="loaded"||s.readyState=="complete"){s.onreadystatechange=null;vlf=1;cb();}};}else{s.onload=function(){vlf=1;cb();};}
i.getElementsByTagName("head")[0].appendChild(s);
};}
vsl(l+'loader.min.js',function(){if(!vli){var vlc=v[c][vl];vli=new vlc();}vli.loadScript(l+'player.min.js',function(){var vec=v[d][ve];t=new vec();t.run(a);});});
})(window, document, 'Vidalytics', 'vidalytics_embed_I7kGpjqX0MCHbUoz', 'https://quick.vidalytics.com/embeds/t4218U2g/I7kGpjqX0MCHbUoz/');
</script>

</div>


    <div class="mob">
<div id="nOkJfMZcnZlJCpS7" style="width: 100%; position:relative; padding-top: 175%;"></div>
<script type="text/javascript">
(function (v, i, d, a, l, y, t, c, s) {
y='_'+d.toLowerCase();if(!v[y]){v[y]={}}if(!v[y].embeds){v[y].embeds={}}
t=function(){if(v[d]&&v[d].Embed){var ve=v[d].Embed;c=new ve();c.run(a);c.loadCss();}else{setTimeout(t,1000)}};s=new XMLHttpRequest();s.open("GET",l+'?ac='+(new Date()).getTime(),true);
s.onreadystatechange=function(){if(s.readyState==4){if((s.status==200||s.status==304)){var sd=JSON.parse(s.responseText);v[y].embeds[a]={type:"video",options: sd};t();}}};s.send();
})(window, document, 'Vidalytics', 'nOkJfMZcnZlJCpS7', 'https://quick.vidalytics.com/embeds/t4218U2g/nOkJfMZcnZlJCpS7/player.settings.json');
</script>


    </div>

</section>





<section class="table-section" id="tbl" style="display:none;">
    <div class="container">
        <div class="row">

            <div class="mobs">


                <div class="col-sm-4">

                    <div class="table-boxs">
                        <div class="most-poplar">
                            <h3>MOST POPULAR</h3>
                        </div>
                        <div class="ignite-heading">
                            <h3>IGNITE</h3>
                        </div>
                        <div class="ignite-text">
                            <p>6 Bottles</p>
                        </div>
                        <div class="bottle-img">
                            <img class="intbpmss6" src="https://funnels.liferenu.com/images/Single_Bottle_pm.png">
							<div class="top-left">
                                            <img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/b1_606f1f1a-2ba6-420a-a991-95201b47b7cb.svg?v=1602861317">
                                        </div>
                        </div>
                       <div class="sale_prices">
                            <h2>$29.99/Bottle</h2>
							
                        </div>
						<div class="pros">
						<p>Regular Price: $534</p> 
						<div class="cut-line"></div>
                 <p>Sale Price: $179.94 </p>
                   <h3>Today's Savings: $354</h3></div>
                        <div class="yes-add">
                            <button id="button-61375-139" type="button" onclick="buyStandard(<?=$QtyBest?>)"> YES ADD THIS! </button>
                        </div>
                        <div class="need-this">
                             <a href="https://funnels.liferenu.com/news/628/mf-ft-oc-v1">No I don't Need this!</a>
                        </div>
                    </div>
                </div>

                <div class="col-sm-4 firstbottle">
                    <div class="table-boxs">
                        <div class="ignite-heading">
                            <h3>IGNITE</h3>
                        </div>
                        <div class="ignite-text">
                            <p>3 Bottles</p>
                        </div>
                        <div class="bottle3-img">
                            <img class="intbpmss3" src="https://funnels.liferenu.com/images/3_Bottles_pm.png">
							<div class="top-left">                                            
											<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/b3.svg?v=1602861317">
                                        </div>
                        </div>
                        
						<div class="sale_prices">
                            <h2>$34.99/Bottle</h2>
							
                        </div>
						<div class="pros">
						<p>Regular Price: $237</p> 
						<div class="cut-line"></div>
                 <p>Sale Price: $104.97 </p>
                   <h3>Today's Savings: $162</h3></div>
				   
				   
				   
                        <div class="yes-add">
                            <button id="button-96581-171" type="button" onclick="buyStandard(<?=$QtyGood?>)"> YES ADD THIS! </button>
                        </div>
                        <div class="need-this">
                            <a href="https://funnels.liferenu.com/news/628/mf-ft-oc-v1">No I don't Need this!</a>
                        </div>
                    </div>
                </div>





            </div>


            <div class="table-inner">
                <div class="col-sm-4 firstbottle">
                    <div class="table-boxs">
                        <div class="ignite-heading">
                            <h3>IGNITE</h3>
                        </div>
                        <div class="ignite-text">
                            <p>1 Bottle</p>
                        </div>
                        <div class="bottle1-img">
                            <img class="intbpmss1" src="https://funnels.liferenu.com/images/Single_Bottle_pm.png">
							<div class="top-left">
                                            <img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/b1_606f1f1a-2ba6-420a-a991-95201b47b7cb.svg?v=1602861317">
                                        </div>
                        </div>
                        <!--div class="price oneprices">
                            <h3>$49.99</h3>
                        </div-->
                        <div class="sale_prices">
                            <h2>$49.99/Bottle</h2>
							
                        </div>
						<div class="pros">
						<p>Regular Price: $89</p> 
						<div class="cut-line"></div>
                 <p>Sale Price: $49.99 </p>
                   <h3>Today's Savings: $39</h3></div>

                        <div class="yes-add">
                            <button id="button-18449-101" type="button" onclick="buyStandard(<?=$QtyReg?>)"> YES ADD THIS! </button>

                        </div>
                        <div class="need-this">
                             <a href="https://funnels.liferenu.com/news/628/mf-ft-oc-v1">No I don't Need this!</a>
                        </div>
                    </div>
                </div>
                <div class="desk">
                    <div class="col-sm-4">

                        <div class="table-boxs">
                            <div class="most-poplar">
                                <h3>MOST POPULAR</h3>
                            </div>
                            <div class="ignite-heading">
                                <h3>IGNITE</h3>
                            </div>
                            <div class="ignite-text">
                                <p>6 Bottle</p>
                            </div>
                            <div class="bottle-img">
                                <img class="intbpmss6" src="https://funnels.liferenu.com/images/6_Bottle_ignite_pm.png">
								<div class="top-left">
                                            <img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/b2.svg?v=1602861316">
                                        </div>
                            </div>
                           						
						
						<div class="sale_prices">
                            <h2>$29.99/Bottle</h2>
							
                        </div>
						<div class="pros">
						<p>Regular Price: $534</p> 
						<div class="cut-line"></div>
                 <p>Sale Price: $179.94 </p>
                   <h3>Today's Savings: $354</h3></div>
				   
				   
                            <div class="yes-add">
                                <button id="button-61375-1391" type="button" onclick="buyStandard(<?=$QtyBest?>)"> YES ADD THIS! </button>
                            </div>
                            <div class="need-this">
                                <a href="https://funnels.liferenu.com/news/628/mf-ft-oc-v1">No I don't Need this!</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-4 firstbottle">
                        <div class="table-boxs">
                            <div class="ignite-heading">
                                <h3>IGNITE</h3>
                            </div>
                            <div class="ignite-text">
                                <p>3 Bottle</p>
                            </div>
                            <div class="bottle3-img">
                                <img class="intbpmss3" src="https://funnels.liferenu.com/images/3_Bottles_pm.png">
								<div class="top-left">                                            
											<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/b3.svg?v=1602861317">
                                        </div>
                            </div>
                            
						<div class="sale_prices">
                            <h2>$34.99/Bottle</h2>
							
                        </div>
						<div class="pros">
						<p>Regular Price: $237</p> 
						<div class="cut-line"></div>
                 <p>Sale Price: $104.97 </p>
                   <h3>Today's Savings: $162</h3></div>
				   
                            <div class="yes-add">
                                <button id="button-96581-1721" type="button" onclick="buyStandard(<?=$QtyGood?>)"> YES ADD THIS! </button>
                            </div>
                            <div class="need-this">
                                <a href="https://funnels.liferenu.com/news/628/mf-ft-oc-v1">No I don't Need this!</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="table-section" id="tbl" style="display:none;">
    <div class="container">
        <div class="row">

            <div class="mobs">


                <div class="col-sm-4">

                    <div class="table-boxs">
                        <div class="most-poplar">
                            <h3>MOST POPULAR</h3>
                        </div>
                        <div class="ignite-heading">
                            <h3>IGNITE</h3>
                        </div>
                        <div class="ignite-text">
                            <p>6 Bottles</p>
                        </div>
                        <div class="bottle-img">
<!--                             <img class="intbpmss6" src="/images/Ignite-6-Bottles_pms.png"> -->
			   <img class="intbpmss6" src="https://funnels.liferenu.com/images/6_Bottle_ignite_pm.png">

                        </div>
                        <div class="price">
                            <h3>$29.99/Each</h3>
                        </div>
                        <div class="price-red twored">
                            <h3>$179.94</h3>
                        </div>
                        <div class="sale_prices">
                            <h2>Sale Price: $179.94</h2>
                        </div>
                        <div class="yes-add">
                            <button id="button-61375-139" type="button" onclick="buyStandard(<?=$QtyBest?>)"> YES ADD THIS! </button>
                        </div>
                        <div class="need-this">
                            <a href="https://funnels.liferenu.com/news/622/ig-vid-ml-oc-v1">No I don't Need this!</a>
                        </div>
                    </div>
                </div>

                <div class="col-sm-4 firstbottle">
                    <div class="table-boxs">
                        <div class="ignite-heading">
                            <h3>IGNITE</h3>
                        </div>
                        <div class="ignite-text">
                            <p>3 Bottles</p>
                        </div>
                        <div class="bottle3-img">
<!--                             <img class="intbpmss3" src="/images/Ignite-3-Bottles_pms.png"> -->
				   <img class="intbpmss3" src="https://funnels.liferenu.com/images/3_Bottles_pm.png">

                        </div>
                        <div class="price">
                            <h3>$34.99/Each</h3>
                        </div>
                        <div class="price-red thired">
                            <h3>104.97</h3>
                        </div>
                        <div class="sale_prices">
                            <h2>Sale Price: $104.97</h2>
                        </div>
                        <div class="yes-add">
                            <button id="button-96581-171" type="button" onclick="buyStandard(<?=$QtyGood?>)"> YES ADD THIS! </button>
                        </div>
                        <div class="need-this">
                            <a href="https://funnels.liferenu.com/news/622/ig-vid-ml-oc-v1">No I don't Need this!</a>
                        </div>
                    </div>
                </div>





            </div>


            <div class="table-inner">
                <div class="col-sm-4 firstbottle">
                    <div class="table-boxs">
                        <div class="ignite-heading">
                            <h3>IGNITE</h3>
                        </div>
                        <div class="ignite-text">
                            <p>1 Bottle</p>
                        </div>
                        <div class="bottle1-img">
<!--                  <img class="intbpmss1" src="/images/Ignite-1-Bottle_pms.png">  -->
                         <img class="intbpmss1" src="https://funnels.liferenu.com/images/Single_Bottle_pm.png">
 
                        </div>
                        <div class="price oneprices">
                            <h3>$49.99</h3>
                        </div>
                        <div class="sale_prices">
                            <h2>Sale Price: $49.99</h2>
                        </div>
                        <div class="yes-add">
                            <button id="button-18449-101" type="button" onclick="buyStandard(<?=$QtyReg?>)"> YES ADD THIS! </button>

                        </div>
                        <div class="need-this">
                            <a href="https://funnels.liferenu.com/news/622/ig-vid-ml-oc-v1">No I don't Need this!</a>
                        </div>
                    </div>
                </div>
                <div class="desk">
                    <div class="col-sm-4">

                        <div class="table-boxs">
                            <div class="most-poplar">
                                <h3>MOST POPULAR</h3>
                            </div>
                            <div class="ignite-heading">
                                <h3>IGNITE</h3>
                            </div>
                            <div class="ignite-text">
                                <p>6 Bottle</p>
                            </div>
                            <div class="bottle-img">
<!--                                 <img class="intbpmss6" src="/images/Ignite-6-Bottles_pms.png"> -->
   				  <img class="intbpmss6" src="https://funnels.liferenu.com/images/6_Bottle_ignite_pm.png">


                            </div>
                            <div class="price">
                                <h3>$29.99/Each</h3>
                            </div>
                            <div class="price-red twored">
                                <h3>$179.94</h3>
                            </div>
                             <div class="sale_prices">
                            <h2>Sale Price: $179.94</h2>
                        </div>
                            <div class="yes-add">
                                <button id="button-61375-1391" type="button" onclick="buyStandard(<?=$QtyBest?>)"> YES ADD THIS! </button>
                            </div>
                            <div class="need-this">
                                <a href="https://funnels.liferenu.com/news/622/ig-vid-ml-oc-v1">No I don't Need this!</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-4 firstbottle">
                        <div class="table-boxs">
                            <div class="ignite-heading">
                                <h3>IGNITE</h3>
                            </div>
                            <div class="ignite-text">
                                <p>3 Bottle</p>
                            </div>
                            <div class="bottle3-img"> 
<!-- 				    <img class="intbpmss3" src="/images/Ignite-3-Bottles_pms.png">  -->
 				 <img class="intbpmss3" src="https://funnels.liferenu.com/images/3_Bottles_pm.png">
                            </div>
                            <div class="price">
                                <h3>$34.99/Each</h3>
                            </div>
                            <div class="price-red thired">
                                <h3>104.97</h3>
                            </div>
                             <div class="sale_prices">
                            <h2>Sale Price: $104.97</h2>
                        </div>
                            <div class="yes-add">
                                <button id="button-96581-1721" type="button" onclick="buyStandard(<?=$QtyGood?>)"> YES ADD THIS! </button>
                            </div>
                            <div class="need-this">
                                <a href="https://funnels.liferenu.com/news/622/ig-vid-ml-oc-v1">No I don't Need this!</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<div class="fotter clearfix">
    <div class="liferenu-logo">
        <img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/footerlogo.png?15910037161964103850">
    </div>
    <div class="copyright">
        <p>Copyright © 2021 LifeRenu - All Rights Reserved</p>
    </div>
    <div class="termslist">
        <ul>
            <li><a href="https://store.liferenu.com/pages/terms-of-service">Terms and conditions</a></li>|
            <li><a href="https://store.liferenu.com/pages/privacy-policy">Privacy Policy</a></li>
        </ul>
    </div>
</div>
<script>
    var TIME_TO_SHOW_THINGS = 570; // in seconds
    var HIDDEN_CONTENT_ID = 'tbl';
    var EMBED_CODE_ID = 'vidalytics_embed_I7kGpjqX0MCHbUoz';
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
    var TIME_TO_SHOW_THINGS1 = 570; // in seconds
    var HIDDEN_CONTENT_ID1 = 'tbl';
    var HIDDEN_CONTENT_ID4 = 'headeer';
    var HIDDEN_CONTENT_ID5 = 'mny';
    var EMBED_CODE_ID1 = 'nOkJfMZcnZlJCpS7';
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
<script>
    $('#button-18449-101').click(function() {
        localStorage.setItem('tzoto2', "49.00");
    });

</script>

<script>
    $('#button-61375-139').click(function() {
        localStorage.setItem('tzoto2', "179.94");
    });

</script>
<script>
    $('#button-61375-1391').click(function() {
        localStorage.setItem('tzoto2', "179.94");
    });

</script>
<script>
    $('#button-96581-171').click(function() {
        localStorage.setItem('tzoto2', "104.97");
    });

</script>
<script>
    $('#button-96581-1721').click(function() {
        localStorage.setItem('tzoto2', "104.97");
    });

</script>
<script>
    var getoto1 = localStorage.getItem("tzoto1")
    console.log(getoto1);
    if (getoto1 != null) {
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({
            'event': 'igpmMlupsellOffer',
            'otoprice': getoto1
        });
    }


    var getotodown = localStorage.getItem("tzotodown")
    console.log(getotodown);
    if (getotodown != null) {
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({
            'event': 'igpmMldownsellOffer',
            'downprice': getotodown
        });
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
    jQuery('.widget-product-radio-standard').click(function() {
        jQuery(this).addClass('widget-product-radio-selected');
        jQuery(this).parent().prev('.widget-product-radio-wrapper').children('.widget-product-radio-autorefill').removeClass('widget-product-radio-selected');
        jQuery(this).parent().siblings('.widget-product-radio-wrapper .widget-product-radio-autorefill').removeClass('widget-product-radio-selected');
        jQuery(this).parent().parent().siblings('.widget-product-autorefill-wrapper').hide();
        jQuery(this).parent().parent().siblings('.widget-product-standard-wrapper').show();
        jQuery(this).parent().parent().siblings('.widget-product-modal-link').css('visibility', 'hidden');
    });
    jQuery('.widget-product-radio-autorefill').click(function() {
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
        } else {
            buyStandard(orderQty);
        }
    });

    function buyStandard(amount) {
        let offerType = '<?=isset($OfferType) ? $OfferType : "upsell"?>';
        let skipEmailModal = <?=isset($skipEmailModal) ? $skipEmailModal : 1?>;
        switch (amount) {
            case <?=$QtyReg?>:
                // Regular count
                if (offerType == 'front') {
                    //FE Order
                    addItem('jsondata<?=$QtyReg?>', skipEmailModal);
                    if (!skipEmailModal) {
                        openModal('vsl_optin_ns.php')
                    }
                } else {
                    //Upsell Order
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyReg?>-<?=$ProdType?>)', '<?=$Sku?>', <?=$PriceReg?>, <?=$Shipping?>, <?=$QtyReg?>, 0, 0);
                }

                break;
            case <?=$QtyGood?>:
                // Good count
                if (offerType == 'front') {
                    //FE Order
                    addItem('jsondata<?=$QtyGood?>', skipEmailModal);
                    if (!skipEmailModal) {
                        openModal('vsl_optin_ns.php')
                    }
                } else {
                    //Upsell Order
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyGood?>-<?=$ProdType?>s)', '<?=$Sku?>', <?=$PriceGood?>, <?=$Shipping?>, <?=$QtyGood?>, 0, 0);
                }
                break;
            case <?=$QtyBest?>:
                // Best count
                if (offerType == 'front') {
                    //FE Order
                    addItem('jsondata<?=$QtyBest?>', skipEmailModal);
                    if (!skipEmailModal) {
                        openModal('vsl_optin_ns.php')
                    }
                } else {
                    //Upsell Order
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyBest?>-<?=$ProdType?>s)', '<?=$Sku?>', <?=$PriceBest?>, <?=$Shipping?>, <?=$QtyBest?>, 0, 0);
                }
                break;
        }
    }

    function buySubscribe(amount) {
        let offerType = '<?=isset($OfferType) ? $OfferType : "upsell"?>';
        let skipEmailModal = <?=isset($skipEmailModal) ? $skipEmailModal : 1?>;
        switch (amount) {
            case <?=$QtyReg?>:
                // Regular count, subscription
                if (offerType == 'front') {
                    //FE Order
                    addItem('jsondataAS<?=$QtyReg?>', skipEmailModal);
                    if (!skipEmailModal) {
                        openModal('vsl_optin_ns.php')
                    }
                } else {
                    //Upsell Order
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyReg?>-<?=$ProdType?>)', '<?=$Sku?>', <?=$PriceASReg?>, <?=$ShippingAS?>, <?=$QtyReg?>, <?=$SubReg?>, <?=$PriceASReg?>);
                }
                break;
            case <?=$QtyGood?>:
                // Good count, subscription
                if (offerType == 'front') {
                    //FE Order
                    addItem('jsondataAS<?=$QtyGood?>', skipEmailModal);
                    if (!skipEmailModal) {
                        openModal('vsl_optin_ns.php')
                    }
                } else {
                    //Upsell Order
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyGood?>-<?=$ProdType?>s)', '<?=$Sku?>', <?=$PriceASGood?>, <?=$ShippingAS?>, <?=$QtyGood?>, <?=$SubGood?>, <?=$PriceASGood?>);
                }
                break;
            case <?=$QtyBest?>:
                // Best count, subscription
                if (offerType == 'front') {
                    //FE Order
                    addItem('jsondataAS<?=$QtyBest?>', skipEmailModal);
                    if (!skipEmailModal) {
                        openModal('vsl_optin_ns.php')
                    }
                } else {
                    //Upsell Order
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyBest?>-<?=$ProdType?>s)', '<?=$Sku?>', <?=$PriceASBest?>, <?=$ShippingAS?>, <?=$QtyBest?>, <?=$SubBest?>, <?=$PriceASBest?>);
                }
                break;
        }
    }

</script>
