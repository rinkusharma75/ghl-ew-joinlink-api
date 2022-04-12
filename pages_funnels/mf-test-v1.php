<?php $Ouibounce = true; 

$uturl = $_SERVER['REQUEST_URI'];

$utmvarurl = substr($uturl, strrpos($uturl, '?' )+1)."\n";


if(strpos($uturl, '?') !== false){
 $utmvar = $utmvarurl;
} else{
    $utmvar = '1';
}


?>
<?php
	/*Clear Cart*/
	unset($_SESSION['cart']);
	unset($_SESSION['cartcount']);


	$productnames3=array('Male Factor 3 Bottless ');
$sku3=array('Male_factor_test');
$price3=array(39.00);
$qty3=array(3);
$shipping3=array(0);
$subscription3=array(0);
$monthly3=array(117);
$ProdImg3 ='https://images.clickfunnels.com/f5/390eeaf9484db4adace7d132659d1a/3-bottles-copy-2nd-variaon-.png';

$secureurl = 'https://secure.liferenu.com/mf-test-co-v1';
$_SESSION['secureUrl'] = $secureurl;

	require_once(ROOT . '/includes/page_template_parts/multi-json-order-logic-front.php');
?>
<div class="row">
<div class="col-md-4">

<h1>Hello</h1>
</div>
<div class="col-md-4">

<h1>Hello</h1>
</div>

<div class="col-sm-4 fistbottle">
							<div class="price-box">
								<div class="tb-name">
									<h3>SAMPLER PACKAGE</h3>
								</div>
								<div class="boder-img">
									<img src="https://funnels.liferenu.com/images/tabledons1.svg" style="width:100%;">
									<div class="centered">
										<p>1 Bottle</p>
										<h3>1 Month Supply</h3>
									</div>
								</div>

								<div class="bottle-img">
                                                                  <!--<img class="btlss1" src="https://funnels.liferenu.com/images/1-gluco.png"> -->
									<img class="btlss1" src="https://d2saw6je89goi1.cloudfront.net/uploads/digital_asset/file/899026/New_Project_8_.png"> 									 
									<div class="top-left">
										<img src="/images/gsave40.svg">
									</div>
								</div>
								<div class="price-cut">
									<h4>Regular Price:$159</h4>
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
<a href="javascript:;" onclick="addItemredirect('jsondata1', '<?= urlencode($utmvar)?>'); openModal('vsl_optin_ns.php')"><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart ></a>

								</div>
								<div class="card-icons">
									<img src="https://funnels.liferenu.com/images/cc-box-1.svg">
								</div>
							</div>
						</div>
</div>
