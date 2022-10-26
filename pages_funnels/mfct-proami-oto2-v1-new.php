    <?php
    /*Clear Cart*/
    unset($_SESSION['cart']);
    unset($_SESSION['cartcount']);

    $headingText = 'Month Supply';
    $Sku = 'MALE-FACTOR';
    $ProdName = 'Male Factor 6 Bottle';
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

            .back-button p {
                font-size: 30px;
                color: #fff;
                text-align: center;
            }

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
            .above-offer h3 {
                            line-height: 137%;
                            font-size: 19px;
                            }
            .many-class
            {
            width: 100% !important;	
            }
            .light-boxx h3{
                padding: 15px 10px !important;
            }
            ..plastic-img1 img
            {
                margin-top: 30px!important;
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
            background-image: url(/images/grDcpink_bg.png);
            background-size: 100% 100%;
            background-position: center center;
            padding: 20px 0;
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
    width: 100%;
    }
    .hero1 {
        position: relative;
        background-image: url(/images/section-ng-img.png);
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

        <div class="section44">
            <div class="container">
                <div class="row">
                    <div class="beingsaid-section">
                        <div class="powerful-heading">
                            <h5> <span class="pinkbg">To add an additional 6 month supply of Male Factor to your order</span></h5>
                        </div>
                    
                        
                        <div class="beingsaidimg">
                        <img src="https://images.clickfunnels.com/0c/0d8c1476fd46cbb10352f48167b878/6-male-bottle-.png" />
                            
                        </div>
                    
                    
                    </div>
                </div>
            
            <div class="above-offer"> 

                <h3>Special One Time Offer: Get 6 Bottles of Male Factor for 50% Off</h3>
                <h4>Only $24.50 Each ($147)</h4>
                <p>100% Money Back Guarantee</p>

            </div>
                
                <div class="row">
                        <div class="my-carts">
                        
            <a id="tmp_button-66320" href="javascript:;" onclick="buySubscribe(<?=$QtyReg?>)"> Yes, Add To My Cart Now </a>
                        <div class="donts-need">
                            <a href="https://funnels.liferenu.com/news/665/mf-ds-3b-v3">No I don't Need this!</a>
                            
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
