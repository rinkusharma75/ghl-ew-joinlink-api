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
    border-radius: 5px;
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
    border-radius: 5px;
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
	
.deskt
{
    display: none;
}
.mobss
{
    display: block;
}
.title-area h1 {
    font-size: 22px;
  
    margin-bottom: 0;
}
	
.mainstepbox {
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
.content-sec {
    padding: 40px 20px;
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
<h1>Ok, I Get It...<br>
How About You Try Our Premium<br>
Fat Burning Supplement For Free?</h1>
</div>
<div class="video-sec text-center">
<div class="text-rightt"><span class="red-txt" >Click To Turn On The Sound</span></div>
	
	<div class="deskt vid-sec-pd">
	<div id="vidalytics_embed_Vpc4NutrPlgiIfJs" style="width: 100%; position:relative; padding-top: 56.25%;"></div>
<script type="text/javascript">
(function (v, i, d, a, l, y, t, c, s) {
    y='_'+d.toLowerCase();c=d+'L';if(!v[d]){v[d]={};}if(!v[c]){v[c]={};}if(!v[y]){v[y]={};}var vl='Loader',vli=v[y][vl],vsl=v[c][vl + 'Script'],vlf=v[c][vl + 'Loaded'],ve='Embed';
    if (!vsl){vsl=function(u,cb){
        if(t){cb();return;}s=i.createElement("script");s.type="text/javascript";s.async=1;s.src=u;
        if(s.readyState){s.onreadystatechange=function(){if(s.readyState==="loaded"||s.readyState=="complete"){s.onreadystatechange=null;vlf=1;cb();}};}else{s.onload=function(){vlf=1;cb();};}
        i.getElementsByTagName("head")[0].appendChild(s);
    };}
    vsl(l+'loader.min.js',function(){if(!vli){var vlc=v[c][vl];vli=new vlc();}vli.loadScript(l+'player.min.js',function(){var vec=v[d][ve];t=new vec();t.run(a);});});
})(window, document, 'Vidalytics', 'vidalytics_embed_Vpc4NutrPlgiIfJs', 'https://quick.vidalytics.com/embeds/t4218U2g/Vpc4NutrPlgiIfJs/');
</script>
</div>
	<div class="mobss">
		<div id="y6iSSPixzcA9V4Zp" style="width: 100%; position:relative; padding-top: 175%;"></div>
<script type="text/javascript">
    (function (v, i, d, a, l, y, t, c, s) {
        y='_'+d.toLowerCase();if(!v[y]){v[y]={}}if(!v[y].embeds){v[y].embeds={}}
        t=function(){if(v[d]&&v[d].Embed){var ve=v[d].Embed;c=new ve();c.run(a);c.loadCss();}else{setTimeout(t,1000)}};s=new XMLHttpRequest();s.open("GET",l+'?ac='+(new Date()).getTime(),true);
        s.onreadystatechange=function(){if(s.readyState==4){if((s.status==200||s.status==304)){var sd=JSON.parse(s.responseText);v[y].embeds[a]={type:"video",options: sd};t();}}};s.send();
    })(window, document, 'Vidalytics', 'y6iSSPixzcA9V4Zp', 'https://quick.vidalytics.com/embeds/t4218U2g/y6iSSPixzcA9V4Zp/player.settings.json');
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
                <h2>Here's Your Chance To Try Our Premium Fat<br>Burning Supplement Ignite For Free...</h2>
            </div>
            <div class="mobss">
                <h2>Here's Your Chance To Try Our Premium Fat Burning Supplement Ignite For Free...</h2>
            </div>
            </div>
        </div>
    </div>
<div class="row justify-content-center">
<div class="col-md-9">
<div class="content-sec">
<p>Dear M-Factor Book Owner <br>
From: The laptop of DC Fawcett <br>
Re: Welcome to The M-Factor </p>
<p>I get it you want to read the M-Factor book first.</p>
<p>No problem, I understand completely. I’m just trying to save you some time AND some money. Remember, the M-Factor is all about hormones, and our five core formulas support each of the five metabolic hormones.</p>
<p>So, using each formula to maximize your M-Factor journey is like taking a shortcut to the body of your dreams. It gets you there a LOT faster and gives you more time to enjoy it. That said, most people who buy the M-Factor book are looking to lose weight. They’re tired of the fad diets and grueling workouts, and they just want something that’s proven to work…no more BS.</p>
<h3 class="mt-4 mb-4 text-center">The M-Factor Is That Something</h3>
<p>Now, because most people DO want to lose weight, it is helpful to get a little jump start in the process. And that’s why I wanted to make you one last offer. An offer so good you won’t want to refuse.</p>
<p><b>And that offer is a FREE trial of our best-selling fat burner IGNITE.</b> </p>

<p>Now, as you’ll soon discover in the pages of the M-Factor, the ingredients in IGNITE are designed to activate UCP1, a protein that stimulates the production of thermogenic or heat-generating brown fat and balances your hunger hormone leptin.</p>
<p>I am so confident that IGNITE can help you lose weight and kickstart your M-Factor journey that I want you to try it for free. Every month, we’ll send you a new bottle of IGNITE so you can continue to burn off that stubborn body fat without any interruption.</p>
<div class="btn-div mt-5">
    <a href="#" class="btn-cls text-center">
        <div>
        <span class="elButtonMain">Yes, please add this to my order</span><br>
        <span class="elButtonSub">Clicking this will add $4.95 to your order</span>
    </div>
    </a>
	<div class="text-center mt-2">
        <a href="https://funnels.liferenu.com/news/681/mfct-glucothy-noto1-v1" class="no-thanks-link">No thanks, I'm not interested in making my M-Factor journey easier</a>
    </div>
<div class="text-center pt-5">
<h3>You'll Save On Ignite Month After Month</h3>
</div>
<div class="pt-4">
<p>The monthly subscription is just $49 plus $4.95 shipping and handling.</p>	
</div>
</div>
<div class="red-text text-center">
<p>60-day money-back guarantee.</p>
</div>
<div class="yellow-box mt-2">
    <div class="row align-items-center">
   <div class="col-md-3">
    <img src="/img/m-fact-guarantee.webp" alt="" class="img-fluid">
   </div>
   <div class="col-md-9">
    <p>If you’re not happy with IGNITE for any reason, simply email us or call us to cancel your subscription within 14 days from today, and your subscription and charges will be canceled immediately. Just click the button below this video, and our warehouse will send your free bottle of IGNITE right away. tell me where to send it.</p>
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
        <span class="elButtonSub">Clicking this will add $4.95 to your order</span>
                </div>
                </a>
              <div class="text-center mt-2">
        <a href="https://funnels.liferenu.com/news/681/mfct-glucothy-noto1-v1" class="no-thanks-link">No thanks, I'm not interested in making my M-Factor journey easier</a>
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
