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
/*-------------SECTIONS START------------*/
.hero-sec {
    background-image: url(../images/BG-female-factor.png);
    background-position: center center;
    background-size: 100% 100%;
}

.hero-title {
    padding: 80px 0;
}

    .hero-title h1 {
        font-size: 48px;
        line-height: 60px;
        font-weight: 800;
        font-family: 'Montserrat', sans-serif;
        color: #fff;
        text-align: center;
    }

        .hero-title h1 span {
            color: #c91b7b;
            text-decoration: underline;
        }

    .hero-title p {
        font-size: 18px;
        font-weight: bold;
        font-family: 'Montserrat', sans-serif;
        line-height: 26px;
        color: #fff;
        text-align: center;
        padding: 20px 200px 50px 200px;
    }

.sec-2::after {
    content: "";
    display: flex;
    background-size: contain;
     background-image: url(https://funnels.liferenu.com/images/fenu-leave.svg);
    position: absolute;
    top: 40px;
    z-index: 999;
    right: 0;
    height: 180px;
    width: 100%;
    background-repeat: no-repeat;
    transform: rotateY(-180deg);
}

.product-sec::after {
    content: "";
    display: flex;
    background-size: contain;
    background-image: url(https://funnels.liferenu.com/images/fenu-leave.svg);
    position: absolute;
    bottom: 0;
    z-index: 999;
    right: 0;
    height: 180px;
    width: 100%;
    background-repeat: no-repeat;
}

.money-sec::after {
    content: "";
    display: flex;
    background-size: contain;
     background-image: url(https://funnels.liferenu.com/images/fenu-leave.svg);
    position: absolute;
    top: 0;
    z-index: 999;
    right: 0;
    height: 180px;
    width: 100%;
    background-repeat: no-repeat;
}

.sec-1 {
    margin: 60px 0;
}

/*.sec-2 {
    margin: 10px 0 60px 0;
    position:relative;
}*/

.sec-2 {
    margin: 60px 0 60px 0;
    position: relative;
}

.sec-4 {
    margin: 60px 0;
}

.sec-7 {
    margin: 60px 0;
}

.title-area {
    margin-bottom: 50px;
}

.sec-6 {
    background-color: transparent;
    background-image: url(https://funnels.liferenu.com/images/fenu-leave.svg);
    background-repeat: no-repeat;
    background-position-x: center;
    background-position-y: top;
    background-size: auto;
    padding-top: 250px;
    padding-bottom: 250px;
    padding-right: 0%;
    padding-left: 0%;
    margin: 60px 0;
}

.sec-8 {
    margin: 10px 0 60px 0;
}

.tbl-bdr {
    border: 2px solid #e3dddd;
    padding: 0;
    border-radius: 20px;
}
/*------------SECTIONS END------------*/
.freeimg img {
    width: 70px;
}

.sym-sec span {
    font-family: 'Montserrat', sans-serif;
    font-size: 15px;
    font-weight: normal;
    line-height: 21px;
    display: inline-block;
}

.sym-sec img {
    padding: 20px 50px;
    width: 160px;
}

.sec-7 .title-area h2 {
    padding: 0 100px;
}

.image-area img {
    padding: 20px;
}

.title-area h2 {
    font-size: 48px;
    font-weight: 900;
    line-height: 58px;
    color: #262626;
}

.title-area h3 {
    font-size: 36px;
    font-weight: bold;
    line-height: 52px;
    color: #262626;
}

.title-area span {
    font-size: 18px;
    font-weight: 300;
    line-height: 26px;
    color: #262626;
    font-family: 'Montserrat', sans-serif;
}

.top-td {
    border-top: initial !important;
    border-left: initial !important;
}

.top-td-rgt {
    border-top: initial !important;
    border-left: initial !important;
    border-right: initial !important;
}

.left-td-btm {
    border-bottom: initial !important;
    border-left: initial !important;
}

.right-td-btm {
    border-bottom: initial !important;
    border-right: initial !important;
}

.left-td {
    border-left: initial !important;
}

.circle-cls {
    padding-right: 10px;
}

    .circle-cls i {
        font-size: 10px;
    }

.right-td {
    border-right: initial !important;
}

.list-para {
    padding: 10px;
    margin: 0;
    font-size: 18px;
    font-weight: normal;
    line-height: 26px;
    font-family: 'Montserrat', sans-serif;
}

.info-tbl tr td {
    width: 50%;
    border: 2px solid #e3dddd;
    padding: 10px 50px;
}

.diss-flex {
    display: flex;
    align-items: center;
}

.promote-info h3 {
    font-size: 28px;
    font-weight: bold;
    line-height: 40px;
}

.pro-text p {
    font-family: 'Montserrat', sans-serif;
    font-size: 22px;
    font-weight: normal;
    line-height: 31px;
}

    .pro-text p strong {
        color: #c91b7b;
    }

.product-image img {
    padding: 10px 150px;
}
/*-----------------SHOP BUUTON START---------------*/
.btn-one {
    font-size: 18px;
    color: #FFF;
    font-weight: bold;
    text-decoration: none;
    font-style: normal;
    font-family: 'Montserrat', sans-serif;
    border-radius: 10px;
    border: 2px solid transparent;
    background-color: #c91b7b;
    padding: 15px 25px;
    display: inline-block;
}

.btn-two {
    font-size: 18px;
    color: #FFF;
    font-weight: bold;
    text-decoration: none;
    font-style: normal;
    font-family: 'Montserrat', sans-serif;
    border-radius: 10px;
    border: 2px solid transparent;
    background-color: #c91b7b;
    padding: 15px 25px;
    display: inline-block;
    line-height: 26px;
    margin-top: 25px;
}

.btn-three {
    font-size: 18px;
    color: #FFF;
    font-weight: bold;
    text-decoration: none;
    font-style: normal;
    font-family: 'Montserrat', sans-serif;
    border-radius: 10px;
    border: 2px solid transparent;
    background-color: #c91b7b;
    padding: 15px 25px;
    display: inline-block;
    line-height: 26px;
    margin-top: 25px;
}

.shop-btn-cls {
    font-size: 18px;
    color: #FFF;
    font-weight: 700;
    text-decoration: none;
    font-style: normal;
    font-family: 'Lato', sans-serif;
    border-radius: 10px;
    border: 2px solid transparent;
    background-color: rgb(255, 171, 65);
    padding: 20px 60px;
    display: inline-block;
}
/*-----------------SHOP BUUTON END---------------*/
.product-sec {
    margin: 60px 0;
    position: relative;
}

.bdr-line {
    border-bottom: 2px solid #cccccc;
    width: 80%;
    margin-top: 60px;
}

.green-color-span {
    color: #c91b7b;
    font-weight: 600;
}

.green-spnn {
    color: #c91b7b;
    font-weight: bold;
}

.promote-info {
    margin: 0px 140px 50px 140px;
    text-align: center;
}

.sym-sec {
    text-align: center;
    border: solid 1px #e3e3e3;
    border-radius: 10px;
    padding: 15px;
    margin: 10px;
    height: 220px;
}

.bluid-flow-image img {
    padding: 40px;
}

.sec-5 h4 {
    font-weight: 400;
    font-size: 24px;
    font-family: 'Montserrat', sans-serif !important;
    text-align: center;
}

    .sec-5 h4 span {
        color: rgb(214, 65, 35);
        font-family: 'Montserrat', sans-serif !important;
        font-weight: 900;
    }

.spn-red {
    color: rgb(214, 65, 35) !important;
    font-size: 48px!important;
    font-weight: 900!important;
}

.spn-red-2 {
    font-size: 40px!important;
    color: rgb(214, 65, 35)!important;
    font-weight: 900!important;
}


/*----------------PRODUCT TABLES---------------*/
.fistbottle {
    margin-top: 25px;
}

.price-box {
    background: linear-gradient(90.64deg, rgba(244, 244, 244, 0.99) 0.3%, rgba(223, 223, 223, 0.82) 53.3%, #E8E8E8 103.09%);
    border: 1px solid #E0E0E0;
    box-sizing: border-box;
    padding-bottom: 30px;
    margin: 10px;
}

.tb-name {
    background-color: #292929;
    padding: 13px 0px;
}

    .tb-name h3 {
        margin: 0;
        font-size: 24px;
        color: #fff;
        font-weight: 800;
    }

    .tb-name h3 {
        text-align: center;
    }

.boder-img {
    position: relative;
}

.centered {
    position: absolute;
    top: 33%;
    left: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
    width: 100%;
}

    .centered p {
        margin-bottom: 6px;
        color: #fff;
        font-size: 22px;
        font-weight: 700;
    }

    .centered h3 {
        margin-top: 0;
        color: #fff;
        font-size: 22px;
        font-weight: 800;
    }

.male-info p {
    font-size: 18px;
    line-height: 26px;
    font-weight: 300;
    color: #fff;
}

.bg-image-sec .title-area h2 {
    font-size: 36px;
    font-weight: 900;
    line-height: 52px;
    color: #fff;
}

.ggrn-color {
    color: #c91b7b;
}

.bottle-img {
    text-align: center;
    position: relative;
    margin-top: 6px;
}

.hh img {
    width: 100%;
}

.dsply {
    display: flex;
    justify-content: center;
}

.yotpo {
    direction: LTR;
    clear: both;
    text-align: left;
}

.price-cut {
    margin-bottom: 15px;
}

.price-cut {
    position: relative;
}

    .price-cut h4 {
        color: #929292;
        text-align: center;
        font-weight: 800;
        font-size: 20px;
        margin-bottom: 0;
    }

.cut-line {
    position: absolute;
    top: 19%;
    left: 20%;
    border: 2px solid #ee2b98;
    width: 61%;
    transform: rotate(-4deg);
    text-align: center;
}

.price-cut h3 {
    color: #ee2b98;
    text-align: center;
    font-weight: 800;
    font-size: 24px;
    margin-top: 10px;
}

.price-each {
    background: #ee2b98;
    padding: 12px 0px;
}

    .price-each h3 {
        text-align: center;
        color: #fff;
        font-weight: 800;
        margin: 0;
    }

.free-shop {
    margin-top: 20px !important;
    width: 76%;
    margin: 0 auto;
    margin-bottom: 30px;
}

.left-free {
    width: 50%;
    float: left;
    text-align: center;
}

.free-text {
    width: 85%;
    margin: 0 auto;
    margin-top: 11px;
}

    .free-text p {
        font-weight: bold;
        font-size: 12px;
        font-family: 'Montserrat', sans-serif !important;
    }

.grn-color {
    color: #c91b7b;
    font-weight: 600;
}

.right-day {
    width: 50%;
    float: left;
    text-align: center;
}

.add-btns {
    text-align: center;
    margin: 18px 0px 30px;
}

    .add-btns a {
        background-color: #eba00f;
        color: #fff;
        padding: 9px 32px;
        border-radius: 3px;
        font-size: 21px;
        font-weight: 600;
        text-decoration: none;
    }

.card-icons {
    text-align: center;
}

    .card-icons img {
        width: 75%;
    }

.bestsller .tb-name {
    background: #eba00f;
}
/* -------------//PRODUCT TABLES--------------*/

.bg-title-area h2 {
    font-family: 'Montserrat', sans-serif !important;
    color: #262626;
    font-weight: 700;
    line-height: 2;
    color: rgb(255, 255, 255);
    font-size: 32px;
}

    .bg-title-area h2 span {
        font-family: 'Montserrat', sans-serif;
        font-weight: 900;
    }

.five-natural-image {
    margin: auto;
    text-align: center;
}

    .five-natural-image img {
        width: 60%;
        border: 2px solid #000;
    }

.accordion-cls {
    margin-top: 50px;
}

.accordion-button:not(.collapsed) {
    color: #000;
    background-color: transparent;
    box-shadow: initial;
}

.accordion-item {
    color: #000;
    background-color: transparent;
    border-bottom: 2px solid #E6E6E6;
    border-top: none;
    border-right: none;
    border-left: none;
}

.accordion-header .accordion-button {
    font-size: 25px;
    font-weight: bold;
    font-family: 'Montserrat', sans-serif;
    line-height: 36px;
}


.one-txt {
    font-size: 18px;
    font-weight: normal;
    font-family: 'Montserrat', sans-serif;
    line-height: 26px;
}

.two-txt {
    font-size: 18px;
    font-weight: 700;
    font-family: 'Montserrat', sans-serif !important;
    line-height: 26px;
}

.accordion-button:focus {
    z-index: 3;
    border-color: none;
    outline: 0;
    box-shadow: initial;
}

.spnn-red-2 {
    font-size: 36px!important;
    font-weight: 900!important;
    font-family: 'Montserrat', sans-serif!important;
    line-height: 43px!important;
    color: #d64123!important;
}

.action-step {
    text-align: center;
}

    .action-step img {
        padding: 30px;
        width: 250px;
    }

    .action-step h4 {
        font-size: 20px;
        font-weight: bold;
        color: #000;
        line-height: 29px;
        font-family: 'Montserrat', sans-serif;
    }

    .action-step p {
        font-size: 18px;
        font-weight: 300;
        font-family: 'Montserrat', sans-serif !important;
        line-height: 26px;
        text-align: center;
        padding: 0 7px;
    }

.green-txtt {
    color: #c91b7b;
    font-weight: 900;
    text-decoration: underline;
}

.section6 .title-area h2 {
    font-size: 32px;
    font-weight: 900;
    line-height: 46px;
    color: #262626;
}

.blood-image img {
    border: 2px solid #000;
    padding: 10px;
}

.blood-image {
    margin: 10px;
}

    .blood-image span {
        font-size: 22px;
        line-height: 29px;
        font-weight: 700;
        font-family: 'Montserrat', sans-serif;
        text-align: center;
        margin: auto;
        display: block;
        margin-top: 10px;
    }

.money-sec {
    margin: 60px 0;
    position: relative;
}

.money-back-image img {
    padding: 0 100px;
}

.money-text h3 {
    font-size: 32px;
    font-weight: bold;
    font-family: 'Montserrat', sans-serif;
    line-height: 46px;
}

.money-text p {
    font-size: 18px;
    line-height: 26px;
    font-weight: 300;
    font-family: 'Montserrat', sans-serif;
}

/*Accordian start here*/


.set {
    width: 100%;
    height: auto;
    /*background-color: #f5f5f5;*/
    margin-bottom: 25px;
    border-radius: 30px;
}

    .set > a {
        display: block;
        padding: 15px 40px;
        text-decoration: none;
        color: #555;
        font-weight: bold;
        /*border-bottom: 1px solid #ddd;*/
        -webkit-transition: all 0.2s linear;
        -moz-transition: all 0.2s linear;
        transition: all 0.2s linear;
        border-radius: 30px !important;
        background: #f1f1f1;
        font-family: 'Lato', sans-serif;
        font-size: 15px;
    }

        .set > a i {
            float: right;
            margin-top: 2px;
        }

        .set > a.active {
            background-color: #c91b7b;
            color: #fff;
            border-radius: 30px;
        }

    .set a.active .fa-minus {
        background: white;
        color: #000;
        border-radius: 20px;
        padding: 3px 5px;
    }

    .set a .fa-plus {
       background-color:#c91b7b;
        color: #fff;
        border-radius: 20px;
        padding: 3px 5px;
    }

.content {
    background-color: #fff;
    /*border-bottom: 1px solid #ddd;*/
    display: none;
}

    .content p {
        padding: 15px 40px 0px 40px;
        margin: 0;
        color: #333;
        font-family: 'Lato', sans-serif;
        font-size: 16px;
        line-height: 22px;
    }
/** End */
.faqs-sec .title-area h2 {
    font-size: 35px;
    font-weight: 800;
    color: #c91b7b;
}

.faqs-sec .title-area {
    margin-bottom: 20px;
}

.faqs-sec {
    margin: 20px 0 60px 0;
}

.deskt {
    display: block;
}

.mobss {
    display: none;
}

.hero-spnn {
    font-size: 26px;
    line-height: 37px;
    color: #51a122;
    font-family: 'Montserrat', sans-serif;
}

.bg-image-sec {
    background-image: url(../images/BG-IMG-desktop.png);
    background-position: center center;
    padding: 60px 0;
    background-repeat: no-repeat;
    background-size: 100% 100%;
}

.male-info {
    padding: 15px;
}

.pro-image-cls {
    padding: 12px 115px;
}

.reclaim-txt span {
    font-size: 20px;
    font-weight: bold;
    line-height: 29px;
    margin-bottom: 15px;
    display: inline-block;
}

.sto-heading {
    color:#c91b7b;
    font-weight: 600;
}

.reclaim-sec .title-area h2 {
    font-size: 36px;
    font-weight: 900;
    line-height: 52px;
    color: #262626;
}

.reclaim-sec .title-area span {
    font-size: 18px;
    font-weight: 300;
    line-height: 26px;
    color: #262626;
    font-family: 'Montserrat', sans-serif;
    padding: 0 250px;
    display: inline-block;
}

.reclaim-sec {
    margin: 60px 0;
}

.reclaim-txt p {
    font-size: 18px;
    font-weight: 300;
    line-height: 26px;
    padding-right: 100px;
}

.sec-3 {
    margin: 0 0 60px 0;
}

.mob-list-info {
    list-style: none;
    border: 2px solid #e3dddd;
    border-radius: 15px;
    padding: 0;
    margin: 20px;
    width: 90%;
}

    .mob-list-info li {
        border-bottom: 2px solid #e3dddd;
        padding: 10px 18px;
    }

        .mob-list-info li:last-child {
            border-bottom: initial;
            padding: 10px 18px;
        }

.grn-txxt {
    color: #c91b7b;
}

.grn-txxt-cls {
    color: #c91b7b;
    font-weight: 600;
}



.reclaim-image img {
    padding: 5px 90px;
}

.grn-box-cls {
    background-color: #dbf7cb;
    width: 735px;
    margin: auto;
    padding: 25px;
    text-align: center;
    border-radius: 5px;
    margin-top: 60px;
}

.sto-pink {
    color: #ef45a9;
    font-weight: 600;
}

.grn-box-cls p {
    margin: 0;
    font-size: 20px;
    font-weight: 300;
    line-height: 29px;
}

@media only screen and (min-width: 320px) and (max-width: 940px) {

    .tbl-bdr {
        overflow-y: auto;
    }

    .bg-image-sec {
        background-image: url(../images/BG-IMG-mobile.png);
        background-position: center center;
        padding: 60px 0;
        background-repeat: no-repeat;
        background-size: 100% 100%;
    }

    .pro-image-cls {
        padding: 40px;
    }

    .promote-info {
        margin: 15px;
    }

    .pro-text p {
        padding: 15px;
    }

    .mobss {
        display: block;
    }

    .deskt {
        display: none;
    }

    .mobss .hero-title h1 span {
        color: #fff;
        text-decoration: underline;
    }

    .mobss .hero-title h1 {
        font-size: 24px;
        line-height:35px;
        font-weight: 800;
        font-family: 'Montserrat', sans-serif;
        color: #fff;
        text-align: center;
        padding: 15px;
    }

    .mobss .hero-spnn {
        color: #c91b7b;
            font-size: 24px;
    }

    .hero-title p {
        font-size: 16px;
        font-weight: normal;
        font-family: 'Montserrat', sans-serif;
        line-height: 23px;
        color: #fff;
        text-align: center;
        padding: 15px;
    }

    .title-area h2 {
        font-size: 26px;
        font-weight: 900;
        line-height: 37px;
        color: #262626;
    }

    .title-area h3 {
        font-size: 22px;
        font-weight: 500;
        line-height: 31px;
        color: #262626;
        padding: 15px;
    }

    .product-image img {
        padding: 15px;
    }

    .btn-two-center {
        text-align: center;
    }

    .sym-sec {
        margin: 10px 50px 20px 60px;
        height: auto;
    }

    .promote-info h3 {
        font-size: 18px;
        font-weight: bold;
        line-height: 26px;
    }

    .sec-3 .title-area h2 {
        margin: 0px 30px 22px 30px;
    }

    .five-natural-image img {
        width: 85%;
        border: 2px solid #000;
    }

    .section6 .title-area h2 {
        font-size: 22px;
        font-weight: 500;
        line-height: 31px;
        color: #262626;
        padding: 15px;
    }

    .section6 .title-area {
        margin-bottom: 0px;
    }

    .money-text h3 {
        text-align: center;
        padding: 0px 40px;
    }

    .money-text p {
        padding: 15px;
    }

    .money-back-image img {
        padding: 20px;
    }

    .faqs-sec .title-area {
        margin-bottom: 0;
    }

        .faqs-sec .title-area h2 {
            font-size: 18px;
            font-weight: 600;
            color: #51a122;
        }

    .accordion-container {
        padding: 0 15px;
    }

    .set > a {
        padding: 25px 20px;
    }

    .action-step p {
        padding: 0 15px;
    }

    .sec-7 .title-area h2 {
        padding: 0 30px;
    }

    .sec-2::after {
        content: "";
        display: flex;
        background-size: contain;
       background-image: url(https://funnels.liferenu.com/images/fenu-leave.svg);
        position: absolute;
        top: -150px;
        z-index: 999;
        left: 0;
        height: 150px;
        width: 100%;
        background-repeat: no-repeat;
        transform: initial;
    }

    .product-sec::after {
        background-image: none;
    }

    .money-sec::after {
        background-image: none;
    }

    .grn-box-cls {
        width: 80%;
    }

    .reclaim-sec .title-area span {
        padding: 15px;
    }

    .reclaim-txt {
        padding: 15px;
    }

        .reclaim-txt p {
            padding-right: 0;
        }

    .hero-sec {
        background-image: url(../images/ff-short-mobile-BG.png);
        background-position: center center;
        background-size: 100% 100%;
    }

    .hero-title {
        padding: 150px 0 50px 0;
    }
}

	</style>

<script>

$(document).ready(function () {
    $(".set > a").on("click", function () {
        if ($(this).hasClass("active")) {
            $(this).removeClass("active");
            $(this)
              .siblings(".content")
              .slideUp(200);
            $(".set > a i")
              .removeClass("fa-minus")
              .addClass("fa-plus");
        } else {
            $(".set > a i")
              .removeClass("fa-minus")
              .addClass("fa-plus");
            $(this)
              .find("i")
              .removeClass("fa-plus")
              .addClass("fa-minus");
            $(".set > a").removeClass("active");
            $(this).addClass("active");
            $(".content").slideUp(200);
            $(this)
              .siblings(".content")
              .slideDown(200);
        }
    });
});

</script>


<?php
	/*Clear Cart*/
	unset($_SESSION['cart']);
	unset($_SESSION['cartcount']);


	$productnames3=array('Male Factor 3 Bottles ');
$sku3=array('MALE-FACTOR');
$price3=array(39.00);
$qty3=array(3);
$shipping3=array(0);
$subscription3=array(0);
$monthly3=array(117);
$ProdImg3 ='https://images.clickfunnels.com/c8/01636b469e4a6bbc7f70091753b97d/3-male-Bottles-2nd-variation.png';

	$productnames6=array('Male Factor 6 Bottles');
$sku6=array('MALE-FACTOR');
$price6=array(29.00);
$qty6=array(6);
$shipping6=array(0);
$subscription6=array(0);
$monthly6=array(174);
$ProdImg6 = 'https://images.clickfunnels.com/0c/0d8c1476fd46cbb10352f48167b878/6-male-bottle-.png';

$productnames1=array('Male Factor 1 Bottles');
$sku1=array('MALE-FACTOR');
$price1=array(49.00);
$qty1=array(1);
$shipping1=array(0);
$subscription1=array(0);
$monthly1=array(49);
$ProdImg6 = 'https://cdn.shopify.com/s/files/1/0013/0731/2174/files/Single_bottle_131d0756-566b-4ba2-b87e-27e40aa9ca5c.png?v=1607087487g';
$_SESSION['secureUrl'] = 'https://secure.liferenu.com/mf-co-v5';

$uturl = $_SERVER['REQUEST_URI'];

$utmvarurl = substr($uturl, strrpos($uturl, '?' )+1)."\n";


if(strpos($uturl, '?') !== false){
 $utmvar = $utmvarurl;
} else{
    $utmvar = '1';
}

	require_once(ROOT . '/includes/page_template_parts/multi-json-order-logic-front.php');
	?>
<header id="headeer">
			<div class="logo">
				<img src="https://funnels.liferenu.com/images/footerlogo.png">
			</div>
		</header>

		  <!-------------- HERO SECTION-------------------->
    <section class="hero-sec">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="deskt">
                        <div class="hero-title">
                            <h1>How Women Over 35 Are 
                            <br />
                                <span>Secretly  Fighting Back Against
                                    <br />
                                    The Aging Process</span>, Reclaiming
                                <br />
                                Their Body, 
                         
                                 <span>Skyrocketing Both  </span>Their Energy And Their Drive...</h1>

                            <p>
                                All By Adding One Simple Habit To Their Morning Routine That Neutralizes And Eliminates The Biggest Threat Facing The Female Metabolism While At The Same Time Optimizing Their Most Important Fat Burning Hormone
                            </p>
                            <div class="text-center">
                                <a href="#" class="btn-one">GET MALE FACTOR NOW </a>

                            </div>
                        </div>
                    </div>
                    <div class="mobss">
                        <div class="hero-title">
                            <h1><strong class="hero-spnn">How Women Over 35 Are </strong>
                                <br />
                                <span>Secretly  Fighting Back Against The Aging Process</span>, Reclaiming Their Body, 
                                <span>Skyrocketing Both </span>Their Energy And Their Drive...</h1>
                            <p>
                                By Adding One Simple Step To Their Morning Routine That Neutralizes Feminizing Hormones While At The Same Time Optimizing Testosterone Production And Rebooting Their Metabolism
                            </p>
                            <div class="text-center">
                                <a href="#" class="btn-one">GET MALE FACTOR NOW </a>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-------------- //HERO SECTION------------------>

    <!---------------- SECTION : 1------------------->
    <section class="sec-2">
        <div class="container">
            <div class="row">
                <div class="title-area text-center">
                    <h2>The Problem of low Testosterone</h2>
                    <h3>Did You Know That The Real Reason Why Women Struggle To Lose Weight, Lose Their Energy And Age Faster Than They Should Is All Due To One Single Hormone? </h3>
                    <span>HERE'S THE PROBLEM....</span>
                </div>
            </div>
            <div class="row">
                <div class="deskt">
                    <div class="tbl-bdr">
                        <table class="info-tbl">
                            <tr>
                                <td class="top-td">
                                    <div class="diss-flex">
                                        <span class="circle-cls"><i class="fa fa-circle" aria-hidden="true"></i></span>
                                        <p class="list-para">After Age 30, Most Women Begin To Experience a Gradual Decline in One of Their Most  Important Metabolic Hormones... Testosterone.   </p>
                                    </div>
                                </td>
                                <td class="top-td-rgt">
                                    <div class="diss-flex">
                                        <span class="circle-cls"><i class="fa fa-circle" aria-hidden="true"></i></span>
                                        <p class="list-para">Low Testosterone Results In A Slowing Down Of The Female Metabolism.</p>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="left-td">
                                    <div class="diss-flex">
                                        <span class="circle-cls"><i class="fa fa-circle" aria-hidden="true"></i></span>
                                        <p class="list-para">Low Testosterone Leads To a Loss of Muscle Tone And A Reduction In Bone Density. </p>
                                    </div>
                                </td>
                                <td class="right-td">
                                    <div class="diss-flex">
                                        <span class="circle-cls"><i class="fa fa-circle" aria-hidden="true"></i></span>
                                        <p class="list-para">Most People Believe Low T Only Applies to Men. (Not True).</p>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="left-td">
                                    <div class="diss-flex">
                                        <span class="circle-cls"><i class="fa fa-circle" aria-hidden="true"></i></span>
                                        <p class="list-para">
                                            Our Modern Fast-Paced Lifestyles Lead To An Increase In Chronic Stress And The Testosterone Killing Hormone Cortisol.
                                        </p>
                                    </div>
                                </td>
                                <td class="right-td right-td-btm">
                                    <div class="diss-flex">
                                        <span class="circle-cls"><i class="fa fa-circle" aria-hidden="true"></i></span>
                                        <p class="list-para">Too Much Cortisol Blocks Your Ability To Make And Use Testosterone. </p>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td class="left-td-btm">
                                    <div class="diss-flex">
                                        <span class="circle-cls"><i class="fa fa-circle" aria-hidden="true"></i></span>
                                        <p class="list-para">The Female Metabolism Is More Prone To Store Fat, And The Combination Of Increased Cortisol And Low Testosterone Makes It Worse.</p>
                                    </div>
                                </td>

                            </tr>
                        </table>
                    </div>
                </div>
                <div class="mobss">
                    <ul class="mob-list-info">
                        <li>
                            <div class="diss-flex">
                                <span class="circle-cls"><i class="fa fa-circle" aria-hidden="true"></i></span>
                                <p class="list-para">After Age 30, Most Women Begin To Experience a Gradual Decline in 
                                    One of Their Most  Important Metabolic Hormones...Testosterone.   </p>
                            </div>
                        </li>
                        <li>
                            <div class="diss-flex">
                                <span class="circle-cls"><i class="fa fa-circle" aria-hidden="true"></i></span>
                                <p class="list-para">Low Testosterone Results In A Slowing Down Of The Female Metabolism.</p>
                            </div>
                        </li>
                        <li>
                            <div class="diss-flex">
                                <span class="circle-cls"><i class="fa fa-circle" aria-hidden="true"></i></span>
                                <p class="list-para">Low Testosterone Leads To a Loss of Muscle Tone And A Reduction In Bone Density. </p>
                            </div>
                        </li>
                        <li>
                            <div class="diss-flex">
                                <span class="circle-cls"><i class="fa fa-circle" aria-hidden="true"></i></span>
                                <p class="list-para">Most People Believe Low T Only Applies to Men. (Not True).</p>
                            </div>
                        </li>
                        <li>
                            <div class="diss-flex">
                                <span class="circle-cls"><i class="fa fa-circle" aria-hidden="true"></i></span>
                                <p class="list-para">
                                    Our Modern Fast-Paced Lifestyles Lead To An 
                                    Increase In Chronic Stress And The Testosterone Killing Hormone Cortisol.
                                </p>
                            </div>
                        </li>
                        <li>
                            <div class="diss-flex">
                                <span class="circle-cls"><i class="fa fa-circle" aria-hidden="true"></i></span>
                                <p class="list-para">Too Much Cortisol Blocks Your Ability To Make And Use Testosterone.</p>
                            </div>
                        </li>
                        <li>
                            <div class="diss-flex">
                                <span class="circle-cls"><i class="fa fa-circle" aria-hidden="true"></i></span>
                                <p class="list-para">
                                    The Female Metabolism Is More Prone To Store Fat, And The Combination Of Increased Cortisol And Low Testosterone Makes It Worse.
                                </p>
                            </div>
                        </li>


                    </ul>
                </div>
            </div>

        </div>
    </section>
    <!---------------- //SECTION : 1----------------->

    <!---------------- SECTION : 2------------------->
    <section class="product-sec">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="promote-info">
                        <h3>Promoting Healthy Testosterone In Women Is The Key To Aging In Reverse, Re-Igniting Your Drive And Achieving 
                            The Body Of Your Dreams At Any Age, And With The Energy, You Need To Enjoy It...</h3>
                    </div>
                </div>


            </div>
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="product-image">
                        <img src="images/ff-txt-pro-image.png" />
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="pro-text">
                        <p>
                            <strong>FEMALE FACTOR   </strong>by LIFERENU is a thoroughly research-backed blend of natural herbs, vitamins, and minerals clinically proven to help improve testosterone production while lowering cortisol. 
                        </p>
                        <p>
                            <strong>Over 25,374 women have used FEMALE FACTOR   </strong>hto increase testosterone, lose fat, reignite their energy, rekindle their sex drive, boost their stamina, decrease cortisol and enhance their mood. 
                        </p>
                    </div>
                    <div class="btn-two-center">
                        <a href="#" class="btn-two">GET MALE FACTOR NOW </a>

                    </div>
                </div>
            </div>

            <div class="text-center">
                <center><div class="bdr-line"></div></center>
            </div>
        </div>
    </section>
    <!---------------- //SECTION : 2----------------->

    <!---------------- SECTION : 3------------------->
    <section class="sec-3">
        <div class="container">
            <div class="row">
                <div class="title-area text-center">
                    <h2>The Symptoms of LOW Female  T</h2>
                    <h3>Signs that LOW T May Be Your Problem</h3>
                    <span>SYMPTOMS OF LOW T MAY INCLUDE...</span>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <div class="sym-sec">
                        <img src="https://secure.liferenu.com/images/fat%201.svg" />
                        <br />
                        <span>Uncontrollable Weight Gain, 
                            <br />
                            Especially Around Your Belly, Hips, And Thighs </span>
                    </div>
                </div>
                <!--  <div class="col-md-3">
                    <div class="sym-sec">
                        <img src="https://secure.liferenu.com/images/fitness%201.svg" />
                        <br />
                        <span>Difficulty with Weight
                            <br />
                            Training </span>
                    </div>
                </div>
                -->
                <div class="col-md-3">
                    <div class="sym-sec">
                        <img src="https://secure.liferenu.com/images/stomach.svg" />
                        <br />

                        <span>Loss of Energy And
                            <br />
                            A Lack Of Stamina</span>
                    </div>
                </div>
                <!--  <div class="col-md-3">
                    <div class="sym-sec">
                        <img src="https://secure.liferenu.com/images/depression.svg" />
                        <br />
                       <span>Loss of Muscle 
                            <br />
                            Tone And Definition</span>
                    </div>
                </div>-->
                <div class="col-md-3">
                    <div class="sym-sec">
                        <img src="https://secure.liferenu.com/images/disappointed%201.svg" />
                        <br />
                        <span>Dry, Flaky, and 
                            <br />
                            Cracking Skin</span>
                    </div>
                </div>
                <!-- <div class="col-md-3">
                    <div class="sym-sec">
                        <img src="https://secure.liferenu.com/images/Group.svg" />
                        <br />
                        <span>Infertility</span>
                    </div>
                </div>
                -->


                <div class="col-md-3">
                    <div class="sym-sec">
                        <img src="https://secure.liferenu.com/images/arm%201.svg" />
                        <br />
                        <span>Loss of Muscle 
                            <br />
                            Tone And Definition</span>
                    </div>
                </div>

                <!--<div class="col-md-3">
                    <div class="sym-sec">
                        <img src="https://secure.liferenu.com/images/Group-2.svg" />
                        <br />
                        <span>Large Breasts in Men Sometimes Accompanied by Breast Discomfort</span>
                    </div>
                </div>-->




                <div class="col-md-3">
                    <div class="sym-sec">
                        <img src="https://secure.liferenu.com/images/insomnia%20(2)%201.svg" />
                        <br />

                        <span>Reduced Sexual
                            <br />
                            Desire, or Low Libido </span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="sym-sec">
                        <img src="https://secure.liferenu.com/images/Trouble-Sleeping.svg" />
                        <br />
                        <span>Trouble Getting Into Deep
                            <br />
                            Sleep or Sleeping Through the Night</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="sym-sec">
                        <img src="https://secure.liferenu.com/images/faint.svg" />
                        <br />
                        <span>Difficulty
                            <br />
                            Concentrating</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="sym-sec">
                        <img src="https://secure.liferenu.com/images/illness.svg" />
                        <br />
                        <span>Lack of Motivation
                            <br />
                            And Drive</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="sym-sec">
                        <img src="https://secure.liferenu.com/images/Group-1.svg" />
                        <br />
                        <span>Decreased Bone Density
                            <br />
                            or Loss of Height</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="sym-sec">
                        <img src="https://secure.liferenu.com/images/depressed%201.svg" />
                        <br />
                        <span>Depression</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="sym-sec">
                        <img src="https://secure.liferenu.com/images/pain.svg" />
                        <br />
                        <span>Fatigue</span>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!---------------- SECTION : 3------------------->

    <!---------------- SECTION : 4------------------->
    <section class="bg-image-sec">
        <div class="container">
            <div class="row">
                <div class="title-area text-center">
                    <h2><strong class="ggrn-color">FEMALE FACTOR </strong>Starts Where Most 
                        <br />
                        Female Metabolism Supplements End</h2>

                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="male-info">
                        <p>
                            Healthy testosterone levels are rarely about how much testosterone you're making, especially for women. 
                            Instead, it's about how much testosterone you're keeping and how much you can actually use.
                        </p>

                        <p>
                            As you age, competing hormones begin to hack away at your ability to make and use testosterone, resulting in unwanted weight gain, low energy levels, loss of muscle tone, and a lack of drive. 
                        </p>

                        <p>
                            <strong>FEMALE FACTOR </strong>was specifically formulated to stimulate your natural female testosterone production while at the same time blocking the harmful effects of cortisol.
                        </p>

                        <p>
                            It's a natural blend of proven vitamins, minerals, and herbs designed to optimize hormonal function, improve muscle tone, melt away fat, boost your energy and enhance sleep. 
                        </p>

                        <p>
                            It also gives you an extra boost of sustainable energy that powers you through your day AND your night.
                        </p>
                        <div class="btn-two-center">
                            <a href="#" class="btn-three">GET MALE FACTOR NOW </a>

                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="pro-image-cls">
                        <img src="images/ff-txt-pro-image.png" />
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!----------------// SECTION : 4----------------->

    <!---------------- SECTION : 5----------------->
    <section class="reclaim-sec deskt">
        <div class="container">
            <div class="row">
                <div class="title-area text-center">
                    <h2>Reclaim Your Life, Your Youth,  And Achieve 
                        <br />
                        Your  Dream Body With  <strong class="grn-txxt">FEMALE FACTOR</strong></h2>
                    <h3>Naturally Boosts Your Energy and Mental Clarity   </h3>
                    <span><strong class="grn-txxt-cls">FEMALE FACTOR  </strong>was specifically designed to boost your energy without mid-day slumps, end-of-day crashes, or giving you the jitters. Instead, 
                        it works by restoring and protecting your testosterone. Nature's ultimate energy source.</span>
                </div>
            </div>
            <div class="row align-items-center">
                <!--   1-->
                <div class="col-md-6">
                    <div class="reclaim-txt">
                        <span>Improves Muscle Tone </span>
                        <p>
                            Nothing says I'm a vibrant, healthy woman who is in control of my life more than a tight,
                             toned, and healthy body. And 
                            <strong class="sto-heading">FEMALE  FACTOR </strong>delivers by rebooting your natural testosterone production and
                             blocking the negative metabolism slowing effects of cortisol.
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="reclaim-image">
                        <img src="images/Accelerates-Muscle-Growth%20.png" />
                    </div>
                </div>

                <!--  2-->
                <div class="col-md-6">
                    <div class="reclaim-image">
                        <img src="images/stamina-img.png" />

                    </div>
                </div>
                <div class="col-md-6">
                    <div class="reclaim-txt">
                        <span>Boosts Stamina   </span>
                        <p>
                            What good is boundless energy and a lean, toned body if you don't have the stamina and endurance to use it? 
                            <strong class="sto-heading">FEMALE  FACTOR  </strong>has you covered. Studies show that the ingredients in
                             <strong class="sto-heading">FEMALE  FACTOR  </strong>
                            boost your stamina and keeps you going strong all day long.
                        </p>
                    </div>
                </div>

                <!--  3-->
                <div class="col-md-6">
                    <div class="reclaim-txt">
                        <span>Restores Healthy Testosterone Levels </span>
                        <p>
                            First,<strong class="sto-heading"> FEMALE  FACTOR </strong>is NOT a testosterone booster. 
                            Instead, it was designed to help restore normal, healthy female testosterone production 
                            by blocking the negative effects of cortisol. In doing so, 
                             <strong class="sto-heading">FEMALE  FACTOR  </strong>ramps up your metabolism, resulting in faster and more sustainable fat loss, 
                            better muscle tone, abundant energy, an improved mood, and a stronger, more consistent sex drive.
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="reclaim-image">
                        <img src="images/testo-img.png" />
                    </div>
                </div>

                <!--  4-->
                <div class="col-md-6">
                    <div class="reclaim-image">
                        <img src="images/Estrogen-img.png" />
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="reclaim-txt">
                        <span>Eliminates Excess Cortisol Naturally </span>
                        <p>
                            Excess cortisol blocks your ability to make and use testosterone. 
                            <strong class="sto-heading">FEMALE  FACTOR </strong>goes to work to rid your 
                            body of excess cortisol so the body can effectively make and use its existing testosterone.  
                        </p>
                    </div>
                </div>

                <!-----------5----------->
                <div class="col-md-6">
                    <div class="reclaim-txt">
                        <span>Restores Bedroom Performance  </span>
                        <p>
                            Low sex drive is a huge problem for women with Low T and often affects relationships significantly. With 
                            <strong class="sto-heading">FEMALE  FACTOR</strong>, you can 
                            restore bedroom performance to satisfy your partner in the most intimate ways. 
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="reclaim-image">
                        <img src="images/144y_q60t1degnb8o2e8.jpg" />

                    </div>
                </div>

            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="grn-box-cls">
                        <p>
                            Make sure you also get  <strong class="sto-pink">MALE  FACTOR</strong> for even more satisfaction. He will thank you for it! I guarantee It! As men age, they have difficulty achieving erections and staying hard. 
                            <strong class="sto-pink">MALE FACTOR</strong> solves this!
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .mob-boxx .reclaim-boxx {
            border: solid 1px #cacaca;
            background-color: #fff;
            padding: 20px 0;
            border-radius: 10px;
            box-shadow: 0px 0px 45px #cacacab3;
            margin: 0 15px 35px 15px;
        }

        .mob-boxx .reclaim-image img {
            padding: 5px 20px;
        }

        @media only screen and (min-width: 320px) and (max-width: 940px) {
            .mob-boxx .grn-box-cls {
                width: 90%;
                margin-top: 0px;
                box-shadow: 0px 0px 45px #cacaca52;
                border-radius: 10px;
            }

            .mob-heading .title-area h2 {
                font-size: 26px;
                font-weight: 900;
                line-height: 40px;
                color: #262626;
                padding: 0 20px;
            }
        }
    </style>
    <section class="reclaim-sec mob-heading mobss">
        <div class="container">
            <div class="row">
                <div class="title-area text-center">
                    <h2>Reclaim Your Life, Your Youth, And Achieve Your Dream Body With  <strong class="grn-txxt">FEMALE  FACTOR</strong></h2>
                    <h3>Naturally Boosts Your Energy and Mental Clarity   </h3>
                    <span><strong class="grn-txxt-cls">FEMALE  FACTOR </strong>was specifically designed to boost your energy without mid-day slumps, end-of-day crashes, or giving you the jitters. Instead, it works by restoring and protecting your testosterone. Nature's ultimate energy source.</span>
                </div>
            </div>
            <div class="row align-items-center mob-boxx">
                <!-- Mobile Box  1-->
                <div class="col-md-12">
                    <div class="reclaim-boxx">
                        <div class="reclaim-image">
                            <img src="images/Accelerates-Muscle-Growth%20.png" />
                        </div>
                        <div class="reclaim-txt">
                            <span>Improves Muscle Tone  </span>
                            <p>
                                Nothing says I'm a vibrant, healthy woman who is in control of my life more than a tight, toned, and healthy body. And 
                            <strong class="sto-heading">FEMALE  FACTOR </strong>delivers by rebooting your natural testosterone production and
                             blocking the negative metabolism slowing effects of cortisol.
                            </p>
                        </div>

                    </div>
                </div>


                <!-- Mobile Box  2-->
                <div class="col-md-12">
                    <div class="reclaim-boxx">
                        <div class="reclaim-image">
                            <img src="images/stamina-img.png" />

                        </div>

                        <div class="reclaim-txt">
                            <span>Boosts Stamina </span>
                            <p>
                                What good is boundless energy and a lean, toned body if you don't have the stamina and endurance to use it? 
                            <strong class="sto-heading">FEMALE  FACTOR  </strong>has you covered. Studies show that the ingredients in
                             <strong class="sto-heading">FEMALE  FACTOR  </strong>
                                boost your stamina and keeps you going strong all day long.
                            </p>
                        </div>
                    </div>
                </div>
                <!--  3-->
                <div class="col-md-12">
                    <div class="reclaim-boxx">
                        <div class="reclaim-image">
                            <img src="images/testo-img.png" />
                        </div>
                        <div class="reclaim-txt">
                            <span>Restores and Boosts Testosterone Levels </span>
                            <p>
                                First,<strong class="sto-heading"> FEMALE  FACTOR </strong>is NOT a testosterone booster. 
                            Instead, it was designed to help restore normal, healthy female testosterone production 
                            by blocking the negative effects of cortisol. In doing so, 
                             <strong class="sto-heading">FEMALE  FACTOR  </strong>ramps up your metabolism, resulting in faster and more sustainable fat loss, 
                            better muscle tone, abundant energy, an improved mood, and a stronger, more consistent sex drive.
                            </p>
                        </div>
                    </div>

                </div>

                <!--  4-->
                <div class="col-md-12">
                    <div class="reclaim-boxx">
                        <div class="reclaim-image">
                            <img src="images/Estrogen-img.png" />
                        </div>

                        <div class="reclaim-txt">
                            <span>Eliminates Excess Estrogen Naturally </span>
                            <p>
                                Excess cortisol blocks your ability to make and use testosterone. 
                            <strong class="sto-heading">FEMALE  FACTOR </strong>goes to work to rid your 
                            body of excess cortisol so the body can effectively make and use its existing testosterone.  
                            </p>
                        </div>
                    </div>
                </div>

                <!-----------5----------->
                <div class="col-md-12">
                    <div class="reclaim-boxx">
                        <div class="reclaim-image">
                            <img src="images/144y_q60t1degnb8o2e8.jpg" />

                        </div>
                        <div class="reclaim-txt">
                            <span>Restores Bedroom Performance </span>
                            <p>
                                Low sex drive is a huge problem for women with Low T and often affects relationships significantly. With 
                            <strong class="sto-heading">FEMALE  FACTOR</strong>, you can 
                            restore bedroom performance to satisfy your partner in the most intimate ways. 
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="grn-box-cls">
                            <p>
                                Make sure you also get  <strong class="sto-pink">MALE  FACTOR</strong> for even more satisfaction. He will thank you for it! I guarantee It! As men age, they have difficulty achieving erections and staying hard. 
                            <strong class="sto-pink">MALE FACTOR</strong> solves this!
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!----------------// SECTION : 5--------------->

    <!---------------- SECTION : 6------------------->
    <section class="sec-7">
        <div class="container">
            <div class="row">
                <div class="title-area text-center">
                    <h2>Premium Ingredients Deliver  Premium Results</h2>
                    <h3>Each ingredient in <strong class="green-color-span">FEMALE  FACTOR </strong>was carefully selected for 
                        its research-backed ability to enhance the female metabolism:</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="five-natural-image">
                        <img src="images/MALE-FACTOR-Image.png" />
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="accordion accordion-cls " id="accordionExample">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    Fenugreek
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p class="one-txt">
                                        Research suggests that Fenugreek naturally boosts 
                                        testosterone by reducing the enzymes that convert testosterone into estrogen.
                                    </p>

                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    Tribulus Terrestris
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p class="one-txt">
                                        Unlike MOST of the ingredients, you'll find in many of the so-called 
                                        "testosterone boosting" supplements...
                                        Tribulus Terrestris really DOES work... and the research to back it up.
                                    </p>

                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    Ashwagandha
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p class="one-txt">
                                        Ashwagandha is by far the most proven of the adaptogenic plants. 
                                        And adaptogens are natural substances that help your body adapt to stress. 
                                        Research shows that increased stress hormones like cortisol can suppress testosterone production.
                                         Ashwagandha lowers cortisol.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingfour">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefour" aria-expanded="false" aria-controls="collapsefour">
                                    Panax Ginseng
                                </button>
                            </h2>
                            <div id="collapsefour" class="accordion-collapse collapse" aria-labelledby="headingfour" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p class="one-txt">
                                        Like Ashwagandha, Panax Ginseng is another adaptogenic herb that lowers
                                         cortisol. And it does it by nourishing your adrenal glands, which produce cortisol.
                                    </p>

                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingfive">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefive" aria-expanded="false" aria-controls="collapsefive">
                                    Cissus Quadrangularis
                                </button>
                            </h2>
                            <div id="collapsefive" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p class="one-txt">
                                        Studies have shown Cissus Quadrangularis to be extremely
                                         effective at boosting testosterone levels. But it also helps by improving the
                                         metabolism of fat. And that's important because studies show a direct correlation 
                                        between increased belly fat and cortisol levels. And  Cissus Quadrangularis is a
                                         natural cortisol inhibitor.
                                    </p>

                                </div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </section>
    <!----------------// SECTION 6: ----------------->

    <!---------------- SECTION : 7------------------->
    <section class="sec-8">
        <div class="container">
            <div class="row">
                <div class="title-area text-center">
                    <h2>Your Action Plan</h2>
                    <h3>Here's What Your Next 30 Days Look Like With<strong class="green-color-span"> FEMALE  FACTOR  </strong></h3>
                    <span>FOLLOW THE STEPS, SEE THE RESULTS</span>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="action-step">
                        <img src="https://svgshare.com/i/i3f.svg" />
                        <h4>Choose Your Package</h4>
                        <p>
                            Choose Our Monthly Convenience Subscription or One of Our Deeply Discounted Packages of 

                            <span class="green-spnn">FEMALE  FACTOR</span>
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="action-step">
                        <img src="https://svgshare.com/i/i5G.svg" />
                        <h4>Stay Consistent </h4>
                        <p>
                            Consistency truly is key with supplementation. Correcting real issues takes real time. Our 
                            <span class="green-spnn">FEMALE  FACTOR </span>
                            customers feel real results within the first 30 days and keep taking it every day to maintain those results.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="action-step">
                        <img src="https://svgshare.com/i/i4E.svg" />
                        <h4>Get Your Blood Pumping  </h4>
                        <p>
                            After going through a full 30 days with 
                            <span class="green-spnn">FEMALE FACTOR </span>,
                            you will begin to support a faster metabolism, better muscle tone, increased stamina, a surge of real energy, a better sex drive, and more restful sleep. - <strong>or your money back! </strong>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!---------------- //SECTION : 7----------------->

    <!---------------- SECTION : 8------------------->
    <div class="section6" id="table-section">
        <div class="container">
            <div class="row">
                <div class="title-area text-center">


                    <h2>Stock Up and Save Today To <strong class="green-txtt">Reclaim Your Body,<br />
                    </strong>

                        Your Mind, Your Energy, And
                        <strong class="green-txtt">Reignite Your Sex Drive!  </strong></h2>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 fistbottle">
                    <div class="price-box">
                        <div class="tb-name">
                            <h3>SAMPLER PACKAGE</h3>
                        </div>
                        <div class="boder-img">
                            <img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/Group_29.svg?v=1608205989" style="width: 100%;">
                            <div class="centered">
                                <p>1 Bottle</p>
                                <h3>30 DAY SUPPLY</h3>
                            </div>
                        </div>

                        <div class="bottle-img hh">
                            <img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/Bottle-1_fe.png?v=1608812554">
                        </div>
                        <div class="dsply">
                            <div class="yotpo bottomLine yotpo-small" data-appkey="RiL5vwxuvAE66lCEudsgI9HWzVOKXkCuZoqxkf3z" data-domain="liferenu.myshopify.com" data-product-id="4470252208174" data-product-models="4470252208174" data-name="Male Factor" data-url="https://store.liferenu.com/products/male-factor" data-image-url="//cdn.shopify.com/s/files/1/0013/0731/2174/products/SingleBottle2ndvarition_1_large.png%3Fv=1603195322" data-description="" data-bread-crumbs="male factor;MaleFactor;" style="text-align: center;" data-yotpo-element-id="3">
                                <div class="yotpo-display-wrapper" style="visibility: hidden;">
                                    <div class="standalone-bottomline" data-source="default" tabindex="-1">
                                        <div class="yotpo-bottomline pull-left  star-clickable" tabindex="0">
                                            <span class="yotpo-stars"><span class="yotpo-icon yotpo-icon-star rating-star pull-left"></span><span class="yotpo-icon yotpo-icon-star rating-star pull-left"></span><span class="yotpo-icon yotpo-icon-star rating-star pull-left"></span><span class="yotpo-icon yotpo-icon-star rating-star pull-left"></span><span class="yotpo-icon yotpo-icon-half-star rating-star pull-left"></span><span class="sr-only">4.7 star rating</span> </span><a href="javascript:void(0)" class="text-m" aria-label="129 reviews">129 Reviews</a>
                                            <div class="yotpo-clr"></div>
                                        </div>
                                        <div class="yotpo-clr"></div>
                                    </div>
                                    <div class="yotpo-clr"></div>
                                </div>
                            </div>
                        </div>
                        <div class="price-cut">
                            <h4>Regular Price:$89</h4>
                            <div class="cut-line"></div>
                            <h3>Sale Price:$49</h3>
                        </div>
                        <div class="price-each">
                            <h3>$49.00 EACH</h3>
                        </div>

                        <div class="free-shop clearfix">
                            <div class="left-free">
                                <div class="freeimg">
                                    <img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/icon-box-1.svg?v=1600077181">
                                </div>
                                <div class="free-text">
                                    <p>FREE Shipping (USA Only)</p>
                                </div>
                            </div>

                            <div class="right-day">
                                <div class="freeimg">
                                    <img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/Gurtantee.svg?v=1600078695">
                                </div>
                                <div class="free-text">
                                    <p>60 Day Money Back Guarantee</p>
                                </div>
                            </div>
                        </div>

                        <div class="add-btns clearfix">
                            <a href="#"><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span>Add to cart</a>
                        </div>
                        <div class="card-icons">
                            <img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/cc-box-1.svg?v=1600078809">
                        </div>
                    </div>
                </div>


                <div class="col-md-4 bestsller">
                    <div class="price-box">
                        <div class="tb-name">
                            <h3>BEST SELLER</h3>
                        </div>
                        <div class="boder-img">
                            <img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/Group_30.svg?v=1608205990" style="width: 100%;">
                            <div class="centered">
                                <p>6 Bottle</p>
                                <h3>6 MONTH SUPPLY</h3>
                            </div>
                        </div>

                        <div class="bottle-img">
                            <img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/Bottle-3fema.png?v=1608812820s">
                        </div>
                        <div class="dsply">
                            <div class="yotpo bottomLine yotpo-small" data-appkey="RiL5vwxuvAE66lCEudsgI9HWzVOKXkCuZoqxkf3z" data-domain="liferenu.myshopify.com" data-product-id="4470252208174" data-product-models="4470252208174" data-name="Male Factor" data-url="https://store.liferenu.com/products/male-factor" data-image-url="//cdn.shopify.com/s/files/1/0013/0731/2174/products/SingleBottle2ndvarition_1_large.png%3Fv=1603195322" data-description="" data-bread-crumbs="male factor;MaleFactor;" style="text-align: center;" data-yotpo-element-id="4">
                                <div class="yotpo-display-wrapper" style="visibility: hidden;">
                                    <div class="standalone-bottomline" data-source="default" tabindex="-1">
                                        <div class="yotpo-bottomline pull-left  star-clickable" tabindex="0">
                                            <span class="yotpo-stars"><span class="yotpo-icon yotpo-icon-star rating-star pull-left"></span><span class="yotpo-icon yotpo-icon-star rating-star pull-left"></span><span class="yotpo-icon yotpo-icon-star rating-star pull-left"></span><span class="yotpo-icon yotpo-icon-star rating-star pull-left"></span><span class="yotpo-icon yotpo-icon-half-star rating-star pull-left"></span><span class="sr-only">4.7 star rating</span> </span><a href="javascript:void(0)" class="text-m" aria-label="129 reviews">129 Reviews</a>
                                            <div class="yotpo-clr"></div>
                                        </div>
                                        <div class="yotpo-clr"></div>
                                    </div>
                                    <div class="yotpo-clr"></div>
                                </div>
                            </div>
                        </div>
                        <div class="price-cut">
                            <h4>Regular Price:$534</h4>
                            <div class="cut-line"></div>
                            <h3>Sale Price:$174</h3>
                        </div>
                        <div class="price-each">
                            <h3>$29 PER BOTTLE</h3>
                        </div>

                        <div class="free-shop clearfix">
                            <div class="left-free">
                                <div class="freeimg">
                                    <img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/icon-box-1.svg?v=1600077181">
                                </div>
                                <div class="free-text">
                                    <p>FREE Shipping (USA Only)</p>
                                </div>
                            </div>

                            <div class="right-day">
                                <div class="freeimg">
                                    <img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/Gurtantee.svg?v=1600078695">
                                </div>
                                <div class="free-text">
                                    <p>60 Day Money Back Guarantee</p>
                                </div>
                            </div>
                        </div>

                        <div class="add-btns clearfix">
                            <a href="#"><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span>Add to cart</a>
                        </div>
                        <div class="card-icons">
                            <img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/cc-box-1.svg?v=1600078809">
                        </div>
                    </div>
                </div>


                <div class="col-md-4 fistbottle">
                    <div class="price-box">
                        <div class="tb-name">
                            <h3>MOST POPULAR</h3>
                        </div>
                        <div class="boder-img">
                            <img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/Group_29.svg?v=1608205989" style="width: 100%;">
                            <div class="centered">
                                <p>3 Bottle</p>
                                <h3>90 DAY SUPPLY</h3>
                            </div>
                        </div>

                        <div class="bottle-img">
                            <img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/Bottle-2fema.png?v=1608812795">
                        </div>
                        <div class="dsply">
                            <div class="yotpo bottomLine yotpo-small" data-appkey="RiL5vwxuvAE66lCEudsgI9HWzVOKXkCuZoqxkf3z" data-domain="liferenu.myshopify.com" data-product-id="4470252208174" data-product-models="4470252208174" data-name="Male Factor" data-url="https://store.liferenu.com/products/male-factor" data-image-url="//cdn.shopify.com/s/files/1/0013/0731/2174/products/SingleBottle2ndvarition_1_large.png%3Fv=1603195322" data-description="" data-bread-crumbs="male factor;MaleFactor;" style="text-align: center;" data-yotpo-element-id="5">
                                <div class="yotpo-display-wrapper" style="visibility: hidden;">
                                    <div class="standalone-bottomline" data-source="default" tabindex="-1">
                                        <div class="yotpo-bottomline pull-left  star-clickable" tabindex="0">
                                            <span class="yotpo-stars"><span class="yotpo-icon yotpo-icon-star rating-star pull-left"></span><span class="yotpo-icon yotpo-icon-star rating-star pull-left"></span><span class="yotpo-icon yotpo-icon-star rating-star pull-left"></span><span class="yotpo-icon yotpo-icon-star rating-star pull-left"></span><span class="yotpo-icon yotpo-icon-half-star rating-star pull-left"></span><span class="sr-only">4.7 star rating</span> </span><a href="javascript:void(0)" class="text-m" aria-label="129 reviews">129 Reviews</a>
                                            <div class="yotpo-clr"></div>
                                        </div>
                                        <div class="yotpo-clr"></div>
                                    </div>
                                    <div class="yotpo-clr"></div>
                                </div>
                            </div>
                        </div>
                        <div class="price-cut">
                            <h4>Regular Price:$267</h4>
                            <div class="cut-line"></div>
                            <h3>Sale Price:$117</h3>
                        </div>
                        <div class="price-each">
                            <h3>$39 PER BOTTLE</h3>
                        </div>

                        <div class="free-shop clearfix">
                            <div class="left-free">
                                <div class="freeimg">
                                    <img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/icon-box-1.svg?v=1600077181">
                                </div>
                                <div class="free-text">
                                    <p>FREE Shipping (USA Only)</p>
                                </div>
                            </div>

                            <div class="right-day">
                                <div class="freeimg">
                                    <img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/Gurtantee.svg?v=1600078695">
                                </div>
                                <div class="free-text">
                                    <p>60 Day Money Back Guarantee</p>
                                </div>
                            </div>
                        </div>

                        <div class="add-btns clearfix">
                            <a href="#"><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span>Add to cart</a>
                        </div>
                        <div class="card-icons">
                            <img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/cc-box-1.svg?v=1600078809">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!---------------- //SECTION : 8----------------->

    <!---------------- SECTION : 9------------------->
    <section class="money-sec">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="money-back-image">
                        <img src="images/money-back-60.png" />
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="money-text">
                        <h3>100% Satisfaction Guaranteed!</h3>
                        <p>
                            At LIFERENU, we don't just promise, we guarantee you that  <strong class="grn-color">FEMALE  FACTOR </strong>

                            is a natural supplement with safe, clinically-dosed nutrients precisely formulated from a quality ingredient database with independent and peer-reviewed studies proving their effectiveness. Due to this, we are quite confident 
                             <strong class="grn-color">FEMALE FACTOR </strong>
                            will help you, but if for absolutely any reason you wish to return it within 60 days, just give us a call or send us an email and we will not only refund your order in full, but we will also give you continued advice and support on what other options may help you achieve the benefits you are looking for. At the end of the day, we only want your money if you are happy with the experience you paid for.
                        </p>
                        <p>
                            DC and Sarah Fawcett<br />
                            Founders, LIFERENU
                        </p>
                    </div>
                </div>
            </div>
            <div class="row align-items-center mt-5">
                <div class="col-md-6">
                    <div class="money-text">
                        <h3>No Compromises In Any Way, Ever.</h3>
                        <p>
                            You'll find no harmful chemicals, artificial colors, artificial flavors and sweeteners, preservatives, or added sugar in any of our products.
                        </p>

                        <p>
                            You also won't find any herbicides, pesticides, wheat,
                             gluten, corn, lactose, sucrose, dextrose, egg, or peanuts either.
                        </p>

                        <p>In other words,<strong class="grn-color"> FEMALE  FACTOR </strong>is suitable for helping every woman on Earth.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="money-back-image">
                        <img src="images/nocompromises-icons-01%201.png" />

                    </div>
                </div>

            </div>
        </div>
    </section>
    <!---------------- //SECTION : 9----------------->

    <!---------------- SECTION : 10------------------->
    <section class="faqs-sec">
        <div class="container">
            <div class="row">
                <div class="title-area text-center">
                    <h2>Frequently Asked Questions</h2>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-12">
                    <div class="container">
                        <div class="accordion-container">
                            <div class="set">
                                <a href="javascript:void(0)">1. How does Female Factor Work?
                                    <i class="fa fa-plus"></i>
                                </a>
                                <div class="content">
                                    <p>
                                        Female factor works to restore balance by lowering cortisol and supporting healthy female testosterone production. High cortisol squashes your ability to make and use testosterone. 
                                        Female Factor destroys high cortisol and allows your natural female testosterone to actually do its job.
                                    </p>
                                </div>
                            </div>
                            <div class="set">
                                <a href="javascript:void(0)">2. Why do women need testosterone, isn't that a male hormone?

                                    <i class="fa fa-plus"></i>
                                </a>
                                <div class="content">
                                    <p>
                                        Healthy, vibrant women NEED testosterone. And while it's true 
                                        that testosterone is the hormone that makes a man a man, it's critical 
                                        for women too. And if you're 30 or older, low testosterone levels could be the hidden reason 
                                        you can't lose weight. Healthy female testosterone production also plays a role in your energy levels,
                                         the quality of your sleep, your overall metabolism, and of course, your sex drive.
                                    </p>
                                </div>
                            </div>
                            <div class="set">
                                <a href="javascript:void(0)">3. What are the terms of the guarantee again?
                                    <i class="fa fa-plus"></i>
                                </a>
                                <div class="content">
                                    <p>
                                        Glad you asked. Female Factor comes with a 60 Day, 100% Money Back Guarantee.
                                         That means if you change your mind about this investment for any reason whatsoever... Contact our 
                                        customer support team, and you'll get an instant refund. That being said, our refund rates tend to be
                                         extremely low... Because we only
                                         provide high-quality supplement formulations that are backed by cutting-edge scientific studies.
                                    </p>
                                </div>
                            </div>
                            <div class="set">
                                <a href="javascript:void(0)">4. What else can you tell me about Female Factor?
                                    <i class="fa fa-plus"></i>
                                </a>
                                <div class="content">
                                    <p>
                                        Well, for one thing... Female Factor is manufactured right here in the United States,
                                         in an FDA-compliant facility. This means your investment in our product supports American
                                         jobs and the American economy. Also, each batch of Female Factor is independently
                                         tested by a certified, third-party laboratory. This ensures safety and quality 
                                        and confirms that what's on our label is actually inside each capsule. 
                                    </p>
                                </div>
                            </div>

                            <div class="set">
                                <a href="javascript:void(0)">5. How long will Female Factor be available?
                                    <i class="fa fa-plus"></i>
                                </a>
                                <div class="content">
                                    <p>
                                        Our goal is certainly to keep Female Factor available forever. Especially
                                         because we believe it can bring such powerful, life-changing results to so many people. 
                                        That being said... Because the ingredients inside come from all over the world... And the
                                         patented ingredients we use are in very high demand...There are frequently times when 
                                        supply may be unavailable. Then it means we have to wait up to 3 months for more. 
                                        That's why I do urge you to go ahead and place your order today. 
                                        Because if there are currently supplies in stock, you should go ahead and take us up on
                                         that risk-free order right away.
                                    </p>
                                </div>
                            </div>

                            <div class="set">
                                <a href="javascript:void(0)">6. How do I get Female Factor?
                                    <i class="fa fa-plus"></i>
                                </a>
                                <div class="content">
                                    <p>
                                        All you need to do is place your order from this page today. To do that, 
                                        just move your mouse over one of the three packages see above. 
                                        Then click on whichever of the packages is best for you. 
                                        Once you've done that, you'll then be taken to our secure order page,
                                         where you'll enter your order details. And as soon as you've entered your 
                                        order, we'll begin the process of shipping out Female Factor.
                                         Shipping takes about 3-5 business days. 
                                        And you'll also get a receipt email containing your order summary as soon as your order is complete.
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!---------------- //SECTION : 10----------------->




   


		<div id="offer-div" style="display:none" class="desktop-tables new">
			<div class="table-section">
				<div class="container">
					<div class="row">
						<div class="col-sm-4 fistbottle">
							<div class="price-box">
								<div class="tb-name">
									<h3>SAMPLER PACKAGE</h3>
								</div>
								<div class="boder-img">
									<img src="https://funnels.liferenu.com/images/pmbox_1.svg" style="width:100%;">
									<div class="centered">
										<p>1 Bottle</p>
										<h3>30 DAY SUPPLY</h3>
									</div>
								</div>

								<div class="bottle-img">
                                                                <!---<img class="btlpm1" src="/images/Single_Bottle_pm.png">--->
                                                                 <img class="btlpm1" src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/Single_bottle_131d0756-566b-4ba2-b87e-27e40aa9ca5c.png?v=1607087487">

									<div class="top-left">
										<img src="/images/gsave40.svg">
									</div>
								</div>
								<div class="price-cut">
									<h4>Regular Price:$89</h4>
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
									<a href="javascript:;"  onclick="addItemredirect('jsondata6',  '<?= urlencode($utmvar)?>'); openModal('vsl_optin_ns.php')"><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart ></a>
			                                                        </div>
							
										
								<div class="card-icons">
									<img src="https://funnels.liferenu.com/images/cc-box-1.svg">
								</div>
							</div>
						</div>


						<div class="col-sm-4 bestsller">
							<div class="price-box">
								<div class="tb-name">
									<h3>BEST SELLER</h3>
								</div>
								<div class="boder-img">
									<img src="https://funnels.liferenu.com/images/pmbox_2.svg" style="width:100%;">
									<div class="centered">
										<p>6 Bottle</p>
										<h3>6 MONTH SUPPLY</h3>
									</div>
								</div>

								<div class="bottle-img">
									<!-----<img class="btlpm6" src="/images/6_Bottle_ignite_pm.png">------>
									<img class="btlpm6" src="https://images.clickfunnels.com/0c/0d8c1476fd46cbb10352f48167b878/6-male-bottle-.png">
									<div class="top-left">
										<img src="/images/gsave360.svg">
									</div>
								</div>
								<div class="price-cut">
									<h4>Regular Price:$534</h4>
									<div class="cut-line"></div>
									<h3>Sale Price:$174.00</h3>
								</div>
								<div class="price-each">
									<h3>$29.00 PER BOTTLE</h3>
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
									<a href="javascript:;"  onclick="addItemredirect('jsondata6',  '<?= urlencode($utmvar)?>'); openModal('vsl_optin_ns.php')"><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart ></a>
			</div>

								<div class="card-icons">
									<img src="https://funnels.liferenu.com/images/cc-box-1.svg">
								</div>
							</div>
						</div>


						<div class="col-sm-4 fistbottle">
							<div class="price-box">
								<div class="tb-name">
									<h3>MOST POPULAR</h3>
								</div>
								<div class="boder-img">
									<img src="https://funnels.liferenu.com/images/pmbox_3.svg" style="width:100%;">
									<div class="centered">
										<p>3 Bottle</p>
										<h3>90 DAY SUPPLY</h3>
									</div>
								</div>

								<div class="bottle-img">
									<!-----<img class="btlpm3" src="/images/3_Bottles_pm.png">----->
                                                                        <img class="btlpm3" src="https://images.clickfunnels.com/c8/01636b469e4a6bbc7f70091753b97d/3-male-Bottles-2nd-variation.png">

									<div class="top-left">
										<img src="/images/gsave150.svg">
									</div>
								</div>
								<div class="price-cut">
									<h4>Regular Price:$267</h4>
									<div class="cut-line"></div>
									<h3>Sale Price:$117.00</h3>
								</div>
								<div class="price-each">
									<h3>$39.00 PER BOTTLE</h3>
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
									<a href="javascript:;"  onclick="addItemredirect('jsondata3',  '<?= urlencode($utmvar)?>'); openModal('vsl_optin_ns.php')"><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart ></a>
			</div>
								<div class="card-icons">
									<img src="https://funnels.liferenu.com/images/cc-box-1.svg">
								</div>
							</div>
						</div>

					</div>
				</div>
			</div>
		</div>


		<div id="offer-div2" style="display:none" class="mobile-tables">
			<div class="table-section">
				<div class="container">
					<div class="row">

						<div class="col-sm-4 bestsller">
							<div class="price-box">
								<div class="tb-name">
									<h3>BEST SELLER</h3>
								</div>
								<div class="boder-img">
									<img src="https://funnels.liferenu.com/images/pmbox_2.svg" style="width:100%;">
									<div class="centered">
										<p>6 Bottle</p>
										<h3>6 MONTH SUPPLY</h3>
									</div>
								</div>

								<div class="bottle-img">
								<!---<img class="btlpm6" src="/images/6_Bottle_ignite_pm.png">-->
			                                 	<img class="btlpm6" src="https://images.clickfunnels.com/0c/0d8c1476fd46cbb10352f48167b878/6-male-bottle-.png">

									<div class="top-left">
										<img src="/images/gsave360.svg">
									</div>
								</div>
								<div class="price-cut">
									<h4>Regular Price:$534</h4>
									<div class="cut-line"></div>
									<h3>Sale Price:$174.00</h3>
								</div>
								<div class="price-each">
									<h3>$29.00 PER BOTTLE</h3>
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
									<a href="javascript:;"  onclick="addItemredirect('jsondata6',  '<?= urlencode($utmvar)?>'); openModal('vsl_optin_ns.php')"><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart ></a>
			</div>
										
								<div class="card-icons">
									<img src="https://funnels.liferenu.com/images/cc-box-1.svg">
								</div>
							</div>
						</div>


						<div class="col-sm-4 fistbottle">
							<div class="price-box">
								<div class="tb-name">
									<h3>MOST POPULAR</h3>
								</div>
								<div class="boder-img">
									<img src="https://funnels.liferenu.com/images/pmbox_3.svg" style="width:100%;">
									<div class="centered">
										<p>3 Bottle</p>
										<h3>90 DAY SUPPLY</h3>
									</div>
								</div>

								<div class="bottle-img">
<!-- 									<img class="btlpm3" src="/images/3_Bottles_pm.png"> -->
									<img class="btlpm3" src="https://images.clickfunnels.com/c8/01636b469e4a6bbc7f70091753b97d/3-male-Bottles-2nd-variation.png">
									<div class="top-left">
										<img src="/images/gsave150.svg">
									</div>
								</div>
								<div class="price-cut">
									<h4>Regular Price:$267</h4>
									<div class="cut-line"></div>
									<h3>Sale Price:$117.00</h3>
								</div>
								<div class="price-each">
									<h3>$39.00 PER BOTTLE</h3>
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
									<a href="javascript:;"  onclick="addItemredirect('jsondata3',  '<?= urlencode($utmvar)?>'); openModal('vsl_optin_ns.php')"><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart ></a>
			</div>
								<div class="card-icons">
									<img src="https://funnels.liferenu.com/images/cc-box-1.svg">
								</div>
							</div>
						</div>

						<div class="col-sm-4 fistbottle">
							<div class="price-box">
								<div class="tb-name">
									<h3>SAMPLER PACKAGE</h3>
								</div>
								<div class="boder-img">
									<img src="https://funnels.liferenu.com/images/pmbox_1.svg" style="width:100%;">
									<div class="centered">
										<p>1 Bottle</p>
										<h3>30 DAY SUPPLY</h3>
									</div>
								</div>

								<div class="bottle-img">
<!-- 									<img class="btlpm1" src="https://funnels.liferenu.com/images/Single_Bottle_pm.png"> -->
	                                                                <img class="btlpm1" src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/Single_bottle_131d0756-566b-4ba2-b87e-27e40aa9ca5c.png?v=1607087487">

									<div class="top-left">
										<img src="/images/gsave40.svg">
									</div>
								</div>
								<div class="price-cut">
									<h4>Regular Price:$89</h4>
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
								<!--img class="d-block mx-auto" style="cursor:pointer; width: 100%; max-width:437px" onclick="addItemredirect('jsondata1',  '1'); openModal('vsl_optin_ns.php')" src="/images/subscribe-now-gold-1.png"-->

								<div class="add-btns clearfix">
									<a href="javascript:;"  onclick="addItemredirect('jsondata1',  '<?= urlencode($utmvar)?>'); openModal('vsl_optin_ns.php')"><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart ></a>
			</div>
								<div class="card-icons">
									<img src="https://funnels.liferenu.com/images/cc-box-1.svg">
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
</div>
<div class="reviews-widget"> 
<div class="container">

<h2>Here's What People Just Like<br>You Have To Say About MALE FACTOR </h2>                               

<script type="text/javascript">
(function e() {
var e = document.createElement("script");
e.type = "text/javascript", e.async = !0, e.src = "//staticw2.yotpo.com/RiL5vwxuvAE66lCEudsgI9HWzVOKXkCuZoqxkf3z/widget.js";
var t = document.getElementsByTagName("script")[0];
t.parentNode.insertBefore(e, t)
})();

</script>
<!--<div id='yotpo-testimonials-custom-tab'></div>-->

<div class="yotpo yotpo-main-widget" data-product-id="4470252208174" data-price="Product Price" data-currency="Price Currency" data-name="Product Title" data-url="The url of your product page" data-image-url="The product image url">

</div>
</div>
		<footer>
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
	<div class="modal fade" id="ouibounce-modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-body">
        Place your marketing message here!
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-dismiss="modal">No thanks</button>
      </div>
    </div>
  </div>
</div>

 <script>
			var TIME_TO_SHOW_THINGS = 2590; // in seconds
			var HIDDEN_CONTENT_ID = 'offer-div';
			var HIDDEN_CONTENT_ID2 = 'headeer';
			var HIDDEN_CONTENT_ID3 = 'mny';
			var EMBED_CODE_ID = 'vidalytics_embed_y_ne5R3rK0QVYSIr';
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
                            document.getElementById(HIDDEN_CONTENT_ID2).style.display = 'block';
							 document.getElementById(HIDDEN_CONTENT_ID3).style.display = 'block';
			}
		</script>


 <script>
			var TIME_TO_SHOW_THINGS1 = 2590; // in seconds
          var HIDDEN_CONTENT_ID1 = 'offer-div2';
		  	var HIDDEN_CONTENT_ID4 = 'headeer';
			var HIDDEN_CONTENT_ID5= 'mny';
			var EMBED_CODE_ID1 = '2vl4kaExmy3IoTo8';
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
							 document.getElementById(HIDDEN_CONTENT_ID4).style.display = 'block';
							  document.getElementById(HIDDEN_CONTENT_ID5).style.display = 'block';
			}
		</script>
 <script>
	 $(document).ready(function() {
  // Add minus icon for collapse element which is open by default
  $(".collapse.in").each(function() {
    $(this)
      .siblings(".panel-heading")
      .find(".glyphicon")
      .addClass("rotate");
  });

  // Toggle plus minus icon on show hide of collapse element
  $(".collapse")
    .on("show.bs.collapse", function() {
      $(this)
        .parent()
        .find(".glyphicon")
        .addClass("rotate");
    })
    .on("hide.bs.collapse", function() {
      $(this)
        .parent()
        .find(".glyphicon")
        .removeClass("rotate");
    });
});
</script>

</div>
