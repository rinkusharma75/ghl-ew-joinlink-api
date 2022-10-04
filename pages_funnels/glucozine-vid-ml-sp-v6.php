<style>
	@import url('https://fonts.googleapis.com/css2?family=Montserrat:&display=swap');

body {
    font-size: 16px;
    width: 100%;
    font-family: 'Montserrat', sans-serif;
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

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

a {
    text-decoration: none;
}

    a:hover {
        color: #f9eeee;
    }

img {
    width: 100%;
    vertical-align: middle;
}

.simply-para {
    font-style: normal;
    font-weight: normal;
    font-size: 36px;
    line-height: 44px;
    color: #505050;
}

.arrow-boxx {
    display: flex;
}

.arrow-boxx {
}

.btm-icon img {
    width:30px;
}
.sec-1 {
    margin-top:80px;
    margin-bottom:40px;
}

.sec-2 {
    background-color: #F7F7F7;
}

.para-2 {
    font-weight: 500;
    font-size: 28px;
    line-height: 34px;
    text-align: center;
    padding: 0 160px;
}

    .para-2 span {
        color: #6CAC44;
        font-weight: 700;
    }

.ar-cls img {
    width: 170px;
}

.q-img {
    text-align: right;
}

    .q-img img {
        width: 60px;
    }

.num-cls img {
    width: 60px;
    margin-right: 10px;
}

.num-txt p {
    font-style: normal;
    font-weight: 400;
    font-size: 22px;
    line-height: 28px;
    color: #505050;
}

.sec-3 .title-area h2 {
    font-weight: 600;
    font-size: 18px;
    line-height: 22px;
    color: #505050;
}

.grn-color {
    color: #6CAB44;
}

.buy-btn {
    background-color: #6cac44;
    font-size: 18px;
    font-weight: 600;
    color: #fff;
    padding: 5px 20px;
}

.pp-txt {
    font-style: normal;
    font-weight: 500;
    font-size: 28px;
    line-height: 34px;
    margin: 0;
    padding-right: 120px;
    color: #505050;
}

.pro-txt h2 {
    font-weight: bold;
    font-size: 80px;
    line-height: 96px;
    color: #6CAC44;
    letter-spacing: 0.03em;
}

.pro-txt p {
    font-weight: normal;
    font-size: 22px;
    line-height: 28px;
    color: #505050;
    padding-right: 100px;
    margin: 0;
}

.pp-txt-2 {
    font-weight: 400;
    font-size: 22px;
    line-height: 28px;
    color: #505050;
    margin: 0;
    padding-right: 120px;
}

.sec-4 {
    background: #F7F7F7;
    padding: 60px 0;
}

.sec-5 {
    padding: 60px 0;
}

.dash-bdr {
    border: 1px dashed #A9A9A9;
}

.dc-img-cls {
    margin-right: 50px;
}

.data-list-cls {
    margin: 0;
    padding: 0;
    list-style: none;
}

    .data-list-cls li {
        display: flex;
        margin-bottom: 30px;
        margin-right: 90px;
    }

.sec-2 {
    padding: 50px 0;
}

    .sec-2 p {
        font-style: normal;
        font-weight: 400;
        font-size: 28px;
        line-height: 34px;
        color: #505050;
        margin: 0;
    }

        .sec-2 p span {
            color: #6CAC44;
        }

.user-icon-count img {
    width: 80%;
}

.g-para {
    font-size: 22px;
    font-weight: normal;
    line-height: 28px;
}

.sec-6 {
    background-color: #f6f6f6;
    padding: 60px 0;
}

    .sec-6 .title-area-detail h2 {
        font-size: 36px;
        font-weight: bold;
        color: #505050;
        text-align: center;
    }

    .sec-6 .title-area-detail p {
        font-size: 28px;
        font-weight: 500;
        color: #505050;
        margin: 0;
        padding: 30px 0;
    }

    .sec-6 .icon-image-cls h3 {
       font-size: 18px;
    font-weight: bold;
    color: #505050;
    margin-bottom: 0;
    margin-top: 15px;
    }
.icon-image-cls img {
    width:100px;
}
.icon-image-cls {
    padding:20px;
}
.sec-7 .title-area-detail h2 {
    font-size:86px;
    color: #6cac44;
    font-weight: bold;
        line-height: 85px;

}
.sec-7 .title-area-detail p {
    font-size: 36px;
  font-weight: normal;
  color: #505050;
}
@media only screen and (min-width: 320px) and (max-width: 940px) {
}

	<style>

	<?php
	/*Clear Cart*/
	unset($_SESSION['cart']);
	unset($_SESSION['cartcount']);


	$productnames3=array('GLUCOZINE 3 Bottles ');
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
$_SESSION['secureUrl'] = 'https://secure.liferenu.com/gz-vid-ml-co-v1';



	require_once(ROOT . '/includes/page_template_parts/multi-json-order-logic-front.php');
	?>

<section class="sec-1">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <p class="simply-para"><strong>The Simply Morning Habit</strong> Men Are Using To Supercharge Their
                         Metabolism And Accelerate Their Weight Loss Without Giving Up Any Of Their 
                        Favorite Foods Or Spending Hours Exercising…</p>
                       <div class="dash-bdr mt-5 mb-5"></div>
                </div>
             

            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="arrow-boxx">
                        <div class="ar-cls">
                            <img src="https://funnels.liferenu.com/images/26.svg" />
                        </div>
                        <div>
                            <p class="para-2">
                                All By Adding One Simple 
  <span>30-Second Habit</span> To Their Daily Routine That Flips On What Experts Call <span>The Metabolic Master Switch…</span>
                            </p>
                        </div>
                        <div class="ar-cls">
                            <img src="https://funnels.liferenu.com/images/27.svg" />
                        </div>
                    </div>
                </div>
                <div class="col-md-12 text-center">
                    <div class="btm-icon">
                        <img src="https://funnels.liferenu.com/images/28.jpeg" />
                    </div>
                </div>
            </div>

        </div>
    </section>
