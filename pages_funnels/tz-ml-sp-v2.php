   <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="/css/dcfunnel.css">

<?php
    /*Clear Cart*/
    unset($_SESSION['cart']);
    unset($_SESSION['cartcount']);


    $productnames3=array('THYROZINE 3 Bottles ');
$sku3=array('THYROZINE');
$price3=array(39.00);
$qty3=array(3);
$shipping3=array(0);
$subscription3=array(0);
$monthly3=array(117);
$ProdImg3 ='https://funnels.liferenu.com/images/3-Bottles.png';

    $productnames6=array('THYROZINE 6 Bottles');
$sku6=array('THYROZINE');
$price6=array(29.00);
$qty6=array(6);
$shipping6=array(0);
$subscription6=array(0);
$monthly6=array(117);
$ProdImg6 = 'https://funnels.liferenu.com/images/6-Bottles.png';

$productnames1=array('THYROZINE 1 Bottles');
$sku1=array('THYROZINE');
$price1=array(49);
$qty1=array(1);
$shipping1=array(0);
$subscription1=array(0);
$monthly1=array(49);
$ProdImg6 = 'https://funnels.liferenu.com/images/1-Bottle.png';
$_SESSION['secureUrl'] = 'https://secure.liferenu.com/tz-co-ml-v2';
$uturl = $_SERVER['REQUEST_URI'];

$utmvarurl = substr($uturl, strrpos($uturl, '?' )+1)."\n";


if(strpos($uturl, '?') !== false){
 $utmvar = $utmvarurl;
} else{
    $utmvar = '1';
}

    require_once(ROOT . '/includes/page_template_parts/multi-json-order-logic-front.php');
    ?>
<style>
/* ==================================================
section2 Styling
================================================== */ 
.exposedbgs {
    position: relative;
    background-image: url(/images/lead-2-bg.png);
    background-size: cover;
    padding: 56px 0 35px;
    color: #fff;
    width: 100%;
    background-repeat: no-repeat;
}       
.optimaizationd-left img {
    width: 85%;
    margin-top: 20px;
}
.optimaizationd-left {
	background-image: url(/images/How-Much-Water-Should-You-Drink-Per-Day_-1.png);
    background-size: cover;
    padding: 100px 20px 0px;
}
.energy-list ul li h3 {
    font-size: 36px;
    color: #000000;
    line-height: 40px;
}

.energy-list ul li p {
    font-size: 17px;
    color: #000000;
    line-height: 23px;
}

.optim-head h3 {
    font-size: 40px;
    color: #000000;
    line-height: 50px;
    text-align: center;
}

.gibing-head h2 {
    font-size: 55px;
    color: #000000;
    line-height: 60px;
    text-align: center;
    font-weight: 700;
    letter-spacing: 0;
}

.optimization-text p {
    font-size: 20px;
    color: #000000;
    line-height: 30px;
    text-align: center;
}
.dsply2 .write-review-btn-hidden {
    color: #fff !important;
}
.dsply2 {
    color: #fff !important;
    margin-top: 10px;
}
.box-over {
    background: #5cae278c;
    padding: 30px 40px;
    display: inline-block;
    margin: 60px 0 0;
}
.eg2 h4 {
    color: #000;
    font-size: 18px;
    line-height: 22px;
    text-transform: uppercase;
}
.box-over button {
    border: none;
    clear: both;
    float: left;
    margin-top: 15px;
    background: #fff;
    color: #5cae27;
    font-weight: bold;
    padding: 5px 25px;
    border-radius: 5px;
}
.box-over h3 {
    font-size: 18px;
    font-weight: 100;
    line-height: 25px;
}
.optimaizationd-right h3 {
    color: #000;
    font-size: 28px;
	line-height: 40px;
}
.optimaizationd-right h3 span {
    background: #5cae27;
    color: #fff;
    font-weight: 600;
    border-radius: 3px;
    padding: 0 8px 3px;
}
.energy-list ul {
    padding-left: 0;
}
.energy-list ul li {
    list-style: none;
	margin-top: 25px;
}
.energy-list ul li {
    list-style: none;
    margin-top: 25px;
}


</style>
   
   
   
    <header>
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <div class="logo">
                        <img src="/css/logo.png">
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="need-help">
                        <h3><span><i class="fa fa-question-circle" aria-hidden="true"></i></span> Need Any Help?</h3>
                        <p>help@liferenu.com</p>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero -->

    <div class="section2 exposedbgs">
        <div class="container">
            <div class="row">
                <div class="optimaizationd-section">                   

                    <div class="optimtion-inner clearfix">
                        <div class="col-sm-5">
                            <div class="optimaizationd-left">
								<div class="box-over">
									<h3>Over time, high concentrations of these chemicals build up in our systems and can lead to a wide variety of problems including things like</h3>
									<button>Weight gain</button>
									<button>Mood swings</button>
									<button>Joint aches and pains</button>
									<button>And trouble sleeping</button>
								</div>
                            </div>
                        </div>
                        <div class="col-sm-7">
                            <div class="optimaizationd-right">
								<h3>Let’s face it, we’re exposed to an alarming amount of <span>toxins on a daily basis.</span></h3>
                                <div class="energy-list">
                                    <ul>
                                        <li class="eg1">
                                            <p>From the air we breathe to the water we drink... </p>
                                        </li>
                                        <li class="eg1">                                          
                                            <p>Our bodies are constantly absorbing an outrageous amount of chemicals.</p>
                                        </li>
                                        <li class="eg1">                                           
                                            <p>And while many of us try to live as pure a life as possible, sneaky sources of dangerous metals, toxins and chemicals are everywhere…</p>
                                        </li>
										<li class="eg1">
                                            <p>They do this by disrupting our hormones as well as the glands that produce them. And while every gland is at risk from these toxins.</p>
                                        </li>
										<li class="eg1">
                                            <p>Your thyroid gland and your thyroid hormones are probably MOST affected. </p>
                                        </li>
										<li class="eg1">
                                            <p>Try as you may, there’s just no getting around the obscene amounts of toxins your thyroid gland is exposed to daily. And to make matters worse.</p>
                                        </li>
										<li class="eg2">                                          
                                            <h4>These chemicals can be found in many items inside our own homes…</h4>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Hero -->


    <div class="section1">
        <div class="container">
            <div class="row">
                <div class="guess-section">
                    <div class="dch-black">
                        <h3>Can you guess which one of these seven household items is wreaking havoc on your thyroid? </h3>
                    </div>
                    <div class="guessimg">
                        <img src="/css/box_house.png">
                    </div>
                    <div class="tsl-text">
                        <p>Is it your toothbrush, shampoo, body wash, cooking spray, cell phone, aftershave or your couch...which one?</p>

                        <p>I'll give you the answer in just a few minutes and it WILL shock you. <span class="emoji"><img src="/css/emojismils.svg"></span></p>

                        <p>Plus, I'll also be revealing three additional thyroid killing household items.</p>

                        <p>Common everyday items you probably have in your home right now, without a second thought as to how they may be damaging your thyroid gland and blocking your most important fat-burning hormones.</p>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="section2 hero1">
        <div class="container">
            <div class="row">
                <div class="col-sm-5">

                </div>
                <div class="col-sm-7">
                    <div class="first-came">
                        <div class="tsl-heading1">
                            <h4>When I first came across these<br> thyroid killers...</h4>
                        </div>
                        <div class="tsl-headingss">
                            <h4>I was shocked to say the least</h4>
                        </div>
                        <div class="fitnss">
                            <p>As a fitness expert, trainer, and physique competitor, even I was blown <br>away by this news. </p>
                        </div>
                        <div class="tsl-text1">
                            <p>That many of the seemingly normal items we have in our homes…Are actually destroying our metabolism.Filled with thyroid damaging toxins snuck inside them without us ever knowing.</p>
                            <p>So if you’re endlessly struggling with:</p>
                        </div>
                        <div class="fitnes-list">
                            <ul>
                                <li>
                                    <sapn class="crass"><img src="/css/iconcross.svg"></sapn> Extra pounds that just won’t budge…
                                </li>
                                <li>
                                    <sapn class="crass"><img src="/css/iconcross.svg"></sapn> OLike weight gain…
                                </li>
                                <li>
                                    <sapn class="crass"><img src="/css/iconcross.svg"></sapn> Or if you have aches in your body, your joints and your muscles
                                </li>
                                <li>
                                    <sapn class="crass"><img src="/css/iconcross.svg"></sapn> If you feel run down and don’t know why…
                                </li>
                                <li>
                                    <sapn class="crass"><img src="/css/iconcross.svg"></sapn> If your energy levels sag and drag…
                                </li>
                                <li>
                                    <sapn class="crass"><img src="/css/iconcross.svg"></sapn> And your sex drive is on life-support.
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6"></div>
            </div>
        </div>
    </div>

    <div class="section3">
        <div class="container">
            <div class="row">
                <div class="probaly-section">
                    <h3>Then it’s probably your thyroid gland.</h3>
                </div>
                <div class="probly-part">
                    <div class="col-sm-8">
                        <div class="tsl-text">
                            <p>And by reading this free letter today, while it’s still available, <b>we can help you get back to feeling good again by using just a few simple foods proven to detoxify, revive and reinvigorate your failing thyroid gland.</b></p>

                            <p>Now before I share what I consider the most surprising thyroid crushing household item with you, along with the three additional items that mess with your thyroid hormones, there’s something else I need to tell you.</p>

                            <p><b>It has to do with your thyroid gland, weight loss, and your overall health and vitality.</b></p>

                            <p>You see, there are several different thyroid hormones in your body. There’s <b>T3, T4, and a few others.</b></p>

                            <p>However, there’s one, in particular, that seems to be MOST sensitive to these household toxins. In fact, this particular hormone, one you’ve probably never heard of…Is the weight-loss hormone your body needs most.</p>

                        </div>
                    </div>

                    <div class="col-sm-4">
                        <div class="probly-img">
                            <img src="/css/common_thyroid.png">
                            <div class="nobady">
                                <p>Nobady should have to suffer<br> through this..</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section4">
        <div class="tell-you">
            <h3>I’ll tell you what it is and how it works in just a moment.</h3>
        </div>
        <div class="container">
            <div class="row">

                <div class="col-sm-5">
                    <div class="serch-fawcett">
                        <img src="/css/dc_labs.png">
                    </div>

                </div>
                <div class="col-sm-7">
                    <div class="sarch-faw">
                        <h5>Hi I’m DC Fawcett,</h5>
                        <div class="tsl-text">
                            <p>And not only am I a complete and total health and fitness nut…I’m also a certified personal trainer and nutritionist…a husband, the proud father of 2 awesome kids and 2 goofy and loving boxers…</p>

                            <p>And I’m over 40. But guess what?</p>

                            <p>I’m also in the best shape of my life!</p>

                            <p>In fact, I’m now competing and winning physique competitions.But you don’t need to be a fitness competitor to get healthy and fit.</p>

                            <p>Through this experience I discovered that men are capable of achieving all of their fitness goals no matter what they are or how old they are.</p>

                            <p>That’s why I’m so determined to help men just like you achieve their best body ever…Without having to give up their favorite foods or spending hours in the gym. </p>

                            <p>Men come to me every day looking for advice on how to improve their health, get their weight under control, increase their energy and just plain feel better…</p>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <div class="section5">
        <div class="container">
            <div class="row">
                <div class="stared-life">
                    <div class="tsl-center">
                        <p><b>And while I love to help men in person, I always knew there was so much more I could do…</b></p>
                    </div>
                    <div class="so-life">
                        <h5>So my wife Sarah and I started LIFE RENU.</h5>
                    </div>
                    <div class="tsl-center">
                        <p> <b>LIFE RENU</b> allows us to make a much bigger impact and on a much bigger scale.</p>

                        <p>It’s a way for us to share what really works in real life and not just what the Medical Doctors, Drug Companies and Food Manufacturers want you to believe.</p>

                        <p>If they had it their way, they’d have you taking prescriptions and eating foods laced with chemicals and additives for the rest of your life.</p>

                        <p>Not on my watch.</p>

                        <p>I’m here to tell you…there are safer and far more effective natural ways to reach your goals. </p>


                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section6 hero2">
        <div class="container">
            <div class="row">

                <div class="rebooting clearfix">
                    <div class="losing-head">
                        <h5>So, if losing excess belly fat, adding muscle and getting lean is high on your priority list. </h5>
                    </div>
                    <div class="rebooting-text">
                        <p> If rebooting your metabolism, having a more consistent, more effortless, and overall a more enjoyable weight loss experience than you’ve ever had before sounds good to you...If an abundance of healthy and usable energy pulsing through your veins seems like a dream come true…</p>

                        <p>And if feeling happy…TRULY happy and fulfilled…</p>

                        <p>Is something you’d give anything to achieve yet have written off as impossible due to the effects of a weakened thyroid gland...</p>

                        <p>Then I NEED you to pay very close attention to everything I share with you inside this presentation.</p>

                        <p>Truth is, my plan is to only have this webpage up for a short while...for reasons that will become clear to you in the next few minutes.</p>

                        <p>I created this webpage specifically for men LIKE YOU who struggle with weight loss and a lack of energy.</p>

                        <p>And as a way of exposing the uncomfortable truth about the hidden dangers we all face when it comes to thyroid dysfunction. It’s a harsh reality that rubs the executives of many of the world’s largest drug companies and food manufacturers...the wrong way.</p>

                        <p>And when I share it with you, you may find yourself feeling a bit frustrated…</p>

                        <p>Angry, and a bit betrayed by the fact that you’re just now discovering this for yourself. I want you to know…that’s perfectly normal</p>.

                        <p>The good news is... that from this point forward…</p>

                        <p><b>You can put your thyroid concerns behind you as you begin to experience life with an efficient and powerful metabolism, vibrant energy, and a new outlook on life.</b></p>

                        <p>When you read the rest of this letter and embrace what I’m about to reveal…</p>


                    </div>


                </div>
            </div>
        </div>
    </div>

    <div class="section7">
        <div class="container">
            <div class="row">
                <div class="unwanted-part clearfix">
                    <div class="unwanted-section">
                        <div class="what-can">
                            <h6>Here’s what you can expect.</h6>
                        </div>
                        <div class="ability-head">
                            <h4>
                                Your ability to shed unwanted body fat will greatly increase.
                            </h4>
                        </div>
                    </div>

                    <div class="greatly-section">
                        <div class="col-sm-7 greatly-botom">
                            <div class="tsl-text">
                                <p> The reality is... for all these years, You’ve been trying to lose weight without the full use of your body’s most critical fat-burning hormone.</p>
                                <p>Imagine the difference it will make when I show you how to turn this “rock star” fat-burning hormone back on …</p>


                                <p><b>You’ll feel a difference in your mood and how you feel.</b></p>
                                <p>
                                    On a daily basis, So many men can experience the blues or feel a lack of motivation.</p>

                            </div>
                        </div>

                        <div class="col-sm-5">
                            <div class="boylady">
                                <img src="/css/body_weight.png">
                                <div class="bodylady-text">
                                    <p>...imagine the life <br>changing difference.</p>
                                </div>
                            </div>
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
                        <h4>In many cases, this can all be traced back to low levels of this one vital thyroid hormone. </h4>
                    </div>
                    <div class="many-list">
                        <ul>
                            <li>Your energy levels will explode.</li>
                            <li>Your body’s ability to make and use energy is directly linked to this tricky little thyroid hormone. </li>
                            <li>Your sex drive suddenly returns...and in many cases it returns with a vengeance. So many of my clients tell me…”DC, I thought my sex life was over, now I’m having the best sex of my life!”</li>
                            <li>Your hunger subsides and you experience fewer cravings for sugar or sweets. </li>
                            <li>You feel full and satisfied after meals as your once low levels of this vital thyroid hormone return to normal.This means you eat less naturally and lose weight faster without ever feeling deprived or as if you’re starving yourself. </li>
                        </ul>
                    </div>
                    <div class="sound-great">
                        <h4>Sounds great right? <span class="love"><img src="/css/love.svg"></span></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="section8">
        <div class="container">
            <div class="row">
                <div class="talkig-heading">
                    <h3>Now, here’s what we’ll be talking about today.</h3>
                </div>
            </div>
            <div class="talking-section clearfix">
                <div class="col-sm-4">
                    <div class="talking-box">
                        <div class="talking-img">
                            <img src="/css/bottlebooks.svg">
                        </div>
                        <div class="talking-text">
                            <p>For starters, I’ll reveal the surprisingly sneaky household item with the hidden toxic thyroid destroyer that I mentioned earlier.</p>
                        </div>
                    </div>
                </div>

                <div class="col-sm-4">
                    <div class="talking-box">
                        <div class="talking-img">
                            <img src="/css/hazards.svg">
                        </div>
                        <div class="talking-text">
                            <p>And in a second, I'm also going to let you in on those three additional thyroid killing items and show you how they're exposing you to toxins without you even knowing it...</p>
                        </div>
                    </div>
                </div>

                <div class="col-sm-4">
                    <div class="talking-box">
                        <div class="talking-img">
                            <img src="/css/wyetade.svg">
                        </div>
                        <div class="talking-text">
                            <p>Third, you're going to discover another key gland, that along with your thyroid controls your entire metabolism.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="talking-section1 clearfix">


                <div class="col-sm-4 col-sm-offset-2">
                    <div class="talking-box">
                        <div class="talking-img">
                            <img src="/css/toxins.svg">
                        </div>
                        <div class="talking-text">
                            <p>Plus, you’ll discover how these toxins are destroying both of these glands and your metabolism...setting you up for fat loss failure.</p>
                        </div>
                    </div>
                </div>

                <div class="col-sm-4">
                    <div class="talking-box">
                        <div class="talking-img">

                            <img src="/css/calories.svg">
                        </div>
                        <div class="talking-text">
                            <p>And finally, I'll share why severe calorie restriction and strict dieting can actually be the worst thing for your thyroid.</p>
                        </div>
                    </div>
                </div>

            </div>

            <div class="talkin-block clearfix">
                <p><b>If you’ve ever tried a low-calorie diet in the past...there’s a strong<br> chance you’re suffering from a dysfunctional thyroid gland.</b></p>
            </div>
        </div>
    </div>


    <div class="section9">
        <div class="container">
            <div class="row">
                <div class="handfull-one clearfix">
                    <div class="howegood">
                        <h4>However, there is good news…</h4>
                    </div>
                    <div class="handful">
                        <p>I’m also going to share a <b> handful of foods PROVEN to heal and detoxify  both your thyroid </b> and that <b>“other” gland </b> I mentioned to you just a  moment ago.</p>
                    </div>
                    <div class="handfull-text">
                        <p>I've used this approach personally and with thousands of my clients all across the world…</p>
                    </div>
                    <div class="handfull-small">
                        <h5>And it works better than ANYTHING I’ve ever seen.</h5>
                    </div>

                    <div class="women-aff">
                        <div class="col-sm-4">
                            <div class="lady-down">
                                <img src="/css/fatmens.png">
                            </div>
                        </div>
                        <div class="col-sm-8">
                            <div class="allow-women">
                                <h6>It allows men of all ages to shed 10, 15, even 50 pounds and more.</h6>
                            </div>
                            <div class="allow-list">
                                <ul>
                                    <li>And gives you more freedom and flexibility with your diet, allowing you to <b>indulge in your favorite treats a LOT more</b> often. </li>
                                    <li>These foods help to restore thyroid function, resulting in incredible amounts of <b>weight loss, floods of energy, and mental and emotional well-being.</b></li>
                                    <li>Even after trying and failing with other diets and weight-loss methods this approach...<b>FLAT out works.</b></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bestthink-section clearfix">
                    <div class="best-thing">
                        <h5>But the best thing about it is that</h5>
                    </div>
                    <div class="eat-all">
                        <h5>it allows you to eat ALL of your favorite foods.</h5>
                    </div>
                    <div class="why-text">
                        <p>And what's really amazing is that this works great for <b>men over the age of 40</b> and it works even better for those in their <b>50s, 60’s and beyond.</b></p>

                    </div>

                    <div class="eatfavorite clearfix">
                        <div class="col-sm-4">
                            <div class="eatfavorite-right">
                                <img src="/css/thyroid_gland.png">
                            </div>
                        </div>

                        <div class="col-sm-8">
                            <div class="eatfavorite-left">
                                <div class="why">
                                    <p> Why?</p>
                                </div>
                                <div class="women-whos">
                                    <p><b>Because those are the men who have suffered the most damage to their thyroids.</b></p>
                                </div>

                                <div class="letexprt">
                                    <h6>Let me explain how all this works.</h6>
                                </div>

                                <div class="tsl-text">

                                    <p>Now the <b>first thing you should know</b> is that your... </p>

                                    <p class="try-glone">thyroid is a small gland located in the front of your neck…</p>

                                    <p>And your <b>thyroid’s purpose is to take a chemical called iodine…</b> Then convert it into two thyroid hormones: <b>T3 and T4.</b> It does this by taking one chemical into the thyroid (iodine) and getting two new chemicals out (T3 and T4).</p>

                                    <p>Next, after the T3 and T4 hormones have been created…</p>




                                </div>
                            </div>
                        </div>

                    </div>

                    <div clss="blootremssd clearfix">
                        <div class="glandrels">
                            <p>Your <b>thyroid gland releases them into your bloodstream, where they control your metabolism.</b></p>
                        </div>
                        <div class="and-this">
                            <p>And this is so important...</p>
                        </div>
                    </div>
                </div>


                <div class="metabolism-section clearfix">
                    <div class="metabolism-text">
                        <h5>Because your metabolism is what powers your whole body</h5>
                    </div>
                    <div class="metabolism-box">
                        <div class="col-sm-7">
                            <div class="metabolism-left">
                                <div class="tsl-text">
                                    <p>Now, I’m sure you’ve heard the term metabolism before.</p>

                                    <p>But what you probably haven’t heard is that your metabolism isn’t just one thing…Instead, it’s a collection of chemical reactions that take place inside all of the cells of your body.</p>

                                    <p><b>Allowing each cell to convert the food you eat into the energy that powers everything you do.</b></p>

                                    <p>That’s why you always hear the word <span class="meta-slim">“metabolism”</span> linked to weight loss and weight gain. </p>

                                    <p><b>A healthy metabolism burns more calories and fat…</b></p>

                                    <p>It then sends all of that energy it creates to the cells of your body to perform essentially every vital function there is.</p>

                                </div>
                            </div>
                        </div>
                        <div class="col-sm-5">
                            <div class="metabolism-right">
                                <img src="/css/mensfits.png">
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="section10 herosd">
        <div class="container">
            <div class="row">
                <div class="fix-your">
                    <h5>But when your thyroid is dysfunctional or not working properly…</h5>
                </div>
                <div class="about-rapidly clearfix">

                    <div class="col-sm-12">
                        <div class="fix-right">
                            <div class="tsl-textc">
                                <p>Your metabolism doesn’t function properly either.</p>

                                <p>This results in you NOT burning fat and calories like you should…</p>

                                <p>Instead, it causes you to gain weight.</p>

                                <p>That’s the primary reason why diets…and even working out excessively…most often never leads to any long-term weight loss.</p>

                                <p>Now sure, running 5 miles per day WILL burn energy and calories…</p>

                                <p>But it’s a classic case of treating the symptoms instead of the cause.</p>

                                <p>Something the BIG drug companies know all too well.</p>

                                <p>And even if you do manage to starve yourself, fight the cravings and lose some weight in the short-term…</p>

                                <p>The moment you stop starving yourself, you’ll immediately start gaining the weight back.</p>

                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <div class="whybtoms wgyttt">
            <p>Why?</p>
        </div>
    </div>



    <div class="section70">
        <div class="container">
            <div class="row">
                <div class="takenactually-section">
                    <div class="takenactually-part">
                        <div class="takenactuallyhd">
                            <h5>you’ve never taken the time to actually </h5>
                            <h4>FIX your thyroid or your broken metabolism.</h4>
                        </div>
                    </div>
                    <div class="takenactually-inner clearfix">
                        <div class="col-sm-5">
                            <div class="takenactually-img">
                                <img src="/css/man_moisturizing.png">
                            </div>

                        </div>
                        <div class="col-sm-7">
                            <div class="takenactually-rights">
                                <div class="tsl-text">
                                    <p> And it’s not just about how rapidly or how slowly you lose weight either...</p>

                                    <p>In fact, <b>your metabolism also determines how rapidly you age. </b></p>

                                    <p>That's right…</p>

                                    <p><span class="underliness">Your metabolism determines the rate at which we age. </span></p>

                                    <p>Think of it like this…</p>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="takenactuallybtoms clearfix">
                        <div class="tsl-text">
                            <p><b> A young, vibrant and healthy metabolism creates MORE usable energy for all of your cells...</b> and more cellular energy translates into a more youthful looking you.</p>

                            <p>And it’s that ONE thyroid hormone I mentioned earlier that is key to making all that energy. <b>Resulting in you looking and feeling years, sometimes even decades younger than you do right now.</b></p>

                            <p>And <b>effortlessly losing all the excess weight that you want without starving yourself.</b></p>

                            <p>Put simply…</p>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section11 hero3">
        <div class="container">
            <div class="row">
                <div class="restores-section">
                    <h5>It restores your metabolic rate back to the days of your youth.</h5>
                </div>
                <div class="restore-text">
                    <p>Back to the days when you didn’t have to worry about everything you put into your mouth.</p>

                    <p>And <b>I'm going to share with you a way to do exactly that</b>, inside this letter so please keep reading. </p>

                </div>
                <div class="sound-good">
                    <h6> Sound good? <span class="sundimg"><img src="/css/icon_smiley.svg"></span></h6>
                </div>
            </div>
        </div>
    </div>
    <div class="section12">
        <div class="container">
            <div class="row">
                <div class="great-now">
                    <h6>Great, now let’s get started. </h6>
                </div>
            </div>
            <div class="dysfunctional-box clearfix">
                <div class="dysfunctional-heading">
                    <h5>So, what's the number-one hidden cause of a dysfunctional<br> thyroid gland, and why do routine blood tests never reveal it? </h5>
                </div>
                <div class="dysfunctional-pink">
                    <h5>Well, it's something called thyroid resistance…</h5>
                </div>
                <div class="dysfunctional-text">
                    <div class="tsl-textc">
                        <p>And <b>it happens when thyroid hormones are unable to get into cells where they’re needed.</b> </p>

                        <p>Unfortunately, doctors don’t have a method for testing the function of thyroid hormone receptors on cells…</p>

                        <p><b>Which is why it DOESN’T show up on routine blood work.</b></p>

                        <p>Instead, during <b>your last checkup, your doctor may have checked your thyroid by performing what’s known as a TSH test.</b></p>

                        <p>Maybe you’ve heard of it.</p>


                    </div>
                    <div class="dysfunction">
                        <p>This particular test looks at your production of what’s called <br>Thyroid Stimulating Hormone or TSH for short.</p>
                    </div>
                </div>
            </div>

            <div class="produced-pit clearfix">
                <div class="produced-pittext">
                    <h5>TSH is produced in your pituitary gland.</h5>
                </div>
                <div class="col-sm-7">
                    <div class="produced-left">
                        <div class="tsl-text">
                            <p>And it tells the thyroid gland how much T4 and T3 to produce. </p>

                            <p>So <b>when doctors check the TSH level in your blood it reveals how much T4 your pituitary gland is asking your thyroid gland to make.</b> </p>

                            <p><span class="tsl-leval">If your TSH levels are abnormally high,</span> <b>it could mean you have an underactive thyroid, or hypothyroidism</b></p>

                            <p>However, <b>if you have thyroid resistance…</b></p>
                            <p><b>Your TSH can be perfectly normal,</b> yet your body isn’t utilizing FREE T3 like it should.</p>
                            <p>The fact is...</p>

                        </div>
                    </div>
                </div>
                <div class="col-sm-5">
                    <div class="produced-right">
                        <img src="/css/thyroid_hormones.png">
                    </div>
                </div>
            </div>

            <div class="resistance-box clearfix">
                <div class="col-sm-4">
                    <div class="resistance-left">
                        <img src="/css/Intersects.png">
                    </div>
                </div>
                <div class="col-sm-8">
                    <div class="resistance-right">
                        <div class="resistance-thy">
                            <h5>With Thyroid Resistance…</h5>
                            <h6>you may never know.</h6>
                        </div>
                        <div class="tsl-text">
                            <p> However, I want you to rest easy. </p>

                            <p>Because, <b>experts have developed a simple at home Thyroid Resistance quiz that takes less than a minute.</b></p>

                            <p>That way you’ll know if you’re at risk without ever having to make a trip to a doctor...So let's see if you're at risk for Thyroid Resistance.</p>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section13 hero4">
        <div class="container">
            <div class="row">
                <div class="justtake-section">
                    <div class="justtake-heading">
                        <h5>Just take this simple in-home Thyroid Resistance Quiz. </h5>
                    </div>
                    <div class="justtake-black">
                        <p><b>If any of the conditions apply, you may have thyroid resistance.</b></p>
                    </div>
                    <div class="justtake-ready">
                        <h6>Ready?</h6>
                    </div>
                    <div class="expering-box">
                        <div class="expercing-head">
                            <h6>Are you experiencing or have you ever experienced any of the following? </h6>
                        </div>
                        <div class="expercing-list">
                            <ul>
                                <li>Is it extra tough to lose weight when you want to and if you do manage to lose weight does it almost always come back?</li>
                                <li>Is it tougher to fall asleep now than when you were younger?</li>
                                <li>Do you find that your energy levels crash during the day?</li>
                                <li>Is it more difficult to focus?</li>
                                <li>Are you experiencing brain fog, poor concentration, and poor memory?</li>
                                <li>Is your skin dryer than usual and beginning to crack?</li>
                                <li>Are you feeling and looking as if you're aging more rapidly, symptoms include sagging skin, excessive fatigue, easier weight gain than normal, and slower mental function?</li>
                                <li>Have you noticed your hair isn’t as thick or healthy as it used to be? </li>
                                <li>Do you have more aches and pains, especially when first getting up in the morning?</li>
                                <li>Have you been experiencing constipation and infrequent bowel movements?</li>
                                <li>Has your sex drive diminished?</li>
                            </ul>
                        </div>

                        <div class="solud-famil">
                            <p>If any of these sound familiar, you may very well have thyroid resistance and if more than two or three are present, your level of thyroid resistance may be already in the danger zone. </p>
                        </div>
                    </div>

                    <div class="every-cell">
                        <div class="tsl-textc">
                            <p> You see, every cell in the body has receptors for thyroid hormone. </p>

                            <p>That’s because, as I mentioned earlier…Thyroid hormones regulate and impact all body systems. </p>

                        </div>

                        <div class="whenprob">
                            <p><b>When there’s a problem with your thyroid…</b></p>
                        </div>
                        <div class="othergland">
                            <h5>There’s a problem with your ENTIRE body.</h5>
                        </div>
                        <div class="tsl-textc">
                            <p> And that’s where the “other gland” I mentioned earlier comes in.</p>

                            <p>And that <b class="ohglnd">“other gland”</b> or to be <b>more specific glands…</b></p>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section14">
        <div class="container">
            <div class="row">
                <div class="adrenalgl clearfix">
                    <div class="adrenalglhad">
                        <h6>Are your adrenal glands...</h6>
                    </div>
                    <div class="tsl-text">
                        <p>You see, <b>your thyroid gland is intimately connected with what’s known as the HPA axis.</b></p>

                        <p>HPA is short for hypothalamic-pituitary-adrenal axis. </p>

                        <p>And the <b>HPA axis is a term used to represent the interaction between the hypothalamus, pituitary gland, and adrenal glands.</b></p>

                        <p>So in essence, there are really 3 other glands involved.</p>

                    </div>

                </div>

                <div class="adrenalgl-section clearfix">
                    <div class="col-sm-7">
                        <div class="about-toda">
                            <h6>But the one I want to tell you about today is the adrenal glands.</h6>
                        </div>
                        <div class="adrenalgl-left">
                            <ul>
                                <li>That’s because, when chronic stress alters HPA axis activity, a cascade of effects ultimately disrupt thyroid function.</li>
                                <li>You see, chronic stress promotes the release of something called an inflammatory cytokine…</li>
                                <li>These are small proteins that interfere with the HPA axis and reduce hypothalamic AND pituitary function…</li>
                                <li>And it’s the hypothalamus and pituitary glands that are responsible for making key thyroid hormones…</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-sm-5">
                        <div class="adrenalgl-rigtss">
                            <img src="/css/thyroid_brains.png">
                        </div>
                    </div>
                </div>

                <div class="rember-earlier clearfix">
                    <div class="tsl-text">
                        <p>Remember earlier I told you how the pituitary gland makes <b>TSH also known as thyroxine-stimulating hormone …</b></p>

                        <p><b>And your hypothalamus makes thyrotropin-releasing hormone or (TRH)...</b></p>

                        <p>When things are working the way they should TRH and TSH travel to the thyroid gland and stimulate it to produce the thyroid hormones T3 and T4. </p>

                        <p>But when the HPA axis is suppressed or slowed down due to stress…</p>
                        <p>TRH and TSH levels decrease. </p>
                        <p><b>It’s this chain of events that leads to lower circulating levels of T3 and T4.</b></p>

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
                        <h5>stress and excess cortisol do…</h5>
                    </div>
                </div>
                <div class="stress-too clearfix">
                    <div class="col-sm-5">
                        <div class="stress-tooleft">
                            <img src="/css/stress.png">
                        </div>
                    </div>
                    <div class="col-sm-7">
                        <div class="stress-tooleft">
                            <div class="tsl-text">
                                <p><b>Stress also reduces active thyroid hormone levels too…</b></p>

                                <p>As I mentioned, the thyroid gland produces two hormones, T3 and T4. </p>

                                <p>The <b>major hormone produced by the thyroid gland is inactive T4,</b> which must then be converted into active T3 in the body before binding to thyroid hormone receptors on your cells.</p>

                                <p>And FREE T3 is that rock star fat burning hormone I’ve been telling you about. </p>

                                <p>But <b>due to the release of those inflammatory cytokines</b> I mentioned just a moment ago…</p>

                                <p>Conversion of inactive T4 to active T3 is inhibited.</p>



                            </div>
                        </div>
                    </div>
                </div>

                <div class="resltingin clearfix">
                    <div class="tsl-text">
                        <p><b>Resulting in lower circulating levels of active thyroid hormone. </b></p>
                        <p>Remember all body cells have thyroid hormone receptors, so the reduction in <br>active T3 has a huge impact on how your body functions. </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section16 heropart">
        <div class="container">
            <div class="row">
                <div class="chronic-stresss clearfix">
                    <div class="chroni-head">
                        <h5>But <span class="chbg">chronic stress</span> doesn’t just<br> reduce thyroid hormone levels.</h5>
                    </div>
                    <div class="alter-list">
                        <ul>
                            <li>It <b>alter levels of other hormones that indirectly influence thyroid function too… Hormones like estrogen...even in guys.</b></li>
                            <li><b>Prolonged cortisol release</b> due to chronic HPA axis activation <b>decreases your liver’s ability to process estrogen. </b></li>
                            <li><b>Estrogen increases the levels of thyroxine-binding globulin</b> (TBG), a protein that binds thyroid hormones in your blood and inactivates them. </li>
                            <li><b>High estrogen caused by chronic stress can cause significant thyroid symptoms and crash your metabolism</b> by reducing circulating levels of FREE T3 in your body. </li>

                        </ul>
                    </div>

                    <div class="stres-exss">
                        <p>Not to mention the effect it has on FREE testosterone.</p>
                    </div>
                    <div class="excess-prod">
                        <h6>This is why stress and excess cortisol production are the culprits behind Thyroid Resistance.</h6>
                    </div>
                </div>
                <div class="inflammatory-section clearfix">
                    <div class="col-sm-8">
                        <div class="inflammatory-left">
                            <div class="tsl-text">
                                <p><b>Inflammatory cytokine production caused by chronic stress</b> suppresses the sensitivity of thyroid hormone receptors to thyroid hormones. </p>

                                <p>This is another example of how stress can disrupt all body functions…</p>

                                <p>All the way down to the cellular layer. </p>

                                <p>That’s why <b>chronic stress and excess cortisol can cause MAJOR thyroid symptoms</b> without any problem in the thyroid gland itself.</p>

                            </div>
                        </div>
                    </div>

                    <!--
                    <div class="col-sm-4">
                        <div class="inflammatory-right">
                            <img src="img/Group%20154.png">
                        </div>
                    </div>
-->
                </div>

                <div class="thinking-sarsh clearfix">
                    <h6>Now, you may be thinking, DC…<span class="clouds"><img src="/css/whh_thinking.svg"></span></h6>
                </div>
            </div>
        </div>
    </div>
    <div class="section17">
        <div class="container">
            <div class="row">
                <div class="someting-rel clearfix">
                    <div class="meditate-or">
                        <h5>“Can't I just meditate or something to relieve my stress?”</h5>
                    </div>
                    <div class="great-qust">
                        <p>And that's a great question, but the short <b>answer is NO…</b></p>
                    </div>
                    <div class="great-qust1">
                        <p>Stress comes in many forms…</p>
                    </div>

                    <div class="answe-number clearfix">
                        <div class="col-sm-4">
                            <div class="stress-boxd">
                                <div class="stressimg">
                                    <img src="/css/mengril_relationsh.png">
                                </div>
                                <div class="stresstextd">
                                    <p><b>Stress can be related to work, home, finances, relationships and thousands of other things that pop up during the day…</b></p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-4">
                            <div class="stress-boxd">
                                <div class="stressimg">
                                    <img src="/css/waterglass.png">
                                </div>
                                <div class="stresstextd">
                                    <p>But it can also come from hidden sources too. I’m talking about <b>stress related to toxins.</b> And these toxins can come from <b>the air we breathe, the water we drink and even the food we eat</b>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-4">
                            <div class="stress-boxd">
                                <div class="stressimg">
                                    <img src="/css/platetea.png">
                                </div>
                                <div class="stresstextd">
                                    <p>They can also come from <b>regular, everyday products found around our home.</b>

                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>
                <div class="unlessyou clearfix">
                    <p>And unless you remove the toxins that are causing the stress response and the excess cortisol...</p>
                </div>
            </div>
        </div>
    </div>

    <div class="section18">
        <div class="container">
            <div class="row">
                <div class="thyroid-chaced">
                    <div class="thyroid-chacedhead">
                        <h5>Your <span class="thybg1">thyroid and your metabolism</span> <br>don’t stand a chance. </h5>
                    </div>
                    <div class="dreadedd">
                        <div class="tsl-textc">
                            <p>So now that you know the little known true cause of thyroid dysfunction…</p>
                            <p>And how all that <b>dreaded weight gain, the low levels of energy and the rapid aging are caused by something <br>known as thyroid resistance…</b></p>

                            <p>We now need to move on to that surprising <b>household item</b> I spoke about at the beginning of this letter and <br> <b>the toxins it contains that are killing your thyroid.</b></p>

                            <p>But before I do that, let’s talk about the <b>three “other” common household items doing the most damage to your thyroid gland.</b></p>

                            <p class="dilygha">Ideally, a person’s home should be their haven, a safe retreat from the outside world.</p>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="section19">
        <div class="unfortunatly-head">
            <h5>Unfortunately, <span class="modern">modern-day homes often</span> <br><span class="modern"> contain a wide range of toxins…</span></h5>
        </div>
        <div class="container">
            <div class="row">
                <div class="unfortunatly clearfix">

                    <div class="unfortunatly-text">
                        <p><b>Some of the household items which have a significant impact on the thyroid.</b></p>
                    </div>
                </div>
                <div class="plastic-section clearfix">
                    <div class="col-sm-7">
                        <div class="plastic-left">
                            <div class="plastic-hed">
                                <h6>1. plastic <span class="cutd"><img src="/css/iconcross.svg"></span></h6>
                            </div>
                            <div class="plastic-water">
                                <div class="tsl-text">
                                    <p>Now, I’m sure you can look around your home right now and see a wide variety of things made from plastic.</p>

                                    <p><b>Everything from food storage containers, water bottles, personal care products, and children’s toys. </b></p>

                                    <p>And one particularly <b>toxic chemical found in plastic is called Bisphenol A or <br>(BPA).</b></p>

                                    <p><b>BPA can be found in food-can linings and plastic bottles. And it’s been shown to alter thyroid structure.</b></p>
                                    <p>It also blocks T3 at the receptor sites on your cells. </p>

                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-5">
                        <div class="plastic-img1">
                            <img src="/css/bottles.png">
                        </div>
                    </div>
                </div>

                <div class="plastic-btomd clearfix">
                    <div class="tsl-text">
                        <p><b>Another chemical found in plastic is something called phthalates.</b></p>

                        <p>And <b>besides plastic, phthalates can be found in vinyl flooring, adhesives, and as emollients in personal care products.</b></p>

                        <p>Phthalates also disrupt thyroid function by inhibiting the binding of thyroid hormone to its receptors.</p>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section20">
        <div class="container">
            <div class="row">
                <div class="plastic-section clearfix">
                    <div class="col-sm-5">
                        <div class="plastic-img">
                            <img src="/css/handwash.png">
                        </div>
                    </div>

                    <div class="col-sm-7">
                        <div class="plastic-left">
                            <div class="plastic-hed">
                                <h6>2. antibacterial liquid hand soap <span class="cutd"><img src="/css/iconcross.svg"></span></h6>
                            </div>
                            <div class="plastic-water">
                                <div class="tsl-text">
                                    <p> The next toxic household item is <b>antibacterial liquid hand soap.</b></p>

                                    <p>You see, some antibacterial soaps <b>contain the chemical triclosan.</b></p>

                                    <p>Triclosan decreases T4 production, which ultimately means it reduces the amount of the active thyroid hormone T3 as well.</p>


                                </div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>

    <div class="section21">
        <div class="container">
            <div class="row">
                <div class="plastic-section clearfix">
                    <div class="col-sm-7">
                        <div class="plastic-left">
                            <div class="plastic-hed">
                                <h6>3. TV screen <span class="cutd"><img src="/css/iconcross.svg"></span></h6>
                            </div>
                            <div class="plastic-water">
                                <div class="tsl-text">
                                    <p> Finally, the third household item is your <b>TV screen.</b></p>

                                    <p>That’s right…</p>

                                    <p>Some TV screens contain chemicals known as <b>polybrominated diphenyl ethers (PBDEs).</b></p>

                                    <p>They can also be found in computer screens too.</p>

                                    <p>PBDEs have a predilection for the thyroid. </p>

                                    <p>And they disrupt thyroid function by mimicking the structure of thyroid <br>hormone.</p>

                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-5">
                        <div class="plastic-img tvimg">
                            <img src="/css/tvwatch.png">
                        </div>
                    </div>
                </div>

                <div class="plastic-btomd clearfix">
                    <div class="tsl-text">
                        <p> They displace T4 from thyroid hormone-binding proteins and prevent T4 from being transported in the blood. </p>

                        <p>They also compete with T4 for thyroid hormone receptor binding sites and some mimic estrogen, while others can block testosterone.</p>

                        <p>That’s <b>one of the main reasons why postmenopausal men are especially susceptible to the thyroid-disrupting effects of PBDEs.</b> </p>


                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section22 hero5">
        <div class="container">
            <div class="row">
                <div class="householed">
                    <h5>The good news, in just a moment </h5>
                    <h3>I’ll show you how to protect yourself from these <br>toxic household chemicals.</h3>
                </div>
                <div class="householed-ineer">
                    <p><b>In fact, it’s as simple as eating one particular thyroid healing food.</b></p>

                    <p class="lit"><span class="whn">When you do... </span><br>You'll see what can happen when you give your thyroid what it needs to be healthy.</p>

                    <p><b>Those excess pounds simply melt away and the whole weight loss process becomes almost effortless. </b></p>

                    <p class="lit">Plus, when your thyroid is healthy and your metabolism is firing on all cylinders…</p>

                    <p class="evrt">Everything gets better…</p>

                    <p><b>Your mood improves, your energy skyrockets…</b></p>

                </div>
            </div>
        </div>
    </div>

    <div class="section23">
        <div class="container">
            <div class="row">
                <div class="look-fellbtr clearfix">
                    <div class="look-fellbt-head">
                        <h5>In fact, <span class="pikbg">you’ll look and feel better</span> <br>than you have in years. </h5>
                    </div>
                    <div class="tsl-textc">
                        <p>Now, before I share this amazing thyroid healing food with you, <b>I need to warn you about one more thyroid toxin lurking in your<br> home and in your environment</b> I mentioned earlier.</p>

                        <p><b>They’re called PFAS chemicals...</b></p>

                        <p>Also known as "forever chemicals," PFAS chemicals are a family of potentially thousands of synthetic chemicals that are extremely <br>persistent in the environment and in our bodies. </p>

                        <p><b>PFAS is short for perfluoroalky and polyfluoroalkyl substances and they’re commonly used as flame retardants. </b></p>

                    </div>
                </div>

                <div class="wondering-pfas clearfix">
                    <div class="wondering-pfashd">
                        <h5>And if you’re wondering which item from our <br> previous list is potentially full of PFAS chemicals…</h5>
                    </div>
                    <div class="wondering-pfassection clearfix">

                        <div class="wondering-pfasig">
                            <div class="couchyu">
                                <p>The answer is <span class="couchbld">“your couch” …</span></p>
                            </div>
                        </div>

                        <div class="wondering-pfasright">
                            <div class="tsl-textc">
                                <p class="pinktext">That’s right…</p>

                                <p>You see, back <b>in 1975 the State of California created a law that required furniture manufacturers to treat their products with flame retardant chemicals…</b></p>

                                <p>This was mostly to protect against fires started by neglected cigarettes. But as you can imagine...</p>
                                <p>Most manufacturers didn’t want to have two production lines—one for California and one for the rest of the country…</p>
                            </div>

                        </div>

                    </div>
                    <div class="majortiy-sectiond clearfix">
                        <div class="tsl-textc">
                            <p>So after the regulation was passed…</p>
                            <p><b>The majority of furniture makers added flame retardants to all of their products.</b></p>
                            <p>Unfortunately...It was later found that <b>these flame retardants could migrate out of the products and into people.</b></p>

                            <p>But it gets worse…</p>
                        </div>
                        <div class="chemicals-pink">
                            <h6>You see, these PFAS chemicals aren’t just found in your couch...</h6>
                        </div>
                    </div>
                    <div class="dwon-arwo clearfix">
                        <img src="/css/grdownarrow.svg">
                    </div>
                </div>



                <div class="dozens-section clearfix">
                    <div class="dozen-head">
                        <h6>They’re found in dozens of household products.</h6>
                    </div>
                    <div class="rhing-like">
                        <p><b>Things like microwave popcorn bags, fast food wrappers, stain-resistant carpets and even non-stick cookware.</b></p>
                    </div>

                    <div class="dozen-img">
                        <img src="/css/portraitwomenspoint.png">
                        <div class="dozen-crass">
                            <p><span class="dzicondim"><img src="/css/iconcross.svg"></span> <span class="dzi-txg">All these products <br> stores toxins too...</span></p>
                        </div>
                    </div>

                    <div class="dozenparticy">
                        <div class="tsl-text">
                            <p>And what makes them particularly dangerous to your thyroid gland is that your thyroid doesn’t just store iodine...</p>
                            <p>
                                It stores all of these toxins too.</p>

                            <p>And <b>the combination of the three toxins I mentioned earlier and all of the PFAS chemicals can lead to a severely inflamed and dysfunctional thyroid gland.</b>
                            </p>
                            <p>That means your <b>thyroid not only becomes resistant but all your thyroid hormones stop working too... </b>including Free T3, your most important weight loss hormone. </p>



                        </div>
                        <div class="imagin-textd">
                            <h6>Can you imagine the beating your thyroid has taken over the years <br>and how many of these toxins it’s been storing? </h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section24">
        <div class="container">
            <div class="row">
                <div class="detoxifying-erb clearfix">
                    <div class="detoxifying-nver">
                        <h5>you’ll never get your metabolism back on track without <br> first <span class="pinkbg">detoxifying and rebooting your thyroid gland.</span></h5>
                    </div>
                    <div class="detoxifyingtexd">
                        <div class="tsl-textc">
                            <p> If you don’t, you’ll never achieve the kind of effortless weight loss you're capable of.</p>

                            <p>Now, I know what you’re thinking... </p>

                            <p><b>“Hey DC, I hear you and I know I need to fix my thyroid gland...but how do I get my thyroid working optimally again so I can <br> enjoy the weight loss and energy perks that all those other men are experiencing?" </b></p>

                            <p>Well, that's where this thyroid healing food comes in...</p>

                            <p class="pinkbld">Here’s what I discovered…</p>
                        </div>
                    </div>
                </div>

                <div class="doctors-helth clearfix">
                    <div class="doctors-head">
                        <h6>You see, according to doctors and health experts alike…</h6>
                    </div>
                    <div class="doctors-part clearfix">
                        <div class="col-sm-8">
                            <div class="doctors-lefts">
                                <div class="tsl-text">
                                    <p> <b>The primary driver behind Thyroid Resistance is the</b> <span class="overcortsal">overproduction of cortisol.</span></p>

                                    <p>And if you recall...<b>the main trigger of excess cortisol is stress…</b></p>

                                    <p><b>Physical, mental, emotional and yes chemical stress can spike cortisol levels.</b></p>

                                    <p>And the good news is that in recent years… Scientists have found a way to reduce the amount of cortisol your body produces...</p>

                                    <p><b>Restoring thyroid sensitivity, boosting thyroid hormone production and accelerating the release of stored fat.</b></p>



                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="doctors-rights">
                                <img src="/css/UsedPituitaryd.png">
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="section25">
        <div class="container">
            <div class="row">
                <div class="eatingheadsection clearfix">
                    <div class="eatingheadfod">
                        <h5>And the best way to do that is <span class="pinkbgs">by eating the healing food,</span> I’m about to <br>share with you now. </h5>
                    </div>
                    <div class="eatinghead-inner clearfix">
                        <div class="col-sm-5">
                            <div class="eatinghead-left">
                                <img src="/css/planttype.png">
                            </div>
                        </div>
                        <div class="col-sm-7">
                            <div class="eatinghead-right">
                                <div class="it-call">
                                    <p>It’s called Withania Somnifera…</p>
                                </div>
                            </div>
                            <div class="someniera-list">
                                <ul>
                                    <li> it’s an ancient plant that grows primarily in India.</li>
                                    <li>It belongs to a family of plants called adaptogens…</li>
                                    <li>And adaptogens are natural substances that help your body adapt to stress.</li>
                                    <li>They work primarily by controlling the production of cortisol.</li>
                                    <li>Withania Somnifera is by far the most proven of the adaptogenic plants.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="moment-sec clearfix">
                        <div class="tsl-text">
                            <p>But there’s a bit of a twist to it, which I’ll share with you in a moment.</p>
                            <p>Bottom line…</p>
                        </div>
                        <div class="under-listd">
                            <ul>
                                <li>Under the right circumstances and at the right dose…</li>
                                <li>Researchers have found time and again that Withania Somnifera can actively inhibit cortisol production…</li>
                            </ul>
                        </div>
                        <div class="allit-can">
                            <h6>But that’s not all it can do…</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="section26 hero6">
        <div class="container">
            <div class="row">
                <div class="recent-randomized">
                    <div class="recent-randomizedhead">
                        <h5>In a recent randomized clinical trial published in the Journal of<br> Alternative and Complementary Medicine…</h5>
                    </div>
                    <div class="recent-randomizedlist">
                        <ul>
                            <li>Researchers discovered an <b>improvement in thyroid hormone levels among participants with subclinical hypothyroidism who supplemented daily with Withania somnifera.</b> </li>
                            <li>The double-blind trial randomized 50 men and men with subclinical hypothyroidism to receive 600 mg of Withania Somnifera for 8 weeks. Serum thyroid hormone (T3 and T4), and TSH levels were measured at the beginning of the trial, at 4 weeks, and at the end of the treatment period.</li>
                            <li>At the trial’s conclusion, <b>those who received Withania Somnifera had a 41.5% average increase of serum T3</b> compared to levels measured at the beginning of the trial, while among those who received a placebo, T3 was reduced.</li>
                            <li>Levels of T4 were 19.6% higher at the end of the trial among subjects who received Withania Somnifera, while remaining relatively the same in the placebo group.</li>
                            <li>Thyroid stimulating hormone levels, which were similar among both groups at the beginning of the study, declined by 17.4% after 8 weeks among those who received Withania Somnifera, while failing to change significantly over time in the placebo group.</li>
                        </ul>
                    </div>
                    <div class="recent-randomizedtxt">
                        <div class="tsl-textc">'
                            <p class="butnotsd">But that’s not all..</p>

                            <p><b>Studies have also shown that Withania Somnifera can not only help you lose weight, but it can help you keep it off too.</b> And that’s <br>very exciting… <b>Because if you’ve ever experienced the frustration of losing weight only to gain it back… You know how<br> demoralizing it can be.</b></p>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="section27">
        <div class="container">
            <div class="row">
                <div class="therapeutic-section clearfix">
                    <div class="therapeutic-heads">
                        <h6>Taking a therapeutic dose of Withania Somnifera has been found in<br> human and animal studies to:</h6>
                    </div>
                    <div class="therapeutic-inner clearfix">
                        <div class="col-sm-8">
                            <div class="therapeutic-left">
                                <ul>
                                    <li>Reduce excess calorie intake by controlling appetite and cravings.</li>
                                    <li>Maintain healthy blood sugar…</li>
                                    <li>Keep triglyceride (fat in the bloodstream) levels in check…</li>
                                    <li>Support healthy cholesterol levels…</li>
                                    <li>Support brain health…</li>
                                    <li>And promote circulation and heart health.</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="therapeutic-right">
                                <img src="/css/woods.png">
                            </div>
                        </div>
                    </div>

                    <div class="therapeutic-bottoms clearfix">
                        <div class="tsl-textc">
                            <p> So in other words…</p>

                            <p class="somni-tsd"><b>Withania Somnifera has the power to completely reset your metabolism.</b></p>

                            <p class="when-means">Which means, you start losing weight everywhere at once.</p>

                        </div>
                    </div>
                </div>

                <div class="justtarget-section">
                    <div class="justtarget-head">
                        <h6>It’s not like you just target... </h6>
                        <h5>Belly fat, or just target back fat, or just target one specific place in your body…</h5>
                        <p>By simply stopping your adrenal glands from pumping out too much cortisol...</p>
                    </div>
                    <div class="justtarget-text">
                        <div class="tsl-textc">
                            <p><b>Which in turn allows your pituitary and hypothalamus to create the right amount of TSH and TRH which reverses thyroid <br> resistance AND reboots your metabolism.</b></p>
                            <p> That’s it.</p>

                            <p>And as a result...even the deepest, hardest to reach pockets of fat can’t hide.</p>

                            <p>I’m talking about those places where you were never able to lose fat…. at least before you knew about Withania Somnifera and its<br> ability to lower cortisol and stop the creation of new fat cells…</p>

                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>
    <div class="section28 hero7">
        <div class="container">
            <div class="row">
                <div class="factsomnifera-section clearfix">
                    <div class="factsomnifera-head">
                        <h5>In fact, <span class="pinkbg">Withania Somnifera helps shed excess body fat</span> <br> in  5 unique and powerful ways:
                        </h5>
                    </div>
                    <div class="factsomnifera-box clearfix">
                        <div class="col-sm-2">
                            <div class="factsomnifera-left1">
                                <img src="/css/bottlebooks.svg">
                            </div>
                        </div>
                        <div class="col-sm-10">
                            <div class="factsomnifera-right">
                                <div class="powerfulltext1">
                                    <p>It’s a powerful adaptogen…</p>
                                </div>
                                <div class="powerfulltext2">
                                    <p>Adaptogens fight the physiological effects of stress in the body. And as you probably already know…
                                    </p>
                                </div>
                                <div class="powerfulltext3">
                                    <p class="dieting"><b>Dieting and exercise can place a lot of stress on the body. And that leads to a loss of muscle mass, decreased energy, weakened immune function, a disruption in hormones and a slower metabolic rate.</b></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="factsomnifera-box clearfix">
                        <div class="col-sm-2">
                            <div class="factsomnifera-left2">
                                <img src="/css/menbreain.svg">
                            </div>
                        </div>
                        <div class="col-sm-10">
                            <div class="factsomnifera-right">
                                <div class="powerfulltext1">
                                    <p>It decreases cortisol…</p>
                                </div>
                                <div class="powerfulltext2">
                                    <p>Not only does cortisol block thyroid hormone production but it also desensitizes your body to thyroid hormones…</p>
                                </div>
                                <div class="powerfulltext3">
                                    <p>Plus, <b> cortisol itself can also make you fat through its effects on blood sugar, and insulin.</b></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="factsomnifera-box clearfix">
                        <div class="col-sm-2">
                            <div class="factsomnifera-left3">
                                <img src="/css/wyetade.svg">
                            </div>
                        </div>
                        <div class="col-sm-10">
                            <div class="factsomnifera-right">
                                <div class="powerfulltext1">
                                    <p>It also boosts immunity.</p>
                                </div>
                                <div class="powerfulltext2">
                                    <p>Remember earlier when I told you about cytokines and how they disrupt the HPA axis?</p>
                                </div>
                                <div class="powerfulltext3">
                                    <p>Well,<b> laboratory research shows that Withania Somnifera can enhance immune function.
                                        </b></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="factsomnifera-box clearfix">
                        <div class="col-sm-2">
                            <div class="factsomnifera-left4">
                                <img src="/css/dumbole.svg">
                            </div>
                        </div>
                        <div class="col-sm-10">
                            <div class="factsomnifera-right">
                                <div class="powerfulltext1">
                                    <p>It boosts your energy.</p>
                                </div>
<!--
                                <div class="powerfulltext2">
                                    <p class="pinalso"><b>It also promotes an anti-inflammatory environment by suppressing pro-inflammatory cytokines. </b></p>
                                </div>
-->
                                <div class="powerfulltext3">
                                    <p>Adaptogens naturally boost energy levels by supporting the central nervous system.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="factsomnifera-box clearfix">
                        <div class="col-sm-2">
                            <div class="factsomnifera-left5">
                                <img src="/css/tadymouth.svg">
                            </div>
                        </div>
                        <div class="col-sm-10">
                            <div class="factsomnifera-right">
                                <div class="powerfulltextdd">
                                    <p class="pinalso"><b>It help support a healthy blood sugar level</b> within normal ranges, which means that it may also <b>help to improve glucose metabolism.</b> </p>
                                </div>
                                <div class="powerfulltext2">
                                    <p>High levels of blood sugar prompt the pancreas to release large amounts of insulin to store the circulating nutrients.</p>
                                </div>
                                <div class="powerfulltext3">
                                    <p>Insulin then drives glucose into fat cells for Storage.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="whilcloud">
                        <div class="tsl-text">
                            <p> <b>And while I could go on all day long – since the amount of research behind Withania Somnifera is truly incredible…</b></p>
                            <p><b>I know what you really want to know is…</b></p>

                        </div>
                    </div>
                </div>

                <div class="qustionmark">
                    <img src="/css/grquestionmark.svg">
                </div>
            </div>
        </div>
    </div>
    
    <div class="section29">
        <div class="container">
            <div class="row">
                <div class="realyeating-section">
                    <div class="realyeatinghead">
                        <h5>Is it really just as simple as eating some Withania Somnifera?</h5>
                    </div>
                    <div class="realyeatingeraly">
                        <div class="tsl-textc">
                            <p> Well the answer is <spna class="norally">“no, not really”…</spna>
                            </p>
                            <p>And the reason why has to do with that “twist” I mentioned a few moments ago.</p>

                            <p>While <b>Withania Somnifera commonly known as Ashwagandha</b> can definitely be <b>great at lowering cortisol, minimizing cytokines,<br> boosting energy and rebooting your thyroid…</b></p>
                            <p class="hardpurc"><b>It’s extremely hard to find it in its purest, most potent and most absorbable form.</b></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="section30">
        <div class="container">
            <div class="row">
                <div class="therapeutic-dose clearfix">
                    <div class="therapeutic-dosh">
                        <h5>And if you’re looking for a therapeutic dose of it, forget it.</h5>
                    </div>
                    <div class="therapeutic-dosinner clearfix">
                        <div class="col-sm-9">
                            <div class="therapeutic-dostxt">
                                <p class="evnbld"><b>There’s a specific amount necessary to lower cortisol effectively in order to<br> reset your thyroid.</b></p>

                                <p><b>And you won’t find it in your local grocery store, health food store or pharmacy.</b></p>

                                <p class="evnbligt">Which means you’ll never get the metabolism boosting and fat burning benefits that Withania Somnifera can provide.</p>

                                <p class="evnbld">Even if you find what appears to be a quality Withania Somnifera supplement…</p>

                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="therapeuticimg">
                                <img src="/css/botalspun.svg">
                            </div>
                        </div>
                    </div>
                    <div class="qustionmark1">
                        <img src="/css/grdownarrow.svg">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="section31">
        <div class="container">
            <div class="row">
                <div class="becarfull-still clearfix">
                    <div class="becarfull-stillh">
                        <h5>You still need to be careful…</h5>
                    </div>
                    <div class="becarfull-stilltext">
                        <p>Because these supplements can vary dramatically both in quality and effectiveness.</p>
                    </div>
                    <div class="becarfull-stillb">
                        <p><b>Many Withania Somnifera supplements also include the leaves of the plant and very little if any of the roots…</b></p>
                    </div>
                    <div class="becarfull-stillbig">
                        <h6>Which can be a big problem!</h6>
                    </div>
                    <div class="becarfull-stillimg">
                        <img src="/css/plants.png">
                    </div>
                    <div class="becarfull-stillben">
                        <div class="tsl-textc">
                            <p class="butfildf"><b>Because all of the benefits of Withania Somnifera comes from its root.</b></p>

                            <p>So unless the supplement is made completely from the root of the plant, it's essentially worthless.</p>

                            <p>In fact, <b>there’s really only one form of Withania Somnifera powerful enough to be effective.</b></p>

                        </div>
                    </div>
                    <div class="becarfull-stilksm">
                        <h6>And that’s KSM-66.</h6>
                    </div>
                </div>
                <div class="ksm-section clearfix">
                    <div class="col-sm-4">
                        <div class="ksmimgd">
                            <img src="/css/ashwagandha.png">
                        </div>
                    </div>
                    <div class="col-sm-8">
                        <div class="ksmtext">
                            <div class="tsl-text">
                                <p> KSM-66 is made by a company called Ixoreal…</p>

                                <p><b>It’s a family owned business with its main office in India where Withania Somnifera <br> grows.
                                    </b></p>
                                <p>And unlike most companies in the nutrition space, they ONLY have one focus. <b>To produce the purest, most effective Withania Somnifera on the planet.</b></p>

                                <p>They even<b> won the Sports Nutrition Ingredient of the Year award in 2018.</b></p>

                                <p>KSM-66 was created through a process that took <b>14 years of research and development to create and refine...</b></p>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="ksm-result clearfix">
                    <h6>And the result was the best Withania Somnifera extract on the world market today in the sense that it is <br>the highest concentration full-spectrum extract available.</h6>
                </div>
            </div>
        </div>
    </div>
    <div class="section32">
        <div class="container">
            <div class="row">
                <div class="evalatedbeen clearfix">
                    <div class="evalatedbeenhad">
                        <h5>In fact, KSM-66 has been evaluated in 22 human clinical trials.</h5>
                    </div>
                  
                    <div class="evalatedbeentext">
                        <div class="tsl-text">
                            <p> All with major academic and research institutes. And every clinical study was what’s known as a randomized, double-blind and placebo-controlled.</p>

                            <p>The <b>“Gold Standard”</b> in clinical research.</p>

                            <p>And these studies weren’t only about cortisol and thyroid function...</p>

                            <p>KSM-66 was also shown to:</p>

                        </div>
                    </div>
                </div>
                <div class="evalatedbeen-section clearfix">
                    <div class="col-sm-4">
                        <div class="evalatedbox">
                            <div class="evalatedimg">
                                <img src="/css/menrun.png">
                            </div>
                            <div class="evalatedsup">
                                <p>
                                    <b>Support cardiorespiratory <br>endurance.</b>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="evalatedbox">
                            <div class="evalatedimg">
                                <img src="/css/mengyms.png">
                            </div>
                            <div class="evalatedsup">
                                <p><b>Improve muscle mass and <br>strength. </b></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="evalatedbox">
                            <div class="evalatedimg">
                                <img src="/css/looks_mens.png">
                            </div>
                            <div class="evalatedsup">
                                <p><b>And it has anti-aging benefits.</b></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="evalatedprob clearfix">
                    <p><b>So it’s probably easy to see why I’m such a fan of KSM-66…</b></p>
                </div>
            </div>
        </div>
    </div>
    <div class="section33 hero8">
        <div class="container">
            <div class="row">
                <div class="bioavailable-section">
                    <div class="bioavailablel-list">
                        <ul>
                            <li>KSM-66 is the highest concentration, most bioavailable full-spectrum root extract on the market today.</li>
                            <li>It’s Withania Somnifera root extract with the most extensive set of research studies and clinical trials.</li>
                            <li>KSM-66’s maker is the only Withania Somnifera manufacturer in the world with its own farms, production facilities, testing laboratories, research center and distribution.</li>
                            <li>And KSM-66 is the botanical with the highest number of certifications.</li>
                            <li>It’s manufacturing process has gone through the most extensive inspections and safety assessments in the industry…</li>
                            <li>It’s 100% USDA Organic, Non-GMO…</li>
                            <li>And it's gluten free.</li>
                        </ul>
                    </div>
                    <div class="bioavailablehonest">
                        <p><b>Honestly, I can’t imagine why anyone would want to take anything else.</b></p>
                    </div>
                    <div class="bioavailableprob">
                        <h6>The problem is…</h6>
                    </div>
                    <div class="bioavailableksm">
                        <p><b>The company that makes KSM-66…</b></p>
                    </div>
                    <div class="bioavailabledoes">
                        <h6>Doesn’t sell it directly to the public.</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section34 hero14">
        <div class="container">
            <div class="row">
                <div class="supplement-section">
                    <div class="supplement-box">
                        <div class="supplement-heading">
                            <h5>Instead, only a select group of supplement <br>manufacturers are able to get access to KSM-66.…</h5>
                        </div>
                        <div class="supplement-inner">
                            <div class="tsl-textc">
                                <p><b>Which is why…</b></p>

                                <p>From the moment I first heard about KSM-66…</p>

                                <p>I knew that<b> it was URGENT that I find a way to make this available to every woman.</b></p>

                                <p><b>And when I discovered how</b> <span class="lightson">Withania Somnifera</span></p>

                            </div>
                            <div class="supplement-list">
                                <ul>
                                    <li>lowers cortisol…</li>
                                    <li>How it can heal your thyroid and reset your metabolism....</li>
                                    <li>And how it can put your body into fat burning overdrive and keep it there.</li>
                                </ul>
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
                        <h5>I knew immediately that this was one of the <br> <span class="pinkbg">most exciting weight loss discoveries of our lifetime.</span></h5>
                    </div>
                    <div class="knew-text">
                        <div class="tsl-text">
                            <p>Which is why about a year ago, <b>I contacted the makers of KSM-66…</b></p>

                            <p>And for months I negotiated with them around the clock to get the very best price on this game-changing, and normally super-expensive ingredient…</p>

                            <p>Then I got together with my team of researchers and formulators and we got to work building something truly special.</p>

                            <p>When we started we had a simple goal…</p>

                            <p><b>Create the most powerful thyroid healing and metabolism boosting supplement to ever reach the public…
                                </b></p>
                            <p>Make sure it contained a clinically supported <b>dosage of 100% genuine KSM-66…</b></p>

                            <p>Then add in a special blend of additional, clinically supported <b>thyroid healing and metabolism boosting ingredients…</b></p>

                            <p>So that we could take the cortisol lowering power of KSM-66… And put it into overdrive.</p>


                        </div>
                        <div class="esay-section">
                            <div class="tsl-textc">

                                <p><span class="eayyy">It wasn’t easy…</span></p>
                                <p>In fact, we went through dozens of potential formulas…<br> And spent hundreds-of-thousands-of-dollars on research, development, and manufacturing…</p>

                                <p>But finally, after a fortune spent and many sleepless nights…</p>

                                <p class="finldid"><b>We finally did it…</b></p>

                                <p class="someproud"><b>We had something we were extremely proud of…</b></p>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section36">
        <div class="container">
            <div class="row">
                <div class="thyrozin-bottles">
                    <div class="thyrozin-bottlesinner">
                        <div class="thyrozincall">
                            <h4>And we call it Thyrozine…</h4>
                        </div>
                        <div class="thyrozinimg">
                            <img src="/css/sixbottle.png">
                        </div>
                        <div class="thyrozintxt">
                            <div class="tsl-textc">
                                <p>Every bottle of Thyrozine is made right here, in the United States…</p>

                                <p>In a state-of-the-art facility that’s GMP Certified…</p>

                                <p><b>And we formulated Thyrozine to:</b></p>

                            </div>
                        </div>
                        <div class="thyrozinlist">
                            <ul>
                                <li>Reduce circulating levels of cortisol while naturally stimulating the production of T4 and T3. </li>
                                <li>Reset the HPA Axis.</li>
                                <li>And reverse Thyroid Resistance.</li>
                            </ul>
                        </div>
                    </div>

                    <div class="thyrozintimes">
                        <div class="thyrozinshort">
                            <h5>In the short time since we released Thyrozine to the public,<br> it’s already been used by thousands of men…
                            </h5>
                        </div>
                        <div class="thyrozinwight">
                            <p>And while weight loss goals, fitness and health goals do vary…</p>

                            <p>What we’ve seen so far in terms of <b>results have been absolutely incredible.</b> <span class="smilyicons"> <img src="/css/love.svg"></span></p>

                            <p>And because we wanted to make Thyrozine the absolute best natural thyroid supplement on the market…</p>
                        </div>
                        <div class="thyrozinwighthead">
                            <h6>Addressing all of the issues associated with thyroid and adrenal function,<br> metabolism and fat burning…</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
   
   
   <div class="section37">
        <div class="container">
            <div class="row">
            <div class="ingradients-sections">
            <div class="ingradients-headinds clearfix">
                <h5>The ingredients</h5>
                <p>We added an additional 12 powerful thyroid healing ingredients to our formulation.</p>
            </div>
            <div class="ingradients-boxs clearfix">
                <div class="col-sm-4">
                    <div class="ingradients-box">
                        <div class="ingradients-imgs">
                            <img src="/css/Laminaria.png">
                        </div>
                        <div class="ingradients-texts">
                            <div class="ingradients-head">
                                <h6>laminaria digitata</h6>
                                <p>Your thyroid gland senses it as a super iodine and absorbs it faster than ordinary iodine supplements.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                  <div class="col-sm-4">
                    <div class="ingradients-box">
                        <div class="ingradients-imgs">
                            <img src="/css/Laminaria2.png">
                        </div>
                        <div class="ingradients-texts">
                            <div class="ingradients-head">
                                <h6>Blueberry Leaf Extract</h6>
                                <p>It is a thyroid scrubber. It can help destroy the free radicals and toxins doing damage to your thyroid gland.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                  <div class="col-sm-4">
                    <div class="ingradients-box">
                        <div class="ingradients-imgs">
                            <img src="/css/Laminaria3.png">
                        </div>
                        <div class="ingradients-texts">
                            <div class="ingradients-head">
                                <h6>L-selenomethionine</h6>
                                <p>It is essential for the conversion of T4 into Free T3. It may also help limit damage to thyroid tissue due to that inflammation.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
              <div class="ingradients-boxs clearfix">
                <div class="col-sm-4">
                    <div class="ingradients-box">
                        <div class="ingradients-imgs">
                            <img src="/css/Laminaria4.png">
                        </div>
                        <div class="ingradients-texts">
                            <div class="ingradients-head">
                                <h6>amino acid L-tyrosine</h6>
                                <p>L-tyrosine is the amino acid used by your thyroid to make T4 and T3. It is also required to produce vital neuro-transmitters, including your body's natural feel good drug dopamine. </p>
                            </div>
                        </div>
                    </div>
                </div>
                
                  <div class="col-sm-4">
                    <div class="ingradients-box">
                        <div class="ingradients-imgs">
                            <img src="/css/Laminaria5.png">
                        </div>
                        <div class="ingradients-texts">
                            <div class="ingradients-head">
                                <h6>Bladderwrack</h6>
                                <p>It help support healthy thyroid function as well as it has powerful potential for weight loss, bone health, and hormonal balance too.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                  <div class="col-sm-4">
                    <div class="ingradients-box">
                        <div class="ingradients-imgs">
                            <img src="/css/Laminaria6.png">
                        </div>
                        <div class="ingradients-texts">
                            <div class="ingradients-head">
                                <h6>Selenium and Zinc</h6>
                                <p>The majority of Americans are deficient in at least one of them. Without Selenium and Zinc it doesn’t matter how much T3 or T4 your body is making.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
              <div class="ingradients-boxs clearfix">
                <div class="col-sm-4">
                    <div class="ingradients-box">
                        <div class="ingradients-imgs">
                            <img src="/css/Laminaria7.png">
                        </div>
                        <div class="ingradients-texts">
                            <div class="ingradients-head">
                                <h6>Vitamin D3</h6>
                                <p>Low levels of vitamin D may play a role in thyroid disorders. There is link between vitamin D deficiency and autoimmune thyroid disorders.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                  <div class="col-sm-4">
                    <div class="ingradients-box">
                        <div class="ingradients-imgs">
                            <img src="/css/Laminaria8.png">
                        </div>
                        <div class="ingradients-texts">
                            <div class="ingradients-head">
                                <h6>Coleus Forskohlii</h6>
                                <p>Coleus Forskohlii does is it activates an enzyme in your cells called adenylate cyclase, which can increase your cAMP (c - A- M- P) levels.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                  <div class="col-sm-4">
                    <div class="ingradients-box">
                        <div class="ingradients-imgs">
                            <img src="/css/Laminaria9.png">
                        </div>
                        <div class="ingradients-texts">
                            <div class="ingradients-head">
                                <h6>Guggul gum extract</h6>
                                <p>It is an Indian herb that boosts your thyroid and lowers your cholesterol and therapeutic doses of Vitamin A and Vitamin E.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
            </div>
        </div>
    </div>

    <div class="section38">
        <div class="container">
            <div class="row">
            </div>
        </div>
    </div>
    <div class="section39 hero10">
        <div class="container">
            <div class="row">
                <div class="powerful-sections">
                    <div class="powerful-heading">
                        <h5>You’ll find all <span class="pinkbg">12 of these powerful thyroid healing nutrients</span> <br> along with KSM - 66 inside Thyrozine.</h5>
                    </div>
                    <div class="powerfultexs">
                        <div class="tsl-textc">
                            <p> Now here's something else that's very important for you to know. Unlike many other supplements, <b>the ingredients in Thyrozine are <br> always the highest quality.</b></p>

                            <p>They are the most potent forms available on the market today and are combined at the optimal dosages shown to be <b>the most <br> effective for maximum fat loss, energy production, and glandular nourishment.</b></p>

                            <p>This is super important, and I emphasize it because quality ingredients at sufficient dosages are very expensive. </p>

                            <p>As a result, many supplement manufacturers cut corners. </p>

                            <p>That's something I am never willing to do.</p>

                            <p><b>Inside Thyrozine, you'll find only the very best of what nature has to offer.</b></p>

                            <p>My team includes some of the most respected and accomplished formulators and scientists in the world, so believe me when I say, <br> they get what works and what doesn't. </p>

                            <p>I've seen the results both in my clients and in myself firsthand, and that's one of the reasons I'm so fanatical about supplements, safety and quality.</p>

                            <p><b>You'll be receiving the most cutting edge and scientifically supported thyroid supplement in the world with verified purity and <br> authenticity of every ingredient that goes into the making of Thyrozine.</b></p>

                            <p>And just so you know...I also insist on independent laboratory testing as well for every batch of Thyrozine. </p>
                            <p>Simply put, if it's not on the label, it's not in Thyrozine, and if it is on the label, that's exactly what you get.</p>
                        </div>
                        <div class="wondering">
                            <h6>By now, you’re probably wondering…</h6>
                        </div>
                    </div>
                    <div class="qustionmarks">
                        <img src="/css/grquestionmark.svg">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section40">
        <div class="container">
            <div class="row">
                <div class="yourself-sections">
                    <div class="get-thyox">
                        <h5>How can you get Thyrozine for yourself?</h5>
                    </div>
                    <div class="yourself-inner">
                        <div class="alongtx">
                            <h6>Along with how often you should take Thyrozine for the best results possible?</h6>
                        </div>
                        <div class="along-iner">
                            <div class="tsl-textc">
                                <p> To be completely frank, it can be very difficult for most men to get their hands on Thyrozine.<br> The reason why is that the <b>star ingredient KSM - 66… Is in extremely high demand.</b> Which means, it can take several <br> months to make each batch of Thyrozine.</p>

                                <p>Plus that’s not even mentioning the fact that <b>many health experts across the U.S. are now ordering Thyrozine in bulk…</b></p>

                                <p>Then recommending this breakthrough to their female clients.<br>

                                    And <span class="demondpink">as demand continues to increase for Thyrozine… It puts an even greater strain on production…</span></p>
                                <p><b>Which means more often than not, we don’t have any Thyrozine in stock. </b> With that being said however… I couldn’t live <br> with myself if I didn’t give you the opportunity to try Thyrozine as fast as possible.
                                </p>

                            </div>
                        </div>
                        <div class="formulations">
                            <div class="formulationstext">
                                <p>When I first started using this formulation</p>
                            </div>
                            <div class="formulations-list">
                                <ul>
                                    <li>within a week <b>it felt like a light switch had been turned back on inside my body…</b></li>
                                    <li><b>The excess weight started to magically melt away.</b></li>
                                    <li>Not to mention <b>my energy was improving, the stress and worry started to disappear and my brain became super sharp…</b></li>

                                </ul>
                            </div>
                            <div class="formulations-botm">
                                <p>But my story is nothing compared to many of the thousands of men who’ve already tried Thyrozine.</p>
                            </div>
                        </div>
                        <div class="formulationshading">
                            <h6>And when I hear their stories it reminds me of just how important it is to get Thyrozine into the hands of every man who needs it.</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="section41">
        <div class="container-fluid">
            <div class="row">
                <div class="sharingver">
                    <h5>Which is why I’m sharing this very special and extremely <br>limited-time opportunity. </h5>
                </div>
            </div>
        </div>
    </div>
    <div class="section42 hero11 ">

        <div class="container">
            <div class="row">
                <div class="moments-section">
                    <div class="momenttxt">
                        <div class="tsl-textc">

                            <p>I’ll explain how it works in just a moment…</p>

                            <p>But first, let me answer your second question…</p>

                        </div>
                    </div>
                    <div class="optentext">
                        <div class="tsl-textc">
                            <p class="shoilsh"><b>How often should you take Thyrozine for the best results?</b></p>

                            <p>That part is pretty straightforward…</p>

                            <p><b>Each bottle of Thyrozine comes with sixty easy-to-swallow capsules… <br>And you just take two capsules per day for at least 30 days.</b></p>


                            <p>Now the reason it’s important to take Thyrozine for at least 30 days… <br>Is because your thyroid and adrenal glands have probably<br> undergone decades of wear-and-tear...</p>
                            <p>And undoing all of that isn’t going to happen overnight.</p>

                        </div>
                    </div>
                    <div class="momenttxts">
                        <div class="tsl-textc">

                            <p>In other words…</p>

                            <p class="whileyous"><b>While you’ll probably start noticing amazing results with Thyrozine right away…</b></p>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="section43">
        <div class="container">
            <div class="row">
                <div class="discover-haviing clearfix">
                    <div class="discover-head">
                        <h5>You’ll probably also discover that you’re having an easier <br> time <span class="pinkbg">burning unwanted body fat…</span></h5>
                    </div>
                    <div class="discover-parts clearfix">
                        <div class="col-sm-4">
                            <div class="discoverbox">
                                <div class="discoverimg">
                                    <img src="/css/yogamen.svg">
                                </div>
                                <div class="discover-text">
                                    <p> your energy is <br>increasing <br>dramatically…</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="discoverbox">
                                <div class="discoverimg">
                                    <img src="/css/menhead.svg">
                                </div>
                                <div class="discover-text">
                                    <p>You’re sleeping<br> better…</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="discoverbox">
                                <div class="discoverimg">
                                    <img src="/css/clouds.svg">
                                </div>
                                <div class="discover-text">
                                    <p>And that your brain <br>fog is lifting.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="discoverwithn clearfix">
                        <div class="tsl-textc">
                            <p> All within the first weeks of taking this breakthrough thyroid supplement... Over time all of these results will only amplify and become even more powerful.</p>

                            <p>This is especially true because <b>Thyrozine helps to eliminate Thyroid Resistance</b>  inside your body…</p>

                            <p><b>Rejuvenating your thyroid AND your adrenal glands</b> from the ground up… And <b>undoing years of dysfunction.</b></p>


                        </div>
                    </div>

                    <div class="redommendd clearfix">
                        <div class="recoment-get">
                            <p> That’s why I recommend you get at least 3 bottles of Thyrozine at a time…</p>

                            <p>And 6 bottles if you want to get the absolute maximum benefits…</p>

                            <p>Then take it for at least 90 days. </p>

                        </div>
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
                        <h5>And with that being said, let me go ahead and tell you <br> <span class="pinkbg">how you can get your hands on Thyrozine today…</span></h5>
                    </div>
                    <div class="beingsaid-texts">
                        <p>During this limited window of time where we are guaranteed to have bottles in stock.</p>
                    </div>
                    <div class="beingsaid-head">
                        <h6>Please note that Thyrozine is only available on this website…</h6>
                    </div>
                    <div class="beingsaidimg">
                        <img src="/css/singlebottles.png">
                    </div>
                    <div class="beingsaid-head">
                        <div class="tsl-textc">
                            <p>And only while there are supplies in stock, and we’re able to keep offering Thyrozine to the public. </p>

                            <p>Now as you can probably guess...</p>

                        </div>
                    </div>
                    <div class="dwon-arwo">
                        <img src="/css/grdownarrow.svg">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section45 hero12">
        <div class="container">
            <div class="row">
                <div class="lawyer-section">
                    <div class="tsl-textc">
                        <p>The lawyers and executives at many of the nation’s top pharmaceutical companies HATE Thyrozine.</p>

                        <p>They’re furious because they know that if you take this breakthrough supplement…</p>

                        <p><b>And boost both your thyroid, heal your adrenal glands and rev up your metabolism for good…</b></p>

                        <p><b>It means you’ll stop spending thousands of dollars each year on their synthetic products. </b></p>

                        <p>As a result of this, there is mounting legal pressure to stop offering Thyrozine to the public…</p>

                        <p>And while we’re fighting a never-ending battle for our Freedom of Speech to share this with others…</p>



                    </div>
                    <div class="putshoul">
                        <h6>You should not put off this chance to get Thyrozine for yourself and your loved ones right away.</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="section46">
        <div class="container">
            <div class="row">
                <div class="belivecould-section clearfix">
                    <div class="powerful-heading">
                        <h5>I truly believe <span class="pinkbg">Thyrozine</span> could be <br> the <span class="pinkbg">life-changer </span>you’ve been praying for…</h5>
                    </div>
                </div>
                <div class="supporthunder clearfix">
                    <div class="col-sm-8">
                        <div class="supp-product">
                            <div class="tsl-text">
                                <p> Because while there are hundreds of thyroid support products out there…</p>

                                <p><b>I simply don’t believe that any of those come close to Thyrozine...</b></p>

                                <p>For example, you could continue <b>trying every new “fad” diet</b> that comes along…</p>

                                <p><b>Starving yourself, cutting out carbs, and avoiding all the foods you love…</b></p>

                                <p class="butsbo">But we both know <b>that doesn’t work...not long term</b> anyway.</p>
                            </div>

                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="crosss-bottle">
                            <img src="/css/crassbottles.png">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="section47">
        <div class="container-fluid">
            <div class="row">
               <div class="resandhhhh">
                   <div class="ressonsdd">
                    <h5>I mean there’s a reason </h5>
               </div>
                <div class="reasons">
                  
                    <h5><span class="whitebg">the average American fails 96% of the time  <br> when it comes to weight loss.</span></h5>
                </div>
               </div>
            </div>
        </div>
    </div>
    <div class="section48 herosd">
        <div class="container">
            <div class="row">
                <div class="enougt-section">
                    <div class="col-sm-8">
                        <div class="enougtleft">
                            <div class="enouht-list">
                                <ul>
                                    <li>It’s NOT because you’re not working out hard enough.</li>
                                    <li>It’s NOT because you don’t really want to lose weight.</li>
                                    <li>And it’s NOT because you lack the willpower to stick it out….</li>
                                </ul>
                            </div>
                            <div class="until-heading">
                                <h6>It’s because until you reverse thyroid resistance…</h6>
                            </div>
                            <div class="simplydoes">
                                <div class="tsl-text">
                                    <p>It simply doesn’t matter how much you diet…or even if you spend countless hours on the treadmill at the gym…</p>

                                    <p>The weight you lose will always come back.</p>

                                    <p>And let’s face it...<b>weight loss is just ONE of the issues.</b></p>

                                </div>
                            </div>
                        </div>
                    </div>
                   
                </div>
            </div>
        </div>
    </div>

    <div class="section49">
        <div class="container">
            <div class="row">
                <div class="swings-section">
                    <div class="col-sm-6">
                        <div class="swings-left">
                            <img src="/css/head_downs.png">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="swings-right">
                            <div class="swings-text">
                                <div class="swingsabout">
                                    <h6>What about the mood swings…the energy crashes…the brain fog…and the poor sleep?</h6>
                                </div>
                                <div class="tsl-textc">
                                    <p>All of those things are being <b>caused by <br>your dysfunctional thyroid</b> too…</p>

                                    <p>And no salad…personal trainer…<br>or hours on an exercise bike is going to fix that.</p>

                                </div>
                                <div class="swingspinks">
                                    <h6>What you need is a total thyroid and metabolism <br>solution. </h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="section50">
        <div class="container">
            <div class="row">
                <div class="glands-section">
                    <div class="glandstext">
                        <div class="tsl-textc">
                            <p><b>Something that rejuvenates both your thyroid AND your adrenal glands…</b></p>

                            <p><b>And then supports healthy function for both on an ongoing basis. </b></p>

                        </div>
                        <div class="glandsrember">
                            <p>Remember: when you have a healthy thyroid and your adrenals are working properly…</p>
                        </div>
                        <div class="glands-list">
                            <ul>
                                <li>Your metabolism burns fat and calories the way it was intended to…</li>
                                <li>Your brain gets the energy it needs to be sharp…</li>
                                <li>You sleep like a BABY because your hormones are in balance…</li>
                                <li>And your life becomes so much better.</li>
                                <li>And considering that Thyrozine is the only supplement on the market that truly does support both your thyroid AND your adrenal health…</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="section51">
        <div class="container">
            <div class="row">
                <div class="undertands-section">
                    <div class="undertandtext">
                       <h6 class="listper"> You can understand why we originally planned on offering it for <span class="perbtls">$149 per bottle.</span></h6>
                        <div class="tsl-textc">
                            

                            <p>In fact, I STILL think that’s extremely reasonable…</p>

                            <p> when I first began to experience the effects of thyroid resistance... I would have paid 10x that amount just to feel normal again…</p>

                            <p>And that’s in addition to <b>the fact that once your thyroid, adrenals, and metabolism are restored… And you’re losing weight and reclaiming your health…</b></p>

                            <p><b>There’s a good chance you’ll end up saving THOUSANDS of dollars a year on related health care costs.</b></p>

                            <p>And that’s not even taking into consideration the benefits to your quality of life...</p>

                        </div>
                    </div>
                </div>

                <div class="mirror-section">
                   
                    <div class="col-sm-7">
                        <div class="mirro-rights">
                            <div class="tsl-text">
                                <p>Including <b>being able to look in a mirror and feeling delighted that your midsection looks flatter and toner than it has in years…</b></p>

                                <p><b>Or sitting down to a healthy meal with your family and realizing that you feel sharp, relaxed and completely present in the moment…</b></p>

                                <p><b>And that you can’t remember the last time you had a “down-day” ...</b></p>

                                <p>In many respects, both your thyroid AND your adrenal glands really do hold the keys to feeling more like your old self…</p>

                                <p>And yes, <b>I do think that feeling of turning back the clock 10, 15, or even 20 years is worth $149.</b> </p>

                                <p>But with that being said…</p>


                            </div>
                        </div>
                    </div>
                     <div class="col-sm-5">
                        <div class="mirro-lefts">
                            <img src="/css/happy_man.png">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section52">
        <div class="container">
            <div class="row">

                <div class="goingsomrting-section clearfix">
                    <div class="goingsomrting-heading">
                        <h5>I’m going to do something a little different<br> today and give you an exclusive <br><span class="pinkbg">discount on Thyrozine.</span></h5>
                    </div>
                    <div class="goingsomrting-text">
                        <div class="tsl-text">
                            <p>This is going to save you a TON of money… And the only reason this is possible…</p>

                            <p>Is because I want to offer you the biggest discount ever on Thyrozine right now…</p>

                            <p>Over the years, we’ve had numerous requests to come up with a natural way to help men overcome thyroid resistance.</p>

                            <p>Well, now we have. And I want to get Thyrozine into the hands of as many men as possible.</p>

                            <p>So here’s how your discount works… Right now, when you decide to invest in Thyrozine …</p>

                            <p class="wonnetd"><b>You won’t need to pay $149…or even $99.</b></p>

                            <p>Instead, when you select your package of Thyrozine from down below…</p>

                            <p>You’ll have your bottles shipped to your door for just <b class="perbo">$49 per bottle.</b></p>

                        </div>
                    </div>

                    <div class="tabless-sections clearfix">
                        <div id="offer-div" class="desktop-tables">
                            <div class="table-section">
                                <div class="col-sm-4 fistbottle">
                                    <div class="price-box">
                                        <div class="tb-name">
                                            <h3>SAMPLER PACKAGE</h3>
                                        </div>
                                        <div class="boder-img">
                                            <img src="/css/bottle_arrow.svg" style="width:100%;">
                                            <div class="centered">
                                                <p>1 Bottle</p>
                                                <h3>30 DAY SUPPLY</h3>
                                            </div>
                                        </div>

                                        <div class="bottle-img">
                                            <img src="/css/1_Bottle.png">
                                            <div class="top-left">
                                                <img src="/css/you_save1.svg">
                                            </div>
                                        </div>
                                        <div class="price-cut">
                                            <h4>Regular Price:$89</h4>
                                            <div class="cut-line"></div>
                                            <h3>Sale Price:$49</h3>
                                        </div>
                                        <div class="price-each">
                                            <h3>$49.00 PER BOTTLE</h3>
                                        </div>

                                        <div class="free-shop clearfix">
                                            <div class="left-free">
                                                <div class="freeimg">
                                                    <img src="/css/iconfrees.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>FREE Shipping (USA Only)</p>
                                                </div>
                                            </div>

                                            <div class="right-day">
                                                <div class="freeimg">
                                                    <img src="/css/savgurtantee.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>60 Day Money Back Guarantee</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="add-btns clearfix">
										<a href="javascript:;" onclick="addItemredirect('jsondata1',  '<?= urlencode($utmvar)?>'); openModal('vsl_optin_ns.php')" "=""><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart</a>
                                       
                                        </div>
                                        <div class="card-icons">
                                            <img src="/css/carddetals.svg">
                                        </div>
                                    </div>
                                </div>


                                <div class="col-sm-4 bestsller">
                                    <div class="price-box">
                                        <div class="tb-name">
                                            <h3>BEST SELLER</h3>
                                        </div>
                                        <div class="boder-img">
                                            <img src="/css/bottle_arrows.svg" style="width:100%;">
                                            <div class="centered">
                                                <p>6 Bottle</p>
                                                <h3>6 MONTH SUPPLY</h3>
                                            </div>
                                        </div>

                                        <div class="bottle-img">
                                            <img src="/css/6_Bottle.png">
                                            <div class="top-left">
                                                <img src="/css/you_save6.svg">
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
                                                    <img src="/css/iconfrees.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>FREE Shipping (USA Only)</p>
                                                </div>
                                            </div>

                                            <div class="right-day">
                                                <div class="freeimg">
                                                    <img src="/css/savgurtantee.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>60 Day Money Back Guarantee</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="add-btns clearfix">
                                   <a href="javascript:;" onclick="addItemredirect('jsondata6',  '<?= urlencode($utmvar)?>'); openModal('vsl_optin_ns.php')" "=""><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart</a>
                                        </div>
                                        <div class="card-icons">
                                            <img src="/css/carddetals.svg">
                                        </div>
                                    </div>
                                </div>


                                <div class="col-sm-4 fistbottle">
                                    <div class="price-box">
                                        <div class="tb-name">
                                            <h3>MOST POPULAR</h3>
                                        </div>
                                        <div class="boder-img">
                                            <img src="/css/bottle_arrowss.svg" style="width:100%;">
                                            <div class="centered">
                                                <p>3 Bottle</p>
                                                <h3>90 DAY SUPPLY</h3>
                                            </div>
                                        </div>

                                        <div class="bottle-img">
                                            <img src="/css/3_Bottles.png">
                                            <div class="top-left">
                                               <img src="/css/you_save3.svg">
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
                                                    <img src="/css/iconfrees.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>FREE Shipping (USA Only)</p>
                                                </div>
                                            </div>

                                            <div class="right-day">
                                                <div class="freeimg">
                                                    <img src="/css/savgurtantee.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>60 Day Money Back Guarantee</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="add-btns clearfix">
										<a href="javascript:;" onclick="addItemredirect('jsondata3',  '<?= urlencode($utmvar)?>'); openModal('vsl_optin_ns.php')" "=""><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart</a>
                                       
                                        </div>
                                        <div class="card-icons">
                                            <img src="/css/carddetals.svg">
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>


                        <div id="offer-div2" class="mobile-tables">
                            <div class="table-section">

                                <div class="col-sm-4 bestsller">
                                    <div class="price-box">
                                        <div class="tb-name">
                                            <h3>BEST SELLER</h3>
                                        </div>
                                        <div class="boder-img">
                                            <img src="/css/bottle_arrows.svg" style="width:100%;">
                                            <div class="centered">
                                                <p>6 Bottle</p>
                                                <h3>6 MONTH SUPPLY</h3>
                                            </div>
                                        </div>

                                        <div class="bottle-img">
                                            <img src="/css/6_Bottle.png">
                                            <div class="top-left">
                                                <img src="/css/you_save6.svg">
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
                                                    <img src="/css/iconfrees.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>FREE Shipping (USA Only)</p>
                                                </div>
                                            </div>

                                            <div class="right-day">
                                                <div class="freeimg">
                                                    <img src="/css/savgurtantee.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>60 Day Money Back Guarantee</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="add-btns clearfix">
										<a href="javascript:;" onclick="addItemredirect('jsondata6',  '<?= urlencode($utmvar)?>'); openModal('vsl_optin_ns.php')" "=""><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart</a>
                                           
                                        </div>
                                        <div class="card-icons">
                                            <img src="/css/carddetals.svg">
                                        </div>
                                    </div>
                                </div>


                                <div class="col-sm-4 fistbottle">
                                    <div class="price-box">
                                        <div class="tb-name">
                                            <h3>MOST POPULAR</h3>
                                        </div>
                                        <div class="boder-img">
                                            <img src="/css/bottle_arrowss.svg" style="width:100%;">
                                            <div class="centered">
                                                <p>3 Bottle</p>
                                                <h3>90 DAY SUPPLY</h3>
                                            </div>
                                        </div>

                                        <div class="bottle-img">
                                            <img src="/css/3_Bottles.png">
                                            <div class="top-left">
                                                <img src="/css/you_save3.svg">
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
                                                    <img src="/css/iconfrees.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>FREE Shipping (USA Only)</p>
                                                </div>
                                            </div>

                                            <div class="right-day">
                                                <div class="freeimg">
                                                    <img src="/css/savgurtantee.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>60 Day Money Back Guarantee</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="add-btns clearfix">
                                            <a href="javascript:;" onclick="addItemredirect('jsondata3',  '<?= urlencode($utmvar)?>'); openModal('vsl_optin_ns.php')" "=""><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart &gt;</a>
                                        </div>
                                        <div class="card-icons">
                                            <img src="/css/carddetals.svg">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-4 fistbottle">
                                    <div class="price-box">
                                        <div class="tb-name">
                                            <h3>SAMPLER PACKAGE</h3>
                                        </div>
                                        <div class="boder-img">
                                            <img src="/css/bottle_arrow.svg" style="width:100%;">
                                            <div class="centered">
                                                <p>1 Bottle</p>
                                                <h3>30 DAY SUPPLY</h3>
                                            </div>
                                        </div>

                                        <div class="bottle-img">
                                            <img src="/css/1_Bottle.png">
                                            <div class="top-left">
                                               <img src="/css/you_save1.svg">
                                            </div>
                                        </div>
                                        <div class="price-cut">
                                            <h4>Regular Price:$89</h4>
                                            <div class="cut-line"></div>
                                            <h3>Sale Price:$49</h3>
                                        </div>
                                        <div class="price-each">
                                            <h3>$49.00 PER BOTTLE</h3>
                                        </div>

                                        <div class="free-shop clearfix">
                                            <div class="left-free">
                                                <div class="freeimg">
                                                    <img src="/css/iconfrees.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>FREE Shipping (USA Only)</p>
                                                </div>
                                            </div>

                                            <div class="right-day">
                                                <div class="freeimg">
                                                    <img src="/css/savgurtantee.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>60 Day Money Back Guarantee</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="add-btns clearfix">
                                         <a href="javascript:;" onclick="addItemredirect('jsondata1',  '<?= urlencode($utmvar)?>'); openModal('vsl_optin_ns.php')" "=""><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart</a>
                                        </div>
                                        <div class="card-icons">
                                            <img src="/css/carddetals.svg">
                                        </div>
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>

                    <div class="metabolism-start clearfix">
                        <div class="tsl-textc">
                            <p> And that’s just the start. </p>

                            <p>You see: I understand that fixing thyroid, your adrenal glands, and your metabolism…</p>

                            <p>Along with burning away body fat and increasing energy… Is something that’s not just important to you… <br>It’s vital to you living your best life.
                            </p>
                            <p>And because there are long stretches of time where Thyrozine isn’t available...I’ve gone ahead and created a <br> <span class="spcl">special discounted package plan…</span></p>

                            <p>Where you can get <b>6 bottles of Thyrozine…</b></p>

                            <p>For only <b>$29 per bottle…</b></p>

                            <p>Which is an immediate savings of $100 per bottle…</p>

                            <p>And a total savings of $600. </p>



                        </div>
                        <div class="metabolism-starthead">
                            <h6>This special discounted package is only being offered to you through<br> this website however…</h6>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="section53">
        <div class="container">
            <div class="row">
                <div class="nation-part">
                    <div class="nation-truth">
                        <h5>As part of our national Truth About Metabolism Initiative…</h5>
                    </div>
                    <div class="nation-inters">
                        <div class="tsl-textc">
                            <p> And only while supplies last.</p>

                            <p>Plus,<b> when you choose one of our multi-bottle packages you’ll also get free shipping today, which is another $9.99 value…</b></p>

                            <p class="butboth">But both this special multi-bottle discount and the free shipping are limited.</p>

                            <p>The next time we run out of bottles of Thyrozine, it could take up to three months before there’s another batch available…</p>

                            <p><b>So choose your discounted package of Thyrozine from below right now…</b></p>
                            <p>And get started with your order.</p>

                        </div>
                    </div>

                         <div class="tabless-sections clearfix">
                        <div id="offer-div" class="desktop-tables">
                            <div class="table-section">
                                <div class="col-sm-4 fistbottle">
                                    <div class="price-box">
                                        <div class="tb-name">
                                            <h3>SAMPLER PACKAGE</h3>
                                        </div>
                                        <div class="boder-img">
                                            <img src="/css/bottle_arrow.svg" style="width:100%;">
                                            <div class="centered">
                                                <p>1 Bottle</p>
                                                <h3>30 DAY SUPPLY</h3>
                                            </div>
                                        </div>

                                        <div class="bottle-img">
                                            <img src="/css/1_Bottle.png">
                                            <div class="top-left">
                                                <img src="/css/you_save1.svg">
                                            </div>
                                        </div>
                                        <div class="price-cut">
                                            <h4>Regular Price:$89</h4>
                                            <div class="cut-line"></div>
                                            <h3>Sale Price:$49</h3>
                                        </div>
                                        <div class="price-each">
                                            <h3>$49.00 PER BOTTLE</h3>
                                        </div>

                                        <div class="free-shop clearfix">
                                            <div class="left-free">
                                                <div class="freeimg">
                                                    <img src="/css/iconfrees.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>FREE Shipping (USA Only)</p>
                                                </div>
                                            </div>

                                            <div class="right-day">
                                                <div class="freeimg">
                                                    <img src="/css/savgurtantee.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>60 Day Money Back Guarantee</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="add-btns clearfix">
                                         <a href="javascript:;" onclick="addItemredirect('jsondata1',  '<?= urlencode($utmvar)?>'); openModal('vsl_optin_ns.php')" "=""><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart</a>
                                        </div>
                                        <div class="card-icons">
                                            <img src="/css/carddetals.svg">
                                        </div>
                                    </div>
                                </div>


                                <div class="col-sm-4 bestsller">
                                    <div class="price-box">
                                        <div class="tb-name">
                                            <h3>BEST SELLER</h3>
                                        </div>
                                        <div class="boder-img">
                                            <img src="/css/bottle_arrows.svg" style="width:100%;">
                                            <div class="centered">
                                                <p>6 Bottle</p>
                                                <h3>6 MONTH SUPPLY</h3>
                                            </div>
                                        </div>

                                        <div class="bottle-img">
                                            <img src="/css/6_Bottle.png">
                                            <div class="top-left">
                                                <img src="/css/you_save6.svg">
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
                                                    <img src="/css/iconfrees.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>FREE Shipping (USA Only)</p>
                                                </div>
                                            </div>

                                            <div class="right-day">
                                                <div class="freeimg">
                                                    <img src="/css/savgurtantee.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>60 Day Money Back Guarantee</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="add-btns clearfix">
                                          <a href="javascript:;" onclick="addItemredirect('jsondata6',  '<?= urlencode($utmvar)?>'); openModal('vsl_optin_ns.php')" "=""><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart</a>
                                        </div>
                                        <div class="card-icons">
                                            <img src="/css/carddetals.svg">
                                        </div>
                                    </div>
                                </div>


                                <div class="col-sm-4 fistbottle">
                                    <div class="price-box">
                                        <div class="tb-name">
                                            <h3>MOST POPULAR</h3>
                                        </div>
                                        <div class="boder-img">
                                            <img src="/css/bottle_arrowss.svg" style="width:100%;">
                                            <div class="centered">
                                                <p>3 Bottle</p>
                                                <h3>90 DAY SUPPLY</h3>
                                            </div>
                                        </div>

                                        <div class="bottle-img">
                                            <img src="/css/3_Bottles.png">
                                            <div class="top-left">
                                               <img src="/css/you_save3.svg">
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
                                                    <img src="/css/iconfrees.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>FREE Shipping (USA Only)</p>
                                                </div>
                                            </div>

                                            <div class="right-day">
                                                <div class="freeimg">
                                                    <img src="/css/savgurtantee.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>60 Day Money Back Guarantee</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="add-btns clearfix">
                                     <a href="javascript:;" onclick="addItemredirect('jsondata3',  '<?= urlencode($utmvar)?>'); openModal('vsl_optin_ns.php')" "=""><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart &gt;</a>
                                        </div>
                                        <div class="card-icons">
                                            <img src="/css/carddetals.svg">
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>


                        <div id="offer-div2" class="mobile-tables">
                            <div class="table-section">

                                <div class="col-sm-4 bestsller">
                                    <div class="price-box">
                                        <div class="tb-name">
                                            <h3>BEST SELLER</h3>
                                        </div>
                                        <div class="boder-img">
                                            <img src="/css/bottle_arrows.svg" style="width:100%;">
                                            <div class="centered">
                                                <p>6 Bottle</p>
                                                <h3>6 MONTH SUPPLY</h3>
                                            </div>
                                        </div>

                                        <div class="bottle-img">
                                            <img src="/css/6_Bottle.png">
                                            <div class="top-left">
                                                <img src="/css/you_save6.svg">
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
                                                    <img src="/css/iconfrees.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>FREE Shipping (USA Only)</p>
                                                </div>
                                            </div>

                                            <div class="right-day">
                                                <div class="freeimg">
                                                    <img src="/css/savgurtantee.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>60 Day Money Back Guarantee</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="add-btns clearfix">
                                        <a href="javascript:;" onclick="addItemredirect('jsondata6',  '<?= urlencode($utmvar)?>'); openModal('vsl_optin_ns.php')" "=""><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart</a>
                                        </div>
                                        <div class="card-icons">
                                            <img src="/css/carddetals.svg">
                                        </div>
                                    </div>
                                </div>


                                <div class="col-sm-4 fistbottle">
                                    <div class="price-box">
                                        <div class="tb-name">
                                            <h3>MOST POPULAR</h3>
                                        </div>
                                        <div class="boder-img">
                                            <img src="/css/bottle_arrowss.svg" style="width:100%;">
                                            <div class="centered">
                                                <p>3 Bottle</p>
                                                <h3>90 DAY SUPPLY</h3>
                                            </div>
                                        </div>

                                        <div class="bottle-img">
                                            <img src="/css/3_Bottles.png">
                                            <div class="top-left">
                                                <img src="/css/you_save3.svg">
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
                                                    <img src="/css/iconfrees.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>FREE Shipping (USA Only)</p>
                                                </div>
                                            </div>

                                            <div class="right-day">
                                                <div class="freeimg">
                                                    <img src="/css/savgurtantee.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>60 Day Money Back Guarantee</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="add-btns clearfix">
                                        <a href="javascript:;" onclick="addItemredirect('jsondata3',  '<?= urlencode($utmvar)?>'); openModal('vsl_optin_ns.php')" "=""><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart</a>
                                        </div>
                                        <div class="card-icons">
                                            <img src="/css/carddetals.svg">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-4 fistbottle">
                                    <div class="price-box">
                                        <div class="tb-name">
                                            <h3>SAMPLER PACKAGE</h3>
                                        </div>
                                        <div class="boder-img">
                                            <img src="/css/bottle_arrow.svg" style="width:100%;">
                                            <div class="centered">
                                                <p>1 Bottle</p>
                                                <h3>30 DAY SUPPLY</h3>
                                            </div>
                                        </div>

                                        <div class="bottle-img">
                                            <img src="/css/1_Bottle.png">
                                            <div class="top-left">
                                               <img src="/css/you_save1.svg">
                                            </div>
                                        </div>
                                        <div class="price-cut">
                                            <h4>Regular Price:$89</h4>
                                            <div class="cut-line"></div>
                                            <h3>Sale Price:$49</h3>
                                        </div>
                                        <div class="price-each">
                                            <h3>$49.00 PER BOTTLE</h3>
                                        </div>

                                        <div class="free-shop clearfix">
                                            <div class="left-free">
                                                <div class="freeimg">
                                                    <img src="/css/iconfrees.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>FREE Shipping (USA Only)</p>
                                                </div>
                                            </div>

                                            <div class="right-day">
                                                <div class="freeimg">
                                                    <img src="/css/savgurtantee.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>60 Day Money Back Guarantee</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="add-btns clearfix">
                                       <a href="javascript:;" onclick="addItemredirect('jsondata1',  '<?= urlencode($utmvar)?>'); openModal('vsl_optin_ns.php')" "=""><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart</a>
                                        </div>
                                        <div class="card-icons">
                                            <img src="/css/carddetals.svg">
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
    <div class="section54">
        <div class="container">
            <div class="row">
                <div class="wellbeing-section">
                    <div class="wellbeing-texts clearfix">
                        <div class="tsl-text">
                            <p>This is one of the smallest yet <b>most crucial investments you’ll ever make in your health and wellbeing.</b></p>
                            <p><b>A single bottle of Thyrozine will have you burning fat, noticing increased energy, and experiencing a better mood with less brain fog…</b></p>

                            <p>Three bottles will do the same thing, but on a much deeper level, leading to a major transformation in both your appearance and health…</p>

                            <p>And six bottles of Thyrozine will jumpstart your thyroid, your adrenal glands, and fire up your metabolism like nothing you’ve ever seen.</p>

                            <p>Reversing thyroid resistance for years to come.</p>

                            <p>So at this point, you’re probably wondering “how do I get started?”…</p>

                            <p>And the answer is to simply click on one of the packages you see below right now…</p>

                            <p>Then choose the amount of Thyrozine that’s right for you.</p>

                        </div>
                    </div>

          <div class="tabless-sections clearfix">
                        <div id="offer-div" class="desktop-tables">
                            <div class="table-section">
                                <div class="col-sm-4 fistbottle">
                                    <div class="price-box">
                                        <div class="tb-name">
                                            <h3>SAMPLER PACKAGE</h3>
                                        </div>
                                        <div class="boder-img">
                                            <img src="/css/bottle_arrow.svg" style="width:100%;">
                                            <div class="centered">
                                                <p>1 Bottle</p>
                                                <h3>30 DAY SUPPLY</h3>
                                            </div>
                                        </div>

                                        <div class="bottle-img">
                                            <img src="/css/1_Bottle.png">
                                            <div class="top-left">
                                                <img src="/css/you_save1.svg">
                                            </div>
                                        </div>
                                        <div class="price-cut">
                                            <h4>Regular Price:$89</h4>
                                            <div class="cut-line"></div>
                                            <h3>Sale Price:$49</h3>
                                        </div>
                                        <div class="price-each">
                                            <h3>$49.00 PER BOTTLE</h3>
                                        </div>

                                        <div class="free-shop clearfix">
                                            <div class="left-free">
                                                <div class="freeimg">
                                                    <img src="/css/iconfrees.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>FREE Shipping (USA Only)</p>
                                                </div>
                                            </div>

                                            <div class="right-day">
                                                <div class="freeimg">
                                                    <img src="/css/savgurtantee.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>60 Day Money Back Guarantee</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="add-btns clearfix">
                                           <a href="javascript:;" onclick="addItemredirect('jsondata1',  '<?= urlencode($utmvar)?>'); openModal('vsl_optin_ns.php')" "=""><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart</a>
                                        </div>
                                        <div class="card-icons">
                                            <img src="/css/carddetals.svg">
                                        </div>
                                    </div>
                                </div>


                                <div class="col-sm-4 bestsller">
                                    <div class="price-box">
                                        <div class="tb-name">
                                            <h3>BEST SELLER</h3>
                                        </div>
                                        <div class="boder-img">
                                            <img src="/css/bottle_arrows.svg" style="width:100%;">
                                            <div class="centered">
                                                <p>6 Bottle</p>
                                                <h3>6 MONTH SUPPLY</h3>
                                            </div>
                                        </div>

                                        <div class="bottle-img">
                                            <img src="/css/6_Bottle.png">
                                            <div class="top-left">
                                                <img src="/css/you_save6.svg">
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
                                                    <img src="/css/iconfrees.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>FREE Shipping (USA Only)</p>
                                                </div>
                                            </div>

                                            <div class="right-day">
                                                <div class="freeimg">
                                                    <img src="/css/savgurtantee.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>60 Day Money Back Guarantee</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="add-btns clearfix">
                                       <a href="javascript:;" onclick="addItemredirect('jsondata6',  '<?= urlencode($utmvar)?>'); openModal('vsl_optin_ns.php')" "=""><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart</a>
                                        </div>
                                        <div class="card-icons">
                                            <img src="/css/carddetals.svg">
                                        </div>
                                    </div>
                                </div>


                                <div class="col-sm-4 fistbottle">
                                    <div class="price-box">
                                        <div class="tb-name">
                                            <h3>MOST POPULAR</h3>
                                        </div>
                                        <div class="boder-img">
                                            <img src="/css/bottle_arrowss.svg" style="width:100%;">
                                            <div class="centered">
                                                <p>3 Bottle</p>
                                                <h3>90 DAY SUPPLY</h3>
                                            </div>
                                        </div>

                                        <div class="bottle-img">
                                            <img src="/css/3_Bottles.png">
                                            <div class="top-left">
                                               <img src="/css/you_save3.svg">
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
                                                    <img src="/css/iconfrees.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>FREE Shipping (USA Only)</p>
                                                </div>
                                            </div>

                                            <div class="right-day">
                                                <div class="freeimg">
                                                    <img src="/css/savgurtantee.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>60 Day Money Back Guarantee</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="add-btns clearfix">
                                           <a href="javascript:;" onclick="addItemredirect('jsondata3',  '<?= urlencode($utmvar)?>'); openModal('vsl_optin_ns.php')" "=""><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart</a>
                                        </div>
                                        <div class="card-icons">
                                            <img src="/css/carddetals.svg">
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>


                        <div id="offer-div2" class="mobile-tables">
                            <div class="table-section">

                                <div class="col-sm-4 bestsller">
                                    <div class="price-box">
                                        <div class="tb-name">
                                            <h3>BEST SELLER</h3>
                                        </div>
                                        <div class="boder-img">
                                            <img src="/css/bottle_arrows.svg" style="width:100%;">
                                            <div class="centered">
                                                <p>6 Bottle</p>
                                                <h3>6 MONTH SUPPLY</h3>
                                            </div>
                                        </div>

                                        <div class="bottle-img">
                                            <img src="/css/6_Bottle.png">
                                            <div class="top-left">
                                                <img src="/css/you_save6.svg">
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
                                                    <img src="/css/iconfrees.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>FREE Shipping (USA Only)</p>
                                                </div>
                                            </div>

                                            <div class="right-day">
                                                <div class="freeimg">
                                                    <img src="/css/savgurtantee.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>60 Day Money Back Guarantee</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="add-btns clearfix">
                                          <a href="javascript:;" onclick="addItemredirect('jsondata6',  '<?= urlencode($utmvar)?>'); openModal('vsl_optin_ns.php')" "=""><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart</a>
                                        </div>
                                        <div class="card-icons">
                                            <img src="/css/carddetals.svg">
                                        </div>
                                    </div>
                                </div>


                                <div class="col-sm-4 fistbottle">
                                    <div class="price-box">
                                        <div class="tb-name">
                                            <h3>MOST POPULAR</h3>
                                        </div>
                                        <div class="boder-img">
                                            <img src="/css/bottle_arrowss.svg" style="width:100%;">
                                            <div class="centered">
                                                <p>3 Bottle</p>
                                                <h3>90 DAY SUPPLY</h3>
                                            </div>
                                        </div>

                                        <div class="bottle-img">
                                            <img src="/css/3_Bottles.png">
                                            <div class="top-left">
                                                <img src="/css/you_save3.svg">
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
                                                    <img src="/css/iconfrees.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>FREE Shipping (USA Only)</p>
                                                </div>
                                            </div>

                                            <div class="right-day">
                                                <div class="freeimg">
                                                    <img src="/css/savgurtantee.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>60 Day Money Back Guarantee</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="add-btns clearfix">
                                  <a href="javascript:;" onclick="addItemredirect('jsondata3',  '<?= urlencode($utmvar)?>'); openModal('vsl_optin_ns.php')" "=""><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart</a>
                                        </div>
                                        <div class="card-icons">
                                            <img src="/css/carddetals.svg">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-4 fistbottle">
                                    <div class="price-box">
                                        <div class="tb-name">
                                            <h3>SAMPLER PACKAGE</h3>
                                        </div>
                                        <div class="boder-img">
                                            <img src="/css/bottle_arrow.svg" style="width:100%;">
                                            <div class="centered">
                                                <p>1 Bottle</p>
                                                <h3>30 DAY SUPPLY</h3>
                                            </div>
                                        </div>

                                        <div class="bottle-img">
                                            <img src="/css/1_Bottle.png">
                                            <div class="top-left">
                                               <img src="/css/you_save1.svg">
                                            </div>
                                        </div>
                                        <div class="price-cut">
                                            <h4>Regular Price:$89</h4>
                                            <div class="cut-line"></div>
                                            <h3>Sale Price:$49</h3>
                                        </div>
                                        <div class="price-each">
                                            <h3>$49.00 PER BOTTLE</h3>
                                        </div>

                                        <div class="free-shop clearfix">
                                            <div class="left-free">
                                                <div class="freeimg">
                                                    <img src="/css/iconfrees.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>FREE Shipping (USA Only)</p>
                                                </div>
                                            </div>

                                            <div class="right-day">
                                                <div class="freeimg">
                                                    <img src="/css/savgurtantee.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>60 Day Money Back Guarantee</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="add-btns clearfix">
                                         <a href="javascript:;" onclick="addItemredirect('jsondata1',  '<?= urlencode($utmvar)?>'); openModal('vsl_optin_ns.php')" "=""><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart</a>
                                        </div>
                                        <div class="card-icons">
                                            <img src="/css/carddetals.svg">
                                        </div>
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>
                    
                    

                    <div class="packagetext clearfix">
                        <div class="tsl-textc">
                            <p>Once you’ve selected your package…</p>

                            <p>You’ll be taken to a secure checkout page where you’ll enter your order details... </p>

                            <p>And as soon as you’re finished…</p>

                            <p>Your order of Thyrozine will be on its way out to you.</p>

                            <p>This should be an incredibly easy decision for you to make as well because…</p>

                        </div>
                    </div>

                    <div class="backed-section clearfix">
                        <div class="backed-parts">
                            <div class="backed-moeny">
                                <h5>Thyrozine is backed with a full 60 Day, <br> <span class="pinkbg">100% Money Back Guarantee.</span> </h5>
                            </div>
                            <div class="backed-works">
                                <div class="tsl-text">
                                    <p>It works like this...</p>

                                    <p>Right now I want you to go ahead and select one of the three packages you see below…</p>

                                </div>
                                <div class="backed-list">
                                    <ul>
                                        <li>So you can secure your order of Thyrozine while we have supplies in stock.</li>
                                        <li>After that, it will just be a few short days until you receive your order in the mail…</li>
                                        <li>Then simply start taking your two small capsules per day…</li>
                                        <li>And begin to love the fact that you’re now easily losing weight… That you have more energy… And that your mood is dramatically improved. Keep enjoying that experience day-after-day-after-day…</li>
                                        <li>And if you change your mind about your investment for ANY reason in the next 60 days…</li>
                                        <li>All you have to do email or call our award-winning, U.S. based customer support team... </li>
                                        <li>And they will immediately refund your investment with zero questions asked. </li>

                                    </ul>
                                </div>
                            </div>
                            <div class="emailadress-section clearfix">
                                <div class="col-sm-8">
                                    <div class="emailadres-lefts">
                                        <div class="tsl-text">
                                            <p>Our customer service team’s phone number and email address is clearly stated:</p>

                                            <p>On your order confirmation page…</p>

                                            <p>In the confirmation email we send…</p>

                                            <p>And in the packing slip that comes with your order too. </p>
                                            <p>In other words, we make it EASY for you to get in contact with our support team…</p>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="emailadres-rights">
                                        <img src="/css/moneyback.png">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="doesend-section clearfix">
                        <div class="doesend-heading">
                            <h5>Which means if Thyrozine doesn’t <br>end up being right for you…</h5>
                        </div>
                        <div class="shoots-texts">
                            <div class="tsl-text">
                                <p>Just give our team a call or shoot them a message…</p>

                                <p>And you’ll get a full refund with zero questions asked. </p>

                                <p>Plus, your order of Thyrozine will still be yours to keep – you don’t need to return it. </p>

                                <p>So seriously, you have ZERO risk here…</p>

                                <p><b>There’s no subscription, no auto-ship, and no gimmicks…</b></p>

                                <p>You <span class="simlyd">simply place your one-time order today,</span> from this page…</p>

                                <p>And either Thyrozine works wonders in your life, and you feel happier, fitter, and more energized…</p>

                                <p>Or you get every single penny back immediately.</p>

                                <p>It’s that simple…</p>

                                <p>And all you need to do is <span class="clickons">click on one of the packages you see below now…</span></p>

                                <p>To get started with your journey to a healthier body. </p>

                                <p>It’s up to you, and it’s time to see if you’ll step up and reclaim your metabolism.</p>

                            </div>
                        </div>
                    </div>


                    <div class="major-section">
                        <div class="major-headins">
                            <h6>this major discount you’re getting on Thyrozine is only available on this website…</h6>
                        </div>
                        <div class="mejore-texts">
                            <p>And it won’t be around for long. </p>

                            <p>I would hate for you to return to this webpage tomorrow, or in a week from now…</p>

                            <p>And see “OUT OF STOCK” in big letters.</p>

                            <p>Especially when you can get your own supply of Thyrozine right now…</p>
                            <p>Plus <b>get free shipping,</b> which is another <b>$9.99 value…</b></p>

                            <p>And be covered by that 60 Day, <b>100% Money Back Guarantee.</b></p>


                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>
    <div class="section55 hero13">
        <div class="container">
            <div class="row">
                <div class="american-section">
                    <h6>Oh and by the way…</h6>
                    <div class="americant-list">
                        <ul>
                            <li><b>You’ll also be supporting American jobs with your order today…</b> Because each bottle of Thyrozine is manufactured and shipped from right here in the United States…</li>
                            <li>And remember we have every batch certified by an independent, third-party laboratory… <b>That means you can feel confident knowing that what you see on the label is what’s inside your bottle. </b></li>
                        </ul>
                    </div>
                    <div class="tsl-textc">


                        <p>So with all of that being said, <span class="waitindg">what are you waiting for?</span> <br> The choice is yours, but it’s one you need to make now…</p>

                        <p> You could just finish reading this webpage and go on with your day…</p>

                        <p>If you do so, there’s no hard feelings and I really do wish you all the best…</p>


                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="section56">
        <div class="container">
            <div class="row">
                <div class="ask-somtings">
                    <div class="tsl-textc">
                        <h6>But let me ask you something… <br><span class="goinpinkd">What’s going to change?</span></h6>


                        <p>If you’ve stuck with me for this long, then it’s because you KNOW in your heart that somethings wrong.</p>

                        <p>You just don’t feel right...</p>

                        <p>Whether it’s the desire to burn away ugly body fat…so you can feel confident and proud the next time you hit the pool or beach…</p>

                        <p>Or you’re simply tired of all the fatigue and exhaustion…</p>

                        <p>Or even if your thyroid problem is something you’re already aware of, and you’re just looking for a better solution…</p>

                        <p>It doesn’t matter. </p>

                        <p><b>The point is, you know that something needs to change.</b></p>

                        <p>And I truly believe <b class="chnfghj">Thyrozine is the change</b> you’re looking for.</p>

                        <p>So go ahead and choose from any of the packages you see below right this moment…</p>

                        <p>And check to see if there are still supplies of Thyrozine in stock.</p>

                        <p>If there are, then it means you’re in luck…</p>

                        <p>And that you are only days away from starting your journey to healing. </p>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="section57 lastoffer-section">
        <div class="container">
            <div class="row">
                <div class="lastofer-parts">
        
                    
                       <div class="tabless-sections clearfix">
                        <div id="offer-div" class="desktop-tables">
                            <div class="table-section">
                                <div class="col-sm-4 fistbottle">
                                    <div class="price-box">
                                        <div class="tb-name">
                                            <h3>SAMPLER PACKAGE</h3>
                                        </div>
                                        <div class="boder-img">
                                            <img src="/css/bottle_arrow.svg" style="width:100%;">
                                            <div class="centered">
                                                <p>1 Bottle</p>
                                                <h3>30 DAY SUPPLY</h3>
                                            </div>
                                        </div>

                                        <div class="bottle-img">
                                            <img src="/css/1_Bottle.png">
                                            <div class="top-left">
                                                <img src="/css/you_save1.svg">
                                            </div>
                                        </div>
                                        <div class="price-cut">
                                            <h4>Regular Price:$89</h4>
                                            <div class="cut-line"></div>
                                            <h3>Sale Price:$49</h3>
                                        </div>
                                        <div class="price-each">
                                            <h3>$49.00 PER BOTTLE</h3>
                                        </div>

                                        <div class="free-shop clearfix">
                                            <div class="left-free">
                                                <div class="freeimg">
                                                    <img src="/css/iconfrees.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>FREE Shipping (USA Only)</p>
                                                </div>
                                            </div>

                                            <div class="right-day">
                                                <div class="freeimg">
                                                    <img src="/css/savgurtantee.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>60 Day Money Back Guarantee</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="add-btns clearfix">
                                            <a href="javascript:;" onclick="addItemredirect('jsondata1',  '<?= urlencode($utmvar)?>'); openModal('vsl_optin_ns.php')" "=""><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart</a>
                                        </div>
                                        <div class="card-icons">
                                            <img src="/css/carddetals.svg">
                                        </div>
                                    </div>
                                </div>


                                <div class="col-sm-4 bestsller">
                                    <div class="price-box">
                                        <div class="tb-name">
                                            <h3>BEST SELLER</h3>
                                        </div>
                                        <div class="boder-img">
                                            <img src="/css/bottle_arrows.svg" style="width:100%;">
                                            <div class="centered">
                                                <p>6 Bottle</p>
                                                <h3>6 MONTH SUPPLY</h3>
                                            </div>
                                        </div>

                                        <div class="bottle-img">
                                            <img src="/css/6_Bottle.png">
                                            <div class="top-left">
                                                <img src="/css/you_save6.svg">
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
                                                    <img src="/css/iconfrees.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>FREE Shipping (USA Only)</p>
                                                </div>
                                            </div>

                                            <div class="right-day">
                                                <div class="freeimg">
                                                    <img src="/css/savgurtantee.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>60 Day Money Back Guarantee</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="add-btns clearfix">
                                      <a href="javascript:;" onclick="addItemredirect('jsondata6',  '<?= urlencode($utmvar)?>'); openModal('vsl_optin_ns.php')" "=""><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart</a>
                                        </div>
                                        <div class="card-icons">
                                            <img src="/css/carddetals.svg">
                                        </div>
                                    </div>
                                </div>


                                <div class="col-sm-4 fistbottle">
                                    <div class="price-box">
                                        <div class="tb-name">
                                            <h3>MOST POPULAR</h3>
                                        </div>
                                        <div class="boder-img">
                                            <img src="/css/bottle_arrowss.svg" style="width:100%;">
                                            <div class="centered">
                                                <p>3 Bottle</p>
                                                <h3>90 DAY SUPPLY</h3>
                                            </div>
                                        </div>

                                        <div class="bottle-img">
                                            <img src="/css/3_Bottles.png">
                                            <div class="top-left">
                                               <img src="/css/you_save3.svg">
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
                                                    <img src="/css/iconfrees.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>FREE Shipping (USA Only)</p>
                                                </div>
                                            </div>

                                            <div class="right-day">
                                                <div class="freeimg">
                                                    <img src="/css/savgurtantee.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>60 Day Money Back Guarantee</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="add-btns clearfix">
                                     <a href="javascript:;" onclick="addItemredirect('jsondata3',  '<?= urlencode($utmvar)?>'); openModal('vsl_optin_ns.php')" "=""><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart</a>
                                        </div>
                                        <div class="card-icons">
                                            <img src="/css/carddetals.svg">
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>


                        <div id="offer-div2" class="mobile-tables">
                            <div class="table-section">

                                <div class="col-sm-4 bestsller">
                                    <div class="price-box">
                                        <div class="tb-name">
                                            <h3>BEST SELLER</h3>
                                        </div>
                                        <div class="boder-img">
                                            <img src="/css/bottle_arrows.svg" style="width:100%;">
                                            <div class="centered">
                                                <p>6 Bottle</p>
                                                <h3>6 MONTH SUPPLY</h3>
                                            </div>
                                        </div>

                                        <div class="bottle-img">
                                            <img src="/css/6_Bottle.png">
                                            <div class="top-left">
                                                <img src="/css/you_save6.svg">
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
                                                    <img src="/css/iconfrees.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>FREE Shipping (USA Only)</p>
                                                </div>
                                            </div>

                                            <div class="right-day">
                                                <div class="freeimg">
                                                    <img src="/css/savgurtantee.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>60 Day Money Back Guarantee</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="add-btns clearfix">
                                          <a href="javascript:;" onclick="addItemredirect('jsondata6',  '<?= urlencode($utmvar)?>'); openModal('vsl_optin_ns.php')" "=""><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart</a>
                                        </div>
                                        <div class="card-icons">
                                            <img src="/css/carddetals.svg">
                                        </div>
                                    </div>
                                </div>


                                <div class="col-sm-4 fistbottle">
                                    <div class="price-box">
                                        <div class="tb-name">
                                            <h3>MOST POPULAR</h3>
                                        </div>
                                        <div class="boder-img">
                                            <img src="/css/bottle_arrowss.svg" style="width:100%;">
                                            <div class="centered">
                                                <p>3 Bottle</p>
                                                <h3>90 DAY SUPPLY</h3>
                                            </div>
                                        </div>

                                        <div class="bottle-img">
                                            <img src="/css/3_Bottles.png">
                                            <div class="top-left">
                                                <img src="/css/you_save3.svg">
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
                                                    <img src="/css/iconfrees.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>FREE Shipping (USA Only)</p>
                                                </div>
                                            </div>

                                            <div class="right-day">
                                                <div class="freeimg">
                                                    <img src="/css/savgurtantee.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>60 Day Money Back Guarantee</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="add-btns clearfix">
                              <a href="javascript:;" onclick="addItemredirect('jsondata3',  '<?= urlencode($utmvar)?>'); openModal('vsl_optin_ns.php')" "=""><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart</a>
                                        </div>
                                        <div class="card-icons">
                                            <img src="/css/carddetals.svg">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-4 fistbottle">
                                    <div class="price-box">
                                        <div class="tb-name">
                                            <h3>SAMPLER PACKAGE</h3>
                                        </div>
                                        <div class="boder-img">
                                            <img src="/css/bottle_arrow.svg" style="width:100%;">
                                            <div class="centered">
                                                <p>1 Bottle</p>
                                                <h3>30 DAY SUPPLY</h3>
                                            </div>
                                        </div>

                                        <div class="bottle-img">
                                            <img src="/css/1_Bottle.png">
                                            <div class="top-left">
                                               <img src="/css/you_save1.svg">
                                            </div>
                                        </div>
                                        <div class="price-cut">
                                            <h4>Regular Price:$89</h4>
                                            <div class="cut-line"></div>
                                            <h3>Sale Price:$49</h3>
                                        </div>
                                        <div class="price-each">
                                            <h3>$49.00 PER BOTTLE</h3>
                                        </div>

                                        <div class="free-shop clearfix">
                                            <div class="left-free">
                                                <div class="freeimg">
                                                    <img src="/css/iconfrees.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>FREE Shipping (USA Only)</p>
                                                </div>
                                            </div>

                                            <div class="right-day">
                                                <div class="freeimg">
                                                    <img src="/css/savgurtantee.svg">
                                                </div>
                                                <div class="free-text">
                                                    <p>60 Day Money Back Guarantee</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="add-btns clearfix">
                                         <a href="javascript:;" onclick="addItemredirect('jsondata1',  '<?= urlencode($utmvar)?>'); openModal('vsl_optin_ns.php')" "=""><span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span> Add to cart</a>
                                        </div>
                                        <div class="card-icons">
                                            <img src="/css/carddetals.svg">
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

<div class="tenx">
	<div class="container">
<script type="text/javascript"> (function e(){var e=document.createElement("script");e.type="text/javascript",e.async=!0, e.src="//staticw2.yotpo.com/OpW0C7UxWDYRk1ZnK1OhrFzzhlVSYFUIM1ashMdf/widget.js";var t=document.getElementsByTagName("script")[0]; t.parentNode.insertBefore(e,t)})(); </script>
<!--<div id='yotpo-testimonials-custom-tab'></div>-->
	<div class="yotpo yotpo-main-widget" data-product-id="THYROZINE-MALE" data-price="49" data-currency="USD" data-name="THYROZINE"
	     data-url="https://funnels.liferenu.com/news/559/tz-ml-sp-v2" data-image-url="https://funnels.liferenu.com/css/1_Bottle.png">
		
		
		
		
	
		
		
		</div>
	</div>
    <footer>
        <div class="container">
            <div class="row">
                <div class="footer-logo">
                    <img src="/css/footerlogo.png">
                </div>
                <div class="copyright">
                    <p>Copyright © 2022 LifeRenu - All Rights Reserved</p>
                </div>
                <div class="terms-list">
                    <ul>
                        <li><a href="#">Terms and conditions</a></li>|
                        <li><a href="#">Privacy Policys</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>
