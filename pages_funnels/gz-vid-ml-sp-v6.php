<?php $Ouibounce = true; 
$uturl = $_SERVER['REQUEST_URI'];
$utmvarurl = substr($uturl, strrpos($uturl, '?' )+1)."\n";
if(strpos($uturl, '?') !== false){
 $utmvar = $utmvarurl;
} else{
    $utmvar = '1';
}
?>
  
<style>
@import url('https://fonts.googleapis.com/css2?family=Montserrat:&display=swap');
html {
  scroll-behavior: smooth;
}
body {
    font-size: 16px;
    width: 100%;
    font-family: 'Montserrat', sans-serif;
     color: #505050;
}

h1, h2 {
    font-family: 'Montserrat', sans-serif;
}

h3 {
    font-family: 'Montserrat', sans-serif;
}

p {
    font-family: 'Montserrat', sans-serif;
   
}
strong,b {
    color: #505050;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

.premium {
    color: #6cac44;
}

.heading {
    font-family: 'Roboto', sans-serif;
}

	
.tbl-btn {

	margin-top: 50px
}
.tbl-btn a {
    background: #6cac44;
    padding: 13px;
    border-radius: 13px;
    color: white;
    text-decoration: none;
}

.tbl-btn a:hover {
    background-color: #538535;
    transition: 0.6s ease-in-out;
}
	
.btn-wte a {
    background: #fff;
    color: green;
}

.btn-wte a:hover {
    background: #080a0a;
    color: white;
}
	
a.btn-premium {
    text-decoration: none;
    color: white;
}

.btn-sp {
    margin-top: 20px;
}

	.btl-1 img
	{
		width:320px;
	}
	.btl-2 img
	{
		width:305px;
	}
	.btl-3 img
	{
		width:290px;
	}
	.sve-box
	{
background: linear-gradient(to right, #69a544 0%, #528331 100%);
    color: #fff;
    display: flex;
    height: 60px;
    width: 95px;
    justify-content: center;
    align-items: center;
    border-radius: 30px 0px;
    border: 3px solid #fff;
	}
	.sve-box p
	{
		margin: 0;
    font-size: 18px;
    font-weight: 600;
    line-height: 1.2;
    text-align: right;
	}
	.ship-money-img img
	
	{
		width: 270px;
	}
	
@media screen and (max-width: 768px) {
    .heading {
        font-family: 'Roboto', sans-serif;
        font-size: 17px;
        line-height: 1.5rem;
    }
}

.paragraph {
    font-size: 22px;
}

.title-area-detail h2 {
    font-size: 86px;
    color: #6cac44;
    font-weight: bold;
    line-height: 60px;
}

.title-area-detail p {
    font-size: 36px;
    font-weight: normal;
    color: #505050;
}

.h-txt {
    font-weight: 700;
    font-size: 36px;
    color: #505050;
	margin-bottom:20px;
}

.grey-sec-cls p {
    font-weight: normal;
    font-size: 22px;
    line-height: 28px;
    color: #505050;
}
.grey-sec-cls h4{
font-weight: 700;
    font-size: 28px;
    color: #505050;
    margin-top: 0;
    margin-bottom: 20px;
	padding-top: 0 !important;
}

.p-txt-cls {
    font-weight: 500;
    font-size: 28px;
    line-height: 34px;
    color: #505050;
}

.lead-textt {
    font-weight: normal;
    font-size: 28px;
    line-height: 34px;
    color: #505050;
}
.also-txt-h {
  font-weight: bold;
    font-size: 56px;
    color: #6CAC44;
    font-family: 'Roboto', sans-serif;
    line-height: 45px;
}
.action-h {
    font-weight: bold;
font-size: 86px;
text-transform:uppercase;
}

.also-txt-h2 {
    font-weight: bold;
font-size: 36px;
color: #505050;
}
.pro-txt {
    font-weight: bold;
    font-size: 80px;
    text-transform: uppercase;
}

.lead-txt-2 {
    font-size: 22px;
    line-height: 28px;
    color: #505050;
}



.paragraphs {
    font-family: 'Arial', sans-serif;
    font-size: 22px;
}

@media screen and (max-width: 768px) {
    .paragraphs {
        font-family: 'Roboto', sans-serif;
        font-size: 18px;
    }
}

.image {
    background-image: url("../images/image/01.png");
    background-position: center;
    background-repeat: no-repeat;
    background-size: cover;
    height: 520px;
}

@media screen and (max-width: 768px) {
    .image {
        background-image: url("../images/image/02.png");
        background-position: center;
        background-repeat: no-repeat;
        background-size: contain;
        height: 200px;
    }
}
	a.btn-premium-1
	{
		text-decoration: none;
    color: white;
	}
.btn-premium-1 {
    background-color: #6cac44;
    border: none;
    border-radius: 10px;
    color: #fff;
    padding: 10px 30px;
    margin: 10px 0 0 0;
display: inline-block;
}
.btn-premium {
    background-color: #6cac44;
    border: none;
    border-radius: 10px;
    color: #fff;
    padding: 10px 30px;
    margin: 40px 0 0 0;
	    display: inline-block;
}

.grey {
    background-color: #f6f6f6;
}

.contentt h2 {
    font-family: 'Roboto', sans-serif;
    font-size: 85px;
    font-weight: bold;
}

.contentt h3 {
    font-size: 36px;
    font-weight: bold;
    text-align: center;
    margin: 0;
}

@media screen and (max-width: 768px) {
    .contentt h2 {
        font-family: 'Roboto', sans-serif;
        font-size: 40px;
	    text-align: center;
    }

    .contentt h3 {
        
        font-size: 20px;
    }
}

.contents {
    font-size: 36px;
    font-weight: 400;
    text-align: center;
    padding: 20px;
    margin: 0;
    color: #505050;
}

.para-2-cls {
    font-weight: 500;
    font-size: 28px;
    color: #505050;
}

@media screen and (max-width: 768px) {
    .contents {
    font-size: 24px;
    font-weight: normal;
    line-height: 30px;
    }
}

@media screen and (max-width: 768px) {
    .icon {
        margin-top: 24px;
    }
}

.bison h2 {
    font-family: 'Roboto', sans-serif;
    font-size: 70px;
    font-weight: 800;
    font-stretch: normal;
    font-style: normal;
    line-height: normal;
    letter-spacing: 2.58px;
    text-align: center;
    color: #6cac44;
    text-transform: uppercase;
}

.bison p {
  font-size: 36px;
    text-align: center;
}
	.follow
	{
		font-size: 28px;
                font-weight: bold;
		    margin: 0;
	}

@media screen and (max-width: 768px) {
    .bison h2 {
        font-family: 'Roboto', sans-serif;
        font-size: 30px;
        font-stretch: normal;
        font-style: normal;
        line-height: normal;
        letter-spacing: 2.58px;
        text-align: center;
        color: #6cac44;
    }

    .bison p {
        font-family: 'Roboto', sans-serif;
        font-size: 22px;
        text-align: center;
    }
}

@media screen and (max-width: 768px) {
    .follow {
       font-size: 30px;
    line-height: 40px;
    padding-bottom: 20px;
    margin: 0;
    }
}

.divider {
    border-bottom: 1px solid #6cac44;
    width: 30%;
    margin: 0;
}

.divider-1 {
    border-bottom: 3px solid #6CAC44;
    width: 400px;
    margin: 0;
}

.divider-2 {
    border-bottom: 3px solid #6CAC44;
    width: 290px;
    margin: 0;
}

.divider-3 {
    border-bottom: 3px solid #6CAC44;
    width: 470px;
    margin: 0;
}

.stock h2 {
        font-weight: normal;
    font-size: 36px;
}

@media screen and (max-width: 768px) {
    .stock h2 {
       font-family: 'Roboto', sans-serif;
    font-size: 30px;
    font-weight: bold;
    line-height: 36px;
    }
}

.sampler-package h4 {
    font-family: 'Montserrat', sans-serif;
    font-size: 28px;
    font-weight: 800;
    font-stretch: normal;
    font-style: italic;
    line-height: normal;
    letter-spacing: normal;
    text-align: center;
}

.sampler-package p {
    font-family: 'Montserrat', sans-serif;
    font-weight: 800;
    font-stretch: normal;
    font-style: italic;
    line-height: normal;
    letter-spacing: normal;
    text-align: center;
}

.package {
    background-color: #ededed;
    height: 420px;
    border-radius: 15px;
}

.each-cls {
    font-weight: 700;
    font-size: 20px;
}

.add-btn-cls-1 {
    background-color: #fff !important;
    color: #000 !important;
    font-weight: 700 !important;
    font-size: 13px !important;
    text-transform: uppercase;
    text-decoration: none;
    width: 50%;
}

.add-btn-cls {
    font-weight: 700 !important;
    font-size: 13px !important;
    text-transform: uppercase;
    text-decoration: none;
    width: 50%;
}

.tt-rgt {
    text-align: right;
}

.text-rgt {
   text-align: right;
    font-weight: 600;
    font-size: 14px;
    color: #999999;
}

.packages {
    background-color: #639f3f;
    height: 420px;
    border-radius: 15px;
}

.left {
    float: left;
}

.right {
    float: right;
}

.btn-outline-premium {
    background-color: transparent;
    border: 1px solid #6cac44;
    border-radius: 5px;
    color: #6cac44;
    padding: 8px 30px;
    margin: 0;
}

    .btn-outline-premium:hover {
       background-color: #6cac44;
   
    border-radius: 5px;
    color: #fff;
    border: 1px solid #6cac44;
    }

.product-content-space {
    margin: -100px 0 0 0;
}

.product-content-spaces {
    margin: -89px 0 0 0;
}

.product-content-spacess {
    margin: -77px 0 0 0;
}

.faqs h2 {
    font-family: 'Roboto', sans-serif;
    font-size: 85px;
    font-weight: 600;
    color: #6cac44;
}

.faqs h5 {
    font-size: 36px;
    font-weight: 400;
    color: #505050;
}

.faq-sec p {
    font-weight: normal;
    font-size: 22px;
    line-height: 28px;
    color: #505050;
}

.faq-sec h4 {
    font-weight: 700;
    font-size: 28px;
    color: #505050;
}

.page-btn {
    background-color: #6cac44 !important;
    font-size: 18px!important;
    font-weight: 600!important;
    color: #fff!important;
    padding: 5px 20px!important;
}

@media screen and (max-width: 768px) {
    .faqs h2 {
        font-family: 'Roboto', sans-serif;
        font-size: 30px;
        font-weight: 600;
        color: #6cac44;
    }

    @media screen and (max-width: 768px) {
        .reclaim {
            font-size: 16px;
            line-height: 1.5rem;
        }
    }

    .faqs h5 {
        font-family: 'Roboto', sans-serif;
        font-size: 20px;
        font-weight: 400;
    }
}

.btn-glucozine {
    background-color: #6cac44;
    border: none;
    border-radius: 5px;
    color: #fff;
    padding: 8px 20px;
    margin: 0;
}

.footer {
    background-color: #1a1a1a;
    color: #fff;
}

.bi-facebook {
    font-size: 20px;
}

.bi-pinterest {
    font-size: 20px;
}

.bi-youtube {
    font-size: 20px;
}

.bi-instagram {
    font-size: 20px;
}

.text-justify {
    text-align: justify;
}

.footer-sec {
    position: relative;
}

    .footer-sec::after {
        position: absolute;
        content: "";
        background: url(https://cdn.shopify.com/s/files/1/0013/0731/2174/files/footerimg2.png?6944439330559702328);
        width: 45px;
        height: 243px;
        bottom: 0;
        right: 0;
    }

    .footer-sec::before {
        position: absolute;
        content: "";
        background: url(https://cdn.shopify.com/s/files/1/0013/0731/2174/files/footer-img.png?7528416353305181346);
        width: 55px;
        height: 116px;
        bottom: 0;
    }

.footer-bdr {
    border-top: 1px solid #ffffff6e;
    margin: 25px 0;
}

.footer-list {
    margin: 0;
    list-style: none;
    padding: 0;
    margin-top: 20px;
}

    .footer-list li a {
        color: #ffffff;
        text-decoration: none;
        font-size: 15px;
    }

.foot-head {
    font-size: 18px;
    text-transform: uppercase;
    margin-top: 20px;
}

.social-list {
    display: flex;
    list-style: none;
    margin: 0;
    padding: 0;
    margin-top: 20px;
}

    .social-list li a {
        color: #ffffff;
        text-decoration: none;
        font-size: 15px;
    }

.dash-bdr {
    border-top: 2px dashed #A9A9A9;
	width:100%;
}
	.ques-txt
	{
		font-size: 28px;
       font-weight: bold;
	}
	.Sym-sec-head h5
	{
		 font-size: 18px;
  font-weight: bold;
	}
	.start-text
	{
		font-size: 28px;
  font-weight: normal;
	}
	.reclaim
	{
		font-size: 36px;
  font-weight: normal;
		line-height: 40px;
	}
	.sec-3
	{
	padding:40px 0;
	}
	.sec-4
	{
	padding:60px 0;
	}
	.Premium-sec
	{
		padding:60px 0;
	}
	.premium-txt-cls
	{
		font-size: 36px;
  font-weight: normal;
		    margin: 0;
	}
.each-txtt
	{
		font-size: 28px;
  font-weight: normal;
	}
	.pp-txt
	{
         font-size: 36px;
         font-weight: bold;
	}
	.also-hh
	{
	 font-size: 36px;
  font-weight: bold;
	display: flex;
	}
	.also-hh img
	{
		margin-right: 25px;
	}
	.ch-txtt
	{
		font-size: 36px;
  font-weight: bold;
	}
	.product-spc
	{
	    margin-top: 90px;	
	}
	.sale-price-clss
	{
		font-size: 20px;
    font-weight: 600;
    margin-top: 8px;
    margin-bottom: 0;
	}
	sale-price-cls-1
	{
		font-size: 20px;
    font-weight: 600;
    margin-top: 8px;
    margin-bottom: 0;
	}
	.lead
	{
		font-size: 22px;
  font-weight: bold;
	}
	.com-no-txt
	{
		font-size: 28px;
  font-weight: bold;
	}
@media only screen and (min-width: 320px) and (max-width: 940px) {
    .foot-tag {
        width: 100%;
    }
    .title-area-detail h2 {
        font-size:50px;
    }
	.glu-proimg
	{
		margin-top: 50px;
		 width: 100%!important;
	}
	.ampk-image
	{
		width:100% !important;
	}
    .pro-txt {
        font-weight: bold;
        font-size: 50px;
    }
    .d-mob-cls {
        display:none;
    }
	.divider-1,.divider-2,.divider-3 {
		width:100%;
	}
	.para-2-cls {
    font-weight: 500;
    font-size: 16px;
    color: #505050;
}
}

.btn-outline-white {
	background-color: transparent;
    border: 1px solid #fff;
    border-radius: 5px;
    color: #fff;
    padding: 8px 30px;
    margin: 0;
}

.btn-space {
	margin: 30px 0 0 0;
}

.btn-white {
	font-weight: 700 !important;
    font-size: 13px !important;
    text-transform: uppercase;
    text-decoration: none;
    width: 50%;
	background-color: #fff;
    border: none;
    border-radius: 10px;
    color: #000;
    padding: 10px 30px;
    margin: 40px 0 0 0;
}

.btn-white a {
	color: #000;
	text-decoration: none;
}

.btn-white a:hover {
	color: #000;
}

.btn-premium a {
	color: #fff;
	text-decoration: none;
}

.btn-premium a:hover {
	color: #fff;
}
	.dc-image
	
	{
		  width: 100%;
	}
	.ampk-image
	{
		width:50%;
	}
	.glu-proimg
	{
		width:70%;
	}
.social-list li a span
	{
		font-size:22px;
	}
	.certi-image
	{
		width:170px;
	}
	</style>




	<?php
	/*Clear Cart*/
	unset($_SESSION['cart']);
	unset($_SESSION['cartcount']);


$productnames3=array('GLUCOZINE 3 Bottles');
$sku3=array('GLUCOZINE');
$price3=array(39.00);
$qty3=array(3);
$shipping3=array(0);
$subscription3=array(0);
$monthly3=array(117);
$ProdImg3 ='https://funnels.liferenu.com/images/3-gluco.png';

$productnames6=array('GLUCOZINE 6 Bottles');
$sku6=array('GLUCOZINE');
$price6=array(29.00);
$qty6=array(6);
$shipping6=array(0);
$subscription6=array(0);
$monthly6=array(174);
$ProdImg6 = 'https://funnels.liferenu.com/images/6-gluco.png';

$productnames1=array('GLUCOZINE 1 Bottles');
$sku1=array('GLUCOZINE');
$price1=array(49.00);
$qty1=array(1);
$shipping1=array(0);
$subscription1=array(0);
$monthly1=array(49);
$ProdImg6 = 'https://funnels.liferenu.com/images/1-gluco.png';
$_SESSION['secureUrl'] = 'https://secure.liferenu.com/gz-vid-ml-co-v6';



	require_once(ROOT . '/includes/page_template_parts/multi-json-order-logic-front.php');
	?>


		
  <section class="pt-5 pb-5">
        <div class="container">
            <h2 class="contents"><b>The Simply Morning Habit</b> Men Are Using To Supercharge Their Metabolism And Accelerate Their Weight Loss Without Giving Up Any Of Their Favorite Foods Or Spending Hours Exercising…</h2>
            <div class="text-center">
             <div class="dash-bdr mt-4 mb-4"></div>
            </div>
            <div class="row pt-3 align-items-center">
                <div class="col-2">
                    <img src="https://funnels.liferenu.com/images/26.svg"  class="img-fluid">
                </div>
                <div class="col-8">
                    <div class="text-center">
                        <div class="paragraph para-2-cls">All By Adding One Simple<b class="premium"> 30-Second Habit </b> To Their Daily
                            Routine That Flips On What Experts Call <b class="premium">The Metabolic Master Switch…</b></div>
                       
                    </div>
                </div>
                <div class="col-2">
                    <img src="https://funnels.liferenu.com/images/27.svg"  class="img-fluid">
                </div>
            </div>
		<div class="row pt-3  justify-content-center"><a href="#glucozine"> <img src="/images/28.jpeg" class="img-fluid"> </a> </div>
        </div>
    </section>

    <section class="grey pt-5 pb-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-8">
                    <div class="ques-txt">Did You Know That A <strong>Slowing Of Your Metabolism  </strong>and a 
                         <strong>Reduced Ability To Burn Fat </strong> <b class="premium">Is Caused By Insulin Resistance?</b></div>
                </div>
                <div class="col-4">
                    <img src="https://funnels.liferenu.com/images/question-mark.svg"  class="right" width="50" height="50">
                </div>
            </div>
        </div>
    </section>

    <section class=" sec-3">
        <div class="container">
            <h4>Here's The 7 Problems...</h4>
            <div class="row pt-5">
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-2">
                            <img src="https://funnels.liferenu.com/images/num-v6-01.svg"  class="img-fluid">
                        </div>
                        <div class="col-10">
                            <div class="paragraph ">According to the <b class="premium">Cleveland Clinic</b>, 
                                Insulin Resistance And Fat Accumulation <strong>Accelerate As We
                                Close In On 40.</strong>  </div>
                        </div>
                    </div>
                    <div class="row pt-5">
                        <div class="col-2">
                            <img src="https://funnels.liferenu.com/images/num-v6-02.svg"  class="img-fluid">
                        </div>
                        <div class="col-10">
                            <div class="paragraph">Research Shows That <strong> 40% Of Young Adults</strong>  Are Insulin Resistant.</div>
                        </div>
                    </div>
                    <div class="row pt-5">
                        <div class="col-2">
                            <img src="https://funnels.liferenu.com/images/num-v6-03.svg"  class="img-fluid">
                        </div>
                        <div class="col-10">
                            <div class="paragraph">Nearly <strong> 50% Of Adults</strong>  Over 40 Have Insulin Resistance.</div>
                        </div>
                    </div>
                    <div class="row pt-5">
                        <div class="col-2">
                            <img src="https://funnels.liferenu.com/images/num-v6-04.svg"  class="img-fluid">
                        </div>
                        <div class="col-10">
                            <div class="paragraph">Most People Believe Insulin And Blood Sugar Issues Are Only For 
                                Diabetics <strong> (NOT TRUE)</strong> .</div>
                        </div>
                    </div>
                    <div class="row pt-5">
                        <div class="col-2">
                            <img src="https://funnels.liferenu.com/images/num-v6-05.svg"  class="img-fluid">
                        </div>
                        <div class="col-10">
                            <div class="paragraph"><b class="premium">The Standard American Diet (SAD)</b> 
                                <strong> Has Caused A Massive Spike </strong> In Both The Incidence Rates
                                     Of Insulin Resitance And Obesity.</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-2">
                            <img src="https://funnels.liferenu.com/images/num-v6-06.svg"  class="img-fluid">
                        </div>
                        <div class="col-10">
                            <div class="paragraph">Insulin Resistance <strong> Turns Off</strong>  The Metabolic MasterSwitch.</div>
                        </div>
                    </div>
                    <div class="row pt-5">
                        <div class="col-2">
                            <img src="https://funnels.liferenu.com/images/num-v6-07.svg"  class="img-fluid">
                        </div>
                        <div class="col-10">
                            <div class="paragraph"><strong> Fat Storage </strong> Is Primarily Driven<br>
                                By Insulin.</div>
                        </div>
                    </div>
                    <div class="row pt-5">
                        <div class="col-2">
                            <img src="https://funnels.liferenu.com/images/num-v6-08.svg"  class="img-fluid">
                        </div>
                        <div class="col-10">
                            <div class="paragraph"><strong> Diabetes, High Blood Pressure, Cardiovascular Disease</strong>  
                                And<strong>  Obesity</strong>  Are All Linked To Insulin Resistance.</div>
                        </div>
                    </div>
                    <div class="row pt-5">
                        <div class="col-2">
                            <img src="https://funnels.liferenu.com/images/num-v6-09.svg"  class="img-fluid">
                        </div>
                        <div class="col-10">
                            <div class="paragraph">Without Optimized Insulin Sensitivity And Balanced Blood Sugar  <strong>Weight
                                 Loss Is Virtually Impossible. </strong></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="grey sec-4">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <div class="text-center">
                        <img src="https://funnels.liferenu.com/images/DC_Fawcett.png"  class="img-fluid dc-image" >
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="pt-5">
                        <div class="  lead-textt">Research Shows That Having A Healthy Blood Sugar And Optimized Insulin Sensitivity <b>Is The Key To A Faster And More Efficient Metabolism, Less Fat Storage, And More Usable Energy…</b></div>
                      <div class="dash-bdr mt-4 mb-4"></div>
                        <div class="lead-txt-2">DC Fawcett uses <b class="premium">Glucozine</b> every day to keep his blood sugar low and his insulin sensitivy high to stay lean year round while eating whatever he wants.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="pt-5 pb-5" id="glucozine">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2 class="premium pro-txt">Glucozine</h2>
                    <div class="paragraph">By <b class="premium">LIFERENU</b> is a thoroughly research-backed blend of natural herbs,
                         vitamins, and minerals that have been clinically proven to
                      <strong> promote improved insulin sensitivity,  healthy blood sugar </strong>  and an optimized fat burning metabolism by stimulating the production of <b class="premium">AMPK</b>, an enzyme often referred to as the Metabolic Masterswitch due to its ability to  burn fat and keep your body from storing more.</div>
                    
                    <div class="btn-sp">
                      <a class="btn-premium-1 mb-3" href="#tbl-offr">Buy Now</a>
                    </div>

                </div>
                <div class="col-md-6">
                    <div class="text-center">
                        <img src="/img/glucozine-single-image.svg"   class="img-fluid glu-proimg">
                    </div>
                </div>
            </div>
            <div class="text-center">
               <div class="dash-bdr mt-5 mb-5"></div>
            </div>
            <div class="row">
                <div class="col-md-4 pt-4">
                    <img src="https://funnels.liferenu.com/images/Glocozine-v29.svg"  class="img-fluid">
                </div>
                <div class="col-md-8 pt-4">
                    <div class="paragraph"><b class="premium">Glucozine</b> has been used by over 16,976 men to turn on their Metabolic Masterswitch, resulting in a <b>faster</b> and <b>more efficient metabolism, accelerated weight loss, improved energy and less accumulation of fat.</b></div>
                </div>
            </div>
        </div>
    </section>

    <section class="grey pt-5 pb-5 Sym-sec-head">
        <div class="container">
            <div class="text-center">
                <h2 class="h-txt"><b class="premium">The Symptoms</b> Of Insulin Resistance And Poor  <br />Blood Sugar Control</h2>
                  <div class="paragraph p-txt-cls mb-4">Signs That YOUR <strong> Metabolic Masterswitch Is Off </strong>Due To Insulin Resistance</div>
            </div>
          
            <div class="row pt-5">
                <div class="col-md-3">
                    <div class="text-center">
                        <img src="/img/weight-gain.svg" class="img-fluid">
                        <h5 class="pt-3">Uncontrollable Weight Gain, Especially Around Your Belly</h5>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <img src="/img/loss.svg"  class="img-fluid">
                        <h5 class="pt-3">Loss of Energy And A Lack<br>
                            Of Stamina</h5>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <img src="/img/constant-craving.svg"  class="img-fluid">
                        <h5 class="pt-3">Constant Cravings And Feelings Of Hunger</h5>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <img src="/img/difficulty-concentrating.svg"  class="img-fluid">
                        <h5 class="pt-3">Difficulty<br>
                            Concentrating</h5>
                    </div>
                </div>
            </div>
            <div class="row pt-5">
                <div class="col-md-3">
                    <div class="text-center">
                        <img src="/img/frequent-urination.svg"  class="img-fluid">
                        <h5 class="pt-3">Increased Or<br>
                            Frequent Urination</h5>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <img src="/img/healing-infection.svg"  class="img-fluid">
                        <h5 class="pt-3">Frequent Or Slow<br>
                            Healing Infections</h5>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <img src="/img/depression.svg"  class="img-fluid">
                        <h5 class="pt-3">Depression</h5>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <img src="/img/fatigue.svg"  class="img-fluid">
                        <h5 class="pt-3">Fatigue</h5>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="pt-5 pb-5">
        <div class="container">
            <div class="row mb-5">

                <div class="col-md-6">
                    <div class="title-area-detail ">
                        <h2>GLUCOZINE</h2>

                    </div>
                </div>
                <div class="col-md-6">
                    <div class="title-area-detail ">
                        <p>Starts Where Most <strong>Blood Sugar
                         
                            Supplements </strong>End...</p>
                    </div>
                </div>
            </div>
            
            <div class="row pb-5   align-items-center">
                <div class="col-md-2">
                    <img src="https://funnels.liferenu.com/images/glucozine-fat-img.svg"  class="img-fluid">
                </div>
                <div class="col-md-10">
                    <div class="start-text pt-3">Having a healthy blood sugar and optimal insulin sensitivity is the secret to a 
                      <strong>  fast and efficient fat burning metabolism.</strong> Especially in men.</div>
                </div>
            </div>
            <div class="row align-items-center">
                <div class="col-md-2">
                    <img src="https://funnels.liferenu.com/images/glucozine-30age.svg"  class="img-fluid">
                </div>
                <div class="col-md-10">
                    <div class="start-text">And as you age, <strong> your body’s sensitivity to insulin decreases</strong> making 
                        you more susceptible to <strong>weight gain</strong>. It also leads to blood sugar irregularities and low energy levels.</div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="row">
                <div class="col-2">
                    <div class="pt-2">
                        <img src="https://funnels.liferenu.com/images/ampk-right.svg"  class="img-fluid">
                    </div>
                </div>
                <div class="col-8">
                    <div class="text-center">
                        <img src="https://funnels.liferenu.com/images/glucozine-ampk.svg"  class="img-fluid">
                    </div>
                </div>
                <div class="col-2">
                    <div class="pt-2">
                        <img src="https://funnels.liferenu.com/images/ampk-left.svg"  class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="pt-5 pb-5">
        <div class="container">
            <div class="paragraph pt-3"><span class="premium"> Glucozine</span> was specifically formulated to support and enhance healthy blood sugar levels and insulin sensitivity by activating an enzyme called <span class="premium"> AMPK</span>. This enzyme often <b>referred to as the Metabolic Masterswitch ramps up your body’s ability to burn fat and blocks it from storing it.</b></div>
            <div class="text-center pt-5">
                <img src="https://funnels.liferenu.com/img/ampk-product.svg"  class="img-fluid ampk-image">
            </div>
            <div class="paragraph pt-5"><b>It’s a natural blend of proven vitamins, minerals, and herbs</b> designed to optimize insulin and balance blood sugar by <span class="premium"> activating AMPK</span>, your <i> Metabolic Masterswitch.</i></div>
            <div class="text-center pt-5">
                <img src="https://funnels.liferenu.com/images/glu-v7--06.svg"  class="img-fluid">
            </div>
            <div class="paragraph pt-5">And because it helps <strong>your body burn MORE fat</strong> , it also gives you an 
                extra <strong> boost of sustainable energy </strong> that you can use<strong>  to power through</strong>  your<strong>  day</strong>  and your<strong>  night</strong> .</div>
            <div class="text-center btn-sp">
                <a class="btn-premium mb-3" href="#tbl-offr">Get your Glucozine Now!</a>
            </div>
        </div>
    </section>

    <section class="grey pt-5 pb-5 grey-sec-cls">
        <div class="container">
            <h2 class="text-center reclaim"><b>Reclaim Your Life</b>, Reset Your<br>
                Metabolism And Achieve Your <br>Ideal Body
                With <b class="premium">Gucozine</b></h2>
            <div class="row pt-5">
                <div class="col-md-2">
                    <img src="/images/Reclaim-1.svg" class="img-fluid">
                </div>
                <div class="col-md-10">
                    <h4 class="pt-3">Naturally Shift Your Body Into Fat Burning Mode</h4>
                    <div><p><b class="premium">Glucozine</b> was specifically designed to <b>enhance and optimize</b> 
                        the delicate <b>balance between blood sugar and insulin</b> and in doing so discourage fat
                         accumulation while speeding up the conversion of stored fat into usable energy by turning 
                        on your Metabolic Master Switch. </p></div>
                </div>
            </div>
            <div class="row pt-3">
                <div class="col-md-2">
                    <img src="/images/Reclaim-2.svg"  class="img-fluid">
                </div>
                <div class="col-md-10">
                    <h4 class="pt-3">Gives You Back Control Of Your Metabolism</h4>
                    <div><p>There’s nothing that says I’m a vibrate, healthy man and I’m in control of my 
                        life more than a lean, <strong> fit and energetic body.</strong> 
                        And <span class="premium"> Glucozine</span> delivers by<strong> rebooting your 
                        metabolism</strong> through the activation of your <i> Metabolic Master Switch</i>.</p> </div>
                </div>
            </div>

            <div class="row pt-3">
                <div class="col-md-2">
                    <img src="/images/Reclaim-3.svg"  class="img-fluid">
                </div>
                <div class="col-md-10">
                    <h4 class="pt-3">Boosts Stamina</h4>
                    <div><p>There’s nothing more important for sustained energy and stamina than optimized <b>insulin
                         sensitivity</b> and <b>healthy blood sugar</b>. And <b class="premium">Glucozine</b>
                         has you covered. Studies show that the ingredients in <b>Glucozine boost stamina</b>
                         by improving the conversion of stored fat into usable energy.</p> </div>
                </div>
            </div>
            <div class="row pt-3">
                <div class="col-md-2">
                    <img src="/images/Reclaim-4.svg"  class="img-fluid">
                </div>
                <div class="col-md-10">
                    <h4 class="pt-3">Restores Healthy Blood Sugar Levels</h4>
                    <div><p>First,<span class="premium"> Glucozine </span>is not just a blood sugar supplement. Instead, 
                        it was designed to help activate <span class="premium">AMPK </span> which is also known as
                         the Metabolic Master Switch, an internal <strong> metabolism and fat
                         burning trigger</strong> that helps regulate insulin sensitivity. </p></div>
                </div>
            </div>
            <div class="row pt-3">
                <div class="col-md-2">
                    <img src="/images/Reclaim-5.svg"  class="img-fluid">
                </div>
                <div class="col-md-10">
                    <h4 class="pt-3">Lowers Blood Sugar Naturally</h4>
                    <div><p>When blood sugar remains high, <strong> insulin resistance </strong> sets in. Once it does, 
                       <strong> blood sugar spikes</strong> and crashes are common as are out of control food cravings and
                       <strong>  intense feelings of hunger</strong>. Glucozine goes to work to rid your body of blood 
                        sugar and <strong>improves insulin sensitivity</strong>, resulting in a more efficient and more
                         effective fat burning metabolism and the activation of your <i>Metabolic Master Switch.</i> </p> </div>
                </div>
            </div>
            <div class="row pt-3">
                <div class="col-md-2">
                    <img src="/images/Reclaim-6.svg"  class="img-fluid">
                </div>
                <div class="col-md-10">
                    <h4 class="pt-3">Reduces Cravings</h4>
                    <div><p>One of the biggest problems when it comes to trying to eat healthy is
                         the constant cravings you experience and the <b>uncontrollable feelings of hunger.</b>
                         With <b class="premium">Glucozine</b>, you won’t have to constantly fight against 
                        your cravings or your hunger because with lower blood sugar and better insulin response,
                         hunger hormones will be kept in check.</p> </div>
                </div>
            </div>
        </div>
    </section>

    <section class="Premium-sec">
        <div class="container">
            <div class="text-center">
                <h2 class="premium-txt-cls"><b class="premium">Premium Ingredients</b> That Deliver<br>
                    Premium Results</h2>
                <p class="each-txtt mt-5 mb-5">Each ingredient in <b class="premium">Glucozine</b> was carefully selected for its research <br>
			backed ability to   <b>support healthy blood sugar and improve insulin <br>
			sensitivity by boosting AMPK levels</b>
                    and flipping on the <i>Metabolic Master Switch</i> .</p>
                <div class="image-cls">
                    <img src="/images/Gluco-Premium Ingredients-01.png" class="img-fluid" />
                </div>
                
                <div class="btn-sp">
                <a class="btn-premium" href="#tbl-offr">Buy Now</a>
                </div>
            </div>
        </div>
    </section>

    <section class="grey pt-5 pb-5 grey-secc">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="contentt">
                        <h2 class="premium">GLUCOZINE</h2>
                        <h3>INGREDIENTS</h3>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="text-center icon">
                        <img src="/images/glucozine-01.svg"  class="img-fluid">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="dash-bdr mt-5 mb-3"></div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="pt-4">
                        <img src="/images/traacs-logo.svg"  width="200" height="70">
                        <h2 class="pt-3 pp-txt">Chromium Nicotinate Glycinate Chelate</h2>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="pt-5">
                        <p class="paragraphs">One of the biggest problems when it comes to trying to eat healthy is the constant cravings you experience and the uncontrollable feelings of hunger.  With <b class="premium">Glucozine</b>, <b>you won’t have to constantly fight against your cravings or your hunger</b> because with lower blood sugar and better insulin response, hunger hormones will be kept in check.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="dash-bdr mt-5 mb-3"></div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="pt-5">
                        <img src="/images/traacs-logo.svg"  width="200" height="70">
                        <h2 class="pt-3 pp-txt">Zinc Bisglycinate Chelate</h2>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="pt-5">
                        <p class="paragraphs">Zinc is another powerful <b>AMPK boosting</b> mineral and TRAACS® Zinc is a premium quality zinc with a higher absorption rate than other forms of zinc. Taking Zinc has long been associated with <b>better insulin sensitivity</b> and <b>blood sugar control</b>, resulting in a <b>faster metabolism</b>.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="dash-bdr mt-5 mb-3"></div>
            </div>
            <div class="row pb-4">
                <div class="col-md-6">
                    <div class="pt-5">
                        <img src="/images/traacs-logo.svg"  width="200" height="70">
                        <h2 class="pt-3 pp-txt">Manganese Bisglycinate Chelate</h2>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="pt-5">
                        <p class="paragraphs">Manganese has long been associated with improved insulin sensitivity, It <b>activates AMPK</b> and it helps <b>boost thryoid function too</b>.</p>
                    </div>
                </div>
            </div>
         <div class="row">
                <div class="dash-bdr mt-5 mb-3"></div>
            </div>
            <div class="row pb-4">
                <div class="col-md-6">
                    <div class="pt-5">
                        <img src="/images/traacs-logo.svg" width="200" height="70">
                        <h2 class="pt-3 pp-txt">Vanadium Nicotinate Glycinate</h2>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="pt-5">
                        <p class="paragraphs">Vanadium has a very powerful effect on insulin due to its effect on beta cells. <b>Beta cells are the cells in your pancreas that produce insulin.</b> </p>
                    </div>
                </div>
            </div>
             <div class="row">
                <div class="dash-bdr mt-5 mb-3"></div>
            </div>
            <div class="row pb-4">
                <div class="col-md-6">
                    <div class="pt-5">
                        <img src="/images/intgre-02.svg"  class="img-fluid">
                        <h2 class="pt-3 pp-txt">Berberine</h2>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="pt-5">
                        <p class="paragraphs">Berberine is a plant <b>phytonutrient</b> and it supports healthy cellular response to insulin, allowing our cells to burn sugar optimally. It also supports <b>healthy glycolysis</b>, which means it helps the body <b>break down sugars</b> inside cells. Healthy blood sugar control means better insulin control and better insulin control means a <b>faster and more efficient metabolism.</b></p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="dash-bdr mt-5 mb-3"></div>
            </div>
            <div class="row pb-4">
                <div class="col-md-6">
                    <div class="pt-5">
                        <img src="/images/intgre-03.svg"  class="img-fluid">
                        <h2 class="pt-3 pp-txt">Vanadium Nicotinate Glycinate</h2>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="pt-5">
                        <p class="paragraphs">Vanadium has a very powerful effect on insulin due to its effect on beta cells. <b>Beta cells</b> are the cells in your pancreas that produce insulin. </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="pt-5 pb-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h2 class="premium pt-3 also-txt-h ">GLUCOZINE</h2>
                </div>
                <div class="col-md-4">
                    <h2 class="pt-3 also-txt-h2">ALSO CONTAINS</h2>
                </div>
                <div class="col-md-4">
                    <div class="pt-3">
                        <img src="/images/plus-04.svg"  width="200" height="50">
                    </div>
                </div>
            </div>
           <div class="row">
                <div class="dash-bdr mt-5 mb-3"></div>
            </div>
            <div class="row pt-3">
                <div class="col-md-7">
                    <div class="h4 also-hh">
                        <img src="/images/Grape-05.svg" >
                        Grape Seed Extract In The Form Of ORAC-15M™</div>
                </div>
                <div class="col-md-5">
                    <p class="paragraph">Grape seed extract acts as a <b>powerful antioxidant</b> protecting beta cells from harmful free
			    radicals and it triggers the activation of AMPK.<span class="premium"> ORAC-15M™ </span> is a <b>patented form</b> of Grape Seed Extract.</p>
                </div>
            </div>
          <div class="row">
                <div class="dash-bdr mt-3 mb-3"></div>
            </div>
            <div class="row pt-3">
                <div class="col-md-7">
                    <div class="h4 also-hh">
                        <img src="/images/Grape-06.svg" >
                       Gymnema Sylvestre (Leaf) Extract</div>
                </div>
                <div class="col-md-5">
                    <p class="paragraph">Gymnema Sylvestre has been clinically proven to help to decrease body weight and balance blood sugar.</p>
                </div>
            </div>
           <div class="row">
                <div class="dash-bdr mt-3 mb-3"></div>
            </div>
            <div class="row pt-3">
                <div class="col-md-7">
                    <div class="h4 also-hh">
                        <img src="/images/Grape-07.svg" >
                        Alpha Lipoic <br> Acid</div>
                </div>
                <div class="col-md-5">
                    <p class="paragraph">Research shows that Alpha Lipioc Acid increases AMPK activity resulting in better insulin sensitivity and improved glucose and fat metabolism.</p>
                </div>
            </div>
          <div class="row">
                <div class="dash-bdr mt-3 mb-3"></div>
            </div>
            <div class="row pt-3">
                <div class="col-md-7">
                    <div class="h4 also-hh">
                        <img src="/images/Grape-08.svg" >
                        White Mulberry <br> (Leaf) Extract</div>
                </div>
                <div class="col-md-5">
                    <p class="paragraph">Mulberry Leaf Extract has also been shown to have powerful AMPK activating effects.</p>
                </div>
            </div>
            <div class="text-center btn-sp">
                <a class="btn-premium mb-3" href="#tbl-offr">Get your Glucozine Now!</a>
            </div>
        </div>
    </section>

    <section class="grey pt-5 pb-5">
        <div class="container">
            <div class="bison">
                <h2>Your Action Plan</h2>
                <p>Here's What Your <b>Next 30 Days</b><br>
                    Look Like With <b class="premium">Glucozine</b></p>
            </div>
            <div class="row pt-5 pb-5">
                <div class="col-md-6">
                    <div class="h2 follow">FOLLOW THE STEPS,<br>
                        SEE THE RESULTS.</div>
                </div>
                <div class="col-md-6">
                    <div class="text-center">
                        <img src="/images/follow-09.svg" class="img-fluid">
                    </div>
                </div>
            </div>
            <div class="row pt-5">
                <div class="col-md-2">
                    <div class="pb-3">
                        <img src="/images/ICON1.svg"  width="100" height="100">
                    </div>
                </div>
                <div class="col-md-10">
                    <h4 class="ch-txtt">Choose Your Package</h4>
                    <div class="divider-1"></div>
                    <p class="paragraph pt-3">Choose One of Our <b>Deeply Discounted Packages</b> of <span class="premium"> Glucozine.</p>
                </div>
            </div>
            <div class="row pt-5">
                <div class="col-md-2">
                    <div class="pb-3">
                        <img src="/images/ICON2.svg"  width="100" height="100">
                    </div>
                </div>
                <div class="col-md-10">
                    <h4 class="ch-txtt">Stay Consistent</h4>
                    <div class="divider-2"></div>
                    <p class="paragraph pt-3">Consistency truly is key with supplementation. <b>Correcting real issues takes real time.</b> Our Glucozine customers feel real results within the first 30 days and keep taking it every day to maintain those results.</p>
                </div>
            </div>
            <div class="row pt-5">
                <div class="col-md-2">
                    <div class="pb-3">
                        <img src="/images/ICON3.svg"  width="100" height="100">
                    </div>
                </div>
                <div class="col-md-10">
                    <h4 class="ch-txtt">Reclaim Your Metabolism</h4>
                    <div class="divider-3"></div>
                    <p class="paragraph pt-3">
                        After going through <b>a full 30 days</b> with <b class="premium">Glucozine</b>, you will begin to support a faster metabolism, better blood sugar control, enhanced insulin sensitivity, a surge of real energy, and an engaged and activated Metabolic Master Switch.
                        <b>Or your money back!</b>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="pt-5 pb-5">
        <div class="container">
            <div class="text-center stock">
                <h2><b class="premium">Stock Up</b> and <b>Save Today</b> To Reclaim<br>
                    Your Body, Mind, Energy, And<br>
                    Supercharge Your Metabolism!</h2>
            </div>
            <div class="row pt-5">
                <div class="col-md-4 pt-3">
                    <div class="sampler-package">
                        <h4>Sampler Package</h4>
                        <p>1 Bottle - <b>1 Month Supply</b></p>
                    </div>
                    <div class="text-center btl-1">
                        <img src="/img/gluco-pro-1-bottle.svg" class="img-fluid">
                    </div>
                    <div class="package">
                        <div class="product-content-space px-4 pt-5">
                            <div class="product-spc">
                                <div class="left pt-4">
                                   <!-- <img src="/img/save-tag-10.jpeg"  class="img-fluid">-->
					<div class="sve-box">
						<p>Save <br> $40 </p>
					</div>
                                </div>
                                <div class="right pt-4">
                                    <div class="text-rgt">Regular Price: $89</div>
                                    <h4 class="sale-price-clss">Sale Price: <b class="premium">$49</b></h4>
                                </div>
                            </div>
                            <button type="button" class="btn-outline-premium w-100 mt-4 each-cls">$49 Each</button>
                            <div class="text-center pt-3 ship-money-img">
                                <img src="/img/free-ship-money-icon.svg"  class="img-fluid">
                            </div>
                            <div class="text-center tbl-btn">
		          <a href="javascript:;" onclick="addItemredirect('jsondata1', '<?= urlencode($utmvar)?>'); openModal('vsl_optin_ns.php')""><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart ></a>
                                </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 pt-3" id="tbl-offr">
                    <div class="sampler-package">
                        <h4>Best Seller</h4>
                        <p>6 Bottles - <b>6 Month Supply</b></p>
                    </div>
                    <div class="text-center btl-2">
                        <img src="/img/gluco-pro-6-bottle.svg"  class="img-fluid">
                    </div>
                    <div class="packages">
                        <div class="product-content-spaces px-4 pt-5">
                           <div class="product-spc">
                                <div class="left pt-4">
                                <!--    <img src="/img/save-tag-11.jpg"  class="img-fluid"> -->
											  <div class="sve-box">
						<p>Save <br> $360 </p>
					</div>
                                </div>
                                <div class="right pt-4">
                                    <div class="text-white tt-rgt">Regular Price: $534</div>
                                    <h4 class="text-white sale-price-cls-1">Sale Price: <b class="text-white">$174</b></h4>
                                </div>
                            </div>
                            <button type="button" class="btn-outline-white w-100 btn-space each-cls">$29 Each</button>
                            <div class="text-center pt-3 ship-money-img">
                                  <img src="/img/free-ship-money-icon-white.svg"  class="img-fluid">
                            </div>
                           <div class="text-center tbl-btn btn-wte">
                           <a href="javascript:;"  onclick="addItemredirect('jsondata6', '<?= urlencode($utmvar)?>'); openModal('vsl_optin_ns.php')""><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart ></a>
                               </div> 
                        </div>
                    </div>
                </div>
                <div class="col-md-4 pt-3">
                    <div class="sampler-package">
                        <h4>Most Popular</h4>
                        <p>3 Bottle - <b>3 Month Supply</b></p>
                    </div>
                    <div class="text-center btl-3">
                        <img src="/img/gluco-pro-3-bottle.svg"  class="img-fluid">
                    </div>
                    <div class="package">
                        <div class="product-content-spacess px-4 pt-5">
                         <div class="product-spc">
                                <div class="left pt-4">
					<div class="sve-box">
						<p>Save <br> $150 </p>
					</div>
                                 <!--   <img src="/img/save-tag-12.jpeg" class="img-fluid"> -->
                                </div>
                                <div class="right pt-4">
                                    <div class="text-rgt">Regular Price: $267</div>
                                    <h4 class="sale-price-clss">Sale Price: <b class="premium">$117</b></h4>
                                </div>
                            </div>
                            <button type="button" class="btn-outline-premium w-100 mt-4 each-cls">$39 Each</button>
                            <div class="text-center pt-3 ship-money-img">
                                 <img src="/img/free-ship-money-icon.svg"  class="img-fluid">
                            </div>
                            <div class="text-center tbl-btn">
                            <a href="javascript:;" onclick="addItemredirect('jsondata3', '<?= urlencode($utmvar)?>'); openModal('vsl_optin_ns.php')""><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart ></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row pt-5">
                <div class="col-md-6 pb-5">
                    <div class="left">
                        <img src="/img/secure-pay-14.svg"  class="img-fluid">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="right">
                        <img src="/img/we-accepet-15.png"  class="img-fluid">
                    </div>
                </div>
            </div>
            <div class="row pt-5">
                <div class="col-md-3">
                    <img src="/img/satisfication-100.png"  class="img-fluid certi-image">
                </div>
                <div class="col-md-9">
                    <p class="paragraph pt-3">At <span class="premium"> LIFERENU</span>, we don't just promise, but <b>we guarantee you</b> that Glucozine is a <b>natural supplement</b> with safe, clinicly-dosed nutrients precisely formulated from a quality ingredient database with independent and peer-reviewed studies proving their effectiveness.</p>
                </div>
            </div>
            <div class="row pt-5">
                <div class="col-md-3">
                    <img src="/img/money-back-60-DAYS.png"  class="img-fluid certi-image">
                </div>
                <div class="col-md-9">
                    <p class="paragraph pt-3">Due to this, we are quite confident <b class="premium">Glucozine</b> <b>will help you</b>, but if for absolutely any reason you wish to return it within <b>60 days</b>, just <span class="premium">give us a call</span>  or <span> send us an email</span>  and we will not only refund your order in full, but <b>we will also give you continued advice and support</b> on what other options may help you achieve the benefits you are looking for. </p>
                </div>
            </div>
            <div class="text-center mt-5">
                <img src="/img/03.png"  class="img-fluid">
                <div class="lead pt-4">
                    “At the end of the day,
                    <br>
                    We only want your money <b>if you are happy with the experience you paid for”</b>.
                </div>
            </div>
        </div>
    </section>

    <section class="grey pt-5 pb-5">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <div class="com-no-txt"><b class="premium">No Compromises</b> In Any Way, <b>Ever</b>.</div>
                    <img src="/img/15.svg" class="img-fluid">
                </div>
                <div class="col-md-9">
                    <p class="paragraph"><b>You won’t find</b> harmful chemicals, artificial colors, artificial flavors and sweeteners, preservatives, or added sugar in any of our products.</p>
                    <p class="paragraph"><b>You also won't find</b> any herbicides, pesticides, wheat, gluten, corn, lactose, sucrose, dextrose, egg, or peanuts either.</p>
                    <p class="paragraph"><b>In other words,</b> <b class="premium">Glucozine</b> <b>is suitable for helping every man on Earth.</b></p>
                </div>
            </div>
            <div class="row pt-3">
                <div class="col-md-3">
                    <div class="text-center">
                        <img src="/img/com-16.svg"  class="img-fluid">
                        <h4>Sugar Free</h4>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <img src="/img/com-17.svg"  class="img-fluid">
                        <h4>Pesticide Free</h4>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <img src="/img/com-18.svg"  class="img-fluid">
                        <h4>Egg Free</h4>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <img src="/img/com-19.svg"  class="img-fluid">
                        <h4>Gluten Free</h4>
                    </div>
                </div>
            </div>
            <div class="row pt-3">
                <div class="col-md-3">
                    <div class="text-center">
                        <img src="/img/com-20.svg"  class="img-fluid">
                        <h4>Dairy Free</h4>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <img src="/img/com-21.svg"  class="img-fluid">
                        <h4>Peanut Free</h4>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <img src="/img/com-22.svg"  class="img-fluid">
                        <h4>Soy Free</h4>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <img src="/img/com-23.svg"  class="img-fluid">
                        <h4>Nut Free</h4>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="pt-5 pb-5 faq-sec">
        <div class="container">
            <div class="faqs text-center">
                <h2>FAQ’S</h2>
                <h5>Frequently Asked Questions</h5>
            </div>
           <div class="row pt-5">
                <div class="col-1 d-mob-cls">
                    <img src="/images/faq-24.svg" alt="Question" title="Question" class="img-fluid">
                </div>
                <div class="col-11">
                    <h4 class="pt-2">How does <b class="premium">Glucozine </b> work?</h4>
                </div>
            </div>
		
          <div class="row mt-3">
                <div class="col-1 d-mob-cls">
                    <img src="/images/faq-25.svg" alt="Answer" title="Answer" class="img-fluid">
                </div>
                <div class="col-11">
                    <p><b>Restoring your body’s sensitivity to insulin</b> is easier than most people think. The trick is to turn on the Metabolic Master Switch by boosting levels of AMPK. And that’s exactly what <b class="premium">Glucozine</b> does.</p>
                    <p>First increasing <b class="premium">AMPK</b> stimulates the pancreas to make more insulin.</p>
                    <p>Second the <b>increase in insulin transports glucose</b> (sugar) from the bloodstream into the cells of the body. Inside the cells the glucose is converted into usable energy.</p>
                    <p>Finally increased <b class="premium">AMPK</b> makes both fat cells and muscle cells more sensitive to insulin which <b>helps to reverse insulin resistance.</b></p>
                </div>
            </div>

            <div class="row">
                <div class="dash-bdr mt-5 mb-4"></div>
            </div>

            <div class="row pt-5">
                <div class="col-1 d-mob-cls">
                    <img src="/images/faq-24.svg"  class="img-fluid">
                </div>
                <div class="col-11">
                    <h4 class="pt-2">How is blood and insulin sensitivity related to weight loss?</h4>
                </div>
            </div>
            
            <div class="row mt-3">
                <div class="col-1 d-mob-cls">
                    <img src="/images/faq-25.svg" class="img-fluid">
                </div>
                <div class="col-11">
                    <p>Since insulin is the primary hormone responsible for lowering your blood sugar levels, when you’re insulin resistant means that your blood sugar levels are higher than they should be. <b>It also means that you store fat a lot more easily because insulin promotes fat storage.</b></p>
                    <p>In one study published in the <b class="premium">New England Journal of Medicine</b> researchers looked at 708 diabetics who were given insulin. They all gained weight. Why? Because when we have too much insulin our body becomes resistant to it and <b>insulin resistance results in more fat storage.</b></p>
                </div>
            </div>
            <div class="row">
                <div class="dash-bdr mt-5 mb-4"></div>
            </div>

            <div class="row pt-5">
                <div class="col-1 d-mob-cls">
                    <img src="/images/faq-24.svg"  class="img-fluid">
                </div>
                <div class="col-11">
                    <h4 class="pt-2">What are the terms of the guarantee again?</h4>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-1 d-mob-cls">
                    <img src="/images/faq-25.svg"  class="img-fluid">
                </div>
                <div class="col-11">
                    <p>Glad you asked. <b class="premium">Glucozine</b><b> comes with a 60 Day, 100% Money Back Guarantee</b>. 
                        That means if you change your mind about this investment for any reason whatsoever.
                         Simply contact our customer support team, and you’ll <b>get an instant refund</b>. 
                        That being said, our refund rates tend to be extremely low. Because we only provide
                         high quality supplement formulations that are backed by cutting edge, scientific studies.</p>
                </div>
            </div>

            <div class="row">
                <div class="dash-bdr mt-5 mb-4"></div>
            </div>

            <div class="row pt-5">
                <div class="col-1 d-mob-cls">
                    <img src="/images/faq-24.svg"  class="img-fluid">
                </div>
                <div class="col-11">
                    <h4 class="pt-2">What else can you tell me about <b class="premium">Glucozine</b>?</h4>
                </div>
            </div>  
                     
            <div class="row mt-3">
                <div class="col-1 d-mob-cls">
                    <img src="/images/faq-25.svg"  class="img-fluid">
                </div>
                <div class="col-11">
                    <p>Well for one thing...<b class="premium">Glucozine</b> is manufactured right here in the United States, in an <b class="premium">FDA </b> compliant facility. Which means, your investment in our product supports American jobs and the American economy.
                         Also, <b> each batch of</b> <b class="premium"> Glucozine</b> <b> is independently tested by a certified,
                              third-party laboratory</b>. This ensures safety and quality, as well as confirms that what’s on our
                              label is actually inside each capsule.</p>
                </div>
            </div>
            <div class="row">
                <div class="dash-bdr mt-5 mb-4"></div>
            </div>

            <div class="row pt-5">
                <div class="col-1 d-mob-cls">
                    <img src="/images/faq-24.svg" class="img-fluid">
                </div>
                <div class="col-11">
                    <h4 class="pt-2">How long will <b class="premium">Glucozine</b> be available?</h4>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-1 d-mob-cls">
                    <img src="/images/faq-25.svg"  class="img-fluid">
                </div>
                <div class="col-11">
                    <p>Well our goal is certainly to keep <b class="premium">Glucozine</b><b>  available forever</b> .
                         Especially because we believe it can bring such powerful, life changing results to so many people.
                         That being said…Because the ingredients inside come from all over the world… And the patented 
                        ingredients we use are in very high demand...<b> There are frequently times where supply may be unavailable. </b>
                        Then it means we have to wait up to 3 months for more..That’s why I do urge you to go ahead and place
                         your order today… Because if there are currently supplies in stock, <b>you should go ahead and take us up 
                             on that risk-free order right away.</b></p>
                </div>
            </div>
            <div class="row">
                <div class="dash-bdr mt-5 mb-4"></div>
            </div>

            <div class="row pt-5">
                <div class="col-1 d-mob-cls">
                    <img src="/images/faq-24.svg"  class="img-fluid">
                </div>
                <div class="col-11">
                    <h4 class="pt-2">How do I get <b class="premium">Glucozine</b>?</h4>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-1 d-mob-cls">
                    <img src="/images/faq-25.svg"   class="img-fluid">
                </div>
                <div class="col-11">
                    <p>Well like I just mentioned…All you need to do is <b>place your order today.</b> To do that, just move your mouse over one of the <b class="premium">three packages </b> you see at the bottom of this page…Then click on whichever of the packages is best for you. Once you’ve done that… You’ll then be taken to our secure order page, where you’ll enter your order details… And as soon as you’ve entered your order, we’ll begin the process of shipping out <b class="premium">Glucozine</b>. <b>Shipping takes about 3-5 business days</b> . And you’ll also get a receipt email containing your order summary as soon as your order is complete.</p>
                </div>
            </div>

            <div class="row">
                <div class="dash-bdr mt-5 mb-4"></div>
            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="text-center">
                <h2>Are you ready to <b class="premium">change</b> the way you look?</h2>
             <!--   <button class="btn-glucozine mt-3 mb-3">Get Your Glucozine Now!</button>-->

                <div class="text-center btn-sp">
                        <a class="btn-premium mb-5" href="#tbl-offr">Get your Glucozine Now!</a>
                </div>

            </div>
        </div>
    </section>

    <footer class="footer footer-sec pt-5 pb-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-2">
                    <h4 class="foot-head">Company</h4>
                    <ul  class="footer-list">
                        <li><a href="#">Home</a> </li>
                        <li><a href="#">About Us</a> </li>
                        <li><a href="#">Our Product</a> </li>
                         <li><a href="#">Contact Us</a> </li>
                        <li><a href="#">Free Health Articles</a> </li>
                        <li><a href="#">Free Healthy Receipes</a> </li>
                    </ul>

                 
                </div>
                <div class="col-md-2">
                    <h4 class="foot-head">Order</h4>
                     <ul  class="footer-list">
                        <li><a href="#">My Account</a> </li>
                        <li><a href="#">Return & FAQs</a> </li>                       
                    </ul>
                  
                </div>
                <div class="col-md-2">
                    <h4 class="foot-head">Follow Us On</h4>
                    <ul class="social-list">
                        <li><a href="#"><span><i class="fa fa-facebook-square"></i></span></a></li>
                        <li><a href="#"><span class="px-3"><i class="fa fa-pinterest"></i></span></a></li>
                        <li><a href="#"><span><i class="fa fa-instagram"></i></span></a></li>
                        <li><a href="#"><span class="px-3"><i class="fa fa-youtube-play"></i></span></a></li>
                    </ul>                                                                           
                </div>
                <div class="col-md-2">
                    <h4 class="foot-head">Support</h4>
                     <ul  class="footer-list">
                        <li><a href="#">FAQs </a> </li>
                        <li><a href="#">Contact Us</a> </li> 
                          <li><a href="#">Privacy Policy</a> </li> 
                          <li><a href="#">Terms of Service</a> </li>                       
                    </ul>
                  
                </div>
                <div class="col-md-4">
                    <img src="/images/footerlogo.png"  class="img-fluid">
                    <div class="pt-3">Copyright @ 2022 - Life Renu LLC - All Right Reserved</div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 text-center">
                    <div class="footer-bdr"></div>
                    <img src="/images/footer-image.jpg"  class ="img-fluid foot-tag" />
                </div>
            </div>
        </div>
    </footer>
