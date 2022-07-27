
 <?php
/*Clear Cart*/
unset($_SESSION['cart']);
unset($_SESSION['cartcount']);
$headingText = 'Month Supply';
$Sku = 'FEMALE-FACTOR';
$ProdName = 'FEMALE FACTOR 3 Bottle';
$ProdType = 'bottle';
$QtyBest = 4;
$QtyGood = 2;
$QtyReg = 3;
$ProdImgBest = CDN . '/images/13-Bottles.png';
$ProdImgGood = CDN . '/images/3-Bottles.png';
$ProdImgReg = CDN . '/images/3-Bottles.png';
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
		.product-sec-image
		{
			    margin: 50px 0;
		}

	    .stop-text p {
	        font-family: 'Oswald', sans-serif;
	        font-size: 45px;
	        color: #fff;
	        text-align: center;
	        margin-bottom: 0;
	    }
		.ff-heading-cls
		{
			font-size: 25px;
    color: #fff;
    margin-bottom: 25px;
    line-height: 40px;
    text-transform: capitalize;
    font-weight: 600;
		}
		.fitnes-list ul li p
		{
		font-size: 20px;
    color: #fff;
    text-align: left;
    line-height: 28px;
    margin-bottom: 20px;
    font-weight: 100 !important;	
		}

	        .stop-text p i {
	            color: rgb(237, 56, 51);
	        }

	    .back-button p {
	        font-size: 30px;
	        color: #fff;
	        text-align: center;
	    }
		.imag-content p
		{
			margin-bottom:25px;
		}

	    .section-oto {
	        padding-top: 40px;
	        padding-bottom: 0px;
	        outline: none;
	        background-color: #fff;
	    }
.green-bg-cls
		{
			 background-color:#5cae26d9;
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
	        background: linear-gradient(74.29deg, #8bc34a 5.84%, #8bc34a 50.9%, #8bc34a 95.96%);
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

	    .bottle-for img {
	        width: 100%;
	    }

	    .donts-need a {
	        background: unset;
	        border: unset;
	    }

	    .my-carts {
	        margin-top: 41px;
	    }

	    .my-carts {
	        width: 38%;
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
	        .plastic-img1 img {
	            margin-top: 50px!important;
	        }

	        .above-offer-2 h3 {
	            line-height: 137%;
	            font-size: 19px;
	        }
.details-sec
		    {
			    padding: 40px 0 !important;
		    }
	        .width-bttt {
	            width: 100%!important;
	        }
		    .dc-img img {
    width: 100% !important;
    border: 10px solid #d2d2d2;
    margin-left: auto !important;
    margin-bottom: 20px;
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
	            margin-top: 50px;
	        }

	        .data-bg-color {
	            font-size: 14px!important;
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

	    .widget-product-image-reg {
	        width: 88px;
	    }

	    .widget-product-image-good {
	        width: 177px;
	    }

	    .details-sec {
	        background-image: url(/images/ff-new-july-bg.png);
	        background-size: 100% 100%;
	        background-position: center center;
	        padding: 140px 0;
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
	        background-image: url(/images/man_squat.png);
	        background-size: 100% 100%;
	        background-position: center center;
	    }

	    .details-grey-sec {
	        background-color: rgb(244, 244, 244);
	        padding: 70px 0;
	    }

	    .data-bg-color {
	        margin: 10px 0 0px 0px;
	        padding: 10px 10px 10px 10px;
	        background: #5CAE26;
	        width: 100%;
	        color: #fff !important;
	        height: 50px;
	        font-weight: 500;
	        font-size: 20px;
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
	            margin-top: 0px;
	        }

	    .box-info-para {
	        padding: 30px 60px;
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
	        padding-top: 60px;
	        margin-bottom: 20px;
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
	            display: none;
	        }

	    .fitnes-list ul li {
	        margin-bottom: 18px;
	        font-size: 16px;
	        list-style: none;
	        font-weight: 100 !important;
	        text-align: center;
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

	    .tsl-text h3 {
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
	        width: 100%;
	        margin-top: 160px;
	    }

	    .unfortunatly-text h2 {
	        font-weight: 600;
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
	        width: 50%;
	    }

	    .section19 {
	        margin: 20px 0 60px 0;
	    }

	    .new-text p {
	        text-align: center;
	    }

	    .width-bttt {
	        width: 50%;
	    }

	    .new-text {
	        font-size: 22px !important;
	    }

	   .dc-img img {
    width: 65% ;
    border: 10px solid #d2d2d2;
    margin-left: 130px;
}

	    .above-offer-2 {
	        text-align: center;
	    }

	        .above-offer-2 h4 {
	            color: red;
	            margin-top: 17px;
	            margin-bottom: 15px;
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
</style>

<?php /*require_once (ROOT . '/includes/page_template_parts/upsell-progress.php') */?>

    <div class="header-oto">
        <div class="container">
            <div class="row">
                    <div class="oto-icons">
                        <img src="https://www.liferenu.co/hosted/images/83/235ec981c04aacb61ba1ceb821cd77/step2.png">
                    </div>
             
                    <div class="stop-text">
                        <p><i class="fa fa-hand-paper-o" aria-hidden="true"></i> <b>Wait!</b> Is 6 Bottles Too Much?</p>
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
				<div id="vidalytics_embed_KB3AU9jR9Ze8cvmN" style="width: 100%; position:relative; padding-top: 56.25%;"></div>
<script type="text/javascript">
(function (v, i, d, a, l, y, t, c, s) {
    y='_'+d.toLowerCase();c=d+'L';if(!v[d]){v[d]={};}if(!v[c]){v[c]={};}if(!v[y]){v[y]={};}var vl='Loader',vli=v[y][vl],vsl=v[c][vl + 'Script'],vlf=v[c][vl + 'Loaded'],ve='Embed';
    if (!vsl){vsl=function(u,cb){
        if(t){cb();return;}s=i.createElement("script");s.type="text/javascript";s.async=1;s.src=u;
        if(s.readyState){s.onreadystatechange=function(){if(s.readyState==="loaded"||s.readyState=="complete"){s.onreadystatechange=null;vlf=1;cb();}};}else{s.onload=function(){vlf=1;cb();};}
        i.getElementsByTagName("head")[0].appendChild(s);
    };}
    vsl(l+'loader.min.js',function(){if(!vli){var vlc=v[c][vl];vli=new vlc();}vli.loadScript(l+'player.min.js',function(){var vec=v[d][ve];t=new vec();t.run(a);});});
})(window, document, 'Vidalytics', 'vidalytics_embed_KB3AU9jR9Ze8cvmN', 'https://quick.vidalytics.com/embeds/t4218U2g/KB3AU9jR9Ze8cvmN/');
</script>

  </div>
				
				<div class="mob">
				<div id="w7fQcxDrzoFu9xoR" style="width: 100%; position:relative; padding-top: 125%;"></div>
<script type="text/javascript">
    (function (v, i, d, a, l, y, t, c, s) {
        y='_'+d.toLowerCase();if(!v[y]){v[y]={}}if(!v[y].embeds){v[y].embeds={}}
        t=function(){if(v[d]&&v[d].Embed){var ve=v[d].Embed;c=new ve();c.run(a);c.loadCss();}else{setTimeout(t,1000)}};s=new XMLHttpRequest();s.open("GET",l+'?ac='+(new Date()).getTime(),true);
        s.onreadystatechange=function(){if(s.readyState==4){if((s.status==200||s.status==304)){var sd=JSON.parse(s.responseText);v[y].embeds[a]={type:"video",options: sd};t();}}};s.send();
    })(window, document, 'Vidalytics', 'w7fQcxDrzoFu9xoR', 'https://quick.vidalytics.com/embeds/t4218U2g/w7fQcxDrzoFu9xoR/player.settings.json');
</script>



</div>
				
				
				
            </div>
          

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
                <p> Hey Sarah here again…</p>
          <p>And I understand that getting an additional 6 bottles of Female Factor may seem like a bit much…</p>
           <p> <strong>Even IF they are deeply discounted... </strong> </p>
       <p>Money may be a little tight right now…</p>
           <p>Or maybe you just don’t want all those bottles taking up space in your cupboard.</p>
         <p> Whatever the reason, I get it.</p>
        <p>But I still want to make sure you get all of the cortisol lowering and female testosterone supporting  benefits that our premium grade supplement Female Factor can provide.</p>               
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
                         <span class="data-bg-color">Which is why I made this short page.
                         </span>

                     </div>
                     <p>See, I want you to succeed.</p>
                     <p>And while I know it may feel like I’m being a bit pushy, I know EXACTLY what you’re about to experience.</p>
                     <p>Think about it…</p>
                     <p>Who doesn’t like the idea of looking like they did in their 20’s?</p>
                     <p>Eating all of their favorite foods and STILL not gaining weight…</p>
                     <p>Getting looks of admiration from people 10, 20 even 30 years younger…</p>
                     <p>…and feeling incredible too.</p>
                     <p>I know I do…</p>
                     <p>And I know you will too.</p>
                     <p>My whole life’s mission revolves around helping guys achieve more at home, at work, in the gym and in their life...</p>
                     <p>And… if I had just ONE secret weapon I could get into every women’s hands…</p>
                     <p>Especially with ALL of its additional health benefits.</p>
                 </div>
                </div>
             </div>
      
    </div>

    <div class="details-sec">
        <div class="container">
            <div class="row">
                  <div class="col-md-6">
                      </div>
                <div class="col-md-6 green-bg-cls">
                    <h3>It would be Female Factor…  </h3>

                    <p>Because besides helping you shed excess body fat, toning and sculpting your body…</p>
                    <p>It does so much more...</p>
                    <p>It is by far the ONE supplement I think every women over 30 should be taking.</p>
                    <p>It just does so much.</p>
                    <p>And I truly want Female Factor working for you long term just like the rest of our lifetime customers.</p>
                    <p>That’s why I’m going to do something I NEVER do.</p>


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
                        <h5>I’m Going To Offer You 3 Bottles of Female Factor At a Deep...Deep...Deep Discount.

                        </h5>
                        <p>My accountant does NOT like me offering this discount… </p>
                        <p>But after explaining to him how confident I am that you’ll LOVE it and that once you experience it, you’ll come back for more.</p>
                        <p>She ran the numbers and gave me her reluctant approval. </p>
                        <p>Look, I don’t want anything to stand in your way of becoming the woman you used to be…</p>
                        <p>…AND the woman you COULD become.</p>
                        <p>Especially when I could have done something about it.</p>
                        <p>So… this is your very last chance to get this massive “New Client” discount… </p>
                        <p>On what is guaranteed to become your most effective health and fitness tool ever created for women over 30. Oh sure, you’ll still be able to order Female Factor on our website… at the full retail price.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

   

    <div class="section2 hero1">
        <div class="container">
            <div class="row">               
                <div class="col-sm-7">
			  <h5  class="ff-heading-cls">But you’ll never ever see this “New Client” discount ever again.</h5>
                    <div class="first-came">                       
                        <div class="fitnes-list">
                            <ul>
                                <li>
                                   <p> Right now… I want you to think about why you placed that FIRST order of Female Factor... </p>
                                </li>
                                 <li>
                                 <p> You did it because you wanted to turn back the hands of time on your body and your
					 mind and feel the unbridled energy of your youth.</p> </li>
                                 <li>
                                   <p>You ordered because you want to lose weight, tone and tighten your body, and rekindle your drive. </p> </li>
                                 <li>
                                   <p>And that struggle is NOW behind you, which is where you want it to stay.  </p></li>
                                 <li>
                                    <p> I also want you to think about the fact that you’ll have a full 60 day guarantee on this
					    and any future orders of Female Factor. </p></li>
                                 <li>
                                    <p>It’s very simple.</p> </li>
                                
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6"></div>
            </div>
        </div>
    </div>


    <div class="section19">
        <div class="container">
            <div class="row align-items-center">
                <div class="plastic-section clearfix">
                    <div class="col-sm-6">
                        <div class="plastic-img1">
                            <img src="/images/ff-6btl.png" />
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="plastic-left">

                            <div class="plastic-water">
                                <div class="tsl-text text-center  new-text">
                                    <h3>I Guarantee You WILL See a Measurable Change In Both How You Look AND How you Feel Or Your Money Back…</h3>

    <p>You’ll watch as unhealthy, unsightly fat melts away.</p>
    <p>You’ll experience a noticeable increase in muscle mass…</p>
    <p>And a significant increase in your motivation and drive.</p>
    <p>But… if for any reason you decide it’s not for you… you haven’t risked a penny… </p>
    <p>
        Just a few months from now… your future self will be thanking you, for simply saying yes
       to this incredible one-time offer to stack the benefits of FEMALE FACTOR for Months to come.
    </p>
    <p>Simply click the YES button below… and I’ll get those 3 bottles added to your order.</p>

</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
			
		<div class="above-offer-2">

                <h3>Special One Time Offer: Get 3 Bottles of Female Factor for 50% Off</h3>
                <h4>Only $24.50 Each ($73.50)</h4>
                <p>100% Money Back Guarantee</p>
		
		</div>
		
			<div class="my-carts">
                       
										<a id="tmp_button-66320-161" href="javascript:;" onclick="buySubscribe(<?=$QtyReg?>)"> Yes, Add To My Cart Now </a>
							<div class="donts-need">
                        <a href="https://funnels.liferenu.com/news/675/ff-igm-oto2-v3-st">No I don't Need this!</a>
						<br/>
						<img src="https://funnels.liferenu.com/images/grnt.png">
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
     var TIME_TO_SHOW_THINGS = 75; // in seconds
     var HIDDEN_CONTENT_ID = 'rght';
     var EMBED_CODE_ID = 'vidalytics_embed_hw24tnCc9QjFVR7K';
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
     var TIME_TO_SHOW_THINGS1 = 75; // in seconds
     var HIDDEN_CONTENT_ID1 = 'rght';
     var HIDDEN_CONTENT_ID4 = 'headeer';
     var HIDDEN_CONTENT_ID5= 'mny';
     var EMBED_CODE_ID1 = 'GpM9abCXfWJ3FMam';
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
  localStorage.removeItem('ffoto1');
  $('#tmp_button-66320-161').click(function(){
localStorage.setItem('ffotodown1' , "73.50" );
});
  
    $('#button-77279').click(function(){
localStorage.setItem('ffotodown1' , "73.50" );
});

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


