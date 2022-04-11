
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

p,li,a,h1,h2,h3,h4,h5,h6{
font-family: 'Montserrat';
}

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
    background: url(/images/hero-banner-tz.png);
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
        font-size: 35px;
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
    background-image: url(/images/sec-2-bg-tz.png);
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
    background: url(/images/bg_3-tz.png);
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
    background: url(/images/bg_4-tz.png);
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
  
    color:#d78823;
	font-size: 26px;

margin-top: -2px;
}
.icon-para {
    display:flex;
}
    .icon-para i {
        padding-right:10px;
        padding-top:3px;
    }
    </style>

	
<?php

    /*Clear Cart*/
    unset($_SESSION['cart']);
    unset($_SESSION['cartcount']);


$productnames=array('THRYOZINE Free Trial');
$sku=array('THRYOZINE-FREE-TRIAL');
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
                                            <font style="font-weight: 300; font-size: 32px;"> #1-Selling Thyroid Formula Known For Its Ability To Maximize Your Metabolism And Remove The BioChemical  Blockages That’s Keeping You From Losing Weight  ($89.00 Value)</font></h2>

                                        <div class="product-imgmob">
                                            <a href="#forms" class="hidden-lg hidden-md- hidden-sm">Click Here To Claim a Sample</a>
                                            <div class="btm hidden-lg hidden-md- hidden-sm">
                                                <p>Use THYROZINE to:</p>
                                                <h5>Boost Thyroid Function // Block Fat Causing
               <br />
                                                Chemicals // Supercharge Your Metabolism</h5>
                                            </div>

                                            <img src="https://funnels.liferenu.com/images/THYROZINE-tz.png">
                                        </div>
                                        <a href="#forms" class="hidden-xs">Click Here To Claim a Sample</a>

                                        <br />
                                        <div class="btm hidden-xs">
                                            <p>Use THYROZINE to:</p>
                                            <h5>Boost Thyroid Function // Block Fat Causing
               <br />
                                                Chemicals // Supercharge Your Metabolism</h5>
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
                    <div class="col-md-6">
                        <div class="sec-img">
                            <img src="/images/every-img-tz.png" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="sec-text">
                            <h2>Could Everyday Chemicals Be Keeping You From Losing Weight?</h2>
                            <div class="">
                                <p class="icon-para">
                                   <i class="fa fa-arrow-circle-right arrow-cir-icon"></i> Experts agree that healthy thyroid hormones are vital for weight loss.
                            But what happens when you’re making plenty of thyroid hormones and your body can’t use them?
                                </p>
                                <p class="icon-para">
                                   <i class="fa fa-arrow-circle-right arrow-cir-icon"></i>So what is a Biochemical Blockage?</p>
                            </div>
                           
                           
                        </div>
                    </div>
                </div>
            </div>

            <div class="second-sec">
                <div class="container">
                    <div class="col-md-12">
                        <div class="sec-text">
                            
                            <h4>You gain weight. </h4>
                            <p>
                            </p>
                            <p>
                                And as it turns out, our inability to use thyroid hormones effectively is a lot more common than most people think.
                            </p>
                            <p>
                                And it’s due to what experts call a BioChemical Blockage. 
                            </p>
                            <p>This “Biochemical Blockage”...</p>
                            <p>
                                Doesn’t just make it impossible to lose weight, it actually makes it MUCH more likely that you’ll gain it instead.

  <p>
      So what is a Biochemical Blockage?

      <p>
          Put simply, it’s when environmental chemicals found in processed foods, household products, air and even water mimic your body’s own natural hormones and bind to your hormone receptors.

     <p>
         In doing so, they block your real hormones from doing their job which can be a big problem for your metabolism and thyroid hormones are particularly vulnerable.

         <p>
             Luckily, new research suggests that there is a simple and easy way to protect your thyroid hormones and your metabolism. 

             <p>
                 A way to block these rouge chemicals, enhance thyroid function and boost your metabolism. </p>
                             <p>
                                    Using nothing more than a few unique and highly potent herbs.

    <p>
        Here at LIFERENU, we’ve taken that science to heart…

    <p>
        And we’ve put together a supplement specifically designed to overcome these BioChemical Blocks.

  <p>
      We call it THYROZINE.<p>

                                <p>And it works by supporting healthy thyroid hormone function while at the same time blocking the actions of these thyroid disrupting chemicals. </p>

    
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
                    <h3>Why Other Thyroid And Metabolism Formulas Fail…</h3>

                    <div class="col-md-4">
                        <div class="third-box">
                            <img src="https://funnels.liferenu.com/images/iconfreeff.svg">
                            <h5>A Lack of Research and Scientific Proof </h5>
                            <p>
                                Far too many supplements out there use ingredients that lack the backing of real 
        science and peer reviewed studies. Which means you have no idea of knowing if they’ll  work.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="third-box">
                            <img src="https://funnels.liferenu.com/images/iconfreeff2.svg">
                            <h5>Ineffective Dosages  </h5>
                            <p>
                                A lot of supplements out there also  fail to use what’s known as the clinically effective dose of their active ingredients. 
        What this means is that  they use less than what the studies have shown to be effective.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="third-box">
                            <img src="https://funnels.liferenu.com/images/iconff3.png">
                            <h5>Added Fillers And Stimulants
                            </h5>
                            <p>
                                Too many companies out there add unnecessary and sometimes harmful fillers to their
         supplements as well as stimulants designed to make you feel like it’s working when it’s really not.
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
                            <h3>So… What Would The “Perfect” Thyroid And Metabolism Support Formula Look Like?</h3>
                        </div>
                    </div>
                    <div class="col-md-6 ">
                        <div class="forth-text">
                            <!--  <h3>So… What Would The “Perfect” Thyroid And Metabolism Support Formula Look Like?</h3>-->

                            <p>
                                Last year we launched a revolutionary thyroid supplement that sent shockwaves through the fitness and healthcare industry. 
     Because it did what so many others fail to do…It boosted thyroid function while protecting your hormones from BioChemical Blockages.
                            </p>

                            <p>
                                Since then, THYROZINE has gone on to become one of the best selling thyroid and metabolism supplements 
    on the market and our #1 best selling metabolism formula ever..
                            </p>

                            <p>
                                Both women and men from all over the world have used THYROZINE to protect themselves from BioChemical Blockages while
     also optimizing thyroid function. And in doing so, accelerate their metabolism and boost hormonal health.
                            </p>

                            <p>
                                But at LIFERENU, our goal isn’t just to help people optimize their hormones, lose weight, 
    look their best, enhance their energy, and regain their self-esteem. We want to help them transform themselves in every way possible.  
    So when it came to designing  the new THYROZINE our mission was clear.
                            </p>

                            <p>
                                Create a stronger, bolder, more biologically active thyroid and metabolism  formula using the latest in scientific research.
      Not old science and outdated ways of looking at metabolism or weight loss, but the newer more cutting edge science
      that turns the tables on everything we thought we knew.
                            </p>

                          

                        </div>
                    </div>
                    <div class="col-md-6 ">
                        <div class="f-imgg">
                            <img src="/images/lfdrte.png" />
                        </div>
                        </div>
                        </div>
                     <div class="row align-items-center mt-5">
                        <div class="col-md-6 ">
                        <div class="f-imgg">
                            <img src="/images/four-side-1-tz.png" />
                        </div>
                        </div>
                       <div class="col-md-6 ">
                        <div class="forth-text">
                            <!--  <h3>So… What Would The “Perfect” Thyroid And Metabolism Support Formula Look Like?</h3>-->

                           
                            <p>
                                We painstakingly fortified and upgraded key components of our original formula by scouring the 
    medical research and finding breakthrough science that made our formula better.
                            </p>

                            <p>
                                We also added new and more powerful ingredients backed by the most recent and most rigorous double-blind, placebo-controlled 
    clinical studies in existence.
                            </p>
                              <p>
                                Reconfirming our dosages to match what scientists say is NOW the most clinically effective dose. 
    That way, you know exactly what you’re getting and the scientifically proven reason why.
                            </p>

                            <p>
                                THYROZINE is guaranteed to help you optimize thyroid function, enhance your metabolism and 
    help you lose weight — without stimulants — by using ingredients specifically designed to boost
     thyroid function and protect you from BioChemical Blockages.
                            </p>

                            <p>
                                It also has more of the best herbal and plant extracts available in the world, shown to boost your fat
     burning metabolism and optimize your hormones and your ability to lose weight
                            </p>

                            <p>
                                Our goal was to create a high-quality, results driven supplement for anyone wanting to improve their thyroid function,
     optimize their metabolism and lose weight, while looking and feeling their best. While at the same time protect them 
    from BioChemical Blockages… 
                            </p>
                            <p>…and we did just that.</p>


                        </div>
                    </div>
                    
                      
                     </div> 
                </div>
            </div>

            <div class="fifth-sec">
                <div class="container">
                    <h1>THYROZINE</h1>
                    <h2>The Most-Advanced Thyroid Support And
                        <br />
                        Hormone Protection Supplement On The Planet</h2>
                    <div class="col-md-6">
                        <div class="fifth-img">
                            <br />
                            <br />
                            <img src="/images/THYROZINE-tz.png" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="fifth-text">
                            <p>
                                Welcome to the future of thyroid and metabolic health. THYROZINE is the most advanced science-backed thyroid formula ever 
               developed. And it allows you to quickly optimize your metabolism and shed unwanted body fat by protecting you
                from BioChemical Blockages.             
                            </p>
                            <p>Giving You…</p>
                            <h4>Energy to make the most out of every day!</h4>
                            <p>
                                Thyrozine is formulated with natural ingredients to help promote healthy thyroid function,
               supercharge your  metabolism and boost energy levels.
                            </p>

                            <h4>Balanced Hormone Function</h4>
                            <p>
                                An imbalance in thyroid hormones can affect your ability to lose weight, cause mood swings, interrupt your sleep, and many other aspects
              of your daily life. Thyrozine is formulated to help support healthy thyroid function.
                            </p>
                            <h4>Protection Against BioChemical Blockages</h4>
                            <p>Thyrozine contains natural ingredients known for their ability to block harmful chemicals from interfering with your metabolism.  </p>
                            <p>This groundbreaking formula was specifically designed to help both men and women who want healthy thyroid function and to protect their metabolism from harmful chemicals. THYROZINE is our flagship thyroid and metabolic support formula and a testament to our determination and desire to build  the world's best and most effective thyroid supplement. </p>

                            <h4>Be part of the NEW science of weight loss</h4>
                        </div>
                    </div>
                    <div class="link-text">
                        <a href="#forms">Reserve your 14 day sample of THYROZINE Today.</a>
                    </div>
                </div>
            </div>

            <div class="sixt-sec">
                <div class="container">
                    <div class="sixt-sec1">
                        <h2>Unmatched Quality And Scientifically Validated Ingredients</h2>
                        <p>
                            We spent years selecting only the most scientifically proven ingredients at the right potency
         and dosage for a unique blend designed to protect and support thyroid function.
                        </p>
                    </div>
                    <div class="sixt-list">
                        <ul>
                            <li><strong>KSM-66 (Ashwagandha) - </strong>Ashwagandha has been shown in clinical studies to increase thyroid hormone levels and it protects against BioChemical Blockages. KSM-66 is the purest and most potent form of Ashwagandha on the planet. It works through a process called molecular docking where it acts much like a placeholder for thyroid hormones. As long as Ashwagandha  is “docked” in the receptor site, chemicals can’t park there, but thyroid hormones can.
                            </li>
                            <li><strong>TL-Tyrosine - </strong>This amino acid is used by the thyroid to make T4 and T3. It is also required to produce vital neuro-transmitters, including your body's natural feel good drug dopamine.
                            </li>
                            <li><strong>Blueberry Extract - </strong>Blueberry Leaf Extract is what’s known as the thyroid scrubber. It helps to destroy free radicals and toxins that can damage the thyroid gland.
                            </li>
                            <li><strong>Guggul - </strong>An extract of Commiphora mukul, guggul was shown in one pre-clinical study to support the activity of the enzyme that converts T4 into the most active thyroid hormone, T3.
                            </li>
                            <li><strong>Bladderwrack:  - </strong>A seaweed known for its ability to concentrate and store iodine in the most biologically available forms, making it ideal for enhancing thyroid function.
                            </li>
                            <li><strong>Selenium And Zinc:  -</strong>These two minerals activate thyroid hormone.</li>
                            <li><strong>Coleus Forskohlii:  -</strong>A plant native to India it also helps to activate thyroid hormones. In one 12 week study participants given this plant extract lost 250% more weight than those who weren’t.</li>
                            <li><strong>Vitamin A:  -</strong>This important nutrient supports healthy thyroid function.</li>
                            <li><strong>Vitamin D3:  -</strong>In a study of people who shared a common thyroid condition more than 85 percent of them had low levels of vitamin D, as well as high levels of anti-thyroid antibodies.</li>
                            <li><strong>Vitamin E:  -</strong>A powerful antioxidant and helps protect your thyroid from toxins.</li>
                        </ul>
                    </div>

                    <div class="lasttext-part">
                        <p>
                            "Everyone deserves healthy thyroid function and a fully optimized metabolism. And thanks to THYROZINE it’s now possible. Through its ability to protect you against BioChemical  Blockages while at the same time boosting thyroid function. There’s never been anything as effective as THYROZINE and now you can try it RISK-FREE.”
                        </p>
                    </div>
                </div>
            </div>

            <div class="seven-sec">
                <div class="container">
                    <div class="col-md-8">
                        <h2>It’s Time To Lose Weight And Feel Your Best By Protecting Your Thyroid And Optimizing Your Metabolism</h2>
                        <p>
                            THYROZINE is scientifically optimized to protect you from Biochemical Blockages and make your metabolism faster and more efficient.
                        </p>
                        <p>
                            Packed with 11 thyroid protecting and enhancing ingredients — this is more than “just a 
         thyroid and metabolism supplement.” THYROZINE  is THE thyroid and metabolism supplement. 
         Redefining what it means to have healthy thyroid function and an efficient fat burning metabolism.  
                        </p>
                        <p></p>
                        <ul>
                            <li>✓ THYROZINE Is The Answer To A FULLY Optimized thyroid
                            </li>
                            <li>✓ Protects you from BioChemical Blockages
                            </li>
                            <li>✓ Optimizes thyroid hormone function
                            </li>
                            <li>✓ Supercharges your metabolism
                            </li>
                            <li>✓ Boosts your ability to burn fat
                            </li>
                            <li>✓ Unmatched quality, potency and purity
                            </li>
                        </ul>
                        <p>
                            You deserve healthy thyroid function and a fully optimized metabolism and with THYROZINE you can now have it!
                        </p>
                        <p>
                            We are so confident in the science driven results behind THYROZINE, we want you to experience its
          thyroid and metabolism boosting benefits for the next 14 days without obligation.
                        </p>
                        <p>Ready to finally experience a fully optimized thyroid and a supercharged metabolism?</p>
                    </div>
                </div>
            </div>

            <div class="eight-sec">
                <div class="container">
                    <h2>EXCLUSIVE OFFER FOR TODAY ONLY!</h2>
                    <p>
                        Here's What People Just Like You Have To Say About THYROZINE
                    </p>
                    <p><strong>Get Your 14 Day Sample Today!</strong></p>
                    <div class="lastform">
                        <div class="col-md-6">
                            <div class="boximages">
                                <img src="/images/THYROZINE-tz.png" />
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
                var utls = '1';
                var fulls = 'type=ffftlead&firstName='+fnames+'&emails='+emails+'&'+utls;
                //alert('Data Saved!');
                addItemform('jsondata1', fulls );  openModal('https://funnels.liferenu.com/news/626/vsl_optin_ns.php');
            }
            //alert('SAVED DATA: '+document.cookie);
        </script>
        <script type="text/javascript">
            // dynamically change the page title.
            jQuery(document).prop('title', 'LIFERENU THYROZINE');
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
$_SESSION['secureUrl'] = 'https://secure.liferenu.com/tz-ft-co-v1';

?>
<script type="text/javascript">
// dynamically change the page title.
jQuery(document).prop('title', 'LIFERENU THYROZINE');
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
<!--footer>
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
    </footer-->
  

