
Skip to content
Pull requests
Issues
Marketplace
Explore
@rinkusharma75
PrimalHealthLP /
funnels.liferenu.com
Private

Code
Issues
Pull requests
Actions
Projects
Wiki
Security
Insights

    Settings

funnels.liferenu.com/pages_funnels/mf-vid-v3.php /
@rinkusharma75
rinkusharma75 Update mf-vid-v3.php
Latest commit 24eeb2c 5 minutes ago
History
1 contributor
992 lines (867 sloc) 25.9 KB
<style>
	
	.pnk:hover {
    background: #ff0096;
}
	.grn:hover{
	background:#4fd004;
	}
		.prt {
    margin-top: 55px;
}
	.prt p {
    margin-bottom: 16px;
    margin-top: 20px;
}
	.ouibounce-modal {
    text-align: center;
    padding: 19px 20px 50px 30px;
}
.ouibounce-modal h1{
    font-size: 64px;
    font-weight: bold;
    color: #f00;
}
.ouibounce-modal {
    font-size: 20px;
    line-height: 34px !important;
}
	
.btrn a {
color: #fff;
    padding: 13px 30px 14px 30px;
  border-radius: 4px;
	width: 100% !important;
display: block;
	
}
.grn {
background:#51a122;
	 border-color: rgba(0,0,0,0.2);
    box-shadow: inset 0 2px 0 rgba(255,255,255,0.0125),0px 2px 2px rgba(0,0,0,0.05);
    border-top-width: .0625rem;
    border-bottom-width: 0.3rem;
    border-style: solid;
	}
.pnk {
    background: #e6118e;
    border-color: rgba(0,0,0,0.2);
    box-shadow: inset 0 2px 0 rgba(255,255,255,0.0125),0px 2px 2px rgba(0,0,0,0.05);
    border-top-width: .0625rem;
    border-bottom-width: 0.3rem;
    border-style: solid;
}

.btrn {
    width: 100%;
    margin-top: 6%;
}

		h1,
	h2,
	h3,
	h4 {
		font-family: 'Montserrat', sans-serif;
	}

	p,a {
		font-family: 'Lato', sans-serif;
	}
	.price-box {
		background: linear-gradient(90.64deg, rgba(244, 244, 244, 0.99) 0.3%, rgba(223, 223, 223, 0.82) 53.3%, #E8E8E8 103.09%);
		border: 1px solid #E0E0E0;
		box-sizing: border-box;
		padding-bottom: 30px;
	}
	div#mny {
		display: none;
	}
	#headeer {
		display: none;
	}
	.bottle-img img {
		width: 100%;
	}
	.cut-line {
		position: absolute;
		top: 19%;
		left: 20%;
		border: 2px solid #0c78dd;
		width: 61%;
		transform: rotate(-4deg);
		text-align: center;
	}
	
	.video-setion {
    width: 86%;
    margin: 0 auto;
}
	.price-cut {
		position: relative;
	}
	.bottle-img {
		text-align: center;
		position: relative;
		margin-top: 6px;
	}
	.bestsller .bottle-img {
		margin-top: 30px;
	}
	.boder-img {
		position: relative;
	}

	.top-left {
		position: absolute;
		top: -20px;
		right: 37px;
	}

	.top-left img {
		width: 80%;
	}

	.centered {
		position: absolute;
		top: 33%;
		left: 50%;
		transform: translate(-50%, -50%);
		text-align: center;
		width: 100%;
	}

	.centered h3 {margin-top: 0;color: #fff;font-size: 22px;font-weight: 600;}

	.tb-name h3 {
		text-align: center;
	}

	.centered p {
		margin-bottom: 6px;
		color: #fff;
		font-size: 22px;
	}
img.btlpm1 {
    width: 63% !important;
    margin-bottom: 21px;
    margin-top: 20px;
}

img.btlpm6 {
    width: 82%;
    margin-bottom: 22px;
    margin-top: 20px;
}

img.btlpm3 {
    width: 92%;
    margin-bottom: 23px;
    margin-top: 20px;
}
	.tb-name {
		background-color: #000;
		padding: 13px 0px;
	}

	.tb-name h3 {
		margin: 0;
		font-size: 24px;
		color: #fff;
		font-weight: 600;
	}
	.price-each {
    padding: 12px 0px;
    background: linear-gradient(
74.29deg
, #0c78dd 5.84%, #0c78dd8f 53.81%, rgb(13 120 221 / 49%) 95.96%);
}

	.price-each h3 {
		text-align: center;
		color: #fff;
		font-weight: 600;
		margin: 0;
	}
	.footer-logo {
		text-align: center;
		margin-bottom: 23px;
		width:100%;
	}
	footer {
	   border:none !important;
		margin: 0 !important;
		}
	.price-cut h3 {
		color: #0c78dd;
		text-align: center;
		font-weight: 600;
		font-size: 24px;
		margin-top: 10px;
	}

	.price-cut h4 {
		color: #929292;
		text-align: center;
		font-weight: 600;
		font-size: 20px;
		margin-bottom: 0;
		
	}

	.price-cut {
		margin-bottom: 15px;
	}

	.left-free {
		width: 50%;
		float: left;
		text-align: center;
	}

	.right-day {
		width: 50%;
		float: left;
		text-align: center;
	}

	.free-shop {
		margin-top: 20px !important;
		width: 76%;
		margin: 0 auto;
	}

	.free-text p {
		font-weight: 600;
	}

	.free-text {
		width: 75%;
		margin: 0 auto;
		margin-top: 11px;
	}
	.fistbottle {
		margin-top: 25px;
	}
	.card-icons {
		text-align: center;
	}

	.card-icons img {
		width: 75%;
	}
	.add-btns a {
		background-color: #76D139;
		color: #fff;
		padding: 9px 32px;
		border-radius: 3px;
		font-size: 21px;
		font-weight: 600;
		text-decoration: none;
	}
	.video-setion-mobile {
    padding: 0;
    margin-top: -5px;
    margin-bottom: -7px;
}
	.add-btns a span {
		margin-right: 10px;
	}
	.bestsller .tb-name {
		background:linear-gradient(74.29deg, #E6118E 5.84%, rgba(245, 55, 167, 0.82) 50.9%, rgba(230, 17, 142, 0.85) 95.96%);
	}
	.add-btns {
		text-align: center;
		margin: 18px 0px 30px;
	}
	.money-section {
	background: linear-gradient(74.29deg, #E6118E 5.84%, rgba(245, 55, 167, 0.82) 50.9%, rgba(230, 17, 142, 0.85) 95.96%);
	
	padding: 30px 0px;}

	.grantee-text p {
		font-size: 16px;
		color: #fff;
		line-height: 27px;
	}

	.moneyleft img {
		width: 67%;
	}
	.table-section {
		margin-bottom: 50px;
	}
	.moneyleft {
		text-align: right;
	}

	.grantee-text {
		margin-top: 6px;
	}

	.money-section .col-sm-9 {
		width: 63%;
	}
	footer {
		background-color: #000000;
		padding: 35px 18px 30px;
	}
	header {
		background-color: #000000;
		padding: 20px 0px 25px;
	}
	.logo {
		text-align: center;
	}
	.copyright {
		font-size: 92%;
		width: 100%;
	}
	.copyright p {
		font-size: 17px;
		text-align: center;
		color: #ffff;
	}

	.terms-list ul li {
		display: inline-block;
		padding: 0px 10px;
	}

	.terms-list {
		text-align: center;
		width:100%;
	}

	.terms-list ul li a {
		color: #fff;
		font-size: 15px;
	}
	.video-setion-mobile{
		display:none;
	}
	.video-setion{
		display:block;
	}

	@media only screen and (min-width: 0px) and (max-width: 400px) {
	.desktop-tables {
		display: none !important;
	}
	.video-setion{
		display:none;
	}
	.video-setion-mobile{
		display:block;
	}
	 .moneyleft {
		text-align: center;
	}
	.moneyleft img {
		width: 40%;
	}
	.money-section .col-sm-9 {
		width: 100%;
		padding: 0px 30px;
	}
	 .grantee-text p {
		text-align: center;
	}
	.copyright p {
		font-size: 15px;
	   
	}
	 .mobile-tables .table-section .col-sm-4 {
		padding-left: 0px;
		padding-right: 0;
	}   
	}


	@media only screen and (min-width: 401px) and (max-width: 2940px) {
	.mobile-tables {
		display: none !important;
	}
	 .desktop-tables {
		margin-top: 50px;
	}   
	}


	</style>
<?php
	/*Clear Cart*/
	unset($_SESSION['cart']);
	unset($_SESSION['cartcount']);


	$productnames3=array('Male Factor 3 Bottles ');
$sku3=array('MALE-FACTOR');
$price3=array(39.00);
$qty3=array(3);
$shipping3=array(0);
$subscription3=array(0);
$monthly3=array(117);
$ProdImg3 ='https://images.clickfunnels.com/c8/01636b469e4a6bbc7f70091753b97d/3-male-Bottles-2nd-variation.png';

	$productnames6=array('Male Factor 6 Bottles');
$sku6=array('MALE-FACTOR');
$price6=array(29.00);
$qty6=array(6);
$shipping6=array(0);
$subscription6=array(0);
$monthly6=array(174);
$ProdImg6 = 'https://images.clickfunnels.com/0c/0d8c1476fd46cbb10352f48167b878/6-male-bottle-.png';

$productnames1=array('Male Factor 1 Bottles');
$sku1=array('MALE-FACTOR');
$price1=array(49.00);
$qty1=array(1);
$shipping1=array(0);
$subscription1=array(0);
$monthly1=array(49);
$ProdImg6 = 'https://cdn.shopify.com/s/files/1/0013/0731/2174/files/Single_bottle_131d0756-566b-4ba2-b87e-27e40aa9ca5c.png?v=1607087487g';
$_SESSION['secureUrl'] = 'https://secure.liferenu.com/mf-co-v3';

$uturl = $_SERVER['REQUEST_URI'];

$utmvarurl = substr($uturl, strrpos($uturl, '?' )+1)."\n";


if(strpos($uturl, '?') !== false){
 $utmvar = $utmvarurl;
} else{
    $utmvar = '1';
}

	require_once(ROOT . '/includes/page_template_parts/multi-json-order-logic-front.php');
	?>
<header id="headeer">
			<div class="logo">
				<img src="https://funnels.liferenu.com/images/footerlogo.png">
			</div>
		</header>

		<div class="video-setion" id="video-setion">
        <div id="vidalytics_embed_eoizRnu7d2Bi5_VK" style="width: 100%; position:relative; padding-top: 56.25%;"></div>
        <script type="text/javascript">
        (function (v, i, d, a, l, y, t, c, s) {
            y='_'+d.toLowerCase();c=d+'L';if(!v[d]){v[d]={};}if(!v[c]){v[c]={};}if(!v[y]){v[y]={};}var vl='Loader',vli=v[y][vl],vsl=v[c][vl + 'Script'],vlf=v[c][vl + 'Loaded'],ve='Embed';
            if (!vsl){vsl=function(u,cb){
                if(t){cb();return;}s=i.createElement("script");s.type="text/javascript";s.async=1;s.src=u;
                if(s.readyState){s.onreadystatechange=function(){if(s.readyState==="loaded"||s.readyState=="complete"){s.onreadystatechange=null;vlf=1;cb();}};}else{s.onload=function(){vlf=1;cb();};}
                i.getElementsByTagName("head")[0].appendChild(s);
            };}
            vsl(l+'loader.min.js',function(){if(!vli){var vlc=v[c][vl];vli=new vlc();}vli.loadScript(l+'player.min.js',function(){var vec=v[d][ve];t=new vec();t.run(a);});});
        })(window, document, 'Vidalytics', 'vidalytics_embed_eoizRnu7d2Bi5_VK', 'https://quick.vidalytics.com/embeds/t4218U2g/eoizRnu7d2Bi5_VK/');
        </script>
        





		</div>
		<div class="video-setion-mobile">
        <div id="vidalytics_embed__6xdKtBJs6hObjLu" style="width: 100%; position:relative; padding-top: 175%;"></div>
        <script type="text/javascript">
        (function (v, i, d, a, l, y, t, c, s) {
            y='_'+d.toLowerCase();c=d+'L';if(!v[d]){v[d]={};}if(!v[c]){v[c]={};}if(!v[y]){v[y]={};}var vl='Loader',vli=v[y][vl],vsl=v[c][vl + 'Script'],vlf=v[c][vl + 'Loaded'],ve='Embed';
            if (!vsl){vsl=function(u,cb){
                if(t){cb();return;}s=i.createElement("script");s.type="text/javascript";s.async=1;s.src=u;
                if(s.readyState){s.onreadystatechange=function(){if(s.readyState==="loaded"||s.readyState=="complete"){s.onreadystatechange=null;vlf=1;cb();}};}else{s.onload=function(){vlf=1;cb();};}
                i.getElementsByTagName("head")[0].appendChild(s);
            };}
            vsl(l+'loader.min.js',function(){if(!vli){var vlc=v[c][vl];vli=new vlc();}vli.loadScript(l+'player.min.js',function(){var vec=v[d][ve];t=new vec();t.run(a);});});
        })(window, document, 'Vidalytics', 'vidalytics_embed__6xdKtBJs6hObjLu', 'https://quick.vidalytics.com/embeds/t4218U2g/_6xdKtBJs6hObjLu/');
        </script>
        






	</div>


		<div id="offer-div" style="display:none" class="desktop-tables new">
			<div class="table-section">
				<div class="container">
					<div class="row">
						<div class="col-sm-4 fistbottle">
							<div class="price-box">
								<div class="tb-name">
									<h3>SAMPLER PACKAGE</h3>
								</div>
								<div class="boder-img">
									<img src="https://funnels.liferenu.com/images/pmbox_1.svg" style="width:100%;">
									<div class="centered">
										<p>1 Bottle</p>
										<h3>30 DAY SUPPLY</h3>
									</div>
								</div>

								<div class="bottle-img">
                                                                <!---<img class="btlpm1" src="/images/Single_Bottle_pm.png">--->
                                                                 <img class="btlpm1" src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/Single_bottle_131d0756-566b-4ba2-b87e-27e40aa9ca5c.png?v=1607087487">

									<div class="top-left">
										<img src="/images/gsave40.svg">
									</div>
								</div>
								<div class="price-cut">
									<h4>Regular Price:$89</h4>
									<div class="cut-line"></div>
									<h3>Sale Price:$49.00</h3>
								</div>
								<div class="price-each">
									<h3>$49.00 PER BOTTLE</h3>
								</div>

								<div class="free-shop clearfix">
									<div class="left-free">
										<div class="freeimg">
											<img src="https://funnels.liferenu.com/images/icon-box-1.svg">
										</div>
										<div class="free-text">
											<p>FREE Shipping (USA Only)</p>
										</div>
									</div>

									<div class="right-day">
										<div class="freeimg">
											<img src="https://funnels.liferenu.com/images/Gurtantee.svg">
										</div>
										<div class="free-text">
											<p>60 Day Money Back Guarantee</p>
										</div>
									</div>
								</div>
								
								<div class="add-btns clearfix">
							
										<a href="javascript:;"  onclick="addItemredirect('jsondata1',  '1'); openModal('vsl_optin_ns.php')"><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart ></a>
								</div>
								<div class="card-icons">
									<img src="https://funnels.liferenu.com/images/cc-box-1.svg">
								</div>
							</div>
						</div>


						<div class="col-sm-4 bestsller">
							<div class="price-box">
								<div class="tb-name">
									<h3>BEST SELLER</h3>
								</div>
								<div class="boder-img">
									<img src="https://funnels.liferenu.com/images/pmbox_2.svg" style="width:100%;">
									<div class="centered">
										<p>6 Bottle</p>
										<h3>6 MONTH SUPPLY</h3>
									</div>
								</div>

								<div class="bottle-img">
									<!-----<img class="btlpm6" src="/images/6_Bottle_ignite_pm.png">------>
									<img class="btlpm6" src="https://images.clickfunnels.com/0c/0d8c1476fd46cbb10352f48167b878/6-male-bottle-.png">
									<div class="top-left">
										<img src="/images/gsave360.svg">
									</div>
								</div>
								<div class="price-cut">
									<h4>Regular Price:$534</h4>
									<div class="cut-line"></div>
									<h3>Sale Price:$174.00</h3>
								</div>
								<div class="price-each">
									<h3>$29.00 PER BOTTLE</h3>
								</div>

								<div class="free-shop clearfix">
									<div class="left-free">
										<div class="freeimg">
											<img src="https://funnels.liferenu.com/images/icon-box-1.svg">
										</div>
										<div class="free-text">
											<p>FREE Shipping (USA Only)</p>
										</div>
									</div>

									<div class="right-day">
										<div class="freeimg">
											<img src="https://funnels.liferenu.com/images/Gurtantee.svg">
										</div>
										<div class="free-text">
											<p>60 Day Money Back Guarantee</p>
										</div>
									</div>
								</div>



								<div class="add-btns clearfix">
<a href="javascript:;"  onclick="addItemredirect('jsondata6',  '1'); openModal('vsl_optin_ns.php')"><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart ></a>
								</div>
								<div class="card-icons">
									<img src="https://funnels.liferenu.com/images/cc-box-1.svg">
								</div>
							</div>
						</div>


						<div class="col-sm-4 fistbottle">
							<div class="price-box">
								<div class="tb-name">
									<h3>MOST POPULAR</h3>
								</div>
								<div class="boder-img">
									<img src="https://funnels.liferenu.com/images/pmbox_3.svg" style="width:100%;">
									<div class="centered">
										<p>3 Bottle</p>
										<h3>90 DAY SUPPLY</h3>
									</div>
								</div>

								<div class="bottle-img">
									<!-----<img class="btlpm3" src="/images/3_Bottles_pm.png">----->
                                                                        <img class="btlpm3" src="https://images.clickfunnels.com/c8/01636b469e4a6bbc7f70091753b97d/3-male-Bottles-2nd-variation.png">

									<div class="top-left">
										<img src="/images/gsave150.svg">
									</div>
								</div>
								<div class="price-cut">
									<h4>Regular Price:$267</h4>
									<div class="cut-line"></div>
									<h3>Sale Price:$117.00</h3>
								</div>
								<div class="price-each">
									<h3>$39.00 PER BOTTLE</h3>
								</div>

								<div class="free-shop clearfix">
									<div class="left-free">
										<div class="freeimg">
											<img src="https://funnels.liferenu.com/images/icon-box-1.svg">
										</div>
										<div class="free-text">
											<p>FREE Shipping (USA Only)</p>
										</div>
									</div>

									<div class="right-day">
										<div class="freeimg">
											<img src="https://funnels.liferenu.com/images/Gurtantee.svg">
										</div>
										<div class="free-text">
											<p>60 Day Money Back Guarantee</p>
										</div>
									</div>
								</div>
								

								<div class="add-btns clearfix">
<a href="javascript:;" onclick="addItemredirect('jsondata3',  '1'); openModal('vsl_optin_ns.php')"><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart ></a>
								</div>
									
								
								<div class="card-icons">
									<img src="https://funnels.liferenu.com/images/cc-box-1.svg">
								</div>
							</div>
						</div>

					</div>
				</div>
			</div>
		</div>


		<div id="offer-div2" style="display:none" class="mobile-tables">
			<div class="table-section">
				<div class="container">
					<div class="row">

						<div class="col-sm-4 bestsller">
							<div class="price-box">
								<div class="tb-name">
									<h3>BEST SELLER</h3>
								</div>
								<div class="boder-img">
									<img src="https://funnels.liferenu.com/images/pmbox_2.svg" style="width:100%;">
									<div class="centered">
										<p>6 Bottle</p>
										<h3>6 MONTH SUPPLY</h3>
									</div>
								</div>

								<div class="bottle-img">
								<!---<img class="btlpm6" src="/images/6_Bottle_ignite_pm.png">-->
			                                 	<img class="btlpm6" src="https://images.clickfunnels.com/0c/0d8c1476fd46cbb10352f48167b878/6-male-bottle-.png">

									<div class="top-left">
										<img src="/images/gsave360.svg">
									</div>
								</div>
								<div class="price-cut">
									<h4>Regular Price:$534</h4>
									<div class="cut-line"></div>
									<h3>Sale Price:$174.00</h3>
								</div>
								<div class="price-each">
									<h3>$29.00 PER BOTTLE</h3>
								</div>

								<div class="free-shop clearfix">
									<div class="left-free">
										<div class="freeimg">
											<img src="https://funnels.liferenu.com/images/icon-box-1.svg">
										</div>
										<div class="free-text">
											<p>FREE Shipping (USA Only)</p>
										</div>
									</div>

									<div class="right-day">
										<div class="freeimg">
											<img src="https://funnels.liferenu.com/images/Gurtantee.svg">
										</div>
										<div class="free-text">
											<p>60 Day Money Back Guarantee</p>
										</div>
									</div>
								</div>
								
								<div class="add-btns clearfix">
										<a href="javascript:;"  onclick="addItemredirect('jsondata6',  '1'); openModal('vsl_optin_ns.php')"><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart ></a>
								</div>
								<div class="card-icons">
									<img src="https://funnels.liferenu.com/images/cc-box-1.svg">
								</div>
							</div>
						</div>


						<div class="col-sm-4 fistbottle">
							<div class="price-box">
								<div class="tb-name">
									<h3>MOST POPULAR</h3>
								</div>
								<div class="boder-img">
									<img src="https://funnels.liferenu.com/images/pmbox_3.svg" style="width:100%;">
									<div class="centered">
										<p>3 Bottle</p>
										<h3>90 DAY SUPPLY</h3>
									</div>
								</div>

								<div class="bottle-img">
<!-- 									<img class="btlpm3" src="/images/3_Bottles_pm.png"> -->
									<img class="btlpm3" src="https://images.clickfunnels.com/c8/01636b469e4a6bbc7f70091753b97d/3-male-Bottles-2nd-variation.png">
									<div class="top-left">
										<img src="/images/gsave150.svg">
									</div>
								</div>
								<div class="price-cut">
									<h4>Regular Price:$267</h4>
									<div class="cut-line"></div>
									<h3>Sale Price:$117.00</h3>
								</div>
								<div class="price-each">
									<h3>$39.00 PER BOTTLE</h3>
								</div>

								<div class="free-shop clearfix">
									<div class="left-free">
										<div class="freeimg">
											<img src="https://funnels.liferenu.com/images/icon-box-1.svg">
										</div>
										<div class="free-text">
											<p>FREE Shipping (USA Only)</p>
										</div>
									</div>

									<div class="right-day">
										<div class="freeimg">
											<img src="https://funnels.liferenu.com/images/Gurtantee.svg">
										</div>
										<div class="free-text">
											<p>60 Day Money Back Guarantee</p>
										</div>
									</div>
								</div>
								

								<div class="add-btns clearfix">
										<a href="javascript:;"  onclick="addItemredirect('jsondata3',  '1'); openModal('vsl_optin_ns.php')"><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart ></a>
								</div>
								<div class="card-icons">
									<img src="https://funnels.liferenu.com/images/cc-box-1.svg">
								</div>
							</div>
						</div>

						<div class="col-sm-4 fistbottle">
							<div class="price-box">
								<div class="tb-name">
									<h3>SAMPLER PACKAGE</h3>
								</div>
								<div class="boder-img">
									<img src="https://funnels.liferenu.com/images/pmbox_1.svg" style="width:100%;">
									<div class="centered">
										<p>1 Bottle</p>
										<h3>30 DAY SUPPLY</h3>
									</div>
								</div>

								<div class="bottle-img">
<!-- 									<img class="btlpm1" src="https://funnels.liferenu.com/images/Single_Bottle_pm.png"> -->
	                                                                <img class="btlpm1" src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/Single_bottle_131d0756-566b-4ba2-b87e-27e40aa9ca5c.png?v=1607087487">

									<div class="top-left">
										<img src="/images/gsave40.svg">
									</div>
								</div>
								<div class="price-cut">
									<h4>Regular Price:$89</h4>
									<div class="cut-line"></div>
									<h3>Sale Price:$49.00</h3>
								</div>
								<div class="price-each">
									<h3>$49.00 PER BOTTLE</h3>
								</div>

								<div class="free-shop clearfix">
									<div class="left-free">
										<div class="freeimg">
											<img src="https://funnels.liferenu.com/images/icon-box-1.svg">
										</div>
										<div class="free-text">
											<p>FREE Shipping (USA Only)</p>
										</div>
									</div>

									<div class="right-day">
										<div class="freeimg">
											<img src="https://funnels.liferenu.com/images/Gurtantee.svg">
										</div>
										<div class="free-text">
											<p>60 Day Money Back Guarantee</p>
										</div>
									</div>
								</div>
								<!--img class="d-block mx-auto" style="cursor:pointer; width: 100%; max-width:437px" onclick="addItemredirect('jsondata1',  '1'); openModal('vsl_optin_ns.php')" src="/images/subscribe-now-gold-1.png"-->

								<div class="add-btns clearfix">
<a href="javascript:;" onclick="addItemredirect('jsondata1',  '1'); openModal('vsl_optin_ns.php')"><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart ></a>

								</div>
								<div class="card-icons">
									<img src="https://funnels.liferenu.com/images/cc-box-1.svg">
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>


		<div class="money-section" id="mny">
			<div class="container">
				<div class="row">
					<div class="col-sm-3">
						<div class="moneyleft">
							<img src="https://funnels.liferenu.com/images/SilverMoneyBackGauranteeSeal1.png">
						</div>
					</div>
					<div class="col-sm-9">
						<div class="grantee-text">
							<p>LifeRenu Male Factor is backed by money back guarantee for 60 full days from your original purchase. If you're not totally and completely satisfied with this product, your results or your experience in the first 60 days from your purchase simply let us know by calling our toll free number or dropping us an email and we'll give you a full refund within 48 hours of the product being returned. That's right, simply return the product, even empty bottles, anytime within 60 days of your purchase and you'll receive a full, no questions asked refund (less shipping and handling).</p>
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
						<p>Copyright © 2022 LifeRenu - All Rights Reserved</p>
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
	<div class="modal fade" id="ouibounce-modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-body">
        Place your marketing message here!
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-dismiss="modal">No thanks</button>
      </div>
    </div>
  </div>
</div>

 <script>
			var TIME_TO_SHOW_THINGS = 10; // in seconds
			var HIDDEN_CONTENT_ID = 'offer-div';
			var HIDDEN_CONTENT_ID2 = 'headeer';
			var HIDDEN_CONTENT_ID3 = 'mny';
			var EMBED_CODE_ID = 'vidalytics_embed_YAH0EfGI5zwhL_Kd';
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
                            document.getElementById(HIDDEN_CONTENT_ID2).style.display = 'block';
							 document.getElementById(HIDDEN_CONTENT_ID3).style.display = 'block';
			}
		</script>


 <script>
			var TIME_TO_SHOW_THINGS1 = 2590; // in seconds
          var HIDDEN_CONTENT_ID1 = 'offer-div2';
		  	var HIDDEN_CONTENT_ID4 = 'headeer';
			var HIDDEN_CONTENT_ID5= 'mny';
			var EMBED_CODE_ID1 = '2vl4kaExmy3IoTo8';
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
							 document.getElementById(HIDDEN_CONTENT_ID4).style.display = 'block';
							  document.getElementById(HIDDEN_CONTENT_ID5).style.display = 'block';
			}
		</script>

		
</div>

    © 2022 GitHub, Inc.

    Terms
    Privacy
    Security
    Status
    Docs
    Contact GitHub
    Pricing
    API
    Training
    Blog
    About

    © 2022 GitHub, Inc.

    Terms
    Privacy
    Security
    Status
    Docs
    Contact GitHub
    Pricing
    API
    Training
    Blog
    About

