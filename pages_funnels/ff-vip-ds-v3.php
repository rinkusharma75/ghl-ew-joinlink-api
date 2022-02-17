<?php
/*Clear Cart*/
unset($_SESSION['cart']);
unset($_SESSION['cartcount']);

$headingText = 'Month Supply';
$Sku = 'PROLEAN-Chocolate';
$Sku1 = 'PROLEAN-FruityCereal';
$Sku2 = 'PROLEAN-ChocolatePeanutButter';
$Sku3 = 'PROLEAN-Vanilla';
$ProdName = 'Prolean';
$ProdType = '';
$QtyBest = 3;
$QtyGood = 1;
$QtyReg = 1;
$ProdImgBest = CDN . '/images/10x-btl4.png';
$ProdImgGood = CDN . '/images/10x-btl2.png';
$ProdImgReg = CDN . '/images/6-Bottles.png';
$PriceASBest = '44.96';
$PriceASGood = '49.00';
$PriceASGoodNew = '49.00';
$PriceASReg = '39.00';
$PriceBest = '49.95';
$PriceGood = '49.00';
$PriceReg = '39.00';
$SaveASBest = 36;
$SaveASGood = 23;
$SaveASReg = 10;
$SaveBest = 29;
$SaveGood = 14;
$SaveReg = 0;
$SubBest = 30;
$SubGood = 29;
$SubReg = 16;
$SubReg1 = 18;
$SubReg2 = 17;
$SubReg3 = 19;
$Shipping = 0;
$ShippingAS = 0;
?>
<link href="https://fonts.googleapis.com/css2?family=Lato&family=Montserrat&display=swap" rel="stylesheet"> 
		<style>
		body {
  overflow-x: hidden;
}
.frst img {
  width: 100%;
}
		h1,h2,h3,h4,h5{
		font-family: 'Montserrat', sans-serif;
		}
		p,li,a{font-family: 'Lato', sans-serif;}
		.second {
	 
	  padding: 40px 0 40px 0;
	  
	}
	.text-center {
  text-align: center;

}
.third {
  padding-bottom: 0;
}
.sec3 {
  max-width: 100%;
  background: #f5f5f5;
  padding-top:20px;
}
.boxes {
  box-shadow: 1px 0 9px 3px #ddd;
  min-height: 397px;
  padding: 33px 10px 15px 10px;
  background:#fff;
}
.add-btns p {
  font-weight: bold;
  text-transform: uppercase;
  margin-bottom: 3px;
}
#colorselector {
  width: 81%;
  margin-bottom: 15px;
  height: 40px;
  background: #fff;
  border: 1px solid #ddd;
  padding: 0 6px 0 8px;
}
#colorselectorsubs {
  width: 81%;
  margin-bottom: 15px;
  height: 40px;
  background: #fff;
  border: 1px solid #ddd;
  padding: 0 6px 0 8px;
}
.boxes img {
  margin-bottom: 13px;
}
.boxes p {
  font-size: 18px;
  line-height: 26px;
}

.free-shop {
  margin-top: 16px;
}
	.seven {
	  background: #f5f5f5;
	}
	.eight {
	  background: url('https://funnels.liferenu.com/images/protein.png');
	  color: #fff;
	  text-align: center;
	  background-size:cover;
	}
	.eightnext {
	  background: url('/images/amino-acids.png');
	  color: #fff;
	  text-align: center;
	}
	.testimonials {
  margin-top: 52px;
}
	.third {
	  background: #f5f5f5;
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
	  font-size: 30px;
	  font-weight: bold;
	  line-height: 35px;
	}
			.terms-list ul li a {
  color: #fff;
  text-decoration: none;
}
	p {
	  font-size: 18px;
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
	  padding: 0px 20px 0 20px;
	}
	.frst {
  padding-bottom: 0;
}
	li {
	  font-size: 17px;
	  margin-bottom: 12px;
	  margin-top: 21px;
	}
	ul {
	  padding-left: 18px;
	}
			.nolinks {
  padding-top: 0;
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
  top: 0;
  right: 18px;
}
	.top-left img {
  width: 73%;
  float: left;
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
	header {
  background-color: #000000;
  padding: 20px 0px 25px;
}
.logo {
  text-align: center;
}
	.free-text {
	  width: 75%;
	  margin: 0 auto;
		margin-top: 0px;
	  margin-top: 11px;
	}
	.tens img {
  width: 100%;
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
	.third h2 {
  margin-bottom: 37px;
  color: #000;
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
	.ninth .text-center {
  width: 100%;
}
	.ninth h2 {
  margin-bottom: 44px;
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
		.nolinks a {display:block;}
		.last{
		padding-bottom:0;} 
h2 {
    font-size: 24px;
}
		body img {
    width: 100%;
    margin-bottom: 20px;
}
.boxes img {
  width: 39%;
}
.boxes {
  margin-bottom: 25px;
}
.tens {
  padding-top: 0;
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
		
		

	<header id="headeer">
			<div class="logo">
				<img src="https://funnels.liferenu.com/images/footerlogo.png">
			</div>
		</header>
	<section class="frst">
	<div class="row">
	<div class="container">
	<h3 class="text-center">
	Wait! Discover The One Simple Nutrient <br/> That Burns Twice The Fat In Half The Time…</h3>
	<br/><br/>
	<div class="row">
	<div class="container">
	<div class="col-md-1">
	</div>
	<div class="col-md-5 text-right">
	<img src="/images/giphy.gif">
	</div>    
	<div class="col-md-5">
<p>You Just Clicked The “No Thanks” Link…

<p>...Which means you just said no to ramping up your workouts and maximizing your recovery.</p>

<p>...which means you said no to better and faster results.</p>
<p>
And Maybe You Didn’t Want To Say No.</p>
<p>
But you don't have a choice, sometimes things get in the way of saying yes.</p>
<p>
I suspect this time, 3 additional products were just too much and there’s nothing wrong with that.</p>
<p>
But I’m here to make sure that a few dollars don’t get in between you and the best results possible.
</p>
	  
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
	<div class="col-md-2">
	
	</div>
	<div class="col-md-8 text-center">
	<h2>So Here’s What I’m Going To Do For You</h2>
	<p>You see, here at Life Renu our entire mission revolves around helping people like you look and feel their best at any age.</p>
<p>
You’re part of the family now and I just couldn’t live with myself if I didn’t do something to help my family.</p>
<p>
That’s why I wanted to give you another option.</p>
<p>
Something that will still help you reach your goals, while at the same time take some of the pressure off of your wallet.</p>
<p>
You see, there’s one nutrient that can boost muscle growth, while enhancing recovery and repair…</p>
<p>
While at the same time curb your appetite and slash your cravings.
</p>
	</div>
	<div class="col-md-2">
	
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
	<h2>LET'S TALK ABOUT THE ELEPHANT IN THE ROOM "PROTEIN"</h2>
	<P>I’m talking about protein.</P>
<P>
And it’s no secret that just about every top athlete, bodybuilder and fitness expert agrees that protein is the King of nutrients. </P>
<P>
Just look at all the protein powders, bars, drinks and supplements out there. Grocery store shelves are crammed with hundreds if not thousands of different types of protein products. </P>
<p>
<b>The majority of protein supplements on the market are pretty much worthless.</b> And there’s a reason for that. You see, the protein sources used by these large manufacturers are very poor in quality. And if that weren’t bad enough, these protein sources are almost impossible for your body to absorb.</p>
<p>
<b>The fact is most of the big suppliers in the protein supplement industry are owned by BIG FOOD </b>and just like their parent companies they’re driven by one thing…Money.
</p>
<p>	Put simply, they are looking for the cheapest, most profitable way to deliver protein so that they can maintain their HEFTY profit margins.</p>
<p>
But if you want to use protein to help you lose weight, build muscle, improve your energy, balance your blood sugar AND fight off cravings…</p>
<P>
Then you need to make sure it's the RIGHT KIND of protein. Otherwise you’re just wasting your money.
</p>
</div>
<div class="col-md-1">
	</div>
	</div>
	</div>
	</section>


	<section class="third">
	<div class="row text-center">
	<div class="container">
	<h2>That's why we created Prolean</h2>
</div>
</div>

		<div class="row ">
	<div class="container">
	<div class="col-md-6">
	<img src="/images/double-chocolate.png">
	</div>
	<div class="col-md-6">
	<p><b>ProLean contains…</b></p>
<ul><li>
3 sources of whey protein for short, medium and long term protein needs.</li>
<li>
Casein protein delivers amino acids to your body for up to 12 hours.
</li>
<li>And Glutamine to enhance nitrogen transport and aid in protein delivery.
</li>
	</ul>
	<p>According to the European Food Information Council, protein is by far the most effective nutrient for preventing hunger. 
</p>
<p>
Protein also supports healthy blood sugar which keeps you from going through those energy highs and lows throughout the day and it helps you fight off sugar cravings.
</p>
<p>
We wanted to create something different that worked better and was absorbed and utilized by your body much more easily.
</p>
<p>And people love it.
</p>
<p>Just look at what a few of our customers had to say about Prolean.
</p>
	</div>
	</div>
	</div>

	</section>

<section class="sec3 ">
<div class="container text-center">
<div class="row justify-content-center animatedParent">
<div class="col-md-12 animated fadeInDownShort go">
<h2 class="text-uppercase txt1">Here’s What People Are Saying!</h2>
<p class="sbtxt">Dont just take our words for it.Hear it directly form our happy clients.</p>

<div class="row testimonials">
<div class="col-md-4">
<div class="boxes">
<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/IMG_3473-modified_ece1bc38-9fb2-4ff9-805d-918c5be0e75b.png?v=1634216951">
<p>For the past month I’ve had  the best workouts of my life. I’ve lost more weight and blasted through more personal records than ever. This is by far the BEST pre-workout I’ve ever used.
</p>
<br>
<p><b>Thomas W.</b></p>

</div>

</div>

<div class="col-md-4">
<div class="boxes">
<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/IMG_3476-modified_30a10987-16a0-4f23-ad0d-79069a745985.png?v=1634216951">
<p>I have no idea how this  works, but I can tell you one thing...it does! I’ve been using your pre-workout for 6 weeks and my training partner can’t keep up. I can’t believe the difference. It almost feels illegal! 

</p>
<br>
<p><b>Olivia N.</b></p>

</div>

</div>
<div class="col-md-4">
<div class="boxes">
<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/IMG_3475-modified_1_f9c52767-1921-4636-9deb-dcf322c8c09c.png?v=1634216951">
<p>
I’ve tried dozens of pre-workouts and I can honestly say that your’s is the best. My workouts have been on fire and my recovery between workouts is off the hook. Oh and by the way, it’s delicious too!


</p>
<br>
<p><b>Mercy P.</b></p>


</div>

</div>



</div>




</div>
</div>
</div>
</section>


	
	
	<section class="ninth">
	<div class="container">
	<div class="row">
	<h2 class="text-center">Bottom line...nothing helps you keep your energy levels<br/> more stable throughout the day than high quality protein.</h2>
	<br/><br/>
	</div>
	</div>
	<div class="container">
	<div class="row">
	<div class="col-md-6 text-right">
	<img src="https://cdn.shopify.com/s/files/1/0013/0731/2174/files/newpr.png?v=1635157793">
	</div>
	<div class="col-md-6">
	<p><b>DID YOU KNOW PROTEIN HELPS BURNS MORE CALORIES</b></p>
	<p>
	Yes, eating more protein burns more calories too. That’s because protein requires more energy for your body to digest than both carbohydrates and fat. 
</p> 
	<p>
	In fact, your body uses a full 20%-30% of the total calories in protein just to digest it. What that means is that by simply upping your protein intake, you have the potential to burn up to three times as many calories!
</p>
	<p>
Which means you lose more weight, faster.
</p>
	<p>
	In one recent study published in The American Journal of Clinical Nutrition, researchers confirmed that eating more protein significantly enhances the fat-burning effect. 
</p>
	</div>
	</div>
	</div>
	</section>


	
	
	<section class="tens">
	<div class="container">
	<div class="row">
	<div class="col-md-1">

	</div>
	<div class="col-md-10 text-center">
	<h2>With the Right Protein, Like the Blend You’ll Find in Prolean You Can Burn EVEN More Fat….Up to 3X more.
</h2>
	<p>As someone who just invested in the VIP Bundle, I know that you’re someone who is serious about your health. And because you’ve passed on the Workout Stack, I didn’t want you to miss out on what using a premium protein can do for you both in terms of results and in the way you feel.

	</p>
	
	<br/>
	<img src="https://funnels.liferenu.com/images/prolean-product-grps.png">
	</div>
	<div class="col-md-1">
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
	<p>	That’s why right now, you can try ProLean 100% Risk-Free. Try it for 30 days and watch what happens. </p>
	<p>Notice how much easier it is to lose weight, Experience the increase in muscle size and strength, the boost in endurance and the speedy recovery between workouts. </p>
	<p>Notice how the cravings disappear. your appetite diminishes and your energy skyrockets.
 </p>
	<p>If not… </p>
	<p>	Simply call or email us and we’ll refund every penny. No questions asked. </p>
	<p>	You can cancel at any time.	</p>
	<p>	Now, you can always try ProLean later.</p>
	<p>But using it along with your new VIP Bundle will give you the best results.</p>
	<p>
	So what I recommend is this, if you're interested, or even just curious to try 
ProLean for yourself, and see how well it works, and how quickly you see and feel the difference.
</p>
<p>Don't try and decide if ProLean is right for you now, instead go ahead and take advantage of this RISK-FREE opportunity to try it right now.</p>
<p>Remember, you have a full 30 days to try it before you decide whether you want to keep it or not.
</p>
<p>Make your selection below.
</p>
	<div>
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
													<p>1 Bottle</p>
													<h3>ONE-TIME</h3>
												</div>
											</div>

											<div class="bottle-img">
												<img src="/images/double-chocolate.png">
												<div class="top-left">
													<img src="/images/prolean10.svg">
												</div>
											</div>
											<div class="price-cut">
												<h4>Regular Price:$59</h4>
												<div class="cut-line"></div>
												<h3>Sale Price:$49</h3>
											</div>
											<div class="price-each">
												<h3>17% SAVINGS </h3>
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
											<select id="colorselector">

											<option value="hideValuesOnSelect0">Double Chocolate</option>
<option value="hideValuesOnSelect1">Fruity Cereal</option>
<option value="hideValuesOnSelect2">Chocolate Peanut Butter</option>
<option value="hideValuesOnSelect3">Vanilla</option>

</select>
								<div id="hideValuesOnSelect0" class="hideValuesOnSelect"><a id="tmp_button-66320-161" href="javascript:;" onclick="buyStandard(<?=$QtyGood?>)"> <span>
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
													<p>1 Bottle</p>
													<h3>AUTO-SHIPPED</h3>
													<h3>EVERY MONTH</h3>
												</div>
											</div>

											<div class="bottle-img">
												<img src="/images/double-chocolate.png">
												<div class="top-left">
													<img src="/images/prolean13.svg">
												</div>
											</div>
											<div class="price-cut">
												<h4>Regular Price:$59</h4>
												<div class="cut-line"></div>
												<h3>Sale Price:$39/MO</h3>
											</div>
											<div class="price-each">
												<h3>25% SAVINGS</h3>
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
							<!--a href="javascript:;" onclick="addItem('jsondata1', 1); openModal('vsl_optin_ns.php')">GET STARTED TODAY</a--><p>Select Flavor</p>                            
							<select id="colorselectorsubs">

											<option value="hideValuesOnSelect5">Double Chocolate</option>
<option value="hideValuesOnSelect6">Fruity Cereal</option>
<option value="hideValuesOnSelect7">Chocolate Peanut Butter</option>
<option value="hideValuesOnSelect8">Vanilla</option>

</select>
								<div id="hideValuesOnSelect5" class="hideValuesOnSelectbuy"><a id="tmp_button-66320-161" href="javascript:;" onclick="buySubscribe(<?=$QtyReg?>)"> <span>
		<i class="fa fa-shopping-cart" aria-hidden="true"></i></span>  Add To Cart Now &gt;</a></div>
		
		<div id="hideValuesOnSelect6" class="hideValuesOnSelectbuy" style="display:none;"><a id="tmp_button-66320-161" href="javascript:;" onclick="buySubscribecerl(<?=$QtyReg?>)"> <span>
		<i class="fa fa-shopping-cart" aria-hidden="true"></i></span>  Add To Cart Now &gt;</a></div>
		
		<div id="hideValuesOnSelect7" class="hideValuesOnSelectbuy"style="display:none;"><a id="tmp_button-66320-161" href="javascript:;" onclick="buySubscribepebu(<?=$QtyReg?>)"> <span>
		<i class="fa fa-shopping-cart" aria-hidden="true"></i></span>  Add To Cart Now &gt;</a></div>
		
		<div id="hideValuesOnSelect8" class="hideValuesOnSelectbuy"style="display:none;"><a id="tmp_button-66320-161" href="javascript:;" onclick="buySubscribevan(<?=$QtyReg?>)"> <span>
		<i class="fa fa-shopping-cart" aria-hidden="true"></i></span>  Add To Cart Now &gt;</a></div>
	<!--a id="button-7727" href="javascript:;" onclick="buySubscribe(<?=$QtyReg?>)"> <span>
		<i class="fa fa-shopping-cart" aria-hidden="true"></i></span>  Add To Cart Now &gt;</a-->                                       </div>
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
					<a href="https://funnels.liferenu.com/news/645/vip-ff-vid-oc-v3">No, Thanks I’m Going To Pass on This Special One TIme Offer.</a>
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
  localStorage.removeItem('tzoto1');
  $('#tmp_button-66320-161').click(function(){
localStorage.setItem('tzotodown' , "49.00" );
});
  
    $('#button-77279').click(function(){
localStorage.setItem('tzotodown' , "39.00" );
});

  </script>
		<script>
 $(function() {
        $('#colorselector').change(function(){
            $('.hideValuesOnSelect').hide();
            $('#' + $(this).val()).show();
        });
    });
	$(function() {
        $('#colorselectorsubs').change(function(){
            $('.hideValuesOnSelectbuy').hide();
            $('#' + $(this).val()).show();
        });
    });
		
		</script>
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
            case <?=$QtyBest?>:
                // Regular count
                if(offerType == 'front') {
                    //FE Order
                    addItem('jsondata<?=$QtyBest?>', skipEmailModal);
                    if(!skipEmailModal) {
                        openModal('vsl_optin_ns.php')
                    }
                }
                else {
                    //Upsell Order
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyBest?>-<?=$ProdType?>)', '<?=$Sku?>', <?=$PriceBest?>, <?=$Shipping?>, <?=$QtyBest?>, 0, 0);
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
            	}
    }

function buyStandardscerl(amount) {
        let offerType = '<?=isset($OfferType) ? $OfferType : "upsell"?>';
        let skipEmailModal = <?=isset($skipEmailModal) ? $skipEmailModal : 1?>;
        switch(amount) {
            case <?=$QtyBest?>:
                // Regular count
                if(offerType == 'front') {
                    //FE Order
                    addItem('jsondata<?=$QtyBest?>', skipEmailModal);
                    if(!skipEmailModal) {
                        openModal('vsl_optin_ns.php')
                    }
                }
                else {
                    //Upsell Order
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyBest?>-<?=$ProdType?>)', '<?=$Sku1?>', <?=$PriceBest?>, <?=$Shipping?>, <?=$QtyBest?>, 0, 0);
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
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyGood?>-<?=$ProdType?>s)', '<?=$Sku1?>', <?=$PriceGood?>, <?=$Shipping?>, <?=$QtyGood?>, 0, 0);
                }
                break;
           
				}
    }
function buyStandaerpebu(amount) {
        let offerType = '<?=isset($OfferType) ? $OfferType : "upsell"?>';
        let skipEmailModal = <?=isset($skipEmailModal) ? $skipEmailModal : 1?>;
        switch(amount) {
            case <?=$QtyBest?>:
                // Regular count
                if(offerType == 'front') {
                    //FE Order
                    addItem('jsondata<?=$QtyBest?>', skipEmailModal);
                    if(!skipEmailModal) {
                        openModal('vsl_optin_ns.php')
                    }
                }
                else {
                    //Upsell Order
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyBest?>-<?=$ProdType?>)', '<?=$Sku2?>', <?=$PriceBest?>, <?=$Shipping?>, <?=$QtyBest?>, 0, 0);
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
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyGood?>-<?=$ProdType?>s)', '<?=$Sku2?>', <?=$PriceGood?>, <?=$Shipping?>, <?=$QtyGood?>, 0, 0);
                }
                break;
           
				}
    }

	
	function buyStandardvan(amount) {
        let offerType = '<?=isset($OfferType) ? $OfferType : "upsell"?>';
        let skipEmailModal = <?=isset($skipEmailModal) ? $skipEmailModal : 1?>;
        switch(amount) {
            case <?=$QtyBest?>:
                // Regular count
                if(offerType == 'front') {
                    //FE Order
                    addItem('jsondata<?=$QtyBest?>', skipEmailModal);
                    if(!skipEmailModal) {
                        openModal('vsl_optin_ns.php')
                    }
                }
                else {
                    //Upsell Order
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyBest?>-<?=$ProdType?>)', '<?=$Sku3?>', <?=$PriceBest?>, <?=$Shipping?>, <?=$QtyBest?>, 0, 0);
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
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyGood?>-<?=$ProdType?>s)', '<?=$Sku3?>', <?=$PriceGood?>, <?=$Shipping?>, <?=$QtyGood?>, 0, 0);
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


    function buySubscribecerl(amount) {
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
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyReg?>-<?=$ProdType?>)', '<?=$Sku1?>', <?=$PriceASReg?>, <?=$ShippingAS?>, <?=$QtyReg?>, <?=$SubReg1?>, <?=$PriceASReg?>);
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
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyBest?>-<?=$ProdType?>s)', '<?=$Sku1?>', <?=$PriceASBest?>, <?=$ShippingAS?>, <?=$QtyBest?>, <?=$SubBest?>, <?=$PriceASBest?>);
                }
                break;
       
 }
    }
	function buySubscribepebu(amount) {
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
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyReg?>-<?=$ProdType?>)', '<?=$Sku2?>', <?=$PriceASReg?>, <?=$ShippingAS?>, <?=$QtyReg?>, <?=$SubReg2?>, <?=$PriceASReg?>);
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
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyBest?>-<?=$ProdType?>s)', '<?=$Sku2?>', <?=$PriceASBest?>, <?=$ShippingAS?>, <?=$QtyBest?>, <?=$SubBest?>, <?=$PriceASBest?>);
                }
                break;
       
 }
    }
	
	function buySubscribevan(amount) {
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
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyReg?>-<?=$ProdType?>)', '<?=$Sku3?>', <?=$PriceASReg?>, <?=$ShippingAS?>, <?=$QtyReg?>, <?=$SubReg3?>, <?=$PriceASReg?>);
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
                    ButtonChange('Upsell', 'rotate_funnel', '<?=$ProdName?> (<?=$QtyBest?>-<?=$ProdType?>s)', '<?=$Sku3?>', <?=$PriceASBest?>, <?=$ShippingAS?>, <?=$QtyBest?>, <?=$SubBest?>, <?=$PriceASBest?>);
                }
                break;
       
 }
    }
</script>
