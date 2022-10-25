<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet" >
<style>
  @charset "utf-8";
@import url('https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap');
@import url("https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css");
@import url('https://fonts.googleapis.com/css2?family=Special+Elite&display=swap');
* {
	font-family: 'Roboto', sans-serif;
}

a {
    text-decoration: none;
}

a:hover {
	color: #f9eeee;
}

.logo img{
    width: 290px;
}
.mainstepbox
{
    display: flex;
    justify-content: center;
}
.stp
{
    margin: 5px 25px;
    padding: 5px 20px;
    border-radius: 5px;
}
.stp p{
    font-size: 16px;
    font-weight: 700;
    margin: 0;
}
.stp i{
    color: rgb(54, 108, 204);
}
.stepbox-1
{
    background-color: rgb(249, 249, 246);
    color: rgb(0, 0, 0);
}
.stepbox-2
{
    background-color: rgb(228, 59, 44);
    color: #fff;
}
.stepbox-3
{
    background-color: rgb(136, 136, 136);
  
    color: rgb(96, 96, 96);
}
.title-area h1
{
    font-size: 38px;
    color: rgb(255, 255, 255);
    font-weight: 700;
}
.title-area p
{
    font-size: 23px;
    color: rgb(255, 255, 255);
  
}
.video-sec p{
    display: none;
}

.video-sec .text-rightt {
	padding: 0 0 0 580px;
}

.hero-sec
{
background-color: rgb(96, 96, 96);
}
.sec-2
{
    background-color: rgb(242, 242, 242);
    padding-bottom: 90px;
}
.title-info h2
{
    color: rgb(228, 59, 44);
    font-size: 38px;
    font-weight: 700;
}
.title-info p
{
    font-size: 23px;
    font-weight: 700;
    color: #000;
}

.content-sec {
	font-weight: 400;
	outline: none;
    max-width: 100%;
    background-color: rgb(255, 255, 255);
	box-shadow: 0 1px 5px rgb(0 0 0 / 10%);
	padding: 50px;
    margin: 40px auto 0px;
  border-radius:5px;
}
.content-sec p{
    font-size: 18px;
	font-weight: 400;
    color: rgb(0, 0, 0);
}
.content-sec h3{
    font-size: 28px;
    color: rgb(228, 59, 44);
    font-weight: 700;
    font-family: 'Special Elite', cursive!important;
}
.btn-cls
{
    color: rgb(255, 255, 255);
    font-weight: 600;
    background-color: rgb(1, 116, 199);
    font-size: 20px;
    box-shadow: inset 0 1px 0 rgb(255 255 255 / 20%);
    display: inline-block;
    width: 100%;
    padding: 10px;
    border: 1px solid rgba(0,0,0,0.2);
}
.btn-cls:hover {
    box-shadow: inset 0 2px 2px 0 rgb(255 255 255 / 22%), 0 233px 233px 0 rgb(255 255 255 / 12%) inset;
	text-decoration:none;
}
.btn-cls .elButtonMain
{
    font-size: 20px;
    font-weight: 600;
}
.btn-cls .elButtonSub
{
    opacity: 0.7;
    font-weight: normal;
    font-size: 14px;
}
.no-thanks-link
{
    color: rgb(204, 54, 54);
    font-size: 16px;
    display: inline-block;
}
.no-thanks-link:hover{
    color: rgb(204, 54, 54);
    text-decoration: underline;
}
.red-text
{
    background-color: rgb(204, 0, 0);
    padding: 13px;
   
    
}
.red-text p{
    font-size: 28px;
    color:#fff ;
    font-family: 'Special Elite', cursive!important;
    margin: 0;
    line-height: 35px;
    font-weight: 900;
}
.yellow-box
{
    background-color: rgb(255, 228, 149);
}
.yellow-box p{
    margin: 0;
    font-size: 17px;
    margin-left: 15px;
}
.btn-div-btm
{
    background-color: rgb(255, 255, 255);
    padding: 25px;
    box-shadow: 0 1px 5px rgb(0 0 0 / 10%);
  border-radius:5px;
}
.white-bdr-top
{
    border-top: 5px solid #fff;
    width: 120px;
    margin: auto;
}
.main-footer
{
    padding: 50px 0;
  
    background-color: rgb(0, 0, 0)
}
.foot-list 
{
    margin: 0;
    padding: 0;
    list-style: none;
}
.foot-list li span
{
    color: rgb(255, 255, 255);
    font-size: 20px;
    font-weight: 700;
}
.copyright
{
    color: rgba(255, 255, 255, 0.42);
    font-size: 16px;
    margin-bottom: 0;
}
.red-txt
{
    color: rgb(255, 20, 0);
    font-weight: 700;
    font-size: 22px;
    text-align: right;
}
.deskt
{
    display: block;
}
.mobss
{
    display: none;
}

@media screen and (max-width: 768px) {
.red-txt {
    color: rgb(255, 20, 0)!important;
    font-weight: 700!important;
    font-size: 16px!important;
    text-align: center!important;
}	
	
.title-area h1 {
    font-size: 20px;
   
    margin-bottom: 0;
}
.btn-div-btm
{
    padding: 20px;
}
.content-sec {
    padding: 40px 20px;
}
.mainstepbox {
    display: block;
}
.deskt
{
    display: none;
}
.mobss
{
    display: block;
}
	
.title-area p {
    font-size: 18px;
}

.video-sec .text-rightt {
	padding: 0;
}
.video-sec iframe
{
    height: auto;
}
}

.no-thanks-link
{
    padding: 0 20px;
}
	.vid-sec-pd
	{
		padding:0 225px;
	}
	
</style>
<section class="hero-sec pt-3 pb-5">
<div class="container">
<div class="row justify-content-center mt-2">
<div class="col-md-12">
<div class="mainstepbox">
<div class="stepbox-1 stp">
<p><i class="fa fa-check-square-o"></i> Step 1: eBook</p>
</div>
<div class="stepbox-2 stp">
<p> 2: Customize</p>
</div>
<div class="stepbox-3 stp">
<p> 3: Customize</p>
</div>
<div class="stepbox-3 stp">
<p>  4: Order Complete</p>
</div>
</div>
<div class="title-area text-center mt-3 mb-4">
    
<div class="deskt">
    <h1>Lose More Weight Even Faster By<br>Optimizing Your Thyroid Hormones<br>And Balancing Your Blood Sugar </h1>
    </div>
    <div class="mobss">
        <h1>Lose More Weight Even Faster By Optimizing Your Thyroid Hormones And Balancing Your Blood Sugar </h1>
        </div>
</div>
<div class="video-sec text-center">
<div class="text-rightt"><span class="red-txt" >Click To Turn On The Sound</span></div>
	
<div class="deskt vid-sec-pd">
	<div id="vidalytics_embed_xWxbw7gBEEcTzPc1" style="width: 100%; position:relative; padding-top: 56.25%;"></div>
<script type="text/javascript">
(function (v, i, d, a, l, y, t, c, s) {
    y='_'+d.toLowerCase();c=d+'L';if(!v[d]){v[d]={};}if(!v[c]){v[c]={};}if(!v[y]){v[y]={};}var vl='Loader',vli=v[y][vl],vsl=v[c][vl + 'Script'],vlf=v[c][vl + 'Loaded'],ve='Embed';
    if (!vsl){vsl=function(u,cb){
        if(t){cb();return;}s=i.createElement("script");s.type="text/javascript";s.async=1;s.src=u;
        if(s.readyState){s.onreadystatechange=function(){if(s.readyState==="loaded"||s.readyState=="complete"){s.onreadystatechange=null;vlf=1;cb();}};}else{s.onload=function(){vlf=1;cb();};}
        i.getElementsByTagName("head")[0].appendChild(s);
    };}
    vsl(l+'loader.min.js',function(){if(!vli){var vlc=v[c][vl];vli=new vlc();}vli.loadScript(l+'player.min.js',function(){var vec=v[d][ve];t=new vec();t.run(a);});});
})(window, document, 'Vidalytics', 'vidalytics_embed_xWxbw7gBEEcTzPc1', 'https://quick.vidalytics.com/embeds/t4218U2g/xWxbw7gBEEcTzPc1/');
</script>

	</div>
	
	<div class="mobss">
		<div id="dMoVMKrVNRDOprM_" style="width: 100%; position:relative; padding-top: 175%;"></div>
<script type="text/javascript">
    (function (v, i, d, a, l, y, t, c, s) {
        y='_'+d.toLowerCase();if(!v[y]){v[y]={}}if(!v[y].embeds){v[y].embeds={}}
        t=function(){if(v[d]&&v[d].Embed){var ve=v[d].Embed;c=new ve();c.run(a);c.loadCss();}else{setTimeout(t,1000)}};s=new XMLHttpRequest();s.open("GET",l+'?ac='+(new Date()).getTime(),true);
        s.onreadystatechange=function(){if(s.readyState==4){if((s.status==200||s.status==304)){var sd=JSON.parse(s.responseText);v[y].embeds[a]={type:"video",options: sd};t();}}};s.send();
    })(window, document, 'Vidalytics', 'dMoVMKrVNRDOprM_', 'https://quick.vidalytics.com/embeds/t4218U2g/dMoVMKrVNRDOprM_/player.settings.json');
</script>
	</div>
	
	

	
	</div>
</div>
</div>
</div>
</section>

<section class="sec-2 pt-5">
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="title-info text-center">
                <div class="deskt">
                <h2>Here's Another Opportunity To Boost Your<br>Metabolism By Optimizing Both Your Thyroid<br>Hormones And Your Insulin Levels</h2>
            </div>
            <div class="mobss">
                <h2>Here's Another Opportunity To Boost Your Metabolism By Optimizing Both Your Thyroid Hormones And Your Insulin Levels</h2>
            </div>
            </div>
        </div>
    </div>
<div class="row justify-content-center">
<div class="col-md-9">
<div class="content-sec">
<p>Dear M-Factor Book Owner <br>
From: The laptop of DC Fawcett <br>
Re: Welcome to The M-Factor<br> </p>
<p>Hey DC here again...</p>
<p>And I was thinking that since you grabbed the buy-one-get-one-free fat loss stack of IGNITE and IGNITE PM, you must be pretty serious about losing weight.</p>
<p>Which also made me think that I should probably also offer you the same deal on both GLUCOZINE and THYROZINE...</p>
<p>And here’s why.</p>
<p>GLUCOZINE and THYROZINE help you burn more fat, help your body release that fat, and eliminate it.</p>
<p>GLUCOZINE helps improve insulin sensitivity and balances blood sugar.</p>
<p>While THYROZINE works to optimize your thyroid hormones, which help your body convert stored fat into usable energy. </p>
<p>Along with IGNITE and IGNITE PM, these two formulas help to optimize your metabolism.</p>
<h3 class="mt-4 mb-4 text-center">Try THYROZINE and GLUCOZINE At 72% Off</h3>
<p>Normally $178, Just pay the discounted rate of $49, and you’ll receive a 30-day supply of each. </p>
<p>That's a 72% Discount</p>
<p>That’s two great fat-burning products for the price of one. This is the only time you’ll see this one-time offer. If you leave this page and decide to buy it later, it will be at the regular price. </p>
<p>Click the button below, and we’ll add those to your order.</p>
<div class="btn-div mt-5">
    <a href="#" class="btn-cls text-center">
        <div>
        <span class="elButtonMain">Yes, please add this to my order</span><br>
        <span class="elButtonSub">Clicking this will add $49 to your order</span>
    </div>
    </a>
	 <div class="text-center mt-2">
        <a href="https://funnels.liferenu.com/news/681/mfct-thyt-nds2-v1" class="no-thanks-link">No thanks, I'm not interested in making my M-Factor journey easier</a>
    </div>
<div class="text-center pt-5">
<h3>100% Guaranteed</h3>
</div>
</div>
<div class="red-text text-center">
<p>And you’re still protected by our 60-day money-back guarantee.</p>
</div>
<div class="yellow-box mt-2">
    <div class="row align-items-center">
   <div class="col-md-3">
    <img src="/img/m-fact-guarantee.webp" alt="" class="img-fluid">
   </div>
   <div class="col-md-9">
	   <p class="pb-3">So take advantage of this deal while you still can.</p>
	   <p class="pb-3">Two of our most popular fat-burning supplements for the price of one. </p>
	   <p class="pb-3">Click the button below now, and I’ll see you on the other side.</p>
</div>
   </div>
</div>

</div>

<div class="container">
    <div class="row">
        <div class="col-md-12 p-0">
            <div class="btn-div-btm mt-4">
                <a href="#" class="btn-cls text-center">
                    <div>
                    <span class="elButtonMain">Yes, please add this to my order</span><br>
        <span class="elButtonSub">Clicking this will add $49 to your order</span>
                </div>
                </a>
               <div class="text-center mt-2">
        <a href="https://funnels.liferenu.com/news/681/mfct-thyt-nds2-v1" class="no-thanks-link">No thanks, I'm not interested in making my M-Factor journey easier</a>
    </div>
            </div>
        </div>
    </div>
</div>
        </div>
    </div>
</div>

    </section>

    <footer class="main-footer">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-12">
                    <div class="white-bdr-top"></div>
                    <ul class="foot-list mt-3">
                        <li><span> TERMS | PRIVACY</span></li>
                    </ul>
                    <p class="copyright mt-4">All rights reserved</p>
                </div>
            </div>
        </div>
    </footer>
  
    <!---------------- //SECTION : 2----------------->
