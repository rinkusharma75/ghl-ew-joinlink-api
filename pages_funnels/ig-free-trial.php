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
    background: url(/images/ig-hero-banner.png);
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
    background-image: url(/images/ig-sec-2-bg.png);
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
    background: url(/images/ig-bg_3.png);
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
    background: url(/images/ig-bg_4.png);
    float: left;
    background-size: cover;
    padding: 40px 0 26px 0;
    width: 100%;
    background-repeat: no-repeat;
    background-size: 100% 100%;
}

    .seven-sec h2 {
        font-family: 'Montserrat';
        margin: 50px 0px 0 0px;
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
        padding-right: 130px;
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
}
 @media (max-width: 850px)
  {
footer {
    font-size: 90%;
    padding: 10px 0;
    border-radius: 0 0 0 0;
    margin: 15px 0 0px;
}
 }
</style>
<?php

    /*Clear Cart*/
    unset($_SESSION['cart']);
    unset($_SESSION['cartcount']);


$productnames=array('Ignite Free Trial');
$sku=array('IGNITE-FREE-TRIAL');
$price=array(0);
$qty=array(1);
$shipping=array(4.99);
$subscription=array(21);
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
                                        <h2>LIMITED TIME ONLY: Get a FREE Bottle of Our Game Changing
                                               <br />
                                            <font style="font-weight: 300; font-size: 32px;">#1-Selling Weight Loss Formula Known For Its Ability To 
                                                Rapidly Burn Fat By Turning On Your BioThermal Switch  ($89.00 Value)</font></h2>

                                        <div class="product-imgmob">
                                            <a href="#forms" class="hidden-lg hidden-md- hidden-sm">Click Here To Claim a Sample</a>
                                            <div class="btm hidden-lg hidden-md- hidden-sm">
                                                <p>Use IGNITE to:</p>
                                                <h5>Accelerate Fat Loss // Boost Your Energy //  <br />Supercharge Your Metabolism</h5>
                                            </div>

                                            <img src="https://funnels.liferenu.com/images/ig-IGNITE.png">
                                        </div>
                                        <a href="#forms" class="hidden-xs">Click Here To Claim a Sample</a>

                                        <br />
                                        <div class="btm hidden-xs">
                                            <p>Use IGNITE to:</p>
                                            <h5>Accelerate Fat Loss // Boost Your Energy // <br />Supercharge Your Metabolism</h5>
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
                            <img src="/images/ig-every-img.png" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="sec-text">
                            <h2>How To Lose Weight Fast By Activating The Master Controller Of Your Metabolism…Your BioThermal Switch</h2>
                           
                        </div>
                    </div>
                        </div>
                </div>
            </div>

            <div class="second-sec">
                <div class="container">
                    <div class="col-md-12">
                        <div class="sec-text">
                            
                          
                            <p>
                                New research shows that when it comes to losing weight, what matters most is the speed of your metabolism, but not everyone is blessed with a fast and efficient fat burning metabolism. 
                            </p>
                            <p>
                               Luckily, there is a way for anyone wanting to lose weight to shift their metabolism into fat burning mode almost immediately by flipping on what scientists call the BioThermal Switch.
                            </p>
                            <p>
                               The BioThermal Switch is known as the master controller of your metabolism.
                            </p>
                            <p>And when it’s turned up high, it activates fat burning genes deep inside your fat cells forcing them to convert their contents (stored fat) into usable energy.</p>
                            <p>
                               In other words

  <p>
     The BioThermal Switch changes the way you use stored fat, making it the preferred source of energy to power
       you through the day. And it doesn’t just target one place either. When turned on, the Biothermal Switch 
      changes the way your ENTIRE body eliminates stored fat.

      <p>
         Which means that once the BioThermal Switch is activated and the process begins,
           you’ll start burning more unhealthy fat from EVERYWHERE in your body all at once.

     <p>
       And with IGNITE, it’s never been easier to flip on your BioThermal Switch.

       </p>
    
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
                    <h3>Why Other Weight Loss <br />Formulas Fail…</h3>

                    <div class="col-md-4">
                        <div class="third-box">
                            <img src="https://funnels.liferenu.com/images/iconfreeff.svg">
                            <h5>A Lack of Research and Scientific Proof  </h5>
                            <p>
                               Far too many fat loss supplements out there use ingredients that lack the backing 
                                of real science and peer reviewed studies. Which means you have no idea of knowing if they’ll  even work.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="third-box">
                            <img src="https://funnels.liferenu.com/images/iconfreeff2.svg">
                            <h5>Ineffective Dosages  </h5>
                            <p>
                             A lot of supplements out there fail to use what’s known as the clinically 
                                effective dose of their active ingredients. What this means is that they use less than what the studies have shown to be effective.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="third-box">
                            <img src="https://funnels.liferenu.com/images/iconff3.png">
                            <h5>Added Fillers And Stimulants </h5>
                           
                            <p>
                               Too many companies out there add unnecessary and sometimes harmful fillers
                                 to their supplements as well as stimulants designed to make you feel like it’s working when it’s really not.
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
                            <h3>So… What Would The “Perfect” Fat Burning <br />Formula Look Like?</h3>
                        </div>
                    </div>
                    <div class="col-md-6 ">
                        <div class="forth-text">
                            <!--  <h3>So… What Would The “Perfect” Thyroid And Metabolism Support Formula Look Like?</h3>-->

                            <p>
                               A few short years ago, we launched a revolutionary fat burning supplement that sent shockwaves through the weight loss industry due to its new mechanism of action.
                            </p>

                            <p>
                              Since then, IGNITE  has gone on to become one of the best selling fat loss supplements on the market and our #1 best selling fat burning formula for the past 2 years.
                            </p>

                            <p>
                              Both women and men have used IGNITE to flip on their BioThermal Switch, accelerating their metabolism and shifting their bodies into fat burning mode.
                            </p>

                            <p>
                               However at LIFERENU, our goal isn’t just to help people lose weight, look their best, enhance their energy, and regain their self-confidence. We want to help people transform themselves in every way so that they can live their best life at any age. So when it came to designing the new and more powerful IGNITE, our mission was clear.
                            </p>

                            <p>
                               Create a stronger, bolder, more biologically active fat loss formula using the latest in scientific research. Not old science and outdated ways of looking at metabolism or weight loss, but the newer more cutting edge science that turns the tables on everything we thought we knew. 
                            </p>

                          

                        </div>
                    </div>
                    <div class="col-md-6 ">
                        <div class="f-imgg">
                            <img src="/images/ig-four-side-1.png" />
                        </div>
                        </div>
                        </div>
                     <div class="row align-items-center mt-5">
                        <div class="col-md-6 ">
                        <div class="f-imgg">
                            <img src="/images/ig-four-side-2.png" />
                        </div>
                        </div>
                       <div class="col-md-6 ">
                        <div class="forth-text">
                            <!--  <h3>So… What Would The “Perfect” Thyroid And Metabolism Support Formula Look Like?</h3>-->

                           
                            <p>
                               We painstakingly fortified and upgraded key components of our original formula by scouring the medical research and finding breakthrough science that made our formula better.


                            </p>

                            <p>
                              We added new and more powerful ingredients backed by the most recent and most rigorous double-blind, placebo-controlled clinical studies. 
                            </p>
                              <p>
                               And re-confirmed our dosages to match what scientists say is NOW the most clinically effective dose. That way, you know exactly what you’re getting and the scientifically proven reason why.
                            </p>

                            <p>
                               IGNITE is guaranteed to help you lose weight — without stimulants — by using ingredients specifically designed to activate your BioThermal Switch
                            </p>

                            <p>
                               It also has more of the best herbal and plant extracts available in the world, shown to boost your fat burning metabolism and optimize your ability to lose weight
                            </p>

                            <p>
                               Our goal was simple. We wanted to create a high-quality, results driven supplement that anyone can use to lose weight fast, while flooding their body with the most energy possible by activating their BioThermal Switch…
                            </p>
                            <p>…and we did just that.</p>


                        </div>
                    </div>
                    
                      
                     </div> 
                </div>
            </div>

            <div class="fifth-sec">
                <div class="container">
                    <h1>IGNITE</h1>
                    <h2>The Most-Advanced Fat Burning Supplement On The Planet</h2>
                    <div class="col-md-6">
                        <div class="fifth-img">
                            <br />
                            <br />
                            <img src="/images/ig-IGNITE.png" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="fifth-text">
                            <p>
                              Welcome to the future of weight loss. IGNITE is the most advanced science-backed thermogenic fat loss formula ever developed.And it allows you to quickly shed unwanted body fat through the activation of your BioThermal Switch.        
                            </p>
                            <p>So that you can…</p>
                            <h4>Supercharge Your Metabolism</h4>
                            <p>
                                IGNITE was expertly formulated to convert stored fat into readily usable energy through its activation of the Bio Thermal Switch.
                            </p>

                            <h4>Burn Body Fat 24/7</h4>
                            <p>
                              Our advanced formula is designed to crank up energy expenditure even while at rest. Which means you’ll burn more fat 24/7
                            </p>
                            <h4>Prevent New Fat From Forming</h4>
                            <p>Unlike most fat burning supplements, we’ve also added unique Lipogenic (fat burning)  nutrients designed to discourage and resist the formation of new fat. Which means no more rebound weight gain either..</p>
                            <p>This groundbreaking formula was specifically designed to help both men and women who want to lose weight fast and in the most efficient way possible.  IGNITE is our flagship fat loss formula and a testament to our determination and desire to build the world's best and most effective fat burning supplement. </p>
                            <h4>Be part of the NEW science of weight loss</h4>
                          
                        </div>
                    </div>
                    <div class="link-text">
                        <a href="#forms">Reserve your 14 day sample of IGNITE Today.</a>
                    </div>
                </div>
            </div>

            <div class="sixt-sec">
                <div class="container">
                    <div class="sixt-sec1">
                        <h2>Unmatched Quality And Scientifically Validated Ingredients</h2>
                        <p>
                          We spent years selecting only the most scientifically proven ingredients at the right potency and dosage for a
                             unique blend designed to activate the BioThermal Switch.
                        </p>
                    </div>
                    <div class="sixt-list">
                        <ul>
                            <li><strong>Capsimax - </strong>Capsimax is a patented, time-released form of the Bio Thermal Switch activating nutrient capsaicin. It also encourages the formation of new mitochondria which are the energy producers inside of your cells. The more mitochondria you have, the more energy your cells create and the more fat you burn. 
                            </li>
                            <li><strong>Epigallocatechin AKA EGCG - </strong>EGCG is a powerful green-tea extract clinically shown to accelerate fat loss. Researchers from the University of Geneva discovered that EGCG  could burn  fat 24/7 no matter what you’re doing! And EGCG is a proven metabolism booster. Plus it destroys fat cells.
                            </li>
                            <li><strong>RASPBERRY KETONES  - </strong>Raspberry Ketones are compounds that give raspberries their distinct smell. They’re also incredible fat burners. Raspberry Ketones are structurally similar to capsaicin and like capsaicin, they create a thermogenic effect in the body. In other words, they burn fat by generating heat. Studies have shown that they can boost metabolism. Increase fat breakdown and stimulate the release of hormones which helps regulate your metabolism and blood sugar levels.
                            </li>
                            <li><strong>L-TYROSINE AND L-CARNITINE - </strong>Supplementing with tyrosine increases levels of the neurotransmitter dopamine. And dopamine boosts calorie loss. L-Carnitine has been shown to accelerate fat burning primarily through its  activation of mitochondria.  And both nutrients work by activating the BioThermal Switch.
                            </li>
                            <li><strong>KOLA NUT AND CAFFEINE  - </strong>These nutrients have been proven to help boost fat loss by accelerating the release of fatty acids into the bloodstream where they can be used for energy.  
                            </li>
                          
                        </ul>
                    </div>

                    <div class="lasttext-part">
                        <p><strong>IGNITE Activates Your BioThermal Switch So That You Can Lose Weight Faster and Easier Than Ever Before…</strong></p>
                        <p>
                            "Losing weight shouldn’t be so difficult. And thanks to IGNITE it doesn’t have to be. Through its activation of your BioThermal Switch and the acceleration of  your fat burning metabolism, IGNITE helps you burn fat around the clock. There’s never been anything as effective as IGNITE."
                        </p>
                    </div>
                </div>
            </div>

            <div class="seven-sec">
                <div class="container">
                    <div class="col-md-8">
                        <h2>It’s Time To STOP The <br />Weight Loss Struggle.</h2>
                        <p>
                           IGNITE is scientifically optimized to activate your BioThermal Switch and turn your metabolism into a fat burning machine.
                        </p>
                        <p>
                            Packed with 7 fat burning ingredients — this is more than “just a weight loss supplement.” IGNITE is THE weight loss supplement. Redefining what it means to have a fast, efficient and healthy fat burning metabolism.  
                        </p>
                        <p></p>
                        <ul>
                            <li>✓ IGNITE Is The Answer To A FULLY Optimized Metabolism
                            </li>
                            <li>✓ Activates Your BioThermal Switch To Supercharge Your Ability To Burn Fat
                            </li>
                            <li>✓ Floods Your Body With Usable Energy
                            </li>
                            <li>✓ Torches Fat From Your Most Stubborn Areas
                            </li>
                            <li>✓ Keeps You In Fat Burning Mode Around The Clock
                            </li>
                            <li>✓ Unmatched quality, potency and purity
                            </li>
                        </ul>
                        <p>
                           You deserve fast and easy weight loss and with IGNITE you can have it all!!
                        </p>
                        <p>
                           We are so confident in the science driven results behind IGNITE, we want you to experience its fat-burning benefits for the next 14 days without obligation.
                        </p>
                        <p>Ready to finally have the body of your dreams?</p>
                    </div>
                </div>
            </div>

            <div class="eight-sec">
                <div class="container">
                    <h2>EXCLUSIVE OFFER FOR TODAY ONLY!</h2>
                    <p>
                       Here's What People Just Like You Have To Say About IGNITE
                    </p>
                    <p><strong>Ready to transform your life?</strong></p>
                    <div class="lastform">
                        <div class="col-md-6">
                            <div class="boximages">
                                <img src="/images/ig-IGNITE.png" />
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

                                    <input type="submit" class="btn" value="Claim Free Bottle">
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


       <script>
 function saveData() {
 
 var date = new Date();
    date.setTime(date.getTime()+(1*24*60*60*1000));
  document.cookie="fname="+document.getElementById('fname').value+"; expires=" + date;
  document.cookie="email="+document.getElementById('email').value+"; expires=" + date;

var fnames = document.getElementById('fname').value;
var emails = document.getElementById('email').value;
var utls = '<?= urlencode($utmvar)?>';
var fulls = 'type=igftlead&firstName='+fnames+'&emails='+emails+'&'+utls;
 //alert('Data Saved!');
 addItemform('jsondata1', fulls );  openModal('vsl_optin_ns.php');
}
 //alert('SAVED DATA: '+document.cookie);
</script>
<?php 


$abc = "<script>document.getElementById('fname').value</script>";
$ccc = "<script>document.getElementById('email').value</script>";
$_SESSION['secureUrl'] = 'https://secure.liferenu.com/ig-ft-co-v1';

?>
<script type="text/javascript">
// dynamically change the page title.
jQuery(document).prop('title', 'LIFERENU IGNITE');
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
                 <div class="checkout-cls">
                  <h4>  Terms for Checkout Page:                   </h4>

                 <p> Today you can get a 14-day supply of IGNITE for Free...just pay the cost of shipping and processing. Shipped directly to your doorstep, 
                    the complimentary sample is yours to keep. To make sure you never go a day without IGNITE, on day 15, you’ll be added to our popular subscription
                     program where you can cancel at any time.</p>  

             <p> You'll receive a 1 month supply of IGNITE every month after your subscription has been activated 
                 for only $49.00 plus $4.99 shipping and processing.</p>
          <p>You may cancel with no hassle anytime by contacting help@LIFERENU.com and the subscription will be
               immediately canceled with no additional charges.</p>

                  </div>  
                
                </div>
           </div>
        </footer>
<footer>
        <div class="container">
            <div class="row">
                <div class="footer-logo">
                    <img src="/images/footerlogo.png">
                </div>
                <div class="copyright">
                    <p>Copyright © 2021 LifeRenu - All Rights Reserved</p>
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

       

    </div>
</div>

