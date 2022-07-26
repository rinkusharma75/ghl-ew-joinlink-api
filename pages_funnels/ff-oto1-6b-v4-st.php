 <?php
/*Clear Cart*/
unset($_SESSION['cart']);
unset($_SESSION['cartcount']);
$headingText = 'Month Supply';
$Sku = 'FEMALE-FACTOR';
$ProdName = 'FEMALE FACTOR 6 Bottle';
$ProdType = 'bottle';
$QtyBest = 4;
$QtyGood = 2;
$QtyReg = 6;
$ProdImgBest = CDN . '/images/10x-btl4.png';
$ProdImgGood = CDN . '/images/10x-btl2.png';
$ProdImgReg = CDN . '/images/6-Bottles.png';
$PriceASBest = '44.96';
$PriceASGood = '53.96';
$PriceASReg = '24.50';
$PriceBest = '49.95';
$PriceGood = '59.95';
$PriceReg = '24.50';
$SaveASBest = 36;
$SaveASGood = 23;
$SaveASReg = 10;
$SaveBest = 29;
$SaveGood = 14;
$SaveReg = 0;
$SubBest = 30;
$SubGood = 29;
$SubReg = 28;
$Shipping = 1;
$ShippingAS = 0;
?>

	<style>
		* {
            padding: 0;
            margin: 0;
            box-sizing: border-box;
        }

		
		.above-offer {
                    text-align: center;
                }

                .above-offer h4 {
                    color: red;
                    margin-top: 17px;
                    margin-bottom: 15px;
                }


                .above-offer h3 {
                    line-height: 137%;
                    font-size: 19px;
                    }


        .container {
            width: 85%;
            max-width: 85%;
        }

        .header-oto {
            background-color: rgb(0, 0, 0);
            padding-top: 30px;
            padding-bottom: 25px;
        }

        .stop-text p b {
            color: rgb(237, 56, 51);
        }

        p {
            font-family: 'Lato', sans-serif !important;
        }

        .oto-icons {
            text-align: center;
            margin-bottom: 40px;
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
		.bg-green-box-cls
		{
			background: #5cae26d9;
		}
.fitnes-list sapn.crass {
    margin-right: 5px;
    display: none;
}
        .stop-text p {
            font-family: 'Oswald', sans-serif;
            font-size: 45px;
            color: #fff;
            text-align: center;
            margin-bottom: 0;
        }

            .stop-text p i {
                color: rgb(237, 56, 51);
            }
		.imag-content p {
    margin-bottom: 17px;
}

        .back-button p {
            font-size: 30px;
            color: #fff;
            text-align: center;
        }
		.many-list ul li p
		{font-size: 20px;
    color: #292929;
    text-align: left;
    line-height: 28px;
    margin-bottom: 20px;
    list-style: none;
    font-weight: 100 !important;}
		
		.bg-head-cls h3
		{
		font-size: 25px;
    color: #fff;
    margin-bottom: 25px;
    line-height: 40px;
    text-transform: capitalize;
    font-weight: 600;	
		}
		.fitnes-list ul li p  
		{font-size: 20px;
    color: #fff;
    text-align: left;
    line-height: 28px;
    margin-bottom: 20px;
    font-weight: 100 !important;}

        .section-oto {
            padding-top: 40px;
            padding-bottom: 0px;
            outline: none;
            background-color: #fff;
        }

        .vedio-watch {
            padding: 34px;
            margin: 0px;
            outline: none;
            background-color: rgb(255, 255, 255);
            width: 100%;
        }

        .click-play p {
            font-size: 32px;
            color: #484848;
            text-align: center;
            font-family: 'Ubuntu', sans-serif;
            font-weight: 600;
        }

        footer {
            background-color: #000000;
            padding: 35px 18px 30px;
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
            color: #484848;
            text-align: center;
            font-family: 'Ubuntu', sans-serif;
            font-style: italic;
            font-weight: 300;
        }

        .specail-time {
            border: 10px solid #5cae26;
            background-color: #fff;
            padding: 0 0 20px 0;
        }
.product-sec-image {
  padding-top: 38px;
  padding-bottom: 44px;
}
        .specail-off {
            width: 100%;
            background: #5cae26;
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
                width: 92%;
            }

        .my-carts a {
            font-weight: 600;
            background:#5CAE26;
            font-size: 24px;
            text-align: center;
            display: block;
            color: rgb(255, 255, 255);
            border: 1px solid rgba(0,0,0,0.2);
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.2);
            padding: 10px 0px;
            font-family: 'Lato', sans-serif !important;
            text-decoration: none;
            border-radius: 6px;
        }
.donts-need a {
  background: unset;
  border: unset;
}
        .bottle-for img {
            width: 100%;
        }

        .my-carts {
            width: 40%;
            margin: 0 auto;
        }

            .my-carts img {
                width: 39%;
                margin-top: 15px;
            }

        .my-carts {
            text-align: center;
        }

        .donts-need img {
            width: 28%;
            margin-top: 15px;
        }

        .donts-need {
            text-align: center;
        }

        .my-carts a:hover {
            box-shadow: inset 0 2px 2px 0 rgba(255,255,255,0.22), 0 233px 233px 0 rgba(255,255,255,0.12) inset;
            transform: translateY(-10px);
        }

        .three-get p {
            color: #5cae26;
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
            font-family: 'Lato', sans-serif !important;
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
            font-family: 'Lato', sans-serif !important;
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
            font-family: 'Lato', sans-serif !important;
            text-align: center;
            font-style: italic;
            font-size: 22px;
            font-weight: 400;
        }

        .leav-whens p {
            font-family: 'Lato', sans-serif !important;
            text-align: center;
            font-style: italic;
            font-size: 16px;
            font-weight: 400;
        }

        .ask-moneys p {
            font-family: 'Lato', sans-serif !important;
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
            font-family: 'Lato', sans-serif !important;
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

        #rght {
            display: none;
        }

        .man-video {
            display: block;
        }

        .mob {
            display: none;
        }

        .deskt {
            display: block;
        }

        .mobss {
            display: none;
        }

        @media only screen and (min-width: 320px) and (max-width: 940px) {
		.beingsaidimg img {
                width: 100% !important;
           }
		.plastic-img1 img
		{
		margin-top:40px !important;
		}
		.many-class
		{
		 width: 100% !important;	
		}
		.dc-img img {

    width: 100%!important;
    border: 10px solid #d2d2d2!important;
    margin-left: auto!important;
    margin-bottom: 20px!important;
}
		
		.light-boxx h3{
			padding: 15px 10px !important;
		}
		..plastic-img1 img
		{
			margin-top: 30px!important;
		}
		  .details-sec {
			    padding: 60px 0!important;
		        }
		
		 .above-offer h3 {
                        line-height: 137%;
                        font-size: 19px;
                        }
		
		.box-info-para {
    padding: 20px 20px!important;
}
		.not-all {
    width: 100% !important;
    margin: 0 auto;
    margin-bottom: 20px!important;
}
		span.pinkbg
		{
			font-size: 8px!important;
		}
		.many-list {
    padding: 30px 22px 0px 70px!important;
}
		.many-header h4 {
   line-height: 30px!important;
    font-size: 22px!important;
    
    padding: 25px 20px!important;
		}
		.data-bg-color {
           padding: 13px 10px 13px 10px!important;
           font-size: 12px!important;
		}
            .product-sec .one {
                padding: 0 20px !important;
                text-align: center;
            }

            .product-sec .two {
                padding: 0!important;
            }

            .pro-image img {
                padding: 0!important;
            }

            .pro-info {
                text-align: center;
                padding: 60px 15px!important;
            }

            .deskt {
                display: none;
            }

            .mobss {
                display: block;
            }

            .my-carts {
                width: 93%;
            }

            .expand {
                width: 100%;
            }

            .man-video {
                display: none;
            }

            .mob {
                display: block;
            }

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

                .click-play p br {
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

            .bottle-for img {
                width: 100%;
            }

            .you-save img {
                width: 100%;
            }

            .my-carts {
                width: 100%;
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

                .will-naver p br {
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
        .salescopy .hideit {
            display: none;
        }
    </style>
<?php } ?>

<style>
    .widget-product-image-reg {
        width: 88px;
    }

    .widget-product-image-good {
        width: 177px;
    }

    .details-sec {
         background-image:url(/images/ff-new-july-bg.png);
        background-size: 100% 100%;
        background-position: center center;
        padding:200px 0;
    }

        .details-sec p {
            font-family: 'Montserrat';
            color: #fff;
            margin-bottom: 25px;
        }

    p {
        font-size: 20px;
    }

    .white-bg-para {
        background: #fff;
        color: #000 !important;
        padding: 10px 40px;
    }

    .product-sec h2 {
        text-align: center;
        font-family: 'Montserrat';
        padding: 0px 0 0 0;
        font-weight: 600;
        margin-bottom: 27px;
    }

    .product-sec .one {
        padding: 0 265px;
        text-align: center;
    }

    .product-sec .two {
        padding: 0 150px;
        text-align: center;
        margin-top: 30px;
    }

    .pro-image img {
        width: 100%;
        padding: 70px;
    }

    .pro-info h5 {
        font-weight: 700;
        font-family: 'Montserrat';
        font-size: 19px;
    }

    .btn-cls {
        margin: 10px 0 0px 0px;
        padding: 10px 10px 10px 10px;
        background: #5CAE26;
        width: 100%;
        color: #fff !important;
        height: 50px;
        font-weight: 500;
        font-size: 20px;
        text-transform: capitalize;
    }

    .pro-info {
        text-align: center;
        /*padding: 50px 85px;*/
    }

       

    .term-checkout-sec {
        background-color: #5CAE26;
        padding: 30px 0;
    }

        .term-checkout-sec p {
            color: #fff;
            text-align: center;
            margin-bottom: 15px;
        }

    .footer-botom {
        margin-top: 0 !important;
    }

    .term-checkout-sec h3 {
        color: #fff;
        text-align: center;
        margin-bottom: 20px;
    }

    .product-sec {
        padding: 60px 0;
       
      
         background-image: url(/images/bg-new-latest-ff-st.png);
        background-size: 100% 100%;
        background-position: center center;
    }

    .details-grey-sec {
        background-color: rgb(244, 244, 244);
        padding: 70px 0;
    }

    .data-bg-color {
     margin: 10px 0 0px 0px;
padding: 13px 33px 13px 33px;
background: #5CAE26;
width: 100%;
color: #fff !important;
height: 50px;
font-weight: 500;
font-size: 25px;
text-align: center;
border-radius: 4px;
    }

    .content-section {
        margin: 70px 0 40px 0;
        text-align: center;
    }

    .m-btm {
        margin-bottom: 40px;
    }

    .details-sec h3 {
        color: #fff;
        margin-bottom: 35px;
    }

    .light-boxx {
        background-color: #ffffffdb;
    }

        .light-boxx h3 {
            background: #5CAE26;
            color: #fff;
            text-align: center;
            padding: 15px 0;
            margin-top:0px;
        }
    .box-info-para {
        padding: 30px  60px;
    }
   .dysfunctional-box {
    box-shadow: 0px 4px 6px #bbb7b7;
    background-color: #fff;
    margin-bottom: 55px;
}
   .dysfunctional-heading h5 {
    background-color: #f7f7f7;
    color: #5CAE26;
    padding: 20px 10px;
    font-size: 28px;
    font-weight: 600;
    text-align: center;
    margin: 0;
    line-height: 40px;
    border: 2px solid #5CAE26;
}
   .dysfunctional-pink h5 {
    background-color: #5CAE26;
    color: #fff;
    padding: 20px 10px;
    font-size: 28px;
    font-weight: 600;
    text-align: center;
    margin-top: 0;
    text-transform: capitalize;
}
   .dysfunctional-text {
    padding: 20px 33px 7px;
}
   .tsl-textc p {
    font-size: 20px;
    color: #292929;
    text-align: center;
    line-height: 28px;
    margin-bottom: 20px;
    font-weight: 100 !important;
}
   .section12 {
    padding-top:60px;
    margin-bottom: 20px;
}
.dc-img img {
width: 75%;
    border: 10px solid #d2d2d2;
    margin-left: 70px;
}
   .hero1 {
    position: relative;
   
    background-image: url(/images/female-factor-new-bgg.webp);
    background-size: cover;
    padding: 30px 0 30px;
    color: #fff;
    width: 100%;
}
   .tsl-heading1 h4 {
    font-size: 28px;
    line-height: 40px;
    color: #fffffff0;
    text-transform: capitalize;
}
   .tsl-headingss h4 {
    font-size: 28px;
    line-height: 40px;
    color: #fffffff0;
    text-transform: uppercase;
}
   .tsl-text1 p {
    color: #fff;
    font-size: 16px;
    margin-bottom: 20px;
    line-height: 25px;
    font-weight: 100 !important;
}
   sapn.crass {
    margin-right: 5px;
}
   sapn.crass img {
    width: 4%;
    display:none;
}
   .fitnes-list ul li {
    margin-bottom: 18px;
    font-size: 16px;
    list-style: none;
    font-weight: 100 !important;
}

   .section54 {
    background-color: #fff;
    padding: 50px 0px 50px;
}
   .tsl-text p {
    font-size: 20px;
    color: #292929;
    text-align: left;
    line-height: 28px;
    margin-bottom: 20px;
    font-weight: 100 !important;
}
   .tsl-text h3{
   font-size: 25px;
    color: #292929;
    margin-bottom: 25px;
    line-height: 40px;
    text-transform: capitalize;
    font-weight: 600;
}
   .backed-section {
    background-color: #f7f7f7;
    border-color: #5CAE26;
    border-width: 2px;
    border-style: dashed;
    padding: 40px 35px 30px;
    margin: 0 auto;
    margin-bottom: 70px;
}

   .backed-moeny h5 {
    font-size: 25px;
    color: #292929;
    text-align: center;
    margin-bottom: 25px;
    line-height: 40px;
    text-transform: capitalize;
    font-weight: 700;
}
   .hero9 {
        
    background-image: url(/images/menlifes-sec-bg.png);
    background-size: cover;
    padding: 50px 0 30px;
    color: #fff;
    width: 100%;
    background-position: center top;
}
   .knew-heading h5 {
    font-size: 28px;
    color: #292929;
    text-align: center;
    margin-bottom: 25px;
    line-height: 42px;
    text-transform: capitalize;
    font-weight: 600;
}
   .sectionss7 {
    padding-top: 65px;
    padding-bottom: 80px;
}
   .many-class {
    box-shadow: 0 0 15px #bbb7b7;
    background-color: #fff;
    border-radius: 10px;
    width: 80%;
    margin: 0 auto;
    margin-top: 15px;
}
   .many-header h4 {
    color: #ffffff;
    text-align: center;
    font-size: 30px;
    font-weight: 800;
    margin-bottom: 24px;
    line-height: 40px;
    background-color: #75a25e;
    margin: 0;
    padding: 25px 79px;
    border-radius: 10px 10px 0px 0px;
    text-transform: capitalize;
}
   .many-list {
    padding: 40px 20px 0px 95px;
}
   .many-list ul li {
    font-size: 20px;
    color: #292929;
    text-align: left;
    line-height: 28px;
    margin-bottom: 20px;
    list-style: none;
    font-weight: 100 !important;
}
   .many-list ul li:before {
    content: '';
    width: 30px;
    height: 30px;
    position: absolute;
    background-image: url(https://funnels.liferenu.com/css/ticks.svg);
    background-size: cover;
    background-position: center;
    margin-left: -45px;
}
   .hero5 {
    position: relative;
    background: #5CAE26;
    background-size: cover;
    padding: 25px 0 8px;
    color: #fff;
    width: 100%;
    background-position: center top;
}
   .householed {
    margin-bottom: 25px;
}
   .householed h5 {
    color: #fff;
    font-size: 24px;
    font-weight: 600;
    text-align: center;
    margin-top: 0;
    text-transform: capitalize;
    margin-bottom: 15px;
}
   .householed h3 {
    background-color: #ffffff;
    color: #5CAE26;
    padding: 4px 10px;
    border-radius: 4px;
    font-size: 27px;
    font-weight: 800;
    text-align: center;
    margin-top: 0;
   
    line-height: 38px;
    width: 75%;
    margin: 0 auto;
}
   .householed-ineer {
    text-align: center;
}
.householed-ineer {
    width: 100%;
}
.householed {
    margin-bottom: 25px;
}
.householed {
    width: 100%;
}
.unfortunatly.clearfix {
    width: 100%;
}
.unfortunatly-text {
    margin-top: 10px;
    margin-bottom: 30px;
}
.unfortunatly-text p {
    font-size: 23px;
    color: #292929;
    text-align: center;
}
    .plastic-img1 img {
        width:100%;
    }
    .unfortunatly-text h2 {
        font-weight:600;
    }
    .section15 {
    background-color: #f7f7f7;
    padding: 32px 0px 12px;
}
    .stress-excess {
    width: 100%;
}
    .not-all {
    width: 38%;
    margin: 0 auto;
}
    .not-all h6 {
    font-size: 25px;
    color: #292929;
    text-align: center;
    margin-bottom: 4px;
    font-weight: 700;
    line-height: 35px;
    text-transform: capitalize;
}
    .stress-tooleft img {
    width: 100%;
}
    .section44 {
    background-color: #fff;
    padding-top: 30px;
    position: relative;
    padding-bottom: 40px;
}
    .beingsaid-section {
    width: 100%;
}
    .powerful-heading h5 {
    font-size: 28px;
    color: #292929;
    text-align: center;
    margin-bottom: 25px;
    line-height: 42px;
    text-transform: capitalize;
}
    span.pinkbg {
    background-color: #5CAE26;
    color: #fff;
    padding: 5px 10px;
    border-radius: 4px;
    font-size: 28px;
    font-weight: 700;
    text-align: center;
    margin-top: 0;
    text-transform: capitalize;
}
    .beingsaid-texts p {
    font-size: 20px;
    color: #292929;
    text-align: center;
    line-height: 28px;
    margin-bottom: 20px;
    font-weight: 100 !important;
}
   .beingsaidimg img {
    width: 40%;
}
   .beingsaidimg {
    text-align: center;
    margin: 30px 0px 25px;
}
    .btn-with {
        width:50%;
    }
    .section19 {
            margin: 20px 0 60px 0;
    }
</style>
<?php if(!isset($_GET['nofade'])) { ?>
    <style>
        .salescopy .hideit		{ display:none}
    </style>
<?php } ?>


<?php /*require_once (ROOT . '/includes/page_template_parts/upsell-progress.php') */?>

      <div class="header-oto">
        <div class="container">
            <div class="row">
                    <div class="oto-icons">
                        <img src="https://www.liferenu.co/hosted/images/83/235ec981c04aacb61ba1ceb821cd77/step2.png">
                    </div>
             
                    <div class="stop-text">
                        <p><i class="fa fa-hand-paper-o" aria-hidden="true"></i> <b>Wait!</b> Wait! Discover The Biggest Roadblock To Healthy Female Testosterone Levels...And A Simple Way To Fix It For Good</p>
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
       			<div class="deskt">
        <div class="click-play">
            <p>Click Play To Watch Video Then Follow <br>the Instructions On The Right Side of the Video</p>
        </div>
        <div class="up-on">
            <p>(Instructions Will Pop Up On the Right Side of the Video When Complete)</p>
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
        
        <div class="viedo-offer clearfix">
            <div class="col-sm-12" id="manframs">
            <div class="man-video clearfix">
<div id="vidalytics_embed_QVneXe_dqpwxmZx6" style="width: 100%; position:relative; padding-top: 56.25%;"></div>
<script type="text/javascript">
(function (v, i, d, a, l, y, t, c, s) {
    y='_'+d.toLowerCase();c=d+'L';if(!v[d]){v[d]={};}if(!v[c]){v[c]={};}if(!v[y]){v[y]={};}var vl='Loader',vli=v[y][vl],vsl=v[c][vl + 'Script'],vlf=v[c][vl + 'Loaded'],ve='Embed';
    if (!vsl){vsl=function(u,cb){
        if(t){cb();return;}s=i.createElement("script");s.type="text/javascript";s.async=1;s.src=u;
        if(s.readyState){s.onreadystatechange=function(){if(s.readyState==="loaded"||s.readyState=="complete"){s.onreadystatechange=null;vlf=1;cb();}};}else{s.onload=function(){vlf=1;cb();};}
        i.getElementsByTagName("head")[0].appendChild(s);
    };}
    vsl(l+'loader.min.js',function(){if(!vli){var vlc=v[c][vl];vli=new vlc();}vli.loadScript(l+'player.min.js',function(){var vec=v[d][ve];t=new vec();t.run(a);});});
})(window, document, 'Vidalytics', 'vidalytics_embed_QVneXe_dqpwxmZx6', 'https://quick.vidalytics.com/embeds/t4218U2g/QVneXe_dqpwxmZx6/');
</script>


                </div>
				
				
				<div class="mob">
                <div id="95_4fImGfCDPcaU_" style="width: 100%; position:relative; padding-top: 175%;"></div>
<script type="text/javascript">
    (function (v, i, d, a, l, y, t, c, s) {
        y='_'+d.toLowerCase();if(!v[y]){v[y]={}}if(!v[y].embeds){v[y].embeds={}}
        t=function(){if(v[d]&&v[d].Embed){var ve=v[d].Embed;c=new ve();c.run(a);c.loadCss();}else{setTimeout(t,1000)}};s=new XMLHttpRequest();s.open("GET",l+'?ac='+(new Date()).getTime(),true);
        s.onreadystatechange=function(){if(s.readyState==4){if((s.status==200||s.status==304)){var sd=JSON.parse(s.responseText);v[y].embeds[a]={type:"video",options: sd};t();}}};s.send();
    })(window, document, 'Vidalytics', '95_4fImGfCDPcaU_', 'https://quick.vidalytics.com/embeds/t4218U2g/95_4fImGfCDPcaU_/player.settings.json');
</script>


</div>				
            </div>
          
            
            <!--div class="col-sm-6 downsell" id="rght">
                    <div class="specail-time clearfix">
                    <div class="specail-off">
                        <p>SPECIAL ONE TIME OFFER</p>
                    </div>
                    <div class="bottle-for">
                        <img src="/images/OTO1-CTA-b.svg">
                    </div>
                    <div class="you-save">
                        <img src="https://images.clickfunnels.com/0c/0d8c1476fd46cbb10352f48167b878/6-male-bottle-.png">
                    </div>
                    <div class="my-carts">
										<a id="button-92757" href="javascript:;" onclick="buySubscribe(<?=$QtyReg?>)"> Yes, Add To My Cart Now </a>
											<img src="https://funnels.liferenu.com/images/grnt.png">
                    </div>
                    <div class="three-get">
                        <p>GET 3 BOTTLES FREE</p>
                    </div>
                    <div class="three-get1">
                        <p>Buy 3, Get 3 Free Special One Time Offer</p>
                    </div>
                    <div class="timelines"></div>
                    <div class="retail-price">
                        <p>(72% Off the Retail Price of $89 Each!)</p>
                    </div>
                    <div class="regulard">
                        <p>Regularly: $534.00</p>
                    </div>
                    <div class="today-only">
                        <p>TODAY ONLY: $147</p>
                    </div>
                    <div class="will-naver">
                        <p>You Will Never See This Offer Anywhere Other<br> Than This Page, Right Now!</p>
                    </div>
                    <div class="leav-whens">
                        <p>When You Leave This Page, <br>This Deal is Expired! </p>
                    </div>
                    <div class="ask-moneys">
                        <p>This Offer Is Covered by Our 60 Day No Questions Asked Money Back Guarantee. If It’s Not For You For Any Reason, Simply <br>Email or Call Us for a Full Refund</p>
                    </div>
                    <div class="choice-so">
                        <p>So the choice is yours...</p>
                    </div>
                    <div class="my-carts">
                       
		 <a id="tmp_button-66320" href="javascript:;" onclick="buySubscribe(<?=$QtyReg?>)"> Yes, Add To My Cart Now </a>
											
                    </div>
                    <div class="donts-need">
                        <a href="https://funnels.liferenu.com/news/656/igm-oto2-v1">No I don't Need this!</a>
						<br/>
						<img src="https://funnels.liferenu.com/images/grnt.png">
                    </div>
                </div>
            </div-->
        </div>
    </div>
    </div>
</div>
</div>
 <div class="details-grey-sec">
        <div class="container">
            <div class="row align-items-center">
                 <div class="col-md-6">
                <div class="dc-img">
                    <img src="/images/25454-ffv1.jpg" />
                </div>
                     </div>
                <div class="col-md-6">
			<div class="imag-content">
                   <p>
                  Hey it’s Sarah, 
                </p>

                    <p>And I am...so excited...that you made the smart decision today and said “YES” to Female Factor.</p>

                    <p>And just so you know...you didn’t just invest in some random “female testosterone boosting supplement”...</p>

                    <p>You made a huge investment in your mind, your body and your future self.</p>

                    <p>And I cannot wait...to hear...about your transformation with Female Factor...</p>

                    <p>  <strong>I’m serious too, I really do expect to hear from you…</strong> </p>
                     <p>
          So you better reach out and let me know about all of the changes you’ve experienced 
                         after you’ve used Female Factor for a few weeks…
        </p>

        <p>
          I LOVE seeing and hearing, how much more confident women become...how lean and toned they get, 
            how fat seems to just melt away...and how much more energized and focused they become after using this breakthrough formula.
        </p>

        <p>Now... you’re gonna be taken to the order confirmation page in just a second…</p>

        <p>But before that happens…</p>
                </div>
            </div>
        </div>
	 </div>
    </div>
    <div class="content-section">
         <div class="container">
            <div class="row">
                 <div class="col-md-12">
                     <div class="m-btm">
                         <span class="data-bg-color">There’s something I have to warn you about. </span>
                         

                     </div>
        <p>And it’s something related to Female Factor…</p>

        <p>So it’s important you pay close attention here…</p>

        <p>Because this is something that can really...and truly be the difference between...awesome, life changing, “I can’t believe I look and feel this great” results…</p>

        <p>And just “okay” results...where you still do keep cortisol levels in check while supporting healthy female testosterone.</p>

        <p>But it’s just not as dramatic or as consistent as it could be if you get this next part right. Now, don’t get me wrong...this warning isn’t about our Female Factor being dangerous or harmful to your body...not at all.</p>

        <p>Instead...</p>

    </div>
                </div>
             </div>
      
    </div>

    <div class="details-sec">
        <div class="container">
            <div class="row justify-content-end">
                <div class="col-md-7 bg-green-box-cls">
                    <h3>This Warning Has To Do With The Way You Use Female Factor Each And Every Day</h3>

              <p>You see, thanks to it’s powerful blend of ingredients, Female Factor has the ability to help curb cortisol levels that begin to creep up on us as we get older. </p>

                        <p>In doing so… </p>

                     

                    </div>
            </div>
        </div>
     
    </div>

    
     <div class="product-sec-image">
         <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="pro-image">
                        <img src="/images/ff-6btl.png" />
                    </div>
                    </div>
                   <div class="col-md-6">
                    <div class="pro-info">
                        <h5> It Gives You Back Your Power…</h5>

        <p>Think about it, by restoring healthy female testosterone levels your body starts burning more fat, sculpts lean and healthy feminine muscle, reignites your energy and boosts your mood. It also rekindles your sex drive.</p>

        <p>Doesn’t that sound incredible? Well it is!</p>

        <p>So while the special blend inside Female Factor does help to curb cortisol…</p>

    </div>
    </div>
    </div>
             </div>
         </div>

    <div class="product-sec">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="light-boxx">
                    <h3>And Kick Starts Female Testosterone Production, Pretty Much From Day 1…</h3>
                        <div class="box-info-para">
                   <p> What virtually every single study on this biological process has shown, is that if you only use the ingredients in Female Factor for a couple of week and then all of a sudden, you stop taking it... </p>

   

                    </div>
                    </div>
                     <div class="light-boxx">
                    <h3>You Can Expect To Practically Throw All Of Your Amazing Results Out The Window</h3>
                        <div class="box-info-para">
   <p>   For example…  </p>

     <p> when it comes to regulating cortisol levels, which is what helps to support health female testosterone production in the first place…</p>

 <p>  Several major studies published by some of the top medical schools in the world found that 
     increased cortisol is essentially a sign of the times…</p>

 <p>  And these days…</p>

     <p> Cortisol levels in women are higher than ever before.</p>

    <p>  For example, in one study, researchers from the University of Washington found higher cortisoll levels in women approaching menopause.</p>

 <p>  And as cortisol and testosterone levels go out of balance…</p>

 <p>  Health problems begin to surface...</p>

 <p>  So after reviewing this study and dozens like it, something hit me...</p>



                    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section12">
        <div class="container">
            <div class="row">
               
            </div>
            <div class="dysfunctional-box clearfix">
                <div class="dysfunctional-heading">
                    <h5>And This Is When I Realized I Needed To Make This Page And Warn You Of This Possibility</h5>
                </div>
                <div class="dysfunctional-pink">
                    <h5></h5>
                </div>
                <div class="dysfunctional-text">
                    <div class="tsl-textc">
                        <p>
                          You see, this reduction of cortisol and the associated increase in female testosterone that comes
                             with it only happens when you’re getting all of the bioactive ingredients inside of Female Factor.
                        </p>

                        <p>When you stop, cortisol levels rise and female testosterone levels plummet.</p>

                        <p>So obviously...If you want to get the absolute best results with Female Factor... you really DO need to take it every single day…</p>

                        <p>That is unless you don’t mind the extra belly, hip and thigh fat, the loss of muscle tone and the mood swings.</p>

                        <p>And based on the fact that you’re reading this right now…</p>

                        <p>I think it’s a safe bet that’s not the case. </p>

                      
                    </div>
                  
                </div>
            </div>
            
          
        </div>
    </div>

    <div class="section2 hero1">
        <div class="container">
            <div class="row">
               
                <div class="col-sm-7">
                    <div class="first-came">
                        <div class="tsl-heading1 bg-head-cls">
                            <h3>That’s Why It's Important To Start Looking at Female Factor As A Female Testosterone “Maintenance” Supplement</h4>
                        </div>
                      
                       <!-- <div class="fitnss">
                            <p>As a fitness expert, trainer, and physique competitor, even I was blown <br>away by this news. </p>
                        </div>
                        <div class="tsl-text1">
                            <p>That many of the seemingly normal items we have in our homes…Are actually destroying our metabolism.Filled with thyroid damaging toxins snuck inside them without us ever knowing.</p>
                            <p>So if you’re endlessly struggling with:</p>
                        </div>-->
                        <div class="fitnes-list">
                            <ul>
                                <li>
                                    <sapn class="crass"><img src="https://funnels.liferenu.com/css/iconcross.svg"></sapn> 
					<p>Something that you keep taking every single day to help you to maintain those results. 
						Much in the same way you’d take a one a day vitamin.</p>
                                </li>
                                 <li>
                                    <sapn class="crass"><img src="https://funnels.liferenu.com/css/iconcross.svg" ></sapn>
					 <p>And if you think about it...</p> </li>
                                 <li>
                                    <sapn class="crass"><img src="https://funnels.liferenu.com/css/iconcross.svg" ></sapn>
					 <p>All the benefits of that one a day vitamin stop the moment you stop taking it.
						 And while the benefits of Female Factor don’t stop immediately…</p>
				    </li>
                                 <li>
                                    <sapn class="crass"><img src="https://funnels.liferenu.com/css/iconcross.svg" ></sapn>
					 <p>They do start to wear off...</p></li>
                                
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6"></div>
            </div>
        </div>
    </div>


    <div class="section54">
        <div class="container">
            <div class="row">
                <div class="wellbeing-section">
                    <div class="wellbeing-texts clearfix">
                        <div class="tsl-text">
                            <h3>That’s Because Female Factor Was Designed To Lower Cortisol Levels So That Your Body Can Make Full Use of Your Female Testosterone </h3>

                            <p>And without it…  </p>

                            <p>Cortisol levels begin to creep up again.</p>

                            <p>Which means the numbers on the scale start to rise, you lose muscle tone, your sex drive and motivation plummet as your energy levels drop.</p>

                            <p>And you don’t want that.</p>

                            <p>Which is why…</p>

                        

                            <p>It’s important to take Female Factor every day…</p>

                            <p>Because it’s truly the only way to help promote long-term results...</p>

                            <p>Now.. once I realized this...I knew I had to figure out a way to make this possible…And 
                                more importantly...affordable...to 
                                the everyday woman who simply wants to stay looking and feeling young, healthy and fit.  </p>

                          

                        </div>
                    </div>

                    <div class="wellbeing-texts clearfix">
                        <div class="tsl-text">
                            <h3>That’s Why Today, I Have a Special, OneTime Only Discount... That Keeps Your Rejuvenated Female Testosterone Levels SAFE...For The Lowest Cost You’ll Ever See</h3>

                            <p>Even cheaper than a once a day vitamin and the reason for this...borderline-ridiculous discount, that I’m about to give you on Female Factor is that I know you’re gonna end up wanting to continue taking our one of a kind female testosterone renewing formula every single day.</p>

                            <p>Especially once you experience...first-hand...just how big of a difference it can really make…And what I’m afraid of….Is that after looking and feeling fantastic becomes your NEW reality…</p>

                            <p>
                               The newly toned and more slender body...the compliments...the attention...and the feelings of confidence that come from actually living life as the best version of yourself is something most women don’t want to give up.
                            </p>

                            <p>And the fact that it could be STOLEN away from you in the blink of an eye, especially if you aren’t already
                                 set up with a secret-stash of Female Factor tucked away in your dresser drawer, or your supplement cabinet, 
                                or wherever you end up keeping it, is pretty scary.</p>
                            <p>Now I’m not trying to alarm you when I say “STOLEN”...
                                 It’s just that LIFERENU.. is a fast growing company…
                                                          </p>
                        </div>
                    </div>


                    <div class="backed-section clearfix">
                        <div class="backed-parts">
                            <div class="backed-moeny">
                                <h5>We’ve Helped Thousands Of Women Resurrect Their “A - Game” When It Comes To Their Health And Fitness… </h5>
                            </div>

                            <div class="emailadress-section clearfix">
                                <div class="col-sm-12">
                                    <div class="emailadres-lefts">
                                        <div class="tsl-text">
                                            <p>Each day our content videos are shown on Facebook literally hundreds- of-thousands of
                                                 times and as a result of our size, and the fact that our Female Factor is
                                                 getting so many women such CRAZY good results...  </p>

                                            <p>Results they never thought possible just taking a natural supplement.</p>

                                            <p>There are a LOT of women out there asking for our Female Factor formula right now.
                                                 In fact, right now, as you read this page…we’re actually shipping out well 
                                                over 10,000 bottles of Female Factor every month…</p>

                                            <p>And that number is projected to triple by the end of the year. </p>

                                            <p>Which, on one hand is awesome, since it means we’re changing a TON of lives by 
                                                getting Female Factor out there to a ton of ladies who need it...</p>

                                            <p>But I have to admit, it’s also a little stressful.</p>

                                            <p>I never know....when our next out of stock is gonna happen, which creates a real problem for my customer service team.</p>

                                            <p>Because we don’t know when we’ll get more Female Factor in, it can take anywhere from 8 to 16 weeks.</p>

                                            <p>That’s two-to-four-months that you could go WITHOUT Female Factor…</p>

                                           
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>



                </div>
            </div>
        </div>
    </div>


    <div class="section35 hero9">
        <div class="container">
            <div class="row">
                <div class="knew-section">
                    <div class="knew-heading">
                        <h5>And That’s Just Not Something I Want You To Risk…</h5>
                    </div>
                    <div class="knew-text">
                        <div class="tsl-text">
                            <p>Especially when studies show that all of the benefits of blocking cortisol sorta STOP when you stop taking the ingredients inside Female Factor.</p>

                            <p>If that happened and you couldn’t order, I’d feel terrible. </p>

                            <p>Because the longer you go without it, the more things go back to the way they were before. In other words, your body starts pumping out cortisol again as your female testosterone levels decline.</p>

                            <p>Which means that belly, hip and thigh fat you lost starts coming back. </p>

                            <p>That new toned and shapely body, begins to disappear. </p>

                            <p>Your mood changes…</p>

                            <p>And that drive and motivation, vanishes.</p>

                            <p>I’m pretty sure you don’t want to go backwards.</p>

                            <p>Afterall…</p>

                          

                        </div>
                       
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="sectionss7">
        <div class="container">
            <div class="row">
                <div class="many-class clearfix">
                    <div class="many-header">
                        <h4>The Reason You Invested In Female Factor Today Is Because…</h4>
                    </div>
                    <div class="many-list">
                        <ul>
                            <li><p>...you know something’s gotta change.</p></li>
                            <li><p>And the last thing you want to do is see an incredible transformation...only to see it all undone.</p></li>
                            <li><p>It’s just not worth it…</p></li>
                            <li><p>And again, this is why I highly recommend that you get as many bottles of Female Factor as you possibly can… </p></li>                       
                            <li><p>Especially given the deal I am about to share with you.</p></li>
                        </ul>
                    </div>
                  
                </div>
            </div>
        </div>
    </div>

    <div class="section22 hero5">
        <div class="container">
            <div class="row">
                <div class="householed">
                    <h3>You See, I Want To Show You How You Can Stay Fully-Loaded Up On Female Factor</h3>
                </div>
                <div class="householed-ineer">
                    <p>For what is truly the lowest price you’ll ever see.</p>

                    <p>What is this low price?</p>

                    <p>Well, let’s start off by saying…</p>

                    <p>It’s less than $1 per day…</p>

                    <p>It’s even less than 82 cents per day…</p>

                    <p>Which...is kind of insane when you consider that the average cost of a drink at Starbucks is almost 4 dollars…</p>

                    <p>Yet for less than a quarter of that amount...</p>

                    <p> Less than 82 cents per day even…</p>
                </div>
            </div>
        </div>
    </div>

    <div class="section19">
      
        <div class="container">
            <div class="row">
                <div class="unfortunatly clearfix">

                    <div class="unfortunatly-text">
                        <h2> You Can Ensure That Your Body Has The Support It Needs To
                             Keep Burning Fat, While Toning And Tightening Up For Months And MONTHS To Come</h2>
                    </div>
                </div>
                <div class="plastic-section clearfix">
			 <div class="row align-items-center">
                    <div class="col-sm-7">
                        <div class="plastic-left">

                            <div class="plastic-water">
                                <div class="tsl-text">
                                    <p>So right now, and only on this page…</p>

                                    <p>For first-time Female Factor customers ONLY…</p>

                                    <p>You have the opportunity to load up on an additional 6 months supply of Female Factor…a total of six more full bottles at thirty servings each…</p>

                                  

                                    <p>For the insanely low investment of just <strong>$24.50 </strong> per bottle....</p>

                                    <p>That’s just 82 cents per day…</p>

                                    <p>And this is not a price you’ll ever see again…</p>

                                    <p>Because it’s not something me or my team can afford to offer on a regular basis…In fact,
                                         the only reason we’re offering this insane discount to you right now is because…</p>
                                   
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-5">
                        <div class="plastic-img1">
                            <img src="/images/ff-6btl.png">
                        </div>
                    </div>
                </div>
		    </div>


                <div class="plastic-section clearfix">
			<div class="row align-items-center">
                    <div class="col-sm-5">
                        <div class="plastic-img1">
                            <img src="/images/ff-6btl.png">
                        </div>
                    </div>
                    <div class="col-sm-7">
                        <div class="plastic-left">

                            <div class="plastic-water">
                                <div class="tsl-text">
                                    <h3>Is Because...</h3>

                                    <p>
                                        <strong>You just invested in Female Factor, so I know you’re actually serious about lowering your cortisol and supporting healthy female testosterone production.  </strong>
                                    </p>

                                    <p>
                                        <strong>I keep seeing more and more research...showing that in order to get the best results, it makes the most sense to keep taking the ingredients in Female Factor regularly…</strong>
                                    </p>

                                    <p>
                                       And I feel like I have...an ethical responsibility...to make it as easy for you to do just that. Even if it means... I’m practically giving away each bottle of Female Factor and not making any profit.
                                    </p>

                                    <p>
                                       So to take advantage of this one-time-only offer and to secure your very own 
                                        six month supply of Female Factor at the unheard of price of just $24.50 
                                        per bottle…Simply click the big button below that says...... 
                                    </p>

				    </div>
                                 
                                </div>
                            </div>
                        </div>
                    </div>

					
					
					
                </div>
              
            </div>
		
		
			
                    <div class="row">
					<div class="my-carts">
                       
		 <a id="tmp_button-66320" href="javascript:;" onclick="buySubscribe(<?=$QtyReg?>)"> Yes, Add To My Cart Now </a>
					 <div class="donts-need">
                        <a href="https://funnels.liferenu.com/news/673/ff-ds-3b-v1-st">No I don't Need this!</a>
						<br/>
						<img src="https://funnels.liferenu.com/images/grnt.png">
                    </div>						
                    </div>
                   
					</div>
        </div>
    </div>


    <div class="section15">
        <div class="container">
            <div class="row">
                <div class="stress-excess">
                    <div class="not-all">
                        <h6>But that’s not all </h6>
                      
                    </div>
                </div>
                <div class="stress-too clearfix">
                    <div class="col-sm-5">
                        <div class="stress-tooleft">
                            <img src="/images/warehouse.jpg">

                        </div>
                    </div>
                    <div class="col-sm-7">
                        <div class="stress-tooleft">
                            <div class="tsl-text">
                           <p>  And our team in the warehouse...will add this additional six months of Female Factor to your existing order, and then get it shipped out to you ASAP.</p>

<p>You should also know that when you add this six month upgrade of Female Factor to your order today for just $24.50 per bottle…</p>

<p>You’re going to be covered by our 60 day 100% money back guarantee...</p>

<p>Which means that…</p>

<p>If for any reason you start taking Female Factor and decide it’s not for you…</p>

<p>It’s no problem at all, we’ll give you a full refund no questions asked…</p>

<p>And just so you know…</p>

<p>Very few people end up asking for refunds, especially after they’ve seen what a tremendous ongoing difference Female Factor makes in their lives…But still, I think it’s only fair we 
    give you as long as you need to truly evaluate and try Female Factor for yourself…</p>

<p>That way, you’re not rushed at all and you get to do it all with ZERO risk… </p>

<p>Because if you’re one of the small number of women who does end up deciding it’s not a good fit for them…you get all your money back.</p>

<p>It’s that simple.</p>

<p>Just 82 cents per day...for something that can keep your body cranking out healthy levels of female testosterone while squashing excess cortisol is truly a bargain.

</p>

<p>I seriously can’t even believe we’re doing this, but we are and this is your chance…so go ahead and click the button below right now… </p>

       
                            </div>
                        </div>
                    </div>
                </div>

              
            </div>
			<div class="row">
					<div class="my-carts">
                       
		 <a id="A1" href="javascript:;" onclick="buySubscribe(<?=$QtyReg?>)"> Yes, Add To My Cart Now </a>
						<div class="donts-need">
                        <a href="https://funnels.liferenu.com/news/673/ff-ds-3b-v1-st">No I don't Need this!</a>
						
                    </div>					
                    </div>
                    
					</div>
        </div>
    </div>

    <div class="section44">
        <div class="container">
            <div class="row">
                <div class="beingsaid-section">
                    <div class="powerful-heading">
                        <h5> <span class="pinkbg">To add an additional 6 month supply of Female Factor to your order.</span></h5>
                    </div>
                    <div class="beingsaid-texts">
                        <p>
                           Plus you should also know that due to our U.S. based manufacturer’s special and naturally-based preservation process…each bottle
                             of Female Factor stays fully active and fresh for a minimum of one year.
                        </p>

                        <p>What that means is that when you stock up today...by adding an additional six bottles to your order at 
                            this one-time-only offer of just $24.50 per bottle...</p>

                        <p>
                           You’ll be absolutely set for up to a year.
                        </p>

                        <p>Alright, well the balls in your court now and it's up to you.</p>

                        <p>The last thing I want to say, is that if you decide to pass up this offer and decide to get more Female Factor later…</p>

                        <p>You’ll be stuck with going to our website and paying $69 per bottle. Over double what you could pay right now.

</p>

                        <p>So not only are you saving money...but your investment is 100% risk free as well due to our 60 day full money back guarantee.</p>

                        <p>But...the choice is yours…</p>

                        <p>If you’re ready to make, possibly one of the best decisions you’ve ever made when it comes to your journey to reclaim your failing female testosterone levels...</p>

    

                       
                        <p>Just click the big Yes, Add To Order button you see below.</p>

                        <p>And I can’t wait for you to hit me up on Instagram or FB to share your experience with Female Factor!</p>
                       
                    </div>
                    
                    <div class="beingsaidimg">
                       <img src="/images/ff-6btl.png" />
                         
                    </div>
                  
                 
                </div>
            </div>
		
		 <div class="above-offer"> 

            <h3>Special One Time Offer: Get 6 Bottles of Female Factor for 50% Off</h3>
            <h4>Only $24.50 Each ($147)</h4>
            <p>100% Money Back Guarantee</p>

        </div>

			
			<div class="row">
					<div class="my-carts">
                       
		 <a id="A2" href="javascript:;" onclick="buySubscribe(<?=$QtyReg?>)"> Yes, Add To My Cart Now </a>
					 <div class="donts-need">
                        <a href="https://funnels.liferenu.com/news/673/ff-ds-3b-v1-st">No I don't Need this!</a>
						
                    </div>						
                    </div>
                   
					</div>
        </div>
    </div>


    
    <footer class="footer-botom">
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
        'event': 'fffMCoreOffer',
        'firstorder': amount
    });  
 </script>

<script>
    $('#tmp_button-66320').click(function(){
        localStorage.setItem('ffoto1' , "147.00" );
    });
  </script>

<script>
    $('#button-92757').click(function(){
        localStorage.setItem('ffoto1' , "147.00" );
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
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyGood?>-<?=$ProdType?>s)', '<?=$Sku?>', <?=$PriceASGood?>, <?=$ShippingAS?>, <?=$QtyGood?>, <?=$SubGood?>, <?=$PriceASGood?>);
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
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyBest?>-<?=$ProdType?>s)', '<?=$Sku?>', <?=$PriceASBest?>, <?=$ShippingAS?>, <?=$QtyBest?>, <?=$SubBest?>, <?=$PriceASBest?>);
    }
    break;
    }
    }
</script>
