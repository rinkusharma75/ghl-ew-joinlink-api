<?php
/*Clear Cart*/
unset($_SESSION['cart']);
unset($_SESSION['cartcount']);


$headingText = 'Month Supply';
$Sku = 'PROLEAN-Chocolate';
$Sku1 = 'PROLEAN-FruityCereal';
$Sku2 = 'PROLEAN-ChocolatePeanutButter';
$Sku3 = 'PROLEAN-Vanilla';
$ProdName = 'LifeRenu Workout Stack';
$ProdType = '';
$QtyBest = 4;
$QtyGood = 3;
$QtyReg = 1;
$ProdImgBest = CDN . '/images/10x-btl4.png';
$ProdImgGood = CDN . '/images/10x-btl2.png';
$ProdImgReg = CDN . '/images/6-Bottles.png';
$PriceASBest = '44.96';
$PriceASGood = '45.67';
$PriceASReg = '99.00';
$PriceBest = '49.95';
$PriceGood = '45.67';
$PriceReg = '99.00';
$SaveASBest = 36;
$SaveASGood = 23;
$SaveASReg = 10;
$SaveBest = 29;
$SaveGood = 14;
$SaveReg = 0;
$SubBest = 30;
$SubGood = 29;
$SubReg = 15;
$Shipping = 0;
$ShippingAS = 0;
?>

<link href="https://fonts.googleapis.com/css2?family=Lato&family=Montserrat&display=swap" rel="stylesheet"> 
		<style>
		body {
  overflow-x: hidden;
}
		h1,h2,h3,h4,h5{
		font-family: 'Montserrat', sans-serif;
		}
		p,li,a{font-family: 'Lato', sans-serif;}
		.second {
	  background: url('/images/full-width-banner-1st.jpg');
		background-size: auto;
	  background-size: cover;
	  padding: 40px 0 40px 0;
	  color: #fff;
	}
			.nolinks {
  padding-top: 0;
}
.frstrght {
  margin-top: 29px;
}
.add-btns select {
  margin-bottom: 15px;
  height: 40px;
  background: #fff;
  border: 1px solid #ddd;
  padding: 0 6px 0 8px;
  width: 81%;
}
			
			header {
  background-color: #000000;
  padding: 20px 0px 25px;
}
			.nolinks a {
  background: #D83D89;
  color: #fff;
  padding: 13px 20px 13px 20px;
  border-radius: 8px;
  text-decoration: none;
				text-align:center;
				display:block;
}
			.logo {
  text-align: center;
}
	.text-center {
  text-align: center;
  width: 100%;
}

.free-shop {
  margin-top: 16px;
}
	.seven {
	  background: #f5f5f5;
	}
	.eight {
	  background: url('/images/protein.png');
	  color: #fff;
	  text-align: center;
	}
	.eightnext {
	  background: url('/images/amino-acids.png');
	  color: #fff;
	  text-align: center;
	}
	.third {
	  background: url('/images/full-width-banner-3.jpg');
		background-size: auto;
	  background-size: cover !important;
	  padding: 70px 0 80px 0;
	}
	.fifth {
	  background: #f5f5f5;
	}
	.fifth .row:first-child {
	  margin-top: 0;
	}
	section {
	  padding: 50px 0 50px 0;
	}
	h2 {
	 font-size: 27px;
font-weight: bold;
line-height: 38px;
	}
			.terms-list ul li a {
  color: #fff;
  text-decoration: none;
}
	p {
  font-size: 18px;
  line-height: 28px;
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
.frstrght h3 {
  color: #000 !important;
  font-size: 25px !important;
}
.copyright {
  font-size: 92%;
  width: 100%;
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
	.fifth .row {
	  margin-top: 38px;
	  margin-bottom: 27px;
	}
	.fifth img {
	  width: 100%;
	  padding: 9px 10px 0 10px;
	}
	li {
	  font-size: 17px;
	  margin-bottom: 12px;
	  margin-top: 21px;
	}
	ul {
	  padding-left: 18px;
	}
	.frst h3 {
	  color: red;
	  font-size: 32px;
	  font-weight: bold;
	  line-height: 44px;
	}
	.frst b {
	  font-size: 18px;
	}
	.ninth img {
	  width: 66%;
	}
	.ninthtwl {
	  background: #f5f5f5;
	}
	.elevn {
	  background: #f5f5f5;
	}
	.price-box {
	  background: linear-gradient(90.64deg, rgba(244, 244, 244, 0.99) 0.3%, rgba(223, 223, 223, 0.82) 53.3%, #E8E8E8 103.09%);
	  border: 1px solid #E0E0E0;
	  box-sizing: border-box;
	  padding-bottom: 30px;
	}
	.rghtmh {
  margin-top: 0px;
}
.bldf img {
  width: 85%;
  float: right;
}	
.ninth h2 {
  margin-bottom: 31px;
  font-size:20px;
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
	  text-align:center;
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
font-size: 14px;
font-weight: 800;
line-height: 10px;
	}
	.bottle-img {
	  text-align: center;
	  position: relative;
	  margin-top: 6px;
	padding: 37px 0 0 1px;
	}

	.price-cut {
	  margin-bottom: 15px;
	}
	.price-cut {
	  position: relative;
	}
	.bottle-img img {
	  width: 100%;
	}
	.top-left {
	      position: absolute;
    top: -20px;
    right: 0;
	}
	.top-left img {
    width: 21%;
    float: right;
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
	  border: 2px solid #db5999;
	  width: 61%;
	  transform: rotate(-4deg);
	  text-align: center;
	}
	.price-cut h3 {
	  color: #DE5C9C;
	  text-align: center;
	  font-weight: 800;
	  font-size: 24px;
	  margin-top: 10px;
	}
	.price-each {
	  background: linear-gradient(74.29deg, #D83D89 5.84%, rgba(216, 61, 137, 0.82) 53.81%, rgba(216, 61, 137, 0.85) 95.96%);
	  padding: 12px 0px;
	}
	.price-each h3 {
	  text-align: center;
	  color: #fff;
	  font-weight: 800;
	  margin: 0;
	}
	.left-free {
	  width: 50%;
	  float: left;
	  text-align: center;
	}
	.free-text {
	  width: 75%;
	  margin: 0 auto;
		margin-top: 0px;
	  margin-top: 11px;
	}
	.add-btns {
	  text-align: center;
	  margin: 18px 0px 30px;
	}
	.free-text p {
	  font-weight: 600;
	font-size: 13px;
	}
	.right-day {
	  width: 50%;
	  float: left;
	  text-align: center;
	}
	.add-btns a {
	  background-color: #76D139;
	  color: #fff;
	  padding: 9px 32px;
	  border-radius: 3px;
	  font-size: 21px;
	  font-weight: 600;
	  text-decoration: none;
	}
	.add-btns a span {
	  margin-right: 10px;
	}
	.card-icons {
	  text-align: center;
	}
	.card-icons img {
	  width: 75%;
	}	
	body img {
		width:auto;
		
	}
	@media screen and (max-width: 800px) {
		.last {
  padding-bottom: 0;
}
.bldf img {
  width: 100%;
  float: right;
}
		.frst h3 {
    color: red;
    font-size: 24px;
    font-weight: bold;
    line-height: 35px;
}
		.logo img {
  width: 53%;
}
header {
  
  padding: 10px 0px 0px;
}
h2 {
    font-size: 24px;
}
		body img {
    width: 100%;
    margin-bottom: 20px;
}
.ninth img {
    width: 100%;
}
.elevn img {
    width: 53%;
}
.third {
  background: #ddd;
   
}
		.nolinks a {
   display: block;
  text-align: center;
}
.fistbottle {
  margin-bottom: 35px;
}
.freeimg img {
    width: 39%;
    margin-bottom: 0;
}	
.footer-logo img {
  width: 64%;
}
.frst {
  padding-top: 20px;
}
	}
	</style>
		
		
		
	</head>
	<body>
		<header id="headeer">
			<div class="logo">
				<img src="https://funnels.liferenu.com/images/footerlogo.png">
			</div>
		</header>
	<section class="frst">
	<div class="row">
	<div class="container">
	<h3 class="text-center">Please Do Not Hit the Back Button or Close This Page<br/> Because That May Cause You to be Double Charged.</h3>
	<br/><br/>
	<div class="row">
	<div class="container">
	<div class="col-md-1">
	</div>
	<div class="col-md-5 text-right">
	<img src="/images/picgt1.gif">
	</div>    
	<div class="col-md-5">
	<div class="frstrght">
	<h3>Bingo. You did it. </h3>
	<p> <b>You just made the smartest move of your life </b> and you didn’t even know it, aren't you lucky!</p>
	<p>This page is short. Please read it till the very end.</p>
	<p>Yes, you're lucky, as well as smart. </p>
	<p>Look at what just happened here. You made the decision to make health your top priority. </p> 
	  </div>
	</div>
	<div class="col-md-1">
	</div>
		</div>
		</div>
		</div>
		</div>
		
		</section>
		<section class="second">
		<div class="row ">
	<div class="container">
	<div class="col-md-6">
	<p>Maybe you’re looking to lose weight, gain muscle, increase your energy, improve your endurance, or maybe all of the above and more. </p>
	<p>
	You’ve tried things in the past which haven’t worked and now you’re ready to use science to your advantage by finally getting a handle on your hormones. </p>
	<p>
	You knew what you were doing wasn’t working and you were willing to admit it. You knew that there was some underlying reason why you simply couldn’t get the results you were looking for. </p>
	<p>
	You looked at the situation and you said, "I'm going to get a handle on my health if it’s the last thing I do" And from that moment on, your nightmare came to an end.</p>
	<p>
	So you didn't just buy a bunch of products, <b>YOU SAVED YOUR LIFE!</b></p>
	<p>
	And, I mean it. </p>
	<p>
	There isn't a single aspect of your life that can’t get better when you look and feel your best.
	</p>
	</div>
	</div>
	</div>	
	</section>



	<section class="third">
		<div class="row ">
	<div class="container">
	<div class="col-md-6">
	</div>
	<div class="col-md-6">
	<p>
	Here’s What You Can Expect…</p>
	<p>
	Your energy levels will explode and your confidence will soar, making everything in your life so much easier to handle. The stress in your shoulders, back, and neck will melt away as you begin to feel the benefits of amazing health.</p>
	<p>
	Your relationship with your spouse or significant other will flourish like it's your honeymoon all over again. After all, not only will you be feeling good, you’ll be looking good too. </p>
	<p>
	Maybe better than you’ve looked in years or maybe even ever. </p>
	<p>
	And, those are just the benefits in your primary relationship, that's not to mention how the rest of the world will respond to the healthier, happier and more vibrant you. </p>
	<p>
	They’ll look at you in admiration, respect, and yes…even jealousy. You’ll be one of those people that walks the walk and is living their best life while all those around continue to struggle.</p>
	<p>
	And people hate that. </p>
	<p>
	Regardless…</p>

	</div>
	</div>
	</div>

	</section>


	<section class="forth">

	<div class="container">

	<div class="row">
	<div class="col-md-2">

	</div>

	<div class="col-md-8 text-center">
	<h2>It’s going to be really incredible and you’re already well on your way.</h2>
	<p>Your neighbors will go berserk with jealousy as they see you wearing all the new clothes that you’ve been forced to go out and buy because of your incredible transformation. </p>
	<p>And it’s all because you’ve decided to take control of your health. Make no mistake, you’ve just unlocked the secret to better health at any age.
	</p>
	<p>Your new VIP bundle gives you the ability to reset your metabolism in all of the most important ways and watching your body and your life improve in a matter of weeks or even days will seem like a dream. 
	</p>
	<p>But, it will be a dream that has now become a reality.</p>
	<h2>Yes, That's Really Living. A Life with Great Health, a Great Body, and Plenty of Energy to Boot</h2>
	<p>Now with that being said, there is one more thing I’d like to share with you.</p>
	<p>See, you’ve taken MAJOR action today by picking up the VIP bundle and that tells me two very important things about you.</p>
	<p>
	Number one, it tells me that you’re the kind of person who is not afraid to invest in themselves and you’re willing to take massive action in order to reach your health and fitness goals.</p>
	<p>
	That’s awesome!</p>
	<p>
	But it also tells me something else. It tells me that you’re also the kind of person who probably works out. You see the value in exercising regularly and that is one of the things that sets you apart from everyone else.</p>
	<p>
	And now that you’ve taken the steps necessary to fully OPTIMIZE your hormones and boost your metabolism.</p>
	<p>
	I’d like to give you the opportunity to OPTIMIZE your workouts too.</p>
	<p>
	And save a LOT of money while you’re at it.</p>
	</div>

	<div class="col-md-2"></div>
	</div>
	</div>

	</section>


	<section class="fifth">
	<div class="container">
	<div class="row">
	<h2 class="text-center"> There are 3 additional things you need to consider. </h2>
	</div>
	</div>

	<div class="container">
	<div class="row">
	
	<div class="col-md-1">

	</div>
	<div class="col-md-5">

	<img src="/images/sunds.png">
	</div>
	<div class="col-md-5">

	<p> <b>The first, being your telomeres.</b> </p>

	<p> Now, if you don’t know telomeres are the end caps on your DNA. Maybe you’ve heard the term before. Well, as they shorten and eventually erode away to almost nothing, errors begin to creep into your cells. These errors can lead to faulty cell replication, a decrease in cell function and ultimately cell death. And that’s no good.
	</p>
	<p> 
	</p>
	</div>
	<div class="col-md-1">

	</div>
	</div>
	<div class="row">
	<div class="col-md-1">

	</div>
	<div class="col-md-5">

	<p> <b>The second thing you need to consider is the health of your mitochondria. 
	</b> </p>
	<p>Mitochondria are like little power generators inside of your cells. As you age, your mitochondria don’t work nearly as well as they once did which means they stop producing as much energy as they used to. And every process in your body needs energy to function. So as the energy supply dwindles, things begin to go seriously wrong.
	</p>
	</div>
	<div class="col-md-5">
	<img src="/images/blucaps.png">
	</div>
	<div class="col-md-1">

	</div>
	</div>
	<div class="row">
	<div class="col-md-1">

	</div>
	<div class="col-md-5">
<div class="rghtmh">
	<img src="/images/redtbg.png">
	</div>
	</div>
	<div class="col-md-5">
<div class="thrdimg">
	<p> <b>And finally, there’s your body’s ability to recover and repair from damage. </b> </p>

	<p>That damage can be in the form of an injury or an illness or even from your workouts. In fact, as we get older we need even more support between workouts to help us recover and repair our bodies.

	</p>
	<p>These three factors along with your metabolic hormones are what really determine your ability to stay healthy, young, energetic and fit.</p>
	<p>It’s something experts refer to as…</p>
	</div>
	</div>
	<div class="col-md-1">

	</div>
	</div>
	</div>




	</section>



	<section class="six text-center">
	<div class="container">
	<div class="row">
	<div class="col-md-2">
	</div>
	<div class="col-md-8">
	<h2> The Unified Theory of Aging
	 </h2>
	<p> And when it comes to enhancing your telomeres, your mitochondria, your ability to recover between workouts and repairing your body.
	 </p>
	<p>There’s one thing that MUST be fully optimized. </p>
	<p><b>
	Your Nitric Oxide Levels.</b></p>
	<p>
	Why?</p>
	<p>
	Well for one thing, when it comes to aging there’s nothing more important than blood flow. Healthy blood flow is the key to delivering nutrients and oxygen to every cell in your body and removing waste products.</p>
	<p>
	In fact, virtually every age related health problem can all be linked back to poor blood flow. Everything from a heart attack which is characterized by a lack of blood flow to the heart and Dementia which is a lack of blood flow to the brain to erectile dysfunction which is a lack of blood flow to you know where…
	</p>
	</div>
	<div class="col-md-2">
	</div>
	</div>
	<br/><br/>
	<div class="row">
	<div class="container">
	<div class="col-md-6">
	<div class="bldf">
	<img src="/images/pspinrg.png">
	</div>
	</div>

	<div class="col-md-6 text-left">
	<p><b> Blood flow is life and Nitric Oxide controls blood flow. <br> It also controls…
	 </b></p>
	<ul>
	<li>
	Telomerase, the enzyme that adds telomeres to the end of your DNA. </li>

	<li>
	Mitochondrial Biogenesis or the creation of new mitochondria within your cells.</li>

	<li>
	And it controls the rate of  recovery and repair due to its influence on stem cells.
	</li>

	</ul>
	<p>Which is why when we set out to create the world's most powerful workout stack it made sense for us to start with boosting blood flow by enhancing Nitric Oxide Production.</p>
	</div>
	</div>
	</div>
	</section>

	<section class="seven">
	<div class="row">

	<div class="container">
	<h2 class="text-center">Which is why we created NITRO FUEL.</h2>
	</div>

	</div>
	<br><br>
	<div class="container">
	<div class="row">
	<div class="col-md-6">
	<img src="/images/frnt3.png">

	</div>
	<div class="col-md-6">
	<br/>
	<p><b>NITRO FUEL</b> is our premium Nitric Oxide boosting and blood flow enhancing pre-workout.</p>
	<p>
	<b>NITRO FUEL </b>promotes pre-workout Nitric Oxide activation enhancing workout performance as it speeds up recovery. </p>
	<p>
	But that’s not all it does.</p>
	<p>
	<b>NITRO FUEL</b> is also filled with powerful nutrients designed to increase your focus and concentration, boost motivation, enhance pre-workout drive and amplify workout intensity while accelerating fat loss, speeding up your metabolism, increasing strength and triggering lean muscle growth</p>
	 <p>
	There’s really nothing like it. </p>
	<p>
	And when it comes to getting the most from your workouts, there’s something else your body needs.</p>
	</div>
	</div>
	</div>
	</section>

	<section class="eight text-center">
	<div class="row">
	<div class="container">
	<div class="col-md-1">
	</div>
	<div class="col-md-10">
	</div>
	<h2>PROTEIN</h2>
	<p>Protein supplies the raw materials your body needs to support muscle growth and repair. The problem is that the majority of protein supplements on the market are pretty much worthless. </p>
	<p>
	That’s because the protein sources used by these large manufacturers are very poor in quality and they’re almost impossible for your body to absorb.</p>
	<p>
	Fact is most of the big suppliers in the protein supplement industry are owned by BIG FOOD and just like their parent companies they’re driven by one thing…Money.</p>
	<p>
	Put simply, they are looking for the cheapest, most profitable way to deliver protein so that they can maintain their HEFTY profit margins.</p>
	<p>
	Unfortunately, if you want to use protein to help you lose weight, build muscle, boost your energy, balance your blood sugar AND fight off cravings…</p>
	<p>
	Then you need to make sure it's the RIGHT KIND of protein. </p>
	<p>
	Otherwise you’re just wasting your money.</p>
	<div class="col-md-1">
	</div></div>
	</div>
	</section>

	<section class="ninth">
	<div class="container">
	<div class="row">
	<h2 class="text-center">That’s why we created ProLean</h2>
	<br/><br/>
	</div>
	</div>
	<div class="container">
	<div class="row">
	<div class="col-md-6 text-right">
	<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/newpr.png?v=1635157793">
	</div>
	<div class="col-md-6">
	<p>
	<b>ProLean</b> supplies your body with <b>5 unique protein sources</b> to flood your body with highly absorbable protein.</p> 
	<p>
	<b>It enhances your workouts </b>by filling you with usable and sustainable energy while amplifying recovery. </p>
	<p>
	<b>It maximizes weight loss, increases muscle growth and it accelerates and controls your appetite.</b></p>
	<p>
	There’s no more complete protein available anywhere and the best part is that it tastes great.</p>
	<p>
	And while a complete protein with maximum absorbability is essential for muscle growth, appetite control and weight loss. </p>
	<p>
	There’s something else your body needs to really fuel recovery.</p>
	</div>
	</div>
	</div>
	</section>


	<section class="eightnext">
	<div class="row">
	<div class="container">
	<div class="col-md-1">
	</div>
	<div class="col-md-10">
	<h2>Essential Amino Acids</h2>
	<p>You see, as you age, your ability to break down protein from the foods you eat becomes compromised. When that happens you develop a usable protein deficiency. 
	 </p>
	<p>
	But not just any kind of protein deficiency, you see, there's a specific type of protein “deficiency” that can’t be fixed by eating a dozen eggs, a pound of steak or even using a premium protein drink.
	</p>
	<p>
	No, this deficiency is only solved by getting the right protein, in its most usable form. When you do, you increase lean healthy muscle, enhance recovery and enjoy vibrant health. 
	</p>
	<p>
	It also gives you the ability to pursue the things you love most without “paying for it” the next day. </p>
	</div>
	<div class="col-md-1">
	</div>
	</div>
	</section>

	<section class="ninthtwl">
	
	<div class="container">
	<div class="row">
	<h2 class="text-center">Which is why we created LIFE AMINOS</h2>
	</div>
	</div>
	<br/>
	<div class="container">
	<div class="row">
	
	<div class="col-md-6">
	<img src="/images/liframino.png">
	</div>
	<div class="col-md-6">
	<p>
	<b>LIFE AMINOS</b> is a complete protein source with all 9 essential amino acids and offers support for the muscular, skeletal, enzymatic, and hormonal systems.</p> 
	<p>
	Clinical studies confirm that essential amino acids aid in weight loss and a healthy metabolism.  
	</p>
	<p>
	They also support healthy and more youthful skin, enhance endurance, help prevent injuries, while accelerating recovery, strengthening your bones and boosting immunity.</p>
	<p>
	There’s nothing more powerful.</p>
	<p>
	And when you combine the Nitric Oxide boosting power of NitroFuel and the protein delivery and absorbability of ProLean with the regenerative power of Life Aminos…</p>
	<p>
	You have the most powerful workout stack on the planet.</p>
	<p>Look, if you’re as serious as I think you are about getting your health dialed in and turning back the clock on aging…</p>
	<p>Then you need to try the LIFE RENU Workout Stack.</p>
	</div>
	</div>
	</div>
	</section>

	<section class="tens">
	<div class="container">
	<div class="row">
	<div class="col-md-2">

	</div>
	<div class="col-md-8 text-center">
	<h2>Right Now, You Can Try the LIFE RENU Workout Stack for Just $137.</h2>
	<p>The combination of Nitro Fuel, ProLean and Life Aminos is more than just a workout stack. It’s a proven anti-aging stack designed to enhance your workouts, accelerate recovery and repair, improve performance and take your workouts to the next level.
	</p>
	<p>You’ve already taken steps to dial in your hormones. Now it’s time to upgrade your workouts too.
	</p>
	<p>And when you choose the monthly subscription, you’ll save even more. Bringing the price down to just $99 per month and you can cancel at any time.</p>
	<p>That’s 75% off the retail price.</p>
	<br/>
	<img src="/images/thrtd.png">
	</div>
	<div class="col-md-2">
	</div>
	</div>
	</div>
	</section>
		
		
	<section class="elevn">
	<div class="container">
	<div class="row">
	<div class="col-md-1">
	</div>
	<div class="col-md-10 text-center">
	<img src="https://funnels.liferenu.com/images/moneyback.png">
	<h2>100% GUARANTEED</h2>
	<p>
	And what's better, it's completely guaranteed. Try this out on our dime. Try the LIFE RENU Workout Stack for a full 30 days. See and feel the difference this powerful stack makes in your workouts, your recovery, your energy and your body. </p>
	<p>
	If you aren’t satisfied, just shoot us an email and you get every penny back.</p>
	<p>
	We won't ask you why, we won't even ask a single question. You'll just get every penny back, right onto your credit card. </p>
	<p>
	There's a button below, that button is your key to guaranteed success. That button is your key to breaking free from the shackles, permanently. </p>
	<p>
	That's your key to better, more productive workouts. To enhanced recovery, better muscle growth and out of this world endurance, to effortless weight loss, slowing down and reversing the aging process. </p>
	<p>
	That's your key to a better life. So hit that button right now and the LIFE RENU Workout Stack will be added to your order.</p>
	<p>
	For as low as $3.30 per day, over the course of one month you’re guaranteed to have the best, most productive workouts of your life. Many people spend as much as $4 or more a day on 1 cup of coffee. Skip the coffee and invest in your health instead.</p>
	<p>
	This isn't a hard decision. This is going to make sure you actually get all the  results you want. So take a good look at the button below. Realize what it means. Your optimal health, your dream life and your dream body.</p>
	<p>
	Hit the button now and lock in the lowest price ever on the LIFE RENU Workout Stack right now.</p>
	</div>
	<div class="col-md-1">
	</div>
	</div>
	</div>
	</section>	
		
		
	<section class="last">
	<div class="row">
	<div class="container">
	<div class="col-md-2">
	</div>
	<div class="col-sm-4 fistbottle">
										<div class="price-box">
											<div class="tb-name">
												<h3>ONE-TIME</h3>
											</div>
											<div class="boder-img">
												<img src="https://funnels.liferenu.com/images/Arrow-box-1.svg" style="width:100%;">
												<div class="centered">
													<p>3 Bottle</p>
													<h3>ONE-TIME</h3>
												</div>
											</div>

											<div class="bottle-img">
												<img src="/images/liferenu-product.png">
												<div class="top-left">
													<img src="/images/dso.png">
												</div>
											</div>
											<div class="price-cut">
												<h4>Regular Price:$147</h4>
												<div class="cut-line"></div>
												<h3>Sale Price:$137.00</h3>
											</div>
											<div class="price-each">
												<h3>$45.66 PER BOTTLE</h3>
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
											<p>Select Flavor</p>
<div class="nitro">
					<select id="colorselectornitro">
						
						<option value="0">Select NitroFuel Flavour </option>
<option value="hideValuesOnSelect0">Orange Crush</option>
<option value="hideValuesOnSelect1">Watermelon</option>
<option value="hideValuesOnSelect2">CherryLime</option>
<option value="hideValuesOnSelect3">BlueRaspberry</option>
</select>
</div>
<div class="prolean">
<select id="colorselectorprolean">
	<option value="0">Select Prolean Flavour  </option>
<option value="hideValuesOnSelect0">Double Chocolate</option>
<option value="hideValuesOnSelect1">Fruity Cereal</option>
<option value="hideValuesOnSelect2">Chocolate Peanut Butter</option>
<option value="hideValuesOnSelect3">Vanilla</option>
</select>
</div>
<div class="amino">
<select id="colorselectoramino">
	<option value="0">Select LifeAminos Flavour </option>
<option value="hideValuesOnSelect0">Blueberry Lemonade</option>
<option value="hideValuesOnSelect1">Watermelon</option>
<option value="hideValuesOnSelect2">CherryLime</option>
<option value="hideValuesOnSelect3">StrawberryKiwi</option>
</script>


</select>
</div>

								<a id="button-92757" href="javascript:;" onclick="buyStandard(<?=$QtyGood?>)"> <span>
		<i class="fa fa-shopping-cart" aria-hidden="true"></i></span>  Add To Cart Now &gt;</a>
	
<div id="hideValuesOnSelect0" class="hideValuesOnSelect" style="display:none;"><a id="tmp_button-66320-161" href="javascript:;" onclick="buyStandard(<?=$QtyGood?>)"> <span>
		<i class="fa fa-shopping-cart" aria-hidden="true"></i></span>  Add To Cart Now &gt;</a></div>
		
		<div id="hideValuesOnSelect1" class="hideValuesOnSelect" style="display:none;"><a id="tmp_button-66320-161" href="javascript:;" onclick="buyStandardscerl(<?=$QtyGood?>)"> <span>
		<i class="fa fa-shopping-cart" aria-hidden="true"></i></span>  Add To Cart Now &gt;</a></div>
		
		<div id="hideValuesOnSelect2" class="hideValuesOnSelect"style="display:none;"><a id="tmp_button-66320-161" href="javascript:;" onclick="buyStandaerpebu(<?=$QtyGood?>)"> <span>
		<i class="fa fa-shopping-cart" aria-hidden="true"></i></span>  Add To Cart Now &gt;</a></div>
		
		<div id="hideValuesOnSelect3" class="hideValuesOnSelect"style="display:none;"><a id="tmp_button-66320-161" href="javascript:;" onclick="buyStandardvan(<?=$QtyGood?>)"> <span>
		<i class="fa fa-shopping-cart" aria-hidden="true"></i></span>  Add To Cart Now &gt;</a></div>
		



	</div>
											<div class="card-icons">
												<img src="https://funnels.liferenu.com/images/cc-box-1.svg">
											</div>
										</div>
									</div><div class="col-sm-4 fistbottle">
										<div class="price-box">
											<div class="tb-name">
												<h3>Subscription</h3>
											</div>
											<div class="boder-img">
												<img src="https://funnels.liferenu.com/images/Arrow-box-1.svg" style="width:100%;">
												<div class="centered">
													<p>3 Bottle</p>
													<h3>AUTO-SHIPPED</h3>
													<h3>EVERY MONTH</h3>
												</div>
											</div>

											<div class="bottle-img">
												<img src="/images/liferenu-product.png">
												<div class="top-left">
													<img src="/images/ds1.png">
												</div>
											</div>
											<div class="price-cut">
												<h4>Regular Price:$145</h4>
												<div class="cut-line"></div>
												<h3>Sale Price:$99/MO</h3>
											</div>
											<div class="price-each">
												<h3>$33.00 PER BOTTLE</h3>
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
							<!--a href="javascript:;" onclick="addItem('jsondata1', 1); openModal('vsl_optin_ns.php')">GET STARTED TODAY</a-->                            <select id="colorselector">

											<option value="hideValuesOnSelect0">Double Chocolate</option>
<option value="hideValuesOnSelect1">Fruity Cereal</option>
<option value="hideValuesOnSelect2">Chocolate Peanut Butter</option>
<option value="hideValuesOnSelect3">Vanilla</option>

</select>
<br/>
	<a id="tmp_button-66320" href="javascript:;" onclick="buySubscribe(<?=$QtyReg?>)"> <span>
		<i class="fa fa-shopping-cart" aria-hidden="true"></i></span>  Add To Cart Now &gt;</a>                                       </div>
											<div class="card-icons">
												<img src="https://funnels.liferenu.com/images/cc-box-1.svg">
											</div>
										</div>
									</div>
									</div>
									</div>

	<div class="col-md-2">
	</div>


	</div>
	</div>
</section>	
		<section class="nolinks">
			<div class="row">
				<div class="container">
					<div class="col-md-3">
						
						</div>
					<div class="col-md-6">
					<a href="https://funnels.liferenu.com/news/637/ff-vip-ds-v1">No, Thanks I’m Going To Pass on This Special One TIme Offer.</a>
						</div>
					<div class="col-md-3">
						
						</div>
					</div>
				</div>
			</section>
		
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
		
		
<script>
    localStorage.removeItem('otodown');
var x = document.cookie; 
	 
  var amount = <?php echo $_SESSION['Total'];?>;
  console.log(amount);
 
</script>
<script>
 window.dataLayer = window.dataLayer || [];
 window.dataLayer.push({
 'event': 'vipbfMCoreOffer',
 'firstorder': amount
 });  
 </script>

<script>
  $('#tmp_button-66320').click(function(){
localStorage.setItem('tzoto1' , "99.00" );
});
  </script>

<script>
  $('#button-92757').click(function(){
localStorage.setItem('tzoto1' , "137.00" );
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
