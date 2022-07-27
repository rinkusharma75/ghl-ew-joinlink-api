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
		.main-headind-cls h6
		{
			font-size: 25px;
    color: #292929;
    text-align: left;
    margin-bottom: 25px;
    line-height: 40px;
    text-transform: capitalize;
    font-weight: 700;
		}
		.image-cls img
		{
			width:100%;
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
		.ss-head
		{
			font-size: 22px;
                   font-weight: 700;
}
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
			padding:25px;
		}
		.bg-sett-cls
		{
			background: #5CAE26;
    border-radius: 5px;
    padding: 10px 5px;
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
		.backed-section-neww
		{
			background-color: #f7f7f7;
    border-color: #5CAE26;
    border-width: 2px;
    border-style: dashed;
    padding: 40px 35px 30px;
    margin: 0 auto;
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
    padding: 66px;
}
.firstbottle {
    margin-top: 30px;
}
.most-poplar h3 {
    font-size: 30px;
    line-height: 39px;
    background-color: rgb(215, 19, 138);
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
    color: rgb(215, 19, 138);
    line-height: 42px;
}

.ignite-text p {
    color: #363636;
    font-size: 30px;
    font-family: Oxygen, Helvetica, sans-serif;
    text-align: center;
}

.price h3 {
    color: rgb(215, 19, 138);
    font-family: 'Oswald', sans-serif;
    font-weight: 600;
    text-align: center;
    font-size: 38px;
    margin-bottom: 5px;
    line-height: 49px;
}

.yes-add button {
    color: rgb(255, 255, 255);
    background-color: #599039;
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
    width: 169px;
}
.bottle3-img {
    text-align: center;
}
.table-box:hover {
    border: 1px solid rgb(215, 19, 138);
    transition: all .3s;
    transform: scale(1.04);
}
.table-boxs:hover {
    border: 1px solid rgb(215, 19, 138);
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
    margin-bottom: 72px;
}
.yes-add button:hover {
    background-color: #599039;
}
.thired {
    margin-bottom: 69px;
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
		
.sale_prices {
  margin-bottom: 35px;
}
.sale_prices h2 {
  text-align: center;
  font-size: 32px;
  background: linear-gradient( 74.29deg, #0c78dd 5.84%, #0c78dd8f 53.81%, rgba(13, 120, 221, 0.49) 95.96%);
  color: #fff;
  padding: 9px 0px;
  font-weight: 600;
}
.pros {
  position: relative;
}
.pros p:first-child {
  color: #f00;
}
.pros p {
  color: #51a123;
  font-size: 20px;
  font-weight: bold;
  text-align: center;
  margin-bottom: 0;
}
.cut-line {
  position: absolute;
  top: 16%;
  left: 23%;
  border: 2px solid #0c78dd;
  width: 58%;
  transform: rotate( -4deg);
  text-align: center;
}
.pros h3 {
  font-size: 22px;
  font-weight: bold;
  margin-bottom: 20px;
  text-align: center;
}
.liferenu-logo {
    text-align: center;
    margin-bottom: 20px;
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
	.table-inner
	{
		width:100%;
	}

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
		.container-tbls
		{
			width:100%;
			max-width:100%;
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
			  background: #000!important;
			    background-image:none;
  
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
        padding:50px 0;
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
   margin:0; 
padding: 13px 33px 13px 33px;
background: #5CAE26;
width: 100%;
color: #fff !important;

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
    padding: 50px 0;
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
	.section-product
	{
	background-color: #f7f7f7;
    padding:70px 0;}
	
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
<div id="vidalytics_embed_Ahpmh9atTN40tWnp" style="width: 100%; position:relative; padding-top: 56.25%;"></div>
<script type="text/javascript">
(function (v, i, d, a, l, y, t, c, s) {
    y='_'+d.toLowerCase();c=d+'L';if(!v[d]){v[d]={};}if(!v[c]){v[c]={};}if(!v[y]){v[y]={};}var vl='Loader',vli=v[y][vl],vsl=v[c][vl + 'Script'],vlf=v[c][vl + 'Loaded'],ve='Embed';
    if (!vsl){vsl=function(u,cb){
        if(t){cb();return;}s=i.createElement("script");s.type="text/javascript";s.async=1;s.src=u;
        if(s.readyState){s.onreadystatechange=function(){if(s.readyState==="loaded"||s.readyState=="complete"){s.onreadystatechange=null;vlf=1;cb();}};}else{s.onload=function(){vlf=1;cb();};}
        i.getElementsByTagName("head")[0].appendChild(s);
    };}
    vsl(l+'loader.min.js',function(){if(!vli){var vlc=v[c][vl];vli=new vlc();}vli.loadScript(l+'player.min.js',function(){var vec=v[d][ve];t=new vec();t.run(a);});});
})(window, document, 'Vidalytics', 'vidalytics_embed_Ahpmh9atTN40tWnp', 'https://quick.vidalytics.com/embeds/t4218U2g/Ahpmh9atTN40tWnp/');
</script>


                </div>
				
				
				<div class="mob">
                <div id="pXRPbyRygUosvkGz" style="width: 100%; position:relative; padding-top: 175%;"></div>
<script type="text/javascript">
    (function (v, i, d, a, l, y, t, c, s) {
        y='_'+d.toLowerCase();if(!v[y]){v[y]={}}if(!v[y].embeds){v[y].embeds={}}
        t=function(){if(v[d]&&v[d].Embed){var ve=v[d].Embed;c=new ve();c.run(a);c.loadCss();}else{setTimeout(t,1000)}};s=new XMLHttpRequest();s.open("GET",l+'?ac='+(new Date()).getTime(),true);
        s.onreadystatechange=function(){if(s.readyState==4){if((s.status==200||s.status==304)){var sd=JSON.parse(s.responseText);v[y].embeds[a]={type:"video",options: sd};t();}}};s.send();
    })(window, document, 'Vidalytics', 'pXRPbyRygUosvkGz', 'https://quick.vidalytics.com/embeds/t4218U2g/pXRPbyRygUosvkGz/player.settings.json');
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
                 Hey, it's Sarah, and there are two important things I want to say to you.
                </p>

                    <p>First, congratulations on placing your very first order of Female Factor. I'm about to send your order to 
			    our warehouse, so that we can get it shipped and you can start using it right away. </p>

                    <p>The second thing I want to say is that because it’s clear that weight loss IS important to you, I’d be willing to
			    bet that you’d be interested in discovering how to lose even MORE weight and do it in less time.</p>

				<p><strong> Am I right? - </strong>If so…you may want to consider doing what pretty much all of my most successful weight loss clients do who go on to lose incredible amounts of weight. </p>

                    <p>It’s a little-known weight loss trick that gives their metabolism a massive boost, helping them shed unwanted body fat at record pace.</p>

                    <p>  You see, low female testosterone isn’t the only thing that can keep you from reaching your weight loss goals. Sure, it’s probably THE biggest roadblock when it comes to shedding excess fat, but it’s far from the only one. </p>
                     <p>
         Truth is…
        </p>

      
                </div>
            </div>
        </div>
	 </div>
    </div>
    <div class="content-section">
         <div class="container">
            <div class="row">
                 <div class="col-md-12">
                     <div class="m-btm bg-sett-cls">
                         <p class="data-bg-color">There Are OTHER Hormones Involved And Along With Testosterone These Hormones Control Your ENTIRE Metabolism

 </p>
                         

                     </div>
			 <p>What’s more…</p>
        <p>If your body were to somehow stop the production of these hormones virtually every chemical 
	reaction in your body would come to a screeching halt, and sabotage your ability to lose any kind of meaningful weight.</p>

        <p>Now, while it’s very unlikely your body will stop producing these hormones completely, it may not be producing enough of them. </p>

       
    </div>
                </div>
             </div>
      
    </div>

    <div class="details-sec">
        <div class="container">
            <div class="row justify-content-end">
                <div class="col-md-7 bg-green-box-cls">
                 <!--   <h3>This Warning Has To Do With The Way You Use Female Factor Each And Every Day</h3>-->

			<p>Now before I tell you what these hormones are, let me first tell you what happened to Karen. You see, Karen is a former Ultra Marathon Runner. So it’s no exaggeration to say that she is an exercise maniac. But, recently, Karen had to cut back on her running schedule due to some unexpected work and family commitments. </p>
                   <p>So while she was still putting in more miles each week than your average runner…she suddenly found herself gaining weight…and over the next 4 months...she added more than 22 pounds.</p>
			<p>Her skin became dry and cracked, and her hair became coarse and brittle.
				She also felt tired and worn out - and it was all due to something called thyroid resistance.</p>
			<p>It’s when the receptors on the cells of your body become resistant to your thyroid hormones. </p>
			<p>Unfortunately, doctors don’t have a method for testing the function of thyroid hormone receptors, which is why it DOESN’T show up on routine blood work.</p>
			<p>Instead, most doctors just check your thyroid by performing what’s known as a TSH test - Maybe you’ve heard of it? This particular test looks at the production of what’s called Thyroid Stimulating Hormone or TSH for short.</p>

		    
		    </div>
            </div>
        </div>
     
    </div>

    
     <div class="product-sec-image">
         <div class="container">
            <div class="row align-items-center">
                
                   <div class="col-md-12">
                    <div class="pro-info">
                        <h5> Thyroid Stimulating Hormone </h5>

       <p>TSH tells your thyroid gland how much thyroid hormone to produce. 
So when doctors check the TSH levels in your blood it reveals how much thyroid hormone your body is actually making.
			    </p>
			    <p>If your TSH levels are abnormally high, it could mean you have an underactive thyroid, or hypothyroidism. However, if you have thyroid  resistance. Your TSH can be perfectly normal, yet your body isn’t able to utilize the thyroid hormone it produces.</p>
			    <p>In fact...with thyroid resistance…you may never even know you have a thyroid problem at all.</p>
			    <p>That’s the bad news.</p>
			    <p>The good news is, that experts have developed a simple quiz that helps to determine if you’re at risk of thyroid resistance without you ever having to make a trip to a doctor, a lab or a clinic. </p>
			    
			    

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
                    <h3>You Can Take The Quiz Right Now</h3>
                        <div class="box-info-para">
				<h4>Just answer the following questions with a simple yes or no.<br>

Ready?
				</h4>
                <p>Question1...Is it extra tough to lose weight when you want to and if you do manage to lose weight does it almost always come back?</p>
				<p>Question 2...Is it tougher to fall asleep now than when you were younger?</p>
				<p>Question 3...Do you find that your energy levels crash during the day?</p>
				<p>Question 4...Is it more difficult to focus?</p>
				<p>Question 5...Are you experiencing brain fog, poor concentration, and poor memory?</p>
				<p>Question 6...Is your skin dryer than usual and beginning to crack?</p>
				<p>Question 7...Are you feeling and looking as if you're aging more rapidly, symptoms include sagging skin, excessive fatigue, easier weight gain than normal, and slower mental function?</p>
				<p>Question 8...Have you noticed your hair isn’t as thick or healthy as it used to be? </p>
				<p>Question 9...Do you have more aches and pains, especially when first getting up in the morning?</p>
				<p>Question 10...Have you been experiencing constipation and infrequent bowel movements?</p>
				<p>And Finally...</p>
				<p>Question 11...Has your sex drive diminished?</p>
				<p>If you answered yes to ANY ONE of these questions, you may have thyroid resistance and if you answered yes to MORE THAN TWO OR THREE of these questions, your may already be in the danger zone. </p>
				<p>And while thyroid resistance on its own can sabotage even your best attempts at weight loss, when you combine it with low levels of female testosterone. </p>
                    </div>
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
                    <h5>Losing Weight Becomes Virtually Impossible</h5>
                </div>
                <div class="dysfunctional-pink">
                    <h5></h5>
                </div>
                <div class="dysfunctional-text">
                    <div class="tsl-textc">
                        <p>
                         And much like scientists have discovered that high cortisol is the driver behind low levels of female testosterone, scientists have also discovered the primary driver behind Thyroid Resistance. And sadly it’s age.
                        </p>

                        <p>You see, as we age our ability to convert the inactive thyroid hormone T4 into the active thyroid hormone T3 decreases. </p>
			    <p>And it starts as early as our early 20s.</p>
			    <p>Add to that things like environmental toxins , processed foods  and other external thyroid hormone killers and it spells disaster for your metabolism.</p>
			    <p>Luckily, in recent years scientists have found a way to protect your thyroid, while enhancing your ability to make and use thyroid hormones. And it all comes down to the one healing food, I’m about to share with you now. </p>
			    <p>It’s called Withania Somnifera, and it’s an ancient plant that grows primarily in India. It belongs to a family of plants called adaptogens, which are natural substances that help your body adapt to stress.</p>
			    <p>However in addition to it’s stress busting capabilities Withania Somnifera also does something else.</p>
                       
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
                            <h3>It Boosts Your Thyroid Hormones</h4>
                        </div>
                      
                       <!-- <div class="fitnss">
                            <p>As a fitness expert, trainer, and physique competitor, even I was blown <br>away by this news. </p>
                        </div>
                        <div class="tsl-text1">
                           <p
                        </div>-->
                        <div class="fitnes-list">
                            <ul>
                                <li>
                                    <sapn class="crass"><img src="https://funnels.liferenu.com/css/iconcross.svg"></sapn> 
					<p>In one recent randomized clinical trial published in the Journal of Alternative and Complementary Medicine, researchers discovered an improvement in thyroid hormone levels among participants with subclinical hypothyroidism who supplemented daily with Withania somnifera. </p>
                                </li>
                                 <li>
                                    <sapn class="crass"><img src="https://funnels.liferenu.com/css/iconcross.svg" ></sapn>
					 <p>The double-blind trial randomized 50 men and women with subclinical hypothyroidism to receive 600 mg of Withania Somnifera for 8 weeks. Serum thyroid hormone (T3 and T4) levels were measured at the beginning of the trial, at 4 weeks, and at the end of the treatment period.</p> </li>
                                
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
                            <h3>At the trial’s conclusion </h3>

                           <p>Those who received Withania Somnifera had a 41.5% average increase of serum T3 which is the active form of thyroid hormone compared to levels measured at the beginning of the trial, while those who received a placebo actually saw their T3 levels go down.</p>

                            <p>Levels of T4 the precursor to T3 were 19.6% higher at the end of the trial among subjects who received Withania Somnifera, while remaining relatively the same in the placebo group.</p>

                            <p>But that’s not all..</p>

                            <p>You see, studies have also shown that Withania Somnifera can not only help boost your thyroid hormones but
				    it can help you lose weight and keep it off too. And that’s very exciting…because if you’ve ever experienced the
				    frustration of losing weight - only to gain it back…You know how demoralizing it can be.</p>

				<p><strong>Research shows that by taking a therapeutic dose of Withania Somnifera can:</strong></p>

                        
                  <div style="margin-left:40px;">
                            <p>- 	Reduce excess calorie intake by controlling appetite and cravings.</p>

                            <p>-	Help you maintain a healthy blood sugar and avoid insulin spikes.</p>
				<p>-	Keep triglyceride (fat in the bloodstream) levels in check.</p>
				<p>-	Support healthy cholesterol levels…</p>
				<p>-	Boost brain health…</p>
				<p>-	And promote healthy circulation and heart health.</p>
				</div>
				<p>In other words…</p>
				<p>Withania Somnifera has the power to completely RESET your metabolism. Which means, you start losing weight everywhere at once. It’s not like you just target belly fat, or back fat, or one specific place in your body. </p>
				<p>Instead, by boosting your ability to convert more T4 into active T3 Withania Somnifera resets your ENTIRE metabolism.</p>
				<p>Encouraging your thyroid to produce just the right amount of thyroid hormones which in turn helps reverse thyroid resistance. As a result...even the deepest, hardest to reach pockets of fat have nowhere to hide.<p>
				<p>I’m talking about those places where you were never able to lose fat…at least before you knew about Withania Somnifera and its ability to boost your metabolism by improving thyroid function.</p>
                        </div>
                    </div>

                   

                    <div class="backed-section clearfix">
                        <div class="backed-parts">
                            <div class="backed-moeny">
                                <h5>In fact, Withania Somnifera helps shed excess body fat in 5 unique and powerful ways: </h5>
                            </div>

                            <div class="emailadress-section clearfix">
                                <div class="col-sm-12">
                                    <div class="emailadres-lefts">
                                        <div class="tsl-text">
						<h6 class="ss-head">First it acts as a powerful adaptogen. </h6>
                                            <p>What that means is that it protects your body from the adverse health effects of stress and stress is often associated with weight gain.  </p>

                                          
                        <h6 class="ss-head"> Second it fights the physiological effects of stress in the body.</h6>
                                            <p>And as you know from our discussion on Female Factor, even dieting and exercise can place a lot of stress on the body. And that leads to a spike in cortisol and a loss of muscle tone, 
						    decreased energy, a weakened immune system, a disruption in hormones and a slower metabolic rate.</p>

                                            <h6 class="ss-head"> And finally… </h6>
						<p>Withania Somnifera boosts your energy. Adaptogens naturally boost energy levels by 
							supporting your central nervous system.</p>
 
<p>It’s also been shown to help support healthy blood sugar levels already within normal ranges,
	which means that it may also help to improve glucose metabolism too.</p>
						<p>And while I could go on all day long about Withania Somnifera  – since the 
							amount of research behind It is truly incredible, I know what you really want to know. </p>

<p>Is it really that easy to accelerate my fat loss by simply adding Withania Somnifera to my diet? And the answer is “no, not really”.</p>

<p>You see, while Withania Somnifera commonly known as Ashwagandha can definitely be great at lowering rebooting your 
						thyroid hormones, minimizing inflammation, boosting energy and helping you fight stress, 
	it’s extremely hard to find it in its purest, most potent and most absorbable form. </p>
						<h6 class="ss-head">Especially if you’re looking for a therapeutic dose of it.</h6>
						<p>That’s because there is a specific amount of Withania Somnifera necessary
							to effectively reset your thyroid. And you won’t find it in your local 
							grocery store, health food store or pharmacy. Which means you’ll never 
							get all the metabolism boosting and fat burning benefits that Withania Somnifera can provide.</p>

<p>Even if you find what appears to be a quality Withania Somnifera supplement. You still need to be careful. 
						Supplements can vary dramatically both in quality and effectiveness. 
	That’s because many of the Withania Somnifera supplements out there include the leaves of the plant and very little if any of the roots.</p>
						
						<h6 class="ss-head">And that can be a big problem.</h6>
						<p>Because all of the benefits of Withania Somnifera comes from its root.
So unless the supplement is made completely from the root of the plant, it's essentially worthless. In fact,
							there’s really only one form of Withania Somnifera powerful enough to be effective. And that’s KSM-66.
						</p>

<p>Now I told you all about KSM-66 earlier with regards to its support of female testosterone production.</p>

<p>I told you how KSM-66 is the highest concentration, most bioavailable full-spectrum root extract
	on the market today AND that it’s the root extract with the most extensive set of research studies and clinical trials.</p>

<p>I also told you how the company that makes KSM-66, doesn’t sell it directly to the public. But instead, to a select group of supplement manufacturers.</p>

<p>And why, from the moment I first heard about KSM-66. I knew it was urgent to use this ingredient into as many of our formulas as possible.</p>

<p>You see, the clinical dosage of KSM-66 is a powerful cortisol buster as you’ve already learned.
	But in our experience and in multiple tests - the best overall benefits in both the support 
	of female testosterone AND healthy thyroid function. Was at much higher doses.</p>

<p>That’s why about a year ago, I contacted the makers of KSM-66 and DOUBLED our order.</p>
 
<p>Then I got together with my team of researchers and formulators and we got to work. We started out with one simple goal,
	to create the world’s most powerful thyroid healing and metabolism boosting supplement to ever reach the public.</p>

<p>To make sure it contained a hefty dose of 100% genuine KSM-66 and then added in a special blend of clinically 
	supported thyroid healing and metabolism boosting ingredients.</p>

<p>Now, I’ll be the first to admit that it wasn’t easy. In fact, we went through dozens of potential 
	formulas and spent hundreds-of-thousands-of-dollars on research, development, and manufacturing.</p>

						<p>Finally, after a fortune spent and many sleepless nights, we finally did it.</p>
<p>We had something we were extremely proud of, something that compliments Female Factor perfectly and together they’re like rocket fuel for your metabolism.</p>





                                           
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
                        <h5>We Call It Thyrozine</h5>
                    </div>
                    <div class="knew-text">
                        <div class="tsl-text">
                         <p>  And it was formulated to, naturally boost your levels of usable thyroid hormone by 
				 enhancing the conversion of inactive T4 to the active T3.</p>

<p>In the short time since we released Thyrozine  to the public, it’s already been used by thousands of 
	women and while weight loss, fitness and health goals do vary, what we’ve seen so far in terms of results have been absolutely incredible.</p>

<p>Especially when combined with Female Factor. But that’s not all. You see, we wanted to make Thyrozine the absolute best natural 
	thyroid supplement we possibly could. Addressing all of the issues associated with thyroid and adrenal function, metabolism and fat burning.</p>

                          

                        </div>
                       
                    </div>
                </div>
            </div>
        </div>
    </div>

   <!-- <div class="sectionss7">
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
    </div>-->

  

    <div class="section19">
      
        <div class="container">
            <div class="row">
                <div class="unfortunatly clearfix">

                    <div class="unfortunatly-text">
                        <h2> That’s why we added an additional 12 powerful thyroid healing ingredients to our formulation. Including…</h2>
                    </div>
                </div>
                <div class="plastic-section clearfix">
			 <div class="row align-items-center">
                    <div class="col-sm-12">
                        <div class="plastic-left">

                            <div class="plastic-water">
                                <div class="tsl-text">
					<h6 class="ss-head">Laminaria Digitata.</h6>
                                    <p>See, your thyroid gland needs iodine to function. However, it must be the right kind of 
					    iodine and in a form your body can use. Laminaria digitata is known for its superior
					    bioavailability, which is why we chose it over other forms of iodine. Next we added…</p>

					<h6 class="ss-head">Blueberry Leaf Extract.</h6>
					<p>Blueberry leaf  extract is what’s known as a thyroid scrubber. It removes corrosion and toxins and keeps your thyroid healthy and clean. The next thyroid supercharging nutrient is…</p>
					<h6 class="ss-head">L-Selenomethionine. </h6>
					<p>Big word I know, but all you need to know is that it’s your thyroid tissue helper, and research suggests it can help you make more thyroid hormone. 
Next up is the powerful amino acid…
					</p>
					<h6 class="ss-head">L-Tyrosine. </h6>
					<p>L-tyrosine is the amino acid used by your thyroid to make hormones.
						It is also required to produce vital neuro-transmitters, including your body's natural feel good drug dopamine. </p>

<p>When your thyroid is sluggish, your mood can be really down, l-tyrosine helps boost your mood to help you feel better faster. </p>

<p>We also added Bladderwrack another great source of iodine and the powerful mineral combo Selenium and Zinc. </p>

<p>What’s fascinating about these two minerals is that they can be found in  a lot of foods and plants from the Red Sea and the Sea of Galilee 
	- including tuna, halibut, and sardines as well as in unprocessed sea salt from the Dead Sea. </p>

<p>Yet while Selenium and Zinc are abundant in nature. Studies show that the majority of Americans
	are deficient in at least one of them. That’s a really big deal because without Selenium and Zinc, 
	it doesn’t matter how much thyroid hormone you make, they won’t become active.</p>

<p>Next we added the thyroid power nutrient Vitamin D3.</p>

<p>There's increasing evidence to suggest that low levels of vitamin D 
	may play a role in thyroid disorders. For instance, research has
	suggested a possible link between vitamin D deficiency and autoimmune thyroid disorders. 
	In one study, 72 percent of subjects with autoimmune thyroid disease were deficient in vitamin D. 
	That’s why you’ll find a therapeutic dose of vitamin D3 in Thyrozine.</p>

					
                                </div>
                            </div>
                        </div>
                    </div>

                    
                </div>
		    </div>
 

             <!--   <div class="plastic-section clearfix">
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
                   
					</div>-->
        </div>
    </div>
 <div class="section22 hero5">
        <div class="container">
            <div class="row">
                <div class="householed">
                    <h3>Next To Ramp Up Thyrozine’s Fat Burning Capabilities</h3>
                </div>
                <div class="householed-ineer">
                 <p>  We added something called...Coleus Forskohlii. Like Withania Somnifera.
			 Coleus Forskohlii is also a plant native to India. And it can dramatically 
			 increase the amount of fat your body burns, even while you're sleeping. 
			 You may have even seen it featured on the Dr. Oz show.</p>

  <p>We also added Guggul gum extract, another Indian herb that boosts your thyroid and lowers your cholesterol. </p>

<p>Finally we included therapeutic doses of Vitamin E a powerful antioxidant that helps protect your thyroid from toxins.
	And Vitamin A which is required for activation of thyroid hormone receptors.</p>

                </div>
            </div>
        </div>
    </div>
<div class="section54">
        <div class="container">
            <div class="row">
                                  <div class="backed-section-neww clearfix">
                        <div class="backed-parts">
                            <div class="backed-moeny">
                                <h5>You’ll Find All 12 Of These Powerful Thyroid Healing Nutrients Along With KSM-66 Inside Thyrozine </h5>
                            </div>

                            <div class="emailadress-section clearfix">
                                <div class="col-sm-12">
                                    <div class="emailadres-lefts">
                                        <div class="tsl-text">
						<p>When combined with the nutrients found in Female Factor these ingredients optimize your 
							thyroid function, your metabolism, and increase your ability to burn fat… <p>

						<p>Simply put... </p>

						<p>Thyrozine enhances the effects of Female Factor.</p>

<p>And in doing so, it unleashes a multidimensional healing nutrient wave that not only helps you reboot your 
	female testosterone and thyroid hormones….but your entire metabolism. </p>

 <p>And in just a moment I’l share a way for you to get it all at a massive discount. But first let me say this…</p>

<p>I know how frustrating it can be when you're trying to lose that unwanted fat or struggling to find enough 
						energy to make it through the day, or watch as your body ages faster, seemingly by the hour. </p>

<p>When my customers and friends say, "Sarah, I'm willing to do whatever it takes to burn off this stubborn fat, 
	reclaim the energy I deserve, and I want to do it as fast as possible. What else can I do?" </p>

<p>I always suggest they consider taking Thyrozine immediately along with Female Factor. 
	This can give your thyroid and metabolism that powerful nudge in the right direction right from the get-go.</p>

<p>Then I suggest they keep taking it for as long as they want to give an extra boost to their weight loss
	efforts and to help keep their metabolism as healthy as possible. </p>


                                           <div class="backed-moeny">
                                <h5>And I Want YOU To Have That Same Advantage</h5>
                            </div>
						<p>So, right now I want to offer you the chance to try Thyrozine for yourself in 
							combination with Female Factor at a massive discount by adding it to your order 
							here today before you leave this page. </p>

<p>Remember, Thyrozine is not sold in stores, on TV, or even on Amazon, and this very special offer, it is only available right here, right now. </p>

<p>So, if you would like to join my most successful weight loss clients and customers, the women who see the fastest and most enjoyable
	results from Female Factor, then you really should add Thyrozine to your order to help accelerate your results.</p> 
						<p>It's that simple.  </p>

<p>And because I know how powerful the combination of Female Factor and Thyrozine is. 
	And how it can kickstart your weight loss and female testosterone production and help reverse thyroid resistance - 
	and because we're just about ready to finalize your order…</p>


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


<div class="section19">
      
        <div class="container">
            <div class="row">
                <div class="unfortunatly clearfix">

                    <div class="unfortunatly-text">
                        <h2 class="text-center"> I Can Make You a Very Special One Time Offer </h2>
                    </div>
                </div>
               
                <div class="plastic-section clearfix">
			<div class="row align-items-center">
                    
                    <div class="col-sm-12">
                        <div class="plastic-left">

                            <div class="plastic-water">
                                <div class="tsl-text">
                                 <p>  Normally, it would cost you hundreds of dollars to buy these thyroid balancing 
					 and metabolism-boosting ingredients individually in the quality and dosages necessary 
					 to jump start your metabolism. And they still wouldn't be formulated in precisely the right way to work together. </p>

<p>That's why there is no doubt that Thyrozine is a bargain at its normal retail price of <strong> $89 </strong>a bottle.  </p>

<p>However, if you act right now and only right now, you can try Thyrozine at the huge discount you see below.</p>

     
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
<section class="table-section" id="tbl" style="display:block;">
    <div class="container container-tbls">
        <div class="row">

            <div class="mobs">


                <div class="col-sm-4">

                    <div class="table-boxs">
                        <div class="most-poplar">
                            <h3>MOST POPULAR</h3>
                        </div>
                        <div class="ignite-heading">
                            <h3>THYROZINE</h3>
                        </div>
                        <div class="ignite-text">
                            <p>6 Bottle</p>
                        </div>
                        <div class="bottle-img">
                            <img src="/images/ff-pricing-6-Bottles-thyrozine.png">
                        </div>
                        <!--div class="price">
                            <h3>$29.99/Each</h3>
                        </div>
                        <div class="price-red twored">
                            <h3>$179.94</h3>
                        </div>
                        <div class="sale_prices">
                            <h2>Sale Price: $179.94</h2>
                        </div-->
						<!--div class="price-cut">
									<h4>Regular Price:$534</h4>
									<div class="cut-line"></div>
									<h3>Sale Price:$174.00</h3>
								</div>
								
								<div class="price-each">
									<h3>$29.00 PER BOTTLE</h3>
								</div-->
								
								<div class="sale_prices">
                            <h2>$28.99/Bottle</h2>
							
                        </div>
						<div class="pros">
						<p>Regular Price: $534</p> 
						<div class="cut-line"></div>
                 <p>Sale Price: $173.94 </p>
                   <h3>Today's Savings: $360</h3></div>
                        <div class="yes-add">
                            <button id="button-61375-139" type="button" onclick="buyStandard(<?=$QtyBest?>)"> YES ADD THIS! </button>
                        </div>
                        <div class="need-this">
                            <a href="https://funnels.liferenu.com/news/674/ff-tz-ds-v2-st">No I don't Need this!</a>
                        </div>
                    </div>
                </div>

                <div class="col-sm-4 firstbottle">
                    <div class="table-box">
                        <div class="ignite-heading">
                            <h3>THYROZINE</h3>
                        </div>
                        <div class="ignite-text">
                            <p>3 Bottle</p>
                        </div>
                        <div class="bottle3-img">
                            <img src="/images/ff-pricing-3-Bottles-thyrozine.png">
                        </div>
                        <!--div class="price">
                            <h3>$34.99/Each</h3>
                        </div>
                        <div class="price-red thired">
                            <h3>104.97</h3>
                        </div>
                        <div class="sale_prices">
                            <h2>Sale Price: $104.97</h2>
                        </div-->
						
						<div class="sale_prices">
                            <h2>$38.99/Bottle</h2>
							
                        </div>
						<div class="pros">
						<p>Regular Price: $267</p> 
						<div class="cut-line"></div>
                 <p>Sale Price: $116.97 </p>
                   <h3>Today's Savings: $150</h3></div>
                        <div class="yes-add">
                            <button id="button-96581-171" type="button" onclick="buyStandard(<?=$QtyGood?>)"> YES ADD THIS! </button>
                        </div>
                        <div class="need-this">
                            <a href="https://funnels.liferenu.com/news/674/ff-tz-ds-v2-st">No I don't Need this!</a>
                        </div>
                    </div>
                </div>





            </div>


            <div class="table-inner">
                <div class="col-sm-4 firstbottle">
                    <div class="table-box">
                        <div class="ignite-heading">
                            <h3>THYROZINE</h3>
                        </div>
                        <div class="ignite-text">
                            <p>1 Bottle</p>
                        </div>
                        <div class="bottle1-img">
                            <img src="/images/ff-pricing-1-Bottle-thyrozine.png">
                        </div>
                        <!--div class="price oneprices">
                            <h3>$49.99</h3>
                        </div>
                        <div class="sale_prices">
                            <h2>Sale Price: $49.99</h2>
                        </div-->
						<div class="sale_prices">
                            <h2>$48.99/Bottle</h2>
							
                        </div>
						
						<div class="pros">
						<p>Regular Price: $89</p> 
						<div class="cut-line"></div>
                 <p>Sale Price: $48.99 </p>
                   <h3>Today's Savings: $40</h3></div>
								
                        <div class="yes-add">
                            <button id="button-18449-101" type="button" onclick="buyStandard(<?=$QtyReg?>)"> YES ADD THIS! </button>

                        </div>
                        <div class="need-this">
                            <a href="https://funnels.liferenu.com/news/674/ff-tz-ds-v2-st">No I don't Need this!</a>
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
                                <h3>THYROZINE</h3>
                            </div>
                            <div class="ignite-text">
                                <p>6 Bottle</p>
                            </div>
                            <div class="bottle-img">
                                <img src="/images/ff-pricing-6-Bottles-thyrozine.png">
                            </div>
                            <!--div class="price">
                                <h3>$29.99/Each</h3>
                            </div>
                            <div class="price-red twored">
                                <h3>$179.94</h3>
                            </div>
                             <div class="sale_prices">
                            <h2>Sale Price: $179.94</h2>
                        </div-->
						
						<div class="sale_prices">
                            <h2>$28.99/Bottle</h2>
							
                        </div>
						<div class="pros">
						<p>Regular Price: $534</p> 
						<div class="cut-line"></div>
                 <p>Sale Price: $173.94 </p>
                   <h3>Today's Savings: $360</h3></div>
                            <div class="yes-add">
                                <button id="button-61375-1391" type="button" onclick="buyStandard(<?=$QtyBest?>)"> YES ADD THIS! </button>
                            </div>
                            <div class="need-this">
                                <a href="https://funnels.liferenu.com/news/674/ff-tz-ds-v2-st">No I don't Need this!</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-4 firstbottle">
                        <div class="table-box">
                            <div class="ignite-heading">
                                <h3>THYROZINE</h3>
                            </div>
                            <div class="ignite-text">
                                <p>3 Bottle</p>
                            </div>
                            <div class="bottle3-img">
                                <img src="/images/ff-pricing-3-Bottles-thyrozine.png">
                            </div>
                          
						<div class="sale_prices">
                            <h2>$38.99/Bottle</h2>
							
                        </div>
						<div class="pros">
						<p>Regular Price: $267</p> 
						<div class="cut-line"></div>
                 <p>Sale Price: $116.97 </p>
                   <h3>Today's Savings: $150</h3></div>
                            <div class="yes-add">
                                <button id="button-96581-1721" type="button" onclick="buyStandard(<?=$QtyGood?>)"> YES ADD THIS! </button>
                            </div>
                            <div class="need-this">
                                <a href="https://funnels.liferenu.com/news/674/ff-tz-ds-v2-st">No I don't Need this!</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="section19">
      
        <div class="container">
            <div class="row">
               
               
                <div class="plastic-section clearfix">
			<div class="row align-items-center">
                    
                    <div class="col-sm-12">
                        <div class="plastic-left">

                            <div class="plastic-water">
                                <div class="tsl-text">
                             

      <p>  That's an incredible offer that is only available if you let me know right now, 
					  and I hate to say it, but once you close this page I can't guarantee that you'll ever see that bargain price again. </p>

<p>I should also tell you that we have a very limited stock right now. And In order to make sure your thyroid and your metabolism get all the help they 
	need for as long as they need it, you may want to consider securing a three or even six months supply, which will also save 
	you a whole lot of money in the long run.</p>

<p>In fact, if you want to lose between 10 and 20 pounds, I would highly recommend getting at least a three month supply.
	If your fat target zone is 21 pounds or more, then you're best served by our most popular package, which is the 
	six months supply. And just so you know, you do not need to make a decision to buy Thyrozine right now. </p>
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


    <div class="section-product">
        <div class="container">
            <div class="row">
               
                <div class="stress-too clearfix">
                    
                    <div class="col-sm-7">
			     <div class="stress-excess">
                    <div class="main-headind-cls">
                        <h6>You Can Simply Decide To Try It On Me For 60 days </h6>
                      
                    </div>
                </div>
                        <div class="stress-tooleft">
                            <div class="tsl-text">
                         

<p>See and feel the results for yourself. I promise, you won't have to guess because you will absolutely know 
	the combination of Female Factor and Thyrozine are doing their job.</p>

<p>This means that you must lose weight, increase your health-enhancing thyroid hormones, lower your cortisol levels,
	boost your female testosterone and completely transform your metabolism and be 100% thrilled with how you 
	look and feel after using Thyrozine in combination with Female Factor. </p>

<p>If you're not for any reason, send me an email to help@liferenu.com and a full no-questions-asked 
	refund will be on its way to you even if you're down to the very bottom of your last bottle.</p> 

                            </div>
                        </div>
                    </div>
			 <div class="col-sm-5">
				 <div class="image-cls">
					 <img src="/images/thyrozine-1-bottle.png" />
				 </div>
			</div>
                </div>

              
            </div>
			<!--<div class="row">
					<div class="my-carts">
                       
		 <a id="A1" href="javascript:;" onclick="buySubscribe(<?=$QtyReg?>)"> Yes, Add To My Cart Now </a>
						<div class="donts-need">
                        <a href="https://funnels.liferenu.com/news/673/ff-ds-3b-v1-st">No I don't Need this!</a>
						
                    </div>					
                    </div>-->
                    
					</div>
        </div>
    </div>

    <div class="section44">
        <div class="container">
            <div class="row">
                <div class="beingsaid-section">
                    <div class="powerful-heading">
                        <h5> <span class="pinkbg">Why Are We Doing This?</span></h5>
                    </div>
                    <div class="beingsaid-texts">
                      <p>  Because I know Thyrozine can work for you, and I know it can work even better 
			      in combination with the metabolism-enhancing, fat-dissolving, energy-boosting power 
			      of Female Factor, so please put yourself in the best position to generate the most 
			      spectacular results you can in the shortest time possible. </p>

<p>Just click the your best option below to upgrade your order to include your risk-free
	supply of Thyrozine right now at this very special price, just as all my most successful customers do.</p>

<p>Make your decision now, because again, I will have to pass this deal on to the next lucky person today unless you take action right now. </p>

<p>Thank you and I look forward to hearing all about your successful journey to a leaner, healthier, more youthful you.</p>

                    </div>
                    
                   
                  
                 
                </div>
            </div>
		
		
			
			
                   
					</div>
        </div>
    </div>
<section class="table-section" id="tbl" style="display:block;">
    <div class="container container-tbls">
        <div class="row">

            <div class="mobs">


                <div class="col-sm-4">

                    <div class="table-boxs">
                        <div class="most-poplar">
                            <h3>MOST POPULAR</h3>
                        </div>
                        <div class="ignite-heading">
                            <h3>THYROZINE</h3>
                        </div>
                        <div class="ignite-text">
                            <p>6 Bottle</p>
                        </div>
                        <div class="bottle-img">
                            <img src="/images/ff-pricing-6-Bottles-thyrozine.png">
                        </div>
                        <!--div class="price">
                            <h3>$29.99/Each</h3>
                        </div>
                        <div class="price-red twored">
                            <h3>$179.94</h3>
                        </div>
                        <div class="sale_prices">
                            <h2>Sale Price: $179.94</h2>
                        </div-->
						<!--div class="price-cut">
									<h4>Regular Price:$534</h4>
									<div class="cut-line"></div>
									<h3>Sale Price:$174.00</h3>
								</div>
								
								<div class="price-each">
									<h3>$29.00 PER BOTTLE</h3>
								</div-->
								
								<div class="sale_prices">
                            <h2>$28.99/Bottle</h2>
							
                        </div>
						<div class="pros">
						<p>Regular Price: $534</p> 
						<div class="cut-line"></div>
                 <p>Sale Price: $173.94 </p>
                   <h3>Today's Savings: $360</h3></div>
                        <div class="yes-add">
                            <button id="button-61375-139" type="button" onclick="buyStandard(<?=$QtyBest?>)"> YES ADD THIS! </button>
                        </div>
                        <div class="need-this">
                            <a href="https://funnels.liferenu.com/news/674/ff-tz-ds-v2-st">No I don't Need this!</a>
                        </div>
                    </div>
                </div>

                <div class="col-sm-4 firstbottle">
                    <div class="table-box">
                        <div class="ignite-heading">
                            <h3>THYROZINE</h3>
                        </div>
                        <div class="ignite-text">
                            <p>3 Bottle</p>
                        </div>
                        <div class="bottle3-img">
                            <img src="/images/ff-pricing-3-Bottles-thyrozine.png">
                        </div>
                        <!--div class="price">
                            <h3>$34.99/Each</h3>
                        </div>
                        <div class="price-red thired">
                            <h3>104.97</h3>
                        </div>
                        <div class="sale_prices">
                            <h2>Sale Price: $104.97</h2>
                        </div-->
						
						<div class="sale_prices">
                            <h2>$38.99/Bottle</h2>
							
                        </div>
						<div class="pros">
						<p>Regular Price: $267</p> 
						<div class="cut-line"></div>
                 <p>Sale Price: $116.97 </p>
                   <h3>Today's Savings: $150</h3></div>
                        <div class="yes-add">
                            <button id="button-96581-171" type="button" onclick="buyStandard(<?=$QtyGood?>)"> YES ADD THIS! </button>
                        </div>
                        <div class="need-this">
                            <a href="https://funnels.liferenu.com/news/674/ff-tz-ds-v2-st">No I don't Need this!</a>
                        </div>
                    </div>
                </div>





            </div>


            <div class="table-inner">
                <div class="col-sm-4 firstbottle">
                    <div class="table-box">
                        <div class="ignite-heading">
                            <h3>THYROZINE</h3>
                        </div>
                        <div class="ignite-text">
                            <p>1 Bottle</p>
                        </div>
                        <div class="bottle1-img">
                            <img src="/images/ff-pricing-1-Bottle-thyrozine.png">
                        </div>
                        <!--div class="price oneprices">
                            <h3>$49.99</h3>
                        </div>
                        <div class="sale_prices">
                            <h2>Sale Price: $49.99</h2>
                        </div-->
						<div class="sale_prices">
                            <h2>$48.99/Bottle</h2>
							
                        </div>
						
						<div class="pros">
						<p>Regular Price: $89</p> 
						<div class="cut-line"></div>
                 <p>Sale Price: $48.99 </p>
                   <h3>Today's Savings: $40</h3></div>
								
                        <div class="yes-add">
                            <button id="button-18449-101" type="button" onclick="buyStandard(<?=$QtyReg?>)"> YES ADD THIS! </button>

                        </div>
                        <div class="need-this">
                            <a href="https://funnels.liferenu.com/news/674/ff-tz-ds-v2-st">No I don't Need this!</a>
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
                                <h3>THYROZINE</h3>
                            </div>
                            <div class="ignite-text">
                                <p>6 Bottle</p>
                            </div>
                            <div class="bottle-img">
                                <img src="/images/ff-pricing-6-Bottles-thyrozine.png">
                            </div>
                            <!--div class="price">
                                <h3>$29.99/Each</h3>
                            </div>
                            <div class="price-red twored">
                                <h3>$179.94</h3>
                            </div>
                             <div class="sale_prices">
                            <h2>Sale Price: $179.94</h2>
                        </div-->
						
						<div class="sale_prices">
                            <h2>$28.99/Bottle</h2>
							
                        </div>
						<div class="pros">
						<p>Regular Price: $534</p> 
						<div class="cut-line"></div>
                 <p>Sale Price: $173.94 </p>
                   <h3>Today's Savings: $360</h3></div>
                            <div class="yes-add">
                                <button id="button-61375-1391" type="button" onclick="buyStandard(<?=$QtyBest?>)"> YES ADD THIS! </button>
                            </div>
                            <div class="need-this">
                                <a href="https://funnels.liferenu.com/news/674/ff-tz-ds-v2-st">No I don't Need this!</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-4 firstbottle">
                        <div class="table-box">
                            <div class="ignite-heading">
                                <h3>THYROZINE</h3>
                            </div>
                            <div class="ignite-text">
                                <p>3 Bottle</p>
                            </div>
                            <div class="bottle3-img">
                                <img src="/images/ff-pricing-3-Bottles-thyrozine.png">
                            </div>
                          
						<div class="sale_prices">
                            <h2>$38.99/Bottle</h2>
							
                        </div>
						<div class="pros">
						<p>Regular Price: $267</p> 
						<div class="cut-line"></div>
                 <p>Sale Price: $116.97 </p>
                   <h3>Today's Savings: $150</h3></div>
                            <div class="yes-add">
                                <button id="button-96581-1721" type="button" onclick="buyStandard(<?=$QtyGood?>)"> YES ADD THIS! </button>
                            </div>
                            <div class="need-this">
                                <a href="https://funnels.liferenu.com/news/674/ff-tz-ds-v2-st">No I don't Need this!</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


    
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
        'event': 'mfmLCoreOffer',
        'firstorder': amount
    });  
 </script>

<script>
    $('#tmp_button-66320').click(function(){
        localStorage.setItem('tzoto1' , "147.00" );
    });
  </script>

<script>
    $('#button-92757').click(function(){
        localStorage.setItem('tzoto1' , "147.00" );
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
