<?php 
$uturl = $_SERVER['REQUEST_URI'];

$utmvarurl = substr($uturl, strrpos($uturl, '?' )+1)."\n";


if(strpos($uturl, '?') !== false){
 $utmvar = $utmvarurl;
} else{
    $utmvar = '1';
}?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@300&amp;display=swap');



p {
    font-size: 20px;
}

a:focus, a:hover {
    color: #fff!important;
    text-decoration: none !important;
}

.hero-background li {
    color: #fff;
    float: left;
    font-size: 14px;
    list-style: none;
    margin-right: 28px;
}

.promoted-products-box {
    display: none !important;
}

.sectionvid {
    clear: left;
    padding-top: 65px;
    margin-top: 71px;
    text-align: center;
    padding-bottom: 27px;
}

.yotpors {
    padding-top: 40px;
    float: left;
    width: 100%;
    padding-bottom: 20px;
}

.bannerinr {
    margin-top: 70px;
}

button {
    border: 0px solid;
    padding: 10px 50px 10px 50px;
    background: #57c457;
    margin: 0px 0 0px 3px;
    width: 87%;
    float: left;
    color: #fff;
    text-align: center;
    font-weight: bold;
    font-size: 18px;
    text-decoration: none;
}

.heroinr li {
    float: right;
}

.hero-background {
    float: left;
    background: url(/images/hero-banner-gz.png);
    padding: 40px 0 30px 0;
    margin: 0px 0 0 0;
    width: 100%;
    background-repeat: no-repeat;
    background-size: cover;
}

.third-sec {
    float: left;
    width: 100%;
    padding: 80px 0;
}

.product-img img {
    width: 100%;
}

.product-img {
    text-align: center;
}

.hero-img img {
    width: 45%;
    margin: 0px 0 6px 30px;
}

.btm {
    width: 89%;
    float: left;
}

.hero-text {
    margin: 8px 40px 0 40px;
}

    .hero-text h2 strong {
        font-weight: 800;
    }

    .hero-text h2 {
        color: #fff;
        font-style: italic;
        font-family: 'Montserrat';
        margin: 0 0 25px 0;
        line-height: 53px;
        font-size: 34px;
    }

    .hero-text a {
        border: 0px solid;
        padding: 10px 50px 10px 50px;
        background: #57c457;
        margin: 0px 0 0px 3px;
        width: 87%;
        float: left;
        color: #fff;
        text-align: center;
        font-weight: bold;
        font-size: 18px;
        text-decoration: none;
        text-transform: uppercase;
    }

    .hero-text p {
        text-align: center;
        color: #fff;
        margin: 20px 0 0 0;
        font-family: 'Montserrat';
    }

    .hero-text h5 {
        text-align: center;
        font-family: 'Montserrat';
        color: #fff;
        font-size: 16px;
    }

/* second */
.sixt-list li:last-child:after {
    display: none;
}

.second-sec {
    /*background: gray;
    float: left;*/
    background-image: url(/images/sec-2-bg-gz.png);
    width: 100%;
    padding: 15px 0px 50px 0;
    background-position: center center;
    background-size: cover;
}

.sec-text {
    margin: 40px 20px 10px 20px;
}

    .sec-text h2 {
        color: #fff;
        font-size: 34px;
        font-weight: 400;
        line-height: 1.3;
    }

.geybg {
    background: #000;
    opacity: 0.5;
    width: 100%;
    padding: 14px 0 14px 18px;
    color: #fff;
    line-height: 26px;
    border-radius: 5px;
    margin-top: 20PX;
}

.sec-text h4 {
    font-family: 'Montserrat';
    color: #b6b6ff;
    margin: 20px 0 17px 0;
    font-size: 25px;
    font-weight: 800;
}

.sec-text p {
    font-family: 'Montserrat';
    color: #fff;
    line-height: 26px;
}

.third-box {
    border: 0px solid;
    background: #f7f8fd;
    box-shadow: 0px 0px 25px 18px #f5f5f5;
    margin: 35px 0 0 0;
    border-radius: 10px;
    padding: 15px;
}

.third-sec h2 {
    font-family: 'Montserrat';
    text-align: center;
    font-style: italic;
    font-weight: 800;
    font-size: 40px;
}

.third-sec h3 {
    text-align: center;
    margin: 0px 100px 0px 100px;
    font-family: 'Montserrat';
    font-size: 40px;
    font-weight: 300;
}

.third-box img {
    width: 20%;
}

.third-box h5 {
    margin: 10px 0 10px 0px;
    font-weight: 600;
    font-family: 'Montserrat';
    font-size: 18px;
}

.third-box p {
    font-family: 'Montserrat';
}

.forth-text h3 {
    font-size: 40px;
    line-height: 1.3;
    font-weight: 400;
    color: #000;
    text-align: center;
    margin-bottom: 30px;
}

.forth-text p {
    color: #000;
}

.forth-sec {
    background-color: #F4F4F4;
    float: left;
    background-size: cover;
    /*margin: 60px 0 0 0;*/
    width: 100%;
    background-repeat: no-repeat;
    background-size: cover;
    padding: 40px 0;
}

.forth-text {
    /*padding: 40px 0 20px 25px;*/
    color: #fff;
    font-family: 'Montserrat';
}

.two-box {
    border: 0px solid;
    height: 184px;
    width: 100%;
    background: #f5f5f5;
    border-radius: 10px;
}

    .two-box h5 {
        font-family: 'Montserrat';
        font-weight: 600;
        padding: 15px 0 0 0;
        font-size: 18px;
    }

.two-box {
    text-align: center;
}

.fifth-text ul {
    margin-top: 26px;
    margin-left: 18px;
}

li {
    font-size: 19px;
    line-height: 33px;
}

.sec-img img {
    width: 560px;
}

.fifth-sec {
    padding: 40px 0 40px 0;
    float: left;
    width: 100%;
}

    .fifth-sec h4 {
        font-weight: 700;
        font-family: 'Montserrat';
        margin: 0 0 30px 0;
        line-height: 30px;
    }

.link-text a {
    border: 0px solid;
    padding: 12px 50px 12px 50px;
    background: #57c457;
    margin: 0px 0 0px 3px;
    color: #fff;
    text-align: center;
    font-weight: bold;
    font-size: 18px;
    text-decoration: none;
}

.link-text {
    text-align: center;
}

.fifth-sec h1 {
    margin: 25px 0 0 135px;
    font-size: 40px;
    font-weight: bold;
    font-family: 'Montserrat';
}

.fifth-sec h2 {
    margin: 10px 0 20px 135px;
    font-style: italic;
    font-family: 'Montserrat';
    font-size: 40px;
    line-height: 1.3;
}




.sixt-sec {
    background: url(/images/bg_3-gz.png);
    float: left;
    width: 100%;
    padding: 40px 0;
    background-repeat: no-repeat;
    background-size: cover;
}

.sixt-sec1 h2 {
    text-align: center;
    margin: 0px 0px 25px 0;
    font-size: 40px;
    font-family: 'Montserrat';
    color: #fff;
    font-weight: 300;
    line-height: 1.3;
}

.sixt-sec1 p {
    text-align: center;
    font-size: 18px;
    color: #fff;
    font-family: 'Montserrat';
}

.sixt-list li:after {
    width: 100%;
    background: #a9a;
    content: "";
    position: absolute;
    height: 1px;
    left: 18px;
    bottom: 7px;
}

.sixt-list ul {
    list-style: none;
}

.sixt-list li {
    padding: 10px 12px 23px 31px;
    position: relative;
}

.sixt-list {
    list-style: none;
    background: #f5f5f5;
    width: 75%;
    margin: 45px auto;
    padding: 20px 33px 10px 0;
    border-radius: 5px;
}

.seven-sec {
    background: url(/images/bg_4-gz.png);
    float: left;
    background-size: cover;
    padding: 40px 0 26px 0;
    width: 100%;
    background-repeat: no-repeat;
    background-size: 100% 100%;
}

    .seven-sec h2 {
        font-family: 'Montserrat';
        margin: 50px 170px 0 0px;
        font-weight: 400;
        font-size: 35px;
        line-height: 1.3;
    }

    .seven-sec p {
        margin: 10px 0 10px 0px;
    }

    .seven-sec ul {
       list-style: none;
    margin: 0;
    font-family: 'Montserrat';
    padding: 0;
    }

    /*.seven-sec li {
        padding: 0px 0 10px 0;
    }*/

.eight-sec {
    float: left;
    background: #f5f5f5;
    width: 100%;
    padding: 40px 0;
}

    .eight-sec h2 {
        text-align: center;
        font-family: 'Montserrat';
        padding: 0px 0 0 0;
        font-weight: 400;
        margin-bottom: 27px;
    }

    .eight-sec p {
        text-align: center;
        font-family: 'Montserrat';
    }

.lastform {
    width: 82%;
    margin: 0 auto;
}

.form-group {
    width: 100%;
    margin: 0 0 20px 0px;
}

    .form-group input {
        height: 55px;
        margin-bottom: 18px;
        border-radius: 4px;
    }

.formff {
    border-radius: 4px;
    background: #fff;
    width: 100%;
    margin: 50px 0 0 0;
    padding: 20px 20px 35px 20px;
}

input.btn {
    margin: 10px 0 0px 0px;
    padding: 10px 10px 10px 10px;
    background: #56c14e;
    width: 100%;
    color: #fff;
    height: 50px;
    font-weight: bold;
}

.formff p {
    text-align: left;
    font-family: 'Montserrat';
    margin: 14px 0 10px 0px;
}

.formff h5 {
    margin: 0 0 0 0px;
    font-weight: 700;
    font-family: 'Montserrat';
    font-size: 19px;
}

input#text {
    background: #f5f5f5;
}

input#email {
    background: #f5f5f5;
}
input#fname { 
    background: #f5f5f5;

}
.boximages {
    text-align: right;
    margin: 53px 0 0 0px;
}

    .boximages img {
        width: 100%;
    }

.lasttext-part {
    float: left;
    margin-top: 25px;
}

.alone-text {
    text-align: center;
    font-size: 20px;
    color: #fff;
    font-family: 'Montserrat';
    font-weight: 600;
    margin-bottom: 30px;
}
.one-sec{clear:both;}
.lasttext-part p {
    padding: 5px 50px 5px 70px;
    color: #fff;
    font-family: 'Montserrat';
}

.two-box {
    margin: 0px 0 35px 0px;
    padding: 10px 15px 10px 15px;
    height: 182px !important;
}

.lasttext-part h4 {
    color: #fff;
    margin: 0 0 10px 70px;
    font-family: 'Montserrat';
    font-weight: bold;
}

footer {
    background-color: #292929 !important;
    padding: 35px 18px 30px !important;
    float: left!important;
    width: 100%!important;
    margin-top: 0!important;
}

.footer-logo {
    text-align: center;
    margin-bottom: 23px;
    width: 100%;
}

.copyright {
    font-size: 92%;
}

.copyright {
    width: 100%;
}

    .copyright p {
        text-align: center;
        color: rgba(255, 255, 255, 0.42);
        font-size: 16px;
    }

.terms-list {
    text-align: center;
}

.terms-list {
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

.product-img {
    display: block;
}

.product-imgmob {
    display: none;
}

.sectionvidmob {
    display: none;
}

.sectionvid {
    display: block;
}

@media only screen and (min-width: 320px) and (max-width: 940px) {
    .checkout-cls p {
        padding:0 !important;
    }
    
    .one-sec .sec-text h2 {
            margin-bottom: 30px;
            padding-right:0!important;
    }
    .one-sec {
        margin-bottom: 30px;
		
}
    .spc-div {
        height: 0 !important;
    }

    .fifth-img {
        margin-top: 0!important;
        margin-bottom: 30px!important;
    }

    .sectionvidmob {
        display: block;
        clear: left;
        padding-top: 65px;
        margin-top: 71px;
        text-align: center;
        padding-bottom: 27px;
    }

    .heroinr li:last-child {
        display: none;
    }

    .sectionvid {
        display: none;
    }

    .product-img {
        display: none;
    }

    .product-imgmob {
        display: block;
    }

        .product-imgmob img {
            width: 100%;
        }

    .hero-background {
        background: url(https://funnels.liferenu.com/images/mobos.png);
        background-size: cover;
    }

    .hero-text a {
        font-size: 15px;
        width: 100%;
            padding: 10px 30px 10px 30px;
    }

    .link-text a {
        font-size: 8px;
    }

    .heroinr .col-xs-3 {
        padding: 0;
    }

    .heroinr li {
        float: left;
    }

    .hero-img img {
        width: 100%;
    }

    .hero-background li {
        margin-right: 0;
        float: left;
        font-size: 11px;
    }

    .bannerinr {
        margin-top: 40px;
    }

    .hero-text {
        margin: 8px 0px 0 0px;
        text-align: center;
    }

        .hero-text h2 {
            line-height: 40px;
            font-size: 25px;
        }

    button {
        width: 100%;
        font-size: 16px;
    }

    .btm {
        width: 100%;
        float: left;
    }

    .sec-text {
        margin: 40px 0 10px 0;
    }

    .sec-img img {
        width: 100%;
    }

    .third-sec h3 {
        font-size: 30px;
        margin: 0;
    }

    .third-sec h2 {
        font-size: 30px;
    }

    .forth-sec {
        margin: 0;
    }

    .forth-text {
        padding: 40px 0 20px 0;
    }

    .fifth-sec h1 {
        margin: 15px 0 0 0;
        font-size: 40px;
    }

    .fifth-sec h2 {
        margin: 10px 0 20px 0;
    }

    .fifth-img img {
        width: 100%;
    }

    .fifth-text ul {
        margin-left: 0;
    }

    .sixt-sec1 h2 {
        font-size: 30px;
    }

    .sixt-list {
        width: 100%;
    }

        .sixt-list li {
            padding: 10px 5px 23px 1px;
        }

        .sixt-list ul {
            padding-left: 16px;
        }

        .sixt-list li::after {
            left: 0;
        }

    .two-box {
        height: auto !important;
    }

    .lasttext-part h4 {
        margin: 0 0 10px 0px;
        line-height: 26px;
    }

    .lasttext-part p {
        padding: 5px 0px 5px 0px;
    }

    .seven-sec {
        background: url(https://funnels.liferenu.com/images/sarah-mobile.png);
        background-size: cover;
        color: #fff;
        margin-top: -7px;
    }

        .seven-sec h2 {
            margin: 0px 0 0 0px;
        }

        .seven-sec ul {
            padding-left: 0;
        }

    .lastform {
        width: 100%;
    }
}


.imgg-text p {
    font-family: 'Montserrat';
    color: #fff;
    line-height: 26px;
}

.spc-div {
    height: 460px;
}

.fifth-img {
    margin-top: 150px;
}

.four-head {
    /*padding: 40px 0 20px 0px;*/
}

.one-sec .sec-text h2 {
    color: #000;
    font-size: 34px;
    font-weight: 400;
    line-height: 1.3;
  
}

.one-sec .sec-text p {
    font-family: 'Montserrat';
    color: #000;
    line-height: 26px;
    font-weight: 400;
}

.f-imgg img {
    width: 100%;
}
.arrow-cir-icon {
    font-size:48px;
    color:#d78823;
}
.icon-para {
    display:flex;
}
    .icon-para i {
        padding-right:10px;
        padding-top:3px;
    }

.one-sec .sec-text {
    margin:0;
}

.checkout-cls h4 {
   color: #fff;
    text-align: center;
    font-size: 35px;
    font-weight: 300;
    margin-bottom: 20px;
}
.checkout-cls p {
    color:#fff;
    text-align:center;
    padding: 0px 80px;
}
.six-heading {
    color:#fff;
    text-align:center;
}

.form-btnn {
    text-transform:uppercase;
    color:#fff;
}

.sixxx-paraa {
    color:#fff;

}
	@media (max-width: 850px)
		{
      footer {
    font-size: 90%;
    padding: 10px 0px;
    border-radius: 0px 0px 0px 0px;
    margin: 15px 0 -25px !important;
        }
	}
</style>
<?php

    /*Clear Cart*/
    unset($_SESSION['cart']);
    unset($_SESSION['cartcount']);


$productnames=array('GLUCOZINE FREE TRIAL');
$sku=array('GLUCOZINE-FREE-TRIAL');
$price=array(0);
$qty=array(1);
$shipping=array(4.99);
$subscription=array(10);
$monthly=array(49);
$override=array(0);
$ProdImg = CDN . '/images/sg8.png';
$ProdImg1 = CDN . '/images/sg8.png';


    require_once(ROOT . '/includes/page_template_parts/multi-json-order-logic-front.php');
    ?>


<div class="container1 white1">
    <div class="salescopy1">
        <div class="full">
            <div class="hero-background">
                <div class="container">
                    <div class="heroinr">
                        <div class="row">
                            <div class="">
                                <div class="hero-img">
                                    <!--<img src="https://funnels.liferenu.com/images/logofree.svg">-->
                                </div>
                            </div>
                            <div class="col-md-12 col-xs-12">
                                <ul>
                                    <li>
                                        <img src="https://funnels.liferenu.com/images/customer-serviceff.png">
                                        Customer Care: 1-855-714-3234</li>
                                    <li>
                                        <img src="https://funnels.liferenu.com/images/8-ingridientsff.png">
                                        8 Key Ingredients</li>
                                </ul>
                            </div>
                        </div>
                        <div class="row">
                            <div class="bannerinr">
                                <div class="col-md-5">
                                    <div class="product-img">
                                        <!--  <img src="https://funnels.liferenu.com/images/productfreeff.png">-->
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <div class="hero-text">
                                        <h2>LIMITED TIME ONLY: Get a FREE Bottle of Our  
                                               <br />
                                            <font style="font-weight: 300; font-size: 32px;">
                                                #1-Selling Blood Sugar Balancing, Insulin Optimization 
                                                and Fat BURNING Formula ($89.00 Value)
                                            </font></h2>

                                        <div class="product-imgmob">
                                            <a href="#forms" class="hidden-lg hidden-md- hidden-sm">Click Here To Claim a Sample</a>
                                            <div class="btm hidden-lg hidden-md- hidden-sm">
                                                <p>Use GLUCOZINE to:</p>
                                                <h5>Balance Blood Sugar // Improve Insulin Sensitivity
                                                    <br />
                                                    // Enhance Fat Burning</h5>
                                            </div>

                                            <img src="https://funnels.liferenu.com/images/GLUCOZINE-gz.png">
                                        </div>
                                        <a href="#forms" class="hidden-xs">Click Here To Claim a Sample</a>

                                        <br />
                                        <div class="btm hidden-xs">
                                            <p>Use GLUCOZINE to:</p>
                                            <h5>Balance Blood Sugar // Improve Insulin Sensitivity
                                                <br />
                                                // Enhance Fat Burning</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="one-sec">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="sec-img">
                                <img src="/images/every-img-gz.png" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="sec-text">
                                <h2>Why Blood Sugar Matters</h2>

                                <p>Doctors say that insulin is the ignition switch to your metabolism.</p>

                                <p>
                                    When you’re making and using insulin effectively..

                              <p>
                                  Your body effortlessly converts fat into energy allowing you to lose weight.

                                 <p>When it’s not…</p>

                                <p>Your body is told to store fat instead.</p>

                                <p>
                                    That’s what’s known as Insulin Resistance and new research
                                   suggests that it’s the #1 cause of weight gain…
                                </p>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="second-sec">
                <div class="container">
                    <div class="col-md-12">
                        <div class="sec-text">
                            <h4>What's the problem</h4>

                            <p>
                                The problem is that up until now, overcoming insulin resistance wasn’t easy.
                            </p>
                            <p>
                                Mainly because the more weight you gain, the more insulin resistant you become.
                            </p>
                            <p>
                                However, new studies have linked the lack of a key protein called AMPK to insulin resistance.
                            </p>
                            <p>But they’ve also revealed a simple way to make more AMPK using nothing more than a few specialized minerals.</p>
                            <p>
                                We’ve followed that science and have created a brand new product specifically designed to overcome insulin resistance by increasing AMPK production. 
                            </p>


                            <p>
                                You see, AMPK is so important some experts refer to it as...The Metabolic 'Magic Bullet' …

      <p>
          And here’s how it works…

     <p>
         When we eat a meal that includes carbohydrates, AMPK stimulates your pancreas to make insulin. Insulin then tells all the cells of your body to accept all the sugar molecules that are coming in from the food.

     </p>

                            <p>
                                It also tells your cells to accept sugar from your bloodstream.Once that sugar 
                         is inside the cells, it’s used for energy.
                            </p>

                            <p>However, when your AMPK levels are low…</p>

                            <p>
                                Just the opposite happens. When you eat a meal, sugar starts to pour into your blood, 
                    but your cells either won’t accept it or they accept it very slowly..
                            </p>

                            <p>That’s when your blood sugar begins to rise.</p>

                            <p>But that’s not all. </p>

                            <p>You see, next your body tries to fix the blood sugar spike by pumping out even more insulin. </p>

                            <p>But because you’re now insulin resistant...it still doesn’t work.</p>

                            <p>So, in time, your pancreas beta cells that make insulin get worn out and become sluggish. </p>

                            <p>This becomes a vicious cycle because now your cells are insensitive and barely respond properly.</p>

                            <p>And it all stems from low AMPK levels.</p>

                            <p>The Good News Is… GLUCOZINE can help.</p>


                        </div>
                    </div>

                    <!-- <div class="col-md-5">
                        <div class="sec-img">
                         

                            <div class="imgg-text">
                               
                            </div>
                        </div>
                    </div>-->
                </div>
            </div>

            <div class="third-sec">
                <div class="container">
                    <h3>Why Other Weight Loss
                        <br />
                        Formulas Fail…</h3>

                    <div class="col-md-4">
                        <div class="third-box">
                            <img src="https://funnels.liferenu.com/images/iconfreeff.svg">
                            <h5>A Lack of Research and Scientific Proof  </h5>
                            <p>
                                Far too many supplements out there use ingredients that lack the backing of real 
                                science and peer reviewed studies. Which means you have no idea of knowing if they’ll  work.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="third-box">
                            <img src="https://funnels.liferenu.com/images/iconfreeff2.svg">
                            <h5>Ineffective Dosages   </h5>
                            <p>
                                A lot of supplements out there fail to use what’s known as the clinically effective dose of their active ingredients. 
                                What this means is that  they use less than what the studies have shown to be effective.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="third-box">
                            <img src="https://funnels.liferenu.com/images/iconff3.png">
                            <h5>Added Fillers And Stimulants </h5>

                            <p>
                                Too many companies out there add unnecessary and sometimes harmful 
                                fillers to their supplements as well as stimulants designed to make you feel like it’s working when it’s really not.

                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="forth-sec">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-md-12">
                            <div class="forth-text four-head">
                                <h3>So… What Would The “Perfect” Blood Sugar And Insulin Formula Look Like?</h3>
                            </div>
                        </div>
                        <div class="col-md-6 ">
                            <div class="forth-text">
                                <!--  <h3>So… What Would The “Perfect” Thyroid And Metabolism Support Formula Look Like?</h3>-->

                                <p>
                                    A few short years ago, we launched a revolutionary blood sugar supplement that sent shockwaves through the medical community. Because it was the first time a supplement focused specifically on AMPK production and not just lowering blood sugar.
                                </p>

                                <p>
                                    Since then, GLUCOZINE has gone on to become not only one of the best selling blood sugar supplements on the market but one of the best selling metabolic and weight loss formulas too.
                                </p>

                                <p>
                                    Both women and men from all over the world have used GLUCOZINE to activate AMPK  enhancing their ability to balance blood sugar, improve insulin sensitivity and accelerate  their metabolism…improving the way their body uses sugar.
                                </p>

                                <p>
                                    But at LIFERENU, our goal isn’t just to help people balance their blood sugar, improve insulin sensitivity and lose weight. We want to help them transform themselves in every way possible.. So when it came to designing  the new GLUCOZINE, our mission was clear.
                                </p>

                                <p>
                                    Create a stronger, bolder, more biologically active blood sugar and metabolism formula using the latest in scientific research. Not old science and outdated ways of looking at these things but the newer more cutting edge science that turns the tables on everything we thought we knew. 
                                </p>


                            </div>
                        </div>
                        <div class="col-md-6 ">
                            <div class="f-imgg">
                                <img src="/images/four-side-1-gz.png" />
                            </div>
                        </div>
                    </div>
                    <div class="row align-items-center mt-5">
                        <div class="col-md-6 ">
                            <div class="f-imgg">
                                <img src="/images/four-side-2-gz.png" />
                            </div>
                        </div>
                        <div class="col-md-6 ">
                            <div class="forth-text">
                                <!--  <h3>So… What Would The “Perfect” Thyroid And Metabolism Support Formula Look Like?</h3>-->


                                <p>We painstakingly fortified and upgraded key components of our original formula by scouring the medical research and finding breakthrough science that made our formula better.</p>

                                <p>We added new and more powerful ingredients backed by the most recent and most rigorous double-blind, placebo-controlled clinical studies.</p>

                                <p>And re-confirmed our dosages to match what scientists say is NOW the most clinically effective dose. That way, you know exactly what you’re getting and the scientifically proven reason why.</p>

                                <p>GLUCOZINE is guaranteed to help you balance your blood sugar, improve insulin sensitivity, enhance your AMPK production and improve your metabolism — without stimulants — by using ingredients specifically designed to activate AMPK.</p>

                                <p>It also has more of the best herbal and plant extracts available in the world, shown to boost your fat burning metabolism and optimize your ability to lose weight</p>

                                <p>Our goal was to create a high-quality, results driven supplement anyone wanting better blood sugar and a more sensitive insulin response could use to maximize their metabolism by activating their AMPK ...and we did just that.</p>



                            </div>
                        </div>


                    </div>
                </div>
            </div>

            <div class="fifth-sec">
                <div class="container">
                    <h1>GLUCOZINE</h1>
                    <h2>The Most-Advanced Blood Sugar And Insulin Sensitivity Supplement On The Planet</h2>
                    <div class="col-md-6">
                        <div class="fifth-img">
                            <br />
                            <br />
                            <img src="/images/GLUCOZINE-gz.png" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="fifth-text">
                            <p>
                                Welcome to the future of blood sugar, insulin and metabolism control. GLUCOZINE is the most advanced science-backed AMPK activator ever developed. Balancing your blood sugar and improving your insulin sensitivity allows you to quickly shed unwanted body fat through the activation of AMPK.
                            </p>
                            <p>So that you can…</p>
                            <h4>Supercharge Your Metabolism</h4>
                            <p>
                                GLUCOZINE was expertly formulated to convert sugar into usable energy instead of storing it as fat through the activation of AMPK.
                            </p>

                            <h4>Balanced Blood Sugar 24/7</h4>
                            <p>
                                Our advanced formula is designed to balance your blood sugar and improve your insulin response. Which means your metabolism will be more efficient at burning fat.
                            </p>
                            <h4>Prevent New Fat From Forming</h4>
                            <p>Unlike most blood sugar supplements, GLUCOZINE was designed to activate AMPK in turn, discouraging fat storage. Which means no more rebound weight gain.</p>
                            <p>This groundbreaking formula was specifically designed to help both men and women who want to optimize their metabolism by balancing blood sugar and encouraging a healthy insulin response. </p>
                            <p>GLUCOZINE is our flagship blood sugar and insulin formula and a testament to our determination and desire to build  the world's best and most effective supplements. </p>

                            <h4>Be part of the NEW science of Blood sugar control.</h4>

                        </div>
                    </div>
                    <div class="link-text">
                        <a href="#forms">Reserve your 14 day sample of GLUCOZINE Today.</a>
                    </div>
                </div>
            </div>

            <div class="sixt-sec">
                <div class="container">
                    <div class="sixt-sec1">
                        <h2>Unmatched Quality And Scientifically Validated Ingredients</h2>
                        <p>
                            We spent years selecting only the most scientifically proven ingredients at the right
                            <br />
                            potency 
                            and dosage for a unique blend designed to activate AMPK. 
                        </p>
                        <h4 class="six-heading">GLUCOZINE STAR INGREDIENTS</h4>
                    </div>
                    <div class="sixt-list">
                        <ul>
                            <li><strong>TRAACS® Chromium Nicotinate Glycinate Chelate (GTF Chromium)  - </strong>This patented form of GTF chromium has been shown to be 10X more bioavailable than other forms of chromium. Studies show that it helps  control glucose levels by activating AMPK. It promotes the uptake of glucose by muscles, enhances energy production, reduces fat levels in blood and supports a healthy immune response.
                            </li>
                            <li><strong>TRAACS® Zinc Bisglycinate Chelate - </strong>In one study published in the Journal of Diabetes, researchers conducted a year long randomized, double-blind, placebo-controlled Phase II clinical trial.The gold standard in medical research to find out how supplementing with zinc might affect blood sugar management and metabolism. At the end of the study, researchers concluded that taking zinc led to lower blood sugars and less insulin resistance.
                            </li>
                            <li><strong>TRAACS® Manganese Bisglycinate Chelate  - </strong>Not only does manganese help with insulin resistance, it's also beneficial for thyroid function. Healthy thyroid function is critical for weight loss.Plus a number of manganese - activated enzymes play a key role in the metabolism of carbohydrates, amino acids and cholesterol—especially AMPK.
                            </li>
                            <li><strong>TRAACS® Vanadium Nicotinate Glycinate - </strong>Vanadium has a very powerful effect on insulin due to its effect on beta cells.  Beta cells are the cells in your pancreas that produce insulin. In an animal study published in the Journal of The Pancreas, vanadium was shown to restore the structure of the beta cells. And in a study published in the Journal of Clinical Endocrinology, people taking vanadium improved their insulin sensitivity.
                            </li>
                            <li><strong>Berberine  - </strong>Berberine is a plant phytonutrient extracted from a number of medicinal herbs, such as barberry and goldenseal. And its performance in human blood sugar clinical trials has been simply amazing. Berberine supports healthy cellular response to insulin, allowing our cells to burn sugar optimally. It supports healthy glycolysis, which means it helps the body break down sugars inside cells. And it supports healthy sugar production in the liver. Healthy blood sugar control means better insulin control. And that means faster, more efficient weight loss. 
                            </li>
                            <li><strong>Bitter Melon  - </strong>Bitter melon has been used in traditional Chinese medicine for centuries, especially for maintaining healthy blood sugar levels within the normal range. Studies show that bitter melon increases AMPK activity and enhances insulin sensitivity.  </li>
                            <li><strong>Grape Seed Extract  - </strong>Grape seed extract has been shown to reduce insulin resistance, oxidative stress, and the amount of oxidized LDL in the blood.</li>
                            <li><strong>Gymnema Sylvestre (Leaf) Extract  - </strong>Gymnema sylvestre reduces the body's insulin requirements and fasting blood glucose. It may also help regenerate the beta cells of the pancreas that secrete insulin. </li>
                            <li><strong>Alpha Lipoic Acid  - </strong>Studies show that alpha lipoic acid can improve insulin resistance. </li>
                            <li><strong>White Mulberry (Leaf) Extract  - </strong>Mulberry leaf extract has been shown to enhance insulin sensitivity and support healthy blood sugar.</li>

                        </ul>
                    </div>

                    <div class="sixxx-paraa">
                        <p class="text-center"><strong>GLUCOZINE Activates AMPK</strong></p>
                        <p>
                            "Balancing blood sugar and boosting your metabolism shouldn’t be so difficult. And thanks to GLUCOZINE it doesn’t have to be, Through its activation of AMPK it accelerates your fat burning metabolism. GLUCOZINE also optimizes your ability to burn fat. There’s never been anything as effective as GLUCOZINE."
                        </p>
                    </div>
                </div>
            </div>

            <div class="seven-sec">
                <div class="container">
                    <div class="col-md-8">
                        <h2>It’s Time To Enjoy Healthy Blood Sugar and Better Insulin Sensitivity…</h2>
                        <p>
                            Packed with 10 core ingredients — this is more than “just a blood sugar supplement.” GLUCOZINE  redefines what it means to have healthy blood sugar, a better insulin response and has revolutionized both the medical and health supplement  industry.
                        </p>
                        <ul>
                            <li>✓ GLUCOZINE Is The Answer For Better Blood Sugar
                            </li>
                            <li>✓ Recharges your battery and reignites your life by converting more sugar and fat into energy
                            </li>
                            <li>✓ Activates AMPK
                            </li>
                            <li>✓ Sheds unwanted belly fat
                            </li>
                            <li>✓ Improves your ability to get more from the food you eat
                            </li>
                            <li>✓ Unmatched quality, potency and purity
                            </li>
                        </ul>
                        <p>
                            Every one could use better blood sugar control, especially if you're looking to lose weight.
                        </p>
                        <p>
                            And with GLUCOZINE, you can!
                        </p>
                        <p>We are so confident in the science driven results behind GLUCOZINE, we want you to experience its life-changing benefits for the next 14 days without obligation.</p>
                        <p>Ready to live your best life yet?</p>

                    </div>
                </div>
            </div>

            <div class="eight-sec">
                <div class="container">
                    <h2>EXCLUSIVE OFFER FOR TODAY ONLY!</h2>
                    <p>
                       Here's What People Just Like You Have To Say About GLUCOZINE
                    </p>
                    <p><strong>Ready to transform your life?</strong></p>
                    <div class="lastform">
                        <div class="col-md-6">
                            <div class="boximages">
                                <img src="/images/GLUCOZINE-gz.png" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="formff" id="forms">
                                <p><strong>Enter Your Details Below</strong></p>
                                <form id="subscription_order_form" method="get" action="javascript:saveData();">

                                    <div class="form-group">
                                        <input type="text" class="form-control" id="fname" placeholder="First Name" name="name" required>
                                        <input type="email" class="form-control" id="email" placeholder="Enter email" name="email" required>
                                    </div>

                                    <input type="submit" class="btn form-btnn" value="Claim  Your sample Today!">
                                </form>
                                <p>Get Your 14 Day Sample Today!</p>
                                <h5>EXCLUSIVE OFFER FOR TODAY ONLY!
                                </h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <footer>
            <div class="container">
                <div class="row">
                    <div class="checkout-cls">
                        <h4>Terms for ORDER FORM Checkbox: </h4>

                        <p>
                         Today you can get a 14-day supply of GLUCOZINE for Free...just pay the cost of shipping and processing. Shipped directly to your doorstep, the complimentary sample is yours to keep. To make sure you never go a day without GLUCOZINE, on day 15, you’ll be added to our popular subscription program where you can cancel at any time.
                        </p>

                        <p>
                           You'll receive a 1 month supply of GLUCOZINE every month after your subscription has been activated for only $49.00 plus $4.99 shipping and processing.
                        </p>
                        <p>
                           You may cancel with no hassle anytime by contacting help@LIFERENU.com and the subscription will be immediately canceled with no additional charges.
                        </p>

                    </div>

                </div>
            </div>
        </footer>

    </div>
</div>

        <script>
            function saveData() {
 
                var date = new Date();
                date.setTime(date.getTime()+(1*24*60*60*1000));
                document.cookie="fname="+document.getElementById('fname').value+"; expires=" + date;
                document.cookie="email="+document.getElementById('email').value+"; expires=" + date;
                var fnames = document.getElementById('fname').value;
                var emails = document.getElementById('email').value;
                var utls = '1';
                var fulls = 'type=ffftlead&firstName='+fnames+'&emails='+emails+'&'+utls;
                //alert('Data Saved!');
                addItemform('jsondata1', fulls );  openModal('https://funnels.liferenu.com/news/626/vsl_optin_ns.php');
            }
            //alert('SAVED DATA: '+document.cookie);
        </script>
        <script type="text/javascript">
            // dynamically change the page title.
            jQuery(document).prop('title', 'LIFERENU FEMALE FACTOR');
        </script>
        <script>
            $(document).ready(function(){
                // Add smooth scrolling to all links
                $("a").on('click', function(event) {

                    // Make sure this.hash has a value before overriding default behavior
                    if (this.hash !== "") {
                        // Prevent default anchor click behavior
                        event.preventDefault();

                        // Store hash
                        var hash = this.hash;

                        // Using jQuery's animate() method to add smooth page scroll
                        // The optional number (800) specifies the number of milliseconds it takes to scroll to the specified area
                        $('html, body').animate({
                            scrollTop: $(hash).offset().top
                        }, 800, function(){
   
                            // Add hash (#) to URL when done scrolling (default click behavior)
                            window.location.hash = hash;
                        });
                    } // End if
                });
            });
        </script>
        <footer>
            <div class="container">
                <div class="row">
                    <div class="footer-logo">
                        <img src="https://funnels.liferenu.com/images/footerlogo.png">
                    </div>
                    <div class="copyright">
                        <p>Copyright © 2021 LifeRenu - All Rights Reserved</p>
                    </div>
                    <div class="terms-list">
                        <ul>
                            <li><a href="https://store.liferenu.com/pages/terms-of-service">Terms and conditions</a></li>
                            |
                            <li><a href="https://store.liferenu.com/pages/privacy-policy">Privacy Policy</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </footer>

    </div>
</div>
       
       <script>
 function saveData() {
 
 var date = new Date();
    date.setTime(date.getTime()+(1*24*60*60*1000));
  document.cookie="fname="+document.getElementById('fname').value+"; expires=" + date;
  document.cookie="email="+document.getElementById('email').value+"; expires=" + date;
var fnames = document.getElementById('fname').value;
var emails = document.getElementById('email').value;
var utls = '<?= urlencode($utmvar)?>';
var fulls = 'type=ffftlead&firstName='+fnames+'&emails='+emails+'&'+utls;
 //alert('Data Saved!');
 addItemform('jsondata1', fulls );  openModal('vsl_optin_ns.php');
}
 //alert('SAVED DATA: '+document.cookie);
</script>
<?php 


$abc = "<script>document.getElementById('fname').value</script>";
$ccc = "<script>document.getElementById('email').value</script>";
$_SESSION['secureUrl'] = 'https://secure.liferenu.com/gz-ft-co-v1';

?>
<script type="text/javascript">
// dynamically change the page title.
jQuery(document).prop('title', 'LIFERENU FEMALE FACTOR');
</script>
<script>
$(document).ready(function(){
  // Add smooth scrolling to all links
  $("a").on('click', function(event) {

    // Make sure this.hash has a value before overriding default behavior
    if (this.hash !== "") {
      // Prevent default anchor click behavior
      event.preventDefault();

      // Store hash
      var hash = this.hash;

      // Using jQuery's animate() method to add smooth page scroll
      // The optional number (800) specifies the number of milliseconds it takes to scroll to the specified area
      $('html, body').animate({
        scrollTop: $(hash).offset().top
      }, 800, function(){
   
        // Add hash (#) to URL when done scrolling (default click behavior)
        window.location.hash = hash;
      });
    } // End if
  });
});
</script>
